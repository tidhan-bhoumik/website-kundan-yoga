<?php
/** Login / logout / session guard. */
function is_logged_in(): bool {
    if (empty($_SESSION['admin_logged'])) return false;
    if (time() - ($_SESSION['last_seen'] ?? 0) > SESSION_IDLE_MINUTES * 60) {
        $_SESSION = []; return false;
    }
    $_SESSION['last_seen'] = time();
    return true;
}
function require_login(): void {
    if (!is_logged_in()) { redirect('login.php'); }
}
/** Creates admin_users if missing and seeds the first account. */
function ensure_admin_table(): void {
    db_exec("CREATE TABLE IF NOT EXISTS admin_users (
      id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(60) NOT NULL UNIQUE,
      password_hash VARCHAR(255) NOT NULL, last_login DATETIME NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) CHARACTER SET utf8mb4");
    if (!(int)db_val('SELECT COUNT(*) FROM admin_users')) {
        db_exec('INSERT INTO admin_users (username,password_hash) VALUES (?,?)',
                [DEFAULT_ADMIN_USER, password_hash(DEFAULT_ADMIN_PASS, PASSWORD_DEFAULT)]);
    }
}
/** Returns null on success, or an error message. Locks for 5 min after 5 failures. */
function attempt_login(string $user, string $pass): ?string {
    if (($_SESSION['lock_until'] ?? 0) > time()) {
        return 'Too many attempts. Try again in a few minutes.';
    }
    try { ensure_admin_table(); }
    catch (Throwable $t) { return 'Could not create admin_users table. Run admin_users.sql in phpMyAdmin.' . (DEBUG ? ' ' . $t->getMessage() : ''); }
    $u = db_one('SELECT id,username,password_hash FROM admin_users WHERE username=?', [$user]);
    if ($u && password_verify($pass, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION = ['admin_logged' => true, 'last_seen' => time(), 'admin_id' => (int)$u['id'], 'admin_user' => $u['username']];
        db_exec('UPDATE admin_users SET last_login=NOW() WHERE id=?', [$u['id']]);
        return null;
    }
    $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
    if ($_SESSION['fails'] >= 5) { $_SESSION['lock_until'] = time() + 300; $_SESSION['fails'] = 0; }
    usleep(600000);
    return 'Invalid username or password.';
}
function do_logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
