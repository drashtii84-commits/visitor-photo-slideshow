<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
$mobile = preg_replace('/\D+/', '', $_GET['mobile'] ?? '');
if (strlen($mobile) < 10 || strlen($mobile) > 15) { echo json_encode(['exists'=>false]); exit; }
$stmt = $pdo->prepare('SELECT name FROM visitors WHERE mobile = ?');
$stmt->execute([$mobile]);
$row = $stmt->fetch();
echo json_encode($row ? ['exists'=>true,'name'=>$row['name']] : ['exists'=>false]);
