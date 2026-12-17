<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('company');
$companyId = current_user()['id'];

$listing = db()->prepare(
    'SELECT internships.*, categories.category_name,
            (SELECT COUNT(*) FROM applications WHERE applications.internship_id = internships.id) AS application_count
     FROM internships
     JOIN categories ON internships.category_id = categories.id
     WHERE internships.company_id = ?
     ORDER BY internships.created_at DESC'
);
$listing->execute([$companyId]);
$internships = $listing->fetchAll();

$pageTitle = 'Company dashboard';
require __DIR__ . '/../includes/header.php';
?>
<main class="container page-content">
    <section class="dashboard-welcome">
        <div>
            <p class="eyebrow">COMPANY DASHBOARD</p>
            <h1>Welcome, <?= e(current_user()['name']) ?></h1>
            <p class="muted">Create opportunities and review applications from students.</p>
        </div>
        <a class="button" href="<?= e(app_url('company/internship_form.php')) ?>">+ Add internship</a>
    </section>
    <section class="panel">
        <div class="section-heading">
            <div>
                <p class="eyebrow">YOUR OPPORTUNITIES</p>
                <h2>Posted internships</h2>
            </div>
        </div>

        <?php if (!$internships): ?>
            <p class="empty-state">You have not posted any internships yet.</p>
        <?php else: ?>
            <div class="card-grid">
                <?php foreach ($internships as $internship): ?>
                    <article class="internship-card">
                        <span class="badge"><?= e($internship['category_name']) ?></span>
                        <h3><?= e($internship['title']) ?></h3>
                        <p class="muted"><?= e($internship['location']) ?> &middot; <?= e($internship['type']) ?></p>
                        <p><?= e(mb_strimwidth($internship['description'], 0, 125, '...')) ?></p>
                        <p class="application-count"><?= (int) $internship['application_count'] ?> application(s)</p>
                        <div class="card-actions">
                            <a class="text-link" href="<?= e(app_url('company/internship_form.php?id=' . (int) $internship['id'])) ?>">Edit</a>
                            <a class="text-link" href="<?= e(app_url('company/applications.php?internship_id=' . (int) $internship['id'])) ?>">View applications</a>
                            <form
                                action="<?= e(app_url('company/delete_internship.php')) ?>"
                                method="post"
                                class="inline-form"
                                data-confirm="Delete this internship and its applications?"
                            >
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="internship_id" value="<?= (int) $internship['id'] ?>">
                                <button class="text-button text-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
