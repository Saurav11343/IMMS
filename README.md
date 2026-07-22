# Internal Marks Management System (IMMS)

IMMS is a PHP and MySQL application for managing students, faculty, project
groups, exam schedules, internal marks, reviews, results, and PDF reports.

## Requirements

- PHP 8.1 or newer
- MySQL 8 or MariaDB 10.4+
- PHP extensions: `mysqli` and `zip`
- Composer 2
- Apache with `.htaccess` support

## Local installation with XAMPP

1. Clone or download this repository into a local directory.
2. Open PowerShell in the project directory.
3. Install the PHP dependencies:

   ```powershell
   composer install
   ```

4. Create a MySQL database named `marks`.
5. Import the private database export first:

   ```text
   database/private/marks.sql
   ```

6. Import the missing project and review tables second:

   ```text
   database/migrations/001_add_project_review_tables.sql
   ```

7. Copy `config/database.example.php` to
   `config/database.local.php` and enter the local database details:

   ```php
   <?php

   return [
       'host' => '127.0.0.1',
       'port' => 3306,
       'name' => 'marks',
       'user' => 'root',
       'password' => '',
   ];
   ```

8. Serve the repository as the web root and open `/` in a browser.

`config/database.local.php` is ignored by Git and must never be committed.

## Installing Composer on Windows

1. Install XAMPP and confirm that `D:\xampp\php\php.exe` exists. Adjust the
   drive letter if XAMPP is installed elsewhere.
2. Download and run the official
   [Composer Windows installer](https://getcomposer.org/Composer-Setup.exe).
3. Select the XAMPP `php.exe` when prompted.
4. Open a new PowerShell window and verify the installation:

   ```powershell
   composer --version
   php --version
   ```

5. If Composer reports that ZIP is unavailable, open the PHP configuration
   file, normally `D:\xampp\php\php.ini`, and change:

   ```ini
   ;extension=zip
   ```

   to:

   ```ini
   extension=zip
   ```

6. Reopen PowerShell and install the production dependencies:

   ```powershell
   cd D:\IMMS
   composer install --no-dev --optimize-autoloader
   ```

7. Confirm that `vendor/autoload.php` exists.

## Free deployment on InfinityFree

InfinityFree is suitable for demonstrations because it supports PHP, MySQL,
`.htaccess`, SSL, and free subdomains. GitHub Pages cannot host this application
because GitHub Pages does not execute PHP or provide MySQL.

### 1. Create the hosting account

1. Register at [InfinityFree](https://www.infinityfree.com/).
2. Create a hosting account and choose a free subdomain.
3. Wait for the account to become active.
4. Open **Manage → Control Panel**.

### 2. Create and import the database

1. Open **MySQL Databases** in the InfinityFree control panel.
2. Create a database and save its hostname, complete database name, username,
   and password.
3. Open phpMyAdmin for the new database.
4. Import `database/private/marks.sql`.
5. Import `database/migrations/001_add_project_review_tables.sql`.
6. Confirm that the database contains 16 tables.

The InfinityFree MySQL hostname is not `localhost`. Use the exact SQL hostname
shown in the control panel.

### 3. Configure the production database

Copy `config/database.example.php` to `config/database.local.php` and enter the
values shown by InfinityFree:

```php
<?php

return [
    'host' => 'sql123.infinityfree.com',
    'port' => 3306,
    'name' => 'if0_12345678_marks',
    'user' => 'if0_12345678',
    'password' => 'YOUR_HOSTING_PASSWORD',
];
```

The values above are examples only. Do not commit the real configuration.

### 4. Upload the website

Using FileZilla is more reliable than the browser file manager.

1. Install [FileZilla Client](https://filezilla-project.org/).
2. Copy the FTP host, username, and password from InfinityFree's **FTP
   Details** page.
3. Connect using FTP port `21`.
4. Open the domain's `htdocs` directory on the server.
5. Upload the contents of this repository directly into `htdocs`.

The server should contain:

```text
htdocs/
├── .htaccess
├── index.php
├── authentication/
├── bootstraps/
├── config/
│   └── database.local.php
├── exam_crood/
├── faculty/
├── guide/
├── hod/
├── images/
├── student/
├── users/
└── vendor/
```

Do not upload `.git`, `.agents`, or `database`. The SQL files are unnecessary
on the web server after the database imports are complete.

### 5. Test the deployment

Open `https://your-subdomain.free.nf/` and verify:

- The welcome page and CSS load correctly.
- Faculty and student login work.
- Incorrect login attempts are rejected.
- Dashboards and navigation work.
- Exam scheduling and marks operations work.
- PDF reports download correctly.
- Logout blocks subsequent access to protected pages.

## Using a GitHub repository

GitHub can store the source code, but it cannot run this PHP application.
InfinityFree also does not pull a Git repository directly. The simplest process
is:

1. Commit and push the source code to GitHub.
2. Keep `config/database.local.php` and `database/private/marks.sql` out of Git.
3. Run Composer locally.
4. Upload the application and `vendor` directory to InfinityFree with FileZilla.

Automatic deployment is possible with GitHub Actions and an FTP deployment
action. Store FTP and database credentials as encrypted GitHub Actions secrets;
never write them directly into a workflow or commit them to the repository.

## Security notes

- The supplied private database contains student information and legacy
  plaintext passwords. It is ignored by Git and must not be published.
- Existing plaintext passwords are upgraded to secure hashes after a successful
  login. Reset predictable/default passwords before making the site public.
- Use HTTPS for all production access.
- Back up the database regularly.
- A further security review of legacy write/delete endpoints is recommended
  before using the system for real educational records.

## Troubleshooting

### Database connection error

Check all values in `config/database.local.php`, especially the InfinityFree
SQL hostname and full database name.

### HTTP 500

Review the hosting error page/logs. Temporarily renaming `.htaccess` can help
identify whether an Apache directive is unsupported.

### Missing `vendor/autoload.php`

Run:

```powershell
composer install --no-dev --optimize-autoloader
```

Then upload the complete `vendor` directory.

### CSS or images are missing

Ensure the project contents are directly inside `htdocs`, not inside an extra
`htdocs/IMMS` directory.

### A table is missing

Import both SQL files in the documented order.

## Additional documentation

See [DEPLOYMENT.md](DEPLOYMENT.md) for the shorter deployment checklist.
