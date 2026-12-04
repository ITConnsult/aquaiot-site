# Cutover API Parceiros → produção (2026-07-23)

## Feito automaticamente

| Item | Estado |
|------|--------|
| Backup pré-cutover | `private/backups/pre-partner-20260723-194156.sql` |
| SQL `aq_parceiro*` (11 tabelas + perfis) | ✅ DB `itconn13_aquaiot` |
| Código F1–F3 (sem AdminLTE) | ✅ `public_html/aquaiot-v2/` |
| Hooks `cron_alertas` / `coletor_rede` | ✅ |
| Aba admin + portal | ✅ assets **88** |
| `.env` `PARTNER_*` | ✅ `public_html/private/.env` |
| Parceiro piloto + key + user portal | ✅ |
| Smoke `GET /api/v1/me` | ✅ 200 (pretty URL já responde) |

**Não** foi feito: vincular equipamentos reais ao piloto (fazer no admin — sistemas activos: 451, 817, 1742).

## Credenciais (servidor — não versionar)

```text
/tmp/aq_partner_prod_key.txt          → API key live (mostrada 1×)
/tmp/aq_partner_prod_portal_creds.txt → portal login
```

Portal: https://aquaiot.com.br/aquaiot-v2/portal-parceiro.php  
Admin: https://aquaiot.com.br/aquaiot-v2/admin.php → **API Parceiros**

## Nginx (confirmar no Hestia prod)

Se ainda não estiver, colar em **aquaiot.com.br → Custom Nginx**:

```nginx
location /aquaiot-v2/api/v1/ {
    try_files $uri $uri/ /aquaiot-v2/api/v1/index.php?route=$uri&$args;
}
```

Socket PHP-FPM deste domínio: `unix:/run/php/php8.4-fpm-aquaiot.com.br.sock`  
(No snippet `try_files` acima **não** é preciso declarar o socket — o `location ~ \.php` do template trata o `index.php`.)

## Pós-cutover (seu lado)

1. Admin → vincular 1–2 `sistema_codigo` ao parceiro **piloto**
2. Guardar a key de `/tmp/aq_partner_prod_key.txt` em cofre (não e-mail plain)
3. Alterar senha do portal piloto
4. Monitorizar `aq_parceiro_api_log` nas primeiras 24h
5. **Não** reutilizar keys de homolog

## Script

`deploy/scripts/cutover-partner-api-prod.sh` (já executado).
