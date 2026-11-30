<?php
require_once 'includes/auth.php'; require_login(); verify_csrf();
$action=$_GET['action'] ?? 'list'; $id=(int)($_GET['id'] ?? 0); $item=[];
if ($action==='delete' && $id) { $pdo->prepare("DELETE FROM blotter_records WHERE id=?")->execute([$id]); flash('Blotter Records record deleted.'); header('Location: blotter.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data=[]; $data['complainant']=trim($_POST['complainant'] ?? ''); $data['respondent']=trim($_POST['respondent'] ?? ''); $data['incident_date']=trim($_POST['incident_date'] ?? ''); $data['incident_type']=trim($_POST['incident_type'] ?? ''); $data['details']=trim($_POST['details'] ?? ''); $data['status']=trim($_POST['status'] ?? ''); 
    if (!empty($_POST['id'])) { $data['id']=(int)$_POST['id']; $vals=array_values($data); $vals[]=$data['id']; $pdo->prepare("UPDATE blotter_records SET complainant=?,respondent=?,incident_date=?,incident_type=?,details=?,status=? WHERE id=?")->execute($vals); flash('Blotter Records record updated.'); }
    else { $pdo->prepare("INSERT INTO blotter_records (complainant,respondent,incident_date,incident_type,details,status) VALUES (?,?,?,?,?,?)")->execute(array_values($data)); flash('Blotter Records record added.'); }
    header('Location: blotter.php'); exit;
}
if ($action==='edit' && $id) { $st=$pdo->prepare("SELECT * FROM blotter_records WHERE id=?"); $st->execute([$id]); $item=$st->fetch() ?: []; $action='add'; }
$search=trim($_GET['q'] ?? '');
if ($search) { $st=$pdo->prepare("SELECT * FROM blotter_records WHERE complainant LIKE ? ORDER BY id DESC"); $st->execute(["%$search%"]); }
else { $st=$pdo->query("SELECT * FROM blotter_records ORDER BY id DESC LIMIT 250"); }
$rows=$st->fetchAll(); $page_title='Blotter Records'; include 'includes/header.php';
?>
<h1>Blotter Records</h1><p class="muted">Create, update, search, and remove blotter records records.</p>
<div class="actions"><a class="btn" href="blotter.php?action=add">Add Blotter Record</a><a class="btn secondary" href="blotter.php">View all</a></div>
<?php if($action==='add'): ?><section class="form-card"><h2><?= $item ? 'Edit' : 'Add' ?> Blotter Records</h2><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($item['id'] ?? '') ?>"><div class="form-grid"><div class="field"><label>Complainant</label><input type="text" name="complainant" value="<?= e($item['complainant'] ?? '') ?>" required></div>
<div class="field"><label>Respondent</label><input type="text" name="respondent" value="<?= e($item['respondent'] ?? '') ?>" ></div>
<div class="field"><label>Incident date</label><input type="date" name="incident_date" value="<?= e($item['incident_date'] ?? '') ?>" required></div>
<div class="field"><label>Incident type</label><input type="text" name="incident_type" value="<?= e($item['incident_type'] ?? '') ?>" required></div>
<div class="field"><label>Incident details</label><textarea name="details" required><?= e($item['details'] ?? '') ?></textarea></div>
<div class="field"><label>Status</label><select name="status" required><option value="">Select</option><?php foreach(['Pending', 'Under Investigation', 'Settled', 'Closed'] as $opt): ?><option value="<?= e($opt) ?>" <?= (($item['status'] ?? '')===$opt)?'selected':'' ?>><?= e($opt) ?></option><?php endforeach; ?></select></div>\n</div><button type="submit">Save record</button> <a class="btn secondary" href="blotter.php">Cancel</a></form></section><?php endif; ?>
<section class="panel"><form method="get" class="actions"><input class="search" name="q" placeholder="Search records..." value="<?= e($search) ?>"><button>Search</button></form>
<div class="table-wrap"><table><tr><th>ID</th><th>Complainant</th><th>Respondent</th><th>Incident date</th><th>Incident type</th><th>Actions</th></tr><?php foreach($rows as $row): ?><tr><td><?= e($row['id']) ?></td><td><?= e($row['complainant']) ?></td><td><?= e($row['respondent']) ?></td><td><?= e($row['incident_date']) ?></td><td><?= e($row['incident_type']) ?></td><td><a href="blotter.php?action=edit&id=<?= (int)$row['id'] ?>">Edit</a> · <a data-confirm="Delete this record?" href="blotter.php?action=delete&id=<?= (int)$row['id'] ?>&csrf_token=<?= e(csrf_token()) ?>">Delete</a></td></tr><?php endforeach; ?></table></div><?php if(!$rows): ?><div class="empty">No records found.</div><?php endif; ?></section>
<?php include 'includes/footer.php'; ?>
