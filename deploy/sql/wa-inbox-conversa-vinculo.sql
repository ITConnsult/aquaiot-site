-- AquaIOT — Inbox WhatsApp: vincular conversa a condomínio operacional (MVP fase 2).
-- Executar após deploy/sql/wa-inbox-zapi.sql (uma vez por base).

ALTER TABLE wa_conversas
  ADD COLUMN condominio_id INT UNSIGNED NULL DEFAULT NULL COMMENT 'Condomínio AquaIOT associado à thread' AFTER owner_cliente_id,
  ADD KEY idx_wa_conversa_condominio (condominio_id);
