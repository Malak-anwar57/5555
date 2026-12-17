<?php
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect_to(role_home(current_user()['role']));
}

$internships = db()->query(
    'SELECT internships.*, users.name AS company_name, categories.category_name
     FROM internships
     JOIN users ON internships.company_id = users.id
     JOIN categories ON internships.category_id = categories.id
     ORDER BY internships.created_at DESC
     LIMIT 6'
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<main class="container">
    <section class="hero">
        <div>
            <p class="eyebrow">YOUR NEXT STEP STARTS HERE</p>
            <h1>Find an internship that moves you forward.</h1>
            <p>Explore opportunities shared by companies and take the first step toward your career.</p>
            <a class="button" href="<?= e(app_url('auth/register.php')) ?>">Create a student account</a>
        </div>
        <div class="hero-card">
            <span class="hero-mark">IF</span>
            <h2>Learn by doing.</h2>
            <p>Browse real opportunities, apply online, and follow your application status in one place.</p>
        </div>
    </section>

    <section class="section-heading">
        <div>
            <p class="eyebrow">RECENT OPPORTUNITIES</p>
            <h2>Internships to explore</h2>
        </div>
        <a class="text-link" href="<?= e(app_url('auth/register.php')) ?>">See all opportunities &rarr;</a>
    </section>

    <?php if (!$internships): ?>
        <p class="empty-state">No internships have been posted yet. Please check back soon.</p>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($internships as $internship): ?>
                <article class="internship-card">
                    <span class="badge"><?= e($internship['category_name']) ?></span>
                    <h3><?= e($internship['title']) ?></h3>
                    <p class="muted"><?= e($internship['company_name']) ?> &middot; <?= e($internship['location']) ?></p>
                    <p><?= e(mb_strimwidth($internship['description'], 0, 130, '...')) ?></p>
                    <span class="type-label"><?= e($internship['type']) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
