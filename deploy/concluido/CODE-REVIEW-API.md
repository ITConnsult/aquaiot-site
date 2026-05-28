# Checklist de code review — novas `api/actions/*` (D1.1)

Usar em PRs que tocam na API (`aquaiot-v2/api/`). Não substitui testes manuais; reduz regressões de segurança e permissão.

---

## Antes de merge

### Router e descoberta

- [ ] Ação registada em **`api/action_map.php`** (sem duplicar chave noutro ficheiro).
- [ ] Nome da ação (`?action=`) é **claro e estável** (snake_case, prefixo `admin_` se for só admin).

### Autenticação e perfil

- [ ] **Cliente:** começa com `session_cliente()` (ou fluxo público explícito abaixo).
- [ ] **Admin:** começa com `require_admin()` onde for obrigatório; não confundir com “cliente admin”.
- [ ] **Vendedor:** se aplicável, `require_vendedor()` ou padrão existente no ficheiro.

### Autorização

- [ ] Dados de um **sistema** (`sistema_codigo` / `codigo`): `require_perm($user, $codigo)` (ou equivalente admin que valide ownership/condomínio).
- [ ] Funcionalidade por **plano**: `require_plano($codigo, 'slug')` quando a feature é paga/limitada.
- [ ] Conta **demo:** mutações destrutivas ou sensíveis usam `require_not_demo()`.

### CSRF (POST / mutações)

- [ ] `api/index.php` — `$_csrf_public`: só incluir a nova ação se for **realmente pública** (sem sessão ou contrato próprio tipo rate-limit + token).
- [ ] Todos os **POST** não públicos exigem header **`X-CSRF-Token`** igual ao da sessão (front já envia em várias páginas).

### Dados e Monitron / externos

- [ ] Chamadas **HTTP externas**: timeouts definidos; erros tratados; não logar segredos.
- [ ] Respostas JSON: preferir **`json_out(...)`** com código HTTP adequado (400/403/404/502).

### Rate limit e abuso

- [ ] Endpoints de **login / reset / brute-force**: `rl_check` ou padrão já usado na action semelhante.

### Observabilidade

- [ ] Se a action for pesada ou crítica, considerar impacto em **`X-Request-Id`** / logs (`ApiObservability`) — não remover hooks globais em `api/index.php`.

---

## UI / cliente ao trabalhar com `nivel_historico`

- A API pode devolver **429** com `code: nivel_historico_busy` quando o mesmo utilizador dispara dois carregamentos pesados em paralelo (ver **`deploy/concluido/B1-NIVEL-HISTORICO-CONCURRENCY.md`**). O front pode mostrar “aguarde” ou serializar pedidos.

---

## Referências no repo

- CSRF e lista pública: `api/index.php` (`$_csrf_public`, validação POST).
- Mapa de ações: `api/action_map.php`.
- Deploy / smoke pós-deploy: **`deploy/scripts/smoke-api.sh`**, **`tests/ApiContractSmoke.php`** (E1.1 / E1.2).

*Alinhado a `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` (D1.1).*
