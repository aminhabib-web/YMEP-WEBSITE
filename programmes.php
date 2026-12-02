<?php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['do'] ?? '') === 'delete') {
        try { db()->prepare('DELETE FROM programmes WHERE id = ?')->execute([$id]); flash_set('The programme was deleted.'); }
        catch (PDOException $e) { flash_set('This programme has registered members, so it cannot be deleted. Use “Hide” instead.', 'err'); }
    } elseif (($_POST['do'] ?? '') === 'toggle') { db()->prepare('UPDATE programmes SET is_visible = 1 - is_visible WHERE id = ?')->execute([$id]); flash_set('Saved.'); }
    redirect('programmes.php');
}
$rows = db()->query('SELECT p.id, p.title, p.slug, p.image, p.is_visible, p.sort_order, COUNT(m.id) AS people FROM programmes p LEFT JOIN members m ON m.programme_id = p.id GROUP BY p.id ORDER BY p.sort_order, p.id')->fetchAll();
adm_start('Programmes', 'programmes', 'The programmes your organisation offers. They appear on the Programmes page and in the Join Us form.'); ?>
<div class="row"><span></span><a class="abtn" href="programme.php">+ Add a programme</a></div>
<div class="tbl-wrap"><table class="tbl"><tr><th></th><th>Programme</th><th>Order</th><th>People</th><th>Visible</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['image'] && is_file(UPLOAD_DIR . '/' . $r['image']) ? '<img class="thumb" alt="" src="' . e(img_url($r['image'], true)) . '">' : '<span class="thumb"></span>' ?></td><td><b><?= e($r['title']) ?></b></td><td><?= (int)$r['sort_order'] ?></td><td><?= (int)$r['people'] ?></td>
<td><span class="badge <?= $r['is_visible'] ? 'yes' : 'no' ?>"><?= $r['is_visible'] ? 'Shown' : 'Hidden' ?></span></td>
<td><div class="actions"><a class="abtn sm" href="programme.php?id=<?= (int)$r['id'] ?>">Edit</a>
<form method="post"><?= csrf() ?><input type="hidden" name="do" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm dark"><?= $r['is_visible'] ? 'Hide' : 'Show' ?></button></form>
<form method="post" data-confirm="Delete this programme for good?"><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm danger">Delete</button></form></div></td></tr>
<?php endforeach; ?></table></div>
<?php adm_end();
