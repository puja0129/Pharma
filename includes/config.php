<?php
/**
 * PharmaPlus — Database Configuration
 * File: includes/config.php
 * MySQL connection using PDO (recommended) with mysqli fallback
 */

// ─── DATABASE CREDENTIALS ─────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password (blank for WAMP default)
define('DB_NAME', 'pharma');
define('DB_PORT', 3306);
define('DB_CHARSET', 'utf8mb4');

// ─── SESSION CONFIGURATION ───────────────────────────────────────────────────
define('SESSION_LIFETIME', 60 * 60 * 24 * 30); // 30 days
define('SITE_URL', 'http://localhost/pharma');
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB

// ─── START SESSION (if not already started) ──────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(SESSION_LIFETIME);
    session_start();
}

// ─── PDO CONNECTION ──────────────────────────────────────────────────────────
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // In production: log error; here we show a user-friendly message
    $db_error = true;
    $pdo = null;
    // Uncomment below only during development:
    // die('Database connection failed: ' . $e->getMessage());
}

// ─── MYSQLI CONNECTION (legacy / fallback) ───────────────────────────────────
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) {
    $conn_error = $conn->connect_error;
    $conn = null;
} else {
    $conn->set_charset(DB_CHARSET);
}

// ─── AUTH HELPER FUNCTIONS ───────────────────────────────────────────────────

/**
 * Check if user is logged in
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current logged-in user data from session
 */
function getUser(): array {
    return [
        'id'    => $_SESSION['user_id']    ?? null,
        'name'  => $_SESSION['user_name']  ?? 'Guest',
        'email' => $_SESSION['user_email'] ?? '',
        'phone' => $_SESSION['user_phone'] ?? '',
        'role'  => $_SESSION['user_role']  ?? 'user',
    ];
}

/**
 * Check if the logged-in user is an admin
 */
function isAdmin(): bool {
    return isLoggedIn() && ($_SESSION['user_role'] ?? 'user') === 'admin';
}

/**
 * Require login — redirect to login.php with redirect_to param
 * @param string $redirect_back  URL to return to after login
 */
function requireLogin(string $redirect_back = ''): void {
    if (!isLoggedIn()) {
        $url = 'login.php';
        if ($redirect_back) {
            $url .= '?redirect=' . urlencode($redirect_back);
        }
        header('Location: /pharma/' . $url); // Adjusted to absolute path for safety
        exit;
    }
}

/**
 * Require admin access — redirect to home if not admin
 */
function requireAdmin(): void {
    requireLogin($_SERVER['REQUEST_URI'] ?? '');
    if (!isAdmin()) {
        header('Location: /pharma/index.php');
        exit;
    }
}

/**
 * Redirect if already logged in (for login/register pages)
 */
function redirectIfLoggedIn(string $to = 'index.php'): void {
    if (isLoggedIn()) {
        if(isAdmin() && strpos($to, 'index.php') !== false) {
           $to = 'admin/index.php'; // Redirect admins to admin dashboard
        }
        header('Location: ' . $to);
        exit;
    }
}

/**
 * Log user in — set all session variables
 */
function loginUser(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_phone'] = $user['phone'] ?? '';
    $_SESSION['user_role']  = $user['role'] ?? 'user';
}

/**
 * Log user out
 */
function logoutUser(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

/**
 * Sanitize a string for output
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Return JSON response (for AJAX calls)
 */
function jsonResponse(bool $success, string $message, array $data = []): void {
    header('Content-Type: application/json');
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}
