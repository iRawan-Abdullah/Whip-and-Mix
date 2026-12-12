<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $name = getenv('DB_NAME') ?: 'cakeshop_db';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS');
    $pass = $pass === false ? '' : $pass;

    try {
        $pdo = new PDO(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (PDOException $e) {
        http_response_code(503);
        exit('Database unavailable. Import shop_setup.sql and check the database connection settings.');
    }
    return $pdo;
}

function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfInput(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrfToken()) . '">';
}

function validCsrf(): bool
{
    return isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        && hash_equals(csrfToken(), $_POST['csrf_token']);
}

function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validCsrf()) {
        http_response_code(400);
        exit('Invalid request. Please return to the store and try again.');
    }
}

function redirectTo(string $destination): never
{
    header('Location: ' . $destination, true, 303);
    exit;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function currentCustomer(): ?array
{
    return isset($_SESSION['customer']) && is_array($_SESSION['customer'])
        ? $_SESSION['customer'] : null;
}

function requireCustomer(): array
{
    $customer = currentCustomer();
    if (!$customer) {
        redirectTo('login.php?next=checkout');
    }
    return $customer;
}

function cartCount(): int
{
    $count = 0;
    foreach (($_SESSION['cart'] ?? []) as $entry) {
        $count += (int) ($entry['quantity'] ?? 0);
    }
    return $count;
}

function cartItems(): array
{
    $cart = $_SESSION['cart'] ?? [];
    if (!is_array($cart) || !$cart) {
        return [];
    }
    $ids = array_values(array_filter(array_map('intval', array_keys($cart)), fn($id) => $id > 0));
    if (!$ids) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $query = db()->prepare("SELECT id, name, description, image, price FROM products WHERE id IN ($placeholders)");
    $query->execute($ids);
    $items = [];
    foreach ($query->fetchAll() as $product) {
        $id = (int) $product['id'];
        $entry = $cart[$id] ?? $cart[(string) $id] ?? [];
        $quantity = max(1, min(20, (int) ($entry['quantity'] ?? 1)));
        $product['quantity'] = $quantity;
        $product['cake_note'] = (string) ($entry['cake_note'] ?? '');
        $product['subtotal'] = (int) $product['price'] * $quantity;
        $items[] = $product;
    }
    return $items;
}

function cartTotal(array $items): int
{
    return array_sum(array_column($items, 'subtotal'));
}

function amount(int|float $value): string
{
    return number_format((float) $value, 2) . ' SAR';
}

function cakeImage(string $filename): string
{
    return 'assets/uploads/' . rawurlencode(basename($filename));
}
