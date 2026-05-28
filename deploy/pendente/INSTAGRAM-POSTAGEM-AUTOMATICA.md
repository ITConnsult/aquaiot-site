# Instagram — postagem automatizada com IA

**Status:** **MVP implementado** — OAuth Meta conectado; homologação editorial e publicação em curso  
**Última revisão:** 2026-05-26  
**Público:** produto, marketing, desenvolvimento  
**Referências Meta:** [Content Publishing](https://developers.facebook.com/docs/instagram-platform/content-publishing), [App Review](https://developers.facebook.com/docs/instagram-platform/overview)

### Estado atual (2026-05-26)

| Item | Situação |
|------|----------|
| **Backend + UI admin** | Implementado (`admin.php` → aba Instagram) |
| **Conta Instagram** | **@aqua.iot** ligada via Page Facebook **Aquaiot** |
| **App Meta** | `aquaiotv2` — modo **Development** |
| **OAuth redirect** | `https://aquaiot.com.br/aquaiot-v2/api/?action=ig_oauth_callback` |
| **Config login** | `META_FB_CONFIG_ID` + Facebook Login for Business |
| **IA (Claude)** | `InstagramContentGenerator` — 3 sugestões por briefing |
| **Teste end-to-end** | OAuth OK; **2 posts publicados** no @aqua.iot |
| **Cron publicação** | Instalado (a cada 2 min) |

---

## 1. Resumo executivo

| Pergunta | Resposta |
|----------|----------|
| **É viável?** | **Sim**, para conta **Instagram Business** ligada a **Página Facebook**, com app Meta aprovado e publicação via **Instagram Graph API**. |
| **Agendar no Instagram nativamente pela API?** | **Não de forma fiável** como no Facebook Pages. O agendamento é **vosso**: guardar data/hora na BD e um **cron** publica no momento certo. |
| **Encaixa no AquaIOT?** | **Sim** — painel admin PHP, crons, uploads e **Claude** (`CLAUDE_API_KEY`, `ClaudeAnalysis.php`) já existem. |
| **Maior risco** | **App Review da Meta** (2–4 semanas) + manutenção de **token OAuth** (expira, reconectar). |
| **Esforço MVP** (feed imagem + IA + preview + aprovação + agendar) | **~18–25 dias** de desenvolvimento + **~1–2 semanas** de espera Meta (paralelo). |
| **Esforço completo** (carrossel, Reels, métricas) | **+15–25 dias** adicionais. |

**Recomendação:** avançar em **fases**. Fase 1 valida fluxo editorial (IA → preview → aprovar → publicar/agendar) com **1 imagem por post**. Só depois carrossel, vídeo/Reels e relatórios.

---

## 2. O que você pediu (escopo funcional)

| Requisito | Descrição | Viabilidade técnica |
|-----------|-----------|---------------------|
| **IA para conteúdo** | Legenda, hashtags, ideias de post a partir de briefing (tema, tom AquaIOT) | ✅ Claude (mesmo padrão de `faturas.php` / `ClaudeAnalysis.php`) |
| **Preview** | Ver como ficará no feed antes de publicar | ✅ UI (mock do card Instagram); imagem real + legenda |
| **Data de postagem** | Agendar para publicar depois | ✅ Cron + fila na BD (Meta não agenda por vós) |
| **Sugestões** | Várias opções de texto (ou de ângulo) para escolher | ✅ 2–3 variantes por chamada Claude |
| **Aprovação** | Rascunho → revisão → aprovado → publicar/agendar | ✅ Workflow de estados + permissão admin |

**Fora do MVP inicial (fase posterior):** Stories, Reels, publicar em múltiplas contas, comentários automáticos, DMs, ads.

---

## 3. Pré-requisitos Meta (obrigatórios)

Sem isto, **não há publicação automática oficial**.

1. **Conta Instagram Business** (não basta conta pessoal).
2. **Página Facebook** associada à conta Instagram.
3. **App no [Meta for Developers](https://developers.facebook.com/)** (tipo Business).
4. **Permissões** (nomes actuais 2025+):
   - `instagram_business_basic`
   - `instagram_business_content_publish`
5. **App Review** — vídeo a mostrar o fluxo completo (login Meta → criar post → aprovar → publicar). Tipicamente **2–4 semanas**.
6. **Token de longa duração** — Page Access Token; renovação periódica; fluxo “Reconectar Instagram” no admin.

---

## 3.1 Processo junto à Meta Business (passo-a-passo)

Esta secção é para o checklist operacional “o que vocês precisam fazer” dentro da Meta (antes do AquaIOT conseguir publicar).

### A) Preparar contas (Business)
1. Garantir que a conta **Instagram** é **Business** (ou Creator migrada para Business).
2. Associar a conta Instagram a uma **Página Facebook** (Page) que vocês gerem.
3. Confirmar que o mesmo utilizador (ou equipa) tem papel de gestão tanto na **Business Manager** quanto na **Page**.

### B) Criar o App e configurar permissões
4. Ir a **Meta for Developers** e criar um **App** (Business).
5. Adicionar o produto **Instagram Graph API** ao app.
6. Configurar o **OAuth** do app:
   - Definir redirect URIs (ex.: endpoint no AquaIOT para `ig_oauth_callback`).
   - Garantir que o utilizador consegue autenticar e autorizar no fluxo OAuth.
7. Solicitar/ativar as permissões:
   - `instagram_business_basic`
   - `instagram_business_content_publish`
8. Ir em **App Review** e preparar o que é exigido:
   - **Screencast/vídeo** mostrando o fluxo completo (login Meta → criar conteúdo → aprovar → publicar).
   - Explicar com clareza o caso de uso: “o cliente aprova no painel do AquaIOT e o sistema publica/agendar via API”.
   - Informar que o conteúdo usa imagens (feed) no MVP (1 imagem por post).

### C) Permissões “para publicar” (ligação com a Page)
9. Em alguns casos, a Page pode exigir validações adicionais de autorização de publicação (PPA). Se a Meta pedir, vocês precisarão cumprir o requisito na Page.

### D) Teste com Development e depois publicar
10. Com o app em **Development**, criar testers/utilizadores autorizados e testar:
   - Conseguir obter o IG user id
   - Conectar e gerar tokens
   - Confirmar que `media` e `media_publish` funcionam para publicação imediata
11. Após aprovação de App Review, alternar para modo **Production**.

### E) Agendamento: implementação do lado do AquaIOT
12. A API não funciona como “agenda nativa” com garantias equivalentes ao Facebook Pages. O agendamento do MVP deve ser implementado como:
   - `publish_at` salvo na BD
   - um **cron** publica no instante correto
   - mecanismo de retry/log se falhar

> Nota: isso reduz risco de dependência de parâmetros de agendamento que podem não ser suportados de forma consistente na API.

### Limites da API (planejar produto)

| Limite | Valor típico |
|--------|----------------|
| Posts por API / 24 h | ~**100** (rolling) por conta |
| Legenda | até **2.200** caracteres |
| Hashtags | até **30** |
| Imagem (feed) | URL **pública** HTTPS; JPEG recomendado; largura útil ~320–1440 px |
| Agendamento nativo IG | **Não** — implementar fila + cron |

### Publicação técnica (fluxo Meta)

```mermaid
sequenceDiagram
  participant Admin as Painel AquaIOT
  participant BD as MySQL
  participant Cron as Cron PHP
  participant CDN as URL pública da imagem
  participant Meta as Instagram Graph API

  Admin->>BD: Salvar rascunho / aprovar / agendar
  Admin->>CDN: Upload imagem (docroot ou storage)
  Cron->>BD: Posts com publish_at <= agora
  Cron->>Meta: POST /{ig-user-id}/media (image_url, caption)
  loop Poll até FINISHED
    Cron->>Meta: GET /{container-id}?fields=status_code
  end
  Cron->>Meta: POST /{ig-user-id}/media_publish
  Cron->>BD: status=published + media_id
```

**Vídeo/Reels:** mesmo fluxo com `media_type=REELS`, poll mais longo, requisitos 9:16, 5–90 s — **fase 2**.

---

## 4. Onde encaixa no AquaIOT

| Já existe | Reutilizar para Instagram |
|-----------|---------------------------|
| Painel `admin.php` + abas | Nova aba **Marketing** ou **Redes sociais** |
| `api/action_groups/10-admin.php` | Novo `api/actions/instagram_social.php` + grupo ou extensão admin |
| `ClaudeAnalysis.php` / `aquaiot_anthropic_post_messages` | `InstagramContentGenerator` (legendas, hashtags, 3 sugestões) |
| Upload faturas (`fatura_upload`) | Upload imagem do post + validação MIME/tamanho |
| Crons (`cron_alertas.php`) | `cron_ig_publish.php` (flock, retry, log) |
| `aq_auditoria` | Registar quem aprovou e publicou |
| `private/.env` | `META_APP_ID`, `META_APP_SECRET`, tokens encriptados |

**Não misturar** com portal do cliente (`dashboard.php`) — módulo **só admin/marketing** com `require_admin()` e permissão dedicada (ex.: `ig_posts_gerir`).

---

## 5. Arquitetura proposta (módulo)

### 5.1 Estados do post (workflow)

```
rascunho → sugestoes_ia → em_revisao → aprovado → agendado → publicando → publicado
                              ↘ rejeitado          ↘ falha_publicacao
```

| Estado | Quem age | O que acontece |
|--------|----------|----------------|
| `rascunho` | Marketing | Briefing + imagem opcional |
| `sugestoes_ia` | Sistema | Claude gera 2–3 legendas |
| `em_revisao` | Marketing | Edita texto, vê preview |
| `aprovado` | Gestor/admin | Libera para fila |
| `agendado` | Sistema | `publish_at` no futuro |
| `publicando` | Cron | Container Meta em curso |
| `publicado` | — | `ig_media_id`, link opcional |
| `falha` | — | Erro Meta + retry manual |

### 5.2 Tabelas sugeridas (`deploy/sql/`)

| Tabela | Campos principais |
|--------|-------------------|
| `ig_contas` | `id`, `nome`, `ig_user_id`, `page_id`, `token_enc`, `token_expira`, `ativo` |
| `ig_posts` | `conta_id`, `estado`, `briefing`, `legenda`, `hashtags`, `imagem_path`, `publish_at`, `publicado_em`, `ig_media_id`, `erro`, `criado_por`, `aprovado_por` |
| `ig_post_sugestoes` | `post_id`, `ordem`, `legenda`, `hashtags`, `escolhida` (bool) |
| `ig_post_log` | `post_id`, `evento`, `payload_json`, `created_at` (debug Meta) |

### 5.3 API (actions PHP)

| Action | Função |
|--------|--------|
| `ig_conta_status` | Conta ligada? Token válido? |
| `ig_oauth_start` / `ig_oauth_callback` | Conectar Meta (redirect) |
| `ig_post_listar` | Filtro por estado, data |
| `ig_post_salvar` | Rascunho |
| `ig_post_gerar_sugestoes` | Claude → `ig_post_sugestoes` |
| `ig_post_escolher_sugestao` | Copia para `legenda` |
| `ig_post_preview` | Dados para UI (sem publicar) |
| `ig_post_aprovar` | `em_revisao` → `aprovado` ou `agendado` |
| `ig_post_rejeitar` | Com motivo |
| `ig_post_agendar` | Define `publish_at` |
| `ig_post_publicar_agora` | Enfileira publicação imediata |
| `ig_post_cancelar` | Só se não `publicado` |

### 5.4 Interface admin (telas)

1. **Conta Instagram** — status da ligação Meta, botão reconectar.
2. **Calendário / lista** — posts agendados e rascunhos.
3. **Editor** — upload imagem, briefing, botão «Gerar sugestões com IA».
4. **Painel de sugestões** — cards lado a lado; «Usar esta».
5. **Preview** — moldura estilo feed (foto 1:1 ou 4:5 + legenda truncada + @aquaiot.com.br).
6. **Aprovação** — botões Aprovar / Pedir ajuste / Rejeitar; campo data/hora.
7. **Histórico** — publicados, link para ver no Instagram, erros.

**Assets:** `assets/js/admin-instagram.js`, CSS em `admin-panel.css`, `asset_version` incrementado.

### 5.5 IA — prompt e custos

- **Entrada:** briefing (ex.: «dica economia de água em condomínio»), tom (institucional / dica técnica), CTA opcional (WhatsApp, site).
- **Saída JSON:** 3 objetos `{ legenda, hashtags[] }` — validar tamanho e nº hashtags.
- **Base de conhecimento opcional:** trechos de `config.php` FEATURES, blog, `PROPOSTA-COMERCIAL-IA` (futuro CRUD `ig_conhecimento` à la proposta comercial).
- **Custo:** ~3–8 k tokens/post × N posts/mês — marginal se volume &lt; 30 posts/mês.
- **Rate limit:** reutilizar padrão `rl_*` ou limite por utilizador (`ig_post_gerar_sugestoes`).

### 5.6 Infraestrutura de imagem

A Meta exige **`image_url` pública**. Opções:

| Opção | Prós | Contras |
|-------|------|---------|
| Servir de `public_html/.../storage/ig/` | Simples | URL previsível; proteger com token opaco na path |
| Subdomínio `cdn.aquaiot.com.br` | Limpo | Config Nginx extra |
| S3/R2 + URL assinada curta | Escalável | Mais peças |

**MVP:** pasta sob docroot com nome aleatório (`/aquaiot-v2/storage/ig/{uuid}.jpg`) + Nginx sem listagem.

---

## 6. Fases e esforço estimado

Estimativa para **1 desenvolvedor** familiarizado com o repo AquaIOT. Inclui backend, admin UI, testes em homolog; **não** inclui App Review Meta (calendário paralelo).

| Fase | Entregável | Dias úteis |
|------|------------|------------|
| **0 — Meta & produto** | App Meta, permissões, conta teste, definir tom de voz e templates de prompt | 2–4 (+ 2–4 semanas review Meta) |
| **1 — Base** | SQL, OAuth guardar token, `ig_conta_status`, auditoria | 3–4 |
| **2 — CRUD post** | Lista, rascunho, upload imagem, URL pública | 3–4 |
| **3 — Preview UI** | Componente preview feed (CSS), editor legenda | 2–3 |
| **4 — IA sugestões** | `ig_post_gerar_sugestoes`, escolher variante, validações | 3–4 |
| **5 — Aprovação** | Estados, permissões, aprovar/rejeitar, quem aprovou | 2 |
| **6 — Agendamento** | `publish_at`, calendário, timezone America/Sao_Paulo | 2–3 |
| **7 — Publicação** | `cron_ig_publish.php`, poll container, retry, e-mail se falha | 4–5 |
| **8 — Homolog & doc** | Testes, `deploy/pendente` → guia operacional, checklist deploy | 2–3 |
| **MVP total** | Feed **imagem única** + legenda | **~18–25 dias** |
| **9 — Carrossel** | Múltiplos `children` no container | +4–6 |
| **10 — Reels** | Vídeo, poll longo, 9:16 | +6–10 |
| **11 — Insights** | Impressões, alcance (API insights) | +3–5 |
| **12 — Blog → post** | «Gerar post a partir do artigo X» | +3–4 |

**Total visão completa:** ~**35–50 dias** de desenvolvimento + Meta review.

---

## 7. Riscos e mitigações

| Risco | Impacto | Mitigação |
|-------|---------|-----------|
| App Review reprovado | Bloqueio total | Screencast claro; app em modo Development só para testers até aprovar |
| Token expira | Posts não saem | Alerta no admin + e-mail; botão reconectar |
| Container expira (~24 h) | Falha se cron atrasar | Publicar próximo ao `publish_at`; recriar container se falhar |
| Política Meta / spam | Conta restrita | Limite posts/dia; aprovação humana obrigatória |
| Imagem não pública | API rejeita | Teste automático HEAD na URL antes de publicar |
| LGPD | Dados em logs Meta | Política privacidade; só admins; sem dados de condomínios nos posts |
| Custo Claude | Baixo volume | Cache de sugestões; não regenerar sem pedido |

---

## 8. Alternativas (não desenvolver tudo)

| Alternativa | Quando faz sentido |
|-------------|-------------------|
| **Meta Business Suite** (grátis) | Agendar manualmente; zero dev |
| **Buffer / Later / Hootsuite** | Equipa pequena; paga mensal; sem manutenção API |
| **API agregadora** (ex. Postproxy, Ayrshare) | Menos App Review; custo por post + dependência terceiro |
| **Só IA no admin** | Gerar texto/imagem e **copiar** para Instagram manual | **~5–8 dias** — valida IA e preview sem Meta |
| **OpenClaw / n8n** | Automação externa; AquaIOT só webhook | Ver `OPENCLAW-INTEGRACAO.md` |

**Híbrido recomendado para validar rápido:** Fase «**IA + preview + exportar**» (5–8 dias) enquanto Meta App Review corre em paralelo.

---

## 9. Critérios de go / no-go

| Go se… | No-go se… |
|--------|-----------|
| Conta IG já é Business + FB Page | Só conta pessoal e não querem mudar |
| Marketing aceita aprovar antes de sair | Querem 100% automático sem humano |
| Orçamento ~3–4 semanas dev + paciência Meta | Precisam publicar na API em &lt; 2 semanas |
| Volume &lt; ~30 posts/mês | Centenas de posts/dia (limite API) |

---

## 10. Próximos passos (atualizado 2026-05-26)

### Imediato — validar fluxo editorial (1–2 dias)

1. **Criar 1º post de teste** no admin → briefing (ex.: individualização de água) → gerar sugestões IA → escolher legenda → upload imagem JPEG (≥320 px, URL pública em `pub/ig/`).
2. **Preview + aprovar** — definir `publish_at` para daqui a 5–10 minutos **ou** «Publicar agora».
3. **Instalar cron** no servidor (se ainda não estiver):

   ```bash
   */2 * * * * php /home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/cron_ig_publish.php >> /var/log/aquaiot_ig_publish.log 2>&1
   ```

4. **Confirmar no Instagram** — post aparece em @aqua.iot; verificar `ig_post_log` se falhar.

### Curto prazo — Meta App Review (2–4 semanas, paralelo)

5. **Gravar screencast** (2–3 min): login Meta → criar post → IA → aprovar → publicar.
6. **Submeter App Review** com permissões:
   - `instagram_basic` / `instagram_content_publish` (Facebook Login)
   - ou equivalentes Business Login na config `1466377131401338`
7. **Após aprovação:** alternar app para **Live**; reconectar OAuth se necessário.

### Operacional — marketing

8. **Definir calendário editorial** (2–4 posts/mês): temas AquaIOT (economia de água, vazamentos, individualização, hidrometria IoT).
9. **Perfil dedicado:** colaborador com âmbito **Apenas Instagram Marketing** (`admin_perfil_id = 1`).
10. **Quem aprova:** super admin ou gestor designado antes de cada publicação.

### Melhorias UX publicação (2026-05-26)

- [x] **IG-UX-01** — Timeout de poll da Meta: **300s** (`META_IG_PUBLISH_POLL_SEC` no `.env`); intervalo 4s; `set_time_limit` no `IgPostService::publicar`.
- [x] **IG-UX-02** — Overlay **«A publicar…»** no editor + polling a cada 4s até `publicado`/`falha` (publicação em background via `fastcgi_finish_request`).
- [x] **IG-UX-03** — `igSalvarSeEditavel`: não salva rascunho se post já está `aprovado`/`agendado`/`falha`.

### Melhorias futuras (pós-MVP)

11. Histórico com link para post publicado (`IG-UI-07`).
12. Guia operacional completo em `deploy/concluido/INSTAGRAM-POSTAGEM-GUIA.md`.
13. Alerta e-mail quando token expira ou publicação falha.
14. Fase 2: carrossel, Reels, insights API.

---

## 11. Ligações no repositório

| Documento | Relação |
|-----------|---------|
| `deploy/pendente/OPENCLAW-INTEGRACAO.md` | Automação externa; não substitui este módulo |
| `public_html/aquaiot-v2/lib/ClaudeAnalysis.php` | Padrão HTTP Claude |
| `deploy/concluido/CODE-REVIEW-API.md` | Novas actions admin |
| `deploy/concluido/HTTP-EXTERNAL-INVENTORY.md` | Adicionar endpoints Meta |
| `public_html/config.php` | Tom de voz / features para prompts |

---

---

## 14. Guia rápido operacional (admin)

### Conectar / reconectar Meta

1. `admin.php` → aba **Instagram** → **Conectar Meta**.
2. Na janela Meta → **Editar configurações** → marcar Page **Aquaiot** (onde @aqua.iot está ligado).
3. Pode marcar também ITConnsult Solutions; o sistema usa a Page que tiver Instagram na API.

### Criar e publicar um post

1. **+ Novo post** → preencher **Briefing / tema** (ver exemplos na secção 5.5).
2. **Gerar sugestões IA** → escolher uma variante → editar legenda se necessário.
3. **Upload imagem** (JPEG, quadrado ou 4:5).
4. **Aprovar** com data/hora ou **Publicar agora**.
5. Cron (`cron_ig_publish.php`) processa posts com `publish_at <= agora`.

### Variáveis `.env` (produção)

| Variável | Uso |
|----------|-----|
| `META_OAUTH_MODE=facebook` | Login via Page Facebook (atual) |
| `META_APP_ID` / `META_APP_SECRET` | App `aquaiotv2` |
| `META_FB_CONFIG_ID` | Config Facebook Login for Business |
| `META_OAUTH_REDIRECT` | Vazio = redirect padrão do AquaIOT |
| `CLAUDE_API_KEY` | Sugestões de legenda/hashtags |

### OAuth — lições aprendidas (2026-05)

| Problema | Causa | Solução |
|----------|-------|---------|
| `state_invalido` | Sessão fechada antes de gravar state | Corrigido em `ig_oauth_start` |
| Page sem IG | OAuth autorizou Page errada | Marcar **Aquaiot**, não só ITConnsult Solutions |
| Invalid Scopes | Scopes desatualizados | Usar config Business Login + scopes corretos |
| Invalid platform app | `META_OAUTH_MODE=instagram` sem App ID Instagram | Manter `facebook` ou criar produto Instagram Login |

### Ficheiros principais

| Ficheiro | Função |
|----------|--------|
| `api/actions/instagram_social.php` | OAuth + CRUD posts |
| `lib/Instagram/IgPostService.php` | Publicação Meta |
| `lib/Instagram/InstagramContentGenerator.php` | IA Claude |
| `cron_ig_publish.php` | Fila de publicação |
| `includes/admin_tabs/tab_instagram.php` | UI admin |
| `deploy/sql/instagram-postagem-mvp.sql` | Schema BD |
| `deploy/run_instagram_postagem_migration.php` | Runner migração |

---

*MVP implementado em 2026-05. Publicação em produção plena depende de App Review Meta (modo Live) e cron instalado.*

---

## 12. Escopo fechado — **MVP completo** (para começar)

Premissas alinhadas com o vosso pedido:
- **1 conta apenas** (1 Instagram Business account) no MVP.
- Conteúdo sempre **feed** com **1 imagem por post** (sem carrossel e sem Reels no MVP).
- **Publicação só após aprovação humana** no painel (sem “auto-publicar”).
- Agendamento via **`publish_at` na BD + cron** (o Instagram Graph API não substitui o “timer” do vosso lado).

**Fora do MVP inicial:**
- Carrossel (múltiplos media children)
- Reels/vídeo
- Insights (alcance/impressoes via API)
- Stories/DM/comentários automáticos

---

## 13. Backlog do MVP (para atualizar conforme andamento)

Marcar progresso usando **`[ ]` → `[x]`** e mantendo as notas no mesmo item.

### 13.1 Meta Business / App Review
- [x] **IG-META-01** — IG **@aqua.iot** (Business) ligado à Page **Aquaiot** no Business Manager (ITconnsult Solutions).
- [x] **IG-META-02** — App **aquaiotv2** em Meta for Developers + Instagram Graph API / Facebook Login for Business.
- [x] **IG-META-03** — OAuth redirect: `https://aquaiot.com.br/aquaiot-v2/api/?action=ig_oauth_callback` (Login do Facebook → Configurações).
- [x] **IG-META-04** — Permissões via config `META_FB_CONFIG_ID=1466377131401338` (`instagram_basic`, `instagram_content_publish`, `pages_show_list`, `pages_read_engagement`).
- [ ] **IG-META-05** — **App Review** (screencast: login → criar → IA → aprovar → publicar) e modo **Live**.
- [ ] **IG-META-06** — Confirmar `media`/`media_publish` com 1º post real publicado (teste em Development OK para utilizadores autorizados).

### 13.2 Backend e persistência (AquaIOT)
- [x] **IG-BD-01** — Criar tabelas (mínimo):
  - `ig_posts` (fila e estado do post)
  - `ig_post_log` (debug/payload e rastreio de erro)
  - (opcional no MVP) tabela para `ig_media` se necessário para auditoria futura
- [x] **IG-BD-02** — Definir enum/strings de estados no backend:
  - `rascunho`, `sugestoes_ia`, `em_revisao`, `aprovado`, `agendado`, `publicando`, `publicado`, `falha`
- [x] **IG-OAUTH-01** — Implementar endpoints `ig_oauth_start` / `ig_oauth_callback` (guardar token e expiração).
- [x] **IG-ACTION-01** — Implementar `ig_conta_status` (token válido? conta ligada?).
- [x] **IG-ACTION-02** — Implementar ações de gestão do post:
  - listar, salvar rascunho, gerar sugestões IA, preview, escolher sugestão, aprovar/rejeitar, agendar, publicar imediata (se houver botão).

### 13.3 Upload e URL pública da imagem
- [x] **IG-IMG-01** — Validar upload (tipo/ tamanho) e armazenar ficheiro sob pasta pública no docroot.
- [x] **IG-IMG-02** — Gerar uma URL pública estável `image_url` (somente URLs do upload, sem input livre).

### 13.4 Interface admin (telas e fluxo)
- [x] **IG-UI-01** — Nova área/tela admin “Instagram” com:
  - status da conta (ligada / expira / reconectar)
  - acesso ao editor e lista de posts
- [x] **IG-UI-02** — Lista de posts com filtros por estado e ordenação por data.
- [x] **IG-UI-03** — Editor:
  - upload de imagem
  - briefing simples (tema/objetivo)
  - botão “Gerar sugestões com IA”
- [x] **IG-UI-04** — Painel com 2–3 sugestões (legenda + hashtags) e botão “Usar esta”.
- [x] **IG-UI-05** — Preview estilo feed:
  - foto (como no post)
  - legenda (com truncagem aproximada)
  - indicação “isto vai para o feed quando aprovado”
- [x] **IG-UI-06** — Aprovação humana:
  - definir `publish_at` (data/hora)
  - aprovar / pedir ajuste / rejeitar (motivo)
- [x] **IG-UI-07** — Link **Ver no Instagram ↗** na lista e no editor (`ig_permalink` via Graph API).
- [x] **IG-DOC-01** — Guia operacional: `deploy/concluido/INSTAGRAM-POSTAGEM-GUIA.md` (inclui roteiro App Review).

### 13.5 IA (conteúdo)
- [x] **IG-IA-01** — Implementar `InstagramContentGenerator` usando o mesmo padrão do `ClaudeAnalysis.php`:
  - input: briefing + tom (fixo no MVP)
  - output JSON: `legenda` e lista `hashtags`
- [x] **IG-IA-02** — Validações:
  - limite de caracteres da legenda
  - limite de hashtags
  - fallback seguro (se a IA falhar)

### 13.6 Publicação automática (cron)
- [x] **IG-CRON-01** — Criar runner `cron_ig_publish.php` com:
  - `flock`
  - seleção de posts `aprovado/agendado` cujo `publish_at <= agora`
- [x] **IG-CRON-02** — Implementar fluxo Meta (2 passos):
  - criar media container (`POST /{ig-user-id}/media`)
  - poll até `FINISHED`
  - publicar (`POST /{ig-user-id}/media_publish`)
- [x] **IG-CRON-03** — Atualizar estados e persistir:
  - `publicando` → `publicado` / `falha`
  - guardar `ig_media_id` (se aplicável)
  - registrar erro em `ig_post_log`
- [x] **IG-CRON-04** — Retry policy:
  - número máximo de tentativas
  - backoff
  - botão manual “Tentar novamente” só para `falha`

### 13.7 Segurança, auditoria e compliance
- [x] **IG-SEC-01** — garantir CSRF em endpoints POST e `require_admin()` / permissão específica.
- [x] **IG-SEC-02** — usar apenas URLs do upload como `image_url` (evitar SSRF/injeção).
- [x] **IG-AUD-01** — escrever auditoria (quem criou/aprovou) e logs de publicação (`aq_auditoria` + `ig_post_log`).

**Permissões (2026-05):** super admin (`admin_painel_tabs` = todas) ou colaborador com âmbito **Apenas Instagram Marketing** + perfil `aq_admin_perfis` *Marketing — Instagram* (`admin_perfil_id = 1`). Migração: `php deploy/run_instagram_postagem_migration.php`.

### 13.8 Testes e documentação de deploy
- [x] **IG-TEST-01** — Smoke manual:
  - [x] connect account · criar post · IA · publicar no @aqua.iot (2026-05-26)
  - [x] link «Ver no Instagram» nos posts publicados
- [x] **IG-DOC-01** — Guia operacional em `deploy/concluido/INSTAGRAM-POSTAGEM-GUIA.md`.
- [ ] **IG-DOC-02** — Mover doc principal para `deploy/concluido/` quando App Review concluído.

