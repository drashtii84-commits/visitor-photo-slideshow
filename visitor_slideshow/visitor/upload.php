<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
function fail(string $message, int $code=400): never { http_response_code($code); echo json_encode(['success'=>false,'message'=>$message]); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('POST required.',405);
verify_csrf();
$name = trim($_POST['name'] ?? '');
$mobile = preg_replace('/\D+/', '', $_POST['mobile'] ?? '');
$consent = isset($_POST['consent']) && $_POST['consent'] === '1';
if ($name === '' || mb_strlen($name) > 100) fail('Enter a valid name (maximum 100 characters).');
if (strlen($mobile) < 10 || strlen($mobile) > 15) fail('Enter a valid mobile number (10 to 15 digits).');
if (!$consent) fail('Consent is required before photos can be displayed.');
if (empty($_FILES['photos']) || !isset($_FILES['photos']['name']) || !is_array($_FILES['photos']['name'])) fail('Choose at least one photo.');
$allowed = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'];
$finfo = new finfo(FILEINFO_MIME_TYPE);
$uploadDir = dirname(__DIR__) . '/uploads/';
if (!is_dir($uploadDir) && !mkdir($uploadDir,0755,true)) fail('Could not create upload folder.',500);

try {
  $pdo->beginTransaction();
  $find = $pdo->prepare('SELECT id FROM visitors WHERE mobile = ?');
  $find->execute([$mobile]);
  $visitor = $find->fetch();
  if ($visitor) {
    $visitorId = (int)$visitor['id'];
    $upd = $pdo->prepare('UPDATE visitors SET name = ? WHERE id = ?');
    $upd->execute([$name,$visitorId]);
  } else {
    $ins = $pdo->prepare('INSERT INTO visitors(name,mobile) VALUES(?,?)');
    $ins->execute([$name,$mobile]);
    $visitorId = (int)$pdo->lastInsertId();
  }

  $insertPhoto = $pdo->prepare("INSERT INTO photos(visitor_id,photo_path,status,consent) VALUES(?,?,'active',1)");
  $saved = [];
  $count = count($_FILES['photos']['name']);
  if ($count > 10) throw new RuntimeException('You can upload a maximum of 10 photos at a time.');
  for ($i=0; $i<$count; $i++) {
    $err = $_FILES['photos']['error'][$i];
    if ($err !== UPLOAD_ERR_OK) throw new RuntimeException('One of the files could not be uploaded. Check its size and try again.');
    if ($_FILES['photos']['size'][$i] > 5*1024*1024) throw new RuntimeException('Each image must be 5 MB or smaller.');
    $tmp = $_FILES['photos']['tmp_name'][$i];
    if (!is_uploaded_file($tmp)) throw new RuntimeException('Invalid uploaded file.');
    $ext = strtolower(pathinfo($_FILES['photos']['name'][$i], PATHINFO_EXTENSION));
    $mime = $finfo->file($tmp);
    if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime || @getimagesize($tmp) === false) throw new RuntimeException('Only valid JPG, JPEG, PNG and WEBP images are allowed.');
    $fileName = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($tmp, $uploadDir.$fileName)) throw new RuntimeException('Could not save an uploaded image.');
    $saved[] = $uploadDir.$fileName;
    $insertPhoto->execute([$visitorId,'uploads/'.$fileName]);
  }
  $pdo->commit();
  echo json_encode(['success'=>true,'message'=>"Successfully uploaded ".count($saved)." photo(s). Your photos can now appear on the display.",'returning'=>(bool)$visitor]);
} catch (Throwable $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  foreach (($saved ?? []) as $path) if (is_file($path)) unlink($path);
  fail($e instanceof RuntimeException ? $e->getMessage() : 'Upload failed. Please try again.',400);
}
