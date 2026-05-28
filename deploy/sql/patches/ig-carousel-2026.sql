-- Carrossel Instagram (2–10 imagens por post)
ALTER TABLE ig_posts
    ADD COLUMN media_type VARCHAR(16) NOT NULL DEFAULT 'feed'
        COMMENT 'feed | carousel'
        AFTER estado;

CREATE TABLE IF NOT EXISTS ig_post_media (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id         INT UNSIGNED NOT NULL,
    ordem           TINYINT UNSIGNED NOT NULL DEFAULT 1,
    imagem_path     VARCHAR(255) NOT NULL,
    imagem_mime     VARCHAR(64)  DEFAULT NULL,
    ig_container_id VARCHAR(64)  DEFAULT NULL,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ig_media_post (post_id, ordem),
    FOREIGN KEY (post_id) REFERENCES ig_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
