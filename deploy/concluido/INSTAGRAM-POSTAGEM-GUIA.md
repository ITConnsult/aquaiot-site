# Instagram Marketing — guia operacional (AquaIOT)

**Conta:** @aqua.iot · **Page Facebook:** Aquaiot · **App Meta:** aquaiotv2  
**Painel:** `admin.php` → aba **Instagram**  
**Última revisão:** 2026-05-26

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

1. **+ Novo post** → preencher **Briefing / tema**
2. **Gerar sugestões com IA** → escolher variante → ajustar legenda (parágrafos + ✅ por linha)
3. **Upload imagem** — preferir **JPEG ~1080 px, &lt; 1 MB**
4. Rever **preview** (legenda + hashtags separadas)
5. **Publicar agora** ou **Aprovar / agendar** (data/hora)
6. Aguardar overlay **«A publicar…»** (até ~5 min)
7. Confirmar **Ver no Instagram ↗** na lista ou no editor

**Estados:** Rascunho → Sugestões IA → Em revisão → Aprovado/Agendado → Publicado (ou Falha → **Tentar novamente**)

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

## 5. Imagens

- Pasta pública: `pub/ig/` (URL para a Meta)
- Formatos: JPEG (melhor), PNG, WebP — máx. 8 MB
- Proporção feed: **1:1** ou **4:5**
- Evitar PNG &gt; 2 MB (processamento lento na Meta)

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
| `META_IG_PUBLISH_POLL_SEC=300` | Timeout processamento imagem (opcional) |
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
3. **Criar conteúdo (45 s):** Novo post → briefing → **Gerar sugestões IA** → escolher legenda → upload imagem → preview.
4. **Aprovação (20 s):** Clicar **Publicar agora** (ou Aprovar) → overlay «A publicar…».
5. **Resultado (30 s):** Post **Publicado** → **Ver no Instagram ↗** → abrir post no feed @aqua.iot.
6. **Encerramento (10 s):** «Conteúdo publicado via Instagram Graph API com permissão instagram_content_publish.»

### Texto para App Review (inglês, adaptar)

> AquaIOT is a B2B platform for condominium water management. The Instagram module lets authorized staff create draft posts with AI-assisted captions, review content, and publish to our business Instagram account (@aqua.iot) after human approval. We use instagram_content_publish to publish feed images only. No automated posting without approval.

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
| Token expira | OAuth longo prazo | **Reconectar Meta** |

---

## 10. Referências técnicas

- Viabilidade e backlog: `deploy/pendente/INSTAGRAM-POSTAGEM-AUTOMATICA.md`
- Crescimento, visibilidade e IA: `deploy/INSTAGRAM-CRESCIMENTO-VISIBILIDADE-IA.md`
- Migração BD: `php deploy/run_instagram_postagem_migration.php`
- Patch permalink: `deploy/sql/patches/ig-post-permalink-2026.sql`
- Cron: `public_html/aquaiot-v2/cron_ig_publish.php`
