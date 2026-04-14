<?php
session_start();
require_once __DIR__ . '/../config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: farmer_signup.php');
    exit();
}

// --- Sanitize & Validate Inputs ---
$name      = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
$email     = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
$mobile    = trim(filter_input(INPUT_POST, 'mobile', FILTER_SANITIZE_NUMBER_INT));
$aadhar    = trim(filter_input(INPUT_POST, 'aadhar', FILTER_SANITIZE_NUMBER_INT));
$address   = trim(filter_input(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS));
$city      = trim(filter_input(INPUT_POST, 'city', FILTER_SANITIZE_SPECIAL_CHARS));
$district  = trim(filter_input(INPUT_POST, 'district', FILTER_SANITIZE_SPECIAL_CHARS));
$state     = trim(filter_input(INPUT_POST, 'state', FILTER_SANITIZE_SPECIAL_CHARS));
$country   = trim(filter_input(INPUT_POST, 'country', FILTER_SANITIZE_SPECIAL_CHARS));
$password  = $_POST['password'] ?? '';

$errors = [];

if (empty($name)) {
    $errors[] = "Full Name or Company Name is required.";
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid email address is required.";
}
if (empty($mobile) || !preg_match('/^[0-9]{10}$/', $mobile)) {
    $errors[] = "A valid 10-digit mobile number is required.";
}
if (empty($aadhar) || !preg_match('/^[0-9]{12}$/', $aadhar)) {
    $errors[] = "A valid 12-digit Aadhar number is required.";
}
if (empty($address) || empty($city) || empty($district) || empty($state)) {
    $errors[] = "All location fields (address, city, district, state) are required.";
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
    header('Location: farmer_signup.php');
    exit();
}

try {
    $conn = getDbConnection();

    // Check for duplicate email or mobile
    $checkStmt = $conn->prepare("SELECT supplier_id FROM supplier WHERE email = ? OR aadhar = ? LIMIT 1");
    $checkStmt->bind_param("ss", $email, $aadhar);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $_SESSION['tmp10'] = "An account with this email or Aadhar already exists. <a href='../login/login.php'>Login instead?</a>";
        header('Location: farmer_signup.php');
        exit();
    }

    // Default status to 0 (Pending Approval) for security
    $status = 0;
    
    // Default location code to state
    $location = $state;

    // Hash the password securely
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

    // Insert new supplier
    $insertQuery = "INSERT INTO supplier (name, email, aadhar, address, mobile, password, status, location, city, district, state, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bind_param("ssssssisssss", $name, $email, $aadhar, $address, $mobile, $hashedPassword, $status, $location, $city, $district, $state, $country);

    if ($insertStmt->execute()) {
        $_SESSION['tmp10'] = "✅ Registration successful! Your account is pending admin approval. Please wait for an email before logging in.";
        header('Location: farmer_signup.php');
        exit();
    } else {
        $_SESSION['tmp10'] = "Registration failed. Please try again.";
        header('Location: farmer_signup.php');
        exit();
    }

} catch (Exception $e) {
    error_log('Farmer Signup error: ' . $e->getMessage());
    $_SESSION['tmp10'] = "A server error occurred. Please try again.";
    header('Location: farmer_signup.php');
    exit();
}
?>
