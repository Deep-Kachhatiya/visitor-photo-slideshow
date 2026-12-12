# Assumptions

| # | Assumption | Why |
|---|-----------|-----|
| 1 | **Returning visitors are identified by Visitor ID + matching email or mobile.** A profile that already has an email/mobile cannot be reused with the ID alone. | Real email/SMS verification needs an external service. Requiring both the secret-ish ID and the contact detail stops a stranger from opening someone else's profile by guessing one value. |
| 2 | If someone registers with an email/mobile that already exists **without** the Visitor ID, registration is refused and they are asked for the ID. | Prevents duplicate profiles and impersonation. Trade-off: it reveals that the contact exists. Accepted for a demo. |
| 3 | A profile created with **no** email and **no** mobile can only be re-opened by anyone knowing its Visitor ID. | Nothing else exists to verify against; stated clearly in the UI ("keep your ID safe"). |
| 4 | Email and mobile are `UNIQUE` (NULLs allowed). | Database-level guarantee against duplicates, even with simultaneous requests. |
| 5 | Consent is collected **per upload** and stored per photo (`consent_public_display`, `consent_display_name`). Public-display consent is mandatory for every upload. | Consent can differ between visits; each photo carries its own proof. |
| 6 | Photos start as `pending` and need admin approval. | Required by the brief; also protects the screen from inappropriate images. |
| 7 | A photo with a **pending deletion request** is hidden from the slideshow immediately. | Privacy-first: a visitor withdrawing consent should not wait for the admin. |
| 8 | Approving a deletion request deletes the file and DB row; the request row is kept (`photo_id` becomes NULL, name snapshot kept). | Keeps an audit trail. |
| 9 | Uploaded files live in `uploads/photos/` but are **blocked by .htaccess** and served through `api/image.php`. | "Restrict access to uploaded files": unapproved photos are never publicly reachable. Approved ones are public because the slideshow is public. |
| 10 | The TV slideshow page and its JSON feed are public (no login). | A smart TV browser should open it without logging in. |
| 11 | No default admin password; first admin created through `admin/setup.php` (works once). | A hard-coded default password is a common vulnerability. |
| 12 | Login lock-out is session based (5 failures -> 5 minutes). | Simple and understandable; an attacker who discards cookies can bypass it. A production system would also rate-limit by IP in the database. |
| 13 | Visitors are "logged in" only through the PHP session after registering (no passwords). | The brief asks for no visitor accounts; the session just remembers who they are during the visit. |
| 14 | Max 10 files per submission, 5 MB each; server upload limits are raised through `.htaccess` (works with XAMPP's mod_php). | Matches requirements; 10 x 5 MB needs `post_max_size` > 50 MB. |
| 15 | Images are validated by extension + real MIME type (finfo) + `getimagesize()`, stored under a random name with an extension chosen by the server. Images are not re-encoded. | Prevents script/executable uploads; simple enough to explain. Re-encoding with GD would also strip hidden data (possible improvement). |
| 16 | Slideshow order is random without repeats until every photo was shown. | Meets "avoid repeating" requirement without a complex algorithm. |
| 17 | Bootstrap/Font Awesome come from public CDNs. | Keeps the zip small; needs internet during the demo. |
| 18 | Admin lists are capped (200-300 rows) with no pagination. | Enough for a demo; documented limitation. |
| 19 | Timestamps use the MySQL server time zone. | Simplicity. |
| 20 | Database is MySQL/MariaDB with InnoDB (XAMPP ships MariaDB; the SQL works on both). `CHECK` constraints need MariaDB 10.2+ / MySQL 8.0.16+. | Foreign keys and transactions require InnoDB. |
