<?php
require_once __DIR__ . '/includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $cart = $_SESSION['cart'] ?? [];
    $removeId = filter_var($_POST['remove_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($removeId !== false && $removeId !== null) {
        unset($cart[$removeId]);
        $_SESSION['cart'] = $cart;
        flash('Cake removed from your cart.');
        redirectTo('cart.php');
    }
    $quantities = is_array($_POST['quantity'] ?? null) ? $_POST['quantity'] : [];
    $notes = is_array($_POST['cake_note'] ?? null) ? $_POST['cake_note'] : [];
    foreach ($cart as $id => $entry) {
        $quantity = filter_var($quantities[$id] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);
        $note = trim((string) ($notes[$id] ?? ''));
        if ($quantity === false || strlen($note) > 1200) {
            flash('Quantity must be 1–20 and each cake note must be short.', 'error');
            redirectTo('cart.php');
        }
        $cart[$id] = ['quantity' => (int) $quantity, 'cake_note' => $note];
    }
    $_SESSION['cart'] = $cart;
    if (isset($_POST['checkout'])) {
        redirectTo('checkout.php');
    }
    flash('Cart updated.');
    redirectTo('cart.php');
}
$items = cartItems();
pageHeader('Your Cart', 'cart');
?>
<h1>Your Cart</h1>
<?php if (!$items): ?>
    <div class="store-panel"><h2>Your cart is empty.</h2><p><a class="store-btn" href="index.php#cakes">Browse cakes</a></p></div>
<?php else: ?>
<div class="store-panel">
<form method="post" action="cart.php">
<?= csrfInput() ?>
<?php foreach ($items as $product): ?>
<div class="store-cart-item">
    <img src="<?= h(cakeImage($product['image'])) ?>" alt="<?= h($product['name']) ?>">
    <div>
        <h2><?= h($product['name']) ?></h2>
        <p><?= amount((int) $product['price']) ?> each</p>
        <div class="store-field"><label for="note-<?= (int) $product['id'] ?>">Cake message / notes</label>
            <textarea id="note-<?= (int) $product['id'] ?>" name="cake_note[<?= (int) $product['id'] ?>]" maxlength="200" placeholder="e.g. Happy Birthday Sara, no nuts, pink frosting"><?= h($product['cake_note']) ?></textarea>
            <small>Optional — tell us what to write on this cake, or any preferences.</small>
        </div>
    </div>
    <div class="store-item-side"><div class="store-field"><label for="quantity-<?= (int) $product['id'] ?>">Quantity</label>
       <input class="store-quantity" id="quantity-<?= (int) $product['id'] ?>" type="number" name="quantity[<?= (int) $product['id'] ?>]" min="1" max="20" value="<?= (int) $product['quantity'] ?>"></div>
       <p><strong><?= amount($product['subtotal']) ?></strong></p>
       <button class="store-btn store-btn-secondary" type="submit" name="remove_id" value="<?= (int) $product['id'] ?>">Remove</button>
    </div>
</div>
<?php endforeach; ?>
<div class="store-totals">Total: <?= amount(cartTotal($items)) ?></div>
<div class="store-cart-actions"><a class="store-btn store-btn-secondary" href="index.php#cakes">Continue shopping</a>
<button class="store-btn" name="save_cart" type="submit" value="1">Save quantities & notes</button>
<button class="store-btn" name="checkout" type="submit" value="1">Save &amp; checkout</button></div>
</form>
<p class="store-muted">Save quantities & notes before checkout to include them with your order.</p>
</div>
<?php endif; ?>
<?php pageFooter(); ?>
