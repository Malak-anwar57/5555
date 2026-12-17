<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$categories = db()->query(
    'SELECT categories.id, categories.category_name, COUNT(internships.id) AS internship_count
     FROM categories LEFT JOIN internships ON categories.id = internships.category_id
     GROUP BY categories.id, categories.category_name ORDER BY categories.category_name'
)->fetchAll();
$pageTitle = 'Manage categories';
require __DIR__ . '/../includes/header.php';
?>
<main class="container page-content">
    <a class="text-link" href="<?= e(app_url('admin/index.php')) ?>">&larr; Admin dashboard</a>
    <section class="panel">
        <p class="eyebrow">ADMINISTRATION</p><h1>Categories</h1>
        <form class="category-form" action="<?= e(app_url('admin/save_category.php')) ?>" method="post" data-validate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="category_id" value="0">
            <label class="sr-only" for="category_name">New category name</label>
            <input id="category_name" name="category_name" type="text" placeholder="New category name" required maxlength="80">
            <button class="button" type="submit">Add category</button>
        </form>
        <?php if (!$categories): ?>
            <p class="empty-state">No categories have been added.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Internships</th>
                            <th>Rename</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?= e($category['category_name']) ?></td>
                                <td><?= (int) $category['internship_count'] ?></td>
                                <td>
                                    <form
                                        class="category-form"
                                        action="<?= e(app_url('admin/save_category.php')) ?>"
                                        method="post"
                                    >
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="category_id" value="<?= (int) $category['id'] ?>">
                                        <input
                                            name="category_name"
                                            type="text"
                                            value="<?= e($category['category_name']) ?>"
                                            required
                                            maxlength="80"
                                            aria-label="Rename category"
                                        >
                                        <button class="button button-small" type="submit">Save</button>
                                    </form>
                                </td>
                                <td>
                                    <form
                                        action="<?= e(app_url('admin/delete_category.php')) ?>"
                                        method="post"
                                        class="inline-form"
                                        data-confirm="Delete this category? It must not be used by an internship."
                                    >
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="category_id" value="<?= (int) $category['id'] ?>">
                                        <button
                                            class="text-button text-danger"
                                            type="submit"
                                            <?= (int) $category['internship_count'] > 0 ? 'disabled' : '' ?>
                                        >
                                            Delete
                                        </button>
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
