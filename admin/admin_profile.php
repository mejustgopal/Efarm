<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['usr'])) {
    header('Location: login.php');
    exit();
}

try {
    $conn = getDbConnection();
    $admin_id = $_SESSION['admin_id'] ?? 1;

    // Fetch current details first so we have them for logic and display
    $stmt = $conn->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if(!$admin) {
        throw new Exception("Administrator account not found.");
    }

    // Handle 2FA toggle
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_2fa'])) {
        $new_val = $admin['two_factor_enabled'] ? 0 : 1;
        $stmt = $conn->prepare("UPDATE admins SET two_factor_enabled = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_val, $admin_id);
        if($stmt->execute()) {
            $_SESSION['temp'] = "2FA " . ($new_val ? "Enabled" : "Disabled");
            header("Location: admin_profile.php"); exit();
        }
    }

    // Handle Account Deactivation (Self-Deactivation)
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deactivate_account'])) {
        $stmt = $conn->prepare("UPDATE admins SET is_active = 0 WHERE id = ?");
        $stmt->bind_param("i", $admin_id);
        if($stmt->execute()) {
            session_destroy();
            header("Location: login.php?msg=account_disabled"); exit();
        }
    }

    // Handle profile update
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
        $fullname = trim($_POST['fullname']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $username = trim($_POST['username']);
        
        $upd = $conn->prepare("UPDATE admins SET fullname = ?, email = ?, phone = ?, username = ? WHERE id = ?");
        $upd->bind_param("ssssi", $fullname, $email, $phone, $username, $admin_id);
        if($upd->execute()) {
            $_SESSION['admin_name'] = $fullname;
            $_SESSION['temp'] = "Profile updated successfully!";
            header("Location: admin_profile.php"); exit();
        } else {
            $error = "Update failed: " . $conn->error;
        }
    }

    // Handle password update
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) {
        $current_pass = $_POST['current_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];
        
        if($new_pass !== $confirm_pass) {
            $error = "Passwords do not match!";
        } else {
            if(password_verify($current_pass, $admin['password_hash'])) {
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $upd = $conn->prepare("UPDATE admins SET password_hash = ? WHERE id = ?");
                $upd->bind_param("si", $new_hash, $admin_id);
                if($upd->execute()) {
                    $_SESSION['temp'] = "Password changed successfully!";
                    header("Location: admin_profile.php"); exit();
                } else {
                    $error = "Password update failed.";
                }
            } else {
                $error = "Incorrect current password!";
            }
        }
    }

    // Fetch Login History
    $log_stmt = $conn->prepare("SELECT * FROM admin_logs WHERE admin_id = ? OR username = ? ORDER BY created_at DESC LIMIT 5");
    $log_stmt->bind_param("is", $admin_id, $admin['username']);
    $log_stmt->execute();
    $login_logs = $log_stmt->get_result();

} catch(Exception $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile | E-FARM Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
    <style>
        .profile-container {
            max-width: 900px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 24px;
        }
        @media (max-width: 800px) {
            .profile-container { grid-template-columns: 1fr; }
        }
        .profile-sidebar {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .form-section {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.04);
        }
        .avatar-upload {
            width: 120px;
            height: 120px;
            border-radius: 30px;
            background: linear-gradient(135deg, #10B981, #059669);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
            font-weight: 800;
            box-shadow: 0 10px 20px rgba(16,185,129,0.2);
        }
    </style>
</head>
<body style="margin:0;padding:0;">
<?php $activePage = 'profile'; include 'admin_sidebar.php'; ?>

    <div class="admin-content">
        <div class="section-header">
            <h2 class="section-title">🛡️ Admin Profile Settings</h2>
            <div id="status-msg">
                <?php if(isset($_SESSION['temp'])): ?>
                    <div style="background:#ECFDF5;color:#065F46;border:1px solid #6EE7B7;border-radius:12px;padding:12px 16px;margin-bottom:10px;font-size:14px;">
                        ✅ <?php echo $_SESSION['temp']; unset($_SESSION['temp']); ?>
                    </div>
                <?php endif; ?>
                <?php if(isset($error)): ?>
                    <div style="background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;border-radius:12px;padding:12px 16px;margin-bottom:10px;font-size:14px;">
                        ❌ <?php echo $error; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if(isset($admin)): ?>
        <div class="profile-container">
            <div class="profile-sidebar">
                <div class="form-section" style="text-align:center;">
                    <div class="avatar-upload">
                        <?php echo strtoupper(substr($admin['fullname'], 0, 1)); ?>
                    </div>
                    <h3 style="margin:0; font-weight:800;"><?php echo htmlspecialchars($admin['fullname']); ?></h3>
                    <p style="margin:5px 0 20px; color:var(--color-neutral-400); font-size:13px;"><?php echo $admin['role']; ?></p>
                    
                    <div style="text-align:left; font-size:13px; color:var(--color-neutral-600); border-top:1px solid rgba(0,0,0,0.05); padding-top:20px;">
                        <div style="margin-bottom:10px;">📅 Joined: <?php echo date('M d, Y', strtotime($admin['created_at'])); ?></div>
                        <div>🔑 Auth: <?php echo $admin['two_factor_enabled'] ? '🔐 2FA Active' : '🔓 Password Only'; ?></div>
                    </div>
                </div>

                <div class="form-section">
                    <h4 style="margin:0 0 16px; font-size:14px; text-transform:uppercase; letter-spacing:1px; color:var(--color-neutral-400);">Security Options</h4>
                    <form method="POST" style="margin-bottom:10px;">
                        <input type="hidden" name="toggle_2fa" value="1">
                        <button type="submit" class="btn <?php echo $admin['two_factor_enabled'] ? 'btn-primary' : 'btn-ghost'; ?>" style="width:100%; border-radius:12px; font-weight:700;">
                            <?php echo $admin['two_factor_enabled'] ? '🛡️ Disable 2FA' : '🔐 Enable 2FA'; ?>
                        </button>
                    </form>
                    <form method="POST" onsubmit="return confirm('Are you sure? You will be logged out and disabled.')">
                        <input type="hidden" name="deactivate_account" value="1">
                        <button type="submit" class="btn btn-ghost" style="width:100%; border-radius:12px; color:#EF4444; font-weight:700;">Disable Account</button>
                    </form>
                </div>
            </div>

            <div style="display:flex; flex-direction:column; gap:24px;">
                <!-- General Info -->
                <div class="form-section">
                    <h3 style="margin:0 0 24px; font-weight:800; font-size:1.1rem;">General Information</h3>
                    <form method="POST">
                        <input type="hidden" name="update_profile" value="1">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">
                            <div class="form-group">
                                <label class="form-label" style="font-weight:700; font-size:12px; color:var(--color-neutral-400);">FULL NAME</label>
                                <input type="text" name="fullname" value="<?php echo htmlspecialchars($admin['fullname']); ?>" class="form-input" style="width:100%; border-radius:12px; padding:12px;" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="font-weight:700; font-size:12px; color:var(--color-neutral-400);">USERNAME</label>
                                <input type="text" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>" class="form-input" style="width:100%; border-radius:12px; padding:12px;" required>
                            </div>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">
                            <div class="form-group">
                                <label class="form-label" style="font-weight:700; font-size:12px; color:var(--color-neutral-400);">EMAIL ADDRESS</label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" class="form-input" style="width:100%; border-radius:12px; padding:12px;" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="font-weight:700; font-size:12px; color:var(--color-neutral-400);">PHONE NUMBER</label>
                                <input type="text" name="phone" value="<?php echo htmlspecialchars($admin['phone']); ?>" class="form-input" style="width:100%; border-radius:12px; padding:12px;">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="padding:12px 24px; border-radius:12px; border:none; font-weight:700;">Save Changes</button>
                    </form>
                </div>

                <!-- Password Change -->
                <div class="form-section">
                    <h3 style="margin:0 0 24px; font-weight:800; font-size:1.1rem;">Change Password</h3>
                    <form method="POST">
                        <input type="hidden" name="update_password" value="1">
                        <div class="form-group" style="margin-bottom:16px;">
                            <label class="form-label" style="font-weight:700; font-size:12px; color:var(--color-neutral-400);">CURRENT PASSWORD</label>
                            <input type="password" name="current_password" class="form-input" style="width:100%; border-radius:12px; padding:12px;" required>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">
                            <div class="form-group">
                                <label class="form-label" style="font-weight:700; font-size:12px; color:var(--color-neutral-400);">NEW PASSWORD</label>
                                <input type="password" name="new_password" class="form-input" style="width:100%; border-radius:12px; padding:12px;" required minlength="6">
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="font-weight:700; font-size:12px; color:var(--color-neutral-400);">CONFIRM PASSWORD</label>
                                <input type="password" name="confirm_password" class="form-input" style="width:100%; border-radius:12px; padding:12px;" required>
                            </div>
                        </div>
                        <button type="submit" class="btn" style="background:var(--color-neutral-900); color:white; padding:12px 24px; border-radius:12px; border:none; font-weight:700;">Update Password</button>
                    </form>
                </div>

                <!-- Recent Security Activity -->
                <div class="form-section">
                    <h3 style="margin:0 0 24px; font-weight:800; font-size:1.1rem;">Recent Security Activity</h3>
                    <div style="overflow-x:auto;">
                        <table style="width:100%; border-collapse:collapse; font-size:13px;">
                            <thead>
                                <tr style="border-bottom:1px solid rgba(0,0,0,0.05); text-align:left;">
                                    <th style="padding:10px; color:var(--color-neutral-400);">IP ADDRESS</th>
                                    <th style="padding:10px; color:var(--color-neutral-400);">TIME</th>
                                    <th style="padding:10px; color:var(--color-neutral-400);">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(isset($login_logs)): ?>
                                    <?php while($log = $login_logs->fetch_assoc()): ?>
                                    <tr style="border-bottom:1px solid rgba(0,0,0,0.03);">
                                        <td style="padding:12px 10px; font-family:monospace;"><?php echo $log['ip_address']; ?></td>
                                        <td style="padding:12px 10px; color:var(--color-neutral-500);"><?php echo date('M d, H:i', strtotime($log['created_at'])); ?></td>
                                        <td style="padding:12px 10px;">
                                            <span style="font-weight:700; color:<?php echo $log['status'] === 'Success' ? '#10B981' : ($log['status'] === 'Failed' || strpos($log['status'], 'Failed') !== false ? '#EF4444' : '#F59E0B'); ?>;">
                                                <?php echo $log['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    <?php if($login_logs->num_rows === 0): ?>
                                        <tr><td colspan="3" style="padding:20px; text-align:center; color:var(--color-neutral-400);">No recent activity tracked.</td></tr>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
