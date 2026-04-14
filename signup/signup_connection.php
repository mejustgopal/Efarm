<?php
session_start();
require_once __DIR__ . '/../config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signup.php');
    exit();
}

// --- Sanitize & Validate Inputs ---
$firstname = trim(filter_input(INPUT_POST, 'firstname', FILTER_SANITIZE_SPECIAL_CHARS));
$lastname  = trim(filter_input(INPUT_POST, 'lastname',  FILTER_SANITIZE_SPECIAL_CHARS));
$email     = trim(filter_input(INPUT_POST, 'email',     FILTER_SANITIZE_EMAIL));
$mobile    = trim(filter_input(INPUT_POST, 'mobile',    FILTER_SANITIZE_NUMBER_INT));
$password  = $_POST['password'] ?? '';

$errors = [];

if (empty($firstname) || !preg_match('/^[A-Za-z_]+$/', $firstname)) {
    $errors[] = "First name is required and must only contain letters.";
}
if (empty($lastname) || !preg_match('/^[A-Za-z_]+$/', $lastname)) {
    $errors[] = "Last name is required and must only contain letters.";
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid email address is required.";
}
if (empty($mobile) || !preg_match('/^[0-9]{10}$/', $mobile)) {
    $errors[] = "A valid 10-digit mobile number is required.";
}
if (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters long.";
}
if (!preg_match('/[A-Z]/', $password)) {
    $errors[] = "Password must contain at least one uppercase letter.";
}
if (!preg_match('/[0-9]/', $password)) {
    $errors[] = "Password must contain at least one number.";
}

if (!empty($errors)) {
    $_SESSION['tmp10'] = implode('<br>', $errors);
    header('Location: signup.php');
    exit();
}

try {
    $conn = getDbConnection();

    // Check for duplicate email (prepared statement)
    $checkStmt = $conn->prepare("SELECT users_id FROM users WHERE email = ? LIMIT 1");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $_SESSION['tmp10'] = "An account with this email already exists. <a href='../login/login.php'>Login instead?</a>";
        header('Location: signup.php');
        exit();
    }

    // Hash the password securely with bcrypt
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

    // Insert new user
    $insertStmt = $conn->prepare(
        "INSERT INTO users (firstname, lastname, email, mobile, password, adr, country, state, district, city)
         VALUES (?, ?, ?, ?, ?, '', '', '', '', '')"
    );
    $insertStmt->bind_param("sssss", $firstname, $lastname, $email, $mobile, $hashedPassword);

    if ($insertStmt->execute()) {
        $_SESSION['tmp10'] = "✅ Account created successfully! Please log in.";
        header('Location: ../login/login.php');
        exit();
    } else {
        $_SESSION['tmp10'] = "Registration failed. Please try again.";
        header('Location: signup.php');
        exit();
    }

} catch (Exception $e) {
    error_log('Signup error: ' . $e->getMessage());
    $_SESSION['tmp10'] = "A server error occurred. Please try again.";
    header('Location: signup.php');
    exit();
}
?>