<?php
require_once __DIR__ . '/includes/config.php';
$title = 'About Us | ' . c('site_name'); $page = 'about';
$desc = 'Learn about YMEP: our vision, mission, core values and leadership structure. A youth empowerment organisation in Uganda.';
require 'includes/header.php';
$team = db()->query('SELECT name, role, bio, photo FROM team WHERE is_visible = 1 ORDER BY sort_order, id')->fetchAll();
$aboutImg = img(c('about_image'), 'About ' . c('site_name'), 'photo');
$vals = cpairs('about_values_list');
$lead = cpairs('about_lead_list');
page_hero('About Us', ct('about_subtitle'), 'about_banner');
?>
<section><div class="wrap two"><div><h2><?= ct('about_who_h') ?></h2><?= cparas('about_who_text') ?><h2 style="margin-top:22px"><?= ct('about_why_h') ?></h2><?= cparas('about_why_text') ?></div>
<div><?= $aboutImg ?: '<div class="quote">“We aspire to inspire before we expire.”</div>' ?></div></div></section>
<section class="alt"><div class="wrap two"><div class="card"><h2><?= ct('about_vision_h') ?></h2><p><?= ct('about_vision') ?></p></div>
<div class="card"><h2><?= ct('about_mission_h') ?></h2><p><?= ct('about_mission') ?></p></div></div></section>
<section><div class="wrap"><h2><?= ct('about_values_title') ?></h2><br><div class="grid"><?php foreach ($vals as $i => $v): ?><div class="card"><div class="ic"><?= $i + 1 ?></div><h3><?= e($v[0]) ?></h3><p><?= e($v[1]) ?></p></div><?php endforeach; ?></div></div></section>
<section class="dark"><div class="wrap"><h2><?= ct('about_approach_title') ?></h2><p class="lead"><?= hl(c('about_approach_text')) ?></p>
<div class="journey"><?php foreach (clines('about_journey') as $ji => $js): ?><?= $ji ? '<i>→</i>' : '' ?><span><?= e($js) ?></span><?php endforeach; ?></div></div></section>
<?php if ($team): ?><section><div class="wrap"><h2><?= ct('about_team_title') ?></h2><br><div class="grid team"><?php foreach ($team as $t): ?><div class="card tcard"><?php if ($im = img($t['photo'], $t['name'], 'avatar', true)): echo $im; else: ?><div class="avatar ph"><?= e(mb_strtoupper(mb_substr($t['name'], 0, 1))) ?></div><?php endif; ?><h3><?= e($t['name']) ?></h3><p class="role"><?= e($t['role']) ?></p><?php if ($t['bio']): ?><p><?= e($t['bio']) ?></p><?php endif; ?></div><?php endforeach; ?></div></div></section><?php endif; ?>
<section class="<?= $team ? 'alt' : '' ?>"><div class="wrap"><h2><?= ct('about_lead_title') ?></h2><p class="lead"><?= ct('about_lead_text') ?></p><br><div class="grid"><?php foreach ($lead as [$k, $v]): ?><div class="card"><h3><?= e($k) ?></h3><p><?= e($v) ?></p></div><?php endforeach; ?></div></div></section>
<section class="<?= $team ? '' : 'alt' ?>"><div class="wrap"><h2><?= ct('about_safe_title') ?></h2><p class="lead"><?= ct('about_safeguarding') ?></p></div></section>
<?php require 'includes/footer.php'; ?>
