-- ============================================================
-- AquaIOT — Proposta comercial IA + composição por tipo de solução
-- Executar na base da app v2 (após orcamento_schema.sql).
-- ============================================================

-- ── Tipos de solução (objetivo do wizard) ───────────────────────────────────
CREATE TABLE IF NOT EXISTS prop_tipos_solucao (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo          VARCHAR(48)  NOT NULL,
    nome            VARCHAR(160) NOT NULL,
    descricao       TEXT         DEFAULT NULL,
    kit_id          INT UNSIGNED DEFAULT NULL COMMENT 'Kit orc_* sugerido (opcional)',
    ativo           TINYINT(1)   NOT NULL DEFAULT 1,
    ordem           SMALLINT     NOT NULL DEFAULT 0,
    notas_ia        TEXT         DEFAULT NULL COMMENT 'Contexto fixo injetado na IA',
    textos_narrativa_json JSON   DEFAULT NULL COMMENT 'Templates HTML por secção da proposta pública',
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_prop_tipo_codigo (codigo),
    INDEX idx_prop_tipo_ativo (ativo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Grupos (ex.: medição = hidrômetro+sensor OU só sensor) ───────────────────
CREATE TABLE IF NOT EXISTS prop_solucao_grupos (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo_solucao_id INT UNSIGNED NOT NULL,
    codigo          VARCHAR(48)  NOT NULL,
    titulo          VARCHAR(160) NOT NULL,
    modo            ENUM('fixo','escolha_unica','opcionais') NOT NULL DEFAULT 'fixo',
    ajuda           VARCHAR(500) DEFAULT NULL,
    ordem           SMALLINT     NOT NULL DEFAULT 0,
    UNIQUE KEY uq_prop_grupo (tipo_solucao_id, codigo),
    INDEX idx_prop_grupo_tipo (tipo_solucao_id),
    FOREIGN KEY (tipo_solucao_id) REFERENCES prop_tipos_solucao(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Itens da composição (ligados ao catálogo orc_*) ─────────────────────────
CREATE TABLE IF NOT EXISTS prop_solucao_itens (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo_solucao_id     INT UNSIGNED NOT NULL,
    grupo_id            INT UNSIGNED DEFAULT NULL,
    codigo              VARCHAR(64)  NOT NULL,
    nome_exibicao       VARCHAR(200) NOT NULL,
    tipo_linha          ENUM('produto','servico','despesa') NOT NULL DEFAULT 'produto',
    produto_id          INT UNSIGNED DEFAULT NULL,
    servico_id          INT UNSIGNED DEFAULT NULL,
    obrigatoriedade     ENUM('obrigatorio','opcional','condicional') NOT NULL DEFAULT 'obrigatorio',
    condicao            ENUM(
        'sempre',
        'se_nao_possui_medidor_compativel',
        'se_possui_medidor_compativel',
        'por_unidade',
        'por_torre',
        'por_reservatorio',
        'por_complexidade_mao_obra'
    ) NOT NULL DEFAULT 'sempre',
    quantidade_tipo     ENUM('fixo','por_unidade','por_torre','por_reservatorio') NOT NULL DEFAULT 'fixo',
    quantidade_padrao   DECIMAL(10,3) NOT NULL DEFAULT 1.000,
    preco_venda_override DECIMAL(10,2) DEFAULT NULL COMMENT 'NULL = catálogo orc_*',
    exibir_a_partir_de  TINYINT(1)   NOT NULL DEFAULT 0,
    eh_padrao_escolha   TINYINT(1)   NOT NULL DEFAULT 0 COMMENT 'Default em escolha_unica',
    ordem               SMALLINT     NOT NULL DEFAULT 0,
    notas_ia            TEXT         DEFAULT NULL,
    ativo               TINYINT(1)   NOT NULL DEFAULT 1,
    UNIQUE KEY uq_prop_item (tipo_solucao_id, codigo),
    INDEX idx_prop_item_tipo (tipo_solucao_id),
    INDEX idx_prop_item_grupo (grupo_id),
    FOREIGN KEY (tipo_solucao_id) REFERENCES prop_tipos_solucao(id) ON DELETE CASCADE,
    FOREIGN KEY (grupo_id) REFERENCES prop_solucao_grupos(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Mão de obra por complexidade (por tipo de solução) ──────────────────────
CREATE TABLE IF NOT EXISTS prop_solucao_mao_obra (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo_solucao_id INT UNSIGNED NOT NULL,
    complexidade    ENUM('simples','media','alta') NOT NULL,
    servico_id      INT UNSIGNED DEFAULT NULL,
    valor_override  DECIMAL(10,2) DEFAULT NULL,
    descricao       VARCHAR(200) DEFAULT NULL,
    UNIQUE KEY uq_prop_mo (tipo_solucao_id, complexidade),
    FOREIGN KEY (tipo_solucao_id) REFERENCES prop_tipos_solucao(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Despesas modelo (deslocamento, refeição, …) ─────────────────────────────
CREATE TABLE IF NOT EXISTS prop_solucao_despesas (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo_solucao_id INT UNSIGNED DEFAULT NULL COMMENT 'NULL = todas as soluções',
    codigo          VARCHAR(48)  NOT NULL,
    nome            VARCHAR(160) NOT NULL,
    valor_padrao    DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    obrigatorio     TINYINT(1)   NOT NULL DEFAULT 0,
    ativo           TINYINT(1)   NOT NULL DEFAULT 1,
    ordem           SMALLINT     NOT NULL DEFAULT 0,
    UNIQUE KEY uq_prop_desp (tipo_solucao_id, codigo),
    INDEX idx_prop_desp_tipo (tipo_solucao_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Proposta narrativa (1:1 com orçamento no MVP) ───────────────────────────
CREATE TABLE IF NOT EXISTS prop_propostas (
    id                      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    orcamento_id            INT UNSIGNED NOT NULL,
    tipo_solucao_id         INT UNSIGNED NOT NULL,
    token                   CHAR(64)     DEFAULT NULL,
    objetivo_outro          VARCHAR(300) DEFAULT NULL,
    tom_formal              TINYINT(1)   NOT NULL DEFAULT 1,
    tom_resumo_whatsapp     TINYINT(1)   NOT NULL DEFAULT 0,
    unidades                INT UNSIGNED DEFAULT NULL,
    torres                  INT UNSIGNED DEFAULT NULL,
    reservatorios           INT UNSIGNED DEFAULT NULL,
    possui_hidrometro_compativel TINYINT(1) DEFAULT NULL,
    complexidade_mao_obra   ENUM('simples','media','alta') DEFAULT 'media',
    wizard_json             JSON         DEFAULT NULL COMMENT 'escolhas, flags despesas, etc.',
    secoes_json             JSON         DEFAULT NULL,
    composicao_snapshot_json JSON        DEFAULT NULL COMMENT 'Linhas geradas na criação',
    status                  ENUM('rascunho','revisao','enviado','visualizado','aprovado','expirado','cancelado')
                            NOT NULL DEFAULT 'rascunho',
    validade                DATE         DEFAULT NULL,
    enviado_em              DATETIME     DEFAULT NULL,
    visualizado_em          DATETIME     DEFAULT NULL,
    visualizacoes           INT UNSIGNED NOT NULL DEFAULT 0,
    ip_primeira_visualizacao VARCHAR(45) DEFAULT NULL,
    aprovado_em             DATETIME     DEFAULT NULL,
    nome_assinante          VARCHAR(200) DEFAULT NULL,
    assinante_email         VARCHAR(255) DEFAULT NULL,
    assinante_telefone      VARCHAR(40)  DEFAULT NULL,
    ip_aprovacao            VARCHAR(45)  DEFAULT NULL,
    vendedor_id             INT UNSIGNED DEFAULT NULL,
    criado_por              INT UNSIGNED DEFAULT NULL,
    criado_em               DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_prop_orcamento (orcamento_id),
    UNIQUE KEY uq_prop_token (token),
    INDEX idx_prop_status (status),
    INDEX idx_prop_validade (validade),
    FOREIGN KEY (tipo_solucao_id) REFERENCES prop_tipos_solucao(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Base de conhecimento para IA ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS prop_conhecimento_itens (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoria       VARCHAR(64)  NOT NULL,
    titulo          VARCHAR(200) NOT NULL,
    corpo           TEXT         NOT NULL,
    tags            VARCHAR(255) DEFAULT NULL COMMENT 'individualizacao,bombas,...',
    ativo           TINYINT(1)   NOT NULL DEFAULT 1,
    ordem           SMALLINT     NOT NULL DEFAULT 0,
    versao          SMALLINT     NOT NULL DEFAULT 1,
    atualizado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_prop_conh_cat (categoria),
    INDEX idx_prop_conh_ativo (ativo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── SEED: tipos de solução ──────────────────────────────────────────────────
INSERT INTO prop_tipos_solucao (codigo, nome, descricao, ordem, notas_ia) VALUES
('individualizacao', 'Individualização de consumo', 'Medição por unidade, rateio e transparência para assembleia.', 10,
 'Foco: medidor por apartamento, gateway, transmissão de dados, instalação e despesas de campo.'),
('automacao_bombas_nivel', 'Automação de bombas e nível', 'Monitoramento de reservatórios, bombas e alertas.', 20,
 'Foco: sensores de nível, automação de bombas, painel remoto, instalação.'),
('monitoramento_basico', 'Monitoramento básico (KIT Nível)', 'Nível de reservatórios e alertas essenciais.', 30,
 'Foco: telemetria de nível, app, alertas, suporte.'),
('pacote_completo', 'Pacote completo (KIT Completo)', 'Solução integral: nível, bombas, consumo, vazamentos e IA.', 40,
 'Foco: escopo amplo; alinhar expectativas de investimento e mensalidade.'),
('outro', 'Outro / sob medida', 'Escopo customizado — revisão manual obrigatória.', 99,
 'Descrever escopo com cuidado; não assumir hardware não listado na composição.')
ON DUPLICATE KEY UPDATE nome = VALUES(nome), descricao = VALUES(descricao), notas_ia = VALUES(notas_ia);

-- ── SEED: individualização — grupo medição ──────────────────────────────────
INSERT INTO prop_solucao_grupos (tipo_solucao_id, codigo, titulo, modo, ajuda, ordem)
SELECT id, 'medicao_unidade', 'Medição por unidade', 'escolha_unica',
       'Se o condomínio já possui hidrômetro compatível, pode usar apenas o sensor/transmissor.', 10
FROM prop_tipos_solucao WHERE codigo = 'individualizacao'
ON DUPLICATE KEY UPDATE titulo = VALUES(titulo), modo = VALUES(modo), ajuda = VALUES(ajuda);

-- Itens individualização (produto_id/servico_id NULL até ligar ao catálogo orc_*)
INSERT INTO prop_solucao_itens (
    tipo_solucao_id, grupo_id, codigo, nome_exibicao, tipo_linha,
    obrigatoriedade, condicao, quantidade_tipo, quantidade_padrao,
    preco_venda_override, exibir_a_partir_de, eh_padrao_escolha, ordem, notas_ia
)
SELECT t.id, g.id, v.codigo, v.nome, v.tipo_linha, v.obrigatoriedade, v.condicao, v.qtd_tipo, v.qtd,
       v.preco, v.a_partir, v.padrao, v.ordem, v.notas
FROM prop_tipos_solucao t
JOIN prop_solucao_grupos g ON g.tipo_solucao_id = t.id AND g.codigo = 'medicao_unidade'
JOIN (
    SELECT 'hidrometro_sensor_unidade' AS codigo, 'Hidrômetro + sensor por unidade' AS nome, 'produto' AS tipo_linha,
           'condicional' AS obrigatoriedade, 'se_nao_possui_medidor_compativel' AS condicao,
           'por_unidade' AS qtd_tipo, 1 AS qtd, NULL AS preco, 1 AS a_partir, 1 AS padrao, 11 AS ordem,
           'Kit completo por apartamento quando não há medidor compatível.' AS notas
    UNION ALL SELECT 'sensor_apenas_unidade', 'Sensor/transmissor por unidade (medidor existente)', 'produto',
           'condicional', 'se_possui_medidor_compativel', 'por_unidade', 1, NULL, 1, 0, 12,
           'Apenas sensor quando o hidrômetro do condomínio/unidade já é compatível.'
) v ON 1=1
WHERE t.codigo = 'individualizacao'
ON DUPLICATE KEY UPDATE nome_exibicao = VALUES(nome_exibicao), notas_ia = VALUES(notas_ia);

-- Infraestrutura (fora do grupo escolha_unica de medição)
INSERT INTO prop_solucao_itens (
    tipo_solucao_id, grupo_id, codigo, nome_exibicao, tipo_linha,
    obrigatoriedade, condicao, quantidade_tipo, quantidade_padrao,
    preco_venda_override, exibir_a_partir_de, ordem, notas_ia
)
SELECT t.id, NULL, 'gateway_individualizacao', 'Gateway / concentrador de dados', 'produto',
       'obrigatorio', 'sempre', 'fixo', 1, NULL, 0, 20,
       'Mínimo 1 por condomínio; em prédios grandes ou vários blocos pode ser necessário mais de um (informar no wizard).'
FROM prop_tipos_solucao t WHERE t.codigo = 'individualizacao'
ON DUPLICATE KEY UPDATE nome_exibicao = VALUES(nome_exibicao), grupo_id = NULL, obrigatoriedade = 'obrigatorio', notas_ia = VALUES(notas_ia);

INSERT INTO prop_solucao_itens (
    tipo_solucao_id, grupo_id, codigo, nome_exibicao, tipo_linha,
    obrigatoriedade, condicao, quantidade_tipo, quantidade_padrao,
    preco_venda_override, exibir_a_partir_de, ordem, notas_ia
)
SELECT t.id, NULL, 'transmissor_repetidor', 'Transmissor RF (até 4 relógios / 30 m)', 'produto',
       'obrigatorio', 'sempre', 'fixo', 1, NULL, 0, 25,
       'Obrigatório. Cada transmissor atende até 4 relógios (alcance ~30 m). Quantidade = torres × andares × ceil(relógios no andar ÷ 4). Ex.: 5 andares com 3 relógios/andar → 5 transmissores (1 por andar).'
FROM prop_tipos_solucao t WHERE t.codigo = 'individualizacao'
ON DUPLICATE KEY UPDATE nome_exibicao = VALUES(nome_exibicao), grupo_id = NULL, obrigatoriedade = 'obrigatorio', notas_ia = VALUES(notas_ia);

-- Mão de obra individualização
INSERT INTO prop_solucao_mao_obra (tipo_solucao_id, complexidade, valor_override, descricao)
SELECT id, 'simples', 1800.00, 'Instalação padrão (até 40 unidades, 1 torre)' FROM prop_tipos_solucao WHERE codigo = 'individualizacao'
ON DUPLICATE KEY UPDATE valor_override = VALUES(valor_override);
INSERT INTO prop_solucao_mao_obra (tipo_solucao_id, complexidade, valor_override, descricao)
SELECT id, 'media', 2800.00, 'Instalação média (múltiplas torres / acesso)' FROM prop_tipos_solucao WHERE codigo = 'individualizacao'
ON DUPLICATE KEY UPDATE valor_override = VALUES(valor_override);
INSERT INTO prop_solucao_mao_obra (tipo_solucao_id, complexidade, valor_override, descricao)
SELECT id, 'alta', 4200.00, 'Instalação complexa (obra, retrofit, muitas unidades)' FROM prop_tipos_solucao WHERE codigo = 'individualizacao'
ON DUPLICATE KEY UPDATE valor_override = VALUES(valor_override);

INSERT INTO prop_solucao_itens (
    tipo_solucao_id, grupo_id, codigo, nome_exibicao, tipo_linha,
    obrigatoriedade, condicao, quantidade_tipo, quantidade_padrao, ordem, notas_ia
)
SELECT t.id, NULL, 'mao_obra_instalacao', 'Mão de obra — instalação e comissionamento', 'servico',
       'obrigatorio', 'por_complexidade_mao_obra', 'fixo', 1, 30,
       'Valor unitário por complexidade × quantidade de unidades do condomínio.'
FROM prop_tipos_solucao t WHERE t.codigo = 'individualizacao'
ON DUPLICATE KEY UPDATE nome_exibicao = VALUES(nome_exibicao);

-- Despesas
INSERT INTO prop_solucao_despesas (tipo_solucao_id, codigo, nome, valor_padrao, obrigatorio, ordem)
SELECT id, 'deslocamento', 'Deslocamento (equipe técnica)', 350.00, 0, 10 FROM prop_tipos_solucao WHERE codigo = 'individualizacao'
ON DUPLICATE KEY UPDATE nome = VALUES(nome), valor_padrao = VALUES(valor_padrao);
INSERT INTO prop_solucao_despesas (tipo_solucao_id, codigo, nome, valor_padrao, obrigatorio, ordem)
SELECT id, 'refeicao', 'Refeição / alimentação equipe', 120.00, 0, 20 FROM prop_tipos_solucao WHERE codigo = 'individualizacao'
ON DUPLICATE KEY UPDATE nome = VALUES(nome), valor_padrao = VALUES(valor_padrao);

-- Despesas globais (tipos sem despesas próprias) — não duplicar codigo já definido no tipo
INSERT INTO prop_solucao_despesas (tipo_solucao_id, codigo, nome, valor_padrao, obrigatorio, ordem)
SELECT NULL, 'deslocamento', 'Deslocamento', 350.00, 0, 10
WHERE NOT EXISTS (
    SELECT 1 FROM prop_solucao_despesas d
    INNER JOIN prop_tipos_solucao t ON t.id = d.tipo_solucao_id
    WHERE d.codigo = 'deslocamento' AND t.codigo = 'individualizacao' AND d.ativo = 1
)
ON DUPLICATE KEY UPDATE nome = VALUES(nome);
INSERT INTO prop_solucao_despesas (tipo_solucao_id, codigo, nome, valor_padrao, obrigatorio, ordem)
SELECT NULL, 'refeicao', 'Refeição equipe', 120.00, 0, 20
WHERE NOT EXISTS (
    SELECT 1 FROM prop_solucao_despesas d
    INNER JOIN prop_tipos_solucao t ON t.id = d.tipo_solucao_id
    WHERE d.codigo = 'refeicao' AND t.codigo = 'individualizacao' AND d.ativo = 1
)
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

-- Conhecimento inicial
INSERT INTO prop_conhecimento_itens (categoria, titulo, corpo, tags, ordem) VALUES
('empresa', 'AquaIOT em uma frase',
 'Telemetria e gestão hídrica para condomínios: nível, bombas, consumo, alertas e suporte especializado em Santa Catarina.',
 'geral', 1),
('legal', 'Validade e aceite',
 'Proposta válida por 30 dias após o envio. Após a data, solicitar nova proposta. A assinatura eletrónica confirma aceite dos termos e valores apresentados.',
 'geral,legal', 2)
ON DUPLICATE KEY UPDATE corpo = VALUES(corpo);
