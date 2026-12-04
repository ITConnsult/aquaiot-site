-- F2: coluna signing_secret + acções webhook (idempotente)
-- Preferir também PartnerWebhook::ensureSchema() em runtime.

-- MySQL 8 / MariaDB: adicionar coluna se não existir
-- (executar via PHP ensureSchema ou manualmente)

-- ALTER TABLE aq_parceiro_webhooks
--   ADD COLUMN signing_secret VARCHAR(128) NULL
--   COMMENT 'HMAC secret (plaintext; mostrado 1x)' AFTER secret_hash;

INSERT IGNORE INTO aq_parceiro_perfil_acoes (perfil_id, acao) VALUES
  (2, 'webhooks_manage'),
  (3, 'webhooks_manage'),
  (3, 'sistema_config_patch');
