<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('admin/categories.php');
}
verify_csrf();
$id = (int) ($_POST['category_id'] ?? 0);
$name = post_value('category_name');
if ($name === '' || strlen($name) > 80) {
    set_flash('error', 'Category name must contain 1 to 80 characters.');
    redirect_to('admin/categories.php');
}
$exists = db()->prepare('SELECT id FROM categories WHERE category_name = ? AND id <> ?');
$exists->execute([$name, $id]);
if ($exists->fetch()) {
    set_flash('error', 'That category already exists.');
    redirect_to('admin/categories.php');
}

if ($id > 0) {
    $save = db()->prepare('UPDATE categories SET category_name = ? WHERE id = ?');
    $save->execute([$name, $id]);
    $category = db()->prepare('SELECT id FROM categories WHERE id = ?');
    $category->execute([$id]);
    if (!$category->fetch()) {
        set_flash('error', 'Category not found.');
        redirect_to('admin/categories.php');
    }
    set_flash('success', 'Category updated.');
} else {
    $save = db()->prepare('INSERT INTO categories (category_name) VALUES (?)');
    $save->execute([$name]);
    set_flash('success', 'Category added.');
}
redirect_to('admin/categories.php');
