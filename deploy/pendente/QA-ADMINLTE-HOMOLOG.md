# QA AdminLTE 4 — abas do painel (homolog)

Relatório do smoke **automático** das **19 abas** do `admin_lte.php` em homolog.

**Data:** 2026-06-11  
**Ambiente:** `https://hmlg.aquaiot.com.br/aquaiot-v2/admin_lte.php`  
**Script:** `tests/AdminLteTabsSmoke.php` (+ `tests/AdminLteInvokeOne.php`)

---

## Como reproduzir

```bash
cd /home/itconn13/web/hmlg.aquaiot.com.br/public_html/public/aquaiot-v2
php tests/AdminLteTabsSmoke.php
# ou
bash deploy/scripts/smoke-admin-lte.sh   # wrapper (repo deploy na raiz hmlg)
```

Exit **0** = 111 checks OK. Exit **1** = lista de falhas em STDOUT.

---

## Resultado automático (2026-06-11)

| Bloco | Checks | Estado |
|-------|--------|--------|
| 1. Secções HTML (`sec-*` + partials) | 20 | ✅ |
| 2. Syntax JS (node --check) | 21 ficheiros | ✅ |
| 3. Handlers `switchTab` / `Lte*` | 19 abas | ✅ |
| 4. API init por aba (admin simulado CLI) | 51 chamadas | ✅ |
| **Total** | **111** | **✅ PASS** |

---

## Matriz por aba

| Aba | Secção | JS init | APIs smoke (init) | Auto |
|-----|--------|---------|-------------------|------|
| Visão Geral | `sec-visaogeral` | `LteVg` | 12 endpoints (cards + KPIs) | ✅ |
| Clientes | `sec-clientes` | `LteClientes` | `admin_clientes` | ✅ |
| Administradores | `sec-admins` | `LteAdmins` | `admin_clientes` | ✅ |
| Contratos | `sec-contratos` | `LteCon` | stats, cond list, planos, sistemas | ✅ |
| Chamados | `sec-chamados` | `LteCham` | stats + `chamado_listar` | ✅ |
| WhatsApp | `sec-whatsapp` | `LteWa` | clientes, stats, threads, regras | ✅ |
| Financeiro | `sec-financeiro` | `LteFin` | dashboard + cobranças mês | ✅ |
| Orçamento | `sec-orcamento` | `LteOrc` | catálogo + listagem orçamentos | ✅ |
| Instagram | `sec-instagram` | `LteIg` | conta, insights, posts | ✅ |
| Blog | `sec-blog` | `blogLoadPosts` | `blog_post_listar` | ✅ |
| Sistemas | `sec-sistemas` | `LteSis` | `admin_sistemas_monitron` | ✅ |
| Configuração | `sec-config` | `LteCfg` | sistemas, `io_config_get`, `admin_config_get` | ✅ |
| Manutenção | `sec-manutencao` | `LteManut` | sistemas + condomínios | ✅ |
| Histórico | `sec-historico` | `LteHist` | sistemas + IO config | ✅ |
| Rede | `sec-rede` | `LteRede` | `rede_dispositivos_listar` | ✅ |
| Planos | `sec-planos` | `LteSis.initPlanos` | `admin_planos_listar` | ✅ |
| Perfis | `sec-perfis` | `LteSis.initPerfis` | `admin_perfis_listar` | ✅ |
| Auditoria | `sec-auditoria` | `LteSis.initAuditoria` | `admin_auditoria` | ✅ |
| Segurança | `sec-seguranca` | `LteSis.initSeguranca` | `admin_rl_list` | ✅ |

---

## Bug corrigido durante o QA

| Problema | Causa | Correção |
|----------|-------|----------|
| Aba **Blog** — HTTP 500 em `blog_post_listar` | Faltavam `lib/Seo/GoogleSearchConsoleNotifier.php` e `GoogleServiceAccountToken.php` em homolog (existiam só em prod) | Cópia de `lib/Seo/*` prod → homolog |

---

## Fora do scope do smoke automático

O script **não** substitui teste manual no browser (layout, modais, GridStack, CRUD completo). Pendente com sessão real:

- [ ] Login admin → consola sem erros em cada aba
- [ ] Visão geral: arrastar/redimensionar cards GridStack; persistência layout
- [ ] Clientes: criar/editar/desativar; CEP
- [ ] Contratos: detalhe condomínio, bombas, QR
- [ ] Chamados: responder, mudar status
- [ ] WA: enviar mensagem, vincular cliente, regras
- [ ] Orçamento: criar orçamento, proposta, PDF
- [ ] IG: fluxo OAuth / publicar (depende Meta)
- [ ] Blog: gerar IA, publicar artigo
- [ ] Sistemas: MCX sync, ficha, alertas
- [ ] Config: preview/envio Monitron, backup
- [ ] Manutenção: registo + fornecedores
- [ ] Histórico: busca nível + export CSV alertas
- [ ] Rede: testar dispositivo, backup MikroTik
- [ ] ACL limitado (admin só WA/IG/Blog): menu filtrado

---

## Referências

- `deploy/pendente/ADMINLTE4-PILOTO-HOMOLOG.md` — checklist Fase A §6
- `tests/ApiContractSmoke.php` — contrato API geral (health, login, CSRF)

---

*Status: smoke automático **PASS**; browser manual **pendente**.*
