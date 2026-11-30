<?php require __DIR__ . '/config/database.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Visitor Photo Upload</title><link rel="stylesheet" href="css/style.css"></head>
<body class="visitor-body"><header class="topbar"><a class="brand" href="index.php">Visitor Moments</a><nav><a href="slideshow.php">View Display</a><a href="qr.php">Guest QR</a><a href="login.php">Admin</a></nav></header>
<main class="form-wrap"><section class="hero"><span class="eyebrow">WELCOME</span><h1>Share a moment.<br><em>Make it memorable.</em></h1><p>Register your visit and upload photos to appear on the welcome display.</p></section>
<form id="visitorForm" class="card" enctype="multipart/form-data">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Visitor name<input name="name" id="visitorName" maxlength="100" required placeholder="Your full name"></label>
<label>Mobile number<input name="mobile" id="mobile" inputmode="numeric" maxlength="15" required placeholder="10-digit mobile number"><small id="visitorHint">We use this to recognise returning visitors.</small></label>
<div id="returningBadge" class="hint hidden"></div>
<label class="upload-box">Choose photos <span>JPG, JPEG, PNG or WEBP · up to 5 MB each</span><input type="file" name="photos[]" id="photos" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required></label>
<div id="preview" class="preview-grid"></div>
<label class="consent"><input type="checkbox" name="consent" value="1" required> I give permission for these selected photos to be shown on the shared visitor display.</label>
<button class="btn primary" type="submit" id="submitBtn">Submit photos</button><div id="formMessage" role="status"></div>
</form></main><footer>Photos are displayed only when consent is provided.</footer>
<script>window.APP_CSRF=<?=json_encode(csrf_token())?>;</script><script src="js/script.js"></script></body></html>
