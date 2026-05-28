<?php
/**
 * AquaIOT — Processador do Formulário de Contato
 * Retorna JSON para o fetch da página principal.
 * SMTP (PHPMailer) se SMTP_* + MAIL_* no .env; senão mail(). Rate limit por sessão e por IP.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/request_real_ip.php';
require_once __DIR__ . '/../includes/contact_ip_rate.php';
require_once __DIR__ . '/../includes/contact_smtp_send.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// Apenas POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

session_start();

// ── CSRF token do formulário ──────────────────────────────────────────────────
$csrfBody = trim((string)($_POST['contact_csrf'] ?? ''));
$csrfHeader = trim((string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
$csrfToken = $csrfBody !== '' ? $csrfBody : $csrfHeader;
if ($csrfToken === '' || empty($_SESSION['contact_csrf']) || !hash_equals((string)$_SESSION['contact_csrf'], $csrfToken)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Pedido não autorizado.']);
    exit;
}

// ── Origem (mitiga POST cross-site desde outros domínios) ───────────────────
$host = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
$origin_ok = static function (string $url) use ($host): bool {
    if ($url === '' || $host === '') {
        return true;
    }
    $h = parse_url($url, PHP_URL_HOST);
    if ($h === null || $h === false || $h === '') {
        return false;
    }
    $h = strtolower(preg_replace('/:\d+$/', '', (string) $h));
    return $h === $host;
};
$origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
$referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
if ($origin !== '' && !$origin_ok($origin)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Pedido não autorizado.']);
    exit;
}
if ($origin === '' && $referer !== '' && !$origin_ok($referer)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Pedido não autorizado.']);
    exit;
}

// ── RATE LIMITING (sessão: anti double-click) ───────────────────────────────
$now = time();
$last = $_SESSION['last_contact'] ?? 0;
if (($now - $last) < 60) {
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Aguarde 1 minuto antes de enviar outra mensagem.']);
    exit;
}

// ── HONEYPOT ANTI-SPAM ───────────────────────────────────────────────────────
if (!empty($_POST['website'])) {
    echo json_encode(['success' => false, 'message' => 'Spam detectado.']);
    exit;
}

// ── SANITIZAÇÃO E VALIDAÇÃO ──────────────────────────────────────────────────
$name    = trim(htmlspecialchars($_POST['name']    ?? '', ENT_QUOTES, 'UTF-8'));
$email   = trim(filter_input(INPUT_POST, 'email',   FILTER_SANITIZE_EMAIL));
$phone   = trim(htmlspecialchars($_POST['phone']   ?? '', ENT_QUOTES, 'UTF-8'));
$condo   = trim(htmlspecialchars($_POST['condo']   ?? '', ENT_QUOTES, 'UTF-8'));
$message = trim(htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8'));
$plan    = trim(htmlspecialchars($_POST['plan']    ?? '', ENT_QUOTES, 'UTF-8'));

$errors = [];
if (strlen($name) < 2) {
    $errors[] = 'Nome inválido.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'E-mail inválido.';
}
if (strlen($message) < 10) {
    $errors[] = 'Mensagem muito curta (mínimo 10 caracteres).';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$clientIp = aquaiot_request_real_ip();
aquaiot_contact_ip_rate_check($clientIp);

// ── MONTAR E-MAIL ────────────────────────────────────────────────────────────
$to      = EMAIL_CONTACT;
$subject = 'Novo contato via site — AquaIOT' . ($plan ? " ({$plan})" : '');
$body    = "Nova mensagem recebida pelo site AquaIOT\n";
$body   .= str_repeat('─', 50) . "\n\n";
$body   .= "Nome:        {$name}\n";
$body   .= "E-mail:      {$email}\n";
$body   .= 'Telefone:    ' . ($phone ?: 'Não informado') . "\n";
$body   .= 'Condomínio:  ' . ($condo ?: 'Não informado') . "\n";
$body   .= 'Plano:       ' . ($plan  ?: 'Não especificado') . "\n\n";
$body   .= "Mensagem:\n{$message}\n\n";
$body   .= str_repeat('─', 50) . "\n";
$body   .= 'Enviado em: ' . date('d/m/Y H:i:s') . "\n";
$body   .= 'IP: ' . $clientIp . "\n";

$sent = aquaiot_contact_send_mail($to, $subject, $body, $email);

if ($sent) {
    $_SESSION['last_contact'] = $now;
    aquaiot_contact_ip_rate_record($clientIp);
    echo json_encode([
        'success' => true,
        'message' => 'Mensagem enviada! Entraremos em contato em breve.',
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao enviar. Tente via WhatsApp.',
    ]);
}
