<?php
// AJAX endpoint used by the picture picker: GET ?list=1 -> pictures, POST file[] -> upload
require __DIR__ . '/../includes/config.php';
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
if (!admin_ok()) { http_response_code(401); echo json_encode(['error' => 'Please log in again.']); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $rows = db()->query('SELECT filename, original_name FROM media ORDER BY id DESC LIMIT 300')->fetchAll(); $out = [];
    foreach ($rows as $r) $out[] = ['file' => $r['filename'], 'name' => $r['original_name'], 'thumb' => is_file(UPLOAD_DIR . '/thumbs/' . $r['filename']) ? 'uploads/thumbs/' . $r['filename'] : 'uploads/' . $r['filename']];
    echo json_encode(['files' => $out]); exit;
}
if (!csrf_ok()) { http_response_code(403); echo json_encode(['error' => 'Your session expired. Please refresh the page and try again.']); exit; }
if (empty($_FILES['file'])) { echo json_encode(['error' => 'The picture was too big to send (this server allows ' . ini_get('post_max_size') . 'B at a time). Please choose a smaller picture.']); exit; }
$list = []; $f = $_FILES['file'];
if (is_array($f['name'])) { foreach ($f['name'] as $i => $n) $list[] = ['name' => $n, 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]]; } else $list[] = $f;
$res = [];
foreach (array_slice($list, 0, 20) as $one) { $r = save_upload($one); $res[] = $r + ['name' => $one['name']]; }
echo json_encode(['files' => $res]);
