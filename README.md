# Visitor Photo Slideshow

A responsive PHP + MySQL web application where visitors register, upload photos (with consent) and see approved photos
on an automatic full-screen TV slideshow. Includes a secure admin dashboard. College project - Core PHP 8, no frameworks.

## Features
- Visitor registration with unique **Visitor ID** (name required, email/mobile optional)
- Returning-visitor identification (no duplicate profiles) and view of previous photos
- Multi-photo upload (JPG/JPEG/PNG/WEBP, max 5 MB each, max 10 per submission) with per-file results
- Separate consent for public display and for showing the visitor's name
- TV slideshow: 5 s per photo (configurable), fade transitions, full-screen, auto refresh every 10 s, no repeats until all photos were shown
- Admin: dashboard stats, visitor search, profiles, approve/reject/delete photos, upload history, deletion requests, slideshow settings
- Security: PDO prepared statements, CSRF tokens, password_hash, secure sessions, server-side file checks, XSS escaping, protected upload folder

## Technology stack
PHP 8+, MySQL/MariaDB (PDO), HTML5, CSS3, Bootstrap 5, vanilla JavaScript + AJAX (XHR/fetch), Font Awesome, Apache (XAMPP).

## Installation (XAMPP)
1. Install XAMPP with **PHP 8.0 or newer** and start **Apache** and **MySQL** in the XAMPP Control Panel.
   Make sure `extension=gd`/`fileinfo` are enabled (they are by default; `fileinfo` is required).
2. Unzip the project so you get `C:\xampp\htdocs\visitor-photo-slideshow\` (macOS/Linux: `htdocs` of your XAMPP).
3. Open **http://localhost/phpmyadmin** -> **Import** -> choose `database/visitor_slideshow.sql` -> **Go**.
   (This creates the database `visitor_slideshow`, all tables and the default slideshow settings.)
4. Copy `.env.example` to `.env`. For default XAMPP use:
   ```
   DB_HOST=localhost
   DB_NAME=visitor_slideshow
   DB_USER=root
   DB_PASS=
   ```
   (If `.env` is missing the app falls back to these XAMPP defaults.)
5. Make sure `uploads/photos/` is writable (automatic on Windows; on Linux/macOS: `chmod 775 uploads/photos`).
6. Create the administrator: open **http://localhost/visitor-photo-slideshow/admin/setup.php**, choose a username and a strong password.
   The setup page works **only while no admin exists**, then disables itself.
7. Open **http://localhost/visitor-photo-slideshow/** .

> Bootstrap and Font Awesome are loaded from a CDN, so the computer needs internet access when you run the demo.

## How to run / demo flow
1. Visitor: `/register.php` -> register + upload photos -> note the Visitor ID.
2. Admin: `/admin/login.php` -> **Approvals** -> approve the photos.
3. TV: `/slideshow.php` (press **F** or the button for full screen) - approved photos appear within the refresh interval.
4. Returning visitor: `/register.php` -> same email/mobile + Visitor ID -> previous photos shown, new ones added to the same profile.
5. Deletion: `/delete_request.php` -> admin approves under **Deletion Requests**.

## Default administrator
There is **no default password** (a shipped password would be a security hole). The first admin is created via `admin/setup.php`.
To reset: delete the row in the `admins` table (phpMyAdmin) and open `admin/setup.php` again.

## Folder structure
See `ARCHITECTURE.md`.

## Screenshots
_Add screenshots here after running the project (home, register, success, slideshow, dashboard, approvals)._

| Page | Screenshot |
|------|-----------|
| Home | `docs/screenshots/home.png` |
| TV slideshow | `docs/screenshots/slideshow.png` |
| Admin dashboard | `docs/screenshots/dashboard.png` |

## Deployment
Deployment link: _https://your-deployment-link-here_ (placeholder)

## Documentation
`ASSUMPTIONS.md`, `ARCHITECTURE.md`, `TESTING.md`, `AI_LOG.md`
