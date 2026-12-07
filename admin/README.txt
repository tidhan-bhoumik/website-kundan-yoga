KUNDAN YOGA ADMIN PANEL  (Core PHP + MySQL)

PUBLISH
1. Upload "admin" and "uploads" folders into public_html (next to your website files).
2. Edit admin/config/config.php -> DB_NAME, DB_USER, DB_PASS.
3. "uploads" folder must be writable (755, or 775 if upload fails).
4. Open yourdomain.com/admin/login.php
   First visit auto-creates table `admin_users` with login:  admin / ChangeMe@123
   (If your DB user cannot CREATE tables, import admin/admin_users.sql in phpMyAdmin.)
5. Profile -> change username/password immediately.

FORGOT PASSWORD: in phpMyAdmin run  DELETE FROM admin_users;  then open login.php again
-> the default admin / ChangeMe@123 is created again.

CSS NOT LOADING?  Open yourdomain.com/admin/assets/css/admin.css directly.
 - It should show CSS text. If 404, the folder was uploaded in the wrong place.
 - Admin URL path is auto-detected, so subfolders (e.g. /kundan/admin) work too.

IMAGES: stored as uploads/<module>/file.jpg. Front end: <img src="/<?= $row['image'] ?>">
BLOG "VIEW" LINK: set BLOG_URL_PATTERN in config.php (default /blog/{slug}).
