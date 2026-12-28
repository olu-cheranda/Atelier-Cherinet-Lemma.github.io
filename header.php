<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

$current   = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'Home';
$siteName  = setting($pdo, 'site_name');
$desc      = $pageDesc ?? setting($pdo, 'intro');
$fullTitle = $pageTitle === 'Home' ? $siteName . ' | ' . setting($pdo, 'tagline') : $pageTitle . ' | ' . $siteName;
$canonical = $canonical ?? ($current === 'index.php' ? url() : url($current));
$ogImage   = url($pageImage ?? setting($pdo, 'hero_image'));
$schemaSocialLinks = array_filter([
    setting($pdo, 'instagram'),
    setting($pdo, 'behance'),
    setting($pdo, 'linkedin'),
    setting($pdo, 'tiktok'),
]);
$schemaSocialLinks = array_merge($schemaSocialLinks, array_column(setting_links($pdo, 'social_links'), 'url'));
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => $siteName,
    'description' => $desc,
    'url' => url(),
    'email' => setting($pdo, 'email'),
    'telephone' => setting($pdo, 'phone'),
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => setting($pdo, 'location'),
    ],
    'areaServed' => 'Worldwide',
    'sameAs' => array_values(array_filter($schemaSocialLinks)),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($fullTitle) ?></title>
  <meta name="description" content="<?= e($desc) ?>">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta name="robots" content="<?= !empty($noindex) ? 'noindex, nofollow' : 'index, follow' ?>">
  <meta name="theme-color" content="#25585a">
  <link rel="sitemap" type="application/xml" href="<?= e(url('sitemap.php')) ?>">
  <link rel="icon" type="image/svg+xml" href="<?= url('assets/images/favicon.svg') ?>">

  <!-- Social sharing (WhatsApp, Facebook, LinkedIn, Telegram) -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($siteName) ?>">
  <meta property="og:title" content="<?= e($fullTitle) ?>">
  <meta property="og:description" content="<?= e($desc) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta property="og:image:alt" content="<?= e($fullTitle) ?>">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($fullTitle) ?>">
  <meta name="twitter:description" content="<?= e($desc) ?>">
  <meta name="twitter:image" content="<?= e($ogImage) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
  <script type="application/ld+json"><?= json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body>

<a class="skip-link" href="#main-content">Skip to main content</a>

<header class="site-header" id="header">
  <a class="logo" href="<?= url('index.php') ?>">
    <strong>ATELIER</strong> <span>CHERINET LEMA</span>
  </a>

  <button class="menu-btn" id="menuBtn" aria-label="Open menu" aria-expanded="false" aria-controls="nav">
    <span></span><span></span>
  </button>

  <nav class="nav" id="nav" aria-label="Primary navigation">
    <a href="<?= url('index.php') ?>" class="<?= $current=='index.php' ? 'active':'' ?>"<?= $current=='index.php' ? ' aria-current="page"' : '' ?>>Home</a>
    <a href="<?= url('about.php') ?>" class="<?= $current=='about.php' ? 'active':'' ?>"<?= $current=='about.php' ? ' aria-current="page"' : '' ?>>About</a>
    <a href="<?= url('projects.php') ?>" class="<?= in_array($current,['projects.php','project-details.php']) ? 'active':'' ?>"<?= in_array($current,['projects.php','project-details.php']) ? ' aria-current="page"' : '' ?>>Projects</a>
    <a href="<?= url('services.php') ?>" class="<?= $current=='services.php' ? 'active':'' ?>"<?= $current=='services.php' ? ' aria-current="page"' : '' ?>>Services</a>
    <a href="<?= url('contact.php') ?>" class="<?= $current=='contact.php' ? 'active':'' ?>"<?= $current=='contact.php' ? ' aria-current="page"' : '' ?>>Contact</a>
  </nav>
</header>

<main id="main-content" tabindex="-1">