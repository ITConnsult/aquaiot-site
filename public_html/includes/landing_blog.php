<?php
/**
 * Landing — "Do blog": os 3 artigos mais recentes (links internos da home para o blog).
 * Requer: section_badge(); aquaiot_blog_cover() (site_sitemap.php).
 */
require_once __DIR__ . '/blog_artigos.php';
require_once __DIR__ . '/site_sitemap.php';
$blogHome = array_slice(aquaiot_blog_artigos(), 0, 3);
if ($blogHome === []) {
    return;
}
?>
<!-- ══════════════════════ DO BLOG ══════════════════════ -->
<section id="blog" class="py-28" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 reveal">
      <?= section_badge('Blog') ?>
      <h2 class="syne font-extrabold" style="font-size:clamp(1.8rem,4vw,3rem);">
        Conteúdo para <span style="color:var(--cyan);">síndicos e administradoras</span>
      </h2>
      <p class="mt-4 mx-auto" style="color:var(--gray);max-width:640px;">Guias práticos sobre consumo de água, vazamentos, reservatórios e rateio no condomínio.</p>
    </div>

    <div class="grid md:grid-cols-3 gap-6 reveal">
      <?php foreach ($blogHome as $a): $capa = aquaiot_blog_cover($a['slug']); ?>
      <a href="/blog/<?= htmlspecialchars($a['slug'], ENT_QUOTES, 'UTF-8') ?>/" data-track="home_blog_card"
         style="display:flex;flex-direction:column;border-radius:18px;overflow:hidden;background:var(--navy-mid);border:1px solid rgba(0,212,255,.12);text-decoration:none;transition:border-color .2s,transform .2s;"
         onmouseover="this.style.borderColor='rgba(0,212,255,.4)';this.style.transform='translateY(-3px)'" onmouseout="this.style.borderColor='rgba(0,212,255,.12)';this.style.transform='none'">
        <?php if ($capa): ?>
        <img src="<?= htmlspecialchars($capa['path'], ENT_QUOTES, 'UTF-8') ?>" width="1200" height="675" loading="lazy" decoding="async"
             alt="<?= htmlspecialchars($a['title'], ENT_QUOTES, 'UTF-8') ?>" style="width:100%;height:auto;aspect-ratio:16/9;object-fit:cover;display:block;">
        <?php else: ?>
        <div style="aspect-ratio:16/9;display:flex;align-items:center;justify-content:center;font-size:3rem;background:linear-gradient(135deg,rgba(0,212,255,.12),rgba(26,92,173,.18));"><?= htmlspecialchars($a['emoji'] ?? '💧', ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <div style="padding:20px 22px 22px;display:flex;flex-direction:column;gap:8px;flex:1;">
          <p style="font-size:.75rem;color:var(--gray);margin:0;"><?= htmlspecialchars($a['date_fmt'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($a['readtime'], ENT_QUOTES, 'UTF-8') ?> de leitura</p>
          <h3 style="font-weight:700;font-size:1.02rem;line-height:1.35;color:#fff;margin:0;"><?= htmlspecialchars($a['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p style="font-size:.88rem;line-height:1.55;color:var(--gray);margin:0;"><?= htmlspecialchars($a['desc'], ENT_QUOTES, 'UTF-8') ?></p>
          <span style="margin-top:auto;padding-top:8px;font-size:.85rem;font-weight:700;color:var(--cyan);">Ler artigo →</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

    <div class="text-center" style="margin-top:44px;">
      <a href="/blog/" class="btn-outline" data-track="home_blog_todos">Ver todos os artigos</a>
    </div>
  </div>
</section>
