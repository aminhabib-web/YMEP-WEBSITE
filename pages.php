<?php
// My Pages: list of the pages the client added, plus shortcuts to edit the built-in pages
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $id = (int)($_POST['id'] ?? 0); $do = $_POST['do'] ?? '';
    if ($do === 'delete') { db()->prepare('DELETE FROM pages WHERE id = ?')->execute([$id]); flash_set('The page was deleted.'); }
    elseif ($do === 'toggle') { db()->prepare("UPDATE pages SET status = IF(status = 'Published', 'Draft', 'Published') WHERE id = ?")->execute([$id]); flash_set('Page updated.'); }
    redirect('pages.php');
}
$rows = db()->query('SELECT * FROM pages ORDER BY sort_order, title')->fetchAll();
adm_start('My Pages', 'pages', 'Add your own pages (for example Events, FAQ or Donate) and choose whether they appear in the top menu or the footer.'); ?>
<div class="row"><a class="abtn" href="page_edit.php">+ Add a page</a></div>
<div class="tbl-wrap"><table class="tbl"><tr><th>Page</th><th>Address</th><th>Shows in</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?><tr><td><b><?= e($r['title']) ?></b></td><td class="nowrap">/page/<?= e($r['slug']) ?></td>
<td><?= $r['in_menu'] ? 'Menu ' : '' ?><?= $r['in_footer'] ? 'Footer' : '' ?><?= !$r['in_menu'] && !$r['in_footer'] ? 'Link only' : '' ?></td><td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
<td><div class="actions"><a class="abtn sm" href="page_edit.php?id=<?= (int)$r['id'] ?>">Edit</a><?php if ($r['status'] === 'Published'): ?><a class="abtn sm dark" target="_blank" rel="noopener" href="<?= e(url('page/' . $r['slug'])) ?>">View</a><?php endif; ?>
<form method="post"><?= csrf() ?><input type="hidden" name="do" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm dark"><?= $r['status'] === 'Published' ? 'Hide' : 'Show' ?></button></form>
<form method="post" data-confirm="Delete this page for good?"><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm danger">Delete</button></form></div></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="5" class="empty">You have not added any pages yet. Click “+ Add a page”.</td></tr><?php endif; ?></table></div>
<div class="card"><h2 style="margin-top:0">Edit the built-in pages</h2>
<p class="help" style="display:block">Home, About, Programmes, Gallery, Partners, Join and Contact already exist. Change their words and pictures here:</p>
<div class="actions"><a class="abtn sm" href="content.php">Page Text &amp; Pictures</a><a class="abtn sm" href="posts.php">News &amp; Blog</a><a class="abtn sm" href="programmes.php">Programmes</a><a class="abtn sm" href="team.php">Team</a><a class="abtn sm" href="partners.php">Partners</a><a class="abtn sm" href="gallery.php">Gallery &amp; Pictures</a><a class="abtn sm" href="colours.php">Colours &amp; Look</a></div></div>
<?php adm_end();
