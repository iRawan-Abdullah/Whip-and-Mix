<?php
require_once __DIR__ . '/includes/layout.php';
$customer = currentCustomer();
if (!$customer) redirectTo('login.php');
$query = db()->prepare('SELECT id, placed_at, status, total_amount, delivery_method FROM orders WHERE customer_id = ? ORDER BY id DESC');
$query->execute([(int) $customer['id']]);
$orders = $query->fetchAll();
pageHeader('My Orders', 'orders');
?>
<h1>My Orders</h1>
<div class="store-panel">
<?php if (!$orders): ?><p>You haven't placed an order yet.</p><p><a class="store-btn" href="index.php#cakes">Browse cakes</a></p>
<?php else: foreach ($orders as $order): ?>
    <div class="store-order-row store-summary">
        <div><h3>Order #<?= (int) $order['id'] ?></h3><p><?= h($order['placed_at']) ?> · <?= h(ucfirst($order['status'])) ?> · <?= h(ucfirst($order['delivery_method'])) ?></p></div>
        <div><strong><?= amount((float) $order['total_amount']) ?></strong><p><a href="order.php?id=<?= (int) $order['id'] ?>">View order</a></p></div>
    </div>
<?php endforeach; endif; ?>
</div>
<?php pageFooter(); ?>
