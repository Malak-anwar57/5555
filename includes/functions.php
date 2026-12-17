<?php
// Start the session and share small helper functions across pages.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

// Return the shared PDO database connection.
function db(): PDO
{
    global $pdo;
    return $pdo;
}

// Escape a value before displaying it in HTML.
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Build a URL relative to this project, including when it is in a subfolder.
function app_url(string $path = ''): string
{
    return APP_BASE_URL . '/' . ltrim($path, '/');
}

$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$lastDirectory = basename($scriptDirectory);
if (in_array($lastDirectory, ['auth', 'student', 'company', 'admin'], true)) {
    $scriptDirectory = dirname($scriptDirectory);
}
$scriptDirectory = str_replace('\\', '/', $scriptDirectory);
define('APP_BASE_URL', rtrim($scriptDirectory, '/'));

// Redirect to one of the application's local pages.
function redirect_to(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}

// Check whether the session contains a signed-in account.
function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

// Return the account details saved when the user logged in.
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

// Choose the dashboard page for a role.
function role_home(string $role): string
{
    $pages = [
        'student' => 'student/index.php',
        'company' => 'company/index.php',
        'admin' => 'admin/index.php',
    ];
    return $pages[$role] ?? 'index.php';
}

// Stop users who are not signed in with the required role.
function require_role(string $role): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to continue.');
        redirect_to('auth/login.php');
    }

    if (current_user()['role'] !== $role) {
        set_flash('error', 'You do not have permission to view that page.');
        redirect_to(role_home(current_user()['role']));
    }
}

// Save a short message to show after the next redirect.
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Read and clear the message saved by set_flash().
function take_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// Create or return the session's anti-forgery form token.
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Reject a form request if its anti-forgery token is missing or incorrect.
function verify_csrf(): void
{
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($submittedToken) || !hash_equals(csrf_token(), $submittedToken)) {
        http_response_code(400);
        exit('The form expired or could not be verified. Please go back and try again.');
    }
}

// Return a trimmed form value as a string.
function post_value(string $key): string
{
    return trim((string) ($_POST[$key] ?? ''));
}
