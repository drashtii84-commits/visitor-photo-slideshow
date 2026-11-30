<?php
require __DIR__ . '/../config/database.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $id=(int)($_POST['id']??0); $action=$_POST['action']??'';
 if ($action==='toggle') { $s=$pdo->prepare("UPDATE photos SET status=IF(status='active','inactive','active') WHERE id=?"); $s->execute([$id]); }
 if ($action==='delete') {
   $s=$pdo->prepare('SELECT photo_path FROM photos WHERE id=?'); $s->execute([$id]); $p=$s->fetch();
   if($p){ $del=$pdo->prepare('DELETE FROM photos WHERE id=?');$del->execute([$id]); $path=realpath(__DIR__.'/../'.$p['photo_path']); $base=realpath(__DIR__.'/../uploads'); if($path && $base && strpos($path,$base.DIRECTORY_SEPARATOR)===0 && is_file($path)) unlink($path); }
 }
 header('Location: photos.php'); exit;
}
$q=trim($_GET['q']??'');
$s=$pdo->prepare('SELECT p.id,p.photo_path,p.upload_date,p.status,v.name,v.mobile FROM photos p JOIN visitors v ON v.id=p.visitor_id WHERE v.name LIKE ? OR v.mobile LIKE ? ORDER BY p.upload_date DESC');
$s->execute(['%'.$q.'%','%'.$q.'%']);$rows=$s->fetchAll();
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Photo Management</title><link rel="stylesheet" href="../css/style.css"></head><body class="admin-body"><aside class="sidebar"><a class="brand" href="../dashboard.php">Visitor Moments</a><a href="../dashboard.php">Overview</a><a href="visitors.php">Visitors</a><a class="selected" href="photos.php">Photo management</a><a href="../logout.php">Log out</a></aside><main class="admin-main"><h1>Photo management</h1><form class="search" method="get"><input name="q" value="<?=e($q)?>" placeholder="Search visitor name or mobile"><button class="btn primary">Search</button></form><div class="photo-admin-grid"><?php foreach($rows as $r):?><article class="photo-card"><img src="../<?=e($r['photo_path'])?>" alt="Visitor photo"><div><strong><?=e($r['name'])?></strong><p><?=e($r['mobile'])?> · <?=e($r['upload_date'])?></p><span class="status"><?=e($r['status'])?></span><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="btn secondary" name="action" value="toggle">Activate / deactivate</button> <button class="btn danger" name="action" value="delete" onclick="return confirm('Permanently delete this photo?')">Delete</button></form></div></article><?php endforeach?><?php if(!$rows):?><p>No photos found.</p><?php endif?></div></main></body></html>
