<?php
require_once 'includes/auth.php'; require_login(); verify_csrf();
$action=$_GET['action'] ?? 'list'; $id=(int)($_GET['id'] ?? 0); $item=[];
if ($action==='delete' && $id) { $pdo->prepare("DELETE FROM announcements WHERE id=?")->execute([$id]); flash('Announcements record deleted.'); header('Location: announcements.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data=[]; $data['title']=trim($_POST['title'] ?? ''); $data['body']=trim($_POST['body'] ?? ''); $data['publish_date']=trim($_POST['publish_date'] ?? ''); $data['status']=trim($_POST['status'] ?? ''); 
    if (!empty($_POST['id'])) { $data['id']=(int)$_POST['id']; $vals=array_values($data); $vals[]=$data['id']; $pdo->prepare("UPDATE announcements SET title=?,body=?,publish_date=?,status=? WHERE id=?")->execute($vals); flash('Announcements record updated.'); }
    else { $pdo->prepare("INSERT INTO announcements (title,body,publish_date,status) VALUES (?,?,?,?)")->execute(array_values($data)); flash('Announcements record added.'); }
    header('Location: announcements.php'); exit;
}
if ($action==='edit' && $id) { $st=$pdo->prepare("SELECT * FROM announcements WHERE id=?"); $st->execute([$id]); $item=$st->fetch() ?: []; $action='add'; }
$search=trim($_GET['q'] ?? '');
if ($search) { $st=$pdo->prepare("SELECT * FROM announcements WHERE title LIKE ? ORDER BY id DESC"); $st->execute(["%$search%"]); }
else { $st=$pdo->query("SELECT * FROM announcements ORDER BY id DESC LIMIT 250"); }
$rows=$st->fetchAll(); $page_title='Announcements'; include 'includes/header.php';
?>
<h1>Announcements</h1><p class="muted">Create, update, search, and remove announcements records.</p>
<div class="actions"><a class="btn" href="announcements.php?action=add">Add Announcement</a><a class="btn secondary" href="announcements.php">View all</a></div>
<?php if($action==='add'): ?><section class="form-card"><h2><?= $item ? 'Edit' : 'Add' ?> Announcements</h2><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($item['id'] ?? '') ?>"><div class="form-grid"><div class="field"><label>Title</label><input type="text" name="title" value="<?= e($item['title'] ?? '') ?>" required></div>
<div class="field"><label>Announcement details</label><textarea name="body" required><?= e($item['body'] ?? '') ?></textarea></div>
<div class="field"><label>Publish date</label><input type="date" name="publish_date" value="<?= e($item['publish_date'] ?? '') ?>" required></div>
<div class="field"><label>Status</label><select name="status" required><option value="">Select</option><?php foreach(['Draft', 'Published', 'Archived'] as $opt): ?><option value="<?= e($opt) ?>" <?= (($item['status'] ?? '')===$opt)?'selected':'' ?>><?= e($opt) ?></option><?php endforeach; ?></select></div>\n</div><button type="submit">Save record</button> <a class="btn secondary" href="announcements.php">Cancel</a></form></section><?php endif; ?>
<section class="panel"><form method="get" class="actions"><input class="search" name="q" placeholder="Search records..." value="<?= e($search) ?>"><button>Search</button></form>
<div class="table-wrap"><table><tr><th>ID</th><th>Title</th><th>Announcement details</th><th>Publish date</th><th>Status</th><th>Actions</th></tr><?php foreach($rows as $row): ?><tr><td><?= e($row['id']) ?></td><td><?= e($row['title']) ?></td><td><?= e($row['body']) ?></td><td><?= e($row['publish_date']) ?></td><td><?= e($row['status']) ?></td><td><a href="announcements.php?action=edit&id=<?= (int)$row['id'] ?>">Edit</a> · <a data-confirm="Delete this record?" href="announcements.php?action=delete&id=<?= (int)$row['id'] ?>&csrf_token=<?= e(csrf_token()) ?>">Delete</a></td></tr><?php endforeach; ?></table></div><?php if(!$rows): ?><div class="empty">No records found.</div><?php endif; ?></section>
<?php include 'includes/footer.php'; ?>
