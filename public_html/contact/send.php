<?php
/**
 * AquaIOT — Processador do Formulário de Contato
 * Retorna JSON para o fetch da página principal.
 */

require_once __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Apenas POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

// ── RATE LIMITING SIMPLES ────────────────────────────────────────────────────
session_start();
$now  = time();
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
if (strlen($name) < 2)                     $errors[] = 'Nome inválido.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';
if (strlen($message) < 10)                 $errors[] = 'Mensagem muito curta (mínimo 10 caracteres).';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// ── MONTAR E-MAIL ────────────────────────────────────────────────────────────
$to      = EMAIL_CONTACT;
$subject = "Novo contato via site — AquaIOT" . ($plan ? " ({$plan})" : '');
$body    = "Nova mensagem recebida pelo site AquaIOT\n";
$body   .= str_repeat('─', 50) . "\n\n";
$body   .= "Nome:        {$name}\n";
$body   .= "E-mail:      {$email}\n";
$body   .= "Telefone:    " . ($phone ?: 'Não informado') . "\n";
$body   .= "Condomínio:  " . ($condo ?: 'Não informado') . "\n";
$body   .= "Plano:       " . ($plan  ?: 'Não especificado') . "\n\n";
$body   .= "Mensagem:\n{$message}\n\n";
$body   .= str_repeat('─', 50) . "\n";
$body   .= "Enviado em: " . date('d/m/Y H:i:s') . "\n";
$body   .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'desconhecido') . "\n";

$headers  = "From: site@aquaiot.com.br\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: AquaIOT-Site/1.0\r\n";

// ── ENVIAR ────────────────────────────────────────────────────────────────────
// Em produção, substitua mail() pelo PHPMailer/SendGrid para maior confiabilidade.
$sent = mail($to, $subject, $body, $headers);

if ($sent) {
    $_SESSION['last_contact'] = $now;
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
