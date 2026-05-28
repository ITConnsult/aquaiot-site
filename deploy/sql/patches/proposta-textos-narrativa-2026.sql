-- Textos narrativos por tipo + dados do signatário na proposta
-- Executar uma vez na base v2.

ALTER TABLE prop_tipos_solucao
    ADD COLUMN textos_narrativa_json JSON DEFAULT NULL
        COMMENT 'Templates HTML: intro, situacao_atual, solucao, proximos_passos (+ _titulo)'
    AFTER notas_ia;

ALTER TABLE prop_propostas
    ADD COLUMN assinante_email VARCHAR(255) DEFAULT NULL AFTER nome_assinante,
    ADD COLUMN assinante_telefone VARCHAR(40) DEFAULT NULL AFTER assinante_email;
