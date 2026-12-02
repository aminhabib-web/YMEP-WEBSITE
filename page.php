<?php
// Shows a page the client created in the admin area (My Pages): /page/our-page-name
require 'includes/config.php';
$st = db()->prepare("SELECT * FROM pages WHERE slug = ? AND status = 'Published'"); $st->execute([$_GET['slug'] ?? '']); $pg = $st->fetch();
if (!$pg) http_response_code(404);
$title = $pg ? $pg['title'] . ' | ' . c('site_name') : 'Page not found | ' . c('site_name');
$desc = $pg ? ($pg['summary'] !== '' ? $pg['summary'] : strip_text($pg['body'], 160)) : ''; $page = $pg ? 'page-' . $pg['slug'] : ''; $og_image = ($pg && $pg['banner']) ? img_url($pg['banner']) : '';
require 'includes/header.php';
page_hero($pg ? e($pg['title']) : 'Page not found', $pg ? e($pg['summary']) : '', '', $pg['banner'] ?? '');
?>
<section><div class="wrap prose" style="max-width:860px"><?php if (!$pg): ?><p>Sorry, that page does not exist. <a href="<?= url() ?>">Back to the home page</a></p><?php else: ?>
<?= render_html($pg['body']) ?><?php endif; ?></div></section>
<?php require 'includes/footer.php'; ?>
