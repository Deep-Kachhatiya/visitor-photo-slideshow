# Architecture

## Technology stack and reasons
| Layer | Choice | Reason |
|-------|--------|--------|
| Backend | Core PHP 8+ | Required; easy to read and explain |
| Database | MySQL (PDO) | Relational data, foreign keys, transactions |
| UI | HTML5, CSS3, Bootstrap 5 | Responsive layout with little code |
| JS | Vanilla JS + XHR/fetch | Required; no build tools |
| Server | Apache (XAMPP) | Common student setup; `.htaccess` protects folders |

## Application architecture
Simple "page controller" style, no framework:
```
Browser -> page (register.php, upload.php, admin/*.php)  -> includes/ helpers -> PDO -> MySQL
Browser (AJAX) -> api/upload.php | api/slideshow.php | api/delete_request.php | api/image.php
```
- `config/database.php` - reads `.env`, creates the PDO connection.
- `includes/functions.php` - session start, escaping, validation, visitor identification, photo helpers.
- `includes/csrf.php` - CSRF token create/verify.
- `includes/auth.php` - admin login, session timeout, `require_admin()`.
- `includes/upload_handler.php` - secure per-file validation and storage.
- `includes/header.php` / `footer.php` - shared layout.
- `api/` - endpoints (upload, slideshow JSON feed, image streaming, deletion request).
- `admin/` - protected pages; each begins with `require_admin()`.
- `uploads/photos/` - stored images (direct web access denied).

## Database schema
- **visitors**(id PK, unique_visitor_id UNIQUE, full_name, email UNIQUE NULL, mobile UNIQUE NULL, created_at, updated_at)
- **photos**(id PK, visitor_id FK->visitors CASCADE, file_name UNIQUE, file_path, original_name, mime_type, file_size, consent_public_display, consent_display_name, approval_status ENUM, uploaded_at)
- **admins**(id PK, username UNIQUE, password hash, created_at)
- **slideshow_settings**(id PK, display_duration, auto_refresh_interval, slideshow_enabled, updated_at)
- **deletion_requests**(id PK, visitor_id FK CASCADE, photo_id FK->photos SET NULL, photo_original_name, reason, request_status ENUM, created_at, processed_at)

## Entity relationship diagram
```mermaid
erDiagram
    VISITORS ||--o{ PHOTOS : uploads
    VISITORS ||--o{ DELETION_REQUESTS : makes
    PHOTOS   ||--o{ DELETION_REQUESTS : "is subject of"
    VISITORS {
        int id PK
        string unique_visitor_id UK
        string full_name
        string email UK
        string mobile UK
    }
    PHOTOS {
        int id PK
        int visitor_id FK
        string file_name UK
        bool consent_public_display
        bool consent_display_name
        enum approval_status
    }
    DELETION_REQUESTS {
        int id PK
        int visitor_id FK
        int photo_id FK
        enum request_status
    }
    ADMINS { int id PK string username UK string password }
    SLIDESHOW_SETTINGS { int id PK int display_duration int auto_refresh_interval bool slideshow_enabled }
```

## Photo upload workflow
1. Form (register.php / upload.php) -> JS checks count/size/type -> AJAX POST to `api/upload.php` with CSRF token.
2. Server verifies CSRF, file count (<=10) and consent.
3. Register mode: `identify_visitor()` finds the existing profile (ID + email/mobile) or creates a new one (transaction).
4. For **each** file separately: size, extension, real MIME (finfo), `getimagesize()` -> random file name -> DB transaction (move file + INSERT) -> rollback and delete file on failure.
5. Results stored in session -> `success.php` shows one line per file.
Simultaneous uploads are safe because names are random (128-bit), each INSERT carries the visitor ID, and UNIQUE keys stop duplicate profiles.

## Slideshow workflow
1. `slideshow.php` loads `assets/js/slideshow.js`.
2. JS calls `api/slideshow.php` -> returns only `approved` + `consent_public_display = 1` photos without a pending deletion request; the name is included only when `consent_display_name = 1`.
3. JS picks a random photo not yet shown, preloads it, cross-fades two `<img>` layers, waits `display_duration` seconds.
4. Every `auto_refresh_interval` seconds the list is reloaded; new photos join the current round, removed ones disappear.
5. When all photos were shown, a new round starts.

## Security design
- **SQL injection**: PDO prepared statements everywhere (user text never concatenated into SQL; LIKE wildcards escaped).
- **XSS**: all output passes through `e()` (`htmlspecialchars`); JS uses `textContent`.
- **CSRF**: per-session token on every POST form and AJAX upload; SameSite=Lax cookies.
- **Sessions**: HttpOnly, SameSite, strict mode, ID regenerated on login and visitor identification, 30-minute admin idle timeout.
- **Passwords**: `password_hash()` / `password_verify()`, rehash support, login lock after 5 failures, uniform error text.
- **Uploads**: allow-list of extension + real MIME + image parse, random server-chosen file names, folder denied by `.htaccess`, files streamed by `api/image.php` with ownership/approval checks and `nosniff`.
- **Privacy**: explicit consent checkboxes stored per photo, name shown only with its own consent, deletion requests hide photos immediately.
- **Secrets**: DB credentials only in `.env` (git-ignored, web access denied).
