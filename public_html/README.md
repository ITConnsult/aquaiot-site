# AquaIOT — `public_html/` (site + app v2)

Esta pasta contém a **landing** institucional e a aplicação **AquaIOT v2** (`aquaiot-v2/`). O mapa completo do repositório está em **`deploy/REFERENCIA-PROJETO.md`**; deploy e homolog → produção em **`deploy/README.md`**.

---

## Estrutura actual

```
public_html/
├── index.php                    # Landing: <head> + includes em cadeia
├── config.php                   # Constantes da landing (STATS, PLANS, FAQ, …)
├── includes/
│   ├── helpers.php              # landing_js_href(), wa_link(), ícones, …
│   └── landing_*.php            # Secções: hero, planos, FAQ, footer, scripts, …
├── js/
│   ├── landing.js               # Fonte (interacções, formulário, cookies)
│   └── landing.min.js           # Bundle esbuild (gerado)
├── assets/css/                  # Tailwind input/output
├── contact/send.php             # POST do formulário de contacto (JSON)
├── public/                      # Docroot Nginx em muitos ambientes (blog, assets copiados)
└── aquaiot-v2/                  # App v2 — sub-repositório Git próprio
    ├── admin.php                # Painel admin (abas, modais)
    ├── login.php, dashboard.php, proposta.php, orcamento.php, …
    ├── api/                     # API JSON ?action=
    ├── includes/                # Tabs admin, shell cliente, asset_version.php
    ├── assets/js|css/           # admin-main.js, admin-financeiro.js, admin-panel.css
    ├── lib/                     # Domínio (Monitron, Asaas, PropostaComercial, WhatsApp, …)
    └── private/.env             # Credenciais no servidor (não versionar)
```

**Nota:** em alguns clones a app v2 vive em `public_html/public/aquaiot-v2/` com o mesmo código; só muda o prefixo do URL. Ver **`deploy/README.md`** (URL canónica).

---

## Landing (marketing)

| Ficheiro | Papel |
|----------|--------|
| `index.php` | HTML base, SEO, GTM/GA4, ordem dos `landing_*.php` |
| `config.php` | Dados serializados (`PLANS`, `FAQ_ITEMS`, contacto, …) |
| `includes/landing_*.php` | Blocos de conteúdo (nav+hero até CTA e footer) |
| `includes/landing_scripts.php` | Carrega JS com cache-bust (`landing_js_href()` / `landing_js_version()`) |

**Personalizar textos e planos:** editar **`config.php`** (não é necessário alterar o HTML da landing).

**Formulário de contacto:** `contact/send.php` (SMTP pode ser configurado no servidor).

---

## Build da landing (raiz do repositório)

Na **raiz** do clone (onde está `package.json`):

```bash
npm install          # primeira vez
npm run build        # Tailwind + esbuild (CSS + JS)
npm run build:js     # só JS → landing.min.js + cópia para public_html/public/js/
npm run build:css    # só CSS → tailwind.min.css + cópia para public_html/public/assets/css/
```

Após alterar `public_html/js/landing.js`, correr **`npm run build:js`** antes de publicar.

---

## AquaIOT v2 (aplicação)

| URL (produção típica) | Conteúdo |
|------------------------|----------|
| `https://aquaiot.com.br/aquaiot-v2/` | Login, dashboard cliente, admin |
| `…/aquaiot-v2/api/?action=` | API JSON (sessão `aqsid`, CSRF em POST) |
| `…/aquaiot-v2/proposta.php?t=` | Proposta comercial pública (assinatura, PDF) |
| `…/aquaiot-v2/orcamento.php?t=` | Aprovação pública de orçamento |
| `…/aquaiot-v2/apresentacao-produto.html` | Apresentação comercial (dashboard, histórico, IA) — exportar PDF |

**Documentação técnica da app:** `aquaiot-overview.md` (raiz do repo), onboarding em **`deploy/concluido/ONBOARDING-DESENVOLVEDORES.md`**.

**Módulos de negócio recentes (admin → Orçamentos):**

- Orçamentos (`orc_*`), composição e proposta comercial (`prop_*`) — especificação em **`deploy/pendente/PROPOSTA-COMERCIAL-IA.md`**
- WhatsApp Inbox (Z-API) — **`deploy/concluido/ZAPI-INBOX-MVP.md`**
- Financeiro / Asaas — **`deploy/README.md`** (secção Asaas)

**Assets admin:** ao alterar JS/CSS do painel, incrementar versão em `aquaiot-v2/includes/asset_version.php` (cache-bust).

---

## Requisitos

- PHP 8.1+ (recomendado 8.4 na app v2)
- MySQL/MariaDB, Nginx (ou Apache com `mod_rewrite` na landing)
- Node.js 18+ na máquina de **build** da landing (`npm run build`)
- Composer na app v2 (`aquaiot-v2/composer install` no servidor)

---

## SEO (landing)

Meta description, Open Graph, Twitter Card, JSON-LD (`landing_schema_ld.php`), canonical e headers em `.htaccess`.

---

**AquaIOT** · comercial@aquaiot.com.br · documentação de deploy: `deploy/README.md`
