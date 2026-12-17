<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$internships = db()->query(
    'SELECT internships.id, internships.title, internships.location, internships.type, internships.created_at,
            users.name AS company_name, categories.category_name
     FROM internships
     JOIN users ON internships.company_id = users.id
     JOIN categories ON internships.category_id = categories.id
     ORDER BY internships.created_at DESC'
)->fetchAll();
$pageTitle = 'Manage internships';
require __DIR__ . '/../includes/header.php';
?>
<main class="container page-content">
    <a class="text-link" href="<?= e(app_url('admin/index.php')) ?>">&larr; Admin dashboard</a>
    <section class="panel">
        <p class="eyebrow">ADMINISTRATION</p>
        <h1>Internships</h1>

        <?php if (!$internships): ?>
            <p class="empty-state">There are no internship listings.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Company</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($internships as $internship): ?>
                            <tr>
                                <td><?= e($internship['title']) ?></td>
                                <td><?= e($internship['company_name']) ?></td>
                                <td><?= e($internship['category_name']) ?></td>
                                <td><?= e($internship['location']) ?></td>
                                <td><?= e($internship['type']) ?></td>
                                <td>
                                    <form
                                        action="<?= e(app_url('admin/delete_internship.php')) ?>"
                                        method="post"
                                        class="inline-form"
                                        data-confirm="Delete this internship and its applications?"
                                    >
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="internship_id" value="<?= (int) $internship['id'] ?>">
                                        <button class="text-button text-danger" type="submit">Delete</button>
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
