<?php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
$defs = content_defaults(); $groups = [];
foreach ($defs as $k => $d) $groups[$d[0]][] = $k;
$g = $_GET['g'] ?? array_key_first($groups); if (!isset($groups[$g])) $g = array_key_first($groups);
$pages = ['Home page' => '', 'About page' => 'about', 'Programmes page' => 'programmes', 'Partners page' => 'partners', 'News & Blog page' => 'blog', 'Gallery page' => 'gallery', 'Join Us page' => 'join', 'Contact page' => 'contact', 'Contact & Social' => 'contact', 'Whole site' => ''];
$err = ''; $vals = [];
foreach ($groups[$g] as $k) $vals[$k] = c($k);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) $err = 'Your session expired. Please try again.';
    elseif (($_POST['do'] ?? '') === 'reset') {
        $in = implode(',', array_fill(0, count($groups[$g]), '?')); db()->prepare("DELETE FROM site_content WHERE ckey IN ($in)")->execute($groups[$g]);
        flash_set('The original text was restored for “' . $g . '”.'); redirect('content.php?g=' . urlencode($g));
    } else {
        foreach ($groups[$g] as $k) {
            [, $label, $type] = $defs[$k]; $v = trim((string)($_POST[$k] ?? ''));
            if ($type === 'image') $v = (string)valid_media($v);
            elseif ($type === 'textarea') $v = mb_substr(str_replace("\r\n", "\n", $v), 0, 4000);
            else $v = mb_substr($v, 0, 500);
            if ($type === 'url' && $v !== '') {
                if (!preg_match('#^https?://[^\s"<>]+$#i', $v)) $err = '“' . $label . '” must be a full link starting with https://';
                if ($k === 'map_url' && !preg_match('#^https://(www\.google\.com/maps/embed|maps\.google\.com/)#i', $v)) $err = 'The map link must be the embed link from Google Maps (Share > Embed a map).';
            }
            if ($k === 'site_email' && !filter_var($v, FILTER_VALIDATE_EMAIL)) $err = 'Please enter a valid email address.';
            if ($k === 'site_whatsapp') $v = preg_replace('/\D+/', '', $v);
            $vals[$k] = $v;
        }
        if (!$err) {
            $st = db()->prepare('REPLACE INTO site_content (ckey, cvalue) VALUES (?, ?)'); foreach ($vals as $k => $v) $st->execute([$k, $v]);
            c_all(true); flash_set('Saved. Your changes are now on the website.'); redirect('content.php?g=' . urlencode($g));
        }
    }
}
adm_start('Page Text &amp; Pictures', 'content', 'Change the words and pictures on each page. Pick a page below, edit, then press Save.'); ?>
<div class="tabs"><?php foreach ($groups as $name => $_): ?><a href="?g=<?= urlencode($name) ?>" class="<?= $name === $g ? 'on' : '' ?>"><?= e($name) ?></a><?php endforeach; ?></div>
<?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
<form method="post" data-dirty><?= csrf() ?><div class="card"><?php
foreach ($groups[$g] as $k) { [, $label, $type, , $help] = $defs[$k];
    if ($type === 'image') f_image($k, $label, $vals[$k], $help);
    elseif ($type === 'textarea') f_area($k, $label, $vals[$k], $help, 4);
    else f_text($k, $label, $vals[$k], $help, ['type' => $type === 'url' ? 'url' : 'text', 'max' => 500]);
} ?></div>
<div class="sticky-save"><button class="abtn" type="submit">Save changes</button><?php if (isset($pages[$g]) ): ?><a class="abtn sm dark" target="_blank" rel="noopener" href="<?= e(url($pages[$g])) ?>">View this page</a><?php endif; ?>
<button class="linkbtn" type="submit" name="do" value="reset" formnovalidate onclick="return confirm('Restore the original wording for this page? Your changes on this tab will be lost.')">Restore original text</button></div></form>
<?php adm_end();
