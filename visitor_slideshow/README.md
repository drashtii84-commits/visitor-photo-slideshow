# Visitor Photo Slideshow System

A Core PHP, MySQL and JavaScript application for visitor photo registration, returning-visitor recognition, a continuously refreshed TV slideshow, QR guest check-in and admin photo moderation.

## Requirements
- XAMPP with Apache, PHP 8.0+ and MySQL/MariaDB
- phpMyAdmin
- A modern browser

## Installation
1. Copy the `visitor_slideshow` folder into `C:\\xampp\\htdocs\\`.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/visitor_slideshow.sql`.
5. Open `config/database.php`. The default XAMPP settings are host `127.0.0.1`, user `root`, and an empty password. Change these if your MySQL configuration differs.
6. Ensure Apache can write to the `uploads` folder. The folder is included in the ZIP.
7. Visit `http://localhost/visitor_slideshow/setup_admin.php` and create the first admin account. Use a strong password of at least 10 characters.
8. **Delete `setup_admin.php` after creating the admin account.**
9. Open `http://localhost/visitor_slideshow/`.

## Pages
- Visitor registration: `http://localhost/visitor_slideshow/`
- Entrance QR: `http://localhost/visitor_slideshow/qr.php`
- TV slideshow: `http://localhost/visitor_slideshow/slideshow.php`
- Admin login: `http://localhost/visitor_slideshow/login.php`

## QR code on a phone
The QR page encodes the visitor registration URL. `localhost` only works on the same computer. For phones on the same Wi-Fi, use the computer's LAN IP address in the URL (for example `http://192.168.1.20/visitor_slideshow/`) and ensure the firewall permits Apache. Generate/print the QR page using that LAN URL. For visitors outside the local network, deploy to a secured public web host with HTTPS.

## How it works
- A mobile number is unique in `visitors`; returning visitors reuse their existing visitor ID.
- Every uploaded image is stored as a separate row in `photos`.
- The upload requires explicit consent. Only consented photos with `active` status are returned to the slideshow API.
- The slideshow checks for new or changed photo lists every 5 seconds and advances every 8 seconds.
- Admins can search visitors, activate/deactivate photos and permanently delete photos.

## Upload limits
The application enforces 5 MB per image and a maximum of 10 images per request. PHP settings (`upload_max_filesize`, `post_max_size`, `max_file_uploads`) must also permit the upload. In `php.ini`, a suitable local configuration is `upload_max_filesize=5M`, `post_max_size=60M`, and `max_file_uploads=20`; restart Apache after changing it.

## Security notes
Prepared statements are used for database queries. Upload extension, MIME type and image content are checked; uploaded filenames are random. Admin pages require a session and state-changing admin forms use CSRF tokens. Use HTTPS for any public deployment, keep PHP/MySQL updated, back up the database and uploads, and do not expose phpMyAdmin publicly.

## Testing
See `TEST_PLAN.md` for the manual test cases. Test locally before using the system for a live event.
