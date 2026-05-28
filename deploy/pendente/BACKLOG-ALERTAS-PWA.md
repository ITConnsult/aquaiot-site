# Alertas e PWA — análise e backlog

**Âmbito:** `public_html/public/aquaiot-v2/` — `cron_alertas.php`, `aq_alertas`, `aq_alertas_disparados`, `api/actions/client.php`, `admin_config.php`, `push.php`, `lib/PushNotification.php`, `manifest.json`, `sw.js`, `includes/dashboard_page_shell.php`, `assets/js/dashboard-inline.js`.

**Objectivo:** registar o estado actual, lacunas conhecidas e trabalho futuro **em sequência sugerida**.

---

## 1. Síntese do estado actual

| Área | O quê |
|------|--------|
| **Regras de alerta** | Configuração por sistema em `aq_alertas` (níveis, vazamento, WAN/Mikrotik, bomba, janela de manutenção, dados parados, autonomia, etc.). CRUD admin: `admin_alertas_get` / `admin_alertas_save` em `api/actions/admin_config.php`. |
| **Cliente (dashboard)** | `alertas_get` em `api/actions/client.php` expõe **só** limiares de nível (sup/inf warn/crit) para alinhar UI com defaults ou valores gravados. |
| **Disparo** | `cron_alertas.php` (CLI, `flock`, heartbeat): Monitron **ou** ramo MCX/MDR; cooldown 30 min por `(sistema_codigo, tipo)`; registo em `aq_alertas_disparados`; Web Push via `PushNotification::enviarParaSistema` e, em vários tipos, também para **admins**. |
| **Push API** | `api/actions/push.php` — `push_subscribe` (upsert `aq_push_subscriptions`), `push_unsubscribe`, `push_status`, `push_test`; `require_plano(..., 'push')` se vier `sistema_codigo`. |
| **PWA** | `manifest.json`; `sw.js` (cache, fetch sem API, push, clique); shell `dashboard_page_shell.php` (manifest, Apple meta, VAPID só na variante **painel**); `dashboard-inline.js` regista SW, `togglePush`, `beforeinstallprompt`. |

---

## 2. Lacunas e riscos (referência)

1. **`pushsubscriptionchange` em `sw.js`:** o `fetch` para `push_subscribe` **não** envia `credentials: 'include'` — renovação automática da subscrição pode falhar sem cookie de sessão.
2. **VAPID vazio:** sem `VAPID_*` no `.env`, o subscribe no cliente falha; falta mensagem explícita no UI.
3. **`alertas_get` vs regras completas:** o cliente só vê limiares de **nível**; outras regras existem só no cron/admin — possível confusão operacional.
4. **Dependência do cron:** sem `cron_alertas.php` agendado e token Monitron válido, não há disparo de alertas de monitorização nem push associado.
5. **`manifest.json` — `screenshots`:** URL `/image/og-image.png` pode 404 conforme docroot.

---

## 3. Backlog (sequência sugerida)

Executar na ordem quando for dedicar sprint a alertas/PWA.

| # | Item | Notas |
|---|------|--------|
| **AP-1** | Corrigir `pushsubscriptionchange` em `sw.js` | Usar `fetch(..., { credentials: 'include', headers: { 'Content-Type': 'application/json' } })` e alinhar com requisitos de CSRF da API (se aplicável ao POST sem sessão no SW, documentar excepção ou token dedicado). |
| **AP-2** | Guard no cliente se `VAPID_PUBLIC_KEY` estiver vazio | Desactivar botão 🔔 ou mostrar toast “Configure VAPID no servidor”; evitar `subscribe` que rebenta sem mensagem clara. |
| **AP-3** | Webhook Asaas (se financeiro gateway em uso) | Marcar `fin_cobrancas` como pago ao confirmar pagamento — ver também `ORCAMENTO-FINANCEIRO-MELHORIAS.md` evoluções. |
| **AP-4** | Revisar `screenshots` no `manifest.json` | Apontar para URL existente sob `/aquaiot-v2/` ou remover até haver asset. |
| **AP-5** | (Opcional) Expandir `alertas_get` ou endpoint paralelo | Expor ao cliente um subconjunto **read-only** das regras activas (ex.: toggles de vazamento/WAN) para consistência com o cron — sem duplicar lógica de disparo no JS. |
| **AP-6** | Testes smoke / contrato | Estender `tests/ApiContractSmoke.php` ou script para `push_status` / `fin_gateway_status` com credenciais de teste. |
| **AP-7** | Documentar operação do cron | Referência crontab + `MONITRON_*` + log em `cron_alertas.php` header; link a partir deste doc ou `ONBOARDING-DESENVOLVEDORES.md`. |

---

## 4. Referências cruzadas

- Onboarding técnico geral: **`deploy/concluido/ONBOARDING-DESENVOLVEDORES.md`**.  
- Plano de arquitectura (B2.1 lock cron alertas): **`deploy/pendente/PLANO-ACAO-ARQUITETURA.md`**.  
- Endpoints públicos / CSRF: **`deploy/concluido/D2-ENDPOINTS-PUBLICOS.md`**.

---

*Última actualização: 2026-04-10.*
