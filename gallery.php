<?php
$title = 'Gallery | Joy Lifts workshop and lift designs';
$description = 'Photos from the Joy Lifts workshop in Vijayawada and design ideas for lift cabins, doors and lobbies.';
require 'includes/header.php';
$workshop = ['workshop-cnc' => 'Running the cutting machine', 'workshop-press-2' => 'At the power press', 'workshop-cutting' => 'Cutting sheet metal', 'workshop-team' => 'The team in the workshop', 'workshop-assembly' => 'Forming parts by hand'];
$ideas = ['gold' => 'Patterned gold doors', 'panel' => 'Steel button panel', 'duo' => 'Bronze door frames', 'steel' => 'Steel cabin with wood panels', 'people' => 'Curved glass car', 'btn' => 'Raised metal buttons', 'capsule' => 'Gold capsule lifts', 'lobby2' => 'Stone and wood lobby', 'open' => 'Dark stone surround'];
?>
<section class="page-head"><div class="container"><h1>Gallery</h1><p class="lead">Our workshop at work, and ideas for your own lift.</p></div></section>
<?php foreach ([['Our workshop', 'Taken at Joy Lifts in Enikepadu.', $workshop, ''], ['Design ideas', 'Finishes and styles to bring to our first conversation. These are reference pictures, not Joy Lifts projects.', $ideas, 'steel']] as [$h, $p, $set, $class]): ?>
<section class="<?= $class ?>"><div class="container">
  <div class="section-head"><h2><?= e($h) ?></h2><p class="mt-3 mb-0"><?= e($p) ?></p></div>
  <div class="row g-4"><?php $n = 0; foreach ($set as $img => $cap): $wide = $set === $workshop && $n++ > 2; ?>
    <figure class="col-sm-6 col-lg-<?= $wide ? 6 : 4 ?> mb-0"><img class="shot r-<?= $wide ? 32 : 43 ?>" src="assets/img/<?= $img ?>.webp" alt="<?= e($cap) ?>" loading="lazy" width="1600" height="1200"><figcaption><?= e($cap) ?></figcaption></figure>
  <?php endforeach; ?></div>
</div></section>
<?php endforeach; require 'includes/cta.php'; require 'includes/footer.php';
