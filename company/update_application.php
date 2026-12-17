<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('company');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('company/index.php');
}
verify_csrf();
$applicationId = (int) ($_POST['application_id'] ?? 0);
$internshipId = (int) ($_POST['internship_id'] ?? 0);
$status = post_value('status');
if (!in_array($status, ['Pending', 'Accepted', 'Rejected'], true)) {
    set_flash('error', 'Choose a valid application status.');
    redirect_to('company/applications.php?internship_id=' . $internshipId);
}
$ownedApplication = db()->prepare(
    'SELECT applications.id
     FROM applications
     JOIN internships ON applications.internship_id = internships.id
     WHERE applications.id = ? AND internships.id = ? AND internships.company_id = ?'
);
$ownedApplication->execute([$applicationId, $internshipId, current_user()['id']]);
if (!$ownedApplication->fetch()) {
    set_flash('error', 'Application not found or you do not own this internship.');
    redirect_to('company/applications.php?internship_id=' . $internshipId);
}
$update = db()->prepare('UPDATE applications SET status = ? WHERE id = ?');
$update->execute([$status, $applicationId]);
set_flash('success', 'Application status updated.');
redirect_to('company/applications.php?internship_id=' . $internshipId);
