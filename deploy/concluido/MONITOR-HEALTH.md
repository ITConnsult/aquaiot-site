# Monitor externo — `health.php` (Fase A2.1)

O segredo **`HEALTHCHECK_SECRET`** está no `.env` (não versionar). A URL completa com `?secret=` deve ficar **só na equipa ops** (Uptime Kuma, PagerDuty, etc.).

## URLs base (ajustar domínio se o vhost for outro)

| Ambiente | Base da app v2 | Health mínimo (sem detalhe se não houver secret) |
|----------|----------------|---------------------------------------------------|
| **Homolog** | `https://hmlg.aquaiot.com.br/public/aquaiot-v2/` | `…/api/health.php` |
| **Produção** | `https://aquaiot.com.br/aquaiot-v2/` | `…/api/health.php` |

## Monitor com falha em jobs / DB degradados (recomendado)

Usar **HTTP(s)** com query string (substituir `SEU_SECRET` pelo valor do `.env`):

```text
https://aquaiot.com.br/aquaiot-v2/api/health.php?secret=SEU_SECRET&strict=1
```

- **`strict=1`**: resposta HTTP **503** quando `status` ≠ `ok` (ex.: heartbeat `stale`, ou problema a reflectir no JSON).
- O monitor deve tratar **503** como **DOWN** (ou “degraded”, conforme política).

Sem `strict=1`, o corpo pode ser `degraded` mas o código HTTP continua **200** — útil só com verificação por **keyword** no JSON (`"status":"ok"`).

## Uptime Kuma (exemplo)

Guia completo de infraestrutura do servidor de monitor: **`deploy/concluido/UPTIME-KUMA-SERVIDOR.md`**.

1. **New Monitor** → tipo **HTTP(s)**.
2. **URL:** colar a URL acima com o secret real.
3. **Interval:** 60 s (ou 120 s se preferirem menos carga).
4. Se **não** usar `strict=1`: em **Keyword**, exigir `"status":"ok"` (atenção a aspas no UI).
5. Guardar; **Test notification** para validar o canal (e-mail, Matrix, etc.).
6. Para este modo (`strict=1`), **não** usar keyword. O estado vem pelo HTTP code (200/503).

## Teste de alerta (opcional)

- Simular falha: parar temporariamente um cron (`cron_alertas`) ou renomear o secret na URL e confirmar que o monitor dispara.
- **Não** deixar o secret errado em produção após o teste.

## Referência de thresholds

Ver **`deploy/concluido/HEALTHCHECK-THRESHOLDS.md`**.

## Validar IP real no formulário

Ver **`deploy/concluido/VALIDACAO-IP-REAL.md`** para o procedimento de validação funcional e anti-spoof com Cloudflare/proxy.

## Checklist rápido pós-ajustes

Ver **`deploy/concluido/CHECKLIST-POS-AJUSTES-SEGURANCA.md`**.
