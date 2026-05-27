<?php
// ============================================================
// includes/auth.php
// Authentication, Authorization, Session, AAA Framework
// ============================================================

require_once __DIR__ . '/config.php';

// Start session securely
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 8600,
        'path'     => '/',
        'secure'   => false,
        'httponly' => true,   // JS cannot steal cookie
        'samesite' => 'Strict'
    ]);
    session_start();
}

// ── No-cache headers for all protected pages ──────────────
// Prevents browser back button from showing protected pages after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");

// ─── AUTHENTICATION ──────────────────────────────────────────
function login(string $email, string $password): array {
    $db = getDB();

    // PDO prepared statement – 100% SQL injection safe
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Regenerate session ID – prevents session fixation attack
        session_regenerate_id(true);

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['logged_in'] = true;

        logActivity($user['id'], "User logged in");
        return ['success' => true, 'role' => $user['role']];
    }

    // Log failed attempt (user_id is NULL since login failed)
    logActivity(null, "Failed login attempt for: " . htmlspecialchars($email));
    return ['success' => false, 'message' => 'Invalid email or password.'];
}

function logout(): void {
    if (isset($_SESSION['user_id'])) {
        logActivity($_SESSION['user_id'], "User logged out");
    }
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p["path"], $p["domain"], $p["secure"], $p["httponly"]
        );
    }
    session_destroy();
    header("Location: ../index.php?msg=You+have+been+logged+out+successfully");
    exit;
}

// ─── AUTHORIZATION ────────────────────────────────────────────
function requireLogin(): void {
    if (empty($_SESSION['logged_in'])) {
      // NEW - absolute path
        header("Location: /emergency_jamindan/index.php");
        exit;
    }
}

function requireAdmin(): void {
    requireLogin();
    if ($_SESSION['user_role'] !== 'admin') {
        logActivity($_SESSION['user_id'], "Unauthorized admin access attempt blocked");
        header("Location: ../user/dashboard.php?error=Access+denied.+Admins+only.");
        exit;
    }
}

function isAdmin(): bool {
    return !empty($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function isLoggedIn(): bool {
    return !empty($_SESSION['logged_in']);
}

// ─── ACCOUNTING / ACTIVITY LOGS ──────────────────────────────
function logActivity(?int $userId, string $activity): void {
    try {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO activity_logs (user_id, activity) VALUES (?, ?)");
        $stmt->execute([$userId, $activity]);
    } catch (Exception $e) {
        // Fail silently – logging should never crash the app
    }
}

// ─── INPUT VALIDATION & SANITIZATION ────────────────────────
function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validatePassword(string $password): array {
    $errors = [];
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    return $errors;
}

// ─── CSRF PROTECTION ─────────────────────────────────────────
function generateCSRF(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRF(string $token): bool {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}