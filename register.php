<?php
require_once __DIR__ . '/includes/layout.php';
if (currentCustomer()) redirectTo('index.php');
$errors = [];
$name = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if ($name === '' || strlen($name) > 120) $errors[] = 'Enter your name (up to 120 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        $check = db()->prepare('SELECT id FROM customers WHERE email = ? LIMIT 1');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'This email is already registered. Please log in.';
        } else {
            try {
                $save = db()->prepare('INSERT INTO customers (name, email, password_hash) VALUES (?, ?, ?)');
                $save->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                session_regenerate_id(true);
                $_SESSION['customer'] = ['id' => (int) db()->lastInsertId(), 'name' => $name, 'email' => $email];
                flash('Registration successful! Welcome to Whip & Mix.');
                redirectTo(cartCount() ? 'checkout.php' : 'index.php');
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') $errors[] = 'This email is already registered. Please log in.';
                else throw $e;
            }
        }
    }
}
pageHeader('Register Now', 'register');
?>
<div class="store-panel store-form">
<h1>Register Now</h1>
<?php errorList($errors); ?>
<form method="post" action="register.php">
<?= csrfInput() ?>
<div class="store-field"><label for="name">Name</label><input id="name" name="name" type="text" autocomplete="name" maxlength="120" value="<?= h($name) ?>" required></div>
<div class="store-field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" maxlength="190" value="<?= h($email) ?>" required></div>
<div class="store-field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required></div>
<div class="store-field"><label for="confirm_password">Confirm Password</label><input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" required></div>
<button class="store-btn" type="submit">Register</button>
</form>
<p class="store-links">Already have an account? <a href="login.php">Login</a></p>
</div>
<?php pageFooter(); ?>
