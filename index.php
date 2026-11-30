<?php
require_once 'includes/auth.php'; require_login();
$page_title='Dashboard';
$counts=[];
foreach (['residents'=>'Residents','officials'=>'Officials','blotter_records'=>'Blotter records','certificate_requests'=>'Certificate requests'] as $table=>$label) {
    $counts[$label]=(int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}
$recent=$pdo->query("SELECT id, full_name, created_at FROM residents ORDER BY id DESC LIMIT 5")->fetchAll();
include 'includes/header.php';
?>
<section class="hero"><h1>Barangay Management Dashboard</h1><p>One place to organize resident profiles, barangay officials, incident records, certificate requests, and community announcements.</p></section>
<div class="grid"><?php foreach($counts as $label=>$count): ?><div class="stat"><small><?= e($label) ?></small><strong><?= $count ?></strong></div><?php endforeach; ?></div>
<section class="panel"><h2>Quick actions</h2><div class="actions"><a class="btn" href="residents.php?action=add">Register resident</a><a class="btn" href="certificates.php?action=add">New certificate request</a><a class="btn secondary" href="announcements.php?action=add">Post announcement</a></div></section>
<section class="panel"><h2>Recently added residents</h2><?php if($recent): ?><div class="table-wrap"><table><tr><th>Name</th><th>Record created</th></tr><?php foreach($recent as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= e($r['created_at']) ?></td></tr><?php endforeach; ?></table></div><?php else: ?><div class="empty">No resident records yet. Add your first resident.</div><?php endif; ?></section>
<?php include 'includes/footer.php'; ?>
