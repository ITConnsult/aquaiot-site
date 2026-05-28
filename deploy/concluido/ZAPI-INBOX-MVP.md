# AquaIOT — WhatsApp Inbox (Z-API) MVP

## Objetivo

Centralizar atendimento WhatsApp dentro do painel AquaIOT (estilo inbox/CRM leve), mantendo histórico por contacto e conversa.

Guia de operação para a equipa: `deploy/concluido/ZAPI-INBOX-GUIA-USUARIO.md`.

## Escopo entregue nesta fase

- Modelo de dados inicial (`deploy/sql/wa-inbox-zapi.sql`)
  - `wa_contatos` (incl. `cliente_id`, `sistema_codigo`)
  - `wa_conversas` (incl. `condominio_id` após migração ou instalação atualizada)
  - `wa_mensagens`
  - `wa_webhook_eventos` (deduplicação/idempotência)
- Migração opcional para bases já criadas: `deploy/sql/wa-inbox-conversa-vinculo.sql` (coluna `wa_conversas.condominio_id`)
- Endpoints API (`api/actions/whatsapp_inbox.php`)
  - `wa_inbox_threads` (admin)
  - `wa_inbox_messages` (admin)
  - `wa_inbox_send` (admin)
  - `wa_inbox_send_media` (admin)
  - `wa_inbox_conversation_update` (admin)
  - `wa_inbox_conversation_vinculo` (admin: `condominio_id` na conversa + `sistema_codigo` no contacto)
  - `wa_zapi_webhook` (público com segredo opcional)
- Rotas registadas em `api/action_groups/20-ops.php`.
- `wa_zapi_webhook` incluído na whitelist de POST sem CSRF em `api/index.php`.
- Novo env opcional: `ZAPI_WEBHOOK_SECRET`.

## Configuração

No `.env` de runtime:

```env
WHATSAPP_PROVIDER=zapi
ZAPI_BASE_URL=https://api.z-api.io
ZAPI_INSTANCE_ID=...
ZAPI_INSTANCE_TOKEN=...
ZAPI_CLIENT_TOKEN=...
ZAPI_WEBHOOK_SECRET=...   # opcional, recomendado
```

## Como executar do seu lado (passo a passo)

### 1) Aplicar o SQL no MySQL

Opção direta pelo terminal (no servidor com acesso ao banco):

```bash
mysql -h "SEU_DB_HOST" -u "SEU_DB_USER" -p "SEU_DB_NAME" < "/caminho/do/projeto/deploy/sql/wa-inbox-zapi.sql"
```

Se a base **já tinha** as tabelas `wa_*` de uma versão anterior, aplique também o vínculo condomínio na conversa:

```bash
mysql -h "SEU_DB_HOST" -u "SEU_DB_USER" -p "SEU_DB_NAME" < "/caminho/do/projeto/deploy/sql/wa-inbox-conversa-vinculo.sql"
```

Se pedir senha, digite a senha do utilizador do banco.

Opção dentro do cliente mysql:

```sql
USE seu_banco;
SOURCE deploy/sql/wa-inbox-zapi.sql;
```

Validação rápida (deve listar 4 tabelas):

```sql
SHOW TABLES LIKE 'wa_%';
```

### 2) `ZAPI_WEBHOOK_SECRET` — gerar aleatório?

Sim, **deve ser aleatório** (segredo de webhook).

Exemplos para gerar:

```bash
openssl rand -hex 32
```

ou

```bash
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Coloque o valor no `.env`:

```env
ZAPI_WEBHOOK_SECRET=cole_aqui_o_valor_gerado
```

Depois disso, reinicie PHP-FPM/webserver se seu ambiente exigir reload de env.

### 3) Onde configurar o Webhook na Z-API

No painel da Z-API (instância usada):

1. Abra a sua instância.
2. Vá em **Webhooks** (ou **Configurações > Webhook**, dependendo da versão do painel).
3. Em **URL do webhook**, informe a URL pública da API:
   - Produção (exemplo):
     - `https://aquaiot.com.br/aquaiot-v2/api/?action=wa_zapi_webhook&secret=SEU_SEGREDO`
4. Ative os eventos de mensagens recebidas e de lifecycle (`sent`/`delivered`/`read`/`failed`) no webhook da Z-API.
5. Salve e use o botão de teste da Z-API (quando disponível).

## URL de webhook

Sugerido no Z-API:

`POST /aquaiot-v2/api/?action=wa_zapi_webhook&secret=<ZAPI_WEBHOOK_SECRET>`

Também aceita header `X-ZAPI-SECRET`.

**Atenção (causa comum de “não grava nada” em `wa_webhook_eventos`):** o `secret` na query string tem de ser **URL-safe**. Caracteres como `&`, `?`, `#`, `+` e espaço **quebram** a URL: o servidor recebe só o trecho antes do primeiro `&` como valor de `secret` e responde **403**. Use um segredo só com `[a-zA-Z0-9_-]` (recomendado: `openssl rand -hex 32`) **ou** coloque o valor atual codificado com `rawurlencode` (ex.: `&` → `%26`).

## Checklist de validação pós-configuração

1. Envie uma mensagem para o número da instância Z-API.
2. No banco, confirme entrada em:
   - `wa_webhook_eventos`
   - `wa_contatos`
   - `wa_conversas`
   - `wa_mensagens`
3. Abra o Admin > **WhatsApp Inbox** e confirme que a conversa apareceu.
4. Responda pela inbox e valide status em `wa_mensagens` (`out` / `sent` ou `failed`).

## Fluxo resumido

1. Z-API envia webhook.
2. API deduplica em `wa_webhook_eventos` por `messageId/id/zaapId` (ou SHA1 payload).
3. Upsert em `wa_contatos` + `wa_conversas`.
4. Mensagem inbound gravada em `wa_mensagens`.
5. `nao_lidas` incrementa na conversa.

## Próximos passos (fase 2)

- UI no admin (aba Inbox com lista + thread + composer). ✅
- Filtro por responsável e SLA. ✅
- Atalhos de produtividade (`J/K`, `Enter`, `Ctrl+Enter`, `Alt+R`). ✅
- Auditoria de ações críticas (`wa_inbox_send`, `wa_inbox_conversation_update`). ✅
- Vincular conversa a `cliente_id`/`condominio_id`/`sistema_codigo`. ✅ (cliente: painel existente; condomínio/sistema: `wa_inbox_conversation_vinculo` + UI “Condomínio / sistema”)
- Eventos de entrega/leitura da Z-API para atualizar `wa_mensagens.status`. ✅ (Fase 3 parcial)
- Regras automáticas (horário comercial, resposta fora de horas, boas-vindas na 1.ª mensagem, snippets no composer). ✅ (`wa_inbox_regras_*`, persistência em `aq_config` chave `wa_inbox_regras_v1`, execução no `wa_zapi_webhook`)

## Notas da fase atual (produtividade/operação)

- **Ordenação inteligente da fila** no backend:
  1) não lidas, 2) novas, 3) em andamento, 4) aguardando cliente, 5) sem responsável, 6) mais recente.
- **Filtro operacional**: status + responsável + apenas não lidas.
- **SLA (1ª resposta)** no topo via `wa_inbox_stats`.
- **Auditoria**:
  - atualização de conversa (status/responsável/assunto)
  - envio de mensagem pelo operador
  - eventos gravados em `aq_auditoria` via `audit_log()`.
