<?php
require_once 'includes/auth.php';
if (is_logged_in()) { header('Location: index.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $stmt=$pdo->prepare("SELECT id, full_name, username, password_hash, role FROM users WHERE username=? LIMIT 1");
    $stmt->execute([trim($_POST['username'] ?? '')]); $user=$stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true); $_SESSION['user_id']=$user['id']; $_SESSION['full_name']=$user['full_name']; $_SESSION['role']=$user['role'];
        header('Location: index.php'); exit;
    } else $error='Incorrect username or password.';
}
$page_title='Log in'; include 'includes/header.php';
?>
<div class="login form-card"><h1>BarangayConnect</h1><p class="muted">Sign in to manage barangay records.</p>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label>Username</label><input name="username" required autofocus></div>
<div class="field"><label>Password</label><input type="password" name="password" required></div><button type="submit">Log in</button></form>
<p class="muted">Initial account: <strong>admin</strong> / <strong>password</strong>. Change this password after first login in a production version.</p></div>
<?php include 'includes/footer.php'; ?>
