# Manual test plan

Run tests after importing the SQL file and creating an admin user. Use disposable test images and test data.

| ID | Test | Steps | Expected result |
|---|---|---|---|
| T01 | New visitor | Submit a new name, mobile, one valid image and consent | Visitor and photo rows created; success message |
| T02 | Returning visitor | Submit the same mobile with another photo | Existing visitor reused; no duplicate visitor row |
| T03 | Multiple photos | Upload 2–3 valid images | One photo row per image; previews visible |
| T04 | Slideshow | Open slideshow with active consented photos | Photos rotate approximately every 8 seconds |
| T05 | Automatic update | Keep slideshow open; upload another photo | New photo appears after API refresh |
| T06 | Invalid extension | Rename a non-image file to `.jpg` and upload | Request rejected |
| T07 | Oversized image | Upload an image larger than 5 MB | Request rejected with size message |
| T08 | No consent | Leave consent unchecked | Browser/server rejects submission |
| T09 | Admin login | Sign in with correct then incorrect credentials | Correct credentials open dashboard; incorrect credentials denied |
| T10 | Photo moderation | Deactivate a photo, then activate it | Photo disappears from/reappears in slideshow after refresh |
| T11 | Delete photo | Delete a photo in admin panel | Database row and stored file removed |
| T12 | Admin protection | Open dashboard/admin URL without login | Redirected to login |
| T13 | Search | Search visitor by name and mobile | Matching visitors/photos shown |
| T14 | QR | Open QR page and scan with phone on same LAN using host IP | Phone opens visitor form |
| T15 | Simultaneous submissions | Submit from two browser sessions using same mobile | Unique mobile constraint prevents duplicate visitor records; if simultaneous first-time inserts collide, retry one submission |

## Important test caveat
This package has not been executed against your local XAMPP installation. Run this plan on your machine before presenting. In particular, verify PHP upload limits, Apache folder permissions, QR reachability from guest phones, and your local MySQL credentials.
