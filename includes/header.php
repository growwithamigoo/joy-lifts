<?php
/* Set $title and $description before including this file. */
require_once __DIR__ . '/config.php';
$current = $current ?? basename($_SERVER['SCRIPT_NAME']);
$schema = [
    '@context' => 'https://schema.org', '@type' => 'LocalBusiness',
    'name' => SITE['name'], 'slogan' => SITE['tagline'], 'telephone' => SITE['phone_tel'],
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => SITE['address'][0] . ', ' . SITE['address'][1], 'addressLocality' => 'Vijayawada', 'addressRegion' => 'Andhra Pradesh', 'postalCode' => '520007', 'addressCountry' => 'IN'],
    'geo' => ['@type' => 'GeoCoordinates', 'latitude' => SITE['lat'], 'longitude' => SITE['lng']],
    'openingHours' => 'Mo-Sa 09:00-20:00', 'sameAs' => [SITE['instagram'], SITE['google']],
];
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta name="theme-color" content="#17181b">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..800&display=swap" rel="stylesheet">
<link href="assets/vendor/bootstrap.min.css" rel="stylesheet">
<link href="assets/vendor/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>" rel="stylesheet">
<script type="application/ld+json"><?= json_encode($schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header sticky-top">
  <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Main">
    <div class="container">
      <a class="navbar-brand" href="index.php" aria-label="Joy Lifts home"><?php include __DIR__ . '/logo.php'; ?></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <?php foreach (NAV as $file => $label): $on = $file === $current; ?>
          <li class="nav-item"><a class="nav-link<?= $on ? ' active' : '' ?>" href="<?= $file ?>"<?= $on ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
        <a class="btn btn-amber ms-lg-3" href="tel:<?= SITE['phone_tel'] ?>"><i class="bi bi-telephone-fill" aria-hidden="true"></i> <?= e(SITE['phone']) ?></a>
      </div>
    </div>
  </nav>
</header>
<main id="main">
