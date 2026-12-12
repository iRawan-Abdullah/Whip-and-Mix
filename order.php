<?php
require_once __DIR__ . '/includes/layout.php';
$customer = currentCustomer();
if (!$customer) redirectTo('login.php');
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    http_response_code(404);
    exit('Order not found.');
}
$query = db()->prepare('SELECT * FROM orders WHERE id = ? AND customer_id = ?');
$query->execute([$id, (int) $customer['id']]);
$order = $query->fetch();
if (!$order) {
    http_response_code(404);
    exit('Order not found.');
}
$query = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
$query->execute([$id]);
$items = $query->fetchAll();
pageHeader('Order #' . $id, 'orders');
?>
<div class="store-panel">
    <h1>Order #<?= (int) $order['id'] ?></h1>
    <p class="store-badge"><?= h(ucfirst($order['status'])) ?></p>
    <p><strong>Date placed:</strong> <?= h($order['placed_at']) ?></p>
    <p><strong>Customer:</strong> <?= h($order['full_name']) ?></p>
    <p><strong>Phone:</strong> <?= h($order['phone']) ?></p>
    <p><strong>Method:</strong> <?= $order['delivery_method'] === 'delivery' ? 'Delivery' : 'Pickup' ?></p>
    <?php if ($order['delivery_address']): ?><p><strong>Address:</strong> <?= nl2br(h($order['delivery_address'])) ?></p><?php endif; ?>
    <?php if ($order['requested_date']): ?><p><strong>Preferred date:</strong> <?= h($order['requested_date']) ?></p><?php endif; ?>
    <?php if ($order['instructions']): ?><p><strong>Special instructions:</strong> <?= nl2br(h($order['instructions'])) ?></p><?php endif; ?>
    <h2>Cakes</h2>
    <?php foreach ($items as $item): ?><div class="store-order-row">
      <div class="store-summary"><span><?= h($item['product_name']) ?> × <?= (int) $item['quantity'] ?></span><strong><?= amount((int) $item['unit_price'] * (int) $item['quantity']) ?></strong></div>
      <?php if ($item['cake_note']): ?><p class="store-muted">Cake message / notes: <?= nl2br(h($item['cake_note'])) ?></p><?php endif; ?>
    </div><?php endforeach; ?>
    <p class="store-summary"><strong>Total</strong><strong><?= amount((float) $order['total_amount']) ?></strong></p>
    <p><strong>Payment:</strong> Pay when you receive your order.</p>
    <p class="store-muted">Your order has been recorded. This page does not process a payment or automatically confirm fulfillment.</p>
    <p><a class="store-btn" href="my_orders.php">My Orders</a> <a class="store-btn store-btn-secondary" href="index.php">Shop more cakes</a></p>
</div>
<?php pageFooter(); ?>
