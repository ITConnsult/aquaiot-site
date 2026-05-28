# WhatsApp Inbox — Guia do Usuário Final

Este guia é para a equipa de atendimento que usa a aba **WhatsApp Inbox** no painel Admin.

---

## 1) Como aceder

1. Entrar no painel Admin (`/aquaiot-v2/admin.php`).
2. No menu lateral, clicar em **WhatsApp Inbox**.

---

## 2) Estrutura da tela

### Coluna esquerda — lista de conversas

- Mostra as conversas por prioridade operacional.
- Cada linha mostra:
  - nome/telefone do contato,
  - status da conversa,
  - preview da última mensagem,
  - contador de não lidas (quando existir).

Filtros disponíveis:

- **Busca** por nome, telefone ou assunto.
- **Status** (`nova`, `em_andamento`, `aguardando_cliente`, `resolvida`, `arquivada`).
- **Responsável** (admin atribuído).
- **Apenas não lidas**.

### Painel direito — conversa selecionada

- Cabeçalho com contato e telefone.
- Campos de gestão:
  - **Responsável**,
  - **Status**,
  - **Assunto interno**.
- Histórico de mensagens (entrada/saída).
- Composer para envio + respostas rápidas.

---

## 3) Fluxo recomendado de atendimento

1. Abrir conversa da fila.
2. Definir **responsável** (se ainda não tiver).
3. Mudar status para **em_andamento**.
4. Responder o cliente.
5. Se estiver pendente do cliente, usar **aguardando_cliente**.
6. Após conclusão, marcar **resolvida** (ou **arquivada** quando necessário).

---

## 4) Atalhos de teclado

- `J` / `K` → navegar na fila (próxima/anterior).
- `Enter` (no campo de mensagem) → enviar.
- `Shift + Enter` → quebra de linha no texto.
- `Ctrl + Enter` (ou `Cmd + Enter` no Mac) → enviar rápido.
- `Alt + R` → atualizar a fila manualmente.

---

## 5) A tela atualiza automaticamente?

**Sim.**

- Quando a aba **WhatsApp Inbox** está aberta/ativa, a lista de conversas é atualizada automaticamente a cada **15 segundos**.
- O badge de não lidas no menu lateral é atualizado a cada **30 segundos**.
- Também é possível clicar em **Atualizar** para forçar refresh imediato.

> Observação: nesta fase, a atualização é por polling (intervalo), não websocket em tempo real instantâneo.

---

## 6) Como saber se chegou mensagem nova

- Contador de não lidas aparece:
  - na própria conversa (lista),
  - no badge da sidebar.
- Conversas com não lidas sobem na prioridade da fila.

---

## 7) Boas práticas da equipa

- Sempre atribuir responsável para evitar mensagens sem dono.
- Usar assunto interno curto e objetivo (ex.: “Falha bomba bloco B”).
- Evitar fechar sem resposta final ao cliente.
- Usar respostas rápidas como base, mas personalizar quando necessário.

---

## 8) Limitações atuais (fase MVP/Fase 3 parcial)

- **Anexos/media**: não há envio de imagem/PDF/áudio pela UI (apenas texto).
  - **Impacto**: atendimento que depende de documento/foto precisa migrar para o app WhatsApp.
  - **Mitigação atual**: usar a inbox para triagem e negociação; quando precisar de anexo, orientar o cliente no canal oficial e registrar resumo no assunto/status.
  - **Próxima evolução sugerida**: botão de upload + endpoint de envio media na Z-API e render básico no histórico.

- **Confirmação de entrega/leitura (parcial)**: já existe atualização de status por webhook (`sent`/`delivered`/`read`/`failed`) para mensagens de saída.
  - **Impacto atual**: melhora o acompanhamento operacional (especialmente follow-up), mas depende da Z-API realmente enviar os eventos para todos os casos.
  - **Mitigação atual**: manter rotina de follow-up por tempo quando não houver mudança de status.
  - **Próxima evolução sugerida**: exibir indicador visual dedicado por mensagem (ex.: duplo check/“lida em hh:mm”) e painel de métricas por taxa de entrega/leitura.

- **Distribuição automática e SLA avançado**: roteamento ainda é manual por responsável.
  - **Impacto**: depende de disciplina da equipa para evitar fila sem dono.
  - **Mitigação atual**: regra operacional obrigatória — toda conversa nova deve receber responsável e status em até X minutos.
  - **Próxima evolução sugerida**: auto-atribuição por round-robin/capacidade, fila por prioridade e alerta de SLA vencido.

### Prioridade recomendada das próximas entregas

1. **Auto-atribuição + SLA** (escala de equipa).
2. **Envio de media** (compliance e experiência completa).
3. Indicadores visuais de **status por mensagem** + métricas de entrega/leitura.

