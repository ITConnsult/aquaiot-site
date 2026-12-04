-- F2: coluna signing_secret para HMAC outbound (idempotente)
-- Executar em homolog (e prod no cutover F2).

SET @col_exists := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'aq_parceiro_webhooks'
    AND COLUMN_NAME = 'signing_secret'
);
SET @sql := IF(@col_exists = 0,
  'ALTER TABLE aq_parceiro_webhooks ADD COLUMN signing_secret VARCHAR(128) NULL COMMENT ''HMAC secret (plaintext; mostrado 1x)'' AFTER secret_hash',
  'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Acções F2 nos perfis monitoramento / operação
INSERT IGNORE INTO aq_parceiro_perfil_acoes (perfil_id, acao) VALUES
  (2, 'webhooks_manage'),
  (3, 'webhooks_manage'),
  (3, 'sistema_config_patch');
