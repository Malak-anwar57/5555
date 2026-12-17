<?php
$pageTitle = $pageTitle ?? 'Internship Finder';
$flashMessage = take_flash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Internship Finder</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
    <script src="<?= e(app_url('assets/js/validation.js')) ?>" defer></script>
</head>
<body>
<header class="site-header">
    <nav class="navigation container" aria-label="Main navigation">
        <a class="brand" href="<?= e(app_url('index.php')) ?>"><span class="brand-icon">IF</span> Internship Finder</a>
        <div class="nav-links">
            <?php if (!is_logged_in()): ?>
                <a href="<?= e(app_url('auth/login.php')) ?>">Log in</a>
                <a class="button button-small" href="<?= e(app_url('auth/register.php')) ?>">Get started</a>
            <?php else: ?>
                <a href="<?= e(app_url(role_home(current_user()['role']))) ?>">Dashboard</a>
                <span class="nav-user"><?= e(current_user()['name']) ?></span>
                <form action="<?= e(app_url('auth/logout.php')) ?>" method="post" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button class="button button-outline button-small" type="submit">Log out</button>
                </form>
            <?php endif; ?>
        </div>
    </nav>
</header>
<?php if ($flashMessage): ?>
    <div class="container flash-wrap">
        <p class="flash flash-<?= e($flashMessage['type']) ?>" role="status"><?= e($flashMessage['message']) ?></p>
    </div>
<?php endif; ?>
