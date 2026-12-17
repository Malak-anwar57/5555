<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$users = db()->query('SELECT id, name, email, role FROM users ORDER BY role, name')->fetchAll();
$pageTitle = 'Manage users';
require __DIR__ . '/../includes/header.php';
?>
<main class="container page-content">
    <a class="text-link" href="<?= e(app_url('admin/index.php')) ?>">&larr; Admin dashboard</a>
    <section class="panel">
        <p class="eyebrow">ADMINISTRATION</p>
        <h1>Users</h1>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= e($user['name']) ?></td>
                            <td><?= e($user['email']) ?></td>
                            <td>
                                <span class="badge"><?= e(ucfirst($user['role'])) ?></span>
                            </td>
                            <td>
                                <?php if ($user['role'] !== 'admin'): ?>
                                    <form
                                        action="<?= e(app_url('admin/delete_user.php')) ?>"
                                        method="post"
                                        class="inline-form"
                                        data-confirm="Delete this account and its related records?"
                                    >
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                                        <button class="text-button text-danger" type="submit">Delete user</button>
                                    </form>
                                <?php else: ?>
                                    <span class="muted">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
