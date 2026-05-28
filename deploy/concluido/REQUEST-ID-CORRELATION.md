# Correlação `X-Request-Id` — API + Nginx + `error_log` (F1.1)

A API v2 define **`X-Request-Id`** (16 bytes hex) no arranque e regista linhas **JSON** em `error_log` para respostas **≥ 500** ou latência ≥ `API_SLOW_REQUEST_MS` (default 5000 ms). Ver `lib/ApiObservability.php`.

Objetivo: com um ID de um incidente (browser DevTools → cabeçalho da resposta, ou log de proxy), encontrar a mesma entrada no log PHP.

---

## 1. Campo no JSON da API

Cada linha escrita pelo shutdown handler inclui:

- `request_id` — igual ao cabeçalho `X-Request-Id` devolvido ao cliente  
- `action`, `method`, `status`, `latency_ms`, `ts`, `channel`, `level`

Exemplo de grep no servidor (path típico do log PHP — ajustar ao hosting):

```bash
grep 'request_id":"a1b2c3d4e5f67890' /caminho/para/aquaiot-v2/api/error_log
```

Ou filtrar por `aquaiot_api` e ID parcial:

```bash
grep '"channel":"aquaiot_api"' /caminho/para/aquaiot-v2/api/error_log | grep 'a1b2c3d4'
```

---

## 2. Nginx (access log)

Para correlacionar pedidos no access log com a API, o formato de log deve incluir o ID que o **upstream** devolveu:

```nginx
log_format aquaiot_main '$remote_addr - $remote_user [$time_local] '
    '"$request" $status $body_bytes_sent '
    '"$http_referer" "$http_user_agent" '
    'rid=$upstream_http_x_request_id';
```

- `rid=` fica vazio se o PHP não devolveu o cabeçalho (erro antes do PHP, etc.).
- Ajustar `access_log` para usar `aquaiot_main`.

Exemplo:

```bash
grep 'rid=a1b2c3d4e5f67890' /var/log/nginx/access.log
```

Se o cliente enviar um ID próprio (menos comum aqui), pode logar-se também `$http_x_request_id` para pedidos de diagnóstico.

---

## 3. Fluxo típico de incidente

1. Utilizador ou suporte copia **`X-Request-Id`** da resposta HTTP (ou do JSON de erro).
2. Grep no **error_log** da API (JSON com `request_id`).
3. Se necessário, mesmo ID no **Nginx** (`rid=`) para latência de rede, status upstream, URI.

---

*Alinhado a `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` (F1.1).*
