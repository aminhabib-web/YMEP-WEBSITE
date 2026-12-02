<?php
// READ (list with INNER JOIN + search/filter), quick approve/reject, DELETE
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $id = (int)($_POST['id'] ?? 0); $do = $_POST['do'] ?? '';
    if ($do === 'delete') { db()->prepare('DELETE FROM members WHERE id = ?')->execute([$id]); flash_set('Member deleted.'); }
    elseif (in_array($do, ['Approved', 'Rejected', 'Pending'], true)) { db()->prepare('UPDATE members SET status = ? WHERE id = ?')->execute([$do, $id]); flash_set('Marked as ' . $do . '.'); }
    redirect('members.php' . (!empty($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
}
$q = trim($_GET['q'] ?? ''); $st = $_GET['status'] ?? '';
$sql = 'SELECT m.id, m.full_name, m.email, m.phone, m.district, m.member_type, m.status, m.created_at, p.title AS programme
        FROM members m INNER JOIN programmes p ON p.id = m.programme_id WHERE (m.full_name LIKE :q1 OR m.email LIKE :q2)';
$args = [':q1' => "%$q%", ':q2' => "%$q%"];
if (in_array($st, ['Pending', 'Approved', 'Rejected'], true)) { $sql .= ' AND m.status = :s'; $args[':s'] = $st; }
$stmt = db()->prepare($sql . ' ORDER BY m.created_at DESC'); $stmt->execute($args); $rows = $stmt->fetchAll();
adm_start('Members &amp; Volunteers', 'members', 'People who registered on the Join Us page. Approve them, edit their details, or download the list for Excel.'); ?>
<div class="row"><form method="get" class="filters"><input type="text" name="q" placeholder="Search name or email" value="<?= e($q) ?>"><select name="status"><option value="">All statuses</option><?php foreach (['Pending', 'Approved', 'Rejected'] as $s): ?><option <?= $st === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select><button class="abtn sm">Filter</button></form>
<div class="actions"><a class="abtn sm dark" href="members_export.php<?= $st ? '?status=' . urlencode($st) : '' ?>">Download list (Excel/CSV)</a><a class="abtn" href="member.php">+ Add a member</a></div></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Name</th><th>Contact</th><th>Type</th><th>Programme</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><b><?= e($r['full_name']) ?></b><br><small><?= e($r['district']) ?></small></td><td><?= e($r['email']) ?><br><small><?= e($r['phone']) ?></small></td><td><?= e($r['member_type']) ?></td><td><?= e($r['programme']) ?></td><td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td><td class="nowrap"><?= e(substr($r['created_at'], 0, 10)) ?></td>
<td><div class="actions"><?php if ($r['status'] !== 'Approved'): ?><form method="post"><?= csrf() ?><input type="hidden" name="do" value="Approved"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm">Approve</button></form><?php endif; ?>
<?php if ($r['status'] !== 'Rejected'): ?><form method="post"><?= csrf() ?><input type="hidden" name="do" value="Rejected"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm dark">Reject</button></form><?php endif; ?>
<a class="abtn sm dark" href="member.php?id=<?= (int)$r['id'] ?>">Edit</a>
<form method="post" data-confirm="Delete this member permanently?"><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="abtn sm danger">Delete</button></form></div></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="7" class="empty">No members found.</td></tr><?php endif; ?></tbody></table></div>
<?php adm_end();
