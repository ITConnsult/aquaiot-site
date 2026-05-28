# Orçamento e financeiro — análise e backlog de melhorias

**Âmbito:** `api/actions/orcamento.php`, `api/actions/financeiro.php`, `api/actions/faturas.php`, UI admin (`includes/admin_tabs/tab_orcamento.php`, `tab_financeiro.php`, `assets/js/admin-financeiro.js`), fluxo público `orcamento.php` / `orc_aprovacao_*`.

**Objectivo:** melhorias incrementais (segurança, integridade, UX e produto), **sem** reescrever o módulo.

---

## 1. O que já está sólido

| Área | Observação |
|------|------------|
| **Orçamento** | Separação admin / vendedor (`require_orc_admin`, `require_vendedor`); vendedor **não** vê `custo_unitario` no `orc_orcamento_get`; limite de desconto % para vendedor; bloqueio de edição após estados finais (regras em `orc_orcamento_salvar`). |
| **Aprovação pública** | Token 64 hex, validação de estado, validade, IP e nome do signatário; geração de comissões; push de notificação. |
| **Financeiro** | `require_admin()` no módulo; várias mutações com `audit_log` (pagamento, custo, serviço, cancelar cobrança). |
| **Integração orçamento → cobrança** | Em `orc_aprovacao_confirmar`, se existe `condominio_id`, insere linha em `fin_cobrancas` (competência mês corrente). |
| **Faturas (cliente)** | `require_perm` + `require_plano('faturas')`; armazenamento sob `STORAGE_PATH`; auditoria em upload/análise. |

---

## 2. Segurança e privacidade (prioridade alta)

| # | Problema / risco | Evidência / nota | Acção sugerida |
|---|------------------|------------------|----------------|
| **OF-1** | **`token_aprovacao` na listagem** | ~~`orc_orcamentos_listar` expunha o token a vendedores (inconsistência com `orc_orcamento_get`).~~ **Corrigido** em `api/actions/orcamento.php`: `unset` por linha quando `!$u['admin']`. | Manter teste de regressão no smoke quando existir utilizador vendedor. |
| **OF-2** | **Rate limit na aprovação pública** | ~~Sem `rl_check`.~~ **`orc_aprovacao_get`**: `rl_check` por IP (120/h) e por `hash(token)` (40/h). **`orc_aprovacao_confirmar`**: IP (60/h) + token (10/h). Ver `deploy/concluido/D2-ENDPOINTS-PUBLICOS.md`. | Afinar limites após métricas reais se houver 429 legítimos. |
| **OF-3** | **Conta demo e financeiro** | ~~Mutações sem bloqueio demo.~~ **`require_not_demo()`** em todas as acções mutáveis de `financeiro.php` (cobranças, custos, serviços, atrasos). | Conta demo continua a poder **ler** KPIs e listagens. |

---

## 3. Integridade de dados e operações

| # | Tema | Nota | Acção sugerida |
|---|------|------|----------------|
| **OF-4** | **Idempotência na aprovação** | ~~Corridas entre dois POST.~~ **`BEGIN` + `SELECT … FOR UPDATE` + `UPDATE … WHERE status='enviado'`** com verificação de `rowCount()` em `orc_aprovacao_confirmar`. | — |
| **OF-5** | **`fin_cobrancas` ao aprovar** | ~~Duplicar cobrança no reenvio.~~ Antes do `INSERT`, verifica se já existe linha com o mesmo `condominio_id`, `competencia` e `observacao` (`Orçamento {numero}`). | Opcional futuro: coluna `orcamento_id` em `fin_cobrancas` + índice único. |
| **OF-6** | **`fin_atualizar_atraso`** | ~~Sem auditoria.~~ **`audit_log`** com `linhas` = `rowCount()` do `UPDATE`; resposta JSON **`atualizadas`**; toast no admin mostra a contagem. | Cron documentado: opcional. |
| **OF-7** | **`fin_reabrir`** | ~~Auditoria sem alteração.~~ Só faz `audit_log` se o `UPDATE` alterar linhas; **422** se estado não for `pago`/`cancelado`. **`fin_cancelar`**: 404 se id inexistente (antes do `UPDATE`). **`fin_atualizar_vencimento`**: 404 se id inexistente. | — |
| **OF-8** | **`fin_gerar_mes`** | ~~Contagem `criadas` / `ignoradas` sem toast unificado quando ambos &gt; 0.~~ **Corrigido** em `admin-financeiro.js`: mensagem única quando há novas e já existentes. | — |

---

## 4. Produto e UX (diferenciação)

| # | Melhoria | Valor |
|---|-----------|-------|
| **OF-9** | **Ligação orçamento aprovado ↔ primeira mensalidade** | Caixa de ajuda em **`tab_orcamento.php`** (aprovar → converter lead → Financeiro → Gerar mês). Insert em `fin_cobrancas` com `condominio_id` mantém-se. |
| **OF-10** | **Reajuste de mensalidade (`reajuste_indice`)** | **`admin_reajuste_*`** corrigidos (percentual, preview com Δ, `reajuste_indice`, `require_not_demo` ao aplicar, auditoria). **Financeiro:** modal **`modalFinReajuste`** + botão “Reajuste…”. **Contratos:** campo índice opcional. |
| **OF-11** | **Boleto / PIX copia-e-cola** | Integração **Asaas** (`lib/AsaasClient.php`, `fin_gateway_status`, `fin_gateway_asaas_criar`, UI botão **Asaas**). Migração **`deploy/sql/fin-cobrancas-gateway.sql`**. Variáveis em **`deploy/README.md`**. **Checklist operacional:** secção **6** abaixo. |
| **OF-12** | **Exportação contabilística** | **`finExportCobrancasCsv()`** (`admin-financeiro.js`): CSV da competência seleccionada, UTF-8 BOM. |
| **OF-13** | **Dashboard financeiro** | API: **`cobranca_serie_6m`** em `fin_dashboard`. UI: painel após KPIs com tabela e barra proporcional. |
| **OF-14** | **Lucratividade** | **`total_comissoes_vendas`** em `fin_lucratividade` + nota no painel (comissões por `criado_em`, ≠ cancelada). |
| **OF-15** | **URL do link de aprovação** | **`AQUAIOT_V2_PUBLIC_BASE`** + **`aquaiot_v2_public_url()`** em `config.php`; e-mail em `orcamento.php`. Ver **`deploy/README.md`** (A3.2). |

---

## 5. Faturas (condomínio / plano)

| # | Melhoria | Nota |
|---|-----------|------|
| **OF-16** | **Competência e duplicidade** | Resposta JSON **`substituida`** (`rowCount() === 2` após `INSERT … ON DUPLICATE`) em **`fatura_upload`**. Unicidade na BD: manter índice único existente. |
| **OF-17** | **Custo IA** | **`fatura_analisar`**: `rl_check` por utilizador (24/dia) e por IP (48/dia), janela 24 h. Plano: continua **`require_plano(..., 'ia_analise')`** com **`upgrade`** em 403. |

---

## 6. Passos no servidor (activar gateway Asaas — OF-11)

Execute **nesta ordem** em cada ambiente (homolog, produção) onde quiser usar o botão **Asaas** em Financeiro → Cobranças.

1. **Base de dados**  
   Executar o script SQL **`deploy/sql/fin-cobrancas-gateway.sql`** na base de dados da aplicação aquaiot-v2.  
   - Correr **uma vez** por ambiente.  
   - Se o `ALTER TABLE` falhar com erro de coluna já existente, tratar como migração já aplicada.

2. **Ficheiro `.env`** (caminho típico: `public_html/private/.env`, conforme `config.php`)  
   - **`ASAAS_API_KEY`**: chave da API Asaas (conta sandbox ou produção).  
   - **`ASAAS_API_URL`**: em **produção** definir explicitamente `https://api.asaas.com/api/v3`. Em **sandbox**, pode omitir (o código assume `https://sandbox.asaas.com/api/v3`).  
   - Opcional **`ASAAS_FALLBACK_CPFCNPJ`**: apenas **dígitos** (11 = CPF ou 14 = CNPJ), para homologação quando ainda não há documento nos responsáveis do condomínio.

3. **Dados de cadastro (recomendado em produção)**  
   Garantir **CPF ou CNPJ** válido em pelo menos um **responsável activo** do condomínio (tabela `aq_cond_responsaveis`). Sem isso (e sem `ASAAS_FALLBACK_CPFCNPJ`), a criação da cobrança na API pode falhar.

4. **Verificação**  
   Recarregar o admin → **Financeiro → Cobranças**. Com migração aplicada e chave configurada, o botão **Asaas** deve surgir nas linhas com status **pendente** ou **atrasado**.  
   Referência das variáveis: **`deploy/README.md`** (secção *Asaas*).

---

## 7. Ordem sugerida de implementação (quick wins primeiro)

1. ~~**OF-1**~~ feito.  
2. ~~**OF-7** / **OF-6**~~ feito.  
3. ~~**OF-3**~~ feito.  
4. ~~**OF-4** / **OF-5**~~ feito (transação + anti-duplicado cobrança).  
5. ~~**OF-2**~~ feito. ~~**OF-8**–**OF-17**~~ feito.  
6. ~~**OF-10** / **OF-11**~~ Asaas + assistente de reajuste (2026-04-10). Evoluções: webhook Asaas para marcar `fin_cobrancas` como pago, outros PSPs.

---

## 8. Referências no plano de arquitectura

- Segurança API: **`deploy/concluido/CODE-REVIEW-API.md`** (novas acções em `orcamento` / `financeiro`).  
- URL canónica e links em e-mail: **`deploy/README.md`** (A3.2) + **OF-15**.  
- Testes: estender **`tests/ApiContractSmoke.php`** com uma rota `fin_dashboard` (admin) e `orc_orcamentos_listar` (vendedor) quando houver credenciais de teste.

---

## 9. Registo de implementação *(código)*

| Data | Alteração |
|------|-----------|
| **2026-04-10** | OF-1: `token_aprovacao` removido na listagem para não-admin. |
| **2026-04-10** | OF-3–OF-7, OF-4/OF-5: `financeiro.php` (demo, reabrir, atraso+audit, cancelar/vencimento, exclusões); `orc_aprovacao_confirmar` transacional + anti-duplicado `fin_cobrancas`; `admin-financeiro.js` toast de atrasos; **`AQV2_ADMIN_ASSETS_VER` → 6**. |
| **2026-04-10** | OF-2: `rl_check` em `orc_aprovacao_get` / `orc_aprovacao_confirmar`. `fin_custo_pagar` / `fin_servico_pagar`: 404, idempotência `already_paid`, só `pendente` → `pago`, `rowCount` + 409 em corrida. |
| **2026-04-10** | OF-8–OF-17: `fin_dashboard` + `cobranca_serie_6m`; `fin_lucratividade` + `total_comissoes_vendas`; `aquaiot_v2_public_url` + `AQUAIOT_V2_PUBLIC_BASE`; `fatura_upload` `substituida`; `fatura_analisar` `rl_check`; UI: CSV cobranças, série 6m, toasts Gerar mês, ajudas orçamento/financeiro/PIX; **`AQV2_ADMIN_ASSETS_VER` → 7**. |
| **2026-04-10** | OF-10/OF-11: `admin_reajuste_preview/aplicar` alinhados ao JS; modal reajuste no financeiro; Asaas (`ASAAS_*`, `fin_gateway_*`, `deploy/sql/fin-cobrancas-gateway.sql`); **`AQV2_ADMIN_ASSETS_VER` → 8**. |

---

*Documento criado para acompanhar análise de produto; atualizar após cada sprint que toque nestes módulos.*
