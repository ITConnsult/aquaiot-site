# CSP em staging (D2.1) — report-only primeiro

**Objetivo:** reduzir XSS refletido/armazenado sem partir **scripts inline** e **Chart.js** já usados no v2.

**Critério de pronto do plano:** header ativo **apenas em homolog/staging** até a equipa validar relatórios CSP.

---

## Passo 1 — `Content-Security-Policy-Report-Only`

Não bloqueia; envia violações para um endpoint (ou só consola do browser).

### Implementação PHP (aquaiot-v2)

- Ficheiro: `public_html/aquaiot-v2/lib/SecurityHeaders.php`
- Chamada automática no fim de `config.php` (`aquaiot_send_security_headers()`).
- **Ativo quando:** `APP_ENV` é `staging` ou `homolog`, **ou** `CSP_REPORT_ONLY=1` (ou `true`/`yes`) no `.env`.
- **Não envia** em scripts sob `.../api/` (respostas JSON).
- **Páginas HTML sem `config.php`:** incluir `require_once .../config.php` antes de qualquer output (ex.: `login.php`, `redefinir_senha.php`).
- Política inclui `fonts.googleapis.com` e `fonts.gstatic.com` (Google Fonts usados no v2), além de `cdn.jsdelivr.net` (Chart.js).

Exemplo **Nginx** (ajustar `server_name` e incluir apenas no bloco de homolog; opcional se o header já for enviado pelo PHP):

```nginx
add_header Content-Security-Policy-Report-Only "default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self' data:; connect-src 'self' https://clientapi.monitron.tron-ce.com.br; frame-ancestors 'self'; base-uri 'self'; form-action 'self'" always;
```

- **`unsafe-inline`:** provisório — lista o que o relatório acusa; depois migrar para nonces/hashes em ficheiros críticos.
- **`cdn.jsdelivr.net`:** ajustar se o front usar outro CDN.
- **`connect-src`:** incluir origem da API Monitron e do próprio host (Web fetch).

---

## Passo 2 — Relatórios

1. Abrir admin + dashboard + orçamento em staging com DevTools → separador CSP / consola.
2. Corrigir origens em falta (whitelist mínima).
3. Quando **zero violações críticas** durante 1–2 semanas, considerar `Content-Security-Policy` (enforcement) em **subconjunto** de páginas (ex.: só `login.php`).

---

## Passo 3 — Produção

- Só após homolog estável; alteração coordenada com **D1.2** se novos domínios forem necessários em `connect-src`.

---

*Alinhado a `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` (D2.1).*
