<?php
require_once __DIR__ . '/includes/config.php';
$title = 'Contact Us | ' . SITE_NAME; $page = 'contact';
$desc = 'Contact Young Minds Elevation Platform for membership, partnerships, volunteering or general enquiries.';
$err = ''; $ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['name'] ?? ''); $m = trim($_POST['email'] ?? ''); $s = trim($_POST['subject'] ?? ''); $b = trim($_POST['message'] ?? '');
    if (!csrf_ok() || !empty($_POST['website'])) $err = 'Invalid request. Please try again.';
    elseif ($n === '' || $s === '' || $b === '' || !filter_var($m, FILTER_VALIDATE_EMAIL)) $err = 'Please fill in all fields with a valid email.';
    else { db()->prepare('INSERT INTO messages (name, email, subject, message) VALUES (?,?,?,?)')->execute([mb_substr($n, 0, 120), mb_substr($m, 0, 150), mb_substr($s, 0, 150), mb_substr($b, 0, 5000)]); $ok = 'Thank you! Your message has been received.'; }
}
require 'includes/header.php';
page_hero('Contact Us', ct('contact_subtitle'), 'contact_banner');
$mapUrl = trim(c('map_url')); $wa = preg_replace('/\D+/', '', c('site_whatsapp'));
?>
<section><div class="wrap two" style="align-items:start"><div><h2><?= ct('contact_title') ?></h2>
<p><b>Email:</b> <a href="mailto:<?= ct('site_email') ?>"><?= ct('site_email') ?></a></p><p><b>Telephone:</b> <?= ct('site_phone') ?></p>
<?php if ($wa): ?><p><b>WhatsApp:</b> <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">Chat with us</a></p><?php endif; ?>
<p><b>Location:</b> <?= nl2br(ct('site_address')) ?></p><?php if (c('site_hours') !== ''): ?><p><b>Office hours:</b> <?= ct('site_hours') ?></p><?php endif; ?>
<?php if ($mapUrl && preg_match('#^https://(www\.google\.com/maps/embed|maps\.google\.com/)#i', $mapUrl)): ?><iframe class="map" src="<?= e($mapUrl) ?>" title="Map" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe><?php endif; ?>
<p class="quote"><?= ct('site_tagline') ?></p></div>
<form class="box" method="post" data-validate><?= csrf() ?>
<?php if ($ok): ?><div class="msg ok"><?= e($ok) ?></div><?php endif; ?><?php if ($err): ?><div class="msg err"><?= e($err) ?></div><?php endif; ?>
<label for="name">Your name</label><input id="name" name="name" required maxlength="120">
<label for="email">Email</label><input id="email" type="email" name="email" required maxlength="150">
<label for="subject">Subject</label><input id="subject" name="subject" required maxlength="150">
<label for="message">Message</label><textarea id="message" name="message" rows="5" required></textarea>
<input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true"><br><br><button class="btn" type="submit">Send Message</button></form></div></section>
<?php require 'includes/footer.php'; ?>
