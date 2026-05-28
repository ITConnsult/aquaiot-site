# ADR — Sessão com vários nós PHP (D1.3)

**Problema:** `session_start()` com ficheiro default em **um** servidor; com **2+ instâncias PHP** (LB round-robin), o utilizador pode alternar de nó e perder sessão ou ver dados inconsistentes.

---

## Gatilho (“quando ativamos”)

Ativar **uma** das soluções abaixo quando **qualquer** for verdade:

1. Existem **2 ou mais** instâncias PHP atrás do mesmo hostname **sem** sticky sessions garantidas; **ou**
2. Planeamento explícito de **zero-downtime** com vários pods/containers a servir `aquaiot-v2`.

Até lá: **um nó** ou **sticky LB** (cookie no balanceador) é suficiente.

---

## Opções (resumo)

| Abordagem | Prós | Contras |
|------------|------|---------|
| **Sticky sessions** no LB | Sem alterar código PHP | Nó avariado derruba sessões desse nó; menos equilíbrio perfeito. |
| **Redis** (`session.save_handler = redis`) | Sessão partilhada, expiração TTL | Infra + latência + backup Redis. |
| **JWT stateless** | Sem afinidade | Reescrita grande da API e revogação mais complexa — **não** recomendado como passo imediato. |

---

## Recomendação incremental

1. Curto prazo: **sticky** no Nginx/ALB se subires a 2 nós.  
2. Médio prazo: **Redis** para sessão se precisares de failover de nó sem derrubar logins.

---

*Alinhado a `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` (D1.3).*
