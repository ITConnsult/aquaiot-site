# Git — modelo simples (recomendado)

**Relacionado:** `deploy/README.md` (URL canónica v2, comandos) e `deploy/CHECKLIST-MELHORIAS.md` secção **Contrato de deploy** (raiz vs `aquaiot-v2`).

Havia **dois `.git` em conflito**: um em `public_html/public/` (estrutura antiga: código na raiz) e outro em `public_html/public/aquaiot-v2/` (código actual). O Git em `public/` mostrava milhares de `deleted` + `aquaiot-v2/` untracked — **não commits lá**.

## Regra de ouro (2 repositórios)

| O quê | Onde está o `.git` | Branch homolog |
|--------|----------------------|----------------|
| **Site + docroot `public/`** (landing, stubs, blog estático, `public/assets`, etc.) | Raiz: `hmlg.aquaiot.com.br/.git` | `develop` |
| **Aplicação AquaIOT v2** (PHP, API, admin, dashboard…) | `public_html/public/aquaiot-v2/.git` | `develop` |

**Não** volte a criar `public_html/public/.git`.

---

## O que já foi feito neste workspace (homolog)

O directório `public_html/public/.git` foi **renomeado** para:

`public_html/public/.git.legacy-public-folder/`

Fica como **cópia de segurança** local (não entra no Git da raiz — está no `.gitignore`). Pode apagar à mão depois de 1–2 semanas estáveis:

```bash
rm -rf /caminho/para/public_html/public/.git.legacy-public-folder
```

---

## O que fazer no servidor (produção ou outro clone)

1. **Parar** de usar `git -C .../public_html/public/` para código da app.
2. **Mesmo procedimento** (com backup mental de que perde o histórico *desse* repo antigo em `public/`):

```bash
PUB=/home/itconn13/web/hmlg.aquaiot.com.br/public_html/public   # ajuste o caminho

# Se existir .git problemático em public/:
test -d "$PUB/.git" && mv "$PUB/.git" "$PUB/.git.legacy-public-folder-$(date +%Y%m%d)"
```

3. **Só** estes comandos Git para código:
   - Site + stubs: `cd .../hmlg.aquaiot.com.br && git status`
   - V2: `cd .../aquaiot-v2 && git status`

4. Se a **raiz** `hmlg.aquaiot.com.br` ainda não tiver `remote`, configurar e fazer push da branch `develop` conforme `deploy/README.md`.

---

## Produção — raiz do site (`aquaiot.com.br`)

Na máquina de produção existe **Git na raiz** do site (`aquaiot.com.br/`, branch `develop`), no mesmo espírito do homolog:

- Versiona `deploy/`, `public_html/` (landing, stubs em `public/`, blog, etc.). O ficheiro **`public_html/public/aquaiot-v2`** fica no Git como **symlink** para `../aquaiot-v2`.
- **Fora** deste repositório (`.gitignore`): `public_html/aquaiot-v2/` — aí está o **código real** do v2 com o seu próprio `.git` (em produção costuma ser branch **`main`**).

Comandos:

```bash
cd /home/itconn13/web/aquaiot.com.br
git status

cd /home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2
git status
```

Quando existir remoto para o site em produção: `git remote add origin …` na raiz e fazer push da `develop` (ou o fluxo que a equipa definir).

---

## O que nunca fazer

- `git commit` dentro de `public/` **se** voltar a existir um `.git` lá com a mesma confusão.
- `git add -A` em `public/` incluindo **`storage/**/*.pdf`** de clientes (devem estar fora do Git; no v2 use o `.gitignore` do `aquaiot-v2`).

---

## Depois da limpeza na raiz

```bash
cd /home/itconn13/web/hmlg.aquaiot.com.br
git add public_html/public/
git status   # deve listar ficheiros sob public/, NÃO aquaiot-v2/
```

O `.gitignore` da raiz mantém `public_html/public/aquaiot-v2/` fora deste repositório.

---

## Symlinks em `public/` (`contact`, `image`, `includes`)

Se apontarem para **outro servidor** (ex.: `.../aquaiot.com.br/...`), outro clone do repo **não** resolve os mesmos caminhos. Para homolog autónomo:

- substituir por **pastas/cópias** ou symlinks **relativos** para `../contact`, `../image`, `../includes` (relativos a `public_html/`), conforme a vossa estrutura.

Isto é independente do Git; evita deploy quebrado fora da máquina actual.
