<?php
/**
 * Kundan Yoga Admin – central configuration.
 * Edit the values below; nothing else in the panel needs to change.
 */

/* ---------- Database ---------- */
define('DB_HOST', 'localhost');
define('DB_NAME', 'u528845774_new');
define('DB_USER', 'u528845774_new');
define('DB_PASS', 'Shyam@2026#');

/* ---------- Site / paths ---------- */
define('SITE_NAME',  'Kundan Yoga');
/* URL path of this admin folder is auto-detected (works in subfolders like /kundan/admin too).
 * Only set these two by hand if auto-detect ever gives a wrong path. */
$__ad  = str_replace('\\', '/', (string)realpath(dirname(__DIR__)));
$__dr  = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$__url = ($__dr !== '' && strpos($__ad, $__dr) === 0) ? substr($__ad, strlen($__dr)) : '/admin';
define('ADMIN_URL', $__url);                                   // e.g. /admin
define('SITE_URL',  rtrim(dirname($__url) === '/' ? '' : dirname($__url), '/'));  // e.g. '' or /kundan
unset($__ad, $__dr, $__url);
define('UPLOAD_DIR', dirname(__DIR__, 2) . '/uploads');  // absolute path on server
define('UPLOAD_REL', 'uploads');         // relative path saved in DB (e.g. uploads/blogs/x.jpg)
define('MAX_UPLOAD_MB', 3);
define('PER_PAGE', 12);
define('TIMEZONE', 'Asia/Kolkata');
define('SESSION_NAME', 'kyadmin');
define('SESSION_IDLE_MINUTES', 120);
define('DEBUG', false);                  // true only while testing

/* Public URL pattern for "View" links on the live site ({slug} is replaced) */
define('BLOG_URL_PATTERN', '/blog/{slug}');
define('PUBLIC_URL', 'https://admin.kundanyoga.com');

/* ---------- Admin login ----------
 * Accounts live in the database table `admin_users` (created automatically on first
 * visit to login.php, or run admin_users.sql in phpMyAdmin).
 * The values below are used ONLY ONCE to create the first account when the table is empty.
 */
define('DEFAULT_ADMIN_USER', 'admin');
define('DEFAULT_ADMIN_PASS', 'admin');
