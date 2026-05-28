# Healthcheck — limites `HEALTHCHECK_MAX_*_SEC` (Fase A2.2)

Valores usados por `api/health.php` quando `HEALTHCHECK_SECRET` + `?secret=` estão correctos.  
Definir no `.env` **só** se os intervalos reais dos crons forem diferentes dos pressupostos.

| Variável `.env` | Default (s) | Pressuposto |
|-----------------|-------------|-------------|
| `HEALTHCHECK_MAX_CRON_ALERTAS_SEC` | **900** (15 min) | Cron a cada ~5 min; margem para atrasos |
| `HEALTHCHECK_MAX_COLETOR_REDE_SEC` | **300** (5 min) | Cron minuto a minuto; margem para lock/overlap |
| `HEALTHCHECK_MAX_MQTT_COLLECTOR_SEC` | **600** (10 min) | Heartbeat no subscribe + até 60 s entre mensagens; broker lento |

**Ajuste:** após 2 semanas de uptime, se o monitor acusar `degraded` sem incidente real, aumentar ligeiramente o valor correspondente ou rever se o job corre noutro host.

Ver também **`deploy/concluido/MONITOR-HEALTH.md`** para URL e `strict=1`.
