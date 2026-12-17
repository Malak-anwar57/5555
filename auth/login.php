<?php
require_once __DIR__ . '/../includes/functions.php';
if (is_logged_in()) {
    redirect_to(role_home(current_user()['role']));
}

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(post_value('email'));
    $password = $_POST['password'] ?? '';
    $query = db()->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
    $query->execute([$email]);
    $user = $query->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        redirect_to(role_home($user['role']));
    }
    $error = 'Email or password is incorrect.';
}

$pageTitle = 'Log in';
require __DIR__ . '/../includes/header.php';
?>
<main class="container narrow-container">
    <section class="panel form-panel">
        <p class="eyebrow">WELCOME BACK</p>
        <h1>Log in</h1>
        <p class="muted">Use your account to continue to your dashboard.</p>
        <?php if ($error): ?>
            <p class="form-errors" role="alert"><?= e($error) ?></p>
        <?php endif; ?>
        <form method="post" data-validate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="<?= e($email) ?>" required autocomplete="email">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            <button class="button button-full" type="submit">Log in</button>
        </form>
        <p class="form-note">Need an account? <a href="<?= e(app_url('auth/register.php')) ?>">Register here</a>.</p>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
