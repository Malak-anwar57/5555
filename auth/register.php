<?php
require_once __DIR__ . '/../includes/functions.php';
if (is_logged_in()) {
    redirect_to(role_home(current_user()['role']));
}

$errors = [];
$name = '';
$email = '';
$role = 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = post_value('name');
    $email = strtolower(post_value('email'));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = post_value('role');

    if (strlen($name) < 2 || strlen($name) > 100) {
        $errors[] = 'Name must be between 2 and 100 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'The passwords do not match.';
    }
    if (!in_array($role, ['student', 'company'], true)) {
        $errors[] = 'Choose Student or Company as the account type.';
    }

    if (!$errors) {
        $check = db()->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'An account with that email already exists.';
        } else {
            $insert = db()->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            set_flash('success', 'Your account is ready. Please log in.');
            redirect_to('auth/login.php');
        }
    }
}

$pageTitle = 'Create account';
require __DIR__ . '/../includes/header.php';
?>
<main class="container narrow-container">
    <section class="panel form-panel">
        <p class="eyebrow">JOIN INTERNSHIP FINDER</p>
        <h1>Create an account</h1>
        <p class="muted">Register as a student or as a company offering internships.</p>
        <?php if ($errors): ?>
            <div class="form-errors" role="alert">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="post" data-validate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="<?= e($name) ?>" required minlength="2" maxlength="100">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="<?= e($email) ?>" required maxlength="190">
            <label for="role">Account type</label>
            <select id="role" name="role" required>
                <option value="student" <?= $role === 'student' ? 'selected' : '' ?>>Student</option>
                <option value="company" <?= $role === 'company' ? 'selected' : '' ?>>Company</option>
            </select>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
            <label for="confirm_password">Confirm password</label>
            <input id="confirm_password" name="confirm_password" type="password" required minlength="8" data-match="password" autocomplete="new-password">
            <button class="button button-full" type="submit">Create account</button>
        </form>
        <p class="form-note">Already registered? <a href="<?= e(app_url('auth/login.php')) ?>">Log in</a>.</p>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
