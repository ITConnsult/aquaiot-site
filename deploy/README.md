# Deploy homolog → produção

## Modelo Git (2 repositórios)

| Conteúdo | Pasta | Git |
|-----------|--------|-----|
| Landing + `public_html/` + **`public/`** (stubs, blog, assets, etc.) | `hmlg.aquaiot.com.br` | **Raiz** `.git` — branch **`develop`** |
| AquaIOT v2 (app) | `public_html/public/aquaiot-v2/` | **Só** `aquaiot-v2/.git` — branch **`develop`** |

**Não** criar `public_html/public/.git` outra vez. Se a confusão voltar, ver **`deploy/GIT-LIMPEZA.md`**.

**Produção** (Nginx em `public/`, repo em `public_html/aquaiot-v2/`): **`deploy/PRODUCAO-NGINX-GIT.md`**.

## Comandos úteis

```bash
cd /home/itconn13/web/hmlg.aquaiot.com.br

git status
git add -u
git add deploy/

git commit -m "Descrição curta da alteração"

# Remoto homolog — branch develop
# git remote add origin <url>
# git push -u origin develop
```

## Antes de publicar em produção

1. `npm run build:css` na raiz (Tailwind em `public_html/assets/css/` e cópia em `public_html/public/assets/css/`).
2. Push do repo **raiz** + push do repo **`aquaiot-v2/`** (cada um com o seu `origin`).
3. No servidor de produção: repetir o mesmo modelo (sem `.git` em `public/`).
