<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('student');

$search = trim((string) ($_GET['search'] ?? ''));
$categoryId = (int) ($_GET['category'] ?? 0);
$categories = db()->query('SELECT id, category_name FROM categories ORDER BY category_name')->fetchAll();
$sql = 'SELECT internships.*, users.name AS company_name, categories.category_name
        FROM internships
        JOIN users ON internships.company_id = users.id
        JOIN categories ON internships.category_id = categories.id';
$conditions = [];
$parameters = [];
if ($search !== '') {
    $conditions[] = 'internships.title LIKE ?';
    $parameters[] = '%' . $search . '%';
}
if ($categoryId > 0) {
    $conditions[] = 'internships.category_id = ?';
    $parameters[] = $categoryId;
}
if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY internships.created_at DESC';
$listing = db()->prepare($sql);
$listing->execute($parameters);
$internships = $listing->fetchAll();

$applicationsQuery = db()->prepare(
    'SELECT applications.status, applications.applied_at, internships.title, users.name AS company_name
     FROM applications
     JOIN internships ON applications.internship_id = internships.id
     JOIN users ON internships.company_id = users.id
     WHERE applications.student_id = ?
     ORDER BY applications.applied_at DESC'
);
$applicationsQuery->execute([current_user()['id']]);
$applications = $applicationsQuery->fetchAll();

$selectedInternship = null;
if (isset($_GET['id'])) {
    $detailQuery = db()->prepare(
        'SELECT internships.*, users.name AS company_name, categories.category_name
         FROM internships
         JOIN users ON internships.company_id = users.id
         JOIN categories ON internships.category_id = categories.id
         WHERE internships.id = ?'
    );
    $detailQuery->execute([(int) $_GET['id']]);
    $selectedInternship = $detailQuery->fetch();
}

$pageTitle = 'Student dashboard';
require __DIR__ . '/../includes/header.php';
?>
<main class="container page-content">
    <section class="dashboard-welcome">
        <div>
            <p class="eyebrow">STUDENT DASHBOARD</p>
            <h1>Welcome, <?= e(current_user()['name']) ?></h1>
            <p class="muted">Explore opportunities and keep track of your applications.</p>
        </div>
        <a class="button button-outline" href="#my-applications">My applications</a>
    </section>

    <?php if (isset($_GET['id'])): ?>
        <section class="panel detail-panel">
            <?php if ($selectedInternship): ?>
                <a class="text-link" href="<?= e(app_url('student/index.php')) ?>">&larr; Back to opportunities</a>
                <div class="section-heading">
                    <div>
                        <span class="badge"><?= e($selectedInternship['category_name']) ?></span>
                        <h2><?= e($selectedInternship['title']) ?></h2>
                    </div>
                    <span class="type-label"><?= e($selectedInternship['type']) ?></span>
                </div>
                <p class="muted"><?= e($selectedInternship['company_name']) ?> &middot; <?= e($selectedInternship['location']) ?></p>
                <p class="description"><?= nl2br(e($selectedInternship['description'])) ?></p>
                <form action="<?= e(app_url('student/apply.php')) ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="internship_id" value="<?= (int) $selectedInternship['id'] ?>">
                    <button class="button" type="submit">Apply for this internship</button>
                </form>
            <?php else: ?>
                <p>This internship is no longer available.</p>
                <a class="text-link" href="<?= e(app_url('student/index.php')) ?>">Return to opportunities</a>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <section class="panel search-panel">
        <div><p class="eyebrow">FIND A MATCH</p><h2>Available internships</h2></div>
        <form class="search-form" method="get">
            <label class="sr-only" for="search">Search by title</label>
            <input id="search" name="search" type="search" placeholder="Search by title" value="<?= e($search) ?>">
            <label class="sr-only" for="category">Filter by category</label>
            <select id="category" name="category">
                <option value="0">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= (int) $category['id'] ?>"
                        <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>
                    >
                        <?= e($category['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="button" type="submit">Search</button>
        </form>
        <?php if (!$internships): ?><p class="empty-state">No matching internships were found.</p><?php else: ?>
            <div class="card-grid">
                <?php foreach ($internships as $internship): ?>
                    <article class="internship-card">
                        <span class="badge"><?= e($internship['category_name']) ?></span>
                        <h3><?= e($internship['title']) ?></h3>
                        <p class="muted"><?= e($internship['company_name']) ?> &middot; <?= e($internship['location']) ?></p>
                        <p><?= e(mb_strimwidth($internship['description'], 0, 140, '...')) ?></p>
                        <div class="card-actions">
                            <span class="type-label"><?= e($internship['type']) ?></span>
                            <a class="text-link" href="<?= e(app_url('student/index.php?id=' . (int) $internship['id'])) ?>">View details &rarr;</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel" id="my-applications">
        <div class="section-heading">
            <div>
                <p class="eyebrow">YOUR PROGRESS</p>
                <h2>My applications</h2>
            </div>
        </div>

        <?php if (!$applications): ?>
            <p class="empty-state">You have not applied to any internships yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Internship</th>
                            <th>Company</th>
                            <th>Applied</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $application): ?>
                            <tr>
                                <td><?= e($application['title']) ?></td>
                                <td><?= e($application['company_name']) ?></td>
                                <td><?= e(date('M j, Y', strtotime($application['applied_at']))) ?></td>
                                <td>
                                    <span class="status status-<?= e(strtolower($application['status'])) ?>">
                                        <?= e($application['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
