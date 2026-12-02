<?php
// Picture editor: brighten, adjust colours, rotate and crop a picture so it fits the website. Works in the browser; the result is saved by photo_save.php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
$id = (int)($_GET['id'] ?? 0); $s = db()->prepare('SELECT * FROM media WHERE id = ?'); $s->execute([$id]); $m = $s->fetch();
if (!$m || preg_match('/\.gif$/i', $m['filename'])) { flash_set($m ? 'Animated GIF pictures cannot be edited here.' : 'That picture was not found.', 'err'); redirect('gallery.php'); }
$ext = strtolower(pathinfo($m['filename'], PATHINFO_EXTENSION)); $hasOrig = is_file(UPLOAD_DIR . '/originals/' . $m['filename']);
adm_start('Edit picture', 'gallery', 'Make the picture brighter, rotate it, or crop it so it fits well on the website. Nothing changes until you press <b>Save picture</b>.'); ?>
<div id="pe" data-id="<?= $id ?>" data-src="<?= e(url('uploads/' . $m['filename'])) ?>" data-ext="<?= e($ext) ?>" data-gallery="<?= e(url('admin/gallery.php')) ?>">
<div class="pe-grid">
  <div class="card pe-main">
    <h2 style="margin-top:0">Choose the part to keep <small class="help" style="display:inline">(drag the frame)</small></h2>
    <div class="stage" id="stage"><canvas id="view" aria-label="Your picture"></canvas><div class="crop" id="crop" tabindex="0" aria-label="Crop frame: drag to move"></div></div>
    <p class="help" id="size"></p>
    <h2>Result</h2>
    <canvas id="out" aria-label="Result preview"></canvas>
  </div>
  <div class="card pe-side">
    <button type="button" class="abtn dark" id="auto">&#10024; Auto-improve</button>
    <div class="field"><label for="b">Brightness <b id="bv">0</b></label><input type="range" id="b" min="-60" max="60" value="0"></div>
    <div class="field"><label for="c">Contrast <b id="cv">0</b></label><input type="range" id="c" min="-50" max="50" value="0"></div>
    <div class="field"><label for="s">Colour strength <b id="sv">0</b></label><input type="range" id="s" min="-100" max="100" value="0"></div>
    <label class="check"><input type="checkbox" id="bw"> Black &amp; white</label>
    <h3>Turn</h3>
    <div class="pe-btns"><button type="button" class="abtn sm" id="rl">&#8634; Left</button><button type="button" class="abtn sm" id="rr">&#8635; Right</button><button type="button" class="abtn sm" id="fl">&#8596; Flip</button></div>
    <h3>Fit the picture to</h3>
    <div class="field"><select id="ratio"><option value="free">Keep its own shape</option><option value="1.7778">Wide banner (16:9)</option><option value="3">Extra wide strip (3:1)</option><option value="1">Square</option><option value="0.8">Tall (4:5)</option></select></div>
    <div class="field"><label for="z">Zoom in <b id="zv">100</b>%</label><input type="range" id="z" min="100" max="300" value="100"></div>
    <div class="pe-btns"><button type="button" class="abtn sm" id="reset">Reset changes</button></div>
    <hr>
    <button type="button" class="abtn" id="save">Save picture</button>
    <a class="abtn sm dark" href="gallery.php" style="margin-top:8px">Cancel</a>
    <p class="help" id="msg" role="status"></p>
    <?php if ($hasOrig): ?><hr><button type="button" class="linkbtn" id="restore">Restore the original picture</button><span class="help">You edited this picture before. This brings back the picture you first uploaded.</span><?php endif; ?>
  </div>
</div></div>
<script src="<?= url('assets/js/photo-edit.js') ?>"></script>
<?php adm_end();
