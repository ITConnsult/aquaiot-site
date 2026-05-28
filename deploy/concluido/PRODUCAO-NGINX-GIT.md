# Produção — Nginx + Git (`aquaiot.com.br`)

No teu servidor o modelo é (além disto, a **raiz** `aquaiot.com.br/` tem `.git` para o *site* — ver `deploy/concluido/GIT-LIMPEZA.md`):

| Caminho | Função |
|---------|--------|
| `/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/` | **Repositório Git** — aqui fazes `pull` / `commit` / `push`. Branch **`main`** (ou a que definirem para produção). **Não** é docroot do Nginx. |
| `/home/itconn13/web/aquaiot.com.br/public_html/public/aquaiot-v2/` | **O que o Nginx serve** — URL pública `/aquaiot-v2/…`. Tem de estar **sincronizado** com o código do repo. |

O Nginx lê a partir de `public_html/public/`, por isso o PHP que corre na web está em `public/...`.

---

## O que fazer no Git (regra simples)

1. **Todo o Git da aplicação v2** só em:
   ```text
   /home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/
   ```
   - `git status`, `git pull`, `git merge`, `git push` → **sempre nesta pasta**.
   - **Não** inicializes outro `.git` dentro de `public_html/public/aquaiot-v2/`.

2. **`public_html/public/aquaiot-v2/`** não deve ser um segundo repositório; é **destino de deploy** (cópia ou link simbólico — ver abaixo).

---

## Como manter as duas pastas iguais (escolhe uma)

### Opção A — Symlink (recomendado se o PHP/Nginx aceitarem)

Uma só árvore de ficheiros: o Git vive onde o site também lê.

```bash
ROOT=/home/itconn13/web/aquaiot.com.br/public_html
cd "$ROOT/public"

# Remove pasta/cópia antiga se existir (faça backup antes se tiver dados únicos em public/aquaiot-v2)
# rm -rf aquaiot-v2

ln -sfn ../aquaiot-v2 aquaiot-v2
ls -la aquaiot-v2
```

- Depois disto: **`git pull`** em `public_html/aquaiot-v2/` atualiza **logo** o que o Nginx serve.
- Confirma com o administrador se **open_basedir** / políticas de PHP não bloqueiam o symlink.

### Opção B — Deploy por cópia (`rsync`)

Manténs o repo em `public_html/aquaiot-v2/` e, após cada `git pull`, copias para `public/`:

```bash
SRC=/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/
DST=/home/itconn13/web/aquaiot.com.br/public_html/public/aquaiot-v2/

rsync -a --delete \
  --exclude '.git/' \
  --exclude 'storage/uploads/' \
  "$SRC" "$DST"
```

- Ajusta `--exclude` ao que **não** podes apagar no destino (uploads gerados só em produção, etc.).
- Podes meter isto num script `deploy-v2.sh` e correr após cada atualização.

---

## Homolog (`hmlg`) vs produção

| Ambiente | Onde está o Git do v2 (no teu fluxo actual) |
|----------|---------------------------------------------|
| Homolog | `.../hmlg.../public_html/public/aquaiot-v2/.git` (só essa pasta) |
| Produção | `.../aquaiot.com.br/public_html/aquaiot-v2/.git` |

Fluxo típico:

1. Desenvolvimento / merge em **`develop`** (homolog).
2. Quando estável: merge para **`main`** (ou tag).
3. Em **produção**: `cd public_html/aquaiot-v2 && git pull origin main`
4. Se **não** usas symlink: correr o **`rsync`** (ou o teu script) para `public/aquaiot-v2/`.

---

## O que evitar

- `git` dentro de `public_html/public/` (nível do blog/stubs) para o código do v2 — confunde com o repo da raiz do `hmlg` que documentámos antes.
- Dois `.git` dentro de `public/aquaiot-v2/` e `aquaiot-v2/` ao mesmo tempo com históricos diferentes.
- `git commit` em `public/aquaiot-v2/` se essa pasta for só cópia — commits devem ser no **repo** em `public_html/aquaiot-v2/`.

---

## Checklist rápido após alterar código

```bash
cd /home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2
git status
git pull origin main    # ou a branch de produção

# Se não for symlink:
# ./deploy-para-public.sh   # ou o teu rsync
```

Se quiseres, no próximo passo podes colar a saída de `ls -la .../public/aquaiot-v2` (primeiras linhas) para confirmar se já tens symlink ou cópia e afinar o `rsync`.
