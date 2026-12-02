<?php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
$id = (int)($_GET['id'] ?? 0); $err = '';
$p = ['title' => '', 'summary' => '', 'icon' => '', 'image' => '', 'details' => '', 'sort_order' => (int)db()->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM programmes')->fetchColumn(), 'is_visible' => 1];
if ($id) { $s = db()->prepare('SELECT * FROM programmes WHERE id = ?'); $s->execute([$id]); $p = $s->fetch() ?: null; if (!$p) { flash_set('That programme was not found.', 'err'); redirect('programmes.php'); } }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) $err = 'Your session expired. Please try again.';
    else {
        $p['title'] = trim($_POST['title'] ?? ''); $p['summary'] = trim($_POST['summary'] ?? ''); $p['icon'] = mb_substr(trim($_POST['icon'] ?? ''), 0, 3);
        $p['image'] = valid_media($_POST['image'] ?? ''); $p['details'] = clean_html($_POST['details'] ?? ''); $p['sort_order'] = (int)($_POST['sort_order'] ?? 0); $p['is_visible'] = post_bool('is_visible');
        if ($p['title'] === '' || mb_strlen($p['title']) > 150) $err = 'Please give the programme a name (up to 150 characters).';
        elseif ($p['summary'] === '' || mb_strlen($p['summary']) > 255) $err = 'Please write a short summary (up to 255 characters).';
        else {
            if ($p['icon'] === '') $p['icon'] = mb_strtoupper(mb_substr($p['title'], 0, 1));
            $a = [$p['title'], $p['summary'], $p['icon'], $p['image'], $p['details'], $p['sort_order'], $p['is_visible']];
            if ($id) db()->prepare('UPDATE programmes SET title=?, summary=?, icon=?, image=?, details=?, sort_order=?, is_visible=? WHERE id=?')->execute([...$a, $id]);
            else db()->prepare('INSERT INTO programmes (title, summary, icon, image, details, sort_order, is_visible, slug) VALUES (?,?,?,?,?,?,?,?)')->execute([...$a, unique_slug('programmes', $p['title'])]);
            flash_set('Saved. The programme is updated on the website.'); redirect('programmes.php');
        }
    }
}
adm_start($id ? 'Edit programme' : 'Add a programme', 'programmes'); ?>
<?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
<form method="post" data-dirty><?= csrf() ?><div class="card">
<?php f_text('title', 'Programme name', $p['title'], '', ['required' => true, 'max' => 150]);
f_area('summary', 'Short summary', $p['summary'], 'One or two sentences. Shown on the card (up to 255 characters).', 3, 255);
f_image('image', 'Programme picture (optional)', $p['image'], 'Shown on the programme card and its own page.'); ?>
<div class="cols"><?php f_text('icon', 'Icon letter (optional)', $p['icon'], 'One letter or symbol shown in the black circle if there is no picture.', ['max' => 3]);
f_text('sort_order', 'Order on the page', $p['sort_order'], 'Smaller numbers come first (1, 2, 3...).', ['type' => 'number']); ?></div>
<?php f_rich('details', 'Full description', $p['details'], 'Shown on the programme’s own page. Add what it offers, who it is for, and pictures.');
f_check('is_visible', 'Show this programme on the website', (bool)$p['is_visible']); ?></div>
<div class="sticky-save"><button class="abtn" type="submit">Save programme</button><a href="programmes.php">Cancel</a></div></form>
<?php adm_end();
