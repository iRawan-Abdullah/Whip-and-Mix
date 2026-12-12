<?php
require_once __DIR__ . '/includes/layout.php';
$products = db()->query('SELECT id, name, description, image, price FROM products ORDER BY id')->fetchAll();
pageHeader('Homemade Bakeshop', 'home');
?>
<div class="store-intro"><h1>Whip & Mix</h1><p>Homemade Bakeshop — Cakes for all your special moments.</p></div>
<h2 class="store-heading">Shop</h2>
<section class="store-categories" aria-label="Cake categories">
    <?php foreach ([['cong.png','Graduation'],['Characters.png','Characters'],['do.png','Wedding'],['cup.png','Cup cake']] as [$image, $name]): ?>
    <a class="store-category" href="#cakes"><img src="<?= h($image) ?>" alt="<?= h($name) ?>"><span><?= h($name) ?></span></a>
    <?php endforeach; ?>
</section>
<h2 class="store-heading" id="cakes">Order your cake</h2>
<?php if (!$products): ?><div class="store-panel">No cakes available right now.</div><?php endif; ?>
<section class="store-products" aria-label="Available cakes">
<?php foreach ($products as $product): ?>
    <article class="store-card">
        <img src="<?= h(cakeImage($product['image'])) ?>" alt="<?= h($product['name']) ?>" loading="lazy">
        <div class="store-card-body">
            <h3><?= h($product['name']) ?></h3>
            <p><?= h($product['description']) ?></p>
            <div class="store-price"><?= amount((int) $product['price']) ?></div>
            <form method="post" action="add_to_cart.php">
                <?= csrfInput() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="store-btn">Add to cart</button>
            </form>
        </div>
    </article>
<?php endforeach; ?>
</section>
<h2 class="store-heading" id="news">News</h2>
<section class="store-categories" aria-label="Cake gallery">
    <?php foreach ([['lemon.png','Lemon cake'],['cake.png','Cherry cake'],['blue.png','Mirror cake'],['Donut.png','Donut cake']] as [$image, $name]): ?>
    <a class="store-category" href="#cakes"><img src="<?= h($image) ?>" alt="<?= h($name) ?>" loading="lazy"><span><?= h($name) ?></span></a>
    <?php endforeach; ?>
</section>
<?php pageFooter(); ?>
