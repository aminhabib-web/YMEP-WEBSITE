<?php
// ONE-TIME SETUP: creates the first admin (no default username/password is shipped). DELETE THIS FILE AFTER USE.
require_once __DIR__ . '/../includes/config.php';
$count = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn(); $msg = ''; $bad = false;
if ($count === 0 && $_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_.-]{5,50}$/', $u) || strtolower($u) === 'admin') { $msg = 'Username must be 5+ characters and must not be "admin".'; $bad = true; }
    elseif (strlen($p) < 12) { $msg = 'Use a strong password of at least 12 characters.'; $bad = true; }
    else { db()->prepare('INSERT INTO admins (username, password_hash) VALUES (?,?)')->execute([$u, password_hash($p, PASSWORD_DEFAULT)]); $count = 1; $msg = 'Admin created. Now DELETE the file admin/setup.php and log in.'; }
}
?><!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Setup</title><link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>"></head><body class="adm"><div style="max-width:460px;margin:0 auto;padding:50px 18px">
<h1>YMEP Setup</h1><?php if ($msg): ?><div class="flash <?= $bad ? 'err' : 'ok' ?>"><?= e($msg) ?></div><?php endif; ?>
<?php if ($count > 0): ?><p>An admin already exists. Delete this file, then <a href="login.php">log in</a>.</p><?php else: ?>
<form class="card" method="post"><?= csrf() ?><div class="field"><label>Admin username (not "admin")</label><input type="text" name="username" required></div><div class="field"><label>Password (12+ characters)</label><input type="password" name="password" required minlength="12"></div><button class="abtn">Create admin</button></form><?php endif; ?></div></body></html>
