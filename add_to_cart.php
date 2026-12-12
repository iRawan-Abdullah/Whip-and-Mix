<?php
require_once __DIR__ . '/includes/bootstrap.php';
requirePost();
$id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$quantity = filter_var($_POST['quantity'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);
if ($id === false || $quantity === false) {
    flash('Please choose a valid cake and quantity.', 'error');
    redirectTo('index.php#cakes');
}
$check = db()->prepare('SELECT id FROM products WHERE id = ?');
$check->execute([$id]);
if (!$check->fetch()) {
    flash('This cake is no longer available.', 'error');
    redirectTo('index.php#cakes');
}
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) $_SESSION['cart'] = [];
$existing = $_SESSION['cart'][$id] ?? ['quantity' => 0, 'cake_note' => ''];
$_SESSION['cart'][$id] = [
    'quantity' => min(20, (int) $existing['quantity'] + (int) $quantity),
    'cake_note' => (string) ($existing['cake_note'] ?? ''),
];
flash('Cake added to your cart.');
redirectTo('cart.php');
