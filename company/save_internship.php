<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('company');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('company/index.php');
}
verify_csrf();

$id = (int) ($_POST['internship_id'] ?? 0);
$title = post_value('title');
$description = trim((string) ($_POST['description'] ?? ''));
$categoryId = (int) ($_POST['category_id'] ?? 0);
$type = post_value('type');
$location = post_value('location');

if ($title === '' || strlen($title) > 150 || $description === '' || $categoryId < 1 ||
    !in_array($type, ['Paid', 'Unpaid'], true) || $location === '' || strlen($location) > 150) {
    set_flash('error', 'Complete all fields with valid values before saving.');
    redirect_to($id ? 'company/internship_form.php?id=' . $id : 'company/internship_form.php');
}
$category = db()->prepare('SELECT id FROM categories WHERE id = ?');
$category->execute([$categoryId]);
if (!$category->fetch()) {
    set_flash('error', 'Choose an existing category.');
    redirect_to($id ? 'company/internship_form.php?id=' . $id : 'company/internship_form.php');
}

if ($id > 0) {
    $update = db()->prepare(
        'UPDATE internships SET category_id = ?, title = ?, description = ?, type = ?, location = ?
         WHERE id = ? AND company_id = ?'
    );
    $update->execute([$categoryId, $title, $description, $type, $location, $id, current_user()['id']]);
    if ($update->rowCount() === 0) {
        $check = db()->prepare('SELECT id FROM internships WHERE id = ? AND company_id = ?');
        $check->execute([$id, current_user()['id']]);
        if (!$check->fetch()) {
            set_flash('error', 'Internship not found or you do not own it.');
            redirect_to('company/index.php');
        }
    }
    set_flash('success', 'Internship details saved.');
} else {
    $insert = db()->prepare(
        'INSERT INTO internships (company_id, category_id, title, description, type, location) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $insert->execute([current_user()['id'], $categoryId, $title, $description, $type, $location]);
    set_flash('success', 'Internship published.');
}
redirect_to('company/index.php');
