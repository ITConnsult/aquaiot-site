-- AquaIOT — Migração: alinhar perfis e planos com verificação granular na API
-- Executar UMA VEZ após deploy de api/actions/client.php, historico.php, faturas.php, push.php
-- e catálogos ACOES_CATALOGO / FEATURES_CATALOGO atualizados.

-- ── Perfis: baseline de leitura (todos os perfis com pelo menos uma permissão) ──
INSERT IGNORE INTO aq_perfis_acoes (perfil_id, acao)
SELECT id, 'status' FROM aq_perfis;

-- Painel Monitron / alarmes (não usar "status" aqui: após o INSERT acima todos teriam status e receberiam dashboard)
INSERT IGNORE INTO aq_perfis_acoes (perfil_id, acao)
SELECT DISTINCT perfil_id, 'dashboard'
FROM aq_perfis_acoes
WHERE acao IN ('consumo', 'eventos', 'nivel', 'alertas_get', 'dashboard', 'sistema_config', 'io_config_get');

-- Histórico de nível (API nivel_historico*) — não condicionar em "status" (passa a existir em todos após o 1º INSERT)
INSERT IGNORE INTO aq_perfis_acoes (perfil_id, acao)
SELECT DISTINCT perfil_id, 'nivel'
FROM aq_perfis_acoes
WHERE acao IN ('consumo', 'eventos', 'nivel', 'dashboard');

-- Autonomia hídrica
INSERT IGNORE INTO aq_perfis_acoes (perfil_id, acao)
SELECT DISTINCT perfil_id, 'autonomia_get'
FROM aq_perfis_acoes
WHERE acao IN ('consumo', 'nivel', 'eventos', 'dashboard');

-- Push vinculado a sistema
INSERT IGNORE INTO aq_perfis_acoes (perfil_id, acao)
SELECT DISTINCT perfil_id, 'push_subscribe'
FROM aq_perfis_acoes
WHERE acao IN ('alertas_get', 'consumo', 'eventos', 'nivel', 'dashboard');

-- Download de fatura (quem já envia ou lista)
INSERT IGNORE INTO aq_perfis_acoes (perfil_id, acao)
SELECT DISTINCT perfil_id, 'fatura_download'
FROM aq_perfis_acoes
WHERE acao IN ('fatura_listar', 'fatura_upload');

-- ── Planos: feature autonomia onde já há nível ou consumo (comportamento anterior) ──
INSERT IGNORE INTO aq_planos_features (plano_id, feature_slug)
SELECT DISTINCT p.id, 'autonomia'
FROM aq_planos p
JOIN aq_planos_features pf ON pf.plano_id = p.id
WHERE pf.feature_slug IN ('nivel', 'consumo');
