-- Dia de vencimento da mensalidade escolhido na assinatura (5, 10 ou 15)
ALTER TABLE prop_propostas
    ADD COLUMN dia_vencimento_mensalidade TINYINT UNSIGNED DEFAULT NULL
        COMMENT 'Dia do mês para vencimento da mensalidade (5, 10 ou 15)'
    AFTER assinante_telefone;

ALTER TABLE orc_orcamentos
    ADD COLUMN dia_vencimento_mensalidade TINYINT UNSIGNED DEFAULT NULL
        COMMENT 'Dia do mês para vencimento da mensalidade (5, 10 ou 15)'
    AFTER mensalidade_proposta;
