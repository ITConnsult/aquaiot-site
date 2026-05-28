-- AquaIOT — Templates de título/corpo por tipo em aq_alertas_politica (push + WhatsApp).
-- Executar após aq-alertas-modelo-completo.sql. Erro 1060 = coluna já existe (pode ignorar).

ALTER TABLE aq_alertas_politica
    ADD COLUMN titulo_template VARCHAR(200) NULL DEFAULT NULL COMMENT 'Vazio = texto fixo do cron; placeholders {nome},{codigo},…' AFTER whatsapp_ativo;

ALTER TABLE aq_alertas_politica
    ADD COLUMN corpo_template TEXT NULL DEFAULT NULL COMMENT 'Vazio = corpo padrão do cron' AFTER titulo_template;
