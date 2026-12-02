<?php
// Add or edit one of the client's own pages
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
$id = (int)($_GET['id'] ?? 0); $err = '';
$p = ['title' => '', 'slug' => '', 'banner' => '', 'summary' => '', 'body' => '', 'status' => 'Published', 'in_menu' => 1, 'in_footer' => 0, 'sort_order' => 10];
if ($id) { $s = db()->prepare('SELECT * FROM pages WHERE id = ?'); $s->execute([$id]); $p = $s->fetch() ?: null; if (!$p) { flash_set('That page was not found.', 'err'); redirect('pages.php'); } }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) $err = 'Your session expired. Please try again.';
    else {
        $p['title'] = trim($_POST['title'] ?? ''); $p['banner'] = valid_media($_POST['banner'] ?? ''); $p['summary'] = mb_substr(trim($_POST['summary'] ?? ''), 0, 300);
        $p['body'] = clean_html($_POST['body'] ?? ''); $p['status'] = $_POST['status'] ?? 'Published'; $p['in_menu'] = isset($_POST['in_menu']) ? 1 : 0; $p['in_footer'] = isset($_POST['in_footer']) ? 1 : 0;
        $p['sort_order'] = max(0, min(999, (int)($_POST['sort_order'] ?? 10)));
        $want = trim($_POST['slug'] ?? ''); $slug = slugify($want !== '' ? $want : $p['title']);
        if ($p['title'] === '' || mb_strlen($p['title']) > 200) $err = 'Please give the page a title (up to 200 characters).';
        elseif ($slug === '') $err = 'Please use letters or numbers in the page address.';
        elseif (in_array($slug, reserved_slugs(), true)) $err = 'The address "' . $slug . '" is used by the website already. Please choose another one.';
        elseif (!in_array($p['status'], ['Published', 'Draft'], true)) $err = 'Please choose a valid status.';
        elseif (strip_text($p['body']) === '' && !str_contains($p['body'], '<img')) $err = 'Please write something in the page text.';
        else {
            $c = db()->prepare('SELECT COUNT(*) FROM pages WHERE slug = ? AND id <> ?'); $c->execute([$slug, $id]);
            if ((int)$c->fetchColumn()) $err = 'Another page already uses the address "' . $slug . '". Please choose another one.';
            else {
                $v = [$p['title'], $slug, $p['banner'], $p['summary'], $p['body'], $p['status'], $p['in_menu'], $p['in_footer'], $p['sort_order']];
                if ($id) db()->prepare('UPDATE pages SET title=?, slug=?, banner=?, summary=?, body=?, status=?, in_menu=?, in_footer=?, sort_order=? WHERE id=?')->execute([...$v, $id]);
                else db()->prepare('INSERT INTO pages (title, slug, banner, summary, body, status, in_menu, in_footer, sort_order) VALUES (?,?,?,?,?,?,?,?,?)')->execute($v);
                flash_set($p['status'] === 'Published' ? 'Saved. Your page is now on the website.' : 'Saved as a draft. Visitors cannot see it yet.'); redirect('pages.php');
            }
        }
        $p['slug'] = $want;
    }
}
adm_start($id ? 'Edit page' : 'Add a page', 'pages'); ?>
<?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
<form method="post" data-dirty><?= csrf() ?>
<div class="card">
<?php f_text('title', 'Page title', $p['title'], 'The big heading of the page and the name in the menu, e.g. Events.', ['required' => true, 'max' => 200]); ?>
<?php f_text('slug', 'Page address (optional)', $p['slug'], 'Letters and numbers only. Leave empty and we make it from the title. The page will be at /page/your-address', ['max' => 80]); ?>
<?php f_text('summary', 'Short line under the title (optional)', $p['summary'], 'Also shown in Google.', ['max' => 300]); ?>
<?php f_image('banner', 'Banner picture (optional)', $p['banner'], 'Wide photo behind the title. If empty, the shared banner is used.'); ?>
<?php f_rich('body', 'Page text', $p['body'], 'Use the buttons above the box to make headings, lists and links, or to add pictures inside the text.'); ?>
</div>
<div class="card"><h2 style="margin-top:0">Where should it show?</h2>
<?php f_check('in_menu', 'Show in the top menu', (bool)$p['in_menu']); f_check('in_footer', 'Show in the footer (bottom of every page)', (bool)$p['in_footer']); ?>
<div class="cols"><?php f_select('status', 'Status', $p['status'], ['Published' => 'Published (visible on the website)', 'Draft' => 'Draft (hidden, only you can see it)']);
f_text('sort_order', 'Menu order', (string)$p['sort_order'], 'Small numbers come first.', ['type' => 'number']); ?></div></div>
<div class="sticky-save"><button class="abtn" type="submit">Save page</button><a href="pages.php">Cancel</a></div></form>
<?php adm_end();
