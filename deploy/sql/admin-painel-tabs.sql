-- Colaboradores admin com acesso limitado a abas do painel (ex.: só WhatsApp Inbox).
-- NULL = acesso total (comportamento legado).

ALTER TABLE aq_clientes
    ADD COLUMN admin_painel_tabs VARCHAR(190) NULL DEFAULT NULL
        COMMENT 'JSON: ["whatsapp"] para painel limitado; NULL = todas as abas'
    AFTER admin;
