<?php
require_once __DIR__ . '/includes/layout.php';
$items = cartItems();
if (!$items) {
    flash('Add a cake to your cart first.', 'error');
    redirectTo('index.php#cakes');
}
$customer = requireCustomer();
$errors = [];
$fullName = (string) $customer['name'];
$phone = '';
$delivery = 'pickup';
$address = '';
$date = '';
$instructions = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $delivery = (string) ($_POST['delivery_method'] ?? 'pickup');
    $address = trim((string) ($_POST['delivery_address'] ?? ''));
    $date = trim((string) ($_POST['requested_date'] ?? ''));
    $instructions = trim((string) ($_POST['instructions'] ?? ''));
    if ($fullName === '' || strlen($fullName) > 120) $errors[] = 'Enter your name (up to 120 characters).';
    if (!preg_match('/^\+?[0-9\s()-]{7,24}$/', $phone)) $errors[] = 'Enter a valid phone number.';
    if (!in_array($delivery, ['pickup', 'delivery'], true)) $errors[] = 'Choose pickup or delivery.';
    if ($delivery === 'delivery' && ($address === '' || strlen($address) > 500)) $errors[] = 'Enter your delivery address (up to 500 characters).';
    if ($delivery === 'pickup') $address = '';
    if (strlen($instructions) > 2000) $errors[] = 'Order notes are too long.';
    if ($date !== '') {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date || $date < date('Y-m-d')) {
            $errors[] = 'Choose today or a future date.';
        }
    }
    if (!$errors) {
        $pdo = db();
        try {
            $pdo->beginTransaction();
            $ids = array_column($items, 'id');
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $query = $pdo->prepare("SELECT id, name, price FROM products WHERE id IN ($placeholders) FOR UPDATE");
            $query->execute($ids);
            $current = [];
            foreach ($query->fetchAll() as $product) $current[(int) $product['id']] = $product;
            $total = 0;
            foreach ($items as $item) {
                $id = (int) $item['id'];
                if (!isset($current[$id])) throw new RuntimeException('Some cakes are no longer available.');
                $total += (int) $current[$id]['price'] * (int) $item['quantity'];
            }
            $order = $pdo->prepare('INSERT INTO orders (customer_id, full_name, phone, delivery_method, delivery_address, requested_date, instructions, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $order->execute([(int) $customer['id'], $fullName, $phone, $delivery, $address !== '' ? $address : null, $date !== '' ? $date : null, $instructions !== '' ? $instructions : null, $total, 'pending']);
            $orderId = (int) $pdo->lastInsertId();
            $line = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, cake_note) VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($items as $item) {
                $id = (int) $item['id'];
                $line->execute([$orderId, $id, $current[$id]['name'], (int) $current[$id]['price'], (int) $item['quantity'], $item['cake_note'] !== '' ? $item['cake_note'] : null]);
            }
            $pdo->commit();
            unset($_SESSION['cart']);
            flash('Your order has been placed!');
            redirectTo('order.php?id=' . $orderId);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = $e instanceof RuntimeException ? $e->getMessage() : 'Could not place the order. Please try again.';
        }
    }
}
pageHeader('Checkout');
?>
<h1>Checkout</h1>
<?php errorList($errors); ?>
<div class="store-columns">
<div class="store-panel">
    <h2>Order details</h2>
    <form method="post" action="checkout.php">
        <?= csrfInput() ?>
        <div class="store-field"><label for="full_name">Full name</label><input id="full_name" name="full_name" type="text" maxlength="120" value="<?= h($fullName) ?>" required></div>
        <div class="store-field"><label for="email">Email</label><input id="email" value="<?= h($customer['email']) ?>" type="email" readonly><small>Your order is saved to this account.</small></div>
        <div class="store-field"><label for="phone">Phone number</label><input id="phone" name="phone" type="tel" maxlength="24" value="<?= h($phone) ?>" placeholder="+966 5X XXX XXXX" required></div>
        <div class="store-field"><label>How would you like to get your order?</label><div class="store-choice">
            <label><input type="radio" name="delivery_method" value="pickup" <?= $delivery === 'pickup' ? 'checked' : '' ?>> Pickup</label>
            <label><input type="radio" name="delivery_method" value="delivery" <?= $delivery === 'delivery' ? 'checked' : '' ?>> Delivery</label>
        </div></div>
        <div class="store-field"><label for="address">Delivery address (if delivery)</label><textarea id="address" name="delivery_address" maxlength="500" placeholder="City, neighborhood, street and building"><?= h($address) ?></textarea></div>
        <div class="store-field"><label for="requested_date">Preferred date (optional)</label><input id="requested_date" name="requested_date" type="date" min="<?= date('Y-m-d') ?>" value="<?= h($date) ?>"><small>Requested date only; subject to confirmation.</small></div>
        <div class="store-field"><label for="instructions">Special instructions for the order (optional)</label><textarea id="instructions" name="instructions" maxlength="1000" placeholder="Allergies, preferred colors, event details, or anything else we should know"><?= h($instructions) ?></textarea></div>
        <p><strong>Payment:</strong> Pay when you receive your order. No online payment is collected.</p>
        <button class="store-btn" type="submit">Place order — <?= amount(cartTotal($items)) ?></button>
    </form>
</div>
<aside class="store-panel">
    <h2>Your order</h2>
    <?php foreach ($items as $item): ?><div class="store-order-row"><h3><?= h($item['name']) ?> × <?= (int) $item['quantity'] ?></h3><div><?= amount($item['subtotal']) ?></div>
    <?php if ($item['cake_note']): ?><p class="store-muted">Cake note: <?= h($item['cake_note']) ?></p><?php endif; ?></div><?php endforeach; ?>
    <p class="store-summary"><span>Total</span><strong><?= amount(cartTotal($items)) ?></strong></p>
    <p class="store-muted"><a href="cart.php">Edit cake notes or quantities</a></p>
</aside>
</div>
<?php pageFooter(); ?>
