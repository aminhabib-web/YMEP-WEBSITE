<?php
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
$id = (int)($_GET['id'] ?? 0); $err = '';
$p = ['title' => '', 'category' => 'News', 'status' => 'Published', 'published_at' => date('Y-m-d'), 'image' => '', 'excerpt' => '', 'body' => ''];
if ($id) { $s = db()->prepare('SELECT * FROM posts WHERE id = ?'); $s->execute([$id]); $p = $s->fetch() ?: null; if (!$p) { flash_set('That post was not found.', 'err'); redirect('posts.php'); } }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) $err = 'Your session expired. Please try again.';
    else {
        $p['title'] = trim($_POST['title'] ?? ''); $p['category'] = $_POST['category'] ?? 'News'; $p['status'] = $_POST['status'] ?? 'Published';
        $p['published_at'] = $_POST['published_at'] ?? ''; $p['image'] = valid_media($_POST['image'] ?? ''); $p['excerpt'] = trim($_POST['excerpt'] ?? '');
        $p['body'] = clean_html($_POST['body'] ?? '');
        $d = DateTime::createFromFormat('Y-m-d', $p['published_at']);
        if ($p['title'] === '' || mb_strlen($p['title']) > 200) $err = 'Please give the post a title (up to 200 characters).';
        elseif (strip_text($p['body']) === '' && !str_contains($p['body'], '<img')) $err = 'Please write something in the main text.';
        elseif (!in_array($p['category'], ['News', 'Blog', 'Event'], true) || !in_array($p['status'], ['Published', 'Draft'], true)) $err = 'Please choose a valid type and status.';
        elseif (!$d || $d->format('Y-m-d') !== $p['published_at']) $err = 'Please choose a valid date.';
        else {
            if ($p['excerpt'] === '') $p['excerpt'] = strip_text($p['body'], 200);
            $p['excerpt'] = mb_substr($p['excerpt'], 0, 300);
            if ($id) { db()->prepare('UPDATE posts SET title=?, category=?, status=?, published_at=?, image=?, excerpt=?, body=? WHERE id=?')->execute([$p['title'], $p['category'], $p['status'], $p['published_at'], $p['image'], $p['excerpt'], $p['body'], $id]); }
            else { db()->prepare('INSERT INTO posts (title, slug, category, status, published_at, image, excerpt, body) VALUES (?,?,?,?,?,?,?,?)')->execute([$p['title'], unique_slug('posts', $p['title']), $p['category'], $p['status'], $p['published_at'], $p['image'], $p['excerpt'], $p['body']]); }
            flash_set($p['status'] === 'Published' ? 'Saved. Your post is now on the website.' : 'Saved as a draft. Visitors cannot see it yet.'); redirect('posts.php');
        }
    }
}
adm_start($id ? 'Edit post' : 'Write a new post', 'posts'); ?>
<?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
<form method="post" data-dirty><?= csrf() ?>
<div class="card">
<?php f_text('title', 'Title', $p['title'], 'A short, clear headline.', ['required' => true, 'max' => 200]); ?>
<div class="cols3"><?php f_select('category', 'Type', $p['category'], ['News' => 'News', 'Blog' => 'Blog article', 'Event' => 'Event']);
f_select('status', 'Status', $p['status'], ['Published' => 'Published (visible on the website)', 'Draft' => 'Draft (hidden, only you can see it)']);
f_text('published_at', 'Date', $p['published_at'], '', ['type' => 'date', 'required' => true]); ?></div>
<?php f_image('image', 'Main picture (optional)', $p['image'], 'Shown at the top of the post and on the news list.'); ?>
<?php f_area('excerpt', 'Short summary (optional)', $p['excerpt'], 'Shown on the news list and in Google. If you leave it empty, we use the first words of your text.', 3, 300); ?>
<?php f_rich('body', 'Main text', $p['body'], 'Use the buttons above the box to make headings, lists and links, or to add pictures inside the text.'); ?>
</div>
<div class="sticky-save"><button class="abtn" type="submit">Save post</button><a href="posts.php">Cancel</a></div></form>
<?php adm_end();
