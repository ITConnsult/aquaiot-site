-- AquaIOT v2 — Layouts personalizáveis do admin (Visão geral, GridStack)
-- Executar uma vez na base de homologação (e produção quando aplicável).
-- API: api/actions/dashboard_layout.php (save/load/list/delete/reset)

CREATE TABLE IF NOT EXISTS aq_dashboard_layouts (
    id            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    cliente_id    INT UNSIGNED     NOT NULL COMMENT 'Utilizador (admin) em sessão — aq_clientes.id',
    tela          VARCHAR(64)      NOT NULL COMMENT 'Identificador sanitizado (ex.: visaogeral)',
    nome_view     VARCHAR(64)      NOT NULL COMMENT '_default ou nome da visualização (até 60 chars na API)',
    layout_json   LONGTEXT         NOT NULL COMMENT 'JSON: items (grid), _hidden (cards ocultos), etc.',
    atualizado_em DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_dashboard_layouts_cliente_tela_view (cliente_id, tela, nome_view),
    KEY idx_dashboard_layouts_cliente_tela (cliente_id, tela),
    CONSTRAINT fk_dashboard_layouts_cliente
        FOREIGN KEY (cliente_id) REFERENCES aq_clientes (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
