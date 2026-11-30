<?php
require_once 'includes/auth.php'; require_login(); verify_csrf();
$action=$_GET['action'] ?? 'list'; $id=(int)($_GET['id'] ?? 0); $item=[];
if ($action==='delete' && $id) { $pdo->prepare("DELETE FROM residents WHERE id=?")->execute([$id]); flash('Residents record deleted.'); header('Location: residents.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data=[]; $data['first_name']=trim($_POST['first_name'] ?? ''); $data['last_name']=trim($_POST['last_name'] ?? ''); $data['birth_date']=trim($_POST['birth_date'] ?? ''); $data['sex']=trim($_POST['sex'] ?? ''); $data['address']=trim($_POST['address'] ?? ''); $data['contact_number']=trim($_POST['contact_number'] ?? ''); $data['civil_status']=trim($_POST['civil_status'] ?? ''); foreach (['birth_date','sex','contact_number','civil_status'] as $optional) { if ($data[$optional] === '') $data[$optional] = null; } 
    if (!empty($_POST['id'])) { $data['id']=(int)$_POST['id']; $vals=array_values($data); $vals[]=$data['id']; $pdo->prepare("UPDATE residents SET first_name=?,last_name=?,birth_date=?,sex=?,address=?,contact_number=?,civil_status=? WHERE id=?")->execute($vals); flash('Residents record updated.'); }
    else { $pdo->prepare("INSERT INTO residents (first_name,last_name,birth_date,sex,address,contact_number,civil_status) VALUES (?,?,?,?,?,?,?)")->execute(array_values($data)); flash('Residents record added.'); }
    header('Location: residents.php'); exit;
}
if ($action==='edit' && $id) { $st=$pdo->prepare("SELECT * FROM residents WHERE id=?"); $st->execute([$id]); $item=$st->fetch() ?: []; $action='add'; }
$search=trim($_GET['q'] ?? '');
if ($search) { $st=$pdo->prepare("SELECT * FROM residents WHERE first_name LIKE ? ORDER BY id DESC"); $st->execute(["%$search%"]); }
else { $st=$pdo->query("SELECT * FROM residents ORDER BY id DESC LIMIT 250"); }
$rows=$st->fetchAll(); $page_title='Residents'; include 'includes/header.php';
?>
<h1>Residents</h1><p class="muted">Create, update, search, and remove residents records.</p>
<div class="actions"><a class="btn" href="residents.php?action=add">Add Resident</a><a class="btn secondary" href="residents.php">View all</a></div>
<?php if($action==='add'): ?><section class="form-card"><h2><?= $item ? 'Edit' : 'Add' ?> Residents</h2><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($item['id'] ?? '') ?>"><div class="form-grid"><div class="field"><label>First name</label><input type="text" name="first_name" value="<?= e($item['first_name'] ?? '') ?>" required></div>
<div class="field"><label>Last name</label><input type="text" name="last_name" value="<?= e($item['last_name'] ?? '') ?>" required></div>
<div class="field"><label>Birth date</label><input type="date" name="birth_date" value="<?= e($item['birth_date'] ?? '') ?>" ></div>
<div class="field"><label>Sex</label><select name="sex" ><option value="">Select</option><?php foreach(['Female', 'Male', 'Prefer not to say'] as $opt): ?><option value="<?= e($opt) ?>" <?= (($item['sex'] ?? '')===$opt)?'selected':'' ?>><?= e($opt) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Address</label><input type="text" name="address" value="<?= e($item['address'] ?? '') ?>" required></div>
<div class="field"><label>Contact number</label><input type="text" name="contact_number" value="<?= e($item['contact_number'] ?? '') ?>" ></div>
<div class="field"><label>Civil status</label><select name="civil_status" ><option value="">Select</option><?php foreach(['Single', 'Married', 'Widowed', 'Separated'] as $opt): ?><option value="<?= e($opt) ?>" <?= (($item['civil_status'] ?? '')===$opt)?'selected':'' ?>><?= e($opt) ?></option><?php endforeach; ?></select></div>\n</div><button type="submit">Save record</button> <a class="btn secondary" href="residents.php">Cancel</a></form></section><?php endif; ?>
<section class="panel"><form method="get" class="actions"><input class="search" name="q" placeholder="Search records..." value="<?= e($search) ?>"><button>Search</button></form>
<div class="table-wrap"><table><tr><th>ID</th><th>First name</th><th>Last name</th><th>Birth date</th><th>Sex</th><th>Actions</th></tr><?php foreach($rows as $row): ?><tr><td><?= e($row['id']) ?></td><td><?= e($row['first_name']) ?></td><td><?= e($row['last_name']) ?></td><td><?= e($row['birth_date']) ?></td><td><?= e($row['sex']) ?></td><td><a href="residents.php?action=edit&id=<?= (int)$row['id'] ?>">Edit</a> · <a data-confirm="Delete this record?" href="residents.php?action=delete&id=<?= (int)$row['id'] ?>&csrf_token=<?= e(csrf_token()) ?>">Delete</a></td></tr><?php endforeach; ?></table></div><?php if(!$rows): ?><div class="empty">No records found.</div><?php endif; ?></section>
<?php include 'includes/footer.php'; ?>
