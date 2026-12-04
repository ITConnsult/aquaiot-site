-- AquaIOT — API Parceiros (solução completa)
-- Vínculo por equipamento: aq_parceiro_sistemas.sistema_codigo
-- Executar UMA VEZ em homolog; validar; depois produção.
-- Spec: deploy/pendente/API-PARCEIROS-EQUIPAMENTOS.md

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ── Parceiros (integradores B2B) ───────────────────────────────────────────

CREATE TABLE IF NOT EXISTS aq_parceiros (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug            VARCHAR(64)  NOT NULL COMMENT 'identificador único URL-safe',
  nome            VARCHAR(160) NOT NULL,
  razao_social    VARCHAR(200) NULL,
  cnpj            VARCHAR(18)  NULL,
  email_contato   VARCHAR(160) NOT NULL,
  telefone        VARCHAR(32)  NULL,
  site_url        VARCHAR(255) NULL,
  ambiente        ENUM('live','sandbox') NOT NULL DEFAULT 'live',
  perfil_id       INT UNSIGNED NULL COMMENT 'aq_parceiro_perfis.id; NULL = ações custom em aq_parceiro_acoes',
  rate_limit_rpm  INT UNSIGNED NOT NULL DEFAULT 600 COMMENT 'limite global do parceiro req/min',
  ativo           TINYINT(1)   NOT NULL DEFAULT 1,
  observacoes     TEXT         NULL,
  criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_parceiro_slug (slug),
  KEY idx_parceiro_ativo (ativo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Perfis template (espelho conceitual de aq_perfis) ────────────────────────

CREATE TABLE IF NOT EXISTS aq_parceiro_perfis (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome        VARCHAR(80)  NOT NULL,
  slug        VARCHAR(64)  NOT NULL,
  descricao   VARCHAR(255) NULL,
  editavel    TINYINT(1)   NOT NULL DEFAULT 1,
  criado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_parceiro_perfil_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aq_parceiro_perfil_acoes (
  perfil_id   INT UNSIGNED NOT NULL,
  acao        VARCHAR(64)  NOT NULL COMMENT 'mesmo vocabulário de ACOES_CATALOGO / API v1',
  PRIMARY KEY (perfil_id, acao),
  KEY idx_ppa_acao (acao)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ações custom por parceiro (quando perfil_id IS NULL ou override)
CREATE TABLE IF NOT EXISTS aq_parceiro_acoes (
  parceiro_id INT UNSIGNED NOT NULL,
  acao        VARCHAR(64)  NOT NULL,
  PRIMARY KEY (parceiro_id, acao),
  KEY idx_pa_acao (acao)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Vínculo parceiro ↔ equipamento (core do controle de acesso) ──────────────

CREATE TABLE IF NOT EXISTS aq_parceiro_sistemas (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  parceiro_id     INT UNSIGNED NOT NULL,
  sistema_codigo  INT          NOT NULL COMMENT 'aq_condominio_sistemas.sistema_codigo',
  alias           VARCHAR(120) NULL COMMENT 'rótulo opcional para o parceiro',
  sandbox         TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '1 = só keys aq_test_',
  ativo           TINYINT(1)   NOT NULL DEFAULT 1,
  concedido_por   INT UNSIGNED NULL COMMENT 'aq_clientes.id admin',
  concedido_em    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  revogado_em     DATETIME     NULL,
  observacoes     VARCHAR(255) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_parceiro_sistema (parceiro_id, sistema_codigo),
  KEY idx_ps_sistema (sistema_codigo),
  KEY idx_ps_parceiro_ativo (parceiro_id, ativo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── API Keys M2M ─────────────────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS aq_parceiro_api_keys (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  parceiro_id     INT UNSIGNED NOT NULL,
  nome            VARCHAR(80)  NOT NULL COMMENT 'ex: ERP Produção',
  key_prefix      VARCHAR(16)  NOT NULL COMMENT 'primeiros chars visíveis aq_live_xxxx',
  key_hash        CHAR(64)     NOT NULL COMMENT 'SHA-256 hex da chave completa',
  ambiente        ENUM('live','sandbox') NOT NULL DEFAULT 'live',
  rate_limit_rpm  INT UNSIGNED NULL COMMENT 'override; NULL = default env',
  expira_em       DATETIME     NULL,
  revogado_em     DATETIME     NULL,
  ultimo_uso_em   DATETIME     NULL,
  ultimo_ip       VARCHAR(45)  NULL,
  criado_por      INT UNSIGNED NULL COMMENT 'admin cliente_id',
  criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_key_hash (key_hash),
  KEY idx_pak_parceiro (parceiro_id),
  KEY idx_pak_prefix (key_prefix)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Webhooks outbound ────────────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS aq_parceiro_webhooks (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  parceiro_id     INT UNSIGNED NOT NULL,
  url             VARCHAR(512) NOT NULL,
  secret_hash     CHAR(64)     NOT NULL COMMENT 'SHA-256 do secret HMAC',
  signing_secret  VARCHAR(128) NULL COMMENT 'HMAC secret (plaintext; mostrado 1x na criação)',
  eventos_json    JSON         NOT NULL COMMENT '["alert.disparado",...]',
  ativo           TINYINT(1)   NOT NULL DEFAULT 1,
  criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_pwh_parceiro (parceiro_id, ativo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aq_parceiro_webhook_entregas (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  webhook_id      INT UNSIGNED NOT NULL,
  parceiro_id     INT UNSIGNED NOT NULL,
  evento          VARCHAR(64)  NOT NULL,
  payload_json    JSON         NOT NULL,
  http_status     SMALLINT     NULL,
  resposta_corpo  TEXT         NULL,
  tentativa       TINYINT      NOT NULL DEFAULT 1,
  sucesso         TINYINT(1)   NOT NULL DEFAULT 0,
  proxima_tentativa_em DATETIME NULL,
  criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_pwe_webhook (webhook_id),
  KEY idx_pwe_retry (sucesso, proxima_tentativa_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Audit log API ────────────────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS aq_parceiro_api_log (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  parceiro_id     INT UNSIGNED NOT NULL,
  api_key_id      INT UNSIGNED NULL,
  metodo          VARCHAR(8)   NOT NULL,
  path            VARCHAR(255) NOT NULL,
  sistema_codigo  INT          NULL,
  acao            VARCHAR(64)  NULL,
  http_status     SMALLINT     NOT NULL,
  latencia_ms     INT UNSIGNED NULL,
  ip              VARCHAR(45)  NULL,
  user_agent      VARCHAR(255) NULL,
  request_id      VARCHAR(36)  NULL,
  erro_codigo     VARCHAR(64)  NULL,
  criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_pal_parceiro_data (parceiro_id, criado_em),
  KEY idx_pal_sistema (sistema_codigo, criado_em),
  KEY idx_pal_request (request_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── CORS / origens portal (F3) ───────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS aq_parceiro_origens_cors (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  parceiro_id INT UNSIGNED NOT NULL,
  origem      VARCHAR(255) NOT NULL COMMENT 'https://app.parceiro.com.br',
  ativo       TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_poc_origem (parceiro_id, origem)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Usuários portal parceiro (F3) ────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS aq_parceiro_usuarios (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  parceiro_id     INT UNSIGNED NOT NULL,
  nome            VARCHAR(120) NOT NULL,
  email           VARCHAR(160) NOT NULL,
  senha_hash      VARCHAR(255) NOT NULL,
  ativo           TINYINT(1)   NOT NULL DEFAULT 1,
  ultimo_login_em DATETIME     NULL,
  criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pu_email (email),
  KEY idx_pu_parceiro (parceiro_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Seeds: perfis padrão ─────────────────────────────────────────────────────

INSERT IGNORE INTO aq_parceiro_perfis (id, nome, slug, descricao, editavel) VALUES
  (1, 'Leitura básica',     'leitura_basica', 'Status, nível, consumo e eventos', 1),
  (2, 'Monitoramento',      'monitoramento',  'Leitura + dashboard, alertas, autonomia', 1),
  (3, 'Operação',           'operacao',       'Monitoramento + config I/O e sistema', 1),
  (4, 'Financeiro',         'financeiro',     'Faturas e resumos (requer contrato)', 1);

INSERT IGNORE INTO aq_parceiro_perfil_acoes (perfil_id, acao) VALUES
  -- leitura_basica
  (1, 'status'), (1, 'nivel'), (1, 'consumo'), (1, 'eventos'),
  -- monitoramento
  (2, 'status'), (2, 'nivel'), (2, 'consumo'), (2, 'eventos'),
  (2, 'dashboard'), (2, 'alertas_get'), (2, 'autonomia_get'),
  (2, 'webhooks_manage'),
  -- operacao
  (3, 'status'), (3, 'nivel'), (3, 'consumo'), (3, 'eventos'),
  (3, 'dashboard'), (3, 'alertas_get'), (3, 'autonomia_get'),
  (3, 'io_config_get'), (3, 'sistema_config'), (3, 'sistema_config_patch'),
  (3, 'webhooks_manage'),
  -- financeiro
  (4, 'fatura_listar'), (4, 'fatura_download'), (4, 'resumo_mensal_listar');

-- ── ACL admin (opcional: perfil marketing-style para tab parceiros) ───────────

-- Exemplo: inserir ações no grupo admin se usar aq_admin_perfil_acoes:
-- INSERT IGNORE INTO aq_admin_perfil_acoes (perfil_id, acao) VALUES (1, 'admin_parceiros');

SET FOREIGN_KEY_CHECKS = 1;

-- ── Purge exemplo (cron futuro — alinhar C1-RETENCAO-DADOS) ─────────────────
-- DELETE FROM aq_parceiro_api_log WHERE criado_em < DATE_SUB(NOW(), INTERVAL 90 DAY);
-- DELETE FROM aq_parceiro_webhook_entregas WHERE criado_em < DATE_SUB(NOW(), INTERVAL 30 DAY) AND sucesso = 1;
