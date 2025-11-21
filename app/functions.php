<?php
// app/functions.php
$config = require __DIR__ . '/config.php';

/**
 * Simple PDO connection (singleton)
 * @return PDO
 */
function db(): PDO {
    static $pdo = null;
    global $config;
    if ($pdo === null) {
        $db = $config->db;
        $dsn = "mysql:host={$db->host};dbname={$db->name};charset={$db->charset}";
        $opts = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        $pdo = new PDO($dsn, $db->user, $db->pass, $opts);
    }
    return $pdo;
}

/**
 * Render view
 */
function view(string $path, array $data = []) {
    extract($data, EXTR_SKIP);
    $full = __DIR__ . '/../views/' . $path;
    if (!file_exists($full)) {
        throw new Exception("View not found: {$full}");
    }
    include $full;
}

/**
 * Escape output
 */
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Simple paginator offset calculation
 */
function paginate_offset(int $page, int $per_page): int {
    return max(0, ($page - 1) * $per_page);
}
