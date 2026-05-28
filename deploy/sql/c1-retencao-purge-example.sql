-- C1.2 — Exemplos de purga por data (REVISAR prazos e índices antes de usar em produção).
-- Executar com utilizador só-leitura primeiro (EXPLAIN / COUNT).

-- aq_historico_cache: alinhar ao que a app já considera expirado
-- DELETE FROM aq_historico_cache WHERE expira_em < NOW() LIMIT 5000;
-- Repetir até 0 linhas afetadas.

-- mcx_leituras: exemplo — apagar leituras mais antigas que N meses (substituir data e LIMIT)
-- Requer índice em (coletado_em) ou composto adequado para não varrer a tabela inteira.
-- DELETE FROM mcx_leituras WHERE coletado_em < DATE_SUB(NOW(), INTERVAL 36 MONTH) LIMIT 2000;

-- rede_metricas: exemplo análogo (ajustar nome de coluna de tempo real da tabela)
-- DELETE FROM rede_metricas WHERE coletado_em < DATE_SUB(NOW(), INTERVAL 24 MONTH) LIMIT 2000;
