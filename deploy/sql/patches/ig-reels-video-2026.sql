-- Reels: vídeo MP4 público em pub/ig/
ALTER TABLE ig_posts
    ADD COLUMN video_path VARCHAR(255) NULL DEFAULT NULL COMMENT 'Relativo a pub/ig/ (reels)'
        AFTER imagem_mime,
    ADD COLUMN video_mime VARCHAR(64) NULL DEFAULT NULL
        AFTER video_path;
