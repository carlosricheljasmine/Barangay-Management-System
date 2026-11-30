<?php
require_once 'includes/auth.php'; require_login(); verify_csrf();
$action=$_GET['action'] ?? 'list'; $id=(int)($_GET['id'] ?? 0); $item=[];
if ($action==='delete' && $id) { $pdo->prepare("DELETE FROM officials WHERE id=?")->execute([$id]); flash('Officials record deleted.'); header('Location: officials.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data=[]; $data['full_name']=trim($_POST['full_name'] ?? ''); $data['position']=trim($_POST['position'] ?? ''); $data['contact_number']=trim($_POST['contact_number'] ?? ''); $data['term_start']=trim($_POST['term_start'] ?? ''); $data['term_end']=trim($_POST['term_end'] ?? ''); foreach (['contact_number','term_start','term_end'] as $optional) { if ($data[$optional] === '') $data[$optional] = null; } 
    if (!empty($_POST['id'])) { $data['id']=(int)$_POST['id']; $vals=array_values($data); $vals[]=$data['id']; $pdo->prepare("UPDATE officials SET full_name=?,position=?,contact_number=?,term_start=?,term_end=? WHERE id=?")->execute($vals); flash('Officials record updated.'); }
    else { $pdo->prepare("INSERT INTO officials (full_name,position,contact_number,term_start,term_end) VALUES (?,?,?,?,?)")->execute(array_values($data)); flash('Officials record added.'); }
    header('Location: officials.php'); exit;
}
if ($action==='edit' && $id) { $st=$pdo->prepare("SELECT * FROM officials WHERE id=?"); $st->execute([$id]); $item=$st->fetch() ?: []; $action='add'; }
$search=trim($_GET['q'] ?? '');
if ($search) { $st=$pdo->prepare("SELECT * FROM officials WHERE full_name LIKE ? ORDER BY id DESC"); $st->execute(["%$search%"]); }
else { $st=$pdo->query("SELECT * FROM officials ORDER BY id DESC LIMIT 250"); }
$rows=$st->fetchAll(); $page_title='Officials'; include 'includes/header.php';
?>
<h1>Officials</h1><p class="muted">Create, update, search, and remove officials records.</p>
<div class="actions"><a class="btn" href="officials.php?action=add">Add Official</a><a class="btn secondary" href="officials.php">View all</a></div>
<?php if($action==='add'): ?><section class="form-card"><h2><?= $item ? 'Edit' : 'Add' ?> Officials</h2><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($item['id'] ?? '') ?>"><div class="form-grid"><div class="field"><label>Full name</label><input type="text" name="full_name" value="<?= e($item['full_name'] ?? '') ?>" required></div>
<div class="field"><label>Position</label><input type="text" name="position" value="<?= e($item['position'] ?? '') ?>" required></div>
<div class="field"><label>Contact number</label><input type="text" name="contact_number" value="<?= e($item['contact_number'] ?? '') ?>" ></div>
<div class="field"><label>Term start</label><input type="date" name="term_start" value="<?= e($item['term_start'] ?? '') ?>" ></div>
<div class="field"><label>Term end</label><input type="date" name="term_end" value="<?= e($item['term_end'] ?? '') ?>" ></div>\n</div><button type="submit">Save record</button> <a class="btn secondary" href="officials.php">Cancel</a></form></section><?php endif; ?>
<section class="panel"><form method="get" class="actions"><input class="search" name="q" placeholder="Search records..." value="<?= e($search) ?>"><button>Search</button></form>
<div class="table-wrap"><table><tr><th>ID</th><th>Full name</th><th>Position</th><th>Contact number</th><th>Term start</th><th>Actions</th></tr><?php foreach($rows as $row): ?><tr><td><?= e($row['id']) ?></td><td><?= e($row['full_name']) ?></td><td><?= e($row['position']) ?></td><td><?= e($row['contact_number']) ?></td><td><?= e($row['term_start']) ?></td><td><a href="officials.php?action=edit&id=<?= (int)$row['id'] ?>">Edit</a> · <a data-confirm="Delete this record?" href="officials.php?action=delete&id=<?= (int)$row['id'] ?>&csrf_token=<?= e(csrf_token()) ?>">Delete</a></td></tr><?php endforeach; ?></table></div><?php if(!$rows): ?><div class="empty">No records found.</div><?php endif; ?></section>
<?php include 'includes/footer.php'; ?>
