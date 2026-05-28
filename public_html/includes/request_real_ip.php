<?php
/**
 * IP real do cliente com trust boundary de proxy.
 * Só aceita headers X-Forwarded-* quando REMOTE_ADDR está numa faixa confiável.
 */
declare(strict_types=1);

function aquaiot_ip_in_cidr(string $ip, string $cidr): bool
{
    $cidr = trim($cidr);
    if ($cidr === '') {
        return false;
    }

    if (!str_contains($cidr, '/')) {
        $cidr .= strpos($cidr, ':') !== false ? '/128' : '/32';
    }

    [$subnet, $prefix] = explode('/', $cidr, 2);
    $ipBin = @inet_pton($ip);
    $subnetBin = @inet_pton($subnet);
    if ($ipBin === false || $subnetBin === false || strlen($ipBin) !== strlen($subnetBin)) {
        return false;
    }

    $maxBits = strlen($ipBin) * 8;
    $bits = max(0, min($maxBits, (int)$prefix));
    $bytes = intdiv($bits, 8);
    $remainder = $bits % 8;

    if ($bytes > 0 && substr($ipBin, 0, $bytes) !== substr($subnetBin, 0, $bytes)) {
        return false;
    }
    if ($remainder === 0) {
        return true;
    }

    $mask = (0xFF << (8 - $remainder)) & 0xFF;
    return ((ord($ipBin[$bytes]) & $mask) === (ord($subnetBin[$bytes]) & $mask));
}

function aquaiot_trusted_proxy_cidrs(): array
{
    $raw = (string)($_ENV['TRUSTED_PROXY_CIDRS'] ?? '');
    if ($raw === '') {
        // Defaults seguros para proxy local/rede privada.
        $raw = '127.0.0.1/32,::1/128,10.0.0.0/8,172.16.0.0/12,192.168.0.0/16';
    }
    $list = preg_split('/[\s,;]+/', $raw) ?: [];
    return array_values(array_filter(array_map('trim', $list), static fn(string $v): bool => $v !== ''));
}

function aquaiot_is_trusted_proxy(string $remoteAddr): bool
{
    if (!filter_var($remoteAddr, FILTER_VALIDATE_IP)) {
        return false;
    }
    foreach (aquaiot_trusted_proxy_cidrs() as $cidr) {
        if (aquaiot_ip_in_cidr($remoteAddr, $cidr)) {
            return true;
        }
    }
    return false;
}

function aquaiot_request_real_ip(): string
{
    $remoteAddr = (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    if (!aquaiot_is_trusted_proxy($remoteAddr)) {
        return filter_var($remoteAddr, FILTER_VALIDATE_IP) ? $remoteAddr : '0.0.0.0';
    }

    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP']) && filter_var($_SERVER['HTTP_CF_CONNECTING_IP'], FILTER_VALIDATE_IP)) {
        return (string) $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    if (!empty($_SERVER['HTTP_X_REAL_IP']) && filter_var($_SERVER['HTTP_X_REAL_IP'], FILTER_VALIDATE_IP)) {
        return (string) $_SERVER['HTTP_X_REAL_IP'];
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $first = trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        if (filter_var($first, FILTER_VALIDATE_IP)) {
            return $first;
        }
    }
    return filter_var($remoteAddr, FILTER_VALIDATE_IP) ? $remoteAddr : '0.0.0.0';
}
