<?php
// Colours & Look: the client picks brand colours and how dark the picture overlays are. Saved in site_content.
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
$def = theme_defaults(); $cur = theme_get(); $err = '';
$presets = [
    ['YMEP Yellow & Black', '#F8F70A', '#0A0A0A', '#1A1A1A', '#F4F4F2'], ['Sunshine Orange', '#FFA726', '#1A1109', '#241A10', '#FFF6EA'],
    ['Fresh Green', '#66D17A', '#0B2A14', '#17301F', '#EFF8F1'], ['Sky Blue', '#4FC3F7', '#0B1F3A', '#14263F', '#EEF6FB'],
    ['Rose Pink', '#F48FB1', '#3B0A24', '#2A1620', '#FCF0F4'], ['Gold & Navy', '#FFC72C', '#0B1F3A', '#14263F', '#F6F3EA'],
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) $err = 'Your session expired. Please try again.';
    elseif (($_POST['do'] ?? '') === 'reset') {
        $in = implode(',', array_fill(0, count($def), '?')); db()->prepare("DELETE FROM site_content WHERE ckey IN ($in)")->execute(array_keys($def));
        c_all(true); flash_set('The original YMEP colours were restored.'); redirect('colours.php');
    } else {
        $new = [];
        foreach ($def as $k => $v) {
            $x = trim((string)($_POST[$k] ?? ''));
            if (str_starts_with($k, 'color_')) { if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $x)) { $err = 'One of the colours is not valid. Please pick it again.'; break; } $x = strtoupper($x); }
            elseif ($k === 'pic_fit') $x = $x === 'whole' ? 'whole' : 'fill';
            else $x = (string)max(0, min(85, (int)$x));
            $new[$k] = $x;
        }
        if (!$err && contrast_ratio($new['color_main'], $new['color_dark']) < 3) $err = 'The main colour and the dark colour are too close. Buttons would be hard to read. Please choose colours that are more different.';
        if (!$err && contrast_ratio($new['color_text'], '#FFFFFF') < 4.5) $err = 'The text colour is too light to read on a white page. Please choose a darker text colour.';
        if (!$err) {
            $st = db()->prepare('REPLACE INTO site_content (ckey, cvalue) VALUES (?, ?)'); foreach ($new as $k => $v) $st->execute([$k, $v]);
            c_all(true); flash_set('Saved. Your new colours are now on the website.'); redirect('colours.php');
        }
        $cur = $new;
    }
}
adm_start('Colours &amp; Look', 'colours', 'Choose the colours of your website and how dark the pictures behind the words are. Try a ready-made set or pick your own.'); ?>
<?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
<form method="post" data-dirty id="colform"><?= csrf() ?>
<div class="cols" style="align-items:flex-start">
<div class="card">
  <h2 style="margin-top:0">1. Pick a ready-made set</h2>
  <div class="presets"><?php foreach ($presets as $p): ?><button type="button" class="preset" data-set='<?= e(json_encode(array_slice($p, 1))) ?>' title="<?= e($p[0]) ?>"><span class="sw"><i style="background:<?= e($p[1]) ?>"></i><i style="background:<?= e($p[2]) ?>"></i><i style="background:<?= e($p[4]) ?>"></i></span><?= e($p[0]) ?></button><?php endforeach; ?></div>
  <h2>2. Or choose each colour</h2>
  <?php foreach ([['color_main', 'Main colour', 'Buttons, highlights, the line under the menu. Choose a bright colour.'], ['color_dark', 'Dark colour', 'Headings, footer, dark sections and the words on buttons.'], ['color_text', 'Text colour', 'Normal paragraph text. Keep it dark.'], ['color_light', 'Light background', 'Soft background behind some sections.']] as [$k, $lab, $help]): ?>
  <div class="field colrow"><label for="f_<?= $k ?>"><?= $lab ?></label><div class="pick"><input type="color" id="f_<?= $k ?>" name="<?= $k ?>" value="<?= e(strtolower($cur[$k])) ?>"><input type="text" class="hex" data-for="<?= $k ?>" value="<?= e($cur[$k]) ?>" maxlength="7" aria-label="<?= $lab ?> code"></div><span class="help"><?= $help ?></span></div>
  <?php endforeach; ?>
  <h2>3. How dark are the pictures behind words?</h2>
  <div class="field"><label for="f_overlay_slider">Home page slider: <b id="v_overlay_slider"><?= (int)$cur['overlay_slider'] ?></b>%</label><input type="range" id="f_overlay_slider" name="overlay_slider" min="0" max="85" value="<?= (int)$cur['overlay_slider'] ?>"><span class="help">Lower = brighter picture. The words stay readable thanks to a soft shadow.</span></div>
  <div class="field"><label for="f_overlay_banner">Page banners: <b id="v_overlay_banner"><?= (int)$cur['overlay_banner'] ?></b>%</label><input type="range" id="f_overlay_banner" name="overlay_banner" min="0" max="85" value="<?= (int)$cur['overlay_banner'] ?>"><span class="help">The picture behind each page title (About, Programmes and so on).</span></div>
  <div class="field"><label for="f_pic_fit">How big pictures are shown (slider and page banners)</label><select id="f_pic_fit" name="pic_fit"><option value="fill"<?= $cur['pic_fit'] === 'fill' ? ' selected' : '' ?>>Fill the whole banner (best look; sides or top may be cut)</option><option value="whole"<?= $cur['pic_fit'] === 'whole' ? ' selected' : '' ?>>Show the WHOLE picture (soft blurred sides if the shape is different)</option></select><span class="help">To choose exactly which part shows, open Gallery &rarr; Edit picture and crop it to a Wide banner.</span></div>
  <div id="warn" class="flash err" style="display:none"></div>
  <div class="sticky-save"><button class="abtn" type="submit">Save colours</button></div>
</div>
<div class="card prev-card" style="position:sticky;top:14px">
  <h2 style="margin-top:0">Live preview</h2>
  <div id="prev" class="prev">
    <div class="p-head"><b>YMEP</b><span>Home&nbsp; About&nbsp; Contact</span></div>
    <div class="p-hero"><div class="p-ov"></div><div class="p-txt"><h3>Empowering Young Minds. <em>Creating Opportunities.</em></h3><span class="p-btn">Join Us Today</span></div></div>
    <div class="p-body"><h4>Our Programmes</h4><p>Practical training, mentorship and career guidance for young people.</p><div class="p-card">Mentorship</div><a class="p-link">Read more &rarr;</a></div>
    <div class="p-foot">Footer</div>
  </div>
  <p class="help" style="margin-top:10px">This is a small sample. The real pages change after you press Save.</p>
</div></div></form>
<form method="post" data-confirm="Go back to the original yellow and black colours?" style="margin-top:14px"><?= csrf() ?><input type="hidden" name="do" value="reset"><button class="linkbtn">Restore the original YMEP colours</button></form>
<script>
(function(){
  const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
  const keys=['color_main','color_dark','color_text','color_light'], prev=$('#prev'), warn=$('#warn');
  const hex=h=>/^#[0-9a-f]{6}$/i.test(h);
  const rgb=h=>[1,3,5].map(i=>parseInt(h.substr(i,2),16));
  const lum=h=>{const l=rgb(h).map(v=>{v/=255;return v<=.03928?v/12.92:Math.pow((v+.055)/1.055,2.4)});return .2126*l[0]+.7152*l[1]+.0722*l[2]};
  const ratio=(a,b)=>{const x=lum(a),y=lum(b);return (Math.max(x,y)+.05)/(Math.min(x,y)+.05)};
  const dk=h=>{let f=.42,o=h;for(let i=0;i<12;i++){const c=rgb(h).map(v=>Math.max(0,Math.min(255,Math.round(v*f))));o='#'+c.map(v=>v.toString(16).padStart(2,'0')).join('');if(ratio(o,'#ffffff')>=5)break;f-=.04}return o};
  const val=k=>$('#f_'+k).value;
  function update(){
    const m=val('color_main'),k=val('color_dark'),t=val('color_text'),l=val('color_light');
    const so=+val('overlay_slider'),bo=+val('overlay_banner');
    prev.style.setProperty('--y',m);prev.style.setProperty('--k',k);prev.style.setProperty('--k2',t);prev.style.setProperty('--g',l);prev.style.setProperty('--ydk',dk(m));
    prev.style.setProperty('--ov',(so/100).toFixed(2));
    $('#v_overlay_slider').textContent=so;$('#v_overlay_banner').textContent=bo;
    $$('.hex').forEach(h=>{if(document.activeElement!==h)h.value=val(h.dataset.for).toUpperCase()});
    const msgs=[];const r1=ratio(m,k),r2=ratio(t,'#ffffff');
    if(r1<3)msgs.push('The main colour and the dark colour are too close, so button words will be hard to read.');
    else if(r1<4.5)msgs.push('Tip: make the main colour a little brighter or the dark colour darker so button words are easier to read.');
    if(r2<4.5)msgs.push('The text colour is too light to read comfortably on a white page.');
    warn.style.display=msgs.length?'block':'none';warn.textContent=msgs.join(' ');
  }
  keys.concat(['overlay_slider','overlay_banner']).forEach(k=>$('#f_'+k).addEventListener('input',update));
  $$('.hex').forEach(h=>h.addEventListener('input',()=>{let v=h.value.trim();if(v[0]!=='#')v='#'+v;if(hex(v)){$('#f_'+h.dataset.for).value=v.toLowerCase();update()}}));
  $$('.preset').forEach(b=>b.addEventListener('click',()=>{const s=JSON.parse(b.dataset.set);keys.forEach((k,i)=>$('#f_'+k).value=s[i].toLowerCase());update();}));
  update();
})();
</script>
<?php adm_end();
