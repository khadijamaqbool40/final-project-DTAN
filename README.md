# Sadaf Resort Website

A professional responsive hotel website for Sadaf Resort in Gwadar, Balochistan, Pakistan.

## Project Structure

- Public pages: `index.html`, `about.html`, `services.html`, `rooms.html`, `gallery.html`, `contact.html`
- Styles: `css/style.css`
- Scripts: `js/custom.js`
- Admin pages: `admin/login.php`, `admin/dashboard.php`, `admin/rooms.php`, `admin/gallery.php`, `admin/messages.php`
- PHP backend: `php/contact.php`, `php/db.php`
- Shared includes: `includes/config.php`, `includes/db.php`, `includes/functions.php`
- Database script: `database/sadaf_resort.sql`

## Admin Login

- Username: `admin`
- Password: `admin123`

## XAMPP Setup

1. Copy the whole project folder into `htdocs`.
2. Start Apache and MySQL in XAMPP.
3. Import `database/sadaf_resort.sql` into phpMyAdmin.
4. Open the public site in the browser:
   - http://localhost/myfile/
5. Open the admin panel:
   - http://localhost/myfile/admin/login.php

## Notes

- The public website uses HTML/CSS/Bootstrap/vanilla JavaScript.
- PHP is only used for backend actions like contact form submission, admin authentication, and database operations.
- Images can be uploaded in the admin gallery and room management pages.
