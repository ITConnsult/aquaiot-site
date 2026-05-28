# Supervisor / systemd — `mqtt_collector.php` (Fase B2.2)

O coletor MQTT é um **processo PHP longo** (loop + subscribe). Deve estar sob **Supervisor** ou **systemd** para reinício automático após falha ou reboot.

Código: `public_html/public/aquaiot-v2/mqtt_collector.php` (comentário no cabeçalho do script).

Variáveis: `MQTT_HOST`, `MQTT_PORT`, `MQTT_USER`, `MQTT_PASS`, `MQTT_TOPIC_*` no `.env` do v2.

---

## 1. Supervisor (exemplo)

Ajustar `command` e `directory` ao path real do servidor (homolog vs produção).

```ini
; /etc/supervisor/conf.d/aquaiot-mqtt-collector.conf
[program:aquaiot-mqtt-collector]
command=/usr/bin/php8.3 /caminho/absoluto/aquaiot-v2/mqtt_collector.php
directory=/caminho/absoluto/aquaiot-v2
user=www-data
autostart=true
autorestart=true
startretries=10
stopwaitsecs=30
stdout_logfile=/caminho/absoluto/aquaiot.com.br/logs/mqtt_collector-supervisor.log
stderr_logfile=/caminho/absoluto/aquaiot.com.br/logs/mqtt_collector-supervisor.err
environment=HOME="/var/www"
```

Recarregar e arrancar:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl status aquaiot-mqtt-collector
```

**Teste de restart:** `sudo supervisorctl restart aquaiot-mqtt-collector` — em segundos o processo deve voltar a `RUNNING` e o log do script deve mostrar “Conectado ao broker”.

### `LimitNOFILE` (muitas conexões / escala)

Se o SO limitar file descriptors e o broker ou PHP reportar erros relacionados:

- **systemd** (wrap do supervisor ou unit directa): `LimitNOFILE=65535` na secção `[Service]`.
- **Supervisor** 4.2+: pode herdar do systemd; em casos antigos, aumentar `ulimit -n` no ambiente do serviço ou usar `minfds` na config global do supervisor (documentação oficial).

Para uma única subscrição MQTT, o default costuma ser suficiente; o item existe para **B2.2** “confirmar se necessário”.

---

## 2. systemd (alternativa direta)

Exemplo de unit (substituir paths e versão PHP):

```ini
; /etc/systemd/system/aquaiot-mqtt-collector.service
[Unit]
Description=AquaIOT MQTT collector
After=network-online.target
Wants=network-online.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/caminho/absoluto/aquaiot-v2
ExecStart=/usr/bin/php8.3 /caminho/absoluto/aquaiot-v2/mqtt_collector.php
Restart=always
RestartSec=5
LimitNOFILE=65535

[Install]
WantedBy=multi-user.target
```

```bash
sudo systemctl daemon-reload
sudo systemctl enable --now aquaiot-mqtt-collector.service
sudo systemctl status aquaiot-mqtt-collector.service
```

**Teste de restart:** `sudo systemctl restart aquaiot-mqtt-collector.service` e verificar logs em `logs/mqtt_collector.log` (path referido no cabeçalho do PHP).

---

## 3. Heartbeat e monitor

O script chama `aquaiot_ops_heartbeat('mqtt_collector', ...)`. O healthcheck da API usa `HEALTHCHECK_MAX_MQTT_COLLECTOR_SEC` — ver **`deploy/concluido/HEALTHCHECK-THRESHOLDS.md`** e **`deploy/concluido/MONITOR-HEALTH.md`**.

---

*Documento alinhado ao plano `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` (B2.2).*
