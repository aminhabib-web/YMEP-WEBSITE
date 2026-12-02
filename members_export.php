<?php
// Download members as a CSV file that opens in Excel
require __DIR__ . '/../includes/config.php'; admin_only();
$st = $_GET['status'] ?? ''; $sql = 'SELECT m.full_name, m.email, m.phone, m.district, m.member_type, m.status, p.title AS programme, m.created_at, m.message FROM members m INNER JOIN programmes p ON p.id = m.programme_id'; $a = [];
if (in_array($st, ['Pending', 'Approved', 'Rejected'], true)) { $sql .= ' WHERE m.status = ?'; $a[] = $st; }
$s = db()->prepare($sql . ' ORDER BY m.created_at DESC'); $s->execute($a);
header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="ymep-members-' . date('Y-m-d') . '.csv"');
$o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
fputcsv($o, ['Name', 'Email', 'Phone', 'District', 'Type', 'Status', 'Programme', 'Registered', 'Message']);
$safe = fn($v) => (is_string($v) && $v !== '' && strpbrk($v[0], "=+-@\t\r") !== false) ? "'" . $v : $v;   // stop spreadsheet formula injection
foreach ($s as $r) fputcsv($o, array_map($safe, array_values($r)));
