-- AquaIOT — Modelo completo de alertas: defaults globais + política por tipo (cooldown / push / WhatsApp).
-- Executar na BD da app (homolog e prod). Erros 1050/1061 = já aplicado.

CREATE TABLE IF NOT EXISTS aq_alertas_defaults (
    id                      INT UNSIGNED NOT NULL PRIMARY KEY DEFAULT 1,
    cooldown_min_padrao     INT UNSIGNED NOT NULL DEFAULT 30 COMMENT 'Cooldown quando política.cooldown_min é NULL e o cron não passa legado',
    nivel_sup_warn          TINYINT UNSIGNED NOT NULL DEFAULT 25,
    nivel_sup_crit          TINYINT UNSIGNED NOT NULL DEFAULT 15,
    nivel_inf_warn          TINYINT UNSIGNED NOT NULL DEFAULT 25,
    nivel_inf_crit          TINYINT UNSIGNED NOT NULL DEFAULT 15,
    atualizado_em           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO aq_alertas_defaults (id, cooldown_min_padrao, nivel_sup_warn, nivel_sup_crit, nivel_inf_warn, nivel_inf_crit)
VALUES (1, 30, 25, 15, 25, 15)
ON DUPLICATE KEY UPDATE id = id;

CREATE TABLE IF NOT EXISTS aq_alertas_politica (
    sistema_codigo   INT UNSIGNED NOT NULL COMMENT '0 = modelo global; >0 = override por sistema',
    tipo              VARCHAR(48) NOT NULL,
    ativo             TINYINT(1) NOT NULL DEFAULT 1 COMMENT '0 = tipo desativado para este escopo',
    cooldown_min      INT UNSIGNED NULL COMMENT 'NULL = usar legado do cron ou cooldown_min_padrao',
    push_ativo        TINYINT(1) NOT NULL DEFAULT 1,
    whatsapp_ativo    TINYINT(1) NOT NULL DEFAULT 1,
    atualizado_em     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (sistema_codigo, tipo),
    KEY idx_politica_sistema (sistema_codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Modelo global (sistema_codigo = 0): cooldowns alinhados ao cron_alertas.php original
INSERT INTO aq_alertas_politica (sistema_codigo, tipo, ativo, cooldown_min, push_ativo, whatsapp_ativo) VALUES
(0, 'wan_offline',              1, 120,  1, 1),
(0, 'dados_sem_retorno',        1, 120,  1, 1),
(0, 'dados_congelados',         1, 120,  1, 1),
(0, 'sup_transbordo',           1, 60,   1, 1),
(0, 'inf_transbordo',           1, 60,   1, 1),
(0, 'sup_ultrapassagem',        1, 60,   1, 1),
(0, 'sup_critico',              1, NULL, 1, 1),
(0, 'sup_aviso',                1, NULL, 1, 1),
(0, 'inf_ultrapassagem',        1, 60,   1, 1),
(0, 'inf_critico',              1, NULL, 1, 1),
(0, 'inf_aviso',                1, NULL, 1, 1),
(0, 'vazamento_noturno',        1, 240,  1, 1),
(0, 'consumo_anomalo_diario',   1, 1440, 1, 1),
(0, 'bomba0_surto',             1, 60,   1, 1),
(0, 'bomba0_falha',             1, 60,   1, 1),
(0, 'bomba1_surto',             1, 60,   1, 1),
(0, 'bomba1_falha',             1, 60,   1, 1),
(0, 'bomba2_surto',             1, 60,   1, 1),
(0, 'bomba2_falha',             1, 60,   1, 1)
ON DUPLICATE KEY UPDATE
    ativo = VALUES(ativo),
    cooldown_min = VALUES(cooldown_min),
    push_ativo = VALUES(push_ativo),
    whatsapp_ativo = VALUES(whatsapp_ativo);
