<?php require_once __DIR__ . '/auth.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'Barangay Management System') ?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="topbar"><div class="brand">Barangay<span>Connect</span></div>
<?php if (is_logged_in()): ?><div class="userbox">Signed in as <strong><?= e(current_user()) ?></strong> · <a href="logout.php">Log out</a></div><?php endif; ?></header>
<?php if (is_logged_in()): ?><nav class="nav"><a href="index.php">Dashboard</a><a href="residents.php">Residents</a><a href="officials.php">Officials</a><a href="blotter.php">Blotter</a><a href="certificates.php">Certificates</a><a href="announcements.php">Announcements</a></nav><?php endif; ?>
<main class="container"><?php show_flash(); ?>
