<?php
/**
 * AquaIOT — Gerador de imagens OG por artigo
 * Uso: /image/og.php?slug=como-monitorar-reservatorio-condominio
 * Gera PNG 1200x630 com título do artigo e branding AquaIOT
 */

$articles = [
  'como-monitorar-reservatorio-condominio' => [
    'title'   => "Como monitorar o reservatório\nsem subir no telhado",
    'accent'  => [0, 212, 255],
    'icon_label' => '💧 Reservatório',
  ],
  'falta-dagua-no-condominio' => [
    'title'   => "Falta d'água no condomínio:\ncausas e como evitar",
    'accent'  => [26, 140, 255],
    'icon_label' => '🚿 Abastecimento',
  ],
  'bomba-dagua-condominio' => [
    'title'   => "Bomba d'água para condomínio:\ncustos e manutenção",
    'accent'  => [255, 140, 0],
    'icon_label' => '⚡ Bombas',
  ],
  'como-detectar-vazamento-condominio' => [
    'title'   => "Como detectar vazamento\nantes da conta chegar",
    'accent'  => [50, 220, 120],
    'icon_label' => '🔍 Vazamentos',
  ],
  'fatura-agua-cobrada-errada' => [
    'title'   => "Fatura de água cobrada a mais?\nComo identificar o erro",
    'accent'  => [200, 100, 255],
    'icon_label' => '📄 Faturamento',
  ],
  'assembleia-condominio-agua-dados-sindico' => [
    'title'   => "Assembleia do condomínio:\nágua com dados e credibilidade",
    'accent'  => [100, 200, 255],
    'icon_label' => '📊 Assembleia',
  ],
  'checklist-gestao-hidrica-mensal-condominio' => [
    'title'   => "Checklist mensal\ngestão hídrica no condomínio",
    'accent'  => [80, 220, 160],
    'icon_label' => '✅ Gestão',
  ],
  'individualizacao-consumo-agua-hidrometro-unico-condominio' => [
    'title'   => "Individualização\nde consumo d'água",
    'accent'  => [0, 180, 220],
    'icon_label' => '📐 Por unidade',
  ],
];

$slug = preg_replace('/[^a-z0-9\-]/', '', $_GET['slug'] ?? '');
$data = $articles[$slug] ?? [
  'title'      => "AquaIOT\nGestão de Água para Condomínios",
  'accent'     => [0, 212, 255],
  'icon_label' => '💧 AquaIOT',
];

// Cache: 7 dias
$cache_dir  = __DIR__ . '/og_cache';
$cache_file = $cache_dir . '/' . ($slug ?: 'default') . '.png';
if (!is_dir($cache_dir)) mkdir($cache_dir, 0755, true);

if (file_exists($cache_file) && (time() - filemtime($cache_file)) < 604800) {
  header('Content-Type: image/png');
  header('Cache-Control: public, max-age=604800');
  readfile($cache_file);
  exit;
}

// Dimensões padrão OG
$W = 1200; $H = 630;
$img = imagecreatetruecolor($W, $H);
imagealphablending($img, true);

// Cores
$navy     = imagecolorallocate($img, 11, 26, 46);
$navy_mid = imagecolorallocate($img, 15, 34, 64);
$white    = imagecolorallocate($img, 240, 244, 255);
$gray     = imagecolorallocate($img, 136, 153, 187);
$accent   = imagecolorallocate($img, ...$data['accent']);
$accent_d = imagecolorallocate($img, (int)($data['accent'][0]*.5), (int)($data['accent'][1]*.5), (int)($data['accent'][2]*.5));

// Fundo
imagefilledrectangle($img, 0, 0, $W, $H, $navy);

// Faixa lateral esquerda (accent)
imagefilledrectangle($img, 0, 0, 6, $H, $accent);

// Gradiente de fundo sutil (linhas horizontais)
for ($y = 0; $y < $H; $y++) {
  $factor = 1 - ($y / $H) * 0.15;
  $c = imagecolorallocatealpha($img, (int)(15*$factor), (int)(34*$factor), (int)(64*$factor), 0);
  imagefilledrectangle($img, 7, $y, $W-1, $y, $c);
}

// Card central
$cx1 = 60; $cy1 = 55; $cx2 = $W-60; $cy2 = $H-55;
imagefilledrectangle($img, $cx1, $cy1, $cx2, $cy2, $navy_mid);
// Borda top accent
imagefilledrectangle($img, $cx1, $cy1, $cx2, $cy1+3, $accent);

// Tag categoria
$tag_bg = imagecolorallocate($img, 20, 45, 80);
imagefilledrectangle($img, 80, 95, 80 + strlen($data['icon_label']) * 9 + 20, 125, $tag_bg);
imagestring($img, 3, 90, 102, $data['icon_label'], $accent);

// Título do artigo (quebra em linhas, font grande emulada com repetição)
$lines = explode("\n", $data['title']);
$y_pos = 155;
foreach ($lines as $line) {
  // Título grande: escalar fonte 5 (maior nativa) 2x via imagecopyresampled
  $tmp = imagecreatetruecolor(strlen($line) * 10, 18);
  $tmp_bg = imagecolorallocate($tmp, 11, 26, 46);
  imagefilledrectangle($tmp, 0, 0, imagesx($tmp)-1, imagesy($tmp)-1, $tmp_bg);
  $tmp_white = imagecolorallocate($tmp, 240, 244, 255);
  imagestring($tmp, 5, 0, 0, $line, $tmp_white);
  $sw = strlen($line) * 10;
  imagecopyresampled($img, $tmp, 80, $y_pos, 0, 0, (int)($sw * 2.2), 36, $sw, 18);
  imagedestroy($tmp);
  $y_pos += 50;
}

// Linha separadora
imagesetthickness($img, 1);
imageline($img, 80, $y_pos + 15, $W - 80, $y_pos + 15, imagecolorallocate($img, 30, 55, 90));

// Rodapé: logo texto + URL
imagestring($img, 5, 80, $H - 115, 'AQUAIOT', $white);
imagestring($img, 3, 80 + 95, $H - 110, '.COM.BR', $accent);
imagestring($img, 2, 80, $H - 85, 'Telemetria de Agua para Condominios Inteligentes', $gray);

// Ícone decorativo (círculo accent no canto direito)
$cx = $W - 110; $cy = $H/2;
imagefilledellipse($img, $cx, (int)$cy, 160, 160, imagecolorallocate($img, 0, 30, 55));
imageellipse($img, $cx, (int)$cy, 160, 160, $accent);
imageellipse($img, $cx, (int)$cy, 150, 150, $accent_d);

// Salva cache e serve
ob_start();
imagepng($img);
$png = ob_get_clean();
imagedestroy($img);

file_put_contents($cache_file, $png);
header('Content-Type: image/png');
header('Cache-Control: public, max-age=604800');
echo $png;
