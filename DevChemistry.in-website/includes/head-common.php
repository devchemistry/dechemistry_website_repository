<?php
// ==================================================
// Global <head> logic (SEO + Identity + Tracking)
// ==================================================

include_once __DIR__ . '/config.php';

// --------------------
// DEFAULT META VALUES
// --------------------
// Pages may override these BEFORE including this file

$meta_title = $meta_title ?? SITE_NAME;
$meta_description = $meta_description ?? "Dev Chemistry is an offline coaching institute for JEE, NEET, and Board preparation (Classes 9–12).";
$meta_robots = $meta_robots ?? "index,follow";

// --------------------
// CANONICAL URL
// --------------------
$canonical_url = $canonical_url ?? SITE_URL;


// --------------------
// OPEN GRAPH DEFAULTS
// --------------------
$og_title = $og_title ?? $meta_title;
$og_description = $og_description ?? $meta_description;
$og_image = $og_image ?? (SITE_URL . "/assets/images/logo.png");

// --------------------
// TWITTER DEFAULTS
// --------------------
$twitter_title = $twitter_title ?? $og_title;
$twitter_description = $twitter_description ?? $og_description;
$twitter_image = $twitter_image ?? $og_image;
?>

<!-- ================= PRIMARY META ================= -->
<title><?= htmlspecialchars($meta_title) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= htmlspecialchars($meta_description) ?>">
<meta name="robots" content="<?= htmlspecialchars($meta_robots) ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>">

<!-- Favicons -->
<link rel="icon" href="<?php echo BASE_URL; ?>/assets/favicon/favicon.ico" />
<link rel="apple-touch-icon" href="<?php echo BASE_URL; ?>/assets/favicon/apple-touch-icon.png" />
<link rel="manifest" href="<?php echo BASE_URL; ?>/assets/favicon/site.webmanifest" />

<!-- ================= OPEN GRAPH ================= -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= htmlspecialchars(SITE_NAME) ?>">
<meta property="og:title" content="<?= htmlspecialchars($og_title) ?>">
<meta property="og:description" content="<?= htmlspecialchars($og_description) ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonical_url) ?>">
<meta property="og:image" content="<?= htmlspecialchars($og_image) ?>">

<!-- ================= TWITTER ================= -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($twitter_title) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($twitter_description) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($twitter_image) ?>">


<!-- ================= ORGANIZATION + LOCAL SCHEMA ================= -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": ["EducationalOrganization", "LocalBusiness"],
  "@id": "<?= SITE_URL ?>/#organization",
  "name": "DEV CHEMISTRY",
  "url": "<?= SITE_URL ?>",
  "logo": "<?= SITE_URL ?>/assets/images/logo.png",
  "description": "Offline classroom coaching institute in Hansi, Haryana for JEE (Mains), NEET, and Board exams (Classes 9–12).",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Outside Umra Gate",
    "addressLocality": "Hansi",
    "addressRegion": "Haryana",
    "postalCode": "125033",
    "addressCountry": "IN"
  },
  "areaServed": [
    "Hansi",
    "Hisar",
    "Jind",
    "Bhiwani"
  ],
  "telephone": "+91-8427002404",
  "sameAs": [
    "https://share.google/sU2cFtGV0MYw5UZIV"
  ]
}
</script>


<?php if (!empty(GTM_CONTAINER_ID)): ?>
<!-- ================= GOOGLE TAG MANAGER (HEAD) ================= -->
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?= GTM_CONTAINER_ID ?>');
</script>
<!-- ================= END GTM ================= -->
<?php endif; ?>
