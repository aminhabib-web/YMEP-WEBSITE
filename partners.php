<?php
require_once __DIR__ . '/includes/config.php';
$title = 'Partner With Us | ' . c('site_name'); $page = 'partners';
$desc = 'Partner with YMEP to invest in Uganda’s young people through mentorship, skills, innovation and community programmes.';
require 'includes/header.php';
$logos = db()->query('SELECT name, website, logo FROM partners WHERE is_visible = 1 ORDER BY sort_order, id')->fetchAll();
$who = clines('partners_who_list');
$why = cpairs('partners_why_list');
page_hero('Partner With Us', ct('partners_subtitle'), 'partners_banner');
?>
<?php $pm = partner_marquee(); if ($pm): ?><section><div class="wrap"><h2><?= ct('partners_logos_title') ?></h2><br></div><?= $pm ?></section><?php endif; ?>
<section class="<?= $logos ? 'alt' : '' ?>"><div class="wrap two"><div><h2><?= ct('partners_who_title') ?></h2><ul class="tick"><?php foreach ($who as $w): ?><li><?= e($w) ?></li><?php endforeach; ?></ul></div>
<div><?= img(c('partners_image'), 'Partnership with ' . c('site_name'), 'photo') ?><h2><?= ct('partners_gain_title') ?></h2><ul class="tick"><?php foreach (clines('partners_gain_list') as $li): ?><li><?= e($li) ?></li><?php endforeach; ?></ul></div></div></section>
<section class="<?= $logos ? '' : 'alt' ?>"><div class="wrap"><h2><?= ct('partners_why_title') ?></h2><br><div class="grid"><?php foreach ($why as [$k, $v]): ?><div class="card"><h3><?= e($k) ?></h3><p><?= e($v) ?></p></div><?php endforeach; ?></div>
<p style="margin-top:26px"><a class="btn" href="<?= url('contact') ?>"><?= ct('partners_btn') ?></a></p></div></section>
<?php require 'includes/footer.php'; ?>
