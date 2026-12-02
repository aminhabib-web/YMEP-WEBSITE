<?php
require __DIR__ . '/../includes/admin_ui.php';
$one = fn($sql) => (int)db()->query($sql)->fetchColumn();
$pending = $one("SELECT COUNT(*) FROM members WHERE status='Pending'"); $members = $one('SELECT COUNT(*) FROM members');
$unread = $one('SELECT COUNT(*) FROM messages WHERE is_read = 0'); $posts = $one("SELECT COUNT(*) FROM posts WHERE status='Published'"); $pics = $one('SELECT COUNT(*) FROM media');
$recent = db()->query('SELECT m.id, m.full_name, m.member_type, m.status, m.created_at, p.title AS programme FROM members m INNER JOIN programmes p ON p.id = m.programme_id ORDER BY m.created_at DESC LIMIT 6')->fetchAll();
$per = db()->query('SELECT p.title, COUNT(m.id) AS total FROM programmes p LEFT JOIN members m ON m.programme_id = p.id GROUP BY p.id, p.title ORDER BY total DESC, p.title')->fetchAll();   // JOIN + GROUP BY
adm_start('Welcome back', 'index', 'Everything on your website can be changed from here. Pick a button below to start.'); ?>
<div class="quick">
 <a href="post.php">&#9997;&#65039; Write a news post<small>Add news, a story or an event</small></a>
 <a href="gallery.php">&#128444;&#65039; Upload pictures<small>Add photos to the gallery</small></a>
 <a href="programme.php">&#127919; Add a programme<small>Describe what you offer</small></a>
 <a href="content.php">&#128221; Change page text<small>Home, About, contacts, social links</small></a>
</div>
<h2>At a glance</h2>
<div class="cards">
 <div class="stat"><b><?= $pending ?></b><span>registrations waiting for approval</span></div>
 <div class="stat"><b><?= $members ?></b><span>members &amp; volunteers in total</span></div>
 <div class="stat"><b><?= $unread ?></b><span>new messages</span></div>
 <div class="stat"><b><?= $posts ?></b><span>published news / blog posts</span></div>
 <div class="stat"><b><?= $pics ?></b><span>pictures in your library</span></div>
</div>
<div class="cols">
 <div><h2>Latest registrations</h2><div class="tbl-wrap"><table class="tbl"><tr><th>Name</th><th>Programme</th><th>Status</th></tr>
 <?php foreach ($recent as $r): ?><tr><td><a href="member.php?id=<?= (int)$r['id'] ?>"><?= e($r['full_name']) ?></a><br><small><?= e($r['member_type']) ?></small></td><td><?= e($r['programme']) ?></td><td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td></tr><?php endforeach; if (!$recent): ?><tr><td colspan="3" class="empty">No registrations yet.</td></tr><?php endif; ?></table></div>
 <p><a class="abtn sm" href="members.php">See everyone</a></p></div>
 <div><h2>Registrations by programme</h2><div class="tbl-wrap"><table class="tbl"><tr><th>Programme</th><th>People</th></tr>
 <?php foreach ($per as $r): ?><tr><td><?= e($r['title']) ?></td><td><?= (int)$r['total'] ?></td></tr><?php endforeach; ?></table></div></div>
</div>
<?php adm_end();
