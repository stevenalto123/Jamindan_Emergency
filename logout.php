<?php
// logout.php
require_once 'includes/auth.php';

if (isset($_SESSION['user_id'])) {
    logActivity($_SESSION['user_id'], "User logged out");
}

// Fully destroy session
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $p["path"], $p["domain"], $p["secure"], $p["httponly"]
    );
}
session_destroy();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Location: /emergency_jamindan/index.php");
exit;