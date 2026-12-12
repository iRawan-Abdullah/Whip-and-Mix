<?php
require_once __DIR__ . '/includes/layout.php';
if (currentCustomer()) redirectTo('index.php');
$errors = [];
$email = '';
$next = ($_GET['next'] ?? $_POST['next'] ?? '') === 'checkout' ? 'checkout' : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $statement = db()->prepare('SELECT id, name, email, password_hash FROM customers WHERE email = ? LIMIT 1');
    $statement->execute([$email]);
    $user = $statement->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) {
        $errors[] = 'Incorrect email or password.';
    } else {
        session_regenerate_id(true);
        $_SESSION['customer'] = ['id' => (int) $user['id'], 'name' => $user['name'], 'email' => $user['email']];
        flash('Logged in successfully.');
        redirectTo($next === 'checkout' ? 'checkout.php' : 'index.php');
    }
}
pageHeader('Login', 'login');
?>
<div class="store-panel store-form">
<h1>Login</h1>
<?php errorList($errors); ?>
<form method="post" action="login.php">
<?= csrfInput() ?>
<input type="hidden" name="next" value="<?= h($next) ?>">
<div class="store-field"><label for="email">Email</label><input id="email" type="email" name="email" autocomplete="email" value="<?= h($email) ?>" required></div>
<div class="store-field"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
<button class="store-btn" type="submit">Login</button>
</form>
<p class="store-links">New to Whip & Mix? <a href="register.php">Sign up</a></p>
</div>
<?php pageFooter(); ?>
