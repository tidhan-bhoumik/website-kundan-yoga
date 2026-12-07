<?php
/** MySQL connector + small prepared-statement helpers. */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $db->set_charset('utf8mb4');
} catch (Throwable $t) {
    http_response_code(500);
    exit('<h3 style="font-family:sans-serif">Database connection failed.</h3>' .
         (DEBUG ? '<pre>' . htmlspecialchars($t->getMessage()) . '</pre>' : '<p>Check config/config.php</p>'));
}

function db_query(string $sql, array $params = []): mysqli_stmt {
    global $db;
    $stmt = $db->prepare($sql);
    if ($params) {
        $types = '';
        foreach ($params as $p) { $types .= is_int($p) ? 'i' : (is_float($p) ? 'd' : 's'); }
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}
function db_all(string $sql, array $params = []): array {
    $s = db_query($sql, $params);
    $rows = $s->get_result()->fetch_all(MYSQLI_ASSOC);
    $s->close();
    return $rows;
}
function db_one(string $sql, array $params = []): ?array {
    $rows = db_all($sql, $params);
    return $rows[0] ?? null;
}
function db_val(string $sql, array $params = []) {
    $r = db_one($sql, $params);
    return $r ? array_values($r)[0] : null;
}
function db_exec(string $sql, array $params = []): int {
    $s = db_query($sql, $params);
    $n = $s->affected_rows;
    $s->close();
    return $n;
}
function db_last_id(): int { global $db; return (int)$db->insert_id; }
