-- Métricas Instagram (Graph API insights) por post publicado
ALTER TABLE ig_posts
    ADD COLUMN ig_reach INT UNSIGNED NULL DEFAULT NULL COMMENT 'Alcance (contas únicas)'
        AFTER ig_permalink,
    ADD COLUMN ig_views INT UNSIGNED NULL DEFAULT NULL COMMENT 'Visualizações (substitui impressions)'
        AFTER ig_reach,
    ADD COLUMN ig_saves INT UNSIGNED NULL DEFAULT NULL COMMENT 'Saves'
        AFTER ig_views,
    ADD COLUMN ig_likes INT UNSIGNED NULL DEFAULT NULL COMMENT 'Curtidas'
        AFTER ig_saves,
    ADD COLUMN ig_comments INT UNSIGNED NULL DEFAULT NULL COMMENT 'Comentários'
        AFTER ig_likes,
    ADD COLUMN ig_shares INT UNSIGNED NULL DEFAULT NULL COMMENT 'Partilhas'
        AFTER ig_comments,
    ADD COLUMN insights_at DATETIME NULL DEFAULT NULL COMMENT 'Última sincronização Meta'
        AFTER ig_shares,
    ADD COLUMN insights_erro VARCHAR(255) NULL DEFAULT NULL COMMENT 'Último erro ao obter insights'
        AFTER insights_at;
