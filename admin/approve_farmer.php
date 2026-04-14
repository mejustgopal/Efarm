<?php
session_start();
require_once __DIR__ . '/../config.php';

// Ensure Admin is logged in
if (!isset($_SESSION['usr'])) {
    header('Location: login.php');
    exit();
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$action = $_GET['action'] ?? '';

if (!$id || !in_array($action, ['approve', 'reject'])) {
    $_SESSION['tmp_admin_err'] = "Invalid request parameters.";
    header('Location: view_suppliers.php');
    exit();
}

try {
    $conn = getDbConnection();

    // Verify supplier exists
    $checkStmt = $conn->prepare("SELECT name FROM supplier WHERE supplier_id = ?");
    $checkStmt->bind_param("i", $id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows === 0) {
        $_SESSION['tmp_admin_err'] = "Farmer/Supplier not found.";
        header('Location: view_suppliers.php');
        exit();
    }
    
    $farmer = $result->fetch_assoc();

    // Determine target status
    $newStatus = ($action === 'approve') ? 1 : -1;
    $actionMsg = ($action === 'approve') ? "approved" : "rejected";

    // Update status
    $updateStmt = $conn->prepare("UPDATE supplier SET status = ? WHERE supplier_id = ?");
    $updateStmt->bind_param("ii", $newStatus, $id);

    if ($updateStmt->execute()) {
        $_SESSION['tmp_admin_msg'] = "Successfully {$actionMsg} registration for <strong>" . htmlspecialchars($farmer['name']) . "</strong>.";
    } else {
        $_SESSION['tmp_admin_err'] = "Failed to update status. Please try again.";
    }

} catch (Exception $e) {
    error_log("Farmer Approval Error: " . $e->getMessage());
    $_SESSION['tmp_admin_err'] = "A server error occurred while updating status.";
}

header('Location: view_suppliers.php');
exit();
?>
