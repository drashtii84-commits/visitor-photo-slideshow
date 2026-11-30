<?php
require __DIR__ . '/config/database.php'; require_admin();
$visitors=(int)$pdo->query('SELECT COUNT(*) FROM visitors')->fetchColumn();
$photos=(int)$pdo->query('SELECT COUNT(*) FROM photos')->fetchColumn();
$active=(int)$pdo->query("SELECT COUNT(*) FROM photos WHERE status='active' AND consent=1")->fetchColumn();
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Dashboard</title><link rel="stylesheet" href="css/style.css"></head><body class="admin-body">
<aside class="sidebar"><a class="brand" href="dashboard.php">Visitor Moments</a><a class="selected" href="dashboard.php">Overview</a><a href="admin/visitors.php">Visitors</a><a href="admin/photos.php">Photo management</a><a href="slideshow.php" target="_blank">Open slideshow</a><a href="logout.php">Log out</a></aside>
<main class="admin-main"><div class="admin-heading"><div><span class="eyebrow">ADMINISTRATION</span><h1>Dashboard</h1></div><span>Signed in as <?=e($_SESSION['admin_name'])?></span></div>
<div class="stats"><div class="stat"><span>Total visitors</span><strong><?=$visitors?></strong></div><div class="stat"><span>Total photos</span><strong><?=$photos?></strong></div><div class="stat"><span>Active display photos</span><strong><?=$active?></strong></div></div>
<section class="card"><h2>Quick actions</h2><p>Manage visitor records and choose which consented photos appear on the shared display.</p><a class="btn primary" href="admin/photos.php">Manage photos</a> <a class="btn secondary" href="admin/visitors.php">View visitors</a></section></main></body></html>
