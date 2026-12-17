<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('company');
$internship = null;
if (isset($_GET['id'])) {
    $query = db()->prepare('SELECT * FROM internships WHERE id = ? AND company_id = ?');
    $query->execute([(int) $_GET['id'], current_user()['id']]);
    $internship = $query->fetch();
    if (!$internship) {
        set_flash('error', 'Internship not found or you do not own it.');
        redirect_to('company/index.php');
    }
}
$categories = db()->query('SELECT id, category_name FROM categories ORDER BY category_name')->fetchAll();
$pageTitle = $internship ? 'Edit internship' : 'Add internship';
require __DIR__ . '/../includes/header.php';
?>
<main class="container narrow-container page-content">
    <section class="panel form-panel">
        <a class="text-link" href="<?= e(app_url('company/index.php')) ?>">&larr; Back to dashboard</a>
        <p class="eyebrow">COMPANY OPPORTUNITY</p>
        <h1><?= $internship ? 'Edit internship' : 'Add an internship' ?></h1>

        <?php if (!$categories): ?>
            <p class="form-errors">There are no categories available. Please ask the administrator to add one.</p>
        <?php else: ?>
            <form action="<?= e(app_url('company/save_internship.php')) ?>" method="post" data-validate>
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="internship_id" value="<?= (int) ($internship['id'] ?? 0) ?>">
                <label for="title">Internship title</label>
                <input id="title" name="title" type="text" required maxlength="150" value="<?= e($internship['title'] ?? '') ?>">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="6" required><?= e($internship['description'] ?? '') ?></textarea>
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Choose a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= (int) $category['id'] ?>"
                            <?= (int) ($internship['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>
                        >
                            <?= e($category['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="type">Paid or unpaid</label>
                <select id="type" name="type" required>
                    <option value="Paid" <?= ($internship['type'] ?? '') === 'Paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="Unpaid" <?= ($internship['type'] ?? '') === 'Unpaid' ? 'selected' : '' ?>>Unpaid</option>
                </select>
                <label for="location">Location</label>
                <input id="location" name="location" type="text" required maxlength="150" value="<?= e($internship['location'] ?? '') ?>">
                <button class="button button-full" type="submit"><?= $internship ? 'Save changes' : 'Publish internship' ?></button>
            </form>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
