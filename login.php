<?php
require_once __DIR__ . '/../includes/admin_ui.php';
$err = isset($_GET['expired']) ? 'You were signed out because you were away for a while. Please log in again.' : ''; $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $c = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > (NOW() - INTERVAL 15 MINUTE)'); $c->execute([$ip]);
    if (!csrf_ok()) $err = 'Invalid request. Please refresh and try again.';
    elseif ((int)$c->fetchColumn() >= 5) $err = 'Too many failed attempts. Please try again in 15 minutes.';
    else {
        $s = db()->prepare('SELECT id, username, password_hash FROM admins WHERE username = ?'); $s->execute([trim($_POST['username'] ?? '')]); $a = $s->fetch();
        if ($a && password_verify($_POST['password'] ?? '', $a['password_hash'])) {
            session_regenerate_id(true);
            db()->prepare('DELETE FROM login_attempts WHERE ip = ?')->execute([$ip]);
            db()->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?')->execute([$a['id']]);
            $_SESSION['admin'] = $a['id']; $_SESSION['admin_name'] = $a['username']; $_SESSION['last'] = time(); $_SESSION['fp'] = admin_fp($a['password_hash']);
            redirect(url('admin/'));
        }
        db()->prepare('INSERT INTO login_attempts (ip) VALUES (?)')->execute([$ip]);
        $err = 'Incorrect username or password.';
    }
}
?><!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Admin Login | YMEP</title><link rel="icon" href="<?= url('assets/img/emblem.png') ?>"><link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>"><?php if ($tc = theme_css()): ?><style><?= $tc ?></style><?php endif; ?></head>
<body class="adm"><div style="max-width:420px;margin:0 auto;padding:50px 18px">
<p style="text-align:center"><img src="<?= url('assets/img/logo-light.png') ?>" alt="YMEP" width="190"></p>
<form class="card" method="post" style="border-top:6px solid var(--y)"><h1 style="font-size:1.4rem;margin-bottom:14px">Log in to manage your website</h1><?= csrf() ?><?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
<?php f_text('username', 'Username', '', '', ['required' => true, 'max' => 50]); ?><div class="field"><label for="f_password">Password</label><input id="f_password" type="password" name="password" required autocomplete="current-password"></div>
<button class="abtn" style="width:100%">Log in</button></form><p style="text-align:center"><a href="<?= url() ?>">&larr; Back to the website</a></p></div></body></html>
