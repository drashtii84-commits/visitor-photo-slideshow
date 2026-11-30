<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
$stmt = $pdo->query("SELECT p.id, p.photo_path, v.name FROM photos p JOIN visitors v ON v.id=p.visitor_id WHERE p.status='active' AND p.consent=1 ORDER BY p.upload_date DESC, p.id DESC");
echo json_encode($stmt->fetchAll());
