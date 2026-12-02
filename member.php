<?php
// CREATE + UPDATE (prepared statements)
require __DIR__ . '/../includes/admin_ui.php'; admin_only();
$id = (int)($_GET['id'] ?? 0); $err = '';
$progs = db()->query('SELECT id, title FROM programmes ORDER BY sort_order, id')->fetchAll();
$m = ['full_name' => '', 'email' => '', 'phone' => '', 'district' => '', 'member_type' => 'Member', 'programme_id' => '', 'message' => '', 'status' => 'Pending'];
if ($id) { $s = db()->prepare('SELECT * FROM members WHERE id = ?'); $s->execute([$id]); $m = $s->fetch() ?: null; if (!$m) { flash_set('Not found.', 'err'); redirect('members.php'); } }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) $err = 'Your session expired. Please try again.';
    else {
        foreach (['full_name', 'email', 'phone', 'district', 'member_type', 'programme_id', 'message', 'status'] as $k) $m[$k] = trim($_POST[$k] ?? '');
        $pid = array_column($progs, 'id');
        if ($m['full_name'] === '' || !filter_var($m['email'], FILTER_VALIDATE_EMAIL)) $err = 'Name and a valid email are required.';
        elseif (!in_array((int)$m['programme_id'], $pid, true) || !in_array($m['member_type'], ['Member', 'Volunteer', 'Mentor'], true) || !in_array($m['status'], ['Pending', 'Approved', 'Rejected'], true)) $err = 'Please choose a programme, type and status.';
        else {
            $a = [$m['full_name'], $m['email'], $m['phone'] ?: null, $m['district'] ?: null, $m['member_type'], (int)$m['programme_id'], $m['message'], $m['status']];
            try {
                if ($id) db()->prepare('UPDATE members SET full_name=?, email=?, phone=?, district=?, member_type=?, programme_id=?, message=?, status=? WHERE id=?')->execute([...$a, $id]);
                else db()->prepare('INSERT INTO members (full_name, email, phone, district, member_type, programme_id, message, status) VALUES (?,?,?,?,?,?,?,?)')->execute($a);
                flash_set($id ? 'Member updated.' : 'Member added.'); redirect('members.php');
            } catch (PDOException $ex) { $err = $ex->getCode() === '23000' ? 'That email is already registered.' : 'Database error. Please try again.'; }
        }
    }
}
adm_start($id ? 'Edit member' : 'Add a member', 'members'); ?>
<?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
<form method="post" data-dirty><?= csrf() ?><div class="card" style="max-width:680px">
<?php f_text('full_name', 'Full name', $m['full_name'], '', ['required' => true, 'max' => 120]); f_text('email', 'Email', $m['email'], '', ['type' => 'email', 'required' => true, 'max' => 150]);
f_text('phone', 'Phone', $m['phone'], '', ['max' => 20]); f_text('district', 'District', $m['district'], '', ['max' => 80]);
f_select('member_type', 'Joined as', $m['member_type'], ['Member' => 'Member', 'Volunteer' => 'Volunteer', 'Mentor' => 'Mentor']);
f_select('programme_id', 'Programme', $m['programme_id'], ['' => '-- choose --'] + array_column($progs, 'title', 'id'));
f_select('status', 'Status', $m['status'], ['Pending' => 'Pending', 'Approved' => 'Approved', 'Rejected' => 'Rejected']);
f_area('message', 'Notes / message', $m['message'], '', 4); ?></div>
<div class="sticky-save"><button class="abtn" type="submit">Save</button><a href="members.php">Cancel</a></div></form>
<?php adm_end();
