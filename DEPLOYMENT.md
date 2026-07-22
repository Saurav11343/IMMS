# Deploying IMMS for free

## Recommended host: InfinityFree

This application needs PHP and MySQL, so a static host such as GitHub Pages,
Netlify, or Vercel cannot run it by itself. InfinityFree supports PHP, MySQL,
SSL, `.htaccess`, and a free subdomain.

## Prepare the upload

1. Install PHP 8.1+ and Composer on your computer.
2. From the project directory, run:

   ```sh
   composer install --no-dev --optimize-autoloader
   ```

3. A local copy of the supplied export is available at
   `database/private/marks.sql`. It is intentionally ignored by Git because it
   contains student information and plaintext legacy passwords.

## Create the hosting account

1. Create a free account at <https://www.infinityfree.com/> and create a
   hosting account with a free subdomain.
2. In its control panel, create a MySQL database. Record the MySQL hostname,
   database name, username, and password. The hostname is usually not
   `localhost`; use exactly the value shown in the control panel.
3. Open phpMyAdmin for that database and import
   `database/private/marks.sql`.
4. Import `database/migrations/001_add_project_review_tables.sql`. The supplied
   export omitted the four tables required by the group/review features.

## Configure and upload

1. Copy `config/database.example.php` to `config/database.local.php`.
2. Put the four database values from the hosting control panel into that new
   file. Never commit or share `database.local.php`.
3. Upload the *contents* of this project (including `.htaccess`, `vendor`, and
   `config`) into the account's `htdocs` directory. Do not upload the outer
   project folder as an extra directory; application URLs are root-relative.
   You may omit the entire `database` directory after completing the imports.
4. Enable the free SSL certificate and force HTTPS in the hosting panel.
5. Visit the site URL. It should redirect to `/users/welcome.php`.

## Smoke test after upload

- Faculty and student login both work.
- Incorrect login produces a generic error and redirects safely.
- Each dashboard loads its CSS, images, and navigation.
- Exam scheduling and marks entry can create and update records.
- Each PDF download works. A missing `vendor/autoload.php` means Composer's
  `vendor` directory was not uploaded.
- Logging out prevents protected pages from being opened with the Back button.

## Important production limitations

The repository did not include the database schema, so it cannot be recreated
from source alone. Keep a secure SQL backup and, after verifying the export,
consider adding a schema-only export with fake seed data to version control.

The login endpoint now uses prepared statements and upgrades a legacy plaintext
password to a secure hash when that user next signs in. Ensure the `password`
columns in both `students` and `faculty` are at least `VARCHAR(255)` before
enabling public access.

Several older write/delete endpoints still need a second security pass for
prepared statements, per-role authorization, and CSRF tokens before this is
used for real student records. Free shared hosting is appropriate for a demo or
college project, but not a good final home for sensitive educational data.
