# AquaIOT Partner API v1 — snippet Nginx (Hestia)

## Snippet recomendado (homolog)

```nginx
location /aquaiot-v2/api/v1/ {
    try_files $uri $uri/ /aquaiot-v2/api/v1/index.php?route=$uri&$args;
}
```

O PHP normaliza `route=/aquaiot-v2/api/v1/me` → `/me`.

Colar em **Hestia → Web → hmlg.aquaiot.com.br → Edit → Custom Nginx** → Save.

## Validar (PowerShell)

```powershell
# Sem key → 401 JSON (prova que o rewrite funciona)
curl.exe -sS "https://hmlg.aquaiot.com.br/aquaiot-v2/api/v1/me"

# Com key → 200 JSON
curl.exe -sS -H "Authorization: Bearer aq_live_…" "https://hmlg.aquaiot.com.br/aquaiot-v2/api/v1/me"
```

No browser sem header Authorization é **normal** ver `UNAUTHORIZED` — a API está ok.

## Produção

Mesmo bloco em `aquaiot.com.br` no cutover.
