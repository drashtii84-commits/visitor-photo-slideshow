# Assumptions and design decisions

1. **Visitor identity:** the mobile number is the unique visitor key. It is normalized to digits and must contain 10–15 digits. The same number reuses the existing visitor row; a later submitted name updates the visitor's display name.
2. **Multiple uploads:** up to 10 images may be submitted in one request. Each image has a strict 5 MB application-level limit.
3. **Photo consent:** the visitor must tick the consent checkbox before upload. A `consent` column is added to `photos` so display eligibility is recorded per photo. This is safer than relying on a session or a visitor-level flag.
4. **Display eligibility:** only `status='active' AND consent=1` photos appear. Admin deactivation hides a photo without deleting it.
5. **Slideshow duration:** each image is shown for approximately 8 seconds. The browser checks the API every 5 seconds for additions, deletions or status changes.
6. **Ordering:** newest uploads appear first when the slideshow list is refreshed.
7. **QR check-in:** the QR code points to the visitor form. QR generation uses a small QRCode.js browser library loaded from a CDN; the rest of the application uses native HTML/CSS/JavaScript and Core PHP. The computer must be reachable by the guest's phone.
8. **Admin bootstrap:** the first admin is created through `setup_admin.php` using `password_hash()`. The setup file must be deleted immediately after setup.
9. **Local database:** default credentials match a typical XAMPP installation; installations with a MySQL password must update `config/database.php`.
10. **Storage:** image files live under `uploads/`; the database stores relative paths. Database backups alone do not back up image files.
11. **Concurrency:** visitor lookup and insert run inside a transaction; the unique mobile constraint is the final duplicate-prevention safeguard. For very high traffic, add retry handling for duplicate-key races and use a production-grade upload/storage service.
12. **Privacy:** this is a demonstration starter. The venue must display a clear privacy notice and define retention/deletion procedures before collecting real visitor images. Avoid collecting unnecessary personal data.
