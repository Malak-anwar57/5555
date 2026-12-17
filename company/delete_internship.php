<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('company');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('company/index.php');
}
verify_csrf();
$delete = db()->prepare('DELETE FROM internships WHERE id = ? AND company_id = ?');
$delete->execute([(int) ($_POST['internship_id'] ?? 0), current_user()['id']]);
set_flash($delete->rowCount() ? 'success' : 'error', $delete->rowCount() ? 'Internship deleted.' : 'Internship not found or you do not own it.');
redirect_to('company/index.php');
