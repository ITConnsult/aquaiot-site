# Instagram Marketing — guia operacional (AquaIOT)

**Conta:** @aqua.iot · **Page Facebook:** Aquaiot · **App Meta:** aquaiotv2  
**Painel:** `admin.php` → aba **Instagram**  
**Última revisão:** 2026-05-28

---

## 1. Quem faz o quê

| Papel | Acesso | Ações |
|-------|--------|--------|
| **Super admin** | Painel completo | Conectar Meta, aprovar, publicar |
| **Marketing** | Âmbito *Apenas Instagram Marketing* | Criar rascunho, IA, upload; aprovação conforme política interna |
| **Aprovador** | Super admin ou gestor designado | Aprovar/agendar ou **Publicar agora** |

Colaborador marketing: `admin_perfil_id = 1` (*Marketing — Instagram*).

---

## 2. Fluxo de um post (checklist)

1. **+ Novo post** → **Briefing / tema** (+ opcional: ideia pronta, público, tom, CTA)
2. **Gerar sugestões com IA** → escolher variante → ajustar legenda (parágrafos + ✅ por linha)
3. Escolher **Formato** (feed, carrossel ou Reels) e fazer **upload** da mídia
4. Rever **pré-visualização** à direita (legenda + hashtags separadas)
5. **Publicar agora** ou **Aprovar / agendar** (ou **Horário sugerido**)
6. Aguardar overlay **«A publicar…»** (feed/carrossel ~5 min; **Reels** pode levar até ~10 min)
7. Confirmar **Ver no Instagram ↗** na lista ou no editor
8. Posts **publicados:** cartão **Métricas deste post** → **Atualizar** (ou aguardar cron de insights)

**Estados:** Rascunho → Sugestões IA → Em revisão → Aprovado/Agendado → Publicado (ou Falha → **Tentar novamente**)

**Excluir:** botão **Excluir post** só para rascunhos / não publicados (remove BD e ficheiros em `pub/ig/`). Posts **Publicados** não podem ser apagados pelo painel.

---

## 3. Conectar / reconectar Meta

1. Aba Instagram → **Conectar Meta**
2. Na janela Meta → **Editar configurações**
3. Marcar Page **Aquaiot** (obrigatório — @aqua.iot está ligado a ela)
4. Confirmar permissões (`instagram_content_publish`, etc.)
5. Concluir até aparecer **Conectado @aqua.iot**

**Reconectar** se: token a expirar, erro de permissão, ou após App Review em modo Live.

---

## 4. Agendamento e cron

Posts **agendados** saem quando `publish_at <= agora`, processados pelo cron:

```bash
*/2 * * * * php .../aquaiot-v2/cron_ig_publish.php >> .../logs/aquaiot_ig_publish.log 2>&1
```

**Insights** (alcance, views, saves) — sincronização horária:

```bash
15 * * * * php .../aquaiot-v2/cron_ig_insights.php >> .../logs/aquaiot_ig_insights.log 2>&1
```

Migração: `php deploy/run_ig_insights_patch.php`  
Permissão OAuth: **`instagram_manage_insights`** (obrigatória para alcance/saves).

**Se aparecer «0 ok, 2 falha(s)» ou erro (#10):** o token não tem insights.

**Não** coloque `instagram_manage_insights` em `META_OAUTH_SCOPES` no `.env` antes da permissão existir no app — o login Meta mostra *Invalid Scopes*.

Ordem correta:

1. Meta for Developers → app (`META_APP_ID`) → **Use cases** / **Permissions** → adicionar **`instagram_manage_insights`** ao app (pode exigir App Review).
2. **Facebook Login for Business** → **Configurations** → config `META_FB_CONFIG_ID` → incluir **`instagram_manage_insights`** nas permissões da config → **Save**.
3. AquaIOT → **Reconectar Meta** (o OAuth usa só a Configuration, não scope na URL).

O painel mostra aviso amarelo se o token ainda não tiver `instagram_manage_insights`.

Painel: cartão **Desempenho** + métricas por post → **Atualizar métricas Meta**.

Log publicação: `logs/aquaiot_ig_publish.log` · insights: `logs/aquaiot_ig_insights.log`

---

## 5. Mídia (feed, carrossel, Reels)

Pasta pública: `pub/ig/` (URL HTTPS obrigatória para a Meta).

| Formato | Upload | Notas |
|---------|--------|--------|
| **Feed** | 1 imagem JPEG/PNG/WebP, máx. 8 MB | Proporção **1:1** ou **4:5**; preferir JPEG ~1080 px, &lt; 1 MB |
| **Carrossel** | 2 a 10 imagens (mesmos formatos) | Ordem = ordem de upload; mínimo 2 slides |
| **Reels** | MP4 ou MOV, máx. 100 MB | **9:16**, 5–90 s; poll longo na Meta (`META_IG_REELS_POLL_SEC`, padrão 600 s) |

Evitar PNG &gt; 2 MB no feed (processamento lento na Meta).

Migrações (produção, uma vez cada):

```bash
php deploy/run_ig_insights_patch.php
php deploy/run_ig_carousel_patch.php
php deploy/run_ig_reels_patch.php
php deploy/run_ig_briefing_campos_patch.php
```

Patches SQL em `deploy/sql/patches/ig-*.sql`.

---

## 5b. Métricas e relatório

- Cartão **Desempenho (últimos 90 dias)** no topo da aba
- Por post **publicado:** bloco **Métricas deste post** (alcance, views, saves, curtidas, comentários)
- **↻ Atualizar métricas Meta** (conta) e **↻ Atualizar** (post individual)
- **Relatório mensal** (nova aba HTML): `ig_relatorio_instagram.php?meses=1`
- **Pauta IA (melhores posts)** e **Horário sugerido** usam histórico de insights

---

## 6. Legendas (IA)

**Campos no editor (desde 2026-05-28):** ideia pronta (biblioteca), **público**, **tom**, **CTA** — enviados à IA ao gerar sugestões. **Qualidade da legenda** (0–100) atualiza ao editar; abaixo de 55 pontos o painel pede confirmação ao aprovar/publicar.

Estrutura recomendada:

```
Gancho (1–2 linhas)

Explicação curta

✅ Benefício 1
✅ Benefício 2
✅ Benefício 3

Linha AquaIOT

CTA (salvar / comentar)

#hashtags (campo separado, 8–12 tags)
```

---

## 7. Variáveis `.env`

| Variável | Descrição |
|----------|-----------|
| `META_APP_ID` / `META_APP_SECRET` | App aquaiotv2 |
| `META_FB_CONFIG_ID` | Login for Business (sem `email` na config) |
| `META_OAUTH_MODE=facebook` | Fluxo via Page Facebook |
| `META_IG_PUBLISH_POLL_SEC=300` | Timeout processamento imagem feed (opcional) |
| `META_IG_REELS_POLL_SEC=600` | Timeout processamento vídeo Reels (opcional) |
| `CLAUDE_API_KEY` | Sugestões de legenda |

Redirect OAuth: `https://aquaiot.com.br/aquaiot-v2/api/?action=ig_oauth_callback`

---

## 8. App Review Meta (modo Live)

### Pré-requisitos

- [ ] Verificação da empresa (Business Manager)
- [ ] App em Development testado com post real publicado
- [ ] Screencast gravado (roteiro abaixo)
- [ ] Permissão `instagram_content_publish` submetida
- [ ] Perguntas sobre tratamento de dados respondidas

### Roteiro do screencast (2–3 min)

1. **Intro (10 s):** «AquaIOT — módulo Instagram Marketing no painel admin. Publicação só após aprovação humana.»
2. **Login admin (15 s):** Entrar no painel → aba Instagram → mostrar conta **Conectada @aqua.iot**.
3. **Criar conteúdo (45 s):** Novo post → briefing → **Gerar sugestões IA** → escolher legenda → formato feed → upload imagem → pré-visualização.
4. **Aprovação (20 s):** **Publicar agora** → overlay «A publicar…».
5. **Resultado (30 s):** **Publicado** → **Ver no Instagram ↗** → post no @aqua.iot.
6. **Opcional (15 s):** Métricas do post + **Relatório mensal** (se `instagram_manage_insights` aprovado).
7. **Encerramento (10 s):** «Publicação via Instagram Graph API (`instagram_content_publish`); insights com `instagram_manage_insights`.»

### Texto para App Review (inglês, adaptar)

> AquaIOT is a B2B platform for condominium water management. The Instagram module lets authorized staff create draft posts with AI-assisted captions, review content, and publish to our business Instagram account (@aqua.iot) after human approval. We use instagram_content_publish for feed images, carousels, and Reels, and instagram_manage_insights to display performance metrics in our admin panel. No automated posting without approval.

Após aprovação: app → **Live** → **Reconectar Meta** no AquaIOT.

---

## 9. Problemas comuns

| Sintoma | Causa provável | Solução |
|---------|----------------|---------|
| Page sem Instagram | Page errada no OAuth | Reconectar → marcar **Aquaiot** |
| Invalid Scopes: email | Config login com `email` | Remover `email` da Configuration Meta |
| (#10) instagram_content_publish | Token sem permissão | Reconectar; tester/admin do app |
| Timeout imagem | PNG grande / Meta lenta | JPEG &lt; 1 MB; **Tentar novamente** |
| Post não editável | Já aprovado/falha | Usar **Tentar novamente**, não Publicar de novo |
| Reels demora muito | Meta processa vídeo | Aguardar até 10 min; não fechar a página |
| Métricas zeradas | Sem `instagram_manage_insights` | App Review + Configuration + **Reconectar Meta** |
| Cards métricas empilhados | Cache CSS antigo | Ctrl+F5 (assets admin v76+) |
| Token expira | OAuth longo prazo | **Reconectar Meta** |

---

## 10. Referências técnicas

- Viabilidade e backlog: `deploy/pendente/INSTAGRAM-POSTAGEM-AUTOMATICA.md`
- Crescimento, visibilidade e IA: `deploy/INSTAGRAM-CRESCIMENTO-VISIBILIDADE-IA.md`
- Migração BD inicial: `php deploy/run_instagram_postagem_migration.php`
- Patches: `deploy/sql/patches/ig-post-insights-2026.sql`, `ig-carousel-2026.sql`, `ig-reels-video-2026.sql`, `ig-briefing-campos-2026.sql`
- Crons: `cron_ig_publish.php`, `cron_ig_insights.php`
- API exclusão: `ig_post_excluir`
