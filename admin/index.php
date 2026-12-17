<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$counts = [
    'users' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'internships' => (int) db()->query('SELECT COUNT(*) FROM internships')->fetchColumn(),
    'applications' => (int) db()->query('SELECT COUNT(*) FROM applications')->fetchColumn(),
    'categories' => (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
];
$pageTitle = 'Admin dashboard';
require __DIR__ . '/../includes/header.php';
?>
<main class="container page-content">
    <section class="dashboard-welcome">
        <div>
            <p class="eyebrow">ADMINISTRATION</p>
            <h1>Admin dashboard</h1>
            <p class="muted">A simple overview of the Internship Finder platform.</p>
        </div>
    </section>

    <section class="stats-grid">
        <article class="stat-card"><span>Users</span><strong><?= $counts['users'] ?></strong></article>
        <article class="stat-card"><span>Internships</span><strong><?= $counts['internships'] ?></strong></article>
        <article class="stat-card"><span>Applications</span><strong><?= $counts['applications'] ?></strong></article>
        <article class="stat-card"><span>Categories</span><strong><?= $counts['categories'] ?></strong></article>
    </section>

    <section class="panel">
        <p class="eyebrow">MANAGE THE SITE</p>
        <div class="admin-links">
            <a class="admin-link-card" href="<?= e(app_url('admin/users.php')) ?>">
                <strong>Users</strong>
                <span>View users and remove accounts</span>
            </a>
            <a class="admin-link-card" href="<?= e(app_url('admin/internships.php')) ?>">
                <strong>Internships</strong>
                <span>Review and remove listings</span>
            </a>
            <a class="admin-link-card" href="<?= e(app_url('admin/applications.php')) ?>">
                <strong>Applications</strong>
                <span>Review submitted applications</span>
            </a>
            <a class="admin-link-card" href="<?= e(app_url('admin/categories.php')) ?>">
                <strong>Categories</strong>
                <span>Add, rename, and remove categories</span>
            </a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
