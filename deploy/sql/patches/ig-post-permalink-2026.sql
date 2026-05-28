-- Link permanente do post publicado no Instagram (Graph API fields=permalink)
ALTER TABLE ig_posts
    ADD COLUMN ig_permalink VARCHAR(512) DEFAULT NULL COMMENT 'URL pública no Instagram'
    AFTER ig_media_id;
