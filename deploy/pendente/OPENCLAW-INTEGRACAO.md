# OpenClaw — análise de integração com o AquaIOT

**Status:** proposta / estudo (não implementado)  
**Última revisão:** 2026-05-12  
**Público:** produto, operações, desenvolvimento  
**Referências externas:** [documentação OpenClaw](https://docs.openclaw.ai/), [wizard de onboarding](https://documentation.openclaw.ai/start/wizard)

---

## 1. O que é o OpenClaw

O **OpenClaw** é um **gateway self-hosted** (MIT) que liga canais de mensagens (WhatsApp, Telegram, Slack, Discord, Signal, Teams, etc.) a **agentes de IA** com ferramentas (tools), sessões, memória e roteamento multi-agente. Corre como um processo único na sua máquina ou VPS; a configuração fica em `~/.openclaw/openclaw.json` (JSON5, hot reload).

| Característica | Implicação para o AquaIOT |
|----------------|---------------------------|
| Self-hosted | Dados e chaves de API no vosso servidor (alinhado com `.env` actual) |
| Multi-canal | Um gateway pode servir vários canais em paralelo |
| Agent-native | Bom para tarefas conversacionais e automação assistida, não para substituir o core PHP |
| Node 22+ / 24 | Processo **adicional** ao stack PHP + Supervisor MQTT |

**Não confundir com:** substituir `api/index.php`, `mqtt_collector.php` ou o inbox Z-API já integrado na app — o OpenClaw é uma **camada opcional** de agente/orquestração, não o backend de negócio.

---

## 2. O que o AquaIOT já tem (sobreposição e lacunas)

| Área | Estado no projeto | Lacuna que OpenClaw poderia ajudar |
|------|-------------------|-------------------------------------|
| WhatsApp comercial | Inbox Z-API no admin (`wa_inbox_*`, webhook público) | Sugestão de resposta, resumo de thread, triagem por intenção |
| IA | `ia.php` + `CLAUDE_API_KEY`; proposta comercial com templates | `prop_gerar_narrativa` (Claude) ainda **pendente** — ver `PROPOSTA-COMERCIAL-IA.md` |
| Proposta pública | `proposta.php`, assinatura, PDF via browser, `prop_registrar_pdf` | Envio automático WhatsApp após envio da proposta (**pendente**) |
| Alertas | `cron_alertas.php`, Web Push | Notificar equipa interna em Telegram/Slack com contexto em linguagem natural |
| Orçamentos | Admin `admin-financeiro.js`, datas DD-MM-AAAA, tooltips | Assistente interno (“qual orçamento expira esta semana?”) via tools read-only |

---

## 3. Benefícios potenciais

### 3.1 Comercial e propostas

- **Rascunho de narrativa** alinhado ao checklist `prop_gerar_narrativa`: agente com skill que chama a API AquaIOT (ou lê JSON exportado) e devolve texto para revisão humana antes de `prop_enviar`.
- **Follow-up**: lembrete ao vendedor quando `prop_propostas` está em `enviada` há X dias sem `pdf_baixado_em` ou sem `prop_aprovar`.
- **Copiloto no WhatsApp**: no mesmo número Z-API ou num canal interno, resumir conversa e sugerir resposta (sem enviar automaticamente até haver regra explícita).

### 3.2 Operações e suporte

- **Alertas MCX/Monitron**: hook pós-`cron_alertas` → webhook OpenClaw → mensagem formatada para canal interno (zelador/síndico profissional).
- **Chamados**: classificar assunto e propor resposta inicial a partir de `chamados_*` (sempre com confirmação humana).

### 3.3 Produto e documentação

- **Onboarding de devs**: agente com workspace que inclui `deploy/REFERENCIA-PROJETO.md` e `aquaiot-overview.md` como contexto (perguntas sobre actions, SQL, deploy).
- **Smoke assistido**: após deploy, agente dispara checklist (`smoke-api.sh`) e reporta no Slack.

### 3.4 Novidades em relação ao “só Claude na API”

- **Vários canais** sem reimplementar cada um em PHP.
- **Sessões e memória** por parceiro/conversa (DM scope `per-channel-peer`).
- **Cron/hooks** no gateway para rotinas leves sem novo cron PHP.
- **Multi-agente**: rota “comercial” vs “suporte técnico” com workspaces separados.

---

## 4. Riscos e limitações

| Risco | Mitigação sugerida |
|-------|-------------------|
| **Segurança** (tools com shell, credenciais) | Gateway só em loopback; acesso via Tailscale/SSH; `allowFrom` restrito; perfil de tools mínimo |
| **Duplicação** com Z-API inbox | OpenClaw **não** substitui persistência `wa_*` — só leitura/sugestão ou webhook de saída aprovada |
| **Custo de tokens** | Rate limit por agente; usar modelo menor para triagem; Claude só na geração final |
| **Operação** | Mais um serviço (systemd user unit); monitorar porta 18789; backups de `~/.openclaw/` |
| **LGPD / dados de condomínios** | Não enviar PII completo ao modelo sem política; anonimizar IDs em prompts |
| **Confusão de canais** | Não ligar o mesmo número WhatsApp ao OpenClaw e ao webhook Z-API sem desenho claro |

---

## 5. Arquitectura sugerida (fases)

```mermaid
flowchart LR
  subgraph canais [Canais]
    WA[WhatsApp Z-API]
    TG[Telegram interno]
  end
  subgraph openclaw [OpenClaw Gateway]
    GW[Gateway :18789]
    AG[Agente comercial]
  end
  subgraph aquaiot [AquaIOT v2 PHP]
    API[api/?action=]
    DB[(MySQL)]
  end
  WA -->|webhook existente| API
  TG --> GW
  GW -->|HTTPS + token interno| API
  API --> DB
  AG -->|skills read-only| API
```

### Fase 0 — Avaliação (1–2 dias)

1. VM ou homolog: `npm install -g openclaw@latest` e `openclaw onboard --install-daemon`.
2. Control UI em `http://127.0.0.1:18789/` (sem expor à Internet).
3. Um agente de teste com modelo Anthropic (reutilizar política de `CLAUDE_API_KEY`).

### Fase 1 — Ponte read-only com a API

1. Criar utilizador técnico ou **token de serviço** (novo) com permissões mínimas: `prop_get`, `orc_orcamentos_listar`, `wa_inbox_listar` (se existir).
2. Skill OpenClaw: HTTP GET/POST para `AQUAIOT_V2_PUBLIC_BASE/api/?action=…` com header de autenticação definido no projeto (evitar cookie de sessão de humano).
3. Caso de uso: “resumir proposta #123” só em ambiente homolog.

### Fase 2 — Geração de narrativa (alinhar MVP proposta)

1. Implementar primeiro **`prop_gerar_narrativa`** em PHP (`PropostaClaudeGenerator`) — fonte de verdade e auditoria na BD.
2. Opcional: OpenClaw chama essa action após revisão humana no Control UI (não duplicar prompt em dois sítios).
3. Manter **templates** (`PropostaNarrativaBuilder`) como fallback se a API Claude falhar.

### Fase 3 — WhatsApp assistido (não autónomo)

1. Webhook Z-API continua em `wa_zapi_webhook` → PHP grava mensagens.
2. Job ou hook OpenClaw: lê últimas N mensagens via API interna → sugere texto → vendedor cola no inbox (MVP já prevê “copiar link”; evoluir para “sugerir resposta”).
3. Só depois: envio automático com fila e aprovação explícita.

### Fase 4 — Alertas e cron

1. `cron_alertas.php` ou script fino emite POST para `hooks` do OpenClaw com payload mínimo (sistema_id, tipo, severidade).
2. Agente formata e envia para Telegram da equipa.

---

## 6. O que **não** recomendamos

- Substituir `mqtt_collector.php`, `coletor_rede.php` ou lógica de alertas críticos por agente.
- Expor o Gateway OpenClaw em `0.0.0.0` sem auth forte na Internet pública.
- Dar ao agente write access a `prop_aprovar`, `fin_*` ou admin sem confirmação humana.
- Segundo webhook WhatsApp no mesmo número sem documentar fluxo (conflito com Z-API).

---

## 7. Alternativas mais simples (antes de OpenClaw)

| Necessidade | Alternativa já no ecossistema AquaIOT |
|-------------|--------------------------------------|
| Narrativa da proposta | Completar `PropostaClaudeGenerator` + `prop_gerar_narrativa` em PHP |
| WhatsApp ao cliente | Integração directa Z-API no `prop_enviar` (fila + template) |
| Alertas internos | Web Push existente + e-mail SMTP |
| Chat interno admin | Continuar `ia.php` no painel |

**OpenClaw compensa** quando precisam de **vários canais**, **agentes com memória** e **automação conversacional** sem desenvolver cada integração em PHP.

---

## 8. Configuração mínima (referência)

```bash
# Homolog / VPS dedicado (não no docroot PHP)
npm install -g openclaw@latest
openclaw onboard --install-daemon
# Editar ~/.openclaw/openclaw.json — gateway.bind: loopback, auth token
```

Variáveis úteis no ambiente AquaIOT (`.env`), para skills que chamem a API:

```env
# Já existentes
CLAUDE_API_KEY=...
AQUAIOT_V2_PUBLIC_BASE=https://hmlg.aquaiot.com.br/public/aquaiot-v2

# Sugeridas para integração futura
# OPENCLAW_HOOK_SECRET=...          # validar webhooks PHP → OpenClaw
# AQUAIOT_SERVICE_API_TOKEN=...     # token só leitura para o agente
```

---

## 9. Sugestões de uso por perfil

| Perfil | Uso sugerido |
|--------|----------------|
| **Comercial** | Telegram pessoal: “status da proposta do condomínio X”; gerar bullet points antes de reunião |
| **Admin financeiro** | Perguntas em linguagem natural sobre orçamentos em aberto (API read-only) |
| **Suporte** | Resumo de chamado + últimas leituras de nível (links para dashboard) |
| **DevOps** | Pós-deploy: agente corre smoke e cola resultado no canal da equipa |

---

## 10. Critérios de decisão (go / no-go)

| Critério | Go se… |
|----------|--------|
| Volume WhatsApp | Equipa passa >30 min/dia a copiar/colar contexto |
| Narrativa IA | `prop_gerar_narrativa` em PHP insuficiente para fluxo multi-canal |
| Canais internos | Querem Telegram/Slack sem desenvolver bots PHP |
| Capacidade ops | Aceitam mais um daemon monitorizado (homolog primeiro) |

**No-go por agora** se o objectivo é só completar o MVP de proposta: priorizar **`PROPOSTA-COMERCIAL-IA.md`** em PHP.

---

## 11. Próximos passos recomendados

1. Fechar em PHP: `prop_gerar_narrativa`, CRUD conhecimento, WhatsApp no envio (itens já no backlog).
2. PoC OpenClaw em **homolog**, loopback, um canal (Telegram) + skill que chama `health` e `prop_listar` com token de serviço.
3. Documentar token de serviço em `deploy/concluido/CODE-REVIEW-API.md` quando existir.
4. Reavaliar Fase 3 após 2 semanas de uso interno do PoC.

---

## 12. Ligações no repositório

| Documento | Relação |
|-----------|---------|
| `deploy/pendente/PROPOSTA-COMERCIAL-IA.md` | MVP proposta; IA e WhatsApp pendentes |
| `deploy/concluido/ZAPI-INBOX-MVP.md` | Inbox actual (fonte de verdade mensagens) |
| `deploy/concluido/HTTP-EXTERNAL-INVENTORY.md` | Timeouts Anthropic / externos |
| `aquaiot-overview.md` | API, crons, estrutura v2 |
