<?php
require __DIR__ . '/config/database.php';
$count=(int)$pdo->query('SELECT COUNT(*) FROM admin')->fetchColumn();
$message='';
if ($count===0 && $_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $u=trim($_POST['username']??''); $p=$_POST['password']??'';
 if (strlen($u)<3 || strlen($u)>60 || strlen($p)<10) $message='Username must be 3–60 characters and password at least 10 characters.';
 else { $s=$pdo->prepare('INSERT INTO admin(username,password) VALUES(?,?)'); $s->execute([$u,password_hash($p,PASSWORD_DEFAULT)]); $message='Admin created. Delete setup_admin.php now, then sign in.'; $count=1; }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create first admin</title><link rel="stylesheet" href="css/style.css"></head><body class="admin-login"><form class="card login-card" method="post"><h1>First-time admin setup</h1><?php if($count>0):?><p>Admin setup is already complete. Delete this file from the project folder for security.</p><a href="login.php">Go to login</a><?php else:?><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Username<input name="username" required minlength="3" maxlength="60"></label><label>Password (minimum 10 characters)<input type="password" name="password" required minlength="10"></label><button class="btn primary">Create admin</button><?php endif?><?php if($message):?><p><?=e($message)?></p><?php endif?></form></body></html>
