<?php
/**
 * E-FARM Admin Setup Script
 * Run this ONCE via browser: http://localhost/Efarm/admin/setup_admin.php
 * Then DELETE this file for security.
 */
require_once __DIR__ . '/../config.php';

$results = [];
$error   = false;

try {
    $conn = getDbConnection();

    // 1. Create admins table
    $conn->query("CREATE TABLE IF NOT EXISTS `admins` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(100) NOT NULL,
        `password_hash` varchar(255) NOT NULL,
        `fullname` varchar(255) NOT NULL,
        `email` varchar(255) NOT NULL DEFAULT '',
        `phone` varchar(20) NOT NULL DEFAULT '',
        `role` varchar(100) NOT NULL DEFAULT 'Administrator',
        `avatar` varchar(255) DEFAULT NULL,
        `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
        `is_active` tinyint(1) NOT NULL DEFAULT 1,
        `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `username` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $results[] = ['ok', '`admins` table created (or already exists)'];

    // 2. Create admin_logs table
    $conn->query("CREATE TABLE IF NOT EXISTS `admin_logs` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `admin_id` int(11) DEFAULT NULL,
        `username` varchar(100) NOT NULL DEFAULT '',
        `ip_address` varchar(45) NOT NULL DEFAULT '',
        `user_agent` text DEFAULT NULL,
        `status` varchar(100) NOT NULL DEFAULT '',
        `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $results[] = ['ok', '`admin_logs` table created (or already exists)'];

    // 3. Insert default admin if not exists
    $check = $conn->prepare("SELECT id FROM admins WHERE username = 'admin'");
    $check->execute();
    if ($check->get_result()->num_rows === 0) {
        $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
        $ins  = $conn->prepare("INSERT INTO admins (username, password_hash, fullname, email, role, is_active) VALUES ('admin', ?, 'Super Admin', 'admin@efarm.com', 'Super Administrator', 1)");
        $ins->bind_param('s', $hash);
        $ins->execute();
        $results[] = ['ok', 'Default admin account created — Username: <b>admin</b> | Password: <b>Admin@123</b>'];
    } else {
        $results[] = ['info', 'Admin account already exists — skipped.'];
    }

} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-FARM Admin Setup</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 600px; margin: 60px auto; padding: 0 20px; }
        h1   { color: #064e3b; }
        .ok   { background:#d1fae5; border-left:4px solid #10b981; padding:10px 16px; border-radius:6px; margin:8px 0; }
        .info { background:#dbeafe; border-left:4px solid #3b82f6; padding:10px 16px; border-radius:6px; margin:8px 0; }
        .err  { background:#fee2e2; border-left:4px solid #ef4444; padding:10px 16px; border-radius:6px; margin:8px 0; }
        .warn { background:#fef3c7; border-left:4px solid #f59e0b; padding:14px 16px; border-radius:6px; margin:16px 0; font-weight:600; }
        a.btn { display:inline-block; background:#10b981; color:white; padding:10px 22px; border-radius:8px; text-decoration:none; font-weight:700; margin-top:16px; }
    </style>
</head>
<body>
<h1>⚡ E-FARM Admin Setup</h1>

<?php if ($error): ?>
    <div class="err">❌ Error: <?php echo htmlspecialchars($error); ?></div>
<?php else: ?>
    <?php foreach ($results as [$type, $msg]): ?>
        <div class="<?php echo $type; ?>">✅ <?php echo $msg; ?></div>
    <?php endforeach; ?>
    <div class="warn">⚠️ Setup complete! <strong>Delete this file</strong> immediately for security.<br>
    File: <code>admin/setup_admin.php</code></div>
    <a class="btn" href="login.php">→ Go to Admin Login</a>
<?php endif; ?>
</body>
</html>
