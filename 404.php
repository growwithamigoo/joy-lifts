<?php
http_response_code(404);
$title = 'Page not found | Joy Lifts';
$description = 'This page could not be found.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="container"><h1>This floor doesn’t exist</h1><p class="lead">The page may have moved, or the link may be wrong.</p>
<div class="d-flex flex-wrap gap-3 mt-4"><a class="btn btn-amber btn-lg" href="index.php">Go to the home page</a><a class="btn btn-outline-white btn-lg" href="lifts.php">See our lifts</a></div></div></section>
<?php require __DIR__ . '/includes/footer.php';
