# B1.3 — Concorrência em `nivel_historico`

## Decisão

- **Problema:** vários pedidos `nivel_historico` em paralelo (mesmo utilizador, vários separadores ou double-click) multiplicam chamadas longas ao Monitron e carga em PHP/MySQL.
- **Solução mínima:** **um pedido pesado em voo por utilizador** (`aq_id`), com `flock` não bloqueante num ficheiro em `sys_get_temp_dir()`.
- **Comportamento:** segundo pedido simultâneo recebe **HTTP 429** e JSON com `code: nivel_historico_busy`.
- **Cache hit:** pedidos que acertam só em `aq_historico_cache` **não** passam pelo lock (resposta rápida, sem semáforo).

## Limitações

| Tema | Nota |
|------|------|
| **Vários nós PHP** | O lock é **por servidor** (ficheiro local). Com 2+ instâncias PHP sem sticky session, o mesmo utilizador pode ainda disparar N pedidos (um por nó). Mitigação futura: Redis semáforo ou fila (plano B3 / Fase 4). |
| **Utilizadores distintos** | Não há limite global compartilhado; só evita paralelismo **por conta**. |

## Código

- `api/actions/historico.php` — imediatamente após o miss do cache final, antes de `set_time_limit` / Monitron.

*Documento alinhado a `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` (B1.3).*
