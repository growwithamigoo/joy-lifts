<?php
$lifts = require 'includes/lifts.php';
$type = is_string($_GET['type'] ?? null) ? $_GET['type'] : '';
if (!isset($lifts[$type])) {
    require '404.php';
    exit;
}
$lift = $lifts[$type];
$title = $lift['name'] . ' in Vijayawada | Joy Lifts';
$description = $lift['short'] . ' Designed, made and installed by Joy Lifts, Vijayawada.';
$current = 'lifts.php';
require 'includes/header.php';
?>
<section class="page-head"><div class="container">
  <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="lifts.php">Lifts</a></li><li class="breadcrumb-item active" aria-current="page"><?= e($lift['name']) ?></li></ol></nav>
  <h1><?= e($lift['name']) ?></h1><p class="lead"><?= e($lift['short']) ?></p>
</div></section>
<section>
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-7"><figure class="mb-0"><img class="shot r-32" src="assets/img/<?= e($lift['image']) ?>" alt="<?= e($lift['alt']) ?>" width="1600" height="1067"><figcaption>Style reference, not a Joy Lifts project photo</figcaption></figure></div>
      <div class="col-lg-5">
        <p class="lead"><?= e($lift['intro']) ?></p>
        <h2 class="h3 mt-4">Well suited to</h2>
        <ul class="ticks"><?php foreach ($lift['suits'] as $s): ?><li><i class="bi bi-check-lg" aria-hidden="true"></i><?= e($s) ?></li><?php endforeach; ?></ul>
        <a class="btn btn-amber btn-lg mt-4" href="contact.php?lift=<?= e($type) ?>">Get a quote for this</a>
      </div>
    </div>
  </div>
</section>
<section class="steel">
  <div class="container"><div class="row g-5">
    <div class="col-lg-5"><h2>What we decide with you</h2></div>
    <div class="col-lg-7 rows"><?php foreach ($lift['choices'] as $k => $v): ?><div><h3><?= e($k) ?></h3><p><?= e($v) ?></p></div><?php endforeach; ?></div>
  </div></div>
</section>
<section><div class="container"><h2 class="section-head">Other lifts</h2><?php $skip = $type; include 'includes/lift-cards.php'; ?></div></section>
<?php require 'includes/cta.php'; require 'includes/footer.php';
