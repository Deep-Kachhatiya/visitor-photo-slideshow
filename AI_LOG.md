# AI Log

This file must contain **real** interactions only. Keep adding entries as you keep working with an AI assistant.
Entries below are what actually happened while this project was generated. Add your own prompts, the answers you got
and how you verified them.

> Important honesty note: the build environment used to generate this project had **no PHP interpreter**, so the code
> was **not executed or linted** there. Everything must be tested on your XAMPP (see `TESTING.md`). Any bug you find
> while testing is a valuable entry for this log.

## Entry 1 - Full project request
- **Prompt (summary):** "Act as a senior PHP developer... build the Visitor Photo Slideshow (PHP 8, MySQL, Bootstrap 5, XAMPP) with admin dashboard, consent, returning-visitor identification, slideshow and documentation. Give me the code as a zip."
- **AI output:** complete project (SQL file, `includes/`, `api/`, `admin/`, public pages, JS, docs).
- **What I (student) checked / still must check:** run T1-T17 in `TESTING.md`; read every file so I can explain it.

## Entry 2 - Mistake found: wrong design for deletion requests (design review)
- **AI suggestion:** first idea was `deletion_requests.photo_id ... ON DELETE CASCADE`.
- **Problem:** when an admin approves a request and deletes the photo, the cascade would also delete the request row, so the history/audit trail disappears and the "approved" status could never be shown.
- **How it was identified:** reasoning through the approve-and-delete flow before finalising the SQL.
- **Fix:** `photo_id` is nullable with `ON DELETE SET NULL`, plus a `photo_original_name` snapshot column.

## Entry 3 - Mistake found: CSS class that does not exist on the slideshow page (code review)
- **AI output:** `slideshow.js` hides/shows the status message with Bootstrap's `d-none` class, but `slideshow.php` intentionally does not load Bootstrap, so the message could never be hidden.
- **How it was identified:** re-reading the slideshow page and the script together.
- **Fix:** added `.tv-body .d-none { display: none !important; }` to `assets/css/style.css`.

## Entry 4 - Mistake found: shell command created wrong folders (tooling)
- **AI output:** a `mkdir -p {admin,assets/css,...}` command was run in a shell without brace expansion, which created a folder literally named `{admin,assets` and the first batch of file writes failed.
- **How it was identified:** the tool output showed "Directory nonexistent" errors and `ls` showed the odd folder name.
- **Fix:** removed the bad folder, created each folder with a loop, and re-wrote the files.

## Template for your next entries
- **Prompt:**
- **AI response (summary):**
- **Was it correct? How did I verify?**
- **If wrong: what was wrong and how I fixed it:**
