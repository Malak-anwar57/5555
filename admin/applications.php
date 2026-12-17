<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$applications = db()->query(
    'SELECT applications.status, applications.applied_at, student.name AS student_name,
            company.name AS company_name, internships.title
     FROM applications
     JOIN users AS student ON applications.student_id = student.id
     JOIN internships ON applications.internship_id = internships.id
     JOIN users AS company ON internships.company_id = company.id
     ORDER BY applications.applied_at DESC'
)->fetchAll();
$pageTitle = 'All applications';
require __DIR__ . '/../includes/header.php';
?>
<main class="container page-content">
    <a class="text-link" href="<?= e(app_url('admin/index.php')) ?>">&larr; Admin dashboard</a>
    <section class="panel">
        <p class="eyebrow">ADMINISTRATION</p>
        <h1>Applications</h1>

        <?php if (!$applications): ?>
            <p class="empty-state">There are no applications yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Internship</th>
                            <th>Company</th>
                            <th>Applied</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $application): ?>
                            <tr>
                                <td><?= e($application['student_name']) ?></td>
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
