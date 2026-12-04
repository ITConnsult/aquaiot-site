-- ============================================================
-- AquaIOT — Blog landing (conteúdo com IA + aprovação humana)
-- ============================================================

CREATE TABLE IF NOT EXISTS blog_posts (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estado          VARCHAR(32)  NOT NULL DEFAULT 'rascunho',
    briefing        TEXT         DEFAULT NULL,
    briefing_publico VARCHAR(255) DEFAULT NULL,
    briefing_tom    VARCHAR(64)  DEFAULT NULL,
    briefing_cta    VARCHAR(255) DEFAULT NULL,
    titulo          VARCHAR(255) DEFAULT NULL,
    slug            VARCHAR(120) DEFAULT NULL,
    meta_desc       VARCHAR(320) DEFAULT NULL,
    emoji           VARCHAR(8)   DEFAULT NULL,
    readtime        VARCHAR(16)  DEFAULT NULL,
    corpo_html      MEDIUMTEXT   DEFAULT NULL,
    faq_json        JSON         DEFAULT NULL,
    publish_at      DATETIME     DEFAULT NULL,
    publicado_em    DATETIME     DEFAULT NULL,
    publicado_url   VARCHAR(255) DEFAULT NULL,
    rejeicao_motivo VARCHAR(500) DEFAULT NULL,
    erro_msg        VARCHAR(500) DEFAULT NULL,
    criado_por      INT UNSIGNED DEFAULT NULL,
    aprovado_por    INT UNSIGNED DEFAULT NULL,
    aprovado_em     DATETIME     DEFAULT NULL,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_blog_slug (slug),
    INDEX idx_blog_estado (estado),
    INDEX idx_blog_publish (estado, publish_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS blog_post_sugestoes (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id         INT UNSIGNED NOT NULL,
    ordem           TINYINT UNSIGNED NOT NULL DEFAULT 1,
    titulo          VARCHAR(255) NOT NULL,
    slug            VARCHAR(120) NOT NULL,
    meta_desc       VARCHAR(320) DEFAULT NULL,
    emoji           VARCHAR(8)   DEFAULT NULL,
    readtime        VARCHAR(16)  DEFAULT NULL,
    corpo_html      MEDIUMTEXT NOT NULL,
    faq_json        JSON         DEFAULT NULL,
    escolhida       TINYINT(1)   NOT NULL DEFAULT 0,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_blog_sug_post (post_id),
    FOREIGN KEY (post_id) REFERENCES blog_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS blog_post_log (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id         INT UNSIGNED NOT NULL,
    evento          VARCHAR(64)  NOT NULL,
    payload_json    JSON         DEFAULT NULL,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_blog_log_post (post_id),
    FOREIGN KEY (post_id) REFERENCES blog_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Perfil colaborador — Blog (opcional)
INSERT INTO aq_admin_perfis (id, slug, nome, descricao, editavel)
VALUES (2, 'marketing_blog', 'Marketing — Blog', 'Criação e publicação de artigos no blog da landing', 0)
ON DUPLICATE KEY UPDATE nome = VALUES(nome), descricao = VALUES(descricao);

DELETE FROM aq_admin_perfil_acoes WHERE perfil_id = 2;
INSERT INTO aq_admin_perfil_acoes (perfil_id, acao) VALUES
(2, 'blog_post_listar'),
(2, 'blog_post_get'),
(2, 'blog_post_salvar'),
(2, 'blog_post_gerar_sugestoes'),
(2, 'blog_post_escolher_sugestao'),
(2, 'blog_post_preview'),
(2, 'blog_post_aprovar'),
(2, 'blog_post_rejeitar'),
(2, 'blog_post_publicar_agora'),
(2, 'blog_post_excluir');
