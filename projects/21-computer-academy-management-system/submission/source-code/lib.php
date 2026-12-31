<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $page, string $message = '', array $query = []): void {
    $url = 'index.php?page=' . urlencode($page);
    if ($message !== '') $url .= '&message=' . urlencode($message);
    foreach ($query as $key => $value) $url .= '&' . urlencode((string) $key) . '=' . urlencode((string) $value);
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string {
    if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    if (!isset($_POST['csrf'], $_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string) $_POST['csrf'])) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
}

function user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): array {
    if (!$u = user()) redirect('login', 'Please sign in.');
    return $u;
}

function require_role(array $roles): array {
    $u = require_login();
    if (!in_array($u['role'], $roles, true)) {
        http_response_code(403);
        exit('Access denied.');
    }
    return $u;
}

function flash(string $key): ?string {
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function set_flash(string $key, string $value): void {
    $_SESSION['flash'][$key] = $value;
}

function post(string $key, string $default = ''): string {
    return trim((string) ($_POST[$key] ?? $default));
}

function query(string $sql, array $params = []): PDOStatement {
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement;
}

function one(string $sql, array $params = []): ?array {
    $row = query($sql, $params)->fetch();
    return $row ?: null;
}

function all(string $sql, array $params = []): array {
    return query($sql, $params)->fetchAll();
}

function decimal(string $value): float {
    return is_numeric($value) ? (float) $value : 0.0;
}

function money(float $value): string {
    return number_format($value, 2);
}

function status_badge(string $status): string {
    if (in_array($status, ['active','paid','present','completed'], true)) $class = 'success';
    elseif (in_array($status, ['pending','partial','late'], true)) $class = 'warning';
    elseif (in_array($status, ['inactive','cancelled','absent','unpaid'], true)) $class = 'danger';
    else $class = 'secondary';
    return '<span class="badge text-bg-' . $class . '">' . e(ucfirst($status)) . '</span>';
}
