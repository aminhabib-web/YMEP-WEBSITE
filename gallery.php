<?php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {   // everything together was bigger than the server allows
        flash_set('Those pictures are too big to send all at once (this server allows ' . ini_get('post_max_size') . 'B at a time). Please upload fewer pictures at a time.', 'err'); redirect('gallery.php');
    }
    if (!csrf_ok()) { flash_set('Your session expired. Please try again.', 'err'); redirect('gallery.php'); }
    $do = $_POST['do'] ?? '';
    if ($do === 'upload') {
        $f = $_FILES['file'] ?? null; $ok = 0; $errs = [];
        if (!$f) $errs[] = 'The pictures were too big for the server. Try fewer or smaller pictures.';
        else { $n = is_array($f['name']) ? count($f['name']) : 1;
            for ($i = 0; $i < min($n, 20); $i++) {
                $one = is_array($f['name']) ? ['name' => $f['name'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]] : $f;
                if ($one['error'] === UPLOAD_ERR_NO_FILE) continue;
                $r = save_upload($one);
                if ($r['ok']) { $ok++; if (isset($_POST['to_gallery'])) db()->prepare('UPDATE media SET in_gallery = 1 WHERE id = ?')->execute([$r['id']]); } else $errs[] = $one['name'] . ': ' . $r['error'];
            } }
        if ($ok) flash_set($ok . ' picture(s) uploaded.' . ($errs ? ' Some failed: ' . implode(' ', $errs) : '')); else flash_set($errs ? implode(' ', $errs) : 'Please choose a picture first.', 'err');
    } elseif ($do === 'save') {
        db()->prepare('UPDATE media SET alt_text = ?, caption = ?, in_gallery = ? WHERE id = ?')->execute([mb_substr(trim($_POST['alt_text'] ?? ''), 0, 200), mb_substr(trim($_POST['caption'] ?? ''), 0, 255), post_bool('in_gallery'), (int)($_POST['id'] ?? 0)]); flash_set('Saved.');
    } elseif ($do === 'delete') { delete_media((int)($_POST['id'] ?? 0)); flash_set('Picture deleted.'); }
    redirect('gallery.php' . (isset($_GET['show']) ? '?show=' . urlencode($_GET['show']) : ''));
}
$show = $_GET['show'] ?? ''; $rows = db()->query('SELECT * FROM media ' . ($show === 'gallery' ? 'WHERE in_gallery = 1 ' : '') . 'ORDER BY id DESC')->fetchAll();
adm_start('Gallery &amp; Pictures', 'gallery', 'All your pictures live here. Tick “Show on Gallery page” for pictures you want visitors to see in the public Gallery.'); ?>
<form method="post" enctype="multipart/form-data" class="card"><?= csrf() ?><input type="hidden" name="do" value="upload"><h2 style="margin-top:0">Upload pictures</h2>
<div class="field"><input type="file" name="file[]" accept="image/*" multiple required data-shrink><span class="help">You can pick many pictures at once (JPG, PNG, GIF or WEBP). Big photos are shrunk automatically so the website stays fast.</span></div>
<?php f_check('to_gallery', 'Also show these on the public Gallery page', true); ?><button class="abtn" type="submit">Upload</button></form>
<div class="tabs"><a href="gallery.php" class="<?= $show === '' ? 'on' : '' ?>">All pictures (<?= (int)db()->query('SELECT COUNT(*) FROM media')->fetchColumn() ?>)</a><a href="?show=gallery" class="<?= $show === 'gallery' ? 'on' : '' ?>">On the Gallery page</a></div>
<div class="mgrid"><?php foreach ($rows as $r): ?><div class="mitem"><img loading="lazy" alt="" src="<?= e(img_url($r['filename'], true)) ?>"><div class="mb">
<form method="post" style="display:contents"><?= csrf() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
<input type="text" name="caption" value="<?= e($r['caption']) ?>" placeholder="Caption (shown under the picture)" maxlength="255" aria-label="Caption">
<input type="text" name="alt_text" value="<?= e($r['alt_text']) ?>" placeholder="Describe the picture (for Google &amp; blind visitors)" maxlength="200" aria-label="Description">
<label class="check"><input type="checkbox" name="in_gallery" value="1" <?= $r['in_gallery'] ? 'checked' : '' ?>> Show on Gallery page</label><button class="abtn sm">Save</button></form>
<?php if (!preg_match('/\.gif$/i', $r['filename'])): ?><a class="abtn sm dark" href="photo.php?id=<?= (int)$r['id'] ?>">&#127912; Edit picture</a><?php endif; ?>
<form method="post" data-confirm="Delete this picture? If it is used on a page, it will disappear from there."><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="linkbtn">Delete picture</button></form>
<span class="meta"><?= (int)$r['width'] ?>×<?= (int)$r['height'] ?> px · <?= (int)$r['size_kb'] ?> KB</span></div></div>
<?php endforeach; if (!$rows): ?><p class="empty">No pictures yet. Upload your first picture above.</p><?php endif; ?></div>
<?php adm_end();
