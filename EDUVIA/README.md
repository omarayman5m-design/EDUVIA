# EDUVIA — Student Learning Hub

EDUVIA is a responsive learning-resource website with a PHP/PDO administration area for maintaining educational posts and categories.

## Requirements

- XAMPP with PHP 8.x, Apache, and MySQL/MariaDB
- A modern browser with an internet connection for the Bootstrap, Bootstrap Icons, and Inter font CDNs

## Installation

1. Copy this project into XAMPP's `htdocs` directory. For the supplied project location, keep the existing folders and project root as-is.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin/`.
4. Choose **Import**, select this project's `database.sql`, and run the import. The script creates the `eduvia` database, its related tables, three categories, and four sample posts. Re-importing the sample data does not duplicate those sample rows.
5. Confirm the settings in `config/database.php` match your local MySQL server. The defaults are `localhost`, database `eduvia`, username `root`, and an empty password.
6. Visit `http://localhost/ON%20SITE/ON%20SITE/final/EDUVIA/` (or use the equivalent URL for the path where you installed the project).
7. Open the admin dashboard at `http://localhost/ON%20SITE/ON%20SITE/final/EDUVIA/admin/`.

If you install this project in a different folder beneath `htdocs`, replace the URL path accordingly. If MySQL has a password configured, update the local password in `config/database.php`; do not commit real credentials.

## Features

- Public homepage with published learning resources and category labels
- Individual article pages, including a friendly not-found state
- About EDUVIA page
- Admin dashboard with post and category totals
- Category creation and listing
- Post creation with category selection and published/draft status
- Post listing and POST-only, CSRF-protected deletion with a confirmation prompt
- Responsive public and admin layouts
- English/Arabic language switch with a saved preference and right-to-left Arabic layout

## Database

`categories` stores category IDs and names. `posts.category_id` references `categories.id` through an InnoDB foreign key. Post status is stored as `published` or `draft`; only published posts appear on the public site.

## Verification

PHP syntax checks and the available local HTTP/database checks are recorded in `Project_Report.pdf`. If the report notes that a service was unavailable during verification, start the relevant XAMPP service and repeat that check locally.

## Security note

The requested admin panel does not include an administrator sign-in flow. Keep this project on a trusted local development environment; do not expose `/admin/` to the public internet without adding authentication and access controls.

## Evidence screenshots

Add testing screenshots to the `Evidence/` folder after starting the local XAMPP services and verifying the pages in a browser.
