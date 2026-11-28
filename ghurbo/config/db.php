<?php
/**
 * GHURBO — Database connection
 * Uses PDO so every query elsewhere in the app can use prepared statements.
 */

// ---- Edit these four values for your environment ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'ghurbo_db');
define('DB_USER', 'root');
define('DB_PASS', '');
// -------------------------------------------------------

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Never leak DB credentials/errors to the visitor in production.
    die('Database connection failed. Please try again later.');
}

// Every page that needs a logged-in user should start its session here.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Redirects to login.php if nobody is signed in. Call at the top of protected pages. */
function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

/** Redirects to the admin login if no admin is signed in. Call at the top of admin/*.php pages. */
function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

/** Escapes text for safe HTML output. */
function h(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function image_url(?string $file): string
{
    $file = basename(trim($file ?? ''));
    if ($file === '') {
        return 'hero.jpg';
    }
    return is_file(__DIR__ . '/../uploads/' . $file) ? 'uploads/' . rawurlencode($file) : $file;
}
