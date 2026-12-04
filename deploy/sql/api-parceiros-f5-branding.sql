-- F5.1 — White label branding do portal parceiro
-- Spec: deploy/pendente/API-PARCEIROS-F5-WHITE-LABEL.md
-- Idempotente.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS aq_parceiro_branding (
  parceiro_id          INT UNSIGNED NOT NULL,
  ativo                TINYINT(1)   NOT NULL DEFAULT 0,
  nome_produto         VARCHAR(120) NULL COMMENT 'ex.: Integra Água API',
  logo_url             VARCHAR(512) NULL COMMENT 'URL https ou path relativo uploads/partners/...',
  logo_login_url       VARCHAR(512) NULL COMMENT 'opcional, logo maior no login',
  favicon_url          VARCHAR(512) NULL,
  cor_primaria         CHAR(7)      NULL COMMENT '#0077B6',
  cor_secundaria       CHAR(7)      NULL,
  cor_fundo            CHAR(7)      NULL,
  cor_texto            CHAR(7)      NULL,
  tema                 ENUM('dark','light','auto') NOT NULL DEFAULT 'dark',
  support_email        VARCHAR(160) NULL,
  support_url          VARCHAR(255) NULL,
  powered_by_aquaiot   TINYINT(1)   NOT NULL DEFAULT 1,
  custom_domain        VARCHAR(255) NULL COMMENT 'F5.2',
  custom_domain_status ENUM('none','pending','active','error') NOT NULL DEFAULT 'none',
  atualizado_em        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  atualizado_por       INT UNSIGNED NULL,
  PRIMARY KEY (parceiro_id),
  CONSTRAINT fk_apb_parceiro FOREIGN KEY (parceiro_id) REFERENCES aq_parceiros (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
