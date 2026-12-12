# Testing

> **Status: NOT YET EXECUTED.** The "Actual result" column is intentionally empty. Run each test on your XAMPP setup,
> then write what really happened and mark Pass/Fail. Do not claim a test passed until you have run it.

Preparation: database imported, `.env` set, admin created via `admin/setup.php`, Apache + MySQL running.
Test images: a small JPG, PNG and WEBP; a `.txt` file renamed to `.jpg`; a `.php` file; a JPG larger than 5 MB.

| ID | Test case | Steps | Expected result | Actual result | Pass/Fail |
|----|-----------|-------|-----------------|---------------|-----------|
| T1 | Visitor registration | Open `/register.php`, enter name only, no photos, submit | Profile created, redirected to "My Photos" with a message showing a new Visitor ID (`VIS-XXXXXXXX`) | | |
| T2 | First-time visitor | Register with name + email + mobile + 2 valid photos + consent | New row in `visitors` (new unique ID); 2 rows in `photos` with status `pending`; success page lists each file as OK | | |
| T3 | Returning visitor | Register again with the same email AND the Visitor ID from T2, upload 1 photo | No new visitor row; photo added under the same `visitor_id`; "My Photos" shows 3 photos | | |
| T3b | Duplicate prevention | Register with the T2 email but **no** Visitor ID | Refused with message asking for the Visitor ID; no new row | | |
| T3c | Wrong ID/contact | Use T2 Visitor ID with a different email | Refused ("does not match") | | |
| T4 | Valid photo upload | Upload one JPG, one PNG, one WEBP (<5 MB) with consent | All three saved with random file names in `uploads/photos/`; file sizes/MIME stored | | |
| T5 | Invalid photo upload | Upload `.txt` renamed `.jpg`, and a `.php` file | Both rejected with a clear message; nothing stored; no file on disk. (Browser may block `.php` client-side; also test by disabling JS.) | | |
| T6 | Oversized file | Upload a JPG > 5 MB | Rejected ("larger than 5 MB"); other valid files in the same submission still saved | | |
| T6b | Too many files | Select 11 photos | Blocked in the browser; with JS disabled the server rejects with "maximum of 10" | | |
| T7 | Missing consent | Select photos, leave the public-display checkbox unticked, submit | Error "You must consent..."; nothing uploaded | | |
| T8 | Admin login | `/admin/login.php`: wrong password, then correct one | Wrong: generic error; 5 wrong attempts -> temporary lock. Correct: dashboard opens. Opening `/admin/dashboard.php` logged out redirects to login | | |
| T9 | Photo approval / rejection | Admin -> Approvals: approve one photo, reject another | Status changes in DB; only the approved photo appears in the slideshow | | |
| T10 | Automatic slideshow | Open `/slideshow.php` with 3+ approved photos | Each photo shows ~5 s with fade; no repeat until all shown; F/button toggles full screen; name shown only for photos with name consent | | |
| T10b | Auto refresh | Keep slideshow open, approve a new photo | New photo joins within ~10 s without reloading | | |
| T10c | Settings | Admin -> Settings: set duration to 8, disable slideshow | TV uses 8 s; when disabled shows "currently turned off" after next refresh | | |
| T11 | Multiple simultaneous uploads | Two browsers (or one normal + one private window) register different visitors and upload at the same moment | Each visitor's photos are stored under the correct `visitor_id`; no mixed or overwritten files; unique file names | | |
| T12 | Photo deletion request | Visitor: `/delete_request.php` select a photo, send. Admin: Deletion Requests -> approve | Photo disappears from the slideshow immediately after the request; after approval file and DB row are deleted; request kept as "approved" | | |
| T13 | Direct file access | Open `/uploads/photos/<file>` directly; open `/api/image.php?id=<pending photo id>` in a private window | Both blocked (403/404). Approved photo via `api/image.php` loads | | |
| T14 | CSRF | Submit a form after deleting the hidden `csrf_token` field (browser dev tools) | Request rejected (419 / security message) | | |
| T15 | XSS | Register with name `<script>alert(1)</script>` | Shown as plain text everywhere (admin, slideshow); no alert | | |
| T16 | Admin search | Admin -> Visitors: search by name, email, mobile | Matching visitors listed | | |
| T17 | Delete visitor | Admin deletes a visitor | Visitor, photo rows and image files removed | | |
