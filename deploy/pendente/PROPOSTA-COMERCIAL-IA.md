# Proposta comercial IA — especificação (MVP)

**Status:** MVP web operacional (orçamento + proposta pública + assinatura); **IA Claude** e CRUD conhecimento pendentes  
**Última actualização checklist:** 2026-05-19  
**Público do documento:** produto, comercial, desenvolvimento  
**Referências:** `aquaiot-overview.md`, `deploy/README.md`, módulo `orc_*` + `orcamento.php`

---

## 0. Checklist de implementação (estado actual)

Legenda: ✅ feito · 🟡 parcial · ⬜ pendente

### Resumo (2026-05-19)

| Bloco | Estado |
|-------|--------|
| Infra + composição individualização | ✅ |
| Wizard + orçamento + lista + envio | ✅ |
| Web pública + assinatura + tracking | ✅ |
| Narrativa por **templates** (`PropostaNarrativaBuilder`) | 🟡 |
| Narrativa por **Claude** | ⬜ |
| Conhecimento comercial (CRUD + prompt) | ⬜ |
| Outros tipos de solução (seeds composição) | ⬜ |

### Infraestrutura e dados

| Item | Estado | Notas |
|------|--------|--------|
| SQL `deploy/sql/proposta-comercial.sql` | ✅ | `prop_tipos_solucao`, `prop_solucao_*`, `prop_propostas`, `prop_conhecimento_itens` |
| Patches colunas | ✅ | `proposta-textos-narrativa-2026.sql`, `proposta-dia-vencimento-mensalidade-2026.sql`, `proposta-assembleia-2026.sql`, `orc-dias-disponibilidade-equipamentos-2026.sql` |
| `lib/PropostaComercial/proposta_schema.php` | ✅ | `proposta_public_ensure_colunas()` na API e `proposta.php` |
| Runner `deploy/run_proposta_comercial_migration.php` | ✅ | `php deploy/run_proposta_comercial_migration.php` |
| API `api/actions/proposta_comercial.php` + `action_groups/30-business.php` | ✅ | Ver lista de actions abaixo |
| `PropostaSolucaoRepository` / `PropostaSolucaoComposer` | ✅ | Dedupe despesas; MO × unidades; `exibir_a_partir_de` |
| `PropostaService.php` | ✅ | Estados públicos; consultor = vendedor do **orçamento** |
| `PropostaNarrativaBuilder.php` | 🟡 | Templates + `textos_narrativa_json`; **sem Claude** |
| Seed **individualização** | ✅ | Outros tipos: só registo em `prop_tipos_solucao`, sem itens de composição |
| `prop_objetivo_kit_map` / `orc_precos_individualizacao` | ⬜ | Catálogo `orc_*` + override por linha |
| Documentar em `aquaiot-overview.md` | ✅ | Secção BD + `proposta_comercial.php` |

### Painel admin (Orçamentos)

| Item | Estado | Notas |
|------|--------|--------|
| Sub-aba **Composição** | ✅ | Itens/MO/despesas + sub-aba **Textos da proposta** por tipo |
| Sub-aba **Proposta IA** (wizard) | ✅ | Cliente, e-mail, telefone, mensalidade, campos individualização |
| Pré-visualizar / Gerar rascunho | ✅ | `persistirSecoesNarrativa` no envio (templates) |
| Lista propostas (enviar, copiar link) | ✅ | |
| Edição textos **por tipo** | ✅ | `prop_textos_narrativa_get` / `_salvar` |
| Edição secções **por proposta** | ⬜ | Falta `prop_salvar_secoes` |
| CRUD **Conhecimento comercial** | ⬜ | Seed SQL (2 itens); usado no preview da composição |
| Tom formal / WhatsApp | 🟡 | Gravados em `prop_propostas`; narrativa não usa (IA pendente) |
| Orçamento: endereço, prazo disponibilidade equipamentos | ✅ | `dias_disponibilidade_equipamentos` no modal orçamento |

### API implementadas

`prop_tipos_listar`, `prop_composicao_get`, `prop_compor_preview`, `prop_criar_rascunho`, `prop_listar`, `prop_get`, `prop_enviar`, `prop_aprovacao_get`, `prop_aprovar`, `prop_registrar_pdf`, `prop_item_catalogo_salvar`, `prop_item_criar`, `prop_item_excluir`, `prop_mao_obra_salvar`, `prop_despesa_salvar`, `prop_textos_narrativa_get`, `prop_textos_narrativa_salvar`

Sincronização: `orc_orcamento_salvar` actualiza `validade` em `prop_propostas` quando aplicável.

### API / fluxo pendente

| Item | Estado | Notas |
|------|--------|--------|
| `prop_conhecimento_listar` / `_salvar` | ⬜ | |
| `prop_wizard_opcoes` | ⬜ | |
| `prop_gerar_narrativa` (Claude) | ⬜ | `PropostaPromptBuilder` + `PropostaClaudeGenerator` |
| `prop_salvar_secoes` / `prop_regenerar_secao` | ⬜ | Edição por proposta |
| Estados `gerando_ia`, `pronto_envio` | ⬜ | `revisao` no enum, sem transição automática |
| «A partir de» na proposta **pública** | ⬜ | ✅ no preview admin |

### Web cliente (`proposta.php?t=`)

| Item | Estado | Notas |
|------|--------|--------|
| Marca + secções narrativas | ✅ | Comparativo antes/depois (individualização) |
| Resumo: consultor, endereço, validade | ✅ | Consultor = vendedor do orçamento |
| Condições comerciais (dados do orçamento) | ✅ | Pagamento, desconto, prazos, mensalidade |
| Investimento (`orc_itens`, só PHP) | ✅ | Preços não vêm da narrativa |
| Assinatura + e-mail + telefone | ✅ | |
| Dia vencimento mensalidade (5 / 10 / 15) | ✅ | `fin_cobrancas` na aprovação |
| Assembleia (sim/não + data) ao baixar PDF | ✅ | Modal antes de `window.print()`; API `prop_registrar_pdf`; `tera_assembleia`, `data_assembleia`, `pdf_baixado_em` |
| Baixar PDF (impressão) na proposta pública | ✅ | `window.print()` + CSS `@media print` |
| Tracking / expiração | ✅ | Check on load |
| E-mail no envio | 🟡 | Se `cliente_contato` for e-mail; validade = `orc_orcamentos.validade` |
| WhatsApp automático | ⬜ | Copiar link manual na lista admin |

### Pós-MVP

| Item | Estado | Notas |
|------|--------|--------|
| PDF export (servidor / Dompdf) | ⬜ | Impressão no browser ✅ |
| Rate limit IA | ⬜ | |
| Cron diário `expirado` | ⬜ | Só verificação ao abrir o link |
| Financeiro recorrente | 🟡 | 1ª cobrança mensalidade em `prop_aprovar` |

### Composição individualização — regras de negócio

- [x] Medição escolha única (hidrômetro+sensor ou só sensor)
- [x] Gateway mín. 1; transmissor obrigatório (fórmula torres × andares)
- [x] MO × unidades; despesas com dedupe
- [ ] Ligar linhas ao catálogo `orc_*` (operacional; API `prop_item_catalogo_salvar` disponível)

### Próximos passos (ordem actualizada)

1. Catálogo `orc_*` + teste fluxo individualização completo (preview → rascunho → enviar → link).
2. Seeds composição: bombas, monitoramento, pacote completo.
3. «A partir de» na tabela **Investimento** da proposta pública.
4. Claude + `prop_gerar_narrativa` + uso de `tom_*` e `prop_conhecimento_itens`.
5. CRUD conhecimento + `prop_salvar_secoes` por proposta.
6. Documentar em `aquaiot-overview.md`.
7. PDF, rate limit, cron expirado (backlog).

**Ficheiros principais:** `deploy/sql/proposta-comercial.sql`, `deploy/sql/patches/*`, `lib/PropostaComercial/*`, `api/actions/proposta_comercial.php`, `proposta.php`, `includes/proposta_cliente_page.php`, `includes/admin_tabs/tab_orcamento.php`, `assets/js/admin-financeiro.js`.

---

## 1. Decisões de produto (fechadas)

| Tema | Decisão |
|------|---------|
| **Quem usa** | Apenas equipa interna: **vendedor** e **admin** (painel v2). Sem self-service para síndico. |
| **Entrega ao cliente** | **Página web** (link com token), marca alinhada à landing. |
| **Validade** | **30 dias** (ou data do orçamento); após expirar, estado `expirado` — cliente pede **nova proposta**. |
| **Assinatura** | **Obrigatória** (nome, e-mail, telefone, aceite); dia de vencimento da mensalidade (5/10/15) se houver mensalidade. |
| **Visualização** | Registar **primeira visualização** e contagem; admin vê no painel. |
| **Preços** | **Automáticos** a partir do catálogo `orc_*`; exibir **faixas** (“a partir de…”) quando aplicável. |
| **Individualização** | Preço por unidade via catálogo ou override por linha (`preco_venda_override`). |
| **Objetivos** | `individualizacao`, `automacao_bombas_nivel`, `monitoramento_basico`, `pacote_completo`, `outro`. |
| **Tom / idioma** | Checkboxes na criação; **pendente** integração com Claude. |
| **Integração MVP** | **Obrigatório** `orc_orcamentos` + `orc_itens`; proposta 1:1 com orçamento. |

---

## 2. Visão do fluxo (MVP)

```
[Admin/Vendedor]  Wizard → orc_orcamento + orc_itens + prop_propostas
       │
       ├─► Composição prop_* (individualização completa; outros tipos: seed pendente)
       │
       ├─► Narrativa: templates (PropostaNarrativaBuilder) → secoes_json
       │         [PENDENTE: Claude + conhecimento comercial no prompt]
       │
       └─► Enviar: token, e-mail (se aplicável), link proposta.php?t=

[Cliente]  Visualização registada → lê narrativa + investimento (PHP)
           Assina (prop_aprovar) → orçamento aprovado + fin_cobrancas (mensalidade)

[Admin]   Lista: rascunho | enviado | visualizado | aprovado | expirado
```

**Implementado hoje:** fluxo sem Claude; narrativa por templates editáveis por tipo de solução.

**Reutilização:** `orcamento.php` (legado), `prop_aprovacao_get` / `prop_aprovar`, padrão de rate limit em `deploy/concluido/D2-ENDPOINTS-PUBLICOS.md`.

---

## 3. Fases de implementação

Estado por fase (2026-05-19):

| Fase | Estado | Notas |
|------|--------|--------|
| **A** Dados e catálogo | 🟡 | SQL + seeds individualização ✅; `prop_objetivo_kit` / `orc_precos_individualizacao` ⬜ |
| **B** Conhecimento comercial | ⬜ | Tabela + seed; sem UI CRUD |
| **C** Wizard + orçamento | 🟡 | Wizard + `prop_criar_rascunho` ✅; estados `gerando_ia`/`pronto_envio` ⬜; «a partir de» público ⬜ |
| **D** IA narrativa | 🟡 | Templates ✅; Claude ⬜ |
| **E** Web cliente | ✅ | Inclui extras: mensalidade, vencimento, endereço, condições do orçamento |
| **F** Envio | 🟡 | E-mail + link ✅; WhatsApp auto ⬜ |
| **G** PDF | ⬜ | Backlog |

### Fase A — Dados e catálogo (P0)

| # | Entregável | Estado |
|---|------------|--------|
| A1 | SQL + `prop_propostas` 1:1 `orc_orcamentos` | ✅ |
| A2 | Preço por unidade / «a partir de» | 🟡 | Flag `exibir_a_partir_de`; tabela dedicada ⬜ |
| A3 | Seed objetivos → kits / `PLANS` | ⬜ |

### Fase B — Base de conhecimento (P1)

| # | Entregável | Estado |
|---|------------|--------|
| B1–B4 | UI CRUD + tags + import PLANS | ⬜ |

### Fase C — Wizard + geração orçamento (P1)

| # | Entregável | Estado |
|---|------------|--------|
| C1 | Formulário wizard | ✅ |
| C2 | `prop_criar_rascunho` | ✅ |
| C3 | «A partir de» na UI | 🟡 |
| C4 | Estados `gerando_ia` → `revisao` → `pronto_envio` | ⬜ |

### Fase D — IA narrativa (P1)

| # | Entregável | Estado |
|---|------------|--------|
| D1 | `PropostaPromptBuilder` + `PropostaClaudeGenerator` | ⬜ |
| D2 | JSON secções + edição | 🟡 | Templates + `prop_textos_narrativa_*`; sem Claude |
| D3 | Regras anti-alucinação preços | ✅ | Investimento só PHP |
| D4 | `prop_regenerar_secao` | ⬜ |

### Fase E — Web cliente (P1)

| # | Entregável | Estado |
|---|------------|--------|
| E1–E5 | `proposta.php`, narrativa, tracking, assinatura, expiração | ✅ |
| E6 | Painel admin badges | ✅ |

### Fase F — Envio (P2)

| # | Entregável | Estado |
|---|------------|--------|
| F1 | `prop_enviar` + e-mail | 🟡 |
| F2 | WhatsApp | ⬜ |
| F3 | `rl_check` / `prop_log` | 🟡 |

### Fase G — PDF

| # | Entregável | Estado |
|---|------------|--------|
| G1 | Export PDF | ⬜ |

---

## 4. Modelo de dados (rascunho)

```sql
-- Proposta narrativa (1:1 com orçamento no MVP)
prop_propostas (
  id, orcamento_id UNIQUE NOT NULL,
  token CHAR(64) UNIQUE,
  tipo_solucao_id, wizard_json, composicao_snapshot_json,
  secoes_json JSON,
  tom_formal TINYINT, tom_resumo_whatsapp TINYINT,
  unidades, torres, reservatorios, possui_hidrometro_compativel, complexidade_mao_obra,
  status ENUM('rascunho','revisao','enviado','visualizado','aprovado','expirado','cancelado'),
  validade DATE, enviado_em, visualizado_em, visualizacoes,
  ip_primeira_visualizacao, aprovado_em, nome_assinante,
  assinante_email, assinante_telefone, dia_vencimento_mensalidade,
  ip_aprovacao, vendedor_id, criado_por, criado_em, atualizado_em
)

orc_orcamentos (campos relevantes à proposta)
  cliente_endereco, mensalidade_proposta, dia_vencimento_mensalidade,
  dias_disponibilidade_equipamentos, dias_execucao, condicao_pagamento, ...

prop_conhecimento_itens (...)
prop_tipos_solucao.textos_narrativa_json  -- templates por tipo
```

Patches: ver `deploy/sql/patches/`.

---

## 5. API (actions)

| Action | Auth | Estado | Descrição |
|--------|------|--------|-----------|
| `prop_tipos_listar`, `prop_composicao_get`, `prop_compor_preview` | vendedor | ✅ | Composição |
| `prop_criar_rascunho` | vendedor | ✅ | Wizard → orc + prop |
| `prop_listar`, `prop_get`, `prop_enviar` | vendedor | ✅ | Operação |
| `prop_textos_narrativa_get` / `_salvar` | admin | ✅ | Templates por tipo |
| `prop_aprovacao_get`, `prop_aprovar` | público | ✅ | Web cliente |
| `prop_item_*`, `prop_mao_obra_salvar`, `prop_despesa_salvar` | admin | ✅ | Composição |
| `prop_conhecimento_listar` / `_salvar` | admin | ⬜ | |
| `prop_wizard_opcoes` | vendedor | ⬜ | |
| `prop_gerar_narrativa` | vendedor | ⬜ | Claude |
| `prop_salvar_secoes` / `prop_regenerar_secao` | vendedor | ⬜ | Por proposta |

Registo: `api/action_groups/30-business.php`.

---

## 6. UI admin (esboço)

**Implementado:**

- Orçamentos → **Composição** (itens + textos por tipo)
- Orçamentos → **Proposta IA** (wizard + lista + enviar)
- Modal orçamento: endereço, mensalidade, dias disponibilidade equipamentos

**Pendente:**

- Sub-aba **Conhecimento comercial** (CRUD)
- Drawer edição de secções **por proposta** (rich text)

---

## 7. Regras de negócio

1. Não enviar sem `orc_orcamentos.id` e ≥ 1 item em `orc_itens`. ✅
2. Individualização: quantidades e MO conforme composição. ✅
3. Validade: usa `orc_orcamentos.validade` no envio (não força +30d se orçamento já tem data). 🟡
4. Após expirado: sem assinatura. ✅
5. Aprovação: só `enviado`/`visualizado` e não expirado. ✅
6. Vendedor: permissão pelo vendedor do **orçamento**. ✅
7. Mensalidade: se > 0, cliente escolhe dia vencimento 5, 10 ou 15. ✅
8. IA: rate limit e prompt — ⬜.

---

## 8. Critérios de aceite MVP (checklist)

- [ ] Vendedor cria proposta em &lt; 5 min (wizard + revisão + envio) — possível com templates; revisão por proposta limitada.
- [x] Sistema gera **`orc_orcamento`** com itens conforme composição.
- [x] Individualização: unidades + gateway + transmissor.
- [x] Cliente abre link web com **marca landing**.
- [x] Admin vê **visualizado** após primeira abertura.
- [x] Cliente **assina**; orçamento `aprovado` com nome, e-mail, telefone, IP.
- [x] Após validade, link **expirado** sem assinatura.
- [ ] Checkboxes de **tom** alteram texto (depende de Claude).
- [x] Preços na página batem com `orc_itens` (investimento só PHP; narrativa não inventa valores).

---

## 9. Ordem de desenvolvimento recomendada

1. Catálogo `orc_*` + fluxo individualização em produção.
2. Seeds composição (bombas, monitoramento, pacote).
3. «A partir de» na proposta pública.
4. **B + D** — conhecimento comercial + Claude.
5. `prop_salvar_secoes` + estados `gerando_ia` / `pronto_envio` (se ainda necessários).
6. **F2 + G** — WhatsApp e PDF (backlog).

Estimativa restante para «Proposta IA» completa (Claude + conhecimento + outros tipos): **2–3 semanas** dev.

---

## 10. Riscos

| Risco | Mitigação |
|-------|-----------|
| IA contradiz preços | Secção investimento **só PHP** ✅ |
| Duplicar `orcamento.php` vs `proposta.php` | Link oficial `proposta.php?t=` ✅ |
| Custo Claude | Rate limit + regenerar secções ⬜ |
| Assinatura / mensalidade | Checkbox + dia vencimento + `fin_cobrancas` ✅ |
| Doc desactualizada | Este checklist (2026-05-19) |

---

## 11. Documentação a actualizar

- [ ] `aquaiot-overview.md` — secção comercial + actions `prop_*`.
- [x] `deploy/REFERENCIA-PROJETO.md` — link para este ficheiro.
- [x] `deploy/pendente/ORCAMENTO-FINANCEIRO-MELHORIAS.md` — cruzamento `fin_cobrancas` (1ª mensalidade em `prop_aprovar`).

---

*Versão 1.1 — checklist actualizado 2026-05-19: MVP web e templates narrativos operacionais; Claude, conhecimento CRUD e composição dos outros tipos de solução permanecem pendentes.*
