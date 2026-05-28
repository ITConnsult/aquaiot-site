-- Coluna opcional: perfil de colaborador admin (marketing, etc.)
-- Executar manualmente se o ALTER falhar por coluna já existente.
ALTER TABLE aq_clientes
    ADD COLUMN admin_perfil_id INT UNSIGNED NULL DEFAULT NULL
        COMMENT 'Perfil admin (aq_admin_perfis); NULL = super admin ou modo legado'
    AFTER admin_painel_tabs;

-- ============================================================
-- AquaIOT — Instagram postagem automática (MVP)
-- Feed 1 imagem, aprovação humana, 1 conta Business
-- ============================================================

CREATE TABLE IF NOT EXISTS ig_contas (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(120) NOT NULL DEFAULT 'Instagram',
    ig_user_id      VARCHAR(32)  DEFAULT NULL COMMENT 'Instagram Business user id',
    page_id         VARCHAR(32)  DEFAULT NULL COMMENT 'Facebook Page id',
    username        VARCHAR(80)  DEFAULT NULL,
    token_enc       TEXT         DEFAULT NULL,
    token_expira    DATETIME     DEFAULT NULL,
    ativo           TINYINT(1)   NOT NULL DEFAULT 1,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ig_posts (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    conta_id        INT UNSIGNED NOT NULL DEFAULT 1,
    estado          VARCHAR(32)  NOT NULL DEFAULT 'rascunho',
    briefing        TEXT         DEFAULT NULL,
    legenda         TEXT         DEFAULT NULL,
    hashtags        VARCHAR(600) DEFAULT NULL,
    imagem_path     VARCHAR(255) DEFAULT NULL COMMENT 'Relativo a pub/ig/',
    imagem_mime     VARCHAR(64)  DEFAULT NULL,
    publish_at      DATETIME     DEFAULT NULL,
    publicado_em    DATETIME     DEFAULT NULL,
    ig_container_id VARCHAR(64)  DEFAULT NULL,
    ig_media_id     VARCHAR(64)  DEFAULT NULL,
    tentativas      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    erro_msg        VARCHAR(500) DEFAULT NULL,
    rejeicao_motivo VARCHAR(500) DEFAULT NULL,
    criado_por      INT UNSIGNED DEFAULT NULL,
    aprovado_por    INT UNSIGNED DEFAULT NULL,
    aprovado_em     DATETIME     DEFAULT NULL,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ig_posts_estado (estado),
    INDEX idx_ig_posts_publish (estado, publish_at),
    INDEX idx_ig_posts_conta (conta_id),
    FOREIGN KEY (conta_id) REFERENCES ig_contas(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ig_post_sugestoes (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id         INT UNSIGNED NOT NULL,
    ordem           TINYINT UNSIGNED NOT NULL DEFAULT 1,
    legenda         TEXT         NOT NULL,
    hashtags        VARCHAR(600) DEFAULT NULL,
    escolhida       TINYINT(1)   NOT NULL DEFAULT 0,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ig_sug_post (post_id),
    FOREIGN KEY (post_id) REFERENCES ig_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ig_post_log (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id         INT UNSIGNED NOT NULL,
    evento          VARCHAR(64)  NOT NULL,
    payload_json    JSON         DEFAULT NULL,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ig_log_post (post_id),
    FOREIGN KEY (post_id) REFERENCES ig_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Perfis de colaborador admin (painel), distintos dos perfis por sistema (aq_perfis)
CREATE TABLE IF NOT EXISTS aq_admin_perfis (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug            VARCHAR(48)  NOT NULL,
    nome            VARCHAR(80)  NOT NULL,
    descricao       VARCHAR(255) DEFAULT NULL,
    editavel        TINYINT(1)   NOT NULL DEFAULT 1,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_admin_perfil_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS aq_admin_perfil_acoes (
    perfil_id       INT UNSIGNED NOT NULL,
    acao            VARCHAR(64)  NOT NULL,
    PRIMARY KEY (perfil_id, acao),
    FOREIGN KEY (perfil_id) REFERENCES aq_admin_perfis(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Conta Instagram padrão (única no MVP)
INSERT INTO ig_contas (id, nome, ativo) VALUES (1, 'Instagram AquaIOT', 1)
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

-- Perfil Marketing Instagram (colaboradores admin com acesso só a este módulo)
INSERT INTO aq_admin_perfis (id, slug, nome, descricao, editavel)
VALUES (1, 'marketing_instagram', 'Marketing — Instagram', 'Publicação e aprovação de posts no Instagram (feed)', 0)
ON DUPLICATE KEY UPDATE nome = VALUES(nome), descricao = VALUES(descricao);

DELETE FROM aq_admin_perfil_acoes WHERE perfil_id = 1;
INSERT INTO aq_admin_perfil_acoes (perfil_id, acao) VALUES
(1, 'ig_conta_status'),
(1, 'ig_oauth_start'),
(1, 'ig_oauth_callback'),
(1, 'ig_post_listar'),
(1, 'ig_post_get'),
(1, 'ig_post_salvar'),
(1, 'ig_post_upload_imagem'),
(1, 'ig_post_gerar_sugestoes'),
(1, 'ig_post_escolher_sugestao'),
(1, 'ig_post_preview'),
(1, 'ig_post_aprovar'),
(1, 'ig_post_rejeitar'),
(1, 'ig_post_agendar'),
(1, 'ig_post_publicar_agora'),
(1, 'ig_post_cancelar'),
(1, 'ig_post_retry');
