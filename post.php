<?php
require 'includes/config.php';
$st = db()->prepare('SELECT * FROM posts WHERE slug = ? AND ' . LIVE_POST); $st->execute([$_GET['slug'] ?? '']); $post = $st->fetch();
if (!$post) http_response_code(404);
$title = $post ? $post['title'] . ' | ' . c('site_name') : 'Not found'; $desc = $post['excerpt'] ?? ''; $page = 'blog'; $og_image = ($post && $post['image']) ? img_url($post['image']) : '';
require 'includes/header.php';
page_hero($post ? e($post['title']) : 'Post not found', $post ? e($post['category']) . ' &bull; ' . e(date('d M Y', strtotime($post['published_at']))) . ' &bull; ' . ct('site_name') : '', 'blog_banner', $post['image'] ?? '');
$more = $post ? db()->prepare('SELECT title, slug, excerpt, category, image, published_at FROM posts WHERE ' . LIVE_POST . ' AND id <> ? ORDER BY published_at DESC LIMIT 3') : null; if ($more) { $more->execute([$post['id']]); $more = $more->fetchAll(); }
?>
<section><div class="wrap prose" style="max-width:800px"><?php if (!$post): ?><p>Sorry, that article does not exist. <a href="<?= url('blog') ?>">Back to news &amp; blog</a></p><?php else: ?>
<?= render_html($post['body']) ?><p style="margin-top:26px"><a class="btn" href="<?= url('join') ?>">Join YMEP</a> <a class="btn btn-dark" href="<?= url('blog') ?>">More news</a></p><?php endif; ?></div></section>
<?php if (!empty($more)): ?><section class="alt"><div class="wrap"><h2>More to read</h2><br><div class="grid"><?php foreach ($more as $p) echo post_card($p); ?></div></div></section><?php endif; ?>
<?php require 'includes/footer.php'; ?>
