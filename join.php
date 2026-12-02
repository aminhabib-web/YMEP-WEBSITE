<?php
require_once __DIR__ . '/includes/config.php';
// BUSINESS FEATURE: Membership / Volunteer registration (public form -> MySQL via prepared statements)
$title = 'Join Us | Become a Member or Volunteer | ' . SITE_NAME; $page = 'join';
$desc = 'Register as a member, volunteer or mentor with Young Minds Elevation Platform and join a youth programme in Uganda.';
$progs = db()->query('SELECT id, title FROM programmes WHERE is_visible = 1 ORDER BY sort_order, id')->fetchAll();
$err = ''; $ok = ''; $v = ['full_name' => '', 'email' => '', 'phone' => '', 'district' => '', 'member_type' => 'Member', 'programme_id' => (string)(int)($_GET['programme'] ?? ''), 'message' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    $ids = array_column($progs, 'id');
    if (!csrf_ok() || !empty($_POST['website'])) $err = 'Invalid request. Please try again.';
    elseif ($v['full_name'] === '' || !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err = 'Please enter your full name and a valid email.';
    elseif (!in_array($v['member_type'], ['Member', 'Volunteer', 'Mentor'], true) || !in_array((int)$v['programme_id'], $ids, true)) $err = 'Please choose a valid type and programme.';
    elseif ($v['phone'] !== '' && !preg_match('/^[+0-9 ]{9,15}$/', $v['phone'])) $err = 'Please enter a valid phone number.';
    else {
        try {
            db()->prepare('INSERT INTO members (full_name, email, phone, district, member_type, programme_id, message) VALUES (?,?,?,?,?,?,?)')
                ->execute([$v['full_name'], $v['email'], $v['phone'] ?: null, $v['district'] ?: null, $v['member_type'], (int)$v['programme_id'], $v['message']]);
            $ok = 'Welcome to YMEP, ' . $v['full_name'] . '! Your registration is pending approval and we will contact you soon.';
            $v = array_map(fn($x) => '', $v); $v['member_type'] = 'Member';
        } catch (PDOException $ex) { $err = $ex->getCode() === '23000' ? 'This email is already registered.' : 'Something went wrong. Please try again.'; }
    }
}
require 'includes/header.php';
?>
<?php page_hero('Join ' . ct('site_name'), ct('join_subtitle'), 'join_banner'); ?>
<section><div class="wrap two" style="align-items:start"><div><?= img(c('join_image'), 'Join ' . c('site_name'), 'photo') ?><h2><?= ct('join_why_title') ?></h2><ul class="tick"><?php foreach (clines('join_why_text') as $li): ?><li><?= e($li) ?></li><?php endforeach; ?></ul></div>
<form class="box" method="post" data-validate><?= csrf() ?>
<?php if ($ok): ?><div class="msg ok"><?= e($ok) ?></div><?php endif; ?><?php if ($err): ?><div class="msg err"><?= e($err) ?></div><?php endif; ?>
<label for="full_name">Full name *</label><input id="full_name" name="full_name" required maxlength="120" value="<?= e($v['full_name']) ?>">
<label for="email">Email *</label><input id="email" type="email" name="email" required maxlength="150" value="<?= e($v['email']) ?>">
<label for="phone">Phone</label><input id="phone" name="phone" maxlength="20" value="<?= e($v['phone']) ?>">
<label for="district">District</label><input id="district" name="district" maxlength="80" value="<?= e($v['district']) ?>">
<label for="member_type">I want to join as *</label><select id="member_type" name="member_type"><?php foreach (['Member', 'Volunteer', 'Mentor'] as $t): ?><option <?= $v['member_type'] === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?></select>
<label for="programme_id">Programme of interest *</label><select id="programme_id" name="programme_id" required><option value="">-- choose --</option><?php foreach ($progs as $p): ?><option value="<?= (int)$p['id'] ?>" <?= (string)$v['programme_id'] === (string)$p['id'] ? 'selected' : '' ?>><?= e($p['title']) ?></option><?php endforeach; ?></select>
<label for="message">Tell us about yourself</label><textarea id="message" name="message" rows="4"><?= e($v['message']) ?></textarea>
<input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true"><br><br><button class="btn" type="submit">Submit Registration</button></form></div></section>
<?php require 'includes/footer.php'; ?>
