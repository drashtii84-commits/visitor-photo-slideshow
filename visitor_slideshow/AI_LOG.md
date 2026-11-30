# AI development log

The following are representative development prompts and review notes for this implementation. They are provided as assignment documentation; they are not a claim that an external AI service was actually run during this build.

## Important prompts
1. "Design a normalized MySQL schema for visitors, uploaded photos and administrators, with a unique mobile number."
2. "Write a Core PHP PDO connection file using exceptions and prepared statements."
3. "Build a mobile-friendly visitor upload form with multiple image previews and a required photo-display consent checkbox."
4. "Implement returning-visitor lookup by normalized mobile number without creating duplicate visitor rows."
5. "Validate image extensions, MIME types and image content; reject files over 5 MB and use random server filenames."
6. "Create a slideshow page that advances every eight seconds and polls a JSON endpoint for new active photos."
7. "Create session-protected admin pages for visitor search, photo activation/deactivation and deletion."
8. "Add an entrance QR code that opens the visitor registration page and explain LAN access for phones."
9. "Write XAMPP setup documentation and a manual test plan."
10. "Review the application for CSRF, SQL injection, upload execution and consent-display issues."

## Incorrect-code examples and corrections
These are documented review scenarios, not assertions that a particular runtime failure was observed:
- **Potential mistake 1 — trusting file extensions:** an initial simplistic upload approach might accept a file solely because its name ends in `.jpg`. This can allow a renamed non-image file. Correction: the implementation checks the extension, `finfo` MIME type and `getimagesize()` before moving the file.
- **Potential mistake 2 — matching returning visitors by name:** matching by visitor name can merge unrelated people with the same name. Correction: the implementation uses a unique normalized mobile number and a database UNIQUE constraint.
- **Potential mistake 3 — showing every stored photo:** returning all rows could display photos that should be hidden. Correction: the slideshow API filters both `status='active'` and `consent=1`.
- **Potential mistake 4 — local QR uses localhost:** a QR containing `localhost` opens the guest's own phone rather than the host computer. Correction: documentation explains using the host computer's LAN IP or a hosted HTTPS URL.
