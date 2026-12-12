<?php
require_once __DIR__ . '/bootstrap.php';

function pageHeader(string $title, string $active = ''): void
{
    $customer = currentCustomer();
    $notice = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> | Whip & Mix</title>
    <link rel="stylesheet" href="pro.css">
    <link rel="stylesheet" href="shop.css">
    <script src="valid.js" defer></script>
</head>
<body class="font1">
<header>
    <div class="store-brand"><a href="index.php"><img src="WhipMixLogo.jpg" alt="Whip & Mix Homemade Bakeshop"></a></div>
    <nav class="navbar1 store-nav" aria-label="Main navigation">
        <a href="index.php" <?= $active === 'home' ? 'aria-current="page"' : '' ?>>Home</a>
        <a href="index.php#news">News</a>
        <a href="about.php" <?= $active === 'about' ? 'aria-current="page"' : '' ?>>About</a>
        <a href="cart.php" <?= $active === 'cart' ? 'aria-current="page"' : '' ?>>Cart (<?= cartCount() ?>)</a>
        <?php if ($customer): ?>
            <a href="my_orders.php" <?= $active === 'orders' ? 'aria-current="page"' : '' ?>>My Orders</a>
            <form class="nav-logout" action="logout.php" method="post">
                <?= csrfInput() ?>
                <button type="submit">Logout</button>
            </form>
        <?php else: ?>
            <a href="register.php" <?= $active === 'register' ? 'aria-current="page"' : '' ?>>Sign up</a>
            <a href="login.php" <?= $active === 'login' ? 'aria-current="page"' : '' ?>>Login</a>
        <?php endif; ?>
    </nav>
</header>
<?php if ($notice): ?>
    <div class="store-notice <?= ($notice['type'] ?? '') === 'error' ? 'store-notice-error' : '' ?>" role="status"><?= h($notice['message']) ?></div>
<?php endif; ?>
<main class="store-main">
<?php
}

function pageFooter(): void
{
    ?>
</main>
<div class="store-mode"><button type="button" onclick="butClick()" aria-label="Toggle dark mode" title="Dark mode"><img src="darktheme.PNG" alt="" width="26" height="26"></button></div>
<footer class="footer"><div class="footer-content"><p>&copy; 2024 Whip&Mix. All rights reserved.</p></div></footer>
</body>
</html>
<?php
}

function errorList(array $errors): void
{
    if (!$errors) {
        return;
    }
    echo '<div class="store-errors" role="alert"><ul>';
    foreach ($errors as $error) {
        echo '<li>' . h($error) . '</li>';
    }
    echo '</ul></div>';
}
