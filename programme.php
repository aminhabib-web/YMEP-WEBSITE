<?php
require 'includes/config.php';
$st = db()->prepare('SELECT * FROM programmes WHERE slug = ? AND is_visible = 1'); $st->execute([$_GET['slug'] ?? '']); $pr = $st->fetch();
if (!$pr) http_response_code(404);
$title = $pr ? $pr['title'] . ' | ' . c('site_name') : 'Programme not found'; $desc = $pr['summary'] ?? ''; $page = 'programmes'; $og_image = ($pr && $pr['image']) ? img_url($pr['image']) : '';
require 'includes/header.php';
page_hero($pr ? e($pr['title']) : 'Programme not found', $pr ? e($pr['summary']) : '', 'programmes_banner', $pr['image'] ?? '');
$others = $pr ? db()->query('SELECT title, slug FROM programmes WHERE is_visible = 1 AND id <> ' . (int)$pr['id'] . ' ORDER BY sort_order, id')->fetchAll() : [];
?>
<section><div class="wrap<?= $pr ? ' detail' : '' ?>"><?php if (!$pr): ?><p>Sorry, we could not find that programme. <a href="<?= url('programmes') ?>">See all programmes</a></p><?php else: ?>
<div class="prose"><?= trim((string)$pr['details']) !== '' ? render_html($pr['details']) : '<p>' . e($pr['summary']) . '</p>' ?>
<p style="margin-top:24px"><a class="btn" href="<?= url('join?programme=' . (int)$pr['id']) ?>"><?= ct('prog_join_btn') ?></a> <a class="btn btn-dark" href="<?= url('programmes') ?>"><?= ct('prog_all_btn') ?></a></p></div>
<aside class="side-list"><h3><?= ct('prog_other_title') ?></h3><?php foreach ($others as $o): ?><a href="<?= url('programmes/' . $o['slug']) ?>"><?= e($o['title']) ?></a><?php endforeach; ?></aside><?php endif; ?></div></section>
<?php require 'includes/footer.php'; ?>
