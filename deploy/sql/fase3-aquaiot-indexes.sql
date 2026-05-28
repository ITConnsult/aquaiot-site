-- AquaIOT v2 — Fase 3.2 — índices sugeridos para actions pesadas (MySQL 8+).
-- Executar manualmente na BD da app (homolog e depois prod). Se der erro 1061 (índice já existe), ignorar essa linha.
--
-- Cobre: mcx_leituras (dashboard, historico_mcx, collector), aq_historico_cache (consumo_volume + cache nível),
--         rede_metricas (API rede + coletor_rede), fin_custos (lista serviços).

-- Leituras MCX por sistema e janela temporal (nivel_historico_mcx, client.php)
CREATE INDEX idx_mcx_leituras_sistema_coletado ON mcx_leituras (sistema_codigo, coletado_em);

-- Última leitura por sistema (ORDER BY id DESC LIMIT 1 em client.php)
CREATE INDEX idx_mcx_leituras_sistema_id ON mcx_leituras (sistema_codigo, id);

-- Cache histórico / consumo_volume — lookup por código + início de período
CREATE INDEX idx_aq_historico_cache_codigo_dtini ON aq_historico_cache (codigo, dtini);

-- Limpeza probabilística DELETE … WHERE expira_em < NOW()
CREATE INDEX idx_aq_historico_cache_expira ON aq_historico_cache (expira_em);

-- Métricas de rede por dispositivo + tempo
CREATE INDEX idx_rede_metricas_dev_coletado ON rede_metricas (dispositivo_id, coletado_em);

-- Subconsultas em fin_servicos_listar (COUNT/SUM por servico_id)
CREATE INDEX idx_fin_custos_servico_id ON fin_custos (servico_id);
