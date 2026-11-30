<?php
require __DIR__ . '/config/database.php';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  verify_csrf();
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $stmt = $pdo->prepare('SELECT id,username,password FROM admin WHERE username=?');
  $stmt->execute([$username]); $admin=$stmt->fetch();
  if ($admin && password_verify($password,$admin['password'])) {
    session_regenerate_id(true); $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['username'];
    header('Location: dashboard.php'); exit;
  }
  $error='Invalid username or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="css/style.css"></head><body class="admin-login"><form class="card login-card" method="post"><h1>Admin sign in</h1><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><?php if($error):?><p class="error"><?=e($error)?></p><?php endif?><button class="btn primary">Sign in</button><p><a href="index.php">Back to visitor page</a></p></form></body></html>
