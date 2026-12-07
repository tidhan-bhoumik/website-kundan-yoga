<?php
/** Loaded first by every page: config, session, DB, helpers, login check. */
require_once __DIR__ . '/../config/config.php';

if (DEBUG) { ini_set('display_errors', '1'); error_reporting(E_ALL); }
else       { ini_set('display_errors', '0'); }

date_default_timezone_set(TIMEZONE);
session_name(SESSION_NAME);
session_set_cookie_params([
    'lifetime' => 0, 'path' => '/', 'httponly' => true,
    'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']),
]);
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';

if (empty($PUBLIC_PAGE)) { require_login(); }
