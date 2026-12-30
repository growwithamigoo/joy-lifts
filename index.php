<?php
$title = 'Joy Lifts | Lift manufacturing and installation in Vijayawada';
$description = 'Joy Lifts designs, manufactures and installs passenger, home, hospital, goods and capsule lifts in Vijayawada. Call 098853 74777.';
$lifts = require 'includes/lifts.php';
require 'includes/header.php';

$slides = [
    [
        'image'   => 'assets/img/lobby.webp',
        'alt'     => 'Two steel lift doors in a bright modern apartment lobby',
        'eyebrow' => 'Enikepadu, Vijayawada',
        'title'   => 'Lifts made in Vijayawada, fitted in your building.',
        'lead'    => 'Joy Lifts designs, manufactures and installs passenger, home, hospital, goods and capsule lifts from our own workshop.',
        'cta1'    => ['Request a quote', 'contact.php'],
        'cta2'    => ['See our lifts', 'lifts.php'],
    ],
    [
        'image'   => 'assets/img/workshop-cutting.webp',
        'alt'     => 'Steel sheet being precision-cut at the Joy Lifts workshop in Enikepadu',
        'eyebrow' => 'In-house manufacturing',
        'title'   => 'Cut, pressed and assembled in our own workshop.',
        'lead'    => 'Deal directly with the team building your cabin, doors and panels—made to measure for your shaft and building layout.',
        'cta1'    => ['About the workshop', 'about.php'],
        'cta2'    => ['Visit us in Enikepadu', 'contact.php'],
    ],
    [
        'image'   => 'assets/img/capsule.webp',
        'alt'     => 'Gold glass-sided capsule lifts travelling inside a bright atrium',
        'eyebrow' => 'Custom cabins and finishes',
        'title'   => 'From compact home lifts to glass-sided capsule lifts.',
        'lead'    => 'Choose brushed steel, wood laminate, mirror, glass or decorative door finishes tailored to match your lobby.',
        'cta1'    => ['Explore lift types', 'lifts.php'],
        'cta2'    => ['View gallery', 'gallery.php'],
    ],
    [
        'image'   => 'assets/img/open.webp',
        'alt'     => 'Modern lift doors framed in dark stone surround',
        'eyebrow' => 'One team, start to finish',
        'title'   => 'Site survey, fabrication, installation and support.',
        'lead'    => 'Four clear stages from your first measurement to final handover, backed by direct technical support from the makers.',
        'cta1'    => ['Our services', 'services.php'],
        'cta2'    => ['Call ' . SITE['phone'], 'tel:' . SITE['phone_tel']],
    ],
];

$pillars = [
    ['bi-gear-wide-connected', 'Made in our own workshop', 'Sheet metal is CNC-cut, shaped on power presses and assembled by hand at our Enikepadu workshop for consistent fit and finish.'],
    ['bi-rulers', 'Sized to your shaft', 'Whether it is a new apartment block, an independent house or a non-standard opening in an existing building, we plan around your space.'],
    ['bi-people-fill', 'Direct with the makers', 'No intermediaries. You speak straight to the people who measure your site, manufacture your parts and install your lift.'],
    ['bi-door-open-fill', 'Open workshop visits', 'Drop in Monday to Saturday during opening hours to inspect cabin designs, finishes and work in progress before deciding.'],
];

$finishes = [
    ['gold.webp', 'Patterned gold doors', 'Decorative etched and gold-toned stainless steel doors for standout lobbies and hotels.'],
    ['duo.webp', 'Bronze & steel surrounds', 'Warm metallic door frames and clean trims built to handle busy daily traffic.'],
    ['panel.webp', 'Steel button panels', 'Clear floor displays, tactile buttons and crisp stainless operating panels inside the car.'],
    ['lobby2.webp', 'Stone & wood lobbies', 'Cabin interiors in steel, wood laminate, mirrors and soft ceiling lighting to match your interior.'],
];

$buildings = [
    ['bi-building', 'Apartments & flats', 'Everyday passenger lifts sized for residents and peak traffic.', 'passenger-lifts'],
    ['bi-house-door', 'Independent houses & villas', 'Compact home lifts that make every floor easy for all ages.', 'home-lifts'],
    ['bi-hospital', 'Hospitals & clinics', 'Deep, wide cars built for beds, stretchers and accompanying staff.', 'hospital-lifts'],
    ['bi-briefcase', 'Offices & showrooms', 'Quiet, smartly finished lifts that suit commercial lobbies.', 'passenger-lifts'],
    ['bi-stars', 'Hotels & function halls', 'Glass-sided capsule lifts and decorative doors that elevate the space.', 'capsule-lifts'],
    ['bi-box-seam', 'Warehouses & factories', 'Heavy-duty goods platforms rated for trolleys, stock and machinery.', 'goods-lifts'],
];

$faq = [
    'What do you need to give me a price?' => 'The type of building, the number of floors, the space available for the lift and who or what it will carry. Drawings or photos help, but you can start without them.',
    'Can a lift be added to a building that is already in use?' => 'Often, yes. It depends on the space available and the structure, so a site visit is the best way to find out.',
    'Can I see designs before I order?' => 'Yes. Visit the workshop in Enikepadu during opening hours to look at designs and discuss finishes and prices.',
    'How long will it take?' => 'It depends on the lift type, the number of floors and how ready the site is. We will give you a schedule along with your quote.',
];
?>

<section class="hero-slider p-0" aria-label="Featured highlights">
  <div id="heroSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000">
    <div class="carousel-inner">
      <?php foreach ($slides as $i => $s): ?>
      <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
        <img class="hero-bg" src="<?= e($s['image']) ?>" alt="<?= e($s['alt']) ?>" width="1600" height="900"<?= $i === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?>>
        <div class="hero-overlay" aria-hidden="true"></div>
        <div class="container hero-content">
          <div class="hero-copy">
            <span class="hero-eyebrow"><?= e($s['eyebrow']) ?></span>
            <?php if ($i === 0): ?>
            <h1 class="hero-title"><?= e($s['title']) ?></h1>
            <?php else: ?>
            <h2 class="hero-title"><?= e($s['title']) ?></h2>
            <?php endif; ?>
            <p class="lead mt-4"><?= e($s['lead']) ?></p>
            <div class="d-flex flex-wrap gap-3 mt-4">
              <a class="btn btn-amber btn-lg" href="<?= e($s['cta1'][1]) ?>"><?= e($s['cta1'][0]) ?></a>
              <a class="btn btn-outline-white btn-lg" href="<?= e($s['cta2'][1]) ?>"><?= e($s['cta2'][0]) ?></a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <button class="hero-side-arrow prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev" aria-label="Previous slide"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>
    <button class="hero-side-arrow next" type="button" data-bs-target="#heroSlider" data-bs-slide="next" aria-label="Next slide"><i class="bi bi-chevron-right" aria-hidden="true"></i></button>

    <div class="hero-bar">
      <div class="container">
        <div class="hero-bar-inner">
          <div class="hero-dots" role="tablist" aria-label="Slide navigation">
            <?php foreach ($slides as $i => $s): ?>
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i + 1 ?>: <?= e($s['eyebrow']) ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>></button>
            <?php endforeach; ?>
          </div>
          <div class="hero-nav">
            <span class="hero-count" aria-live="polite"><span data-slide-current>01</span> / 0<?= count($slides) ?></span>
            <button class="hero-arrow" type="button" data-bs-target="#heroSlider" data-bs-slide="prev" aria-label="Previous slide"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
            <button class="hero-arrow" type="button" data-bs-target="#heroSlider" data-bs-slide="next" aria-label="Next slide"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="trust-strip">
  <div class="container">
    <div class="row g-3 g-lg-4">
      <div class="col-6 col-lg-3">
        <div class="trust-item">
          <div class="trust-icon"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></div>
          <div><strong>Own workshop</strong><span>Enikepadu, Vijayawada</span></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="trust-item">
          <div class="trust-icon"><i class="bi bi-star-fill" aria-hidden="true"></i></div>
          <div><strong><?= SITE['rating'] ?> on Google</strong><a href="<?= e(SITE['google']) ?>" target="_blank" rel="noopener"><?= SITE['rating_count'] ?> customer reviews</a></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="trust-item">
          <div class="trust-icon"><i class="bi bi-tools" aria-hidden="true"></i></div>
          <div><strong>End-to-end team</strong><span>Design, manufacture &amp; fit</span></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="trust-item">
          <div class="trust-icon"><i class="bi bi-clock-fill" aria-hidden="true"></i></div>
          <div><strong>Mon – Sat</strong><span>9 AM – 8 PM</span></div>
        </div>
      </div>
    </div>
  </div>
</div>

<section>
  <div class="container">
    <div class="row section-head align-items-end g-3">
      <div class="col-lg-7"><span class="eyebrow">Our lift range</span><h2>A lift for every kind of building</h2></div>
      <div class="col-lg-5"><p class="mb-0">Each one is planned around your shaft, your floors and the people or goods it will carry.</p></div>
    </div>
    <?php include 'includes/lift-cards.php'; ?>
  </div>
</section>

<section class="steel">
  <div class="container">
    <div class="row section-head align-items-end g-3">
      <div class="col-lg-7"><span class="eyebrow">Why Joy Lifts</span><h2>Built locally, fitted by the people who made it</h2></div>
      <div class="col-lg-5"><p class="mb-0">Practical engineering, honest pricing and an open workshop door in Vijayawada.</p></div>
    </div>
    <div class="row g-4">
      <?php foreach ($pillars as [$icon, $heading, $text]): ?>
      <div class="col-md-6 col-lg-3">
        <div class="pillar-card">
          <div class="pillar-icon"><i class="bi <?= $icon ?>" aria-hidden="true"></i></div>
          <h3><?= e($heading) ?></h3>
          <p><?= e($text) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="row section-head align-items-end g-3">
      <div class="col-lg-8"><span class="eyebrow">Cabins &amp; finishes</span><h2>Details tailored to your lobby and interior</h2></div>
      <div class="col-lg-4 text-lg-end"><a class="btn btn-outline-ink" href="gallery.php">Browse full gallery</a></div>
    </div>
    <div class="row g-4">
      <?php foreach ($finishes as [$img, $heading, $text]): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="finish-card">
          <div class="pic"><img class="shot r-43" src="assets/img/<?= e($img) ?>" alt="<?= e($heading) ?>" loading="lazy" width="1600" height="1200"></div>
          <h3><?= e($heading) ?></h3>
          <p><?= e($text) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="steel">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6"><img class="shot r-43" src="assets/img/workshop-cnc.webp" alt="Joy Lifts team member running a computer-controlled cutting machine" loading="lazy" width="1600" height="1200"></div>
      <div class="col-lg-6">
        <span class="eyebrow">Our Enikepadu workshop</span>
        <h2>We make the parts ourselves</h2>
        <p class="lead mt-3">Our workshop cuts, presses and assembles metal lift parts on site.</p>
        <p>That means you deal with the people who make your lift as well as fit it. You can visit, look at designs and see work in progress before you decide.</p>
        <ul class="ticks mt-3 mb-4">
          <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Computer-controlled sheet cutting for clean edges and custom patterns</span></li>
          <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Power-pressed and hand-assembled cabins, frames and landing doors</span></li>
          <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Custom dimensions for tight or non-standard building shafts</span></li>
        </ul>
        <a class="btn btn-ink" href="about.php">About the workshop</a>
      </div>
    </div>
    <div class="row g-4 mt-4 pt-2">
      <figure class="col-md-4 mb-0"><img class="shot r-32" src="assets/img/workshop-press.webp" alt="Joy Lifts team member working at a power press" loading="lazy" width="1200" height="1000"><figcaption>Shaping steel panels on the power press</figcaption></figure>
      <figure class="col-md-4 mb-0"><img class="shot r-32" src="assets/img/workshop-assembly.webp" alt="Two team members forming lift parts on a hand press" loading="lazy" width="1200" height="1000"><figcaption>Forming and assembling parts by hand</figcaption></figure>
      <figure class="col-md-4 mb-0"><img class="shot r-32" src="assets/img/workshop-team.webp" alt="Joy Lifts team members standing beside finished metal parts" loading="lazy" width="1200" height="1000"><figcaption>Our team with finished metal components</figcaption></figure>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="row section-head align-items-end g-3">
      <div class="col-lg-7"><span class="eyebrow">Services</span><h2>One team for design, manufacturing and fitting</h2></div>
      <div class="col-lg-5 text-lg-end"><a class="btn btn-outline-ink" href="services.php">See all services</a></div>
    </div>
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="service-card">
          <div class="pic"><span class="service-num">01</span><img class="shot r-43" src="assets/img/lobby2.webp" alt="Stone and wood lift lobby with soft lighting" loading="lazy" width="1600" height="1200"></div>
          <div class="service-body">
            <h3>Site survey &amp; lift design</h3>
            <p>We measure your building shaft and help you pick the right car size, door opening, cabin panels, buttons and lighting for your budget.</p>
            <a class="service-link" href="services.php">Learn more <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="service-card">
          <div class="pic"><span class="service-num">02</span><img class="shot r-43" src="assets/img/workshop-cutting.webp" alt="Steel sheet being cut at the Joy Lifts workshop" loading="lazy" width="1600" height="900"></div>
          <div class="service-body">
            <h3>In-house manufacturing</h3>
            <p>Metal cabins, frames and doors are cut, pressed and assembled at our Enikepadu facility, keeping quality tight and handling custom sizes smoothly.</p>
            <a class="service-link" href="about.php">Tour the workshop <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="service-card">
          <div class="pic"><span class="service-num">03</span><img class="shot r-43" src="assets/img/atrium.webp" alt="View up a glass-roofed lift shaft with steel guide rails" loading="lazy" width="1600" height="1280"></div>
          <div class="service-body">
            <h3>Installation &amp; support</h3>
            <p>Our technicians install, align and test every lift on site, walk you through operation at handover and stay on call for technical support.</p>
            <a class="service-link" href="contact.php">Request a site visit <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="steel">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5"><span class="eyebrow">How it works</span><h2>From first call to first ride</h2><p class="mt-3">Four stages, with one team from start to finish.</p></div>
      <div class="col-lg-7">
        <ol class="steps">
          <li><h3>Talk and measure</h3><p>We discuss how the lift will be used and take measurements at the site.</p></li>
          <li><h3>Design and quote</h3><p>You choose the size, doors and cabin finish, then get a price for that design.</p></li>
          <li><h3>Manufacture</h3><p>Parts are cut, formed and assembled at our Enikepadu workshop.</p></li>
          <li><h3>Install and hand over</h3><p>We fit and test the lift, then show you how to use it.</p></li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="row section-head align-items-end g-3">
      <div class="col-lg-7"><span class="eyebrow">Buildings we serve</span><h2>Lifts planned around how your building runs</h2></div>
      <div class="col-lg-5"><p class="mb-0">Residential, medical, hospitality or industrial—pick a building type to see the lift that fits.</p></div>
    </div>
    <div class="row g-4">
      <?php foreach ($buildings as [$icon, $heading, $text, $slug]): ?>
      <div class="col-md-6 col-lg-4">
        <a class="building-tile" href="lift.php?type=<?= e($slug) ?>">
          <div class="building-icon"><i class="bi <?= $icon ?>" aria-hidden="true"></i></div>
          <div>
            <h3><?= e($heading) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></h3>
            <p><?= e($text) ?></p>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="review">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <div class="stars" role="img" aria-label="Rated <?= SITE['rating'] ?> out of 5">★★★★★</div>
        <blockquote>“Best quality in affordable prices”</blockquote>
        <p class="mb-0">Rajamouli Jorige, Google review</p>
      </div>
      <div class="col-lg-4 text-lg-end"><a class="btn btn-outline-white btn-lg" href="<?= e(SITE['google']) ?>" target="_blank" rel="noopener">Read reviews on Google</a></div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-7">
        <span class="eyebrow">Common questions</span>
        <h2 class="mb-4">Answers before you call</h2>
        <div class="accordion" id="homeFaq">
          <?php $n = 0; foreach ($faq as $q => $a): $n++; ?>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button<?= $n > 1 ? ' collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#hq<?= $n ?>" aria-expanded="<?= $n > 1 ? 'false' : 'true' ?>" aria-controls="hq<?= $n ?>"><?= e($q) ?></button>
            </h3>
            <div id="hq<?= $n ?>" class="accordion-collapse collapse<?= $n > 1 ? '' : ' show' ?>" data-bs-parent="#homeFaq">
              <div class="accordion-body"><?= e($a) ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="visit-card">
          <span class="hero-eyebrow mb-2">Visit our workshop</span>
          <h3>See our work in Enikepadu</h3>
          <p class="mb-3">Come by during opening hours to look at cabin samples, check finishes and talk through your building plans.</p>
          <address><?= implode('<br>', array_map('e', SITE['address'])) ?></address>
          <ul class="visit-meta">
            <li><i class="bi bi-telephone-fill" aria-hidden="true"></i><span><a href="tel:<?= SITE['phone_tel'] ?>"><?= e(SITE['phone']) ?></a></span></li>
            <li><i class="bi bi-clock-fill" aria-hidden="true"></i><span>Monday to Saturday: 9 AM – 8 PM (Sunday closed)</span></li>
          </ul>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-amber" href="contact.php">Get a free quote</a>
            <a class="btn btn-outline-white" href="<?= e(SITE['google']) ?>" target="_blank" rel="noopener">Directions on Google</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require 'includes/cta.php'; require 'includes/footer.php';
