<?php
// Builds sitemap.xml automatically from the pages, posts and programmes in the database
require 'includes/config.php';
header('Content-Type: application/xml; charset=utf-8');
$o = site_origin() . BASE_URL; $u = [];
foreach (['', 'about', 'programmes', 'blog', 'gallery', 'partners', 'join', 'contact'] as $p) $u[] = [$o . '/' . $p, null];
foreach (db()->query('SELECT slug FROM programmes WHERE is_visible = 1')->fetchAll() as $r) $u[] = [$o . '/programmes/' . $r['slug'], null];
foreach (custom_pages() as $r) $u[] = [$o . '/page/' . $r['slug'], null];
foreach (db()->query('SELECT slug, published_at FROM posts WHERE ' . LIVE_POST . ' ORDER BY published_at DESC')->fetchAll() as $r) $u[] = [$o . '/blog/' . $r['slug'], $r['published_at']];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($u as [$loc, $d]) echo '<url><loc>' . e(rtrim($loc, '/') === $o ? $o . '/' : $loc) . '</loc>' . ($d ? '<lastmod>' . e($d) . '</lastmod>' : '') . "</url>\n";
echo '</urlset>';
