<?php
/**
 * Landing — JSON-LD (fim do documento: não compete com LCP / parsing no mobile).
 * Requer: $base_url, $faq, $testimonials.
 */
?>
<!-- Schema.org (carregado após o conteúdo visível) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "name": "<?= SITE_NAME ?>",
      "url": "<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>",
      "logo": "<?= htmlspecialchars($base_url . '/image/og-image.png', ENT_QUOTES, 'UTF-8') ?>",
      "telephone": "<?= PHONE_DISPLAY ?>",
      "email": "<?= EMAIL_CONTACT ?>",
      "address": {
        "@type": "PostalAddress",
        "addressRegion": "SC",
        "addressCountry": "BR"
      },
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "<?= PHONE_DISPLAY ?>",
        "contactType": "sales",
        "availableLanguage": "Portuguese"
      },
      "sameAs": ["https://wa.me/<?= WHATSAPP_NUMBER ?>"]
    },
    {
      "@type": "SoftwareApplication",
      "name": <?= json_encode(SITE_NAME, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
      "applicationCategory": "BusinessApplication",
      "operatingSystem": "Web, iOS, Android",
      "description": <?= json_encode(SITE_DESCRIPTION, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
      "url": <?= json_encode($base_url, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
      "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "BRL",
        "description": "Sob consulta — personalizado por condomínio"
      }
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "<?= SITE_NAME ?>",
  "description": "Telemetria de água para condomínios em Santa Catarina. Monitoramento de reservatórios, controle de bombas e análise IA de faturas.",
  "url": "<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>",
  "telephone": "+<?= htmlspecialchars(WHATSAPP_NUMBER, ENT_QUOTES, 'UTF-8') ?>",
  "email": "<?= EMAIL_CONTACT ?>",
  "priceRange": "$$",
  "openingHours": "Mo-Fr 08:00-18:00",
  "areaServed": [
    {"@type": "City", "name": "Florianópolis"},
    {"@type": "City", "name": "Joinville"},
    {"@type": "City", "name": "Blumenau"},
    {"@type": "City", "name": "Balneário Camboriú"},
    {"@type": "City", "name": "Itajaí"},
    {"@type": "City", "name": "São José"},
    {"@type": "City", "name": "Palhoça"},
    {"@type": "City", "name": "Chapecó"},
    {"@type": "City", "name": "Criciúma"},
    {"@type": "State", "name": "Santa Catarina"}
  ],
  "address": {
    "@type": "PostalAddress",
    "addressRegion": "SC",
    "addressCountry": "BR"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+<?= htmlspecialchars(WHATSAPP_NUMBER, ENT_QUOTES, 'UTF-8') ?>",
    "contactType": "sales",
    "availableLanguage": "Portuguese",
    "contactOption": "TollFree"
  },
  "sameAs": ["https://wa.me/<?= WHATSAPP_NUMBER ?>"]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": <?= json_encode('AquaIOT — Sistema de Telemetria Hídrica para Condomínios', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
  "description": <?= json_encode(SITE_DESCRIPTION, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
  "brand": {"@type": "Brand", "name": <?= json_encode(SITE_NAME, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>},
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "5",
    "reviewCount": "<?= count($testimonials) ?>",
    "bestRating": "5",
    "worstRating": "1"
  },
  "review": [
    <?php foreach ($testimonials as $i => $t): ?>
    {
      "@type": "Review",
      "author": <?= json_encode(['@type' => 'Person', 'name' => (string) ($t['name'] ?? '')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
      "reviewRating": {"@type": "Rating", "ratingValue": "<?= (int) ($t['stars'] ?? 5) ?>", "bestRating": "5"},
      "reviewBody": <?= json_encode(htmlspecialchars_decode(strip_tags($t['text'] ?? ''), ENT_QUOTES | ENT_HTML5), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    }<?= $i < count($testimonials) - 1 ? ',' : '' ?>
    <?php endforeach; ?>
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    <?php foreach ($faq as $i => $item): ?>
    {
      "@type": "Question",
      "name": <?= json_encode(htmlspecialchars_decode(strip_tags($item['q']))) ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?= json_encode(htmlspecialchars_decode(strip_tags($item['a']))) ?>
      }
    }<?= $i < count($faq) - 1 ? ',' : '' ?>
    <?php endforeach; ?>
  ]
}
</script>
