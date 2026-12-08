<?php
/**
 * Orçamento rápido: registra o pedido (data/orcamentos/AAAA-MM.jsonl) e avisa o comercial por e-mail.
 * O cliente segue para o WhatsApp mesmo se isto falhar: o resumo vai na mensagem.
 */
declare(strict_types=1);

$raiz = dirname(__DIR__, 2);
require_once $raiz . '/config.php';
require_once $raiz . '/includes/request_real_ip.php';
require_once $raiz . '/includes/contact_ip_rate.php';
require_once $raiz . '/includes/contact_smtp_send.php';
require_once $raiz . '/includes/orcamento.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex');

$responder = static function (int $code, bool $ok, string $msg): never {
    http_response_code($code);
    echo json_encode(['success' => $ok, 'message' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    $responder(405, false, 'Método não permitido.');
}

session_start();
$csrf = (string) ($_POST['csrf'] ?? '');
if ($csrf === '' || empty($_SESSION['orcamento_csrf']) || ! hash_equals((string) $_SESSION['orcamento_csrf'], $csrf)) {
    $responder(403, false, 'Pedido não autorizado.');
}
// Mesmo domínio (o envio vem da própria página).
$host = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')) ?? '');
foreach (['HTTP_ORIGIN', 'HTTP_REFERER'] as $h) {
    $u = (string) ($_SERVER[$h] ?? '');
    if ($u !== '' && strtolower((string) parse_url($u, PHP_URL_HOST)) !== $host) {
        $responder(403, false, 'Pedido não autorizado.');
    }
}
if (! empty($_POST['website'])) { // honeypot
    $responder(200, true, 'Ok.');
}
if (time() - (int) ($_SESSION['orcamento_ultimo'] ?? 0) < 20) {
    $responder(429, false, 'Aguarde alguns segundos.');
}

[$d, $erro] = aquaiot_orcamento_validar($_POST);
if ($d === null) {
    $responder(422, false, (string) $erro);
}

$ip = aquaiot_request_real_ip();
aquaiot_contact_ip_rate_check($ip); // encerra com 429 se passar do limite por IP

$agora = new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo'));
$registro = ['recebido_em' => $agora->format('c'), 'ip' => $ip] + $d + ['estimativa' => aquaiot_orcamento_estimativa($d)];

$dir = $raiz . '/data/orcamentos';
if (! is_dir($dir)) {
    @mkdir($dir, 0750, true);
}
$gravou = @file_put_contents($dir . '/' . $agora->format('Y-m') . '.jsonl', json_encode($registro, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX) !== false;

$fone = $d['whatsapp'];
$corpo = "Novo pedido de orçamento pelo site ({$d['protocolo']})\n" . str_repeat('─', 50) . "\n\n"
    . "Nome:      {$d['nome']}\n"
    . "WhatsApp:  {$fone}  →  https://wa.me/" . (strlen($fone) <= 11 ? '55' : '') . $fone . "\n"
    . 'E-mail:    ' . ($d['email'] !== '' ? $d['email'] : 'não informado') . "\n\n"
    . implode("\n", aquaiot_orcamento_resumo($d)) . "\n\n"
    . str_repeat('─', 50) . "\n"
    . 'Recebido em ' . $agora->format('d/m/Y H:i') . ' · página: ' . ($d['origem'] !== '' ? $d['origem'] : '/orcamento/') . "\n"
    . "O cliente foi encaminhado ao WhatsApp com este resumo.\n";
$assunto = 'Orçamento pelo site: ' . ($d['condominio'] !== '' ? $d['condominio'] : $d['nome']) . ' (' . (int) $d['aptos'] . ' aptos)';
$enviou = aquaiot_contact_send_mail(EMAIL_CONTACT, $assunto, $corpo, $d['email'] !== '' ? $d['email'] : EMAIL_CONTACT);

if (! $gravou && ! $enviou) {
    $responder(500, false, 'Não foi possível registrar. Siga pelo WhatsApp.');
}
$_SESSION['orcamento_ultimo'] = time();
aquaiot_contact_ip_rate_record($ip);
$responder(200, true, 'Pedido registrado.');
