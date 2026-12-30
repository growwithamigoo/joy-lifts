<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
require_once 'includes/config.php';
$lifts = require 'includes/lifts.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

$field = fn(string $k): string => is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
$data = ['name' => '', 'phone' => '', 'email' => '', 'lift' => '', 'message' => ''];
$errors = [];
$failed = '';
$sent = isset($_GET['sent']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $_) {
        $data[$k] = $field($k);
    }
    if (preg_match('/^[^\r\n]{2,80}$/u', $data['name']) !== 1) $errors['name'] = 'Enter your name.';
    $digits = preg_replace('/\D/', '', $data['phone']);
    if (preg_match('/^[\d\s+()\-]{10,20}$/', $data['phone']) !== 1 || strlen($digits) < 10 || strlen($digits) > 15) $errors['phone'] = 'Enter a phone number with at least 10 digits.';
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Check the email address, or leave it blank.';
    if ($data['lift'] !== '' && !isset($lifts[$data['lift']])) $errors['lift'] = 'Choose a lift from the list.';
    if (strlen($data['message']) > 6000) $errors['message'] = 'Please shorten your message.';

    if (!hash_equals($_SESSION['csrf'], $field('csrf'))) {
        $failed = 'This page was open too long. Please send the form again.';
    } elseif ($field('website') !== '') {
        // Hidden field was filled in: treat as spam and drop it quietly.
        header('Location: contact.php?sent=1#quote', true, 303);
        exit;
    } elseif (!$errors) {
        if (time() - ($_SESSION['last_sent'] ?? 0) < 30) {
            $failed = 'Your last enquiry was just sent. Please wait a moment before sending another.';
        } else {
            // The first line stops the file being read through a browser.
            $file = __DIR__ . '/storage/enquiries.php';
            $row = json_encode(['time' => date('c')] + $data, JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) . "\n";
            $head = is_file($file) ? '' : "<?php exit; ?>\n";
            $saved = @file_put_contents($file, $head . $row, FILE_APPEND | LOCK_EX) !== false;

            $mailed = false;
            if (SITE['email']) {
                $body = "Name: {$data['name']}\nPhone: {$data['phone']}\nEmail: {$data['email']}\nLift: " . ($lifts[$data['lift']]['name'] ?? 'Not sure') . "\n\n{$data['message']}\n";
                $headers = ['From' => SITE['email'], 'Content-Type' => 'text/plain; charset=UTF-8'];
                if ($data['email']) $headers['Reply-To'] = $data['email'];
                $mailed = @mail(SITE['email'], 'Website enquiry', $body, $headers);
            }
            if ($saved || $mailed) {
                $_SESSION['last_sent'] = time();
                header('Location: contact.php?sent=1#quote', true, 303);
                exit;
            }
            $failed = 'Your enquiry could not be sent. Please call ' . SITE['phone'] . ' instead.';
        }
    }
} elseif (is_string($_GET['lift'] ?? null) && isset($lifts[$_GET['lift']])) {
    $data['lift'] = $_GET['lift'];
}

$title = 'Contact Joy Lifts | Enikepadu, Vijayawada | 098853 74777';
$description = 'Call 098853 74777, visit the Joy Lifts workshop in Enikepadu, Vijayawada, or request a quote online.';
require 'includes/header.php';

$invalid = fn(string $k): string => isset($errors[$k]) ? ' is-invalid' : '';
$aria = fn(string $k): string => isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="' . $k . '-err"' : '';
$err = fn(string $k): string => isset($errors[$k]) ? '<div class="invalid-feedback" id="' . $k . '-err">' . e($errors[$k]) . '</div>' : '';
?>
<section class="page-head"><div class="container"><h1>Contact us</h1><p class="lead">Call, visit the workshop or send the details of your building.</p></div></section>
<section>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <dl class="contact-list">
          <dt>Phone</dt><dd><a class="big-phone" href="tel:<?= SITE['phone_tel'] ?>"><?= e(SITE['phone']) ?></a></dd>
          <?php if (SITE['email']): ?><dt>Email</dt><dd><a href="mailto:<?= e(SITE['email']) ?>"><?= e(SITE['email']) ?></a></dd><?php endif; ?>
          <dt>Workshop</dt><dd><?= implode('<br>', array_map('e', SITE['address'])) ?><br><a href="<?= e(SITE['google']) ?>" target="_blank" rel="noopener">Open in Google Maps</a></dd>
          <dt>Opening hours</dt><dd><?php foreach (SITE['hours'] as $d => $h): ?><?= e($d) ?>: <?= e($h) ?><br><?php endforeach; ?></dd>
        </dl>
      </div>
      <div class="col-lg-7 offset-lg-1" id="quote">
        <h2>Request a quote</h2>
        <?php if ($sent): ?>
          <div class="alert alert-success mt-4" role="status"><strong>Enquiry sent.</strong> Thank you. If it is urgent, call <a class="alert-link" href="tel:<?= SITE['phone_tel'] ?>"><?= e(SITE['phone']) ?></a>.</div>
        <?php else: ?>
        <?php if ($failed || $errors): ?><div class="alert alert-danger mt-4" role="alert"><?= e($failed ?: 'Please check the marked fields.') ?></div><?php endif; ?>
        <form method="post" action="contact.php#quote" class="row g-3 mt-2" novalidate>
          <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
          <div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
          <div class="col-md-6"><label class="form-label" for="name">Name</label><input class="form-control<?= $invalid('name') ?>" id="name" name="name" autocomplete="name" required value="<?= e($data['name']) ?>"<?= $aria('name') ?>><?= $err('name') ?></div>
          <div class="col-md-6"><label class="form-label" for="phone">Phone</label><input class="form-control<?= $invalid('phone') ?>" id="phone" name="phone" type="tel" autocomplete="tel" required value="<?= e($data['phone']) ?>"<?= $aria('phone') ?>><?= $err('phone') ?></div>
          <div class="col-md-6"><label class="form-label" for="email">Email (optional)</label><input class="form-control<?= $invalid('email') ?>" id="email" name="email" type="email" autocomplete="email" value="<?= e($data['email']) ?>"<?= $aria('email') ?>><?= $err('email') ?></div>
          <div class="col-md-6"><label class="form-label" for="lift">Type of lift</label><select class="form-select<?= $invalid('lift') ?>" id="lift" name="lift"<?= $aria('lift') ?>><option value="">Not sure yet</option><?php foreach ($lifts as $slug => $l): ?><option value="<?= $slug ?>"<?= $slug === $data['lift'] ? ' selected' : '' ?>><?= e($l['name']) ?></option><?php endforeach; ?></select><?= $err('lift') ?></div>
          <div class="col-12"><label class="form-label" for="message">About the building (optional)</label><textarea class="form-control<?= $invalid('message') ?>" id="message" name="message" rows="5" placeholder="Number of floors, location, space available"<?= $aria('message') ?>><?= e($data['message']) ?></textarea><?= $err('message') ?></div>
          <div class="col-12"><button class="btn btn-amber btn-lg" type="submit">Send enquiry</button></div>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<iframe class="map" title="Map showing Joy Lifts in Enikepadu, Vijayawada" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= SITE['lat'] ?>,<?= SITE['lng'] ?>&amp;z=16&amp;output=embed"></iframe>
<?php require 'includes/footer.php';
