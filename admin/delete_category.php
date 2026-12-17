<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('admin/categories.php');
}
verify_csrf();
$id = (int) ($_POST['category_id'] ?? 0);
$used = db()->prepare('SELECT COUNT(*) FROM internships WHERE category_id = ?');
$used->execute([$id]);
if ((int) $used->fetchColumn() > 0) {
    set_flash('error', 'Move or delete this category’s internships before deleting the category.');
    redirect_to('admin/categories.php');
}
$delete = db()->prepare('DELETE FROM categories WHERE id = ?');
$delete->execute([$id]);
set_flash($delete->rowCount() ? 'success' : 'error', $delete->rowCount() ? 'Category deleted.' : 'Category not found.');
redirect_to('admin/categories.php');
