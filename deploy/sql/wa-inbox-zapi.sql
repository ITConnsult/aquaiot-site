-- AquaIOT — Inbox WhatsApp (Z-API)
-- MVP: contactos, conversas, mensagens e log de webhook.

CREATE TABLE IF NOT EXISTS wa_contatos (
    id                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    telefone_e164       VARCHAR(24) NOT NULL,
    nome_exibicao       VARCHAR(160) NULL,
    cliente_id          INT UNSIGNED NULL,
    sistema_codigo      INT UNSIGNED NULL,
    origem              VARCHAR(32) NOT NULL DEFAULT 'whatsapp',
    ultima_interacao_em DATETIME NULL,
    criado_em           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_wa_contato_telefone (telefone_e164),
    KEY idx_wa_contato_cliente (cliente_id),
    KEY idx_wa_contato_sistema (sistema_codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS wa_conversas (
    id                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    contato_id            BIGINT UNSIGNED NOT NULL,
    canal                 VARCHAR(24) NOT NULL DEFAULT 'whatsapp',
    status                VARCHAR(24) NOT NULL DEFAULT 'nova',
    owner_cliente_id      INT UNSIGNED NULL,
    condominio_id         INT UNSIGNED NULL,
    assunto               VARCHAR(190) NULL,
    ultima_msg_em         DATETIME NULL,
    ultima_msg_preview    VARCHAR(255) NULL,
    nao_lidas             INT UNSIGNED NOT NULL DEFAULT 0,
    meta_json             LONGTEXT NULL,
    criado_em             DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_wa_conversa_contato_canal (contato_id, canal),
    KEY idx_wa_conversa_status (status),
    KEY idx_wa_conversa_owner (owner_cliente_id),
    KEY idx_wa_conversa_condominio (condominio_id),
    KEY idx_wa_conversa_ultima_msg (ultima_msg_em),
    CONSTRAINT fk_wa_conversa_contato FOREIGN KEY (contato_id) REFERENCES wa_contatos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS wa_mensagens (
    id                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    conversa_id           BIGINT UNSIGNED NOT NULL,
    external_id           VARCHAR(120) NULL,
    direcao               VARCHAR(16) NOT NULL,
    origem                VARCHAR(24) NOT NULL DEFAULT 'zapi',
    corpo                 TEXT NULL,
    media_url             VARCHAR(255) NULL,
    status                VARCHAR(24) NOT NULL DEFAULT 'received',
    erro                  VARCHAR(255) NULL,
    payload_json          LONGTEXT NULL,
    enviada_em            DATETIME NULL,
    criada_em             DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_wa_msg_external (external_id),
    KEY idx_wa_msg_conversa_data (conversa_id, criada_em),
    KEY idx_wa_msg_status (status),
    CONSTRAINT fk_wa_msg_conversa FOREIGN KEY (conversa_id) REFERENCES wa_conversas(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS wa_webhook_eventos (
    id                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    provider              VARCHAR(32) NOT NULL DEFAULT 'zapi',
    event_external_id     VARCHAR(120) NULL,
    dedupe_key            VARCHAR(191) NOT NULL,
    payload_json          LONGTEXT NOT NULL,
    recebido_em           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    processado_ok         TINYINT(1) NOT NULL DEFAULT 0,
    erro                  VARCHAR(255) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uk_wa_webhook_dedupe (dedupe_key),
    KEY idx_wa_webhook_event_external (event_external_id),
    KEY idx_wa_webhook_recebido (recebido_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
