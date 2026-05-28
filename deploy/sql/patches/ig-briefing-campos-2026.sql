-- Campos extras de briefing (público, tom, CTA) para IA Instagram
ALTER TABLE ig_posts
    ADD COLUMN briefing_publico VARCHAR(255) NULL DEFAULT NULL COMMENT 'Público-alvo do post'
        AFTER briefing,
    ADD COLUMN briefing_tom VARCHAR(120) NULL DEFAULT NULL COMMENT 'Tom da legenda (IA)'
        AFTER briefing_publico,
    ADD COLUMN briefing_cta VARCHAR(255) NULL DEFAULT NULL COMMENT 'CTA desejado (IA)'
        AFTER briefing_tom;
