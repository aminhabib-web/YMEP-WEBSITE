<?php
require_once __DIR__ . '/includes/config.php';
$title = 'Gallery | ' . c('site_name'); $page = 'gallery';
$desc = 'Photos from YMEP activities with young people across Uganda.';
require 'includes/header.php';
$pics = db()->query('SELECT filename, caption, alt_text FROM media WHERE in_gallery = 1 ORDER BY id DESC LIMIT 120')->fetchAll();
page_hero('Gallery', ct('gallery_subtitle'), 'gallery_banner');
?>
<section><div class="wrap"><?php if ($pics): ?><div class="gal"><?php foreach ($pics as $g): ?><a href="<?= e(img_url($g['filename'])) ?>" data-cap="<?= e($g['caption']) ?>"><?= img($g['filename'], $g['alt_text'] ?: ($g['caption'] ?: 'YMEP photo'), '', true) ?><?php if ($g['caption']): ?><span><?= e($g['caption']) ?></span><?php endif; ?></a><?php endforeach; ?></div>
<?php else: ?><p class="lead"><?= ct('gallery_empty') ?></p><?php endif; ?></div></section>
<?php require 'includes/footer.php'; ?>
