# Validacao de IP real (Cloudflare / proxy)

Objetivo: confirmar que a aplicacao registra o IP do cliente (nao o IP do proxy) sem abrir brecha de spoof.

## Pre-requisitos

- `.env` com `TRUSTED_PROXY_CIDRS` configurado.
- Dominio passando pelo Cloudflare (proxy laranja ativo).

## Validacao funcional (2 minutos)

1. Acesse o site normalmente pelo dominio.
2. Envie o formulario de contato.
3. No e-mail recebido, confira o campo `IP:`.

**Esperado:** IP publico do cliente/browser que enviou o formulario.

## Validacao de seguranca (anti-spoof)

Fazer request direto no origin (quando houver acesso interno) com header forjado:

```bash
curl -i "https://SEU_ORIGIN/contact/send.php" \
  -H "X-Forwarded-For: 1.2.3.4" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  --data "name=Teste&email=teste@exemplo.com&message=Mensagem+valida+de+teste&contact_csrf=INVALIDO"
```

**Esperado:**
- retorno `403` por CSRF;
- e, em logs de aplicacao, IP usado para decisao nao deve ser `1.2.3.4` quando o `REMOTE_ADDR` nao for proxy confiavel.

## Diagnostico rapido se falhar

- Se o IP vier como proxy (Cloudflare/LB), incluir o proxy real em `TRUSTED_PROXY_CIDRS`.
- Se vier `Pedido nao autorizado`, validar token CSRF no formulario e limpar cache do navegador.
- Se ambiente tiver mais de uma camada (Cloudflare -> LB -> Nginx -> PHP), incluir CIDR da camada que entrega o request ao PHP.
