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
      "@id": "<?= htmlspecialchars($base_url . '/#empresa', ENT_QUOTES, 'UTF-8') ?>",
      "name": "<?= SITE_NAME ?>",
      "legalName": <?= json_encode(COMPANY_LEGAL_NAME, JSON_UNESCAPED_UNICODE) ?>,
      "taxID": "<?= COMPANY_CNPJ ?>",
      "url": "<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>",
      "logo": "<?= htmlspecialchars($base_url . '/image/og-image.png', ENT_QUOTES, 'UTF-8') ?>",
      "telephone": "<?= PHONE_DISPLAY ?>",
      "email": "<?= EMAIL_CONTACT ?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": <?= json_encode(COMPANY_STREET . ' - ' . COMPANY_DISTRICT, JSON_UNESCAPED_UNICODE) ?>,
        "addressLocality": <?= json_encode(COMPANY_LOCALITY, JSON_UNESCAPED_UNICODE) ?>,
        "addressRegion": "<?= COMPANY_REGION ?>",
        "postalCode": "<?= COMPANY_ZIP ?>",
        "addressCountry": "BR"
      },
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "<?= PHONE_DISPLAY ?>",
        "contactType": "sales",
        "availableLanguage": "Portuguese"
      },
      "sameAs": <?= json_encode(aquaiot_same_as(), JSON_UNESCAPED_SLASHES) ?>
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "@id": "<?= htmlspecialchars($base_url . '/#empresa', ENT_QUOTES, 'UTF-8') ?>",
  "name": "<?= SITE_NAME ?>",
  "description": "Telemetria de água para condomínios: monitoramento de reservatórios e bombas, individualização do consumo por apartamento e análise da conta de água com IA.",
  "url": "<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>",
  "telephone": "+<?= htmlspecialchars(WHATSAPP_NUMBER, ENT_QUOTES, 'UTF-8') ?>",
  "email": "<?= EMAIL_CONTACT ?>",
  "image": "<?= htmlspecialchars($base_url . '/image/og-image.png', ENT_QUOTES, 'UTF-8') ?>",
  "priceRange": "$$",
  "openingHours": "Mo-Fr 08:00-18:00",
  "areaServed": {"@type": "Country", "name": "Brasil"},
  "address": {
    "@type": "PostalAddress",
    "streetAddress": <?= json_encode(COMPANY_STREET . ' - ' . COMPANY_DISTRICT, JSON_UNESCAPED_UNICODE) ?>,
    "addressLocality": <?= json_encode(COMPANY_LOCALITY, JSON_UNESCAPED_UNICODE) ?>,
    "addressRegion": "<?= COMPANY_REGION ?>",
    "postalCode": "<?= COMPANY_ZIP ?>",
    "addressCountry": "BR"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+<?= htmlspecialchars(WHATSAPP_NUMBER, ENT_QUOTES, 'UTF-8') ?>",
    "contactType": "sales",
    "availableLanguage": "Portuguese"
  },
  "sameAs": <?= json_encode(aquaiot_same_as(), JSON_UNESCAPED_SLASHES) ?>
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": <?= json_encode('Telemetria de água para condomínios', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
  "serviceType": "Individualização de água e monitoramento de reservatórios e bombas",
  "description": <?= json_encode(SITE_DESCRIPTION, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
  "provider": {"@type": "LocalBusiness", "@id": <?= json_encode($base_url . '/#empresa', JSON_UNESCAPED_SLASHES) ?>, "name": <?= json_encode(SITE_NAME, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>, "url": <?= json_encode($base_url, JSON_UNESCAPED_SLASHES) ?>},
  "areaServed": {"@type": "Country", "name": "Brasil"},
  "url": <?= json_encode($base_url . '/solucoes/', JSON_UNESCAPED_SLASHES) ?>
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
