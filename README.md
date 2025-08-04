# Souini Hosting CMS

A complete, easy-to-use CMS system for a modern web hosting company. This platform allows for the management of hosting and domain offers, homepage content, banners, and announcements through a user-friendly admin panel.

## Features

-   Admin-managed hosting and domain offers (CRUD)
-   News and announcements system
-   Homepage banner management with file uploads
-   Editable homepage sections (Hero, CTA, etc.)
-   Global settings for SEO (site title, description) and contact info
-   Secure admin panel with password hashing

## Requirements

-   A web server with PHP 8.0 or newer
-   A MySQL or MariaDB database server
-   A web browser

## Installation Instructions

Follow these steps to get the CMS up and running on your server.

### Step 1: Create a Database

1.  Log in to your web hosting control panel (e.g., cPanel, Plesk) or use a tool like phpMyAdmin.
2.  Create a new, empty database.
3.  Create a new database user and assign it a strong password.
4.  Grant this user full privileges to the new database.
5.  Make a note of the **database name**, **username**, and **password**. You will need them in the next step.

### Step 2: Configure the Database Connection

1.  Open the file `includes/db.php` in a text editor.
2.  Find the following lines of code:
    ```php
    define('DB_HOST', '127.0.0.1');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'souini_cms');
    ```
3.  Replace the placeholder values (`root`, `''`, `souini_cms`) with the actual **database host** (usually `localhost` or `127.0.0.1`), **username**, **password**, and **database name** that you created in Step 1.
4.  Save and close the file.

### Step 3: Import the Database Structure

1.  Using a tool like phpMyAdmin, select the database you created in Step 1.
2.  Find the "Import" tab.
3.  Click "Choose File" and select the `database.sql` file included with this project.
4.  Click "Go" or "Import" to run the import. This will create all the necessary tables and seed them with initial data.

### Step 4: Create Your Admin User

1.  Upload all the project files to your web server.
2.  In your web browser, navigate to the `setup_admin.php` script. For example: `https://yourdomain.com/setup_admin.php`.
3.  This will create a default administrator account with the following credentials:
    -   **Username:** `admin`
    -   **Password:** `password`
4.  You should see a success message. You can now log in to the admin panel at `https://yourdomain.com/admin/`.

### Step 5: IMPORTANT - Secure Your Installation

This is the most important step. For your site's security, you **MUST** delete the following files from your server after you have completed the setup:

1.  `setup_admin.php`
2.  `database.sql`

Failure to delete these files leaves your website vulnerable.

## Using the Admin Panel

-   Navigate to `/admin/` on your website to log in.
-   Use the sidebar to navigate between the different management modules.
-   You can change the default admin password after logging in (functionality to be added in a future version). For now, it's recommended to change it directly in the database if you need to.

---

Thank you for using Souini Hosting CMS!
