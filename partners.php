<?php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
$id = (int)($_GET['id'] ?? 0); $err = ''; $edit = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $do = $_POST['do'] ?? ''; $pid = (int)($_POST['id'] ?? 0);
    if ($do === 'delete') { db()->prepare('DELETE FROM partners WHERE id = ?')->execute([$pid]); flash_set('Partner removed.'); redirect('partners.php'); }
    if ($do === 'toggle') { db()->prepare('UPDATE partners SET is_visible = 1 - is_visible WHERE id = ?')->execute([$pid]); redirect('partners.php'); }
    if ($do === 'save') {
        $edit = ['name' => trim($_POST['name'] ?? ''), 'website' => trim($_POST['website'] ?? ''), 'logo' => valid_media($_POST['logo'] ?? ''), 'sort_order' => (int)($_POST['sort_order'] ?? 0), 'is_visible' => post_bool('is_visible')]; $id = $pid;
        if ($edit['name'] === '') $err = 'Please enter the partner’s name.';
        elseif ($edit['website'] !== '' && !preg_match('#^https?://[^\s]+$#i', $edit['website'])) $err = 'The website must start with http:// or https://';
        else {
            $a = [$edit['name'], $edit['website'] ?: null, $edit['logo'], $edit['sort_order'], $edit['is_visible']];
            if ($pid) db()->prepare('UPDATE partners SET name=?, website=?, logo=?, sort_order=?, is_visible=? WHERE id=?')->execute([...$a, $pid]); else db()->prepare('INSERT INTO partners (name, website, logo, sort_order, is_visible) VALUES (?,?,?,?,?)')->execute($a);
            flash_set('Saved.'); redirect('partners.php');
        }
    }
}
if (!$edit && isset($_GET['add'])) $edit = ['name' => '', 'website' => '', 'logo' => '', 'sort_order' => (int)db()->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM partners')->fetchColumn(), 'is_visible' => 1];
if (!$edit && $id) { $s = db()->prepare('SELECT * FROM partners WHERE id = ?'); $s->execute([$id]); $edit = $s->fetch() ?: null; }
$rows = db()->query('SELECT * FROM partners ORDER BY sort_order, id')->fetchAll();
adm_start('Partners', 'partners', 'Organisations that work with you. Their logos are shown on the Partners page.');
if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif;
if ($edit): ?><form method="post" class="card" data-dirty><?= csrf() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int)$id ?>"><h2 style="margin-top:0"><?= $id ? 'Edit partner' : 'Add a partner' ?></h2>
<?php f_text('name', 'Partner name', $edit['name'], '', ['required' => true, 'max' => 150]); f_text('website', 'Website (optional)', $edit['website'], 'Starts with https://', ['type' => 'url', 'max' => 255]);
f_image('logo', 'Logo', $edit['logo'], 'The partner’s logo.'); f_text('sort_order', 'Order', $edit['sort_order'], '', ['type' => 'number']); f_check('is_visible', 'Show on the website', (bool)$edit['is_visible']); ?>
<button class="abtn" type="submit">Save partner</button> <a href="partners.php">Cancel</a></form>
<?php else: ?><div class="row"><span></span><a class="abtn" href="?add=1">+ Add a partner</a></div><?php endif; ?>
<div class="tbl-wrap"><table class="tbl"><tr><th>Logo</th><th>Name</th><th>Website</th><th>Visible</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['logo'] && is_file(UPLOAD_DIR . '/' . $r['logo']) ? '<img class="thumb" alt="" src="' . e(img_url($r['logo'], true)) . '">' : '<span class="thumb"></span>' ?></td><td><b><?= e($r['name']) ?></b></td><td><?= e($r['website']) ?></td><td><span class="badge <?= $r['is_visible'] ? 'yes' : 'no' ?>"><?= $r['is_visible'] ? 'Shown' : 'Hidden' ?></span></td>
<td><div class="actions"><a class="abtn sm" href="?id=<?= (int)$r['id'] ?>">Edit</a>
<form method="post"><?= csrf() ?><input type="hidden" name="do" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm dark"><?= $r['is_visible'] ? 'Hide' : 'Show' ?></button></form>
<form method="post" data-confirm="Remove this partner?"><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm danger">Delete</button></form></div></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="5" class="empty">No partners yet.</td></tr><?php endif; ?></table></div>
<?php adm_end();
