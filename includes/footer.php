</main>
<footer class="site-footer">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <a class="navbar-brand" href="index.php" aria-label="Joy Lifts home"><?php include __DIR__ . '/logo.php'; ?></a>
        <p class="mt-3">Lift design, manufacturing and installation in Vijayawada.</p>
        <a class="social" href="<?= e(SITE['instagram']) ?>" target="_blank" rel="noopener"><i class="bi bi-instagram" aria-hidden="true"></i> Joy Lifts on Instagram</a>
      </div>
      <div class="col-6 col-lg-2">
        <h2>Pages</h2>
        <ul class="list-unstyled"><?php foreach (NAV as $file => $label): ?><li><a href="<?= $file ?>"><?= e($label) ?></a></li><?php endforeach; ?></ul>
      </div>
      <div class="col-6 col-lg-2">
        <h2>Lifts</h2>
        <ul class="list-unstyled"><?php foreach (require __DIR__ . '/lifts.php' as $slug => $l): ?><li><a href="lift.php?type=<?= $slug ?>"><?= e($l['name']) ?></a></li><?php endforeach; ?></ul>
      </div>
      <div class="col-lg-4">
        <h2>Visit or call</h2>
        <address><?= implode('<br>', array_map('e', SITE['address'])) ?></address>
        <p><a href="tel:<?= SITE['phone_tel'] ?>"><?= e(SITE['phone']) ?></a><?php if (SITE['email']): ?><br><a href="mailto:<?= e(SITE['email']) ?>"><?= e(SITE['email']) ?></a><?php endif; ?></p>
        <p class="mb-0"><?php foreach (SITE['hours'] as $d => $h): ?><?= e($d) ?>: <?= e($h) ?><br><?php endforeach; ?></p>
      </div>
    </div>
    <p class="legal">© <?= date('Y') ?> <?= e(SITE['name']) ?></p>
  </div>
</footer>
<div class="floating-actions" aria-label="Quick contact">
  <?php if (SITE['whatsapp']): ?>
  <a class="fab-btn fab-whatsapp" href="https://wa.me/<?= e(SITE['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <span class="fab-label">WhatsApp</span>
    <i class="bi bi-whatsapp" aria-hidden="true"></i>
  </a>
  <?php endif; ?>
  <a class="fab-btn fab-call" href="tel:<?= SITE['phone_tel'] ?>" aria-label="Call <?= e(SITE['phone']) ?>">
    <span class="fab-label">Call <?= e(SITE['phone']) ?></span>
    <i class="bi bi-telephone-fill" aria-hidden="true"></i>
  </a>
</div>
<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
</body>
</html>
