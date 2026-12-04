# API Parceiros — estado e pendências (2026-07-23)

Spec: `API-PARCEIROS-EQUIPAMENTOS.md`.

---

## Homolog — fechado

| Fase | Estado |
|------|--------|
| F1–F3 + Nginx pretty URL | ✅ |

## Produção — cutover feito (código + DB)

| Item | Estado |
|------|--------|
| SQL + código F1–F3 | ✅ 2026-07-23 |
| Smoke `/api/v1/me` | ✅ 200 |
| Nginx pretty URL | ✅ (já responde; confirmar snippet no Hestia se necessário) |
| Vincular equipamentos ao piloto | ⏳ admin |
| F4 OAuth2 / LGPD | ⏳ |

Detalhe: `API-PARCEIROS-CUTOVER-PROD.md`

### URLs prod

- API: `https://aquaiot.com.br/aquaiot-v2/api/v1/me`
- Portal: `https://aquaiot.com.br/aquaiot-v2/portal-parceiro.php`
- Admin aba: **API Parceiros**

### Credenciais cutover (servidor)

- `/tmp/aq_partner_prod_key.txt`
- `/tmp/aq_partner_prod_portal_creds.txt`

---

## Pendente

- [ ] Vincular sistemas reais ao parceiro piloto (451 / 817 / 1742)
- [ ] Rodar key/senha para cofre seguro; trocar senha portal
- [ ] F4 (OAuth2, rotação, métricas, pen-test/LGPD)
- [x] F5.1 White label **portal** — admin branding + `portal-parceiro.php?p=` *(2026-07-23)*
- [x] F5.1d White label **dashboard** — `login.php?p=` + `dashboard.php` / `dashboard_nivel.php` *(2026-07-23)*
- [ ] F5.1b self-service + docs `?p=` / F5.2 domínio custom
- [ ] Monitor `aq_parceiro_api_log` 24h

*Actualizado: 2026-07-23 · cutover prod + levantamento F5 WL*
