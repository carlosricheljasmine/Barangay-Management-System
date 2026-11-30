<?php
require_once 'includes/auth.php'; require_login(); verify_csrf();
$action=$_GET['action'] ?? 'list'; $id=(int)($_GET['id'] ?? 0); $item=[];
if ($action==='delete' && $id) { $pdo->prepare("DELETE FROM certificate_requests WHERE id=?")->execute([$id]); flash('Certificate Requests record deleted.'); header('Location: certificates.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data=[]; $data['resident_name']=trim($_POST['resident_name'] ?? ''); $data['certificate_type']=trim($_POST['certificate_type'] ?? ''); $data['purpose']=trim($_POST['purpose'] ?? ''); $data['request_date']=trim($_POST['request_date'] ?? ''); $data['status']=trim($_POST['status'] ?? ''); 
    if (!empty($_POST['id'])) { $data['id']=(int)$_POST['id']; $vals=array_values($data); $vals[]=$data['id']; $pdo->prepare("UPDATE certificate_requests SET resident_name=?,certificate_type=?,purpose=?,request_date=?,status=? WHERE id=?")->execute($vals); flash('Certificate Requests record updated.'); }
    else { $pdo->prepare("INSERT INTO certificate_requests (resident_name,certificate_type,purpose,request_date,status) VALUES (?,?,?,?,?)")->execute(array_values($data)); flash('Certificate Requests record added.'); }
    header('Location: certificates.php'); exit;
}
if ($action==='edit' && $id) { $st=$pdo->prepare("SELECT * FROM certificate_requests WHERE id=?"); $st->execute([$id]); $item=$st->fetch() ?: []; $action='add'; }
$search=trim($_GET['q'] ?? '');
if ($search) { $st=$pdo->prepare("SELECT * FROM certificate_requests WHERE resident_name LIKE ? ORDER BY id DESC"); $st->execute(["%$search%"]); }
else { $st=$pdo->query("SELECT * FROM certificate_requests ORDER BY id DESC LIMIT 250"); }
$rows=$st->fetchAll(); $page_title='Certificate Requests'; include 'includes/header.php';
?>
<h1>Certificate Requests</h1><p class="muted">Create, update, search, and remove certificate requests records.</p>
<div class="actions"><a class="btn" href="certificates.php?action=add">Add Certificate Request</a><a class="btn secondary" href="certificates.php">View all</a></div>
<?php if($action==='add'): ?><section class="form-card"><h2><?= $item ? 'Edit' : 'Add' ?> Certificate Requests</h2><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($item['id'] ?? '') ?>"><div class="form-grid"><div class="field"><label>Resident name</label><input type="text" name="resident_name" value="<?= e($item['resident_name'] ?? '') ?>" required></div>
<div class="field"><label>Certificate type</label><select name="certificate_type" required><option value="">Select</option><?php foreach(['Barangay Clearance', 'Certificate of Residency', 'Certificate of Indigency', 'Good Moral Character'] as $opt): ?><option value="<?= e($opt) ?>" <?= (($item['certificate_type'] ?? '')===$opt)?'selected':'' ?>><?= e($opt) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Purpose</label><input type="text" name="purpose" value="<?= e($item['purpose'] ?? '') ?>" required></div>
<div class="field"><label>Request date</label><input type="date" name="request_date" value="<?= e($item['request_date'] ?? '') ?>" required></div>
<div class="field"><label>Status</label><select name="status" required><option value="">Select</option><?php foreach(['Pending', 'Processing', 'Ready', 'Released', 'Rejected'] as $opt): ?><option value="<?= e($opt) ?>" <?= (($item['status'] ?? '')===$opt)?'selected':'' ?>><?= e($opt) ?></option><?php endforeach; ?></select></div>\n</div><button type="submit">Save record</button> <a class="btn secondary" href="certificates.php">Cancel</a></form></section><?php endif; ?>
<section class="panel"><form method="get" class="actions"><input class="search" name="q" placeholder="Search records..." value="<?= e($search) ?>"><button>Search</button></form>
<div class="table-wrap"><table><tr><th>ID</th><th>Resident name</th><th>Certificate type</th><th>Purpose</th><th>Request date</th><th>Actions</th></tr><?php foreach($rows as $row): ?><tr><td><?= e($row['id']) ?></td><td><?= e($row['resident_name']) ?></td><td><?= e($row['certificate_type']) ?></td><td><?= e($row['purpose']) ?></td><td><?= e($row['request_date']) ?></td><td><a href="certificates.php?action=edit&id=<?= (int)$row['id'] ?>">Edit</a> · <a data-confirm="Delete this record?" href="certificates.php?action=delete&id=<?= (int)$row['id'] ?>&csrf_token=<?= e(csrf_token()) ?>">Delete</a></td></tr><?php endforeach; ?></table></div><?php if(!$rows): ?><div class="empty">No records found.</div><?php endif; ?></section>
<?php include 'includes/footer.php'; ?>
