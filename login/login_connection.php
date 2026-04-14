<?php
session_start();
require_once __DIR__ . '/../config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

// --- Rate Limiting (brute force protection) ---
$maxAttempts = 5;
$lockoutTime = 900; // 15 minutes

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['login_last_attempt'] = time();
}

// Reset counter after lockout period
if (time() - $_SESSION['login_last_attempt'] > $lockoutTime) {
    $_SESSION['login_attempts'] = 0;
}

if ($_SESSION['login_attempts'] >= $maxAttempts) {
    $remaining = $lockoutTime - (time() - $_SESSION['login_last_attempt']);
    $minutes = ceil($remaining / 60);
    $_SESSION['tmp'] = "Too many failed attempts. Please try again in {$minutes} minute(s).";
    header('Location: login.php');
    exit();
}

// --- Sanitize Inputs ---
$email    = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['tmp'] = "Email and password are required.";
    header('Location: login.php');
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['tmp'] = "Invalid email format.";
    header('Location: login.php');
    exit();
}

try {
    $conn = getDbConnection();

    // Fetch user by email only (never include password in WHERE clause)
    $stmt = $conn->prepare("SELECT users_id, firstname, email, password FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // Generic error — don't reveal if email exists
        $_SESSION['login_attempts']++;
        $_SESSION['login_last_attempt'] = time();
        $_SESSION['tmp'] = "Invalid email or password.";
        header('Location: login.php');
        exit();
    }

    $user = $result->fetch_assoc();
    $storedPassword = $user['password'];

    // --- Password Verification with Migration ---
    // Supports both old plaintext and new bcrypt hashes
    $passwordValid = false;

    if (password_get_info($storedPassword)['algo'] !== null && password_get_info($storedPassword)['algo'] !== 0) {
        // Already a proper hash — use password_verify
        $passwordValid = password_verify($password, $storedPassword);
    } else {
        // OLD plaintext password — compare directly, then migrate to hash
        if ($storedPassword === $password) {
            $passwordValid = true;
            // Migrate: hash and update in DB
            $newHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE users_id = ?");
            $updateStmt->bind_param("si", $newHash, $user['users_id']);
            $updateStmt->execute();
        }
    }

    if ($passwordValid) {
        // Successful login — reset attempt counter
        $_SESSION['login_attempts'] = 0;

        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);

        $_SESSION['users_id'] = $user['users_id'];
        $_SESSION['user']     = $user['firstname'];
        $_SESSION['usr']      = $user['email']; // mark as logged in

        header('Location: ../user/user_home.php');
        exit();
    } else {
        $_SESSION['login_attempts']++;
        $_SESSION['login_last_attempt'] = time();
        $remaining = $maxAttempts - $_SESSION['login_attempts'];
        if ($remaining > 0) {
            $_SESSION['tmp'] = "Invalid email or password. {$remaining} attempt(s) remaining.";
        } else {
            $_SESSION['tmp'] = "Too many failed attempts. Account locked for 15 minutes.";
        }
        header('Location: login.php');
        exit();
    }

} catch (Exception $e) {
    error_log('Login error: ' . $e->getMessage());
    $_SESSION['tmp'] = "A server error occurred. Please try again.";
    header('Location: login.php');
    exit();
}
?>