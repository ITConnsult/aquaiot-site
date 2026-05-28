# B3.1 — Métricas em `aq_config` (`rl_*`, `hb_*`)

Objetivo: **evidência** antes de migrar rate limit ou heartbeats para Redis (`B3.2`).  
Uso: **one-shot** quando houver suspeita de lentidão, locks ou crescimento anómalo.

---

## 1. Contagem e amostra de chaves

```sql
-- Quantas chaves de rate limit vs heartbeat
SELECT
    SUM(chave LIKE 'rl_%')  AS rl_keys,
    SUM(chave LIKE 'hb_%')  AS hb_keys,
    COUNT(*)                 AS total_cb
FROM aq_config
WHERE chave LIKE 'rl_%' OR chave LIKE 'hb_%';

-- Últimas chaves tocadas (se tiveres `criado_em` / `expira_em` — ajustar nomes de colunas)
SELECT chave, LEFT(token, 80) AS token_preview, expira_em
FROM aq_config
WHERE chave LIKE 'rl_%' OR chave LIKE 'hb_%'
ORDER BY expira_em DESC
LIMIT 40;
```

*(A tabela `aq_config` pode não ter `updated_at`; o exemplo foca `expira_em` usada em `rl_*` / heartbeats.)*

---

## 2. Slow query log (MySQL / MariaDB)

Filtrar atualizações à `aq_config`:

```bash
grep -i 'aq_config' /var/log/mysql/slow-query.log | tail -50
```

Procurar padrões `UPDATE aq_config` com **rows_examined** altos ou **Query_time** repetido em rajada.

---

## 3. Interpretação rápida

| Sinal | Leitura |
|-------|---------|
| Muitas linhas `rl_*` antigas | Rate limit por IP/funcionalidade; limpar com critério (não apagar `hb_*` em uso). |
| `hb_*` muito antigos vs `HEALTHCHECK_MAX_*` | Ajustar thresholds ou corrigir cron que deixou de correr. |
| Pico de `UPDATE aq_config` no slow log | Contenção na linha ou índice; candidato a **B3.2** (Redis) só após decisão. |

---

## 4. Próximo passo

Se B3.1 confirmar problema: escrever ADR curto para **B3.2** (Redis só para `rl_*` com TTL) — fora do âmbito deste ficheiro até haver aprovação.

*Alinhado a `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` (B3.1).*
