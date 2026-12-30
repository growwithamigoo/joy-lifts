<?php /* Grid of lift types. Set $skip to a slug to leave one out. */ ?>
<div class="row g-4 gy-5">
  <?php foreach ($lifts as $slug => $l): if ($slug === ($skip ?? '')) continue; ?>
  <div class="col-md-6 col-lg-4">
    <a class="lift-card" href="lift.php?type=<?= $slug ?>">
      <div class="pic"><img class="shot r-43" src="assets/img/<?= e($l['image']) ?>" alt="<?= e($l['alt']) ?>" loading="lazy" width="1600" height="1200"></div>
      <h3><?= e($l['name']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></h3>
      <p><?= e($l['short']) ?></p>
    </a>
  </div>
  <?php endforeach; ?>
</div>
