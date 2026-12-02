<?php
// Admin accounts: add staff, change own password, remove accounts
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
$me = (int)$_SESSION['admin'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) { flash_set('Your session expired. Please try again.', 'err'); redirect('users.php'); }
    $do = $_POST['do'] ?? '';
    if ($do === 'password') {
        $s = db()->prepare('SELECT password_hash FROM admins WHERE id = ?'); $s->execute([$me]); $h = $s->fetchColumn();
        if (!$h || !password_verify($_POST['current'] ?? '', $h)) flash_set('Your current password is not correct.', 'err');
        elseif (strlen($_POST['new'] ?? '') < 12) flash_set('The new password must be at least 12 characters.', 'err');
        elseif (($_POST['new'] ?? '') !== ($_POST['again'] ?? '')) flash_set('The two new passwords do not match.', 'err');
        else { $nh = password_hash($_POST['new'], PASSWORD_DEFAULT); db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([$nh, $me]); session_regenerate_id(true); $_SESSION['fp'] = admin_fp($nh); flash_set('Your password was changed. Any other device that was signed in has been signed out.'); }
    } elseif ($do === 'add') {
        $u = trim($_POST['username'] ?? ''); $pw = $_POST['password'] ?? '';
        if (!preg_match('/^[A-Za-z0-9_.-]{5,50}$/', $u) || strtolower($u) === 'admin') flash_set('The username must be 5 or more letters/numbers (no spaces) and cannot be “admin”.', 'err');
        elseif (strlen($pw) < 12) flash_set('The password must be at least 12 characters.', 'err');
        else { try { db()->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)')->execute([$u, password_hash($pw, PASSWORD_DEFAULT)]); flash_set('Account “' . $u . '” was created. Give them the username and password.'); } catch (PDOException $e) { flash_set('That username is already used.', 'err'); } }
    } elseif ($do === 'delete') {
        $id = (int)($_POST['id'] ?? 0); $n = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
        if ($id === $me) flash_set('You cannot delete the account you are using.', 'err');
        elseif ($n <= 1) flash_set('You cannot delete the last account.', 'err');
        else { db()->prepare('DELETE FROM admins WHERE id = ?')->execute([$id]); flash_set('Account deleted.'); }
    }
    redirect('users.php');
}
$rows = db()->query('SELECT id, username, created_at, last_login FROM admins ORDER BY id')->fetchAll();
adm_start('Admin Accounts', 'users', 'People who can log in to this admin area.'); ?>
<div class="tbl-wrap"><table class="tbl"><tr><th>Username</th><th>Created</th><th>Last login</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><b><?= e($r['username']) ?></b><?= (int)$r['id'] === $me ? ' <span class="badge">You</span>' : '' ?></td><td><?= e(substr($r['created_at'], 0, 10)) ?></td><td><?= e($r['last_login'] ?: '—') ?></td>
<td><?php if ((int)$r['id'] !== $me): ?><form method="post" data-confirm="Delete this account?"><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm danger">Delete</button></form><?php endif; ?></td></tr><?php endforeach; ?></table></div>
<div class="cols" style="margin-top:20px">
<form method="post" class="card"><?= csrf() ?><input type="hidden" name="do" value="add"><h2 style="margin-top:0">Add another admin</h2>
<?php f_text('username', 'Username', '', '5+ letters or numbers, no spaces. Not “admin”.', ['required' => true, 'max' => 50]); f_text('password', 'Password', '', 'At least 12 characters.', ['type' => 'password', 'required' => true]); ?><button class="abtn">Create account</button></form>
<form method="post" class="card"><?= csrf() ?><input type="hidden" name="do" value="password"><h2 style="margin-top:0">Change my password</h2>
<?php f_text('current', 'Current password', '', '', ['type' => 'password', 'required' => true]); f_text('new', 'New password', '', 'At least 12 characters.', ['type' => 'password', 'required' => true]); f_text('again', 'New password again', '', '', ['type' => 'password', 'required' => true]); ?><button class="abtn">Change password</button></form></div>
<?php adm_end();
