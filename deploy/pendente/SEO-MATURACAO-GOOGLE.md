# SEO — maturação no Google e referência futura

## Decisão operacional (registar)

- O site / domínio na configuração atual tem cerca de **30 dias** de “idade útil” em produção para efeitos de SEO.
- **Aguardar mais ~2 meses** (total ~3 meses desde o go-live estável) antes de conclusões fortes sobre impressões, posições médias e CTR no Search Console.
- Motivo: o Google consolida **rastreio**, **sinais de qualidade** e **histórico de consultas**; domínios novos costumam ter **baixo volume** e **flutuação** nas primeiras semanas.

**O que fazer durante a espera (baixo esforço):**

1. Manter **Search Console** com propriedade verificada e sitemap submetido.
2. Não bloquear indexação (`robots`, `noindex`) sem motivo.
3. Publicar **1 artigo no blog** alinhado a uma query real (quando houver dados no GSC).
4. Ao fim do período, reavaliar: top 20 consultas, CTR por página, Core Web Vitals.

---

## Rastreabilidade técnica (checklist)

Verificado no repositório (ajustar se o deploy em produção divergir):

| Item | Estado no código |
|------|-------------------|
| `robots.txt` | `public_html/robots.php` → `User-agent: *` sem `Disallow` na raiz; aponta `Sitemap: {base}/sitemap.xml`. |
| `sitemap.xml` | Rewrite para `public_html/sitemap.php` em `.htaccess`; inclui `/`, `privacidade.php`, `/blog/` e URLs de artigos. |
| Home | `index.php` → `meta robots` = `index, follow`, `link rel="canonical"` para `/`. |
| Rich results | JSON-LD: Organization, SoftwareApplication, LocalBusiness, Product+reviews, FAQPage. |
| Open Graph / Twitter | Meta tags preenchidas com `SITE_DESCRIPTION` e imagem OG. |

**Conclusão técnica:** o site **pode ser rastreado e indexado** pelo Google; não há bloqueio explícito à home. A **posição** para cada keyword depende de concorrência, conteúdo, backlinks e tempo — não só de “estar no sitemap”.

### Dados estruturados (GSC → Melhorias)

Se o Search Console reportar **“dados estruturados não podem ser analisados”** / **sequência de escape inválida**, trata-se de **JSON-LD inválido** na página (o Google não usa esse bloco para rich results até corrigir). **Não costuma remover a página dos resultados** — afecta sobretudo **estrelas / FAQ / snippets enriquecidos**.

No repositório, `public_html/index.php` passou a usar `json_encode()` em campos dinâmicos críticos do schema (SoftwareApplication, Product, autores de reviews) para evitar `\` ou aspas no texto quebrarem o JSON. Após deploy, use **Inspeccionar URL** no GSC e “Testar página publicada” ou o [Rich Results Test](https://search.google.com/test/rich-results) para validar.

---

## Frases tipo “monitoramento de água” — onde aparece hoje

O Google usa sobretudo **título**, **descrição**, **H1** e **texto visível** (e menos `meta keywords`, que é legado).

| Expressão (variação) | Onde está |
|----------------------|-----------|
| Telemetria / IoT / condomínio | `SITE_TAGLINE`, keywords, várias secções |
| Monitor**ar** / níveis / reservatório / tempo real | `SITE_DESCRIPTION`, H1 hero, features |
| “Monitoramento” (substantivo) | Ex.: planos (“Monitoramento essencial…”), conteúdo em `config.php` |
| “monitoramento reservatório” (sem “de”) | `meta name="keywords"` em `index.php` |
| “monitoramento de água” (frase completa com acento) | **Não** aparece literalmente no `title` nem na `meta description` atuais; pode ser acrescentada de forma natural numa revisão de copy se for prioridade de SEO. |

**Recomendação:** se o GSC mostrar que as pessoas pesquisam **“monitoramento de água condomínio”**, incluir essa frase (ou muito próxima) no **primeiro parágrafo** visível ou na **meta description** — sem repetir em excesso.

---

## Após os ~2 meses

1. Exportar **Performance → Consultas** (últimos 28 dias).
2. Ajustar `SITE_DESCRIPTION` / título apenas com base em **dados**, não em suposição.
3. Opcional: página dedicada ou artigo de blog para 1–2 queries de maior impressão e baixo CTR.

Data de criação deste documento: conforme commit / revisão no repositório.
