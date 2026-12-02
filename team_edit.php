<?php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
$id = (int)($_GET['id'] ?? 0); $err = '';
$p = ['name' => '', 'role' => '', 'bio' => '', 'photo' => '', 'sort_order' => (int)db()->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM team')->fetchColumn(), 'is_visible' => 1];
if ($id) { $s = db()->prepare('SELECT * FROM team WHERE id = ?'); $s->execute([$id]); $p = $s->fetch() ?: null; if (!$p) { flash_set('Not found.', 'err'); redirect('team.php'); } }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) $err = 'Your session expired. Please try again.';
    else {
        $p['name'] = trim($_POST['name'] ?? ''); $p['role'] = trim($_POST['role'] ?? ''); $p['bio'] = trim($_POST['bio'] ?? ''); $p['photo'] = valid_media($_POST['photo'] ?? '');
        $p['sort_order'] = (int)($_POST['sort_order'] ?? 0); $p['is_visible'] = post_bool('is_visible');
        if ($p['name'] === '' || $p['role'] === '') $err = 'Please enter the person’s name and role.';
        else {
            $a = [$p['name'], $p['role'], mb_substr($p['bio'], 0, 1000), $p['photo'], $p['sort_order'], $p['is_visible']];
            if ($id) db()->prepare('UPDATE team SET name=?, role=?, bio=?, photo=?, sort_order=?, is_visible=? WHERE id=?')->execute([...$a, $id]);
            else db()->prepare('INSERT INTO team (name, role, bio, photo, sort_order, is_visible) VALUES (?,?,?,?,?,?)')->execute($a);
            flash_set('Saved.'); redirect('team.php');
        }
    }
}
adm_start($id ? 'Edit team member' : 'Add a team member', 'team'); ?>
<?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
<form method="post" data-dirty><?= csrf() ?><div class="card">
<?php f_text('name', 'Full name', $p['name'], '', ['required' => true, 'max' => 120]); f_text('role', 'Role / position', $p['role'], 'Example: President, Treasurer, Programme Officer', ['required' => true, 'max' => 120]);
f_image('photo', 'Photo', $p['photo'], 'A clear face photo. Square photos look best.'); f_area('bio', 'Short bio (optional)', $p['bio'], 'One or two sentences.', 3, 1000);
f_text('sort_order', 'Order on the page', $p['sort_order'], 'Smaller numbers come first.', ['type' => 'number']); f_check('is_visible', 'Show on the website', (bool)$p['is_visible']); ?></div>
<div class="sticky-save"><button class="abtn" type="submit">Save</button><a href="team.php">Cancel</a></div></form>
<?php adm_end();
