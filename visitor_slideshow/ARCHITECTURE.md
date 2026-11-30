# Architecture

## Overview
The browser renders HTML/CSS and uses JavaScript Fetch for visitor lookup, upload and slideshow refresh. Core PHP validates requests, enforces access rules and communicates with MySQL through PDO prepared statements. Image binaries are stored in `uploads/`; their relative paths and metadata are stored in MySQL.

## Architecture diagram
```text
 Guest phone / Visitor browser             TV / Display browser
          |                                        |
          | HTML form + Fetch                      | slideshow.js polling
          v                                        v
     Apache + Core PHP                         api/get_photos.php
          |                                        |
          +--------------- PDO --------------------+
                          |
                          v
                    MySQL database
              +-----------+-----------+
              | visitors | photos     | admin
              +-----------+-----------+
                          |
                    uploads/ files

 Admin browser --> login/session --> dashboard + admin pages
 QR code -------> visitor registration URL
```

## Main request flows
1. **Registration:** `index.php` serves the form. `js/script.js` previews selected files and calls `visitor/check_visitor.php` when a valid-length mobile number is entered.
2. **Upload:** Fetch posts multipart form data to `visitor/upload.php`. PHP checks CSRF, consent, fields, file size, extension, MIME and image content. A transaction finds or creates the visitor and inserts one photo row per saved file.
3. **Slideshow:** `slideshow.php` loads `js/slideshow.js`. The script fetches `api/get_photos.php` every five seconds and changes the displayed image every eight seconds. The API returns only active, consented photos.
4. **Administration:** `login.php` verifies password hashes and starts an admin session. Protected dashboard/admin pages call `require_admin()`. Photo changes use POST and CSRF validation.

## Database design
- `visitors(id PK, name, mobile UNIQUE, created_at)`
- `photos(id PK, visitor_id FK -> visitors.id, photo_path, upload_date, status, consent)`
- `admin(id PK, username UNIQUE, password)`

The `consent` field is an intentional extension to the requested photo table so consent is stored per image.

## Security boundaries
- PDO prepared statements protect SQL operations from injection.
- Random filenames, extension/MIME/content validation and upload-directory execution restrictions reduce upload risks.
- Admin pages require a session; modifying forms validate a CSRF token.
- Public slideshow API exposes only image paths and visitor display names for consented, active photos.
