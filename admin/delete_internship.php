<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('admin/internships.php');
}
verify_csrf();
$delete = db()->prepare('DELETE FROM internships WHERE id = ?');
$delete->execute([(int) ($_POST['internship_id'] ?? 0)]);
set_flash($delete->rowCount() ? 'success' : 'error', $delete->rowCount() ? 'Internship and related applications deleted.' : 'Internship not found.');
redirect_to('admin/internships.php');
