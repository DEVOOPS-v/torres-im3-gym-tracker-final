<?php
// Ensure this file is included to get $pdo and session_start()
require_once __DIR__ . '/config.php';

/**
 * Check if a user is currently logged in
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

/**
 * Protect pages - redirect to login if not authenticated
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Verify credentials and start session
 */
function loginUser($username, $password)
{
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        // password_verify checks the plain text against the hashed DB password
        if ($user && password_verify($password, $user['password'])) {
            // Prevent Session Fixation attacks
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
    } catch (PDOException $e) {
        // Log error or handle it silently
        return false;
    }
    return false;
}

/**
 * Create a new user with a hashed password
 */
function registerUser($username, $email, $password, $role = 'staff')
{
    global $pdo;
    try {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)");
        return $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':password' => $hashed,
            ':role'     => $role
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Securely clear session and log out
 */
function logoutUser()
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
    header('Location: login.php');
    exit;
}
