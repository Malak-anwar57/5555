<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('student');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('student/index.php');
}
verify_csrf();
$internshipId = (int) ($_POST['internship_id'] ?? 0);

$exists = db()->prepare('SELECT id FROM internships WHERE id = ?');
$exists->execute([$internshipId]);
if (!$exists->fetch()) {
    set_flash('error', 'That internship is no longer available.');
    redirect_to('student/index.php');
}

$alreadyApplied = db()->prepare('SELECT id FROM applications WHERE student_id = ? AND internship_id = ?');
$alreadyApplied->execute([current_user()['id'], $internshipId]);
if ($alreadyApplied->fetch()) {
    set_flash('error', 'You have already applied for this internship.');
    redirect_to('student/index.php#my-applications');
}

try {
    $apply = db()->prepare('INSERT INTO applications (student_id, internship_id, status) VALUES (?, ?, ?)');
    $apply->execute([current_user()['id'], $internshipId, 'Pending']);
    set_flash('success', 'Your application was submitted.');
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        set_flash('error', 'You have already applied for this internship.');
    } else {
        throw $exception;
    }
}
redirect_to('student/index.php#my-applications');
