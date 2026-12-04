# AquaIOT Partner API v1 — snippet Nginx (Hestia)

Colar em **Hestia → Web → hmlg.aquaiot.com.br → Edit → Nginx → Custom Nginx Configuration**
(ou ficheiro `nginx.conf_partner_api` criado pelo painel; pasta é root-only).

Repetir em `aquaiot.com.br` no cutover.

```nginx
# Pretty URLs Partner API v1
location ^~ /aquaiot-v2/api/v1/ {
    # ficheiros reais (index.php, .htaccess docs se houver)
    try_files $uri $uri/ @aquaiot_partner_v1;
}

location @aquaiot_partner_v1 {
    include /etc/nginx/fastcgi_params;
    fastcgi_index index.php;
    # passa o path residual em ?route=
    set $aq_route $uri;
    if ($aq_route ~*^/aquaiot-v2/api/v1(/.*)$) {
        set $aq_route $1;
    }
    if ($aq_route = "") {
        set $aq_route "/";
    }
    fastcgi_param SCRIPT_FILENAME $document_root/aquaiot-v2/api/v1/index.php;
    fastcgi_param QUERY_STRING route=$aq_route&$query_string;
    fastcgi_pass %backend_lsnr%;
}
```

**Nota:** em templates Hestia o `fastcgi_pass` usa o socket PHP-FPM do domínio — no custom snippet do painel, copie o mesmo `fastcgi_pass` que já aparece no `nginx.ssl.conf` do domínio (ex.: `127.0.0.1:900x` ou unix socket).

### Alternativa mais simples (recomendado no painel)

```nginx
location ^~ /aquaiot-v2/api/v1/ {
    rewrite ^/aquaiot-v2/api/v1/(.*)$ /aquaiot-v2/api/v1/index.php?route=/$1 last;
}
```

Validar:

```bash
curl -sS -o /dev/null -w '%{http_code}\n' \
  -H "Authorization: Bearer aq_live_…" \
  'https://hmlg.aquaiot.com.br/aquaiot-v2/api/v1/me'
# esperado: 200
```

Até aplicar: continuar com `…/index.php?route=/me`.
