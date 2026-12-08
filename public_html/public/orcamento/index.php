<?php
/**
 * AquaIOT — Orçamento rápido (/orcamento/).
 * Assistente em etapas: coleta o que o comercial precisa, mostra a mensalidade aproximada
 * (só água; instalação após visita técnica). O pedido é registrado ao chegar no resumo
 * (painel + e-mail) e o botão abre o WhatsApp com o resumo.
 * ?servico=agua|gas|reservatorio|bombas (ou vários, separados por vírgula) já deixa os serviços marcados.
 */
declare(strict_types=1);

$raiz = dirname(__DIR__, 2);
require_once $raiz . '/config.php';
require_once $raiz . '/includes/site_base_url.php';
require_once $raiz . '/includes/orcamento.php';
require_once dirname(__DIR__) . '/solucoes/includes/icones.php';

aquaiot_send_staging_seo_headers();
header('Cache-Control: private, max-age=0, must-revalidate');

$https = (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
session_start();
if (empty($_SESSION['orcamento_csrf'])) {
    $_SESSION['orcamento_csrf'] = bin2hex(random_bytes(32));
}

$SITE_URL  = aquaiot_site_canonical_base_url();
$canonical = $SITE_URL . '/orcamento/';
$robots    = aquaiot_seo_robots_content();
$titulo    = 'Orçamento rápido de individualização e monitoramento de água';
$descricao = 'Responda 5 perguntas rápidas sobre o seu condomínio, veja a mensalidade aproximada e receba o orçamento da AquaIOT pelo WhatsApp.';
$opcoes    = aquaiot_orcamento_opcoes();
$pre       = array_values(array_intersect(array_keys($opcoes['servicos']), explode(',', (string) ($_GET['servico'] ?? ''))));
$cfg = [
    'csrf'    => $_SESSION['orcamento_csrf'],
    'wa'      => WHATSAPP_NUMBER,
    'valor'   => (float) ORCAMENTO_VALOR_MEDIDOR,
    'minimo'  => (int) ORCAMENTO_MEDIDORES_MINIMO,
    'opcoes'  => $opcoes,
    // Cartões do passo 1: ícone e uma linha explicando cada serviço.
    'svc'     => [
        'agua'         => ['ico' => aquaiot_icone('predio', 24), 'sub' => 'Hidrômetro por apartamento e rateio pelo consumo real'],
        'gas'          => ['ico' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3c.5 3 4.5 5.5 4.5 10a4.5 4.5 0 01-9 0c0-2.4 1.3-3.9 2.5-5 .2 1.6 1 2.6 2 3 .3-2.8-.6-5.5 0-8z"/></svg>', 'sub' => 'Medidor de gás individual com leitura remota'],
        'reservatorio' => ['ico' => aquaiot_icone('gota', 24), 'sub' => 'Nível da caixa d\'água no celular e alerta antes de faltar'],
        'bombas'       => ['ico' => aquaiot_icone('ligado', 24), 'sub' => 'Estado das bombas e aviso na hora de uma falha'],
    ],
    'servico' => $pre,
];
$h = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $h($titulo) ?> | AquaIOT</title>
<meta name="description" content="<?= $h($descricao) ?>">
<meta name="robots" content="<?= $h($robots) ?>">
<link rel="canonical" href="<?= $h($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="AquaIOT">
<meta property="og:url" content="<?= $h($canonical) ?>">
<meta property="og:title" content="Orçamento rápido AquaIOT">
<meta property="og:description" content="<?= $h($descricao) ?>">
<meta property="og:image" content="<?= $h($SITE_URL . '/image/og-image.png') ?>">
<meta name="theme-color" content="#0b1a2e">
<link rel="icon" href="/favicon.ico">
<script async src="https://www.googletagmanager.com/gtag/js?id=G-3LYEMSBN0Z"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-3LYEMSBN0Z');</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
:root{--navy:#0b1a2e;--navy2:#0f2240;--cyan:#00d4ff;--blue:#1a5cad;--white:#f0f4ff;--txt:#c8d4e8;--gray:#8899bb;--line:rgba(0,212,255,.14);--ok:#22c55e}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Montserrat',system-ui,sans-serif;background:var(--navy);color:var(--white);line-height:1.6;-webkit-font-smoothing:antialiased;min-height:100vh;display:flex;flex-direction:column}
a{color:inherit}
.wrap{max-width:780px;margin:0 auto;padding:0 18px;width:100%}
.topo{background:rgba(11,26,46,.95);border-bottom:1px solid rgba(0,212,255,.08)}
.topo .wrap{max-width:1080px;display:flex;align-items:center;justify-content:space-between;min-height:58px}
.marca{display:flex;align-items:center;gap:8px;text-decoration:none;font-weight:900;font-size:.95rem}
.marca b{color:var(--cyan)}
.topo small{color:var(--gray);font-size:.78rem;font-weight:600}
main{flex:1;padding:28px 0 48px}
.cab h1{font-size:clamp(1.35rem,3.6vw,1.9rem);font-weight:900;line-height:1.25;margin-bottom:6px}
.cab p{color:var(--txt);font-size:.95rem}
.barra{height:6px;border-radius:99px;background:rgba(255,255,255,.08);margin:22px 0 8px;overflow:hidden}
.barra i{display:block;height:100%;width:0;border-radius:99px;background:linear-gradient(90deg,var(--cyan),var(--blue));transition:width .3s}
.passo-n{font-size:.75rem;color:var(--gray);font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.etapa{background:rgba(15,34,64,.7);border:1px solid var(--line);border-radius:18px;padding:22px;margin-top:12px}
.etapa h2{font-size:1.15rem;font-weight:800;margin-bottom:4px}
.etapa .dica{color:var(--gray);font-size:.85rem;margin-bottom:16px}
.grupo{margin-top:18px}
.grupo>label,.grupo>.rot{display:block;font-weight:700;font-size:.9rem;margin-bottom:8px}
.ops{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px}
.ops.svc{grid-template-columns:1fr}
@media(min-width:620px){.ops.svc{grid-template-columns:1fr 1fr}}
.ops.curto{grid-template-columns:repeat(4,1fr)}
@media(max-width:480px){.ops.curto{grid-template-columns:1fr 1fr}}
.op.cartao{align-items:flex-start;padding:16px;gap:14px;min-height:96px}
.op.cartao .ic{flex:0 0 44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--cyan);background:rgba(0,212,255,.1);border:1px solid rgba(0,212,255,.18)}
.op.cartao .tx{flex:1;min-width:0}
.op.cartao .tx b{display:block;font-size:.95rem;line-height:1.3}
.op.cartao .tx small{display:block;font-weight:500;color:var(--gray);font-size:.8rem;line-height:1.4;margin-top:4px}
.op.cartao .chk{margin-top:2px}
.op.cartao[aria-pressed=true] .ic{background:var(--cyan);color:var(--navy)}
.op{font:inherit;font-weight:700;font-size:.9rem;color:var(--white);text-align:left;cursor:pointer;padding:14px 14px;border-radius:12px;border:1.5px solid rgba(0,212,255,.2);background:rgba(11,26,46,.6);transition:border-color .15s,background .15s;display:flex;align-items:center;gap:10px;min-height:52px}
.op:hover{border-color:rgba(0,212,255,.5)}
.op[aria-pressed=true]{border-color:var(--cyan);background:rgba(0,212,255,.12)}
.op .chk{flex:0 0 20px;height:20px;border-radius:6px;border:1.5px solid rgba(0,212,255,.45);display:flex;align-items:center;justify-content:center;font-size:13px;color:var(--navy)}
.op[aria-pressed=true] .chk{background:var(--cyan);border-color:var(--cyan)}
.op.radio .chk{border-radius:50%}
.num{display:flex;align-items:center;gap:8px}
.num button{font:inherit;font-size:1.3rem;font-weight:800;width:48px;height:48px;border-radius:12px;border:1.5px solid rgba(0,212,255,.3);background:rgba(11,26,46,.6);color:var(--cyan);cursor:pointer}
input.txt{font:inherit;font-size:1rem;font-weight:600;color:var(--white);background:rgba(11,26,46,.7);border:1.5px solid rgba(0,212,255,.25);border-radius:12px;padding:12px 14px;width:100%;min-height:48px}
.num input.txt{width:110px;text-align:center}
input.txt:focus,.op:focus-visible,.btn:focus-visible{outline:2px solid var(--cyan);outline-offset:2px}
.campos{display:grid;grid-template-columns:1fr;gap:14px}
@media(min-width:600px){.campos.dois{grid-template-columns:1fr 1fr}}
.acoes{display:flex;justify-content:space-between;gap:12px;margin-top:22px;flex-wrap:wrap}
.btn{font:inherit;display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:999px;font-weight:800;font-size:.95rem;padding:.85rem 1.6rem;border:0;cursor:pointer;background:linear-gradient(135deg,var(--cyan),var(--blue));color:#fff;text-decoration:none;box-shadow:0 8px 24px rgba(0,212,255,.22)}
.btn[disabled]{opacity:.45;cursor:not-allowed;box-shadow:none}
.btn.sec{background:transparent;border:1px solid rgba(0,212,255,.35);color:var(--cyan);box-shadow:none}
.btn.wa{background:#25d366;box-shadow:0 8px 24px rgba(37,211,102,.25);width:100%;font-size:1.02rem;padding:1rem}
.erro{color:#fda4af;font-size:.85rem;font-weight:600;margin-top:12px;min-height:1.2em}
.valor{border-radius:16px;padding:18px;background:linear-gradient(135deg,rgba(0,212,255,.1),rgba(26,92,173,.16));border:1px solid rgba(0,212,255,.3);margin:6px 0 16px}
.valor .rot{font-size:.75rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--cyan)}
.valor .grande{font-size:2.1rem;font-weight:900;line-height:1.2;margin:4px 0}
.valor p{color:var(--txt);font-size:.85rem}
.mais{list-style:none;margin:14px 0 0;padding-top:12px;border-top:1px dashed rgba(0,212,255,.25)}
.mais li{display:flex;justify-content:space-between;gap:12px;font-size:.86rem;padding:4px 0;color:var(--txt)}
.mais li b{color:var(--white);white-space:nowrap}
.itens{list-style:none;margin:0 0 16px}
.itens li{display:flex;justify-content:space-between;gap:12px;padding:9px 0;border-bottom:1px solid var(--line);font-size:.9rem}
.itens li span:first-child{color:var(--gray)}
.itens li span:last-child{font-weight:700;text-align:right}
.nota{font-size:.8rem;color:var(--gray);margin-top:12px}
.oculto{display:none!important}
.hp{position:absolute;left:-9999px}
.rodape{padding:22px 0;border-top:1px solid rgba(0,212,255,.08);font-size:.8rem;color:var(--gray);text-align:center}
.rodape a{color:var(--gray)}
</style>
</head>
<body>
<header class="topo">
  <div class="wrap">
    <a href="/" class="marca"><img src="/image/logo.png" width="34" height="34" alt="AquaIOT"><span>AQUA<b>IOT</b></span></a>
    <small>Orçamento em 1 minuto</small>
  </div>
</header>

<main>
  <div class="wrap">
    <div class="cab">
      <h1>Orçamento rápido para o seu condomínio</h1>
      <p>Responda algumas perguntas, veja a mensalidade aproximada e envie tudo pelo WhatsApp. Sem cadastro.</p>
    </div>
    <div class="barra" aria-hidden="true"><i id="barra"></i></div>
    <p class="passo-n" id="passo-n"></p>

    <form id="orc" novalidate autocomplete="on">
      <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

      <!-- 1. Serviços -->
      <section class="etapa" data-etapa="1">
        <h2>O que você precisa?</h2>
        <p class="dica">Pode marcar mais de um.</p>
        <div class="ops svc" data-campo="servicos" data-multi="1"></div>
      </section>

      <!-- 2. Perfil -->
      <section class="etapa oculto" data-etapa="2">
        <h2>Quem está pedindo o orçamento?</h2>
        <p class="dica">Assim a gente já fala com a pessoa certa.</p>
        <div class="ops" data-campo="perfil"></div>
      </section>

      <!-- 3. Condomínio -->
      <section class="etapa oculto" data-etapa="3">
        <h2>Como é o condomínio?</h2>
        <p class="dica">Pode ser aproximado.</p>
        <div class="grupo">
          <label for="aptos">Quantos apartamentos?</label>
          <div class="num"><button type="button" data-menos="aptos" aria-label="Menos">−</button><input class="txt" id="aptos" name="aptos" type="number" inputmode="numeric" min="1" max="5000" placeholder="0"><button type="button" data-mais="aptos" aria-label="Mais">+</button></div>
        </div>
        <div class="grupo">
          <label for="blocos">Quantos blocos ou torres?</label>
          <div class="num"><button type="button" data-menos="blocos" aria-label="Menos">−</button><input class="txt" id="blocos" name="blocos" type="number" inputmode="numeric" min="1" max="200" value="1"><button type="button" data-mais="blocos" aria-label="Mais">+</button></div>
        </div>
        <div class="grupo so-agua">
          <span class="rot">Os apartamentos já têm hidrômetro individual?</span>
          <div class="ops" data-campo="hidrometro"></div>
        </div>
        <div class="grupo so-agua">
          <span class="rot">Quantas entradas de água cada apartamento tem?</span>
          <p class="dica" style="margin:-4px 0 8px">Cada entrada (prumada) recebe um medidor. Na dúvida, marque "Não sei".</p>
          <div class="ops curto" data-campo="entradas"></div>
        </div>
        <div class="grupo so-reservatorio">
          <label for="reservatorios">Quantos reservatórios (superiores + inferiores)?</label>
          <div class="num"><button type="button" data-menos="reservatorios" aria-label="Menos">−</button><input class="txt" id="reservatorios" name="reservatorios" type="number" inputmode="numeric" min="1" max="50" value="2"><button type="button" data-mais="reservatorios" aria-label="Mais">+</button></div>
        </div>
        <div class="grupo so-bombas">
          <label for="bombas">Quantas bombas de recalque?</label>
          <div class="num"><button type="button" data-menos="bombas" aria-label="Menos">−</button><input class="txt" id="bombas" name="bombas" type="number" inputmode="numeric" min="1" max="50" value="2"><button type="button" data-mais="bombas" aria-label="Mais">+</button></div>
        </div>
      </section>

      <!-- 4. Contato -->
      <section class="etapa oculto" data-etapa="4">
        <h2>Para quem enviamos o orçamento?</h2>
        <p class="dica">Usamos só para responder este pedido.</p>
        <div class="campos dois">
          <div class="grupo" style="margin:0"><label for="nome">Seu nome *</label><input class="txt" id="nome" name="nome" autocomplete="name" maxlength="80"></div>
          <div class="grupo" style="margin:0"><label for="whatsapp">WhatsApp *</label><input class="txt" id="whatsapp" name="whatsapp" type="tel" inputmode="tel" autocomplete="tel" placeholder="(48) 99999-9999" maxlength="20"></div>
          <div class="grupo" style="margin:0"><label for="condominio">Nome do condomínio</label><input class="txt" id="condominio" name="condominio" maxlength="120" autocomplete="organization"></div>
          <div class="grupo" style="margin:0"><label for="cidade">Cidade</label><input class="txt" id="cidade" name="cidade" maxlength="80" placeholder="Ex.: São José/SC" autocomplete="address-level2"></div>
          <div class="grupo" style="margin:0"><label for="email">E-mail (opcional)</label><input class="txt" id="email" name="email" type="email" autocomplete="email" maxlength="120"></div>
        </div>
        <div class="grupo">
          <span class="rot">Para quando?</span>
          <div class="ops" data-campo="prazo"></div>
        </div>
      </section>

      <!-- 5. Resultado -->
      <section class="etapa oculto" data-etapa="5">
        <h2>Pronto! Confira o resumo</h2>
        <p class="dica">Toque no botão verde para enviar pelo WhatsApp. A gente responde por lá.</p>
        <div class="valor" id="valor"></div>
        <ul class="itens" id="itens"></ul>
        <button type="button" class="btn wa" id="enviar">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.2-.3-.3-.6-.4zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg>
          Enviar pelo WhatsApp
        </button>
        <p class="nota">Valores aproximados. A mensalidade e a instalação são confirmadas depois do contato, com a visita técnica.</p>
      </section>

      <p class="erro" id="erro" role="alert"></p>
      <div class="acoes">
        <button type="button" class="btn sec" id="voltar">Voltar</button>
        <button type="button" class="btn" id="avancar">Continuar</button>
      </div>
    </form>
  </div>
</main>

<footer class="rodape">
  <div class="wrap">Prefere conversar direto? <a href="https://wa.me/<?= $h(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener">WhatsApp <?= $h(PHONE_DISPLAY) ?></a> · <a href="/privacidade.php">Privacidade</a></div>
</footer>

<script>
(function () {
  var C = <?= json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  var O = C.opcoes, TOTAL = 5, etapa = 1, enviado = false;
  var st = { servicos: C.servico.slice(), perfil: '', hidrometro: '', entradas: '', prazo: '' };
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var form = $('#orc'), erro = $('#erro');
  var ev = function (n, p) { try { if (typeof gtag === 'function') gtag('event', n, p || {}); } catch (e) {} };

  // Botões de opção a partir das listas do servidor.
  $$('.ops[data-campo]').forEach(function (box) {
    var campo = box.getAttribute('data-campo'), multi = box.getAttribute('data-multi') === '1';
    Object.keys(O[campo]).forEach(function (k) {
      var b = document.createElement('button');
      b.type = 'button'; b.className = 'op' + (multi ? '' : ' radio'); b.setAttribute('data-v', k);
      if (campo === 'servicos' && C.svc[k]) {
        b.className += ' cartao';
        b.innerHTML = '<span class="ic">' + C.svc[k].ico + '</span><span class="tx"><b></b><small></small></span><span class="chk" aria-hidden="true">✓</span>';
        b.querySelector('b').textContent = O[campo][k];
        b.querySelector('small').textContent = C.svc[k].sub;
      } else {
        b.innerHTML = '<span class="chk" aria-hidden="true">✓</span><span></span>';
        b.lastChild.textContent = O[campo][k];
      }
      b.addEventListener('click', function () {
        if (multi) {
          var i = st[campo].indexOf(k);
          i < 0 ? st[campo].push(k) : st[campo].splice(i, 1);
        } else {
          st[campo] = k;
        }
        pintar(); erro.textContent = '';
      });
      box.appendChild(b);
    });
  });

  // +/− dos números.
  $$('[data-mais],[data-menos]').forEach(function (b) {
    b.addEventListener('click', function () {
      var id = b.getAttribute('data-mais') || b.getAttribute('data-menos'), el = document.getElementById(id);
      var v = parseInt(el.value, 10) || 0, passo = id === 'aptos' && v >= 20 ? 5 : 1;
      v += b.hasAttribute('data-mais') ? passo : -passo;
      el.value = Math.max(parseInt(el.min, 10) || 0, Math.min(parseInt(el.max, 10) || 9999, v));
      erro.textContent = '';
    });
  });

  function tem(s) { return st.servicos.indexOf(s) >= 0; }
  function num(id) { return Math.max(0, parseInt(document.getElementById(id).value, 10) || 0); }
  function val(id) { return document.getElementById(id).value.trim(); }

  function pintar() {
    $$('.ops[data-campo]').forEach(function (box) {
      var campo = box.getAttribute('data-campo');
      $$('.op', box).forEach(function (b) {
        var v = b.getAttribute('data-v');
        b.setAttribute('aria-pressed', String(Array.isArray(st[campo]) ? st[campo].indexOf(v) >= 0 : st[campo] === v));
      });
    });
    $$('.so-agua').forEach(function (e) { e.classList.toggle('oculto', !tem('agua')); });
    $$('.so-reservatorio').forEach(function (e) { e.classList.toggle('oculto', !tem('reservatorio')); });
    $$('.so-bombas').forEach(function (e) { e.classList.toggle('oculto', !tem('bombas')); });
  }

  function validar(n) {
    if (n === 1 && !st.servicos.length) return 'Marque pelo menos um serviço.';
    if (n === 2 && !st.perfil) return 'Escolha uma opção.';
    if (n === 3) {
      if (num('aptos') < 1) return 'Informe quantos apartamentos o condomínio tem.';
      if (tem('agua') && !st.hidrometro) return 'Diga se já existe hidrômetro individual.';
      if (tem('agua') && !st.entradas) return 'Escolha quantas entradas de água cada apartamento tem.';
    }
    if (n === 4) {
      if (val('nome').length < 2) return 'Informe seu nome.';
      var d = val('whatsapp').replace(/\D/g, '');
      if (d.length < 10 || d.length > 13) return 'Informe um WhatsApp com DDD.';
      var em = val('email');
      if (em && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) return 'E-mail inválido.';
      if (!st.prazo) return 'Escolha para quando.';
    }
    return '';
  }

  function dados() {
    return {
      servicos: st.servicos.slice(), perfil: st.perfil, aptos: num('aptos'), blocos: Math.max(1, num('blocos')),
      hidrometro: st.hidrometro, entradas: st.entradas, reservatorios: num('reservatorios'), bombas: num('bombas'),
      prazo: st.prazo, nome: val('nome'), whatsapp: val('whatsapp'), condominio: val('condominio'),
      cidade: val('cidade'), email: val('email')
    };
  }

  function reais(v) { return 'R$ ' + v.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }

  function estimativa(d) {
    if (d.servicos.indexOf('agua') < 0 || d.aptos < 1) return null;
    var porApto = /^\d+$/.test(d.entradas) ? parseInt(d.entradas, 10) : 1;
    var m = d.aptos * porApto;
    if (m <= C.minimo) return null; // até 12 medidores: mensalidade sob consulta
    return { medidores: m, valor: m * C.valor, minimo: d.entradas === '3' || d.entradas === 'naosei' };
  }

  function resumo(d) {
    var l = [], serv = d.servicos.map(function (s) { return O.servicos[s]; });
    l.push(['Serviços', serv.join(', ')]);
    l.push(['Sou', O.perfil[d.perfil]]);
    if (d.condominio || d.cidade) l.push(['Condomínio', [d.condominio, d.cidade].filter(Boolean).join(' – ')]);
    l.push(['Tamanho', d.aptos + ' apartamento(s) em ' + d.blocos + ' bloco(s)/torre(s)']);
    if (tem('agua')) {
      l.push(['Hidrômetro individual hoje', O.hidrometro[d.hidrometro]]);
      l.push(['Entradas de água por apartamento', O.entradas[d.entradas]]);
    }
    if (tem('reservatorio')) l.push(['Reservatórios', String(d.reservatorios)]);
    if (tem('bombas')) l.push(['Bombas', String(d.bombas)]);
    l.push(['Prazo', O.prazo[d.prazo]]);
    return l;
  }

  function protocolo() {
    var p = sessionStorage.getItem('orc_protocolo');
    if (!p) {
      var t = new Date(), z = function (n) { return (n < 10 ? '0' : '') + n; };
      var a = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789', r = '';
      for (var i = 0; i < 4; i++) r += a.charAt(Math.floor(Math.random() * a.length));
      p = 'ORC-' + String(t.getFullYear()).slice(2) + z(t.getMonth() + 1) + z(t.getDate()) + '-' + r;
      try { sessionStorage.setItem('orc_protocolo', p); } catch (e) {}
    }
    return p;
  }

  function montarResultado() {
    var d = dados(), e = estimativa(d), box = $('#valor');
    var outros = d.servicos.filter(function (s) { return s !== 'agua'; }).map(function (s) { return O.servicos[s]; });
    var h = '';
    if (e) {
      h += '<div class="rot">Mensalidade aproximada</div>' +
        '<div class="grande">' + (e.minimo ? '<small style="font-size:.95rem;font-weight:700">a partir de </small>' : '') + reais(e.valor) + '<small style="font-size:.95rem;font-weight:700">/mês</small></div>' +
        '<p>' + e.medidores + ' medidores de água × ' + reais(C.valor) + ' por mês' + (e.minimo ? '. O número de medidores é confirmado na visita.' : '.') + '</p>';
    } else if (tem('agua')) {
      h += '<div class="rot">Mensalidade</div><div class="grande" style="font-size:1.4rem">Sob consulta</div>' +
        '<p>Para condomínios com até ' + C.minimo + ' medidores a mensalidade é personalizada.</p>';
    } else {
      h += '<div class="rot">Valores</div><div class="grande" style="font-size:1.4rem">Orçamento personalizado</div>' +
        '<p>O valor depende dos equipamentos de cada reservatório e bomba.</p>';
    }
    var mais = [];
    if (tem('agua')) mais.push([d.hidrometro === 'sim' ? 'Módulos de telemetria (avaliamos os hidrômetros atuais)' : 'Hidrômetros com telemetria', 'no orçamento']);
    outros.forEach(function (o) { mais.push([o, 'no orçamento']); });
    mais.push(['Instalação', 'após a visita técnica']);
    h += '<ul class="mais">' + mais.map(function (m) { return '<li><span>+ ' + esc(m[0]) + '</span><b>' + esc(m[1]) + '</b></li>'; }).join('') + '</ul>';
    box.innerHTML = h;
    $('#itens').innerHTML = resumo(d).map(function (r) { return '<li><span>' + esc(r[0]) + '</span><span>' + esc(r[1]) + '</span></li>'; }).join('');
  }

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  function mensagem(d, p) {
    var e = estimativa(d), l = ['Olá! Fiz o orçamento rápido no site AquaIOT (' + p + '):', ''];
    resumo(d).forEach(function (r) { l.push('• ' + r[0] + ': ' + r[1]); });
    if (e) l.push('• Mensalidade aproximada vista no site: ' + (e.minimo ? 'a partir de ' : '') + reais(e.valor) + '/mês (' + e.medidores + ' medidores de água)');
    else if (tem('agua')) l.push('• Mensalidade: sob consulta (até ' + C.minimo + ' medidores)');
    l.push('• Hidrômetros/equipamentos e instalação: valor após a visita técnica');
    l.push('', 'Nome: ' + d.nome);
    return l.join('\n');
  }

  function ir(n) {
    etapa = n;
    $$('.etapa').forEach(function (s) { s.classList.toggle('oculto', parseInt(s.getAttribute('data-etapa'), 10) !== n); });
    $('#barra').style.width = (n / TOTAL * 100) + '%';
    $('#passo-n').textContent = n < TOTAL ? 'Passo ' + n + ' de ' + (TOTAL - 1) : 'Resumo';
    $('#voltar').style.visibility = n > 1 ? 'visible' : 'hidden';
    $('#avancar').classList.toggle('oculto', n === TOTAL);
    $('#avancar').textContent = n === TOTAL - 1 ? 'Ver resultado' : 'Continuar';
    if (n === TOTAL) { montarResultado(); registrar(); }
    erro.textContent = '';
    var topo = $('.barra').getBoundingClientRect().top + window.scrollY - 12;
    if (window.scrollY > topo) window.scrollTo({ top: topo, behavior: 'smooth' });
  }

  $('#avancar').addEventListener('click', function () {
    var m = validar(etapa);
    if (m) { erro.textContent = m; return; }
    if (etapa === 1) ev('orcamento_inicio', { servicos: st.servicos.join(',') });
    // Pula a etapa 1 quando o serviço já veio marcado? Não: a pessoa pode querer somar outros.
    ir(etapa + 1);
  });
  $('#voltar').addEventListener('click', function () { if (etapa > 1) ir(etapa - 1); });

  // Registra o pedido ao chegar no resumo. Se o cliente voltar e mudar algo, reenvia com o
  // mesmo protocolo (o servidor trata como atualização).
  function registrar() {
    var d = dados(), p = protocolo(), assin = JSON.stringify(d);
    if (assin === enviado) return;
    var fd = new FormData();
    Object.keys(d).forEach(function (k) {
      if (Array.isArray(d[k])) d[k].forEach(function (v) { fd.append(k + '[]', v); }); else fd.append(k, d[k]);
    });
    fd.append('protocolo', p); fd.append('csrf', C.csrf); fd.append('origem', document.referrer ? new URL(document.referrer).pathname : '');
    fd.append('website', form.website.value);
    var primeiro = !enviado;
    enviado = assin;
    try {
      fetch('/orcamento/enviar.php', { method: 'POST', body: fd, keepalive: true, credentials: 'same-origin' })
        .then(function (r) { if (!r.ok && r.status !== 429) enviado = false; })
        .catch(function () { enviado = false; });
    } catch (e) { enviado = false; }
    if (primeiro) ev('generate_lead', { event_category: 'conversao', event_label: 'orcamento_rapido', value: (estimativa(d) || {}).valor || 0, currency: 'BRL' });
  }

  $('#enviar').addEventListener('click', function () {
    var d = dados(), btn = this;
    var url = 'https://wa.me/' + C.wa + '?text=' + encodeURIComponent(mensagem(d, protocolo()));
    registrar(); // garante o registro se o envio ao chegar no resumo falhou
    ev('orcamento_whatsapp', { event_category: 'conversao', event_label: 'orcamento_rapido' });
    btn.disabled = true;
    setTimeout(function () { btn.disabled = false; }, 2500);
    window.location.href = url;
  });

  pintar();
  ir(1);
})();
</script>
</body>
</html>
