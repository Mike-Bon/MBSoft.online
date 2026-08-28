<?php
/**
 * MBSoft — SEO head tags (title, meta description, canonical, Open Graph, Twitter Card).
 * Expects $SITE (config/data.php) plus page-level vars: $page_title, $page_description, $page_path, $page_image (optional).
 */

$page_title       = $page_title       ?? ($SITE['name'] . ' — Powerful Business Software for Modern Enterprises');
$page_description = $page_description ?? 'MBSoft designs and develops custom POS systems, accounting software, HR systems, inventory management, websites, and web/mobile apps for growing businesses.';
$page_path        = $page_path        ?? '/';
$page_image       = $page_image       ?? '/assets/images/og-cover.png';
$canonical_url     = rtrim($SITE['domain'], '/') . $page_path;
$full_title        = $page_title . ' | ' . $SITE['name'];
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($full_title) ?></title>
<meta name="description" content="<?= htmlspecialchars($page_description) ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#1B1B1D">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= htmlspecialchars($SITE['name']) ?>">
<meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
<meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonical_url) ?>">
<meta property="og:image" content="<?= htmlspecialchars(rtrim($SITE['domain'], '/') . $page_image) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:type" content="image/png">
<meta property="og:locale" content="en_PH">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($page_title) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($page_description) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars(rtrim($SITE['domain'], '/') . $page_image) ?>">

<!-- Icons -->
<link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon-32.png">
<link rel="icon" type="image/png" sizes="192x192" href="/assets/images/favicon-192.png">
<link rel="apple-touch-icon" sizes="180x180" href="/assets/images/apple-touch-icon.png">

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Styles -->
<link rel="stylesheet" href="/assets/css/style.css">

<?php if (!empty($page_schema)): ?>
<script type="application/ld+json"><?= $page_schema ?></script>
<?php endif; ?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "<?= htmlspecialchars($SITE['name']) ?>",
  "url": "<?= htmlspecialchars($SITE['domain']) ?>",
  "logo": "<?= htmlspecialchars(rtrim($SITE['domain'], '/') . '/assets/images/favicon-192.png') ?>",
  "description": "Custom business software, websites, and web/mobile application development.",
  "telephone": "<?= htmlspecialchars($SITE['phone']) ?>",
  "email": "<?= htmlspecialchars($SITE['email']) ?>",
  "address": {
    "@type": "PostalAddress",
    "addressCountry": "PH"
  },
  "sameAs": [
    "<?= htmlspecialchars($SITE['facebook']) ?>",
    "<?= htmlspecialchars($SITE['instagram']) ?>"
  ]
}
</script>
