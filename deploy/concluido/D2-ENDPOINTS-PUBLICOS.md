# Endpoints públicos e superfície sem CSRF de sessão (D2.2)

**Auditoria:** versão em repo *(data no rodapé)*. Rever **anualmente** ou após alterações em `api/index.php` / `api/action_map.php`.

---

## 1. `POST` sem validação `X-CSRF-Token` (lista `$_csrf_public`)

Definido em `api/index.php`. Estas ações aceitam `POST` **sem** o token CSRF da sessão porque são entradas “públicas” com outro controlo.

| `action` | Controlo principal | Quem pode chamar |
|----------|---------------------|------------------|
| `login` | Rate limit IP (`rl_check`), `password_verify` | Qualquer cliente HTTP (formulário login). |
| `esqueci_senha` | Rate limit IP, não revela existência de email | Qualquer um (fluxo reset). |
| `redefinir_senha` | Token 256-bit + expiração em BD | Quem possui o link com token válido. |
| `orc_aprovacao_get` | Token 64 hex + **`rl_check`** por IP e por hash do token (`orc_aprovacao_get_*`, janela 1 h) | Destinatário do link de orçamento (`api/actions/orcamento.php`). |
| `orc_aprovacao_confirmar` | Token + estado + transacção + **`rl_check`** (IP + por token, janela 1 h) + IP registado | Idem; altera estado para aprovado. |

**Risco:** qualquer `action` nova nesta lista deve ter **rate limit** e/ou **token forte** documentados no PR.

---

## 2. API central — sessão vs autenticação

- Todas as chamadas a `api/index.php` fazem **`session_start()`** (cookie `aqsid`); isso **não** equivale a “utilizador autenticado”.
- Ações de cliente/admin chamam `session_cliente()` / `require_admin()` dentro do respetivo `api/actions/*.php` e devolvem **401** se não houver login.

---

## 3. Fora do router `?action=`

| Caminho | Método | Autenticação | Notas |
|---------|--------|--------------|--------|
| `api/health.php` | GET | Opcional `?secret=` = `HEALTHCHECK_SECRET` no `.env` | Sem login de cliente; sem secret devolve só estado mínimo (`status`). Com `strict=1`, retorna HTTP 503 quando `status != ok`. Não expor secret em repositório. |

---

## 4. CORS (`api/index.php`)

- Origens permitidas **fixas**: produção (`aquaiot.com.br`, `www`) e **homolog** `https://hmlg.aquaiot.com.br` *(2026-04-10)*. Ao abrir **outro** domínio, atualizar a lista e rever **D1.2**.

---

## 5. Páginas PHP “públicas” (HTML)

- `login.php`, `orcamento.php` (fluxo aprovação com token), páginas de reset, landing — não estão listadas exhaustivamente aqui; inventário anual pode acrescentar ficheiros `*.php` na raiz v2 sem `require_*_session`.
- **Landing (site raiz):** **`/js/landing.min.js`** (preferido; gerado por `npm run build:js`) ou **`/js/landing.js`**; `helpers` escolhe o `.min` se existir; cópia espelhada em `public_html/public/js/` quando o docroot for `public/`. `body[data-wa]` alimenta `wa.me` no cliente.
- **`contact/send.php`** (POST, `multipart/form-data`): endpoint do formulário de contacto na landing; **honeypot** `website`, **rate limit** 60 s por sessão (`$_SESSION['last_contact']`), validação + `mail()`; **`Origin` / `Referer`** devem coincidir com `HTTP_HOST` quando enviados; **`X-Frame-Options: DENY`**. Não faz parte do router `api/?action=`.

---

*Última revisão documento: 2026-04-15 — secção 3 atualizada com comportamento de `health.php` (`secret` e `strict=1`).*
