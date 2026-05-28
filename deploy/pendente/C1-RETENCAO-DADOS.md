# ADR — Retenção de dados (C1.2)

**Estado:** proposta operacional — ajustar prazos à política interna e a requisitos legais (contrato, LGPD, fiscal).

**Tabelas:** `mcx_leituras`, `rede_metricas`, `aq_historico_cache`.

---

## Objetivo

- Crescimento de disco e I/O **previsíveis**.
- Manter histórico útil ao cliente e à operação sem reter dados indefinidamente.
- Purga ou arquivo deve ser **reversível em desenho** (backup antes da primeira execução em produção).

---

## Política sugerida (valores por defeito — calibrar)

| Tabela | Conteúdo | Retenção sugerida | Notas |
|--------|-----------|-------------------|--------|
| `mcx_leituras` | Leituras MCX/MDR (granular) | **24–36 meses** online; mais antigo → arquivo frio (CSV/S3) ou purge | Maior volume; agregar mensalmente para relatórios longos é alternativa futura. |
| `rede_metricas` | SNMP / métricas de rede | **12–24 meses** | Alinhar ao valor comercial do histórico de gráficos. |
| `aq_historico_cache` | Cache de respostas Monitron | **Já tem `expira_em`**; limpeza probabilística na API + **DELETE global mensal** de linhas expiradas | Não arquivo — regenerável. |

---

## Implementação

1. **Decisão formal:** responsável + data + prazos finais (substituir tabela acima).
2. **Backup:** snapshot ou mysqldump antes da primeira purga agendada.
3. **Cron mensal (fora de hora de pico):** script PHP ou SQL com `DELETE … WHERE data < ? LIMIT N` em loop (evitar lock longo). Ver comentários em **`deploy/sql/c1-retencao-purge-example.sql`** (modelo, não executar às cegas).
4. **Monitorização:** tamanho das tabelas + slow log após purge.

---

## LGPD / compliance

- Definir **base legal** e tempo de guarda para dados pessoais ligados a leituras (se aplicável ao teu enquadramento).
- Documentar no mesmo ticket/ADR a **minimização** (não guardar campos redundantes).

---

*Alinhado a `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` (C1.2).*
