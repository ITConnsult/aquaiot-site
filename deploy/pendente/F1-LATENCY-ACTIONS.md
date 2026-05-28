# F1.2 — Latência por `action` (p95 / amostragem)

**Estado:** opção **A** parcialmente implementada em `lib/ApiObservability.php` (amostragem de `latency_ms` por `action` acima de `API_ACTION_SLOW_MS`, taxa `API_SLOW_ACTION_SAMPLE_DIVISOR`). Histograma p95 em dashboard continua fora do código até decisão “go” para agregador dedicado.

---

## Objetivo

Saber quais `?action=` da API monolítica mais contribuem para **latência alta** (p95), sem custo fixo elevado de logging.

---

## Opções

| Abordagem | Prós | Contras |
|------------|------|---------|
| **A) Estender `ApiObservability`** | Já existe `request_id`, JSON em `error_log`; pode logar **todas** as actions acima de N ms com amostragem (ex. 1 em 20). | Aumenta volume de log; definir `N` e taxa de amostragem. |
| **B) Apenas slow log MySQL** | Não toca PHP; útil se o gargalo for BD. | Não separa por `action` HTTP sem correlacionar com `X-Request-Id` / tempo total do pedido. |
| **C) Tabela leve `api_action_stats`** (cron agregador) | Consultas ad-hoc no BI. | Manutenção + migração; só vale se A for insuficiente. |

Recomendação inicial: **A** com amostragem e limiar alto (ex. só `latency_ms > 2000`), alinhado ao `API_SLOW_REQUEST_MS` já usado para 5xx/lentos.

---

## Critério go/no-go

- **Go:** slow log ou suporte mostram picos sem causa clara por query; precisas de histograma por `action`.  
- **No-go:** volume de pedidos baixo ou gargalo já identificado (Monitron, `nivel_historico`, etc.) — priorizar otimização direta.

---

*Alinhado a `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` (F1.2).*
