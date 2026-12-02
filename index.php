<?php
require_once __DIR__ . '/includes/config.php';
$title = c('site_name') . ' | Youth Empowerment in Uganda'; $page = '';
require 'includes/header.php';
$progs = db()->query('SELECT id, title, slug, summary, icon, image FROM programmes WHERE is_visible = 1 ORDER BY sort_order, id LIMIT 6')->fetchAll();
$posts = db()->query('SELECT title, slug, excerpt, category, image, published_at FROM posts WHERE ' . LIVE_POST . ' ORDER BY published_at DESC, id DESC LIMIT 3')->fetchAll();
$gal = db()->query('SELECT filename, caption, alt_text FROM media WHERE in_gallery = 1 ORDER BY id DESC LIMIT 6')->fetchAll();
$heroImg = img(c('home_hero_image'), 'Young people with ' . c('site_name'), 'hero-photo'); $whoImg = img(c('home_who_image'), 'About ' . c('site_name'), 'photo');
$stats = [];
foreach ([1, 2, 3] as $i) { $v = trim(c("home_stat{$i}_value")); if ($v === '') continue; preg_match('/^([\d.]+)(.*)$/u', $v, $m); $stats[] = ['num' => $m[1] ?? '', 'suf' => $m[2] ?? '', 'raw' => $v, 'label' => c("home_stat{$i}_label")]; }
?>
<?php
// Slider: slide 1 = main headline; slides 2-4 = their own headline (clear it to remove a slide). Missing pictures come from the picture library.
$lib = db()->query('SELECT filename FROM media ORDER BY id DESC LIMIT 12')->fetchAll(PDO::FETCH_COLUMN); $used = [];
$slides = []; $ov = (float)theme_get()['overlay_slider']; $ovL = max($ov, 58); /* the left side (behind the words) is always dark enough to read */
foreach ([1, 2, 3, 4] as $i) {
    $pic = $i === 1 ? c('home_hero_image') : c("home_slide{$i}_image");
    $ok = fn($f) => $f && preg_match('/^[A-Za-z0-9._-]+$/', $f) && is_file(UPLOAD_DIR . '/' . $f);
    $title = $i === 1 ? c('home_hero_title') : c("home_slide{$i}_title"); if ($i > 1 && trim($title) === '') continue;
    $text = $i === 1 ? c('home_hero_text') : c("home_slide{$i}_text");
    if (!$ok($pic)) { $pic = ''; foreach ($lib as $f) if (!in_array($f, $used, true) && $ok($f)) { $pic = $f; break; } }
    if ($pic) $used[] = $pic;
    $slides[] = ['pic' => $pic, 'title' => $title, 'text' => $text];
}
?>
<section class="hero slider" aria-roledescription="carousel" aria-label="Featured stories">
  <div class="slides">
  <?php foreach ($slides as $n => $s): $bg = $s['pic'] ? 'linear-gradient(90deg,#000000' . overlay_hex($ovL) . ',#000000' . overlay_hex($ov * 0.5) . ' 45%,#00000000 80%),url(\'' . e(img_url($s['pic'])) . '\')' : 'linear-gradient(135deg,var(--k),var(--k2))'; ?>
    <div class="slide<?= $n === 0 ? ' on' : '' ?>" role="group" aria-roledescription="slide" aria-label="Slide <?= $n + 1 ?> of <?= count($slides) ?>"><?php if ($s['pic']): ?><span class="pic-blur" style="background-image:url('<?= e(img_url($s['pic'])) ?>')"></span><?php endif; ?><span class="pic-main" style="background-image:<?= $bg ?>"></span><div class="wrap"><div class="slide-in">
      <<?= $n === 0 ? 'h1' : 'h2' ?> class="sl-title"><?= hl($s['title']) ?></<?= $n === 0 ? 'h1' : 'h2' ?>>
      <p><?= e($s['text']) ?></p>
      <a class="btn" href="<?= url('join') ?>"><?= ct('home_btn_join') ?></a><a class="btn btn-dark" href="<?= url('programmes') ?>"><?= ct('home_btn_prog') ?></a>
    </div></div></div>
  <?php endforeach; ?>
  </div>
  <?php if (count($slides) > 1): ?>
  <button type="button" class="sl-arrow sl-prev" aria-label="Previous slide">&#8249;</button><button type="button" class="sl-arrow sl-next" aria-label="Next slide">&#8250;</button>
  <div class="sl-dots"><?php foreach ($slides as $n => $s): ?><button type="button" class="<?= $n === 0 ? 'on' : '' ?>" aria-label="Go to slide <?= $n + 1 ?>"></button><?php endforeach; ?></div>
  <?php endif; ?>
</section>
<section><div class="wrap two">
  <div><h2><?= ct('home_who_title') ?></h2><div class="lead"><?= cparas('home_who_text') ?></div>
  <div class="journey"><?php foreach (clines('home_journey') as $ji => $js): ?><?= $ji ? '<i>→</i>' : '' ?><span><?= e($js) ?></span><?php endforeach; ?></div>
  <p style="margin-top:20px"><a class="btn btn-sm" href="<?= url('about') ?>"><?= ct('home_who_btn') ?></a></p></div>
  <div><?= $whoImg ?: '' ?><?php if (c('home_quote') !== ''): ?><div class="quote"><?= ct('home_quote') ?></div><?php endif; ?></div>
</div></section>
<?php if ($howSteps = cpairs('home_how_steps')): ?><section class="alt how"><div class="wrap"><div class="sec-head"><span class="eyebrow">Our way</span><h2><?= ct('home_how_title') ?></h2><p><?= ct('home_how_text') ?></p></div>
  <div class="steps"><?php foreach ($howSteps as $hi => $hs): ?><div class="step"><b><?= $hi + 1 ?></b><h3><?= e($hs[0]) ?></h3><p><?= e($hs[1]) ?></p></div><?php endforeach; ?></div></div></section><?php endif; ?>
<?php if ($stats): ?><section class="dark"><div class="wrap"><h2><?= ct('home_stats_title') ?></h2>
  <div class="stats"><?php foreach ($stats as $s): ?><div class="stat"><b<?= $s['num'] !== '' ? ' data-count="' . e($s['num']) . '" data-suffix="' . e($s['suf']) . '"' : '' ?>><?= e($s['raw']) ?></b><?= e($s['label']) ?></div><?php endforeach; ?></div>
  <?php if (c('home_stats_source') !== ''): ?><p style="text-align:center;margin-top:14px;opacity:.7"><?= ct('home_stats_source') ?></p><?php endif; ?></div></section><?php endif; ?>
<section><div class="wrap"><div class="sec-head"><span class="eyebrow">Programmes</span><h2><?= ct('home_what_title') ?></h2><p><?= ct('home_what_text') ?></p></div>
  <div class="grid"><?php foreach ($progs as $p): ?><a class="card pcard" href="<?= url('programmes/' . $p['slug']) ?>"><?php if ($im = img($p['image'], $p['title'], '', true)): ?><span class="cardimg"><?= $im ?></span><?php else: ?><div class="ic"><?= e($p['icon']) ?></div><?php endif; ?><h3><?= e($p['title']) ?></h3><p><?= e($p['summary']) ?></p></a><?php endforeach; ?></div>
  <p style="margin-top:26px"><a class="btn" href="<?= url('programmes') ?>"><?= ct('home_what_btn') ?></a></p></div></section>
<?php if ($posts): ?><section class="alt"><div class="wrap"><div class="sec-head"><span class="eyebrow">News</span><h2><?= ct('home_news_title') ?></h2></div><div class="grid"><?php foreach ($posts as $p) echo post_card($p); ?></div><p style="margin-top:26px"><a class="btn btn-sm" href="<?= url('blog') ?>"><?= ct('home_news_btn') ?></a></p></div></section><?php endif; ?>
<?php if ($gal): ?><section><div class="wrap"><div class="sec-head"><span class="eyebrow">Gallery</span><h2><?= ct('home_gal_title') ?></h2></div><div class="gal"><?php foreach ($gal as $g): ?><a href="<?= e(img_url($g['filename'])) ?>" data-cap="<?= e($g['caption']) ?>"><?= img($g['filename'], $g['alt_text'] ?: $g['caption'], '', true) ?></a><?php endforeach; ?></div><p style="margin-top:20px"><a class="btn btn-sm" href="<?= url('gallery') ?>"><?= ct('home_gal_btn') ?></a></p></div></section><?php endif; ?>
<?php $voices = []; foreach ([1, 2, 3] as $vi) if (trim(c("home_v{$vi}_text")) !== '') $voices[] = [c("home_v{$vi}_text"), c("home_v{$vi}_name")]; if ($voices): ?><section><div class="wrap"><div class="sec-head"><span class="eyebrow">Voices</span><h2><?= ct('home_voices_title') ?></h2></div>
  <div class="grid voices"><?php foreach ($voices as $v): ?><figure class="card voice"><blockquote><?= e($v[0]) ?></blockquote><figcaption><?= e($v[1]) ?></figcaption></figure><?php endforeach; ?></div></div></section><?php endif; ?>
<?php $pm = partner_marquee(); if ($pm): ?><section><div class="wrap"><div class="sec-head"><span class="eyebrow">Together</span><h2><?= ct('home_partners_title') ?></h2></div></div><?= $pm ?></section><?php endif; ?>
<section class="dark"><div class="wrap cta" style="text-align:center"><h2><?= ct('home_cta_title') ?></h2><p class="lead" style="margin:0 auto 22px"><?= ct('home_cta_text') ?></p><a class="btn" href="<?= url('join') ?>"><?= ct('home_cta_btn') ?></a></div></section>
<?php require 'includes/footer.php'; ?>
