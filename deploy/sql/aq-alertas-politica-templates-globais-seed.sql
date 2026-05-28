-- Templates padrão globais (sistema_codigo = 0): títulos/corpos com prefixo por tipo + placeholders.
-- Executar depois de aq-alertas-politica-mensagens.sql. Idempotente (reexecutar sobrescreve os mesmos textos).

UPDATE aq_alertas_politica SET titulo_template = '🔴 WAN offline | #{codigo} {nome}', corpo_template = 'Tipo: WAN / Internet do local\nTempo offline: {offline_min} min\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'wan_offline';

UPDATE aq_alertas_politica SET titulo_template = '❌ Sem API | #{codigo} {nome}', corpo_template = 'Tipo: dados sem retorno (API)\nSem resposta há ~{h} h\nEquipamento / link: verificar\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'dados_sem_retorno';

UPDATE aq_alertas_politica SET titulo_template = '⏸️ Dados parados | #{codigo} {nome}', corpo_template = 'Tipo: dados congelados (sensores sem variação)\nTempo: ~{h} h | Sup {txt_sup}% | Inf {txt_inf}%\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'dados_congelados';

UPDATE aq_alertas_politica SET titulo_template = '🌊 Transbordo SUP | #{codigo} {nome}', corpo_template = 'Tipo: transbordo reservatório superior\nEA1={ea1} (máx. calib. {ea_max_sup}){pct_txt}\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'sup_transbordo';

UPDATE aq_alertas_politica SET titulo_template = '🌊 Transbordo INF | #{codigo} {nome}', corpo_template = 'Tipo: transbordo reservatório inferior\nEA2={ea2} (máx. calib. {ea_max_inf}){pct_txt}\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'inf_transbordo';

UPDATE aq_alertas_politica SET titulo_template = '📈 Ultrapassagem SUP | #{codigo} {nome}', corpo_template = 'Tipo: nível superior > 100%\nLeitura: {sup}%\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'sup_ultrapassagem';

UPDATE aq_alertas_politica SET titulo_template = '🚨 Nível CRÍTICO SUP | #{codigo} {nome}', corpo_template = 'Tipo: reservatório superior crítico\nNível: {sup}% (≤ {sup_crit}%)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'sup_critico';

UPDATE aq_alertas_politica SET titulo_template = '⚠️ Aviso mínimo SUP | #{codigo} {nome}', corpo_template = 'Tipo: reservatório superior abaixo do aviso\nNível: {sup}% (aviso {sup_warn}%)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'sup_aviso';

UPDATE aq_alertas_politica SET titulo_template = '📈 Ultrapassagem INF | #{codigo} {nome}', corpo_template = 'Tipo: nível inferior > 100%\nLeitura: {inf}%\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'inf_ultrapassagem';

UPDATE aq_alertas_politica SET titulo_template = '🚨 Nível CRÍTICO INF | #{codigo} {nome}', corpo_template = 'Tipo: reservatório inferior crítico\nNível: {inf}% (≤ {inf_crit}%)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'inf_critico';

UPDATE aq_alertas_politica SET titulo_template = '⚠️ Aviso mínimo INF | #{codigo} {nome}', corpo_template = 'Tipo: reservatório inferior abaixo do aviso\nNível: {inf}% (aviso {inf_warn}%)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'inf_aviso';

UPDATE aq_alertas_politica SET titulo_template = '🌙 Vazamento noturno | #{codigo} {nome}', corpo_template = 'Tipo: consumo noturno elevado\nVazão: {vazao_lh} L/h (limite {limite_lh} L/h)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'vazamento_noturno';

UPDATE aq_alertas_politica SET titulo_template = '📊 Consumo anômalo (dia) | #{codigo} {nome}', corpo_template = 'Tipo: consumo diário acima do normal\nHoje: {consumo_hoje} m³ ({fator}x vs média {media_diaria} m³/dia)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'consumo_anomalo_diario';

UPDATE aq_alertas_politica SET titulo_template = '⚡ Surto elétrico | #{codigo} {nome}', corpo_template = 'Tipo: surto elétrico ({bomba_nome})\nDesligar e verificar proteções.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba0_surto';

UPDATE aq_alertas_politica SET titulo_template = '⚡ Surto elétrico | #{codigo} {nome}', corpo_template = 'Tipo: surto elétrico ({bomba_nome})\nDesligar e verificar proteções.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba1_surto';

UPDATE aq_alertas_politica SET titulo_template = '⚡ Surto elétrico | #{codigo} {nome}', corpo_template = 'Tipo: surto elétrico ({bomba_nome})\nDesligar e verificar proteções.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba2_surto';

UPDATE aq_alertas_politica SET titulo_template = '🔧 Falha de bomba | #{codigo} {nome}', corpo_template = 'Tipo: falha elétrica ({bomba_nome})\nVerificar painel / contactores.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba0_falha';

UPDATE aq_alertas_politica SET titulo_template = '🔧 Falha de bomba | #{codigo} {nome}', corpo_template = 'Tipo: falha elétrica ({bomba_nome})\nVerificar painel / contactores.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba1_falha';

UPDATE aq_alertas_politica SET titulo_template = '🔧 Falha de bomba | #{codigo} {nome}', corpo_template = 'Tipo: falha elétrica ({bomba_nome})\nVerificar painel / contactores.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba2_falha';
