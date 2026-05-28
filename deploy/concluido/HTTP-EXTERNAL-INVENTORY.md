# Inventário de saídas HTTP(S) — AquaIOT v2

Objetivo do plano **B1.1**: uma vista única de **destinos externos**, **timeouts** e **onde está no código**.  
Não inclui chamadas ao próprio host (API interna, `php://input`, ficheiros locais).

**Base Monitron:** `MONITRON_BASE` = `https://clientapi.monitron.tron-ce.com.br` (`config.php`).

---

## Tabela por destino

| Destino | Ficheiro / contexto | Método | Timeout (s) | Notas |
|---------|---------------------|--------|---------------|--------|
| Monitron `/auth/login` | `cron_alertas.php` | POST | **10** total | Token para cron |
| Monitron `/sistemas/{id}/status` | `cron_alertas.php` | GET | **8** | Bearer |
| Monitron `/config/{id}` | `cron_alertas.php` | GET | **8** | Calibração EA |
| Monitron `*` (helper) | `config.php` → `monitron()` | GET/POST | **CONNECT 5**, **10** total | Retry 1× se HTTP code 0 |
| Monitron `/nivel/historico-status` | `api/actions/historico.php` | POST | **75** / **15** / **10** | Três caminhos no mesmo action |
| Monitron paths dinâmicos | `api/actions/client.php` (ex.: eventos) | `curl_multi` | **CONNECT 8**, **15** | Paralelo sys+evt |
| Monitron `/sistema/lista`, `/local/lista` | `api/actions/auth.php` | `curl_multi` | **20** (sem CONNECT explícito) | Cache miss |
| Monitron idem | `api/actions/admin_sistemas.php` (`admin_sistemas_monitron`, `admin_locais`) | `curl_multi` | **20** | |
| Monitron `/status/{codigo}` (N handles) | `api/actions/admin_sistemas.php` | `curl_multi` | **CONNECT 5**, **10** | Batch + retry vazios |
| Anthropic `https://api.anthropic.com/v1/messages` | `config.php` (funções IA) | POST | **45** / **45** / **50** | Vários fluxos de análise |
| ViaCEP `https://viacep.com.br/ws/{cep}/json/` | `api/actions/admin_clientes.php` (`buscar_cep`) | GET | **8** | Proxy admin |
| BCB `https://api.bcb.gov.br/dados/serie/...` | `api/actions/admin_contratos.php` | GET ×3 `curl_multi` | **12** | Índices IGPM/IPCA/INPC |
| RouterOS REST `https://{ip}/rest/...` | `lib/MikrotikRestClient.php` | GET | **CONNECT 5**, timeout instância **30** default | Só IPs VPN (RFC1918) |

---

## Push Web (não é um único URL fixo)

| Destino | Ficheiro | Notas |
|---------|----------|--------|
| Serviços **Web Push** (ex. FCM, Mozilla autopush) | `lib/PushNotification.php` → `minishlink/web-push` | Biblioteca gere TLS e timeouts internos; depende das subscriptions dos browsers. |

---

## MQTT (não HTTP — referência B2)

| Destino | Ficheiro | Timeout / comportamento |
|---------|----------|-------------------------|
| Broker `MQTT_HOST:MQTT_PORT` | `mqtt_collector.php` | `setConnectTimeout(10)`; keep-alive 60; loop com reconexão manual |

---

## Circuit breaker (B1.2)

| Chave `aq_config` | Uso |
|-------------------|-----|
| `cb_monitron_nivel_hist` | `nivel_historico` + `consumo_volume` (endpoint `/nivel/historico-status`) |
| `cb_monitron_eventos` | Action `eventos` em `api/actions/client.php` |

Implementação: `lib/CircuitBreaker.php`. Após falhas consecutivas, o circuito abre (~90 s); respostas **DEGRADED** ou vazias com `_circuit` / `_degraded` conforme o action.

---

## Manutenção

- Ao adicionar `curl_init` ou cliente HTTP novo, atualizar esta tabela e considerar **B1.2** se for action crítica.  
- Para alinhar healthcheck após mudança de frequência dos crons, ver **`deploy/concluido/HEALTHCHECK-THRESHOLDS.md`**.  
- Rotina **C1.1** (EXPLAIN / slow log): **`deploy/CHECKLIST-MELHORIAS.md`** secção *C1.1*.

*Última revisão: 2026-04-10 — grep `curl_init` em `*.php` sob `aquaiot-v2/`.*
