AI Development Log
Project: Visitor Photo Slideshow
This log records the main AI-assisted design, coding, and review tasks for this project. The prompts below are written to match the features and code present in this repository. The mistake-and-correction entries document approaches that were identified as unsafe or incomplete during review; they should not be presented as live runtime failures unless they were actually reproduced during testing.
1. Key prompts and interactions
Interaction 1 — Understand the assignment and plan the application
Prompt used
Read the Visitor Photo Slideshow assignment. Break the requirements into visitor, slideshow, administrator, privacy, upload-validation, and documentation features. Suggest a simple architecture that can run locally using XAMPP, Core PHP, MySQL, HTML, CSS, and JavaScript.

AI-assisted result

The application was divided into a visitor upload flow, a public slideshow display, an administrator area, and a MySQL database. This kept the project suitable for a local XAMPP setup without introducing a framework.

My review/decision

I kept the suggested simple stack because it matches the project requirements and is straightforward to explain and demonstrate.
Interaction 2 — Design the database
Prompt used
Design a MySQL database for a visitor photo slideshow. A visitor should be recognised when they return, and each visitor can have multiple photos. Include administrator login, primary keys, foreign keys, and a unique identifier for visitors.

AI-assisted result

The database uses three tables:
- visitors stores the visitor's name and mobile number.
- photos stores each image path and links it to a visitor through visitor_id.
- admin stores administrator usernames and password hashes.
The visitors.mobile column has a UNIQUE constraint, and photos.visitor_id is a foreign key.

My review/decision

I used the mobile number as the returning-visitor identifier rather than the visitor's name. The database constraint also helps prevent duplicate visitor records.
Interaction 3 — Build the visitor upload form
Prompt used
Create a responsive visitor form in HTML and CSS. Ask for the visitor's name and mobile number, allow multiple photo selection, show image previews, and require visitors to agree before their photos are displayed publicly.

AI-assisted result

The visitor form in index.php collects a name, mobile number, and multiple photos. It includes a required consent checkbox and uses JavaScript for photo previews and form submission.

My review/decision

I checked that the consent checkbox is required in the browser and is also checked again by the PHP upload endpoint. Browser-side validation alone is not sufficient because requests can be sent without using the form.
Interaction 4 — Identify returning visitors
Prompt used
Implement returning-visitor detection in Core PHP. Normalise the submitted mobile number, look it up in MySQL using PDO, and show whether the visitor has uploaded photos before. Do not identify people by name alone.

AI-assisted result

visitor/check_visitor.php looks up the submitted mobile number and returns a JSON response. visitor/upload.php reuses the existing visitor record when the same mobile number is submitted again.

My review/decision

I checked that the same mobile number is used consistently for lookup and storage, and that the unique database constraint supports the identification rule.
Interaction 5 — Validate uploaded files
Prompt used
Review a Core PHP multiple-file upload handler. Allow only JPG, JPEG, PNG, and WEBP images, limit each file to 5 MB, check the real file type and image content, generate random filenames, and reject invalid uploads.

AI-assisted result

The upload handler checks the file extension, MIME type using PHP finfo, and image content using getimagesize(). It rejects files larger than 5 MB and generates random server-side filenames.

My review/decision

I checked that validation happens on the server, not only through the HTML accept attribute. The handler also limits one submission to 10 photos.
Interaction 6 — Create the slideshow
Prompt used
Build a display page for a smart TV or computer. Fetch photo records from a PHP JSON endpoint, show one image at a time for eight seconds, display the visitor's name, and periodically refresh the photo list so new uploads can appear without reloading the page.

AI-assisted result

slideshow.php loads js/slideshow.js. The JavaScript advances the slideshow every eight seconds and requests updated photo data from api/get_photos.php every five seconds.

My review/decision

I checked that the slideshow API returns only photos marked active and having recorded consent. The slideshow also has pause, previous, next, and fullscreen controls.
Interaction 7 — Add administrator controls
Prompt used
Create a basic administrator area in Core PHP. Protect dashboard and photo-management pages with a login session. Allow an administrator to search visitors and activate, deactivate, or delete uploaded photos.

AI-assisted result

The repository includes administrator login, a dashboard, visitor and photo management pages, and logout functionality. Administrator passwords are verified using PHP password-hashing functions.

My review/decision

I checked that management pages require an administrator session and that form actions use POST requests and CSRF validation.
Interaction 8 — Prepare setup and testing documentation
Prompt used
Write setup instructions for running this Core PHP and MySQL project with XAMPP. Include database import, administrator setup, QR-code/LAN notes, and a manual test plan covering returning visitors, uploads, consent, slideshow updates, and administrator actions.

AI-assisted result

The repository includes README.md, ASSUMPTIONS.md, ARCHITECTURE.md, and TEST_PLAN.md. The setup documentation explains that a visitor's phone must use the host computer's reachable LAN address rather than localhost.

My review/decision

I checked that the documentation matches the actual filenames and flow in the project. The manual test plan is documented, but it must still be run on the target XAMPP installation before claiming that all tests passed.
2. AI mistakes or incomplete suggestions caught during review
The following entries describe specific unsafe or incomplete implementation approaches considered during AI-assisted development/review and the corrections applied in the repository. They are recorded as review findings, not as claims that the deployed application experienced these failures.
Mistake 1 — Trusting the file extension
Incorrect AI approach

A basic upload implementation may decide that a file is an image only because its filename ends in .jpg, .png, or another allowed extension.

How I noticed the problem

I reviewed the upload flow and recognised that a non-image file can be renamed with an image extension. Checking the filename alone does not establish the file's actual content.

How I corrected it

The upload handler in visitor/upload.php checks all of the following on the server:
- The extension is in the allowed list.
- The MIME type reported by finfo matches the expected type.
- getimagesize() recognises the uploaded file as an image.
- The file does not exceed 5 MB.
The application also generates a random filename instead of trusting the original filename.

What I learned

File validation must inspect the uploaded content, not just the name supplied by the browser.
Mistake 2 — Identifying returning visitors by name
Incorrect AI approach

Matching returning visitors only by their name may appear simple, but two different people can have the same name. It could incorrectly combine their photo histories.

How I noticed the problem

I considered the case of two visitors with identical names. A name is not a sufficiently reliable unique identifier for this application.

How I corrected it

The application uses the visitor's normalised mobile number for lookup. The visitors table also defines mobile as UNIQUE, providing a database-level safeguard against duplicate visitor records.

What I learned

A returning-visitor rule should use a consistent identifier and should be supported by a database constraint.
Mistake 3 — Displaying every stored photo
Incorrect AI approach

A slideshow endpoint that selects every photo in the database could display an image even after an administrator has deactivated it or when consent has not been recorded.

How I noticed the problem

I compared the slideshow requirements with the photo-management and consent features. The public display must respect both consent and the administrator's active/inactive setting.

How I corrected it

api/get_photos.php selects only records where status='active' and consent=1. The upload handler records consent for each uploaded photo, and the administrator can deactivate a photo.

What I learned

Privacy and moderation rules must be enforced by the server-side data query, not only by hiding elements in the user interface.
Mistake 4 — Putting localhost in the QR code
Incorrect AI approach

Using a URL containing localhost in a QR code may work on the computer hosting XAMPP, but it will point to the visitor's own phone when scanned on that phone.

How I noticed the problem

I considered how a phone resolves localhost: it refers to the phone itself, not the computer running the application.

How I corrected it

The QR page and setup instructions must use an address reachable from the visitor's device, such as the host computer's LAN IP address when both devices are on the same network, or a deployed HTTPS address. The phone also needs network access to the XAMPP host.

What I learned

A QR code does not make a local website publicly reachable. The URL inside it must be reachable from the device scanning it.
3. Final review and responsibility
AI assistance was used to plan and review parts of the application, but the generated suggestions were not accepted without checking them against the assignment requirements and the project code. In particular, I reviewed visitor identification, consent enforcement, upload validation, slideshow filtering, and phone access through the QR code.

The project includes a manual test plan in TEST_PLAN.md. The test plan is not proof that the application has passed every test. Before submission or a live demo, I must run the tests on my own XAMPP setup, record the actual results, and fix any problems found.

I am responsible for understanding the PHP files, JavaScript behavior, database relationships, validation rules, and setup process well enough to explain them during the demo.
