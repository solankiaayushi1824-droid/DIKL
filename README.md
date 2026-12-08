# Digital Indian Knowledge Library (DIKL)

A college project for exploring Indian Knowledge Systems, built with HTML, CSS, vanilla JavaScript, PHP 8, PDO and MariaDB/MySQL. The collection contains 25 **demonstration placeholders**; the PDFs are not manuscript scans or translations. The PDF text is in English even when the catalogue describes a resource in another language.

## Run with Docker

Requirements: Docker Desktop (or Docker Engine with Compose) running, and an available port 8081.

```sh
docker compose up -d --build
```

Open http://localhost:8081. To use another port, run `DIKL_PORT=8082 docker compose up -d --build`. The database and example records are initialized on the first start; they persist in the `dikl_db` Docker volume. The example development credentials in `compose.yaml` are for local use only. The web service makes the bind-mounted `uploads` directory writable for local development. Do not expose this development configuration publicly.

For local testing, two fictional accounts are preloaded on a fresh Docker database:

| Role | Email | Password |
| --- | --- | --- |
| Student | `student@dikl.demo` | `Demo@12345` |
| Admin | `admin@dikl.demo` | `Demo@12345` |

The student account includes example bookmarks and notes. These public credentials are strictly for local development; remove the demo accounts before any real deployment.

To promote a different registered account to librarian from a terminal (replace the email):

```sh
docker compose exec web php scripts/promote_admin.php student@example.com
```

Log out and back in to refresh the role stored in the session. The Admin link then appears in the navigation. Stop the application with `docker compose down`. To completely reset the database and delete all user data, use `docker compose down -v` and start again. Uploaded files remain on disk and are not removed by resetting the database.

The 25 sample PDFs are included. To regenerate missing original sample PDFs, run `python3 scripts/generate_sample_pdfs.py`; for the 15 additional examples run `python3 scripts/generate_extra_demo.py` on the host. Existing PDFs are not overwritten. The latter script also regenerates `database/demo_data.sql`. For a real collection, upload appropriately licensed documents via Admin; the example records and documents are illustrative.

## XAMPP / WAMP

1. Copy the project directory into `htdocs/DIKL` (XAMPP) or `www/DIKL` (WAMP). Start Apache and MySQL. Enable the PHP `pdo_mysql` and `fileinfo` extensions.
2. Import `database/dikl_schema.sql`, then `database/seed.sql`, then `database/demo_data.sql` for the optional local demonstration accounts and extra resources, using phpMyAdmin. Your MySQL account needs database creation privileges for the first import. If your host does not allow database creation, have an administrator create `dikl` and import the table statements into it.
3. Set the database details in `config/db.php` or set `DIKL_DB_HOST`, `DIKL_DB_PORT`, `DIKL_DB_NAME`, `DIKL_DB_USER`, and `DIKL_DB_PASSWORD` in Apache's environment. The commented defaults are typical local XAMPP values; do not use them in production.
4. Ensure `uploads/pdfs` and `uploads/thumbnails` are writable by Apache. For 20 MB PDF uploads, set `upload_max_filesize=20M` and `post_max_size=24M` in PHP configuration and restart Apache.
5. Open `http://localhost/DIKL/`, register, and promote your account with `php scripts/promote_admin.php your@email.com` from the project directory. Log out and back in.

## Testing checklist

- [ ] Home page shows five subjects and 25 sample resources; links and layout work at desktop and mobile widths.
- [ ] Search by title/author and combine category, language and era filters. Clear filters and confirm an empty result message appears for a nonexistent term.
- [ ] Register, reject a duplicate email and mismatched/short passwords, log in and log out. Confirm incorrect credentials fail.
- [ ] Open a sample PDF, verify the placeholder notice, and confirm the view count increases on a new page load.
- [ ] As a logged-in user, bookmark and unbookmark a resource without reload; save and edit a note; verify both on the dashboard and after logging in again.
- [ ] Confirm a different account cannot see the first account's notes or bookmarks, and anonymous users cannot access the dashboard.
- [ ] Verify non-admin users receive 403 for admin pages. Promote an account and re-login; upload a valid PDF and optional image. Reject a renamed non-PDF, invalid image, and an oversized file.
- [ ] Edit metadata, search for the change, then delete the resource and verify its PDF, cover, bookmarks, and notes are removed. Shared files are kept while still referenced.
- [ ] Confirm POST actions reject missing/invalid CSRF tokens and uploaded files cannot execute as PHP.

## Project report outline

1. Introduction: context, motivation, problem statement, objectives, and scope.
2. Background and literature review: Indian Knowledge Systems, digital libraries, and related systems.
3. Requirements and feasibility: users, functional/non-functional requirements, limitations, and use cases.
4. System design: architecture, data-flow diagrams, ER diagram, schema, and interface design.
5. Implementation: PHP/PDO, authentication, live search, reader, notes, uploads, and access controls.
6. Testing and results: test cases, screenshots, observations, and security checks.
7. Conclusion and future work: outcomes, limitations, accessibility, digitization, and possible extensions.
8. References and appendices: sources, setup guide, code, and sample records.

## Viva questions

1. **What is DIKL?** A digital library prototype for finding and studying resources related to Indian Knowledge Systems.
2. **What is PDO?** PHP Data Objects is a database access interface that supports prepared statements.
3. **Why use prepared statements?** They separate values from SQL syntax and reduce SQL injection risk.
4. **How are passwords stored?** `password_hash` creates a one-way hash; `password_verify` checks a submitted password.
5. **What is a session?** Server-side state associated with a user's session cookie, used here to track login and role.
6. **What is CSRF and how is it addressed?** A forged cross-site request can trigger actions using a victim's session; a session-bound token is checked on state-changing forms.
7. **How does live search work?** JavaScript sends filter values using `fetch`; PHP queries the database and returns JSON, then JavaScript updates the cards.
8. **What does the foreign key do?** It enforces relationships, such as linking a note to an existing user and resource.
9. **What happens when a resource is deleted?** Related bookmarks and notes are removed by database cascades, and its unshared uploaded files are deleted.
10. **Are these PDFs original texts?** No. The included sample PDFs are explicitly labeled placeholders for testing.
11. **How is an admin distinguished?** The role is stored in the users table and checked in the session before admin pages are served.
12. **Why validate uploads?** Extension, MIME type, size, and file signature checks reduce accidental or malicious uploads; uploaded PHP execution is blocked in Apache.
