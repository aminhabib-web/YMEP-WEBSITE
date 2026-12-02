<?php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok() && ($_POST['do'] ?? '') === 'delete') { db()->prepare('DELETE FROM messages WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]); flash_set('Message deleted.'); redirect('messages.php'); }
$rows = db()->query('SELECT * FROM messages ORDER BY created_at DESC LIMIT 200')->fetchAll();
adm_start('Messages', 'messages', 'Messages sent through the Contact page. Reply to the sender by email or phone.'); ?>
<?php foreach ($rows as $r): ?><div class="card" style="<?= $r['is_read'] ? '' : 'border-left:6px solid var(--y)' ?>"><div class="row" style="margin-bottom:6px"><div><b><?= e($r['subject']) ?></b> <?= $r['is_read'] ? '' : '<span class="badge">New</span>' ?><br><small>From <b><?= e($r['name']) ?></b> &lt;<a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a>&gt; · <?= e(substr($r['created_at'], 0, 16)) ?></small></div>
<form method="post" data-confirm="Delete this message?"><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm danger">Delete</button></form></div><p style="margin:0"><?= nl2br(e($r['message'])) ?></p>
<p style="margin:10px 0 0"><a class="abtn sm" href="mailto:<?= e($r['email']) ?>?subject=<?= rawurlencode('Re: ' . $r['subject']) ?>">Reply by email</a></p></div>
<?php endforeach; if (!$rows): ?><div class="card empty">No messages yet.</div><?php endif;
db()->exec('UPDATE messages SET is_read = 1 WHERE is_read = 0');
adm_end();
