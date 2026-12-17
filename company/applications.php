<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('company');
$internshipId = (int) ($_GET['internship_id'] ?? 0);
$internshipQuery = db()->prepare('SELECT id, title FROM internships WHERE id = ? AND company_id = ?');
$internshipQuery->execute([$internshipId, current_user()['id']]);
$internship = $internshipQuery->fetch();
if (!$internship) {
    set_flash('error', 'Internship not found or you do not own it.');
    redirect_to('company/index.php');
}
$applicationQuery = db()->prepare(
    'SELECT applications.id, applications.status, applications.applied_at, users.name, users.email
     FROM applications
     JOIN users ON applications.student_id = users.id
     WHERE applications.internship_id = ?
     ORDER BY applications.applied_at DESC'
);
$applicationQuery->execute([$internshipId]);
$applications = $applicationQuery->fetchAll();

$pageTitle = 'Applications';
require __DIR__ . '/../includes/header.php';
?>
<main class="container page-content">
    <a class="text-link" href="<?= e(app_url('company/index.php')) ?>">&larr; Back to dashboard</a>
    <section class="panel">
        <p class="eyebrow">APPLICATIONS</p><h1><?= e($internship['title']) ?></h1>
        <?php if (!$applications): ?>
            <p class="empty-state">No students have applied yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Email</th>
                            <th>Applied</th>
                            <th>Status</th>
                            <th>Update status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $application): ?>
                            <tr>
                                <td><?= e($application['name']) ?></td>
                                <td><?= e($application['email']) ?></td>
                                <td><?= e(date('M j, Y', strtotime($application['applied_at']))) ?></td>
                                <td>
                                    <span class="status status-<?= e(strtolower($application['status'])) ?>">
                                        <?= e($application['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form
                                        class="status-form"
                                        action="<?= e(app_url('company/update_application.php')) ?>"
                                        method="post"
                                    >
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="application_id" value="<?= (int) $application['id'] ?>">
                                        <input type="hidden" name="internship_id" value="<?= $internshipId ?>">
                                        <select name="status" aria-label="Application status">
                                            <option value="Pending" <?= $application['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="Accepted" <?= $application['status'] === 'Accepted' ? 'selected' : '' ?>>Accepted</option>
                                            <option value="Rejected" <?= $application['status'] === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                                        </select>
                                        <button class="button button-small" type="submit">Save</button>
                                    </form>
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
