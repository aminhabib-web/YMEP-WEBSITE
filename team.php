<?php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['do'] ?? '') === 'delete') { db()->prepare('DELETE FROM team WHERE id = ?')->execute([$id]); flash_set('Removed from the team.'); }
    elseif (($_POST['do'] ?? '') === 'toggle') { db()->prepare('UPDATE team SET is_visible = 1 - is_visible WHERE id = ?')->execute([$id]); flash_set('Saved.'); }
    redirect('team.php');
}
$rows = db()->query('SELECT * FROM team ORDER BY sort_order, id')->fetchAll();
adm_start('Team', 'team', 'The people shown in the “Our Team” section of the About page. Add a photo for each person.'); ?>
<div class="row"><span></span><a class="abtn" href="team_edit.php">+ Add a team member</a></div>
<div class="tbl-wrap"><table class="tbl"><tr><th></th><th>Name</th><th>Role</th><th>Order</th><th>Visible</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['photo'] && is_file(UPLOAD_DIR . '/' . $r['photo']) ? '<img class="thumb" alt="" src="' . e(img_url($r['photo'], true)) . '">' : '<span class="thumb"></span>' ?></td><td><b><?= e($r['name']) ?></b></td><td><?= e($r['role']) ?></td><td><?= (int)$r['sort_order'] ?></td><td><span class="badge <?= $r['is_visible'] ? 'yes' : 'no' ?>"><?= $r['is_visible'] ? 'Shown' : 'Hidden' ?></span></td>
<td><div class="actions"><a class="abtn sm" href="team_edit.php?id=<?= (int)$r['id'] ?>">Edit</a>
<form method="post"><?= csrf() ?><input type="hidden" name="do" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm dark"><?= $r['is_visible'] ? 'Hide' : 'Show' ?></button></form>
<form method="post" data-confirm="Remove this person from the team?"><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm danger">Delete</button></form></div></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6" class="empty">No team members yet. Until you add some, the About page shows the leadership structure from your organisation document.</td></tr><?php endif; ?></table></div>
<?php adm_end();
