<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('admin/users.php');
}
verify_csrf();
$delete = db()->prepare('DELETE FROM users WHERE id = ? AND role <> ?');
$delete->execute([(int) ($_POST['user_id'] ?? 0), 'admin']);
set_flash($delete->rowCount() ? 'success' : 'error', $delete->rowCount() ? 'User and related records deleted.' : 'User not found or cannot be deleted.');
redirect_to('admin/users.php');
