-- Assembleia de condomínio (informada ao baixar PDF na proposta pública)
ALTER TABLE prop_propostas
    ADD COLUMN tera_assembleia TINYINT(1) DEFAULT NULL
        COMMENT '1=sim, 0=não' AFTER dia_vencimento_mensalidade,
    ADD COLUMN data_assembleia DATE DEFAULT NULL
        COMMENT 'Data prevista da assembleia' AFTER tera_assembleia,
    ADD COLUMN pdf_baixado_em DATETIME DEFAULT NULL
        COMMENT 'Último registro de download PDF pelo cliente' AFTER data_assembleia;
