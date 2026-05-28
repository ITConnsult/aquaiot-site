# WireGuard — configuração (AquaIOT / operações)

Este guia descreve a **configuração típica** de WireGuard para acesso seguro a equipamentos em redes privadas (CPE, Mikrotik, etc.). No código v2, integrações como **`MikrotikRestClient`** e coletas SNMP assumem comunicação **apenas via VPN** e **host em IP RFC1918** (10/8, 172.16/12, 192.168/16); ver comentários em `public_html/aquaiot-v2/lib/MikrotikRestClient.php` e `SnmpCollector.php`.

## Objetivos

| Cenário | Descrição |
|---------|-----------|
| **Servidor AquaIOT → rede do cliente** | O host da app alcança `10.x / 172.16-31.x / 192.168.x` atrás do túnel (backup RouterOS, SNMP, etc.). |
| **Road-warrior** | Portátil da equipa com WireGuard liga ao concentrador e recebe rota para subnets dos clientes. |
| **Site-to-site** | Dois routers (ou servidor + router) com túnel permanente entre sites. |

Ajuste IPs, portas e nomes de interface (`wg0`, `wg-aquaiot`, …) ao vosso desenho de rede.

## Princípios de segurança

1. **Chaves privadas** só em disco com permissões restritas (`chmod 600`) e **fora do Git** (`.gitignore` para `*.key`, pastas `private/`).
2. **Rotação**: trocar chaves após compromisso ou saída de colaborador com acesso ao peer.
3. **Menor privilégio**: em `AllowedIPs` do peer, listar apenas as subnets necessárias (não usar `0.0.0.0/0` no servidor de produção sem política explícita de saída).
4. **Firewall**: `ListenPort` exposto só a IPs conhecidos (ou bastion); preferir **UDP** (WireGuard) com regra explícita no `ufw`/nftables/cloud security group.

## Instalação no Linux (Debian/Ubuntu — concentrador ou cliente)

```bash
sudo apt update
sudo apt install -y wireguard wireguard-tools
sudo modprobe wireguard
```

Ativar reencaminhamento IP no **gateway** (se o túnel deve encaminhar tráfego para outras subnets):

```bash
# /etc/sysctl.d/99-wireguard-forward.conf
net.ipv4.ip_forward=1
```

```bash
sudo sysctl --system
```

## Geração de chaves

```bash
umask 077
wg genkey | tee server_private.key | wg pubkey > server_public.key
wg genkey | tee client_private.key | wg pubkey > client_public.key
```

Guarde o par **privada/pública** por entidade (servidor vs cada peer).

## Exemplo — interface `wg0` no servidor (concentrador)

Ficheiro **`/etc/wireguard/wg0.conf`** (exemplo ilustrativo — substituir chaves e IPs):

```ini
[Interface]
Address = 10.200.200.1/24
ListenPort = 51820
PrivateKey = <CONTEÚDO_DE_server_private.key>
# Opcional: subir NAT para peers acederem à Internet via este servidor (só se for requisito explícito)
# PostUp = iptables -t nat -A POSTROUTING -s 10.200.200.0/24 -o eth0 -j MASQUERADE
# PostDown = iptables -t nat -D POSTROUTING -s 10.200.200.0/24 -o eth0 -j MASQUERADE

[Peer]
# Cliente / router do cliente
PublicKey = <CHAVE_PUBLICA_DO_PEER>
AllowedIPs = 10.200.200.2/32, 192.168.88.0/24
PersistentKeepalive = 25
```

| Campo | Notas |
|-------|--------|
| `Address` | Endereço **virtual** do túnel no lado servidor (ex. `/24` partilhado com peers). |
| `ListenPort` | UDP; abrir no firewall **só** para origens autorizadas. |
| `AllowedIPs` | No **servidor**, subnets que esse peer “anuncia” ou que devem ser encaminhadas para esse peer (modelo hub-and-spoke). |
| `PersistentKeepalive` | Útil quando o peer está atrás de NAT (cliente residencial). |

Levantar / baixar interface:

```bash
sudo wg-quick up wg0
sudo wg-quick down wg0
```

## systemd (arranque automático)

```bash
sudo systemctl enable wg-quick@wg0
sudo systemctl start wg-quick@wg0
sudo systemctl status wg-quick@wg0
```

## Exemplo — cliente Linux (peer)

```ini
[Interface]
Address = 10.200.200.2/24
PrivateKey = <CONTEÚDO_DE_client_private.key>
DNS = 1.1.1.1

[Peer]
PublicKey = <CHAVE_PUBLICA_DO_SERVIDOR>
Endpoint = vpn.exemplo.com:51820
AllowedIPs = 10.200.200.0/24, 192.168.50.0/24
PersistentKeepalive = 25
```

- **`Endpoint`**: IP público ou DNS do concentrador (lado que escuta na Internet).
- **`AllowedIPs`**: no cliente, que destinos vão pela VPN (subnets internas AquaIOT / cliente).

## Firewall (UFW — exemplo)

```bash
sudo ufw allow 51820/udp comment 'WireGuard wg0'
sudo ufw reload
```

Se a política for **default deny**, garantir também regras para tráfego **entre** `wg0` e a interface LAN/serviços necessários.

## RouterOS / Mikrotik (v7+)

Resumo operacional (interface WebFig ou CLI):

1. **Interfaces → WireGuard** — criar interface, atribuir `private-key`, `listen-port`.
2. **Peers** — `public-key` do peer remoto, `allowed-address` com redes alcançáveis através desse peer, `endpoint-address` / `endpoint-port` se for cliente.
3. **IP → Address** — endereço IP na interface WireGuard (mesmo plano que o outro lado).
4. **Rotas** — rotas estáticas ou participação em OSPF/BGP conforme desenho; o tráfego para subnets `AllowedIPs` deve seguir pelo túnel.

A REST API do RouterOS expõe WireGuard em paths como `/rest/interface/wireguard` (usado em backups via `MikrotikRestClient`).

## Diagnóstico rápido

| Comando / ação | Para quê |
|----------------|------------|
| `sudo wg show` | Estado da interface, handshakes, últimos bytes. |
| `ping 10.200.200.1` (do peer) | Conectividade básica no prefixo do túnel. |
| `ip route` / `ip rule` | Rotas a competir com outras VPNs; verificar `table` se usar policy routing. |
| `ss -lunp \| grep 51820` | Confirmar que o processo escuta na porta UDP. |
| `traceroute` para IP alvo na subnet do cliente | Ver se o tráfego entra no túnel. |

Problemas frequentes:

- **Handshake não completa**: firewall a bloquear UDP, `Endpoint` errado, NAT sem `PersistentKeepalive`.
- **Ping ao IP do túnel OK, subnet LAN falha**: falta rota no peer ou `AllowedIPs` incompleto; no servidor, `ip_forward` ou políticas de forward.
- **MTU / fragmentação**: testar `MTU = 1280` na `[Interface]` ou ajustar MSS clamp em iptables se houver black holes.

## Relação com AquaIOT v2

- Chamadas HTTP à API REST do Mikrotik e SNMP para equipamentos **devem** usar hosts em **VPN** quando a política interna o exige; o cliente PHP **rejeita** hosts fora de RFC1918 em `MikrotikRestClient`.
- Documentar internamente **qual IP WireGuard** ou **qual subnet** corresponde a cada cliente/condomínio evita erros de operação.

## Checklist mínimo pós-configuração

- [ ] Chaves geradas e privadas **não** versionadas.
- [ ] `wg-quick@…` activo e a sobreviver a reboot.
- [ ] Firewall a permitir só origens necessárias na porta UDP.
- [ ] Teste `wg show` + ping + (se aplicável) chamada de teste à API/SNMP pelo IP VPN.
- [ ] Equipa sabe **qual peer** corresponde a **qual site** (nome no comentário `[Peer]` ou inventário interno).

## Referências externas

- Documentação oficial: [WireGuard](https://www.wireguard.com/)
- Quick start: [wg-quick](https://manpages.debian.org/stable/wireguard-tools/wg-quick.8.en.html)
