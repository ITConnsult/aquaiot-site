<?php
/**
 * Limite de envios bem-sucedidos do formulário de contato por IP (janela deslizante em ficheiro).
 */
declare(strict_types=1);

function aquaiot_contact_ip_rate_dir(): string
{
    return dirname(__DIR__) . '/data/contact_rl';
}

/** Bloqueia com 429 se o IP excedeu o limite na janela. */
function aquaiot_contact_ip_rate_check(string $ip): void
{
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return;
    }
    $dir = aquaiot_contact_ip_rate_dir();
    if (!is_dir($dir)) {
        if (!@mkdir($dir, 0750, true) && !is_dir($dir)) {
            return;
        }
    }
    $path = $dir . '/' . substr(hash('sha256', $ip), 0, 48) . '.json';
    $window = 3600;
    $max = 10;
    $now = time();
    $hits = [];
    if (is_readable($path)) {
        $raw = file_get_contents($path);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        $hits = is_array($decoded) ? $decoded : [];
        $hits = array_values(array_filter($hits, static function ($t) use ($now, $window): bool {
            return is_numeric($t) && ($now - (int) $t) < $window;
        }));
    }
    if (count($hits) >= $max) {
        http_response_code(429);
        header('Content-Type: application/json; charset=utf-8');
        header('Retry-After: 300');
        echo json_encode([
            'success' => false,
            'message' => 'Muitas mensagens a partir desta rede. Tente novamente mais tarde ou use o WhatsApp.',
        ]);
        exit;
    }
}

/** Regista um envio bem-sucedido para o IP (chamar só após mail OK). */
function aquaiot_contact_ip_rate_record(string $ip): void
{
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return;
    }
    $dir = aquaiot_contact_ip_rate_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0750, true) && !is_dir($dir)) {
        return;
    }
    $path = $dir . '/' . substr(hash('sha256', $ip), 0, 48) . '.json';
    $window = 3600;
    $now = time();
    $hits = [];
    if (is_readable($path)) {
        $raw = file_get_contents($path);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        $hits = is_array($decoded) ? $decoded : [];
        $hits = array_values(array_filter($hits, static function ($t) use ($now, $window): bool {
            return is_numeric($t) && ($now - (int) $t) < $window;
        }));
    }
    $hits[] = $now;
    @file_put_contents($path, json_encode($hits), LOCK_EX);
}
