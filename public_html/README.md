# AquaIOT — Site PHP

Landing page institucional da AquaIOT, convertida para PHP com formulário de contato funcional e SEO otimizado.

## Estrutura de Arquivos

```
aquaiot/
├── index.php              ← Página principal (HTML gerado via PHP)
├── config.php             ← ⚙️ EDITE AQUI: todo o conteúdo do site
├── .htaccess              ← Segurança, cache e URL rewrite
├── includes/
│   └── helpers.php        ← Funções auxiliares (ícones SVG, helpers)
├── contact/
│   └── send.php           ← Processador do formulário (retorna JSON)
└── assets/
    ├── css/               ← Coloque CSS customizado aqui
    ├── js/                ← Coloque JS customizado aqui
    └── img/
        └── og-image.jpg   ← Imagem para compartilhamento (1200x630px)
```

## Como Personalizar

### Alterar textos, preços, planos, FAQ
Edite **apenas o arquivo `config.php`** — não precisa mexer no HTML.

```php
// Exemplo: alterar telefone
define('PHONE_DISPLAY', '(48) 99999-9999');

// Exemplo: adicionar depoimento
define('TESTIMONIALS', serialize([
    // ... depoimentos existentes ...
    [
        'name'    => 'Carlos M.',
        'role'    => 'Síndico · Cond. Exemplo',
        'initial' => 'C',
        'stars'   => 5,
        'text'    => 'Excelente sistema!',
    ],
]));
```

### Formulário de Contato
O formulário em `contact/send.php` usa `mail()` do PHP.

**Para produção, recomendamos usar PHPMailer + SMTP:**
```bash
composer require phpmailer/phpmailer
```

Substitua a chamada `mail()` em `send.php` pelo PHPMailer com suas credenciais SMTP.

## Requisitos de Hospedagem

- PHP 7.4 ou superior (recomendado PHP 8.1+)
- `mod_rewrite` habilitado (Apache)
- Função `mail()` configurada no servidor

## Implantação

1. Faça upload de todos os arquivos para o servidor via FTP/SFTP
2. Configure o `SITE_URL` em `config.php` com seu domínio real
3. Descomente as linhas de HTTPS no `.htaccess` (se tiver SSL)
4. Teste o formulário de contato
5. Substitua os depoimentos fictícios pelos reais
6. Adicione a imagem `assets/img/og-image.jpg` (1200×630px)

## SEO Incluído

- Meta description dinâmica
- Open Graph (WhatsApp/Facebook preview)
- Twitter Card
- Schema.org LocalBusiness (JSON-LD)
- Canonical URL
- Cabeçalhos de segurança via .htaccess
- Cache de assets via mod_expires
- Compressão Gzip

---
AquaIOT © <?php echo date('Y'); ?> · comercial@aquaiot.com.br
