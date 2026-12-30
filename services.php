<?php
$title = 'Services | Lift design, manufacturing and installation | Joy Lifts';
$description = 'Lift design, manufacturing, installation and technical support from Joy Lifts in Vijayawada.';
require 'includes/header.php';
$faq = [
    'What do you need to give me a price?' => 'The type of building, the number of floors, the space available for the lift and who or what it will carry. Drawings or photos help, but you can start without them.',
    'Can a lift be added to a building that is already in use?' => 'Often, yes. It depends on the space available and the structure, so a site visit is the best way to find out.',
    'Can I see designs before I order?' => 'Yes. Visit the workshop in Enikepadu during opening hours to look at designs and discuss finishes and prices.',
    'How long will it take?' => 'It depends on the lift type, the number of floors and how ready the site is. We will give you a schedule along with your quote.',
];
?>
<section class="page-head"><div class="container"><h1>One team for the whole job</h1><p class="lead">Design, manufacturing and installation, handled by Joy Lifts from start to finish.</p></div></section>
<section>
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6"><img class="shot r-43" src="assets/img/lobby2.webp" alt="Stone and wood lift lobby with soft lighting" width="1600" height="1200"></div>
      <div class="col-lg-6"><h2>Lift design</h2><p class="lead mt-3">We measure the site and plan a lift that fits it.</p><p>You choose the car size, door type, panels, lighting and buttons. We tell you what works in the space and what affects the price.</p></div>
    </div>
    <div class="row g-5 align-items-center mt-lg-5">
      <div class="col-lg-6 order-lg-2"><img class="shot r-43" src="assets/img/workshop-cutting.webp" alt="Steel sheet being cut at the Joy Lifts workshop" loading="lazy" width="1600" height="900"></div>
      <div class="col-lg-6"><h2>Manufacturing</h2><p class="lead mt-3">Metal parts are cut, pressed and assembled at our workshop.</p><p>Making parts ourselves gives us control over fit and finish, and room to handle sizes that are out of the ordinary.</p></div>
    </div>
    <div class="row g-5 align-items-center mt-lg-5">
      <div class="col-lg-6"><img class="shot r-43" src="assets/img/atrium.webp" alt="View up a glass-roofed lift shaft with steel guide rails" loading="lazy" width="1600" height="1280"></div>
      <div class="col-lg-6"><h2>Installation and support</h2><p class="lead mt-3">We fit the lift, test it and show you how it works.</p><p>If you have a technical question afterwards, call us and speak to someone who knows the equipment.</p><a class="btn btn-ink mt-2" href="tel:<?= SITE['phone_tel'] ?>">Call <?= e(SITE['phone']) ?></a></div>
    </div>
  </div>
</section>
<section class="steel">
  <div class="container"><div class="row g-5">
    <div class="col-lg-4"><h2>Common questions</h2></div>
    <div class="col-lg-8"><div class="accordion" id="faq">
      <?php $i = 0; foreach ($faq as $q => $a): $i++; ?>
      <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button<?= $i > 1 ? ' collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#q<?= $i ?>" aria-expanded="<?= $i > 1 ? 'false' : 'true' ?>" aria-controls="q<?= $i ?>"><?= e($q) ?></button></h3>
        <div id="q<?= $i ?>" class="accordion-collapse collapse<?= $i > 1 ? '' : ' show' ?>" data-bs-parent="#faq"><div class="accordion-body"><?= e($a) ?></div></div></div>
      <?php endforeach; ?>
    </div></div>
  </div></div>
</section>
<?php require 'includes/cta.php'; require 'includes/footer.php';
