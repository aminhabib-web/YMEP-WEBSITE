<?php
// Receives an edited picture from the picture editor (or a "restore original" request) and answers with JSON.
require __DIR__ . '/../includes/config.php';
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
function fail(string $m, int $c = 400): void { http_response_code($c); echo json_encode(['ok' => false, 'error' => $m]); exit; }
if (!admin_ok()) fail('Please log in again.', 401);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Invalid request.', 405);
if (!csrf_ok()) fail('Your session expired. Please refresh the page and try again.', 403);
$id = (int)($_POST['id'] ?? 0); $do = $_POST['do'] ?? 'save';
$s = db()->prepare('SELECT filename FROM media WHERE id = ?'); $s->execute([$id]); $cur = $s->fetchColumn();
if (!$cur) fail('That picture was not found.', 404);
if (!function_exists('imagecreatetruecolor')) fail('This server has no image library (GD), so pictures cannot be edited here.', 500);
@ini_set('memory_limit', '512M');
$map = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
if ($do === 'restore') {
    $path = UPLOAD_DIR . '/originals/' . $cur;
    $info = is_file($path) ? @getimagesize($path) : false;
    if (!$info || !isset($map[$info[2]])) fail('The original picture is no longer available.', 404);
    $ext = $map[$info[2]]; $im = @['jpg' => 'imagecreatefromjpeg', 'png' => 'imagecreatefrompng', 'webp' => 'imagecreatefromwebp'][$ext]($path);
    if (!$im) fail('The original picture could not be read.', 500);
    $r = swap_media_file($id, $im, $ext, false);
} else {
    $f = $_FILES['file'] ?? null;
    if (!$f || ($f['error'] ?? 4) !== UPLOAD_ERR_OK) fail($f ? upload_error_text((int)$f['error']) : 'The picture was too big to send. Please try again.');
    if ($f['size'] > 12 * 1024 * 1024) fail('The edited picture is too big.');
    $info = @getimagesize($f['tmp_name']);
    if (!$info || !isset($map[$info[2]])) fail('That is not a valid picture.');
    if ($info[0] * $info[1] > 30000000) fail('That picture has too many pixels.');
    $ext = $map[$info[2]]; $im = @['jpg' => 'imagecreatefromjpeg', 'png' => 'imagecreatefrompng', 'webp' => 'imagecreatefromwebp'][$ext]($f['tmp_name']);
    if (!$im) fail('That picture looks damaged.');
    $r = swap_media_file($id, $im, $ext, true);
}
if (!$r['ok']) fail($r['error'], 500);
flash_set($do === 'restore' ? 'The original picture was restored everywhere it is used.' : 'Picture saved. It is updated everywhere it is used.');
echo json_encode(['ok' => true, 'redirect' => url('admin/gallery.php')]);
