<?php
// If the server runs this page for /blog/some-post (MultiViews / no rewrite), show that post instead of the list.
if (preg_match('#/programmes(?:\.php)?/([a-z0-9-]+)/?$#', parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', $pm)) { $_GET['slug'] = $pm[1]; require __DIR__ . '/programme.php'; exit; }
require_once __DIR__ . '/includes/config.php';
$title = 'Our Programmes | ' . c('site_name'); $page = 'programmes';
$desc = 'Explore YMEP programmes: skills, entrepreneurship, career guidance, mentorship, innovation, leadership, networking and community service.';
require 'includes/header.php';
$rows = db()->query('SELECT p.id, p.title, p.slug, p.summary, p.icon, p.image, COUNT(m.id) AS joined FROM programmes p LEFT JOIN members m ON m.programme_id = p.id AND m.status = "Approved" WHERE p.is_visible = 1 GROUP BY p.id ORDER BY p.sort_order, p.id')->fetchAll();
page_hero('Our Programmes', ct('programmes_subtitle'), 'programmes_banner');
?>
<section><div class="wrap"><div class="grid"><?php foreach ($rows as $r): ?><a class="card pcard" href="<?= url('programmes/' . $r['slug']) ?>"><?php if ($im = img($r['image'], $r['title'], '', true)): ?><span class="cardimg"><?= $im ?></span><?php else: ?><div class="ic"><?= e($r['icon']) ?></div><?php endif; ?><h3><?= e($r['title']) ?></h3><p><?= e($r['summary']) ?></p><?php if ($r['joined'] > 0): ?><p class="post-meta"><?= (int)$r['joined'] ?> participant(s)</p><?php endif; ?><span class="more">Learn more &rarr;</span></a><?php endforeach; ?></div></div></section>
<section class="alt"><div class="wrap"><h2><?= ct('prog_deliver_title') ?></h2><ul class="tick"><?php foreach (clines('prog_deliver_list') as $li): ?><li><?= e($li) ?></li><?php endforeach; ?></ul><p><a class="btn" href="<?= url('join') ?>"><?= ct('prog_btn') ?></a></p></div></section>
<?php require 'includes/footer.php'; ?>
