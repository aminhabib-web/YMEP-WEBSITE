<?php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok() && ($_POST['do'] ?? '') === 'delete') {
    db()->prepare('DELETE FROM posts WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]); flash_set('The post was deleted.'); redirect('posts.php');
}
$cat = $_GET['cat'] ?? ''; $sql = 'SELECT id, title, slug, category, status, published_at, image FROM posts'; $args = [];
if (in_array($cat, ['News', 'Blog', 'Event'], true)) { $sql .= ' WHERE category = ?'; $args[] = $cat; }
$s = db()->prepare($sql . ' ORDER BY published_at DESC, id DESC'); $s->execute($args); $rows = $s->fetchAll();
adm_start('News &amp; Blog', 'posts', 'Write news, stories and events. Published posts appear on the website straight away.'); ?>
<div class="row"><div class="tabs"><a href="posts.php" class="<?= $cat === '' ? 'on' : '' ?>">All</a><?php foreach (['News', 'Blog', 'Event'] as $c): ?><a href="?cat=<?= $c ?>" class="<?= $cat === $c ? 'on' : '' ?>"><?= $c ?></a><?php endforeach; ?></div><a class="abtn" href="post.php">+ Write a new post</a></div>
<div class="tbl-wrap"><table class="tbl"><tr><th></th><th>Title</th><th>Type</th><th>Status</th><th>Date</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['image'] && is_file(UPLOAD_DIR . '/' . $r['image']) ? '<img class="thumb" alt="" src="' . e(img_url($r['image'], true)) . '">' : '<span class="thumb"></span>' ?></td>
<td><b><?= e($r['title']) ?></b></td><td><span class="badge <?= e($r['category']) ?>"><?= e($r['category']) ?></span></td><td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td><td class="nowrap"><?= e(date('d M Y', strtotime($r['published_at']))) ?></td>
<td><div class="actions"><a class="abtn sm" href="post.php?id=<?= (int)$r['id'] ?>">Edit</a><?php if ($r['status'] === 'Published'): ?><a class="abtn sm dark" target="_blank" rel="noopener" href="<?= e(url('blog/' . $r['slug'])) ?>">View</a><?php endif; ?>
<form method="post" data-confirm="Delete this post for good?"><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm danger">Delete</button></form></div></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6" class="empty">No posts yet. Click “Write a new post”.</td></tr><?php endif; ?></table></div>
<?php adm_end();
