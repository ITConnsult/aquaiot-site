# Instagram @aqua.iot — crescimento, visibilidade e IA

**Conta:** [@aqua.iot](https://www.instagram.com/aqua.iot/) · **Público-alvo:** síndicos, administradoras, engenheiros, gestores de facilities, moradores em condomínios  
**Painel:** `admin.php` → aba **Instagram**  
**Documentos relacionados:**  
- Operacional: `deploy/concluido/INSTAGRAM-POSTAGEM-GUIA.md`  
- Técnico / backlog: `deploy/pendente/INSTAGRAM-POSTAGEM-AUTOMATICA.md`  
**Última revisão:** 2026-05-28 (atualizado pós Reels, insights, carrossel e UI do editor)

---

## 1. Resumo executivo

| Pergunta | Resposta |
|----------|----------|
| O AquaIOT já publica no Instagram? | **Sim** — **feed**, **carrossel** (2–10 imagens), **Reels** (MP4), aprovação humana, agendamento via cron, legendas com **Claude** (`InstagramContentGenerator`). |
| Publicar mais = mais seguidores? | **Parcialmente.** Consistência e qualidade importam; seguidores B2B vêm sobretudo de **prova social**, parcerias e tráfego qualificado (site, WhatsApp, eventos). |
| A IA aumenta visibilidade sozinha? | **Não magicamente.** A IA acelera **texto e variações**; alcance depende de **conteúdo, formato, horário, interação** e **métricas no painel** para iterar. |
| Maior lacuna hoje no produto | **App Meta em modo Live** (escala) + **Stories/DM** fora do painel; hashtags sem rotação automática (IG-IA-03). |
| Prioridade recomendada | (1) App Review **Live** → (2) Ritmo editorial 2–3×/semana → (3) Reels + carrosséis educativos → (4) Iterar com **insights** e **pauta IA** → (5) Backlog: hashtags, hooks, alt text. |

---

## 2. O que o AquaIOT já faz (análise técnica)

### 2.1 Fluxo implementado

```mermaid
flowchart LR
  A[Briefing + tom/CTA] --> B[IA: 3 legendas]
  B --> C[Escolha + edição + score]
  C --> D[Upload mídia]
  D --> E[Aprovação humana]
  E --> F{Agendar ou agora}
  F --> G[Cron / API Meta]
  G --> H[@aqua.iot]
  D --> D1[Feed 1 img]
  D --> D2[Carrossel 2-10]
  D --> D3[Reels MP4]
```

| Componente | Função |
|------------|--------|
| `InstagramContentGenerator` | 3 variações: gancho, benefícios com ✅, CTA, 8–12 hashtags; briefing público/tom/CTA |
| `IgPostService` + `MetaGraphClient` | Feed, carrossel (`CAROUSEL`), Reels (`REELS` + poll longo) |
| `IgPostMedia` | Slides do carrossel (`ig_post_media`) |
| `IgInsightsService` + `cron_ig_insights.php` | Alcance, views, saves, curtidas, comentários por post |
| `IgInsightsAdvisor` | Horário sugerido, pauta IA por métricas, relatório mensal |
| `cron_ig_publish.php` | Posts com `publish_at <= agora` (ideal: a cada 2 min) |
| `ig_posts`, `ig_post_sugestoes`, `ig_post_log` | Rascunho, histórico, debug; **exclusão** de não publicados |
| Perfil **Marketing — Instagram** | Colaborador sem acesso total ao admin |

### 2.2 O que a IA já otimiza

- **Estrutura de legenda** alinhada ao algoritmo (gancho nas primeiras linhas, listas, CTA).
- **Hashtags fora do corpo** — evita “parede de tags” que reduz leitura.
- **Tom B2B** pré-definido: água, IoT, condomínios, AquaIOT.
- **3 variantes** — permite escolher a que soa mais natural (A/B manual).

### 2.3 Implementado vs. pendente (produto)

| Recurso | Estado no painel |
|---------|------------------|
| Insights por post (alcance, views, saves, etc.) | ✅ Cartão **Desempenho** + métricas no editor + cron |
| Carrossel 2–10 imagens | ✅ Formato **Carrossel** + `ig_post_media` |
| Reels (MP4/MOV) | ✅ Formato **Reels** + upload vídeo + poll até ~10 min |
| Horário sugerido (histórico) | ✅ Botão no editor |
| Pauta IA por melhores posts | ✅ Botão no cartão Desempenho |
| Relatório mensal HTML | ✅ Link **Relatório mensal** |
| Score de legenda + exclusão rascunhos | ✅ |
| Banco de hashtags + rotação | ❌ IG-IA-03 |
| Variações só do hook (1ª linha) | ❌ IG-IA-09 |
| Alt text automático | ❌ IG-IA-10 |
| Análise de imagem (Vision) | ❌ IG-IA-11 |
| Stories / resposta automática DM | ❌ fora do MVP |
| Cross-post LinkedIn / blog | ❌ manual |

> **Nota Meta:** App **aquaiotv3** / **aquaiotv2** em **Development** limita quem usa a API; modo **Live** (App Review) é pré-requisito para operação estável em escala. Insights exigem `instagram_manage_insights` na **Configuration** OAuth + reconectar (ver guia operacional).

---

## 3. Métricas certas para @aqua.iot (B2B)

Seguidores são **vanity metric** para venda de sistema de água. Priorizar:

| Métrica | Por quê | Meta inicial (3 meses) |
|---------|---------|-------------------------|
| **Alcance** por post | Quantas contas viram | Crescimento mês a mês (+15–25%) |
| **Saves** | Sinal forte de valor (“consulta depois”) | ≥ 2–5% do alcance em posts educativos |
| **Comentários / DMs** | Lead quente | Responder em &lt; 24 h |
| **Cliques no link** (bio / stories) | Tráfego para site ou WhatsApp | UTM no link da bio |
| **Seguidores** | Marca e prova social | +5–15% / mês com ritmo 3–4 posts/semana |
| **Visitas ao perfil** | Interesse após Reels/ads | Acompanhar no app Instagram |

Registrar numa planilha simples (semana, post, alcance, saves, comentários) até existir dashboard no AquaIOT.

---

## 4. Estratégia de conteúdo (pilares)

Distribuir **~70% educação / prova**, **~20% produto**, **~10% humano/marca**.

| Pilar | Exemplos de tema | Objetivo |
|-------|------------------|----------|
| **Educação** | Vazamento oculto, rateio justo, lei do condomínio, consumo por unidade | Saves + autoridade |
| **Prova** | Print do painel (sem dados sensíveis), “antes/depois” de consumo, depoimento de síndico | Confiança |
| **Produto** | Como funciona medidor + gateway, alerta no celular | Consideração |
| **Humano** | Equipe, evento, bastidor da instalação | Conexão |

### 4.1 Formatos por prioridade

1. **Carrossel educativo** (5–7 slides) — no painel: **Formato → Carrossel**, upload de 2–10 JPEG/PNG/WebP.  
2. **Reels 15–45 s** — no painel: **Formato → Reels**, MP4 9:16, 5–90 s, máx. 100 MB; processamento Meta pode levar vários minutos.  
3. **Feed 1 imagem** — 1:1 ou 4:5 (1080×1350 recomendado).  
4. **Stories** — ainda manual no app Instagram (enquetes, link sticker).

### 4.2 Calendário sugerido (mínimo viável)

| Dia | Tipo | Exemplo de briefing para IA |
|-----|------|-----------------------------|
| Terça | Educação | “3 sinais de vazamento em condomínio que o síndico ignora” |
| Quinta | Prova / caso | “Como o AquaIOT alertou pico de consumo às 3h” |
| Sábado (opcional) | Humanizado / dica leve | “Pergunta: você já conferiu o hidrômetro da sua unidade?” |

**Frequência:** 2–3 posts/semana durante 8 semanas; depois avaliar alcance e ajustar.

### 4.3 Horários (Brasil, público síndico/admin)

Testar e fixar 2 janelas por 4 semanas:

- **Terça e quinta:** 8h–9h30 ou 12h–13h (antes do almoço / início do expediente).  
- **Evitar:** madrugada e domingo à noite.

No painel AquaIOT: **Horário sugerido** (dados dos posts publicados) ou **Aprovar / agendar** manual; cron publica no instante.

---

## 5. Como aumentar seguidores (orgânico, B2B)

### 5.1 No Instagram

| Tática | Como fazer |
|--------|------------|
| **Bio clara** | 1 linha de valor + CTA (“Agende demonstração”) + link único (site com UTM `?utm_source=instagram`) |
| **Destaques** | “Como funciona”, “Clientes”, “Dúvidas”, “Contato” |
| **Hashtags em camadas** | 3 amplas (#condominio #gestaocondominial) + 5 nicho (#monitoramentodeagua #iot) + 2 marca (#aquaiot #aquaiotbr) |
| **Interação proativa** | Comentar (com valor) em posts de administradoras, síndicos profissionais, construtoras da região |
| **Colaborações** | Administradora local reposta seu Reels; você reposta o case dela |
| **CTA nos posts** | “Salve para enviar ao síndico” / “Marque seu síndico” / “Comente SIM para receber checklist” |
| **Consistência visual** | Paleta azul AquaIOT, mesma fonte nos criativos |

### 5.2 Fora do Instagram (puxa seguidores qualificados)

| Canal | Ação |
|-------|------|
| **Site / blog** | Botão “Siga @aqua.iot” no rodapé e artigos sobre água em condomínio |
| **WhatsApp comercial** | Status semanal com frame do último post |
| **Proposta / PDF** | QR code para o perfil na última página |
| **Instalações** | Adesivo ou cartão “Acompanhe dicas no @aqua.iot” |
| **LinkedIn** | Repurpose do mesmo briefing (texto adaptado, link para o post IG) |

### 5.3 O que evitar (penaliza alcance)

- Hashtags banidas ou irrelevantes em massa (#like4like).  
- Imagem pesada (PNG &gt; 2 MB) — lentidão na Meta.  
- Texto só em imagem sem legenda acessível.  
- Publicar 5× no mesmo dia “para compensar”.  
- Conteúdo puramente promocional sem educação.

---

## 6. Como aumentar visibilidade dos posts

O algoritmo do Instagram prioriza, em ordem aproximada: **interesse inicial** → **tempo na publicação** → **comentários** → **partilhas/saves** → **perfil visitado**.

### 6.1 Checklist por post (antes de aprovar)

- [ ] **Gancho** nas 2 primeiras linhas (pergunta ou dado chocante).  
- [ ] Imagem **4:5**, texto grande, contraste alto.  
- [ ] **3–5 bullets ✅** na legenda (já gerado pela IA).  
- [ ] **CTA único** (salvar, comentar palavra-chave, marcar síndico).  
- [ ] **8–12 hashtags** relevantes (campo separado no painel).  
- [ ] Primeiro comentário fixado manualmente no IG (pergunta extra) — *fora do MVP.*  
- [ ] Responder comentários nas **primeiras 2 horas** após publicar.

### 6.2 Tipos de post com maior alcance orgânico (nicho condomínio)

| Tipo | Por quê funciona |
|------|------------------|
| “Erro que custa caro” | Curiosidade + medo de perda |
| Número concreto | “Até 30% de água perdida sem medição individual” |
| Mitos vs verdade | Debate nos comentários |
| Checklist em carrossel | Muitos saves |
| Bastidor de instalação | Humaniza marca B2B |

### 6.3 Reels (quando habilitar na API)

- 9:16, legendas **queimadas** no vídeo.  
- Hook verbal + visual nos **3 s** (“Seu condomínio paga água de quem não mora?”).  
- Repostar o mesmo conceito do feed com formato vertical.

---

## 7. IA — uso atual e expansões recomendadas

### 7.1 Como usar a IA **hoje** no painel (máximo resultado)

1. **Briefing rico** — não “post sobre água”; use: público, dor, dado, CTA desejado.  
   - *Ruim:* “post AquaIOT”  
   - *Bom:* “Síndicos de SP, medo de conta de água alta no verão, CTA salvar post, tom consultivo, mencionar medição individual sem citar preço”  
2. Gerar **3 sugestões** → misturar melhor parágrafo de cada (edição humana obrigatória).  
3. Pedir à IA variações com **tomExtra** (implementar no UI se ainda não exposto): “mais urgente”, “mais técnico”, “storytelling”.  
4. **Nunca** publicar legenda sem ler: nomes, números e promessas são responsabilidade humana.

### 7.2 Prompts de briefing (copiar e colar)

```
Público: síndicos e administradoras em condomínios residenciais no Brasil.
Dor: rateio desigual e falta de visibilidade do consumo por unidade.
Dado: cite que vazamentos internos podem representar até X% da conta (sem inventar estatística legal — use linguagem "podem representar uma fatia significativa").
Formato: legenda para feed 4:5, tom profissional e acessível.
CTA: pedir para salvar o post e marcar o síndico.
Evitar: preços, garantias legais, nomes de clientes.
```

```
Público: moradores conscientes.
Tema: como ler o hidrômetro da unidade em 4 passos.
Tom: didático, leve.
CTA: comentar "CHECKLIST" para engajamento (responder manualmente depois).
```

### 7.3 IA no produto — roadmap (visibilidade)

Prioridade sugerida para desenvolvimento:

| ID | Funcionalidade | Benefício |
|----|----------------|-----------|
| **IG-IA-01** | Campo **tom / público / CTA** no formulário (passa ao generator) | ✅ Implementado (2026-05-28) — painel + `InstagramContentGenerator` |
| **IG-IA-02** | **Score de legenda** (comprimento gancho, # de ✅, CTA presente) | ✅ Implementado — `ig_post_avaliar_legenda` + alerta ao aprovar/publicar |
| **IG-IA-03** | Banco de **hashtags** aprovadas + rotação semanal | Pendente |
| **IG-IA-04** | Integração **Instagram Insights API** | ✅ Implementado (2026-05-28) — `IgInsightsService`, cron, painel |
| **IG-IA-05** | **Sugestão de horário** com base em histórico de publicações | ✅ `ig_insights_sugerir_horario` + botão no editor |
| **IG-IA-06** | **Pauta IA por métricas** | ✅ `ig_ia_pauta_metricas` + botão no cartão Desempenho |
| **IG-IA-07** | **Carrossel** (2–10 imagens) | ✅ `ig_post_media`, publicação Meta CAROUSEL |
| **IG-IA-08** | **Relatório mensal HTML** | ✅ `ig_relatorio_instagram.php` |
| **IG-IA-09** | **Reels** (upload vídeo + API) | ✅ `ig_post_upload_video`, `createReelsContainer` |
| **IG-IA-10** | **Exclusão** de posts não publicados | ✅ `ig_post_excluir` |
| **IG-IA-11** | **Variações de hook** (só 1ª linha, 5 opções) | Pendente |
| **IG-IA-12** | **Alt text** automático | Pendente |
| **IG-IA-13** | Análise de imagem (Claude Vision) | Pendente |

*Insights (IG-IA-04) exigem `instagram_manage_insights` na Configuration Meta + App Review; não colocar o scope na URL OAuth antes da permissão existir no app.*

### 7.4 IA fora do AquaIOT (ferramentas complementares)

| Ferramenta | Uso | Cuidado |
|------------|-----|---------|
| **Canva / Figma + IA** | Criativos 4:5 e carrosséis | Manter identidade visual AquaIOT |
| **CapCut / Descript** | Reels com legendas automáticas | Revisar termos técnicos |
| **ChatGPT / Claude (web)** | Roteiro de Reels, ideias de série | Não colar políticas inventadas |
| **Meta Business Suite** | Ver insights até existir no painel | Gratuito com conta Business |

**Regra:** IA gera rascunho; humano aprova; AquaIOT publica (já é o fluxo — manter).

### 7.5 O que a IA **não** deve fazer (Meta + marca)

- Comprar seguidores ou usar bots de engagement.  
- Spam em comentários de terceiros.  
- Inventar certificações, clientes ou percentuais sem fonte.  
- Publicar sem aprovação (contrário ao MVP e ao App Review).  
- Gerar imagens com logos de terceiros sem licença.

---

## 8. Plano de 90 dias (operacional)

### Fase 1 — Fundação (semanas 1–4)

- [ ] App Review Meta → modo **Live** (screencast: `INSTAGRAM-POSTAGEM-GUIA.md` §8).  
- [ ] Bio + destaques + link UTM.  
- [ ] Calendário 2×/semana; todos os posts via painel + IA.  
- [ ] Usar cartão **Desempenho** no painel (ou planilha como backup).  
- [ ] Resposta a 100% dos comentários em 24 h.

### Fase 2 — Tração (semanas 5–8)

- [ ] 1 colaboração com administradora ou síndico profissional.  
- [ ] Testar 2 horários fixos; manter o vencedor.  
- [ ] 1 série (“Segunda da água” — 4 posts ligados).  
- [ ] Cross-post LinkedIn + WhatsApp status.

### Fase 3 — Escala (semanas 9–12)

- [ ] Publicar **Reels** e **carrosséis** pelo painel (1 de cada formato por semana).  
- [ ] Revisar **Relatório mensal** + **Pauta IA (melhores posts)**.  
- [ ] Revisar hashtags: remover as com alcance zero há 8 semanas.  
- [ ] Meta: +20% alcance médio vs. fase 1.

---

## 9. Briefings prontos (biblioteca inicial — 12 ideias)

Use no campo **Briefing / tema** do painel:

1. Cinco sinais de vazamento oculto em condomínio.  
2. Por que o rateio tradicional gera conflito entre moradores.  
3. O que é medição individual de água em 60 segundos.  
4. Conta de água alta no verão: o que o síndico pode verificar.  
5. IoT no condomínio: mitos e verdades.  
6. Como um alerta de consumo anormal evita desperdício.  
7. Perguntas que todo síndico deve fazer à administradora sobre água.  
8. Diferença entre hidrômetro do condomínio e da unidade.  
9. Sustentabilidade: água como recurso no condomínio inteligente.  
10. Bastidor: o que acontece quando instalamos medidores (sem expor cliente).  
11. Checklist mensal do síndico para a rede hidráulica.  
12. “Antes e depois” da visibilidade de consumo (dados genéricos / ilustrativos).

---

## 10. Integração com o resto do AquaIOT

| Módulo | Sinergia com Instagram |
|--------|------------------------|
| **Landing / SEO** | Artigos “água condomínio” com embed do perfil |
| **WhatsApp inbox** | Leads que chegam por DM IG → mesmo funil |
| **Proposta comercial** | QR @aqua.iot na capa ou contracapa |
| **Admin / casos reais** | Screenshots anonimizados = conteúdo de prova |

---

## 11. Próximos passos técnicos (para o time dev)

1. Submeter **App Review** (`instagram_content_publish`) — desbloqueia operação contínua.  
2. Confirmar cron em produção: `*/2 * * * * php .../cron_ig_publish.php`.  
3. Backlog fase 2: Insights API + Reels + carrossel (`INSTAGRAM-POSTAGEM-AUTOMATICA.md` §12–13).  
4. Melhorias rápidas de IA: campos **tom / público / CTA** na UI → `InstagramContentGenerator::gerar()`.

---

## 12. Referências rápidas

| Recurso | URL / caminho |
|---------|----------------|
| Conta | https://www.instagram.com/aqua.iot/ |
| Meta Content Publishing | https://developers.facebook.com/docs/instagram-platform/content-publishing |
| Meta Insights | https://developers.facebook.com/docs/instagram-platform/insights |
| Código IA | `public_html/aquaiot-v2/lib/Instagram/InstagramContentGenerator.php` |
| API actions | `public_html/aquaiot-v2/api/actions/instagram_social.php` |

---

*Documento estratégico — complementa os guias operacional e técnico. Atualizar quando entrarem Insights, Reels ou novos campos de IA no painel.*
