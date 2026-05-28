-- Prazo de disponibilidade dos equipamentos (dias, após confirmação do pedido)
ALTER TABLE orc_orcamentos
    ADD COLUMN dias_disponibilidade_equipamentos SMALLINT UNSIGNED DEFAULT NULL
        COMMENT 'Prazo de disponibilidade dos equipamentos (dias)'
    AFTER dias_execucao;
