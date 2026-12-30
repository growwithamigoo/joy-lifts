<?php
$title = 'Lifts | Passenger, home, hospital, goods and capsule lifts | Joy Lifts';
$description = 'Passenger, home, hospital, goods and capsule lifts, plus made-to-measure cabins and doors from Joy Lifts, Vijayawada.';
$lifts = require 'includes/lifts.php';
require 'includes/header.php';
?>
<section class="page-head"><div class="container"><h1>Our lifts</h1><p class="lead">Start with the type closest to your building. We work out the size, doors and finish with you.</p></div></section>
<section><div class="container"><?php include 'includes/lift-cards.php'; ?><p class="mt-5 mb-0 small">Pictures show the style of each lift type and are not photos of Joy Lifts projects.</p></div></section>
<?php require 'includes/cta.php'; require 'includes/footer.php';
