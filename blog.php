<?php
// If the server runs this page for /blog/some-post (MultiViews / no rewrite), show that post instead of the list.
if (preg_match('#/blog(?:\.php)?/([a-z0-9-]+)/?$#', parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', $pm)) { $_GET['slug'] = $pm[1]; require __DIR__ . '/post.php'; exit; }
require_once __DIR__ . '/includes/config.php';
$title = 'News & Blog | ' . c('site_name'); $page = 'blog';
$desc = 'News, stories and insights on youth empowerment, skills, mentorship and entrepreneurship in Uganda.';
require 'includes/header.php';
$cat = $_GET['cat'] ?? ''; $cat = in_array($cat, ['News', 'Blog', 'Event'], true) ? $cat : '';
$pg = max(1, (int)($_GET['page'] ?? 1)); $per = 9;
$w = LIVE_POST . ($cat ? ' AND category = ?' : ''); $a = $cat ? [$cat] : [];
$n = db()->prepare("SELECT COUNT(*) FROM posts WHERE $w"); $n->execute($a); $total = (int)$n->fetchColumn(); $pages = max(1, (int)ceil($total / $per)); $pg = min($pg, $pages);
$s = db()->prepare("SELECT title, slug, excerpt, category, image, published_at FROM posts WHERE $w ORDER BY published_at DESC, id DESC LIMIT $per OFFSET " . (($pg - 1) * $per)); $s->execute($a); $posts = $s->fetchAll();
page_hero('News &amp; Blog', ct('blog_subtitle'), 'blog_banner');
?>
<section><div class="wrap"><div class="ftabs"><a href="<?= url('blog') ?>" class="<?= $cat === '' ? 'on' : '' ?>">All</a><?php foreach (['News' => 'News', 'Blog' => 'Blog', 'Event' => 'Events'] as $k => $l): ?><a href="<?= url('blog?cat=' . $k) ?>" class="<?= $cat === $k ? 'on' : '' ?>"><?= $l ?></a><?php endforeach; ?></div>
<div class="grid"><?php foreach ($posts as $p) echo post_card($p); if (!$posts): ?><p><?= ct('blog_empty') ?></p><?php endif; ?></div>
<?php if ($pages > 1): ?><nav class="pager" aria-label="Pages"><?php for ($i = 1; $i <= $pages; $i++): ?><a href="<?= e(url('blog?' . http_build_query(array_filter(['cat' => $cat, 'page' => $i > 1 ? $i : null])))) ?>" class="<?= $i === $pg ? 'on' : '' ?>"><?= $i ?></a><?php endfor; ?></nav><?php endif; ?></div></section>
<?php require 'includes/footer.php'; ?>
