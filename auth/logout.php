<?php
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('index.php');
}
verify_csrf();
$_SESSION = [];
session_regenerate_id(true);
set_flash('success', 'You have been logged out.');
redirect_to('index.php');
