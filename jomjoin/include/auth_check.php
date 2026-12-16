<?php
/**
 * SHARED FILE (author: Member 1) - include at the top of every page.
 *   require_once __DIR__ . '/../config.php';
 *   require_once ROOT_PATH . '/include/auth_check.php';
 *   require_login();                      // any logged-in user
 *   require_role(['Organizer','Admin']);  // only these roles
 */
require_once __DIR__ . '/../config.php';

// ---------- Secure session start ----------
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');   // reject unknown session IDs
    ini_set('session.use_only_cookies', '1');  // no session ID in URL
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,                    // JavaScript cannot read the cookie
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ---------- Helper functions ----------
function e($value): string {                   // XSS-safe output
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}
function flash_set(string $type, string $msg): void {   // type: success | error | info
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}
function flash_show(): void {
    if (!empty($_SESSION['flash'])) {
        foreach ($_SESSION['flash'] as $f) {
            echo '<div class="alert alert-' . e($f['type']) . '">' . e($f['msg']) . '</div>';
        }
        unset($_SESSION['flash']);
    }
}
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}
function destroy_session(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
function require_login(): void {
    if (!is_logged_in()) {
        flash_set('error', 'Please log in first.');
        redirect(BASE_PATH_AUTH . 'login.php');
    }
}
function require_role(array $roles): void {
    require_login();
    if (!in_array($_SESSION['role'], $roles, true)) {
        http_response_code(403);
        die('Access denied. You do not have permission to view this page.');
    }
}

// ---------- Session hijacking protection ----------
// 1) browser fingerprint must match the one saved at login
// 2) account must still exist and be active (deactivated users are kicked out)
// 3) role is refreshed from the database on every request
if (isset($_SESSION['user_id'])) {
    $fp    = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    $valid = hash_equals($_SESSION['fp'] ?? '', $fp);
    if ($valid) {
        $stmt = $conn->prepare("SELECT role, status FROM users WHERE user_id = ?");
        $stmt->bind_param('i', $_SESSION['user_id']);
        $stmt->execute();
        $u = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($u && $u['status'] === 'active') {
            $_SESSION['role'] = $u['role'];
        } else {
            $valid = false;
        }
    }
    if (!$valid) {
        destroy_session();
        session_start();
        flash_set('error', 'Your session has ended. Please log in again.');
    }
}
