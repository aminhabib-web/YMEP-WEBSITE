<?php
require 'includes/config.php';
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /includes/\n\nSitemap: " . site_origin() . BASE_URL . "/sitemap.xml\n";
