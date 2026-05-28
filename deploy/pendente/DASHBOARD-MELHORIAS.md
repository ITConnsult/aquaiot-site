# Dashboards (aquaiot-v2) — melhorias e backlog

**Âmbito:** `dashboard.php`, `dashboard_nivel.php`, `historico.php`, `includes/dashboard_*_body.php`, `includes/dashboard_page_shell.php`, `assets/js/dashboard-inline.js`, `assets/js/dashboard-nivel-inline.js`, `assets/js/aqv2-shared.js`, CSS associados.

**Ambiente:** alterações neste repositório são para **homologação / desenvolvimento**. **Não foi feito deploy nem commit em produção** — após validar, fazer commit/push e publicar em produção quando for apropriado.

---

## Estado (P0)

| Item | Descrição |
|------|-----------|
| Chart.js | CDN removido; uso de `assets/vendor/chart.umd.min.js` com `?v=<?= AQV2_VENDOR_VER ?>` (alinhado ao admin). |
| Casca PHP | HTML comum extraído para `includes/dashboard_page_shell.php`; entradas definem `$AQV2_DASH['variant']`. |
| Toasts | `showToast` deixa de interpolar título/mensagem em `innerHTML`; DOM + `textContent` (sem XSS por conteúdo dinâmico). |

---

## Estado (P1)

| Item | Descrição |
|------|-----------|
| Chart em histórico | `historico.php` passa a usar Chart local + `includes/asset_version.php` (`AQV2_VENDOR_VER`). |
| Escape em HTML dinâmico | `esc()` em eventos, chamados (lista + thread), quadro de entradas, bombas/abastecimento, valores de hidrômetro em `innerHTML`, `planoBloqueadoHTML` + `safeCssColor` para cor do plano. |

---

## Estado (P2)

| Item | Descrição |
|------|-----------|
| Stale chip | Função `updateStaleChip()` partilhada no intervalo de 30s e chamada após fetch com sucesso (evita estado inconsistente entre ticks). |
| Visão geral | Primeira carga de `loadOvStatus()` agendada com `requestIdleCallback` (fallback `setTimeout`) para não competir com o primeiro paint. |

---

## Estado (P3)

| Item | Descrição |
|------|-----------|
| Overlay rotação | Botão com `id="rotateDismissBtn"`; fecho via `AQV2Shared.wireRotateOverlay()` (sem `onclick` inline). |
| Mob nav | `role="navigation"`, `aria-label`, botões com `aria-controls` / `aria-expanded` (atualizado em `mobToggle`); clique delegado em `#mobNav` (sem `onclick` nos botões). |
| Banner PWA | `mostrarBannerInstalar()` montado em DOM com listeners (sem HTML inline com handlers). |
| Nível | `<nav>` com `role="navigation"` e `aria-label`. |

---

## Estado (P4)

| Item | Descrição |
|------|-----------|
| `aqv2-shared.js` | Script partilhado carregado pelo shell: `safeCssColor`, `scheduleIdle`, `wireRotateOverlay` (extensível sem obrigar bundle ES). |

---

## Verificação rápida (homolog)

### P0 — base dashboards

1. Login e abrir `dashboard.php` — gráficos Chart carregam; consola sem erros de `Chart`.
2. Abrir `dashboard_nivel.php` — idem.
3. Disparar um toast (ex.: alerta de nível / offline) — texto aparece correto; HTML injetado na API não deve executar como markup.

### P1 — histórico e dados dinâmicos

4. Abrir `historico.php?sistema=…` — gráfico carrega (Chart local); sem pedidos ao CDN jsDelivr para Chart.
5. No painel completo: lista de **eventos**, **chamados** (lista + abrir conversa) e **visão geral** — textos com caracteres especiais ou simulação de `<script>` na API devem aparecer escapados (texto literal), sem execução.

### P2 — performance / overview

6. Com **vários sistemas**, abrir visão geral — a grelha aparece rápido; após ~1–2s os dados de status atualizam (idle); consola sem picos de erros.
7. Deixar o painel aberto **≥2 min** sem novo MQTT/status — o chip “⏳ …m atrás” deve aparecer; após novo fetch bem-sucedido deve ocultar ou recalcular.

### P3 — a11y / rotação / móvel

8. Em **retrato**, aviso “Gire o dispositivo” — botão **Continuar assim mesmo** fecha o overlay (sem erro na consola).
9. Barra inferior **mob-nav** (dashboard completo): tocar **Medição / Diagrama / Eventos** abre a secção e atualiza foco visual; leitor de ecrã (opcional): `aria-expanded` reflete aberto/fechado.
10. Se o banner **Instalar AquaIOT** aparecer — **Instalar** e **×** respondem sem `onclick` no HTML gerado.

### P4 — partilhado

11. Consola: `typeof AQV2Shared` → `"object"` nas páginas do shell; `AQV2Shared.safeCssColor('#ff0000')` → cor válida; valor inválido cai no fallback.

---

## Aviso para produção

**Estas mudanças não estão aplicadas em produção por este fluxo.** Quando a homologação estiver validada, fazer **commit**, **push** e **deploy** do conjunto de ficheiros alterados (PHP, JS, `deploy/pendente/DASHBOARD-MELHORIAS.md`, e eventual bump de `AQV2_DASHBOARD_ASSETS_VER` em `asset_version.php` se o browser cachear JS antigo).
