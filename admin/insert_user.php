<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['usr'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User | E-FARM Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
    <style>
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
        }
        .form-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 32px;
            max-width: 700px;
            margin: 0 auto;
            box-shadow: 0 8px 32px rgba(0,0,0,0.04);
        }
    </style>
</head>
<body style="margin:0;padding:0;">
<?php $activePage = 'add-user'; include 'admin_sidebar.php'; ?>

    <div class="admin-content">
        <div class="section-header">
            <h2 class="section-title">👤 Add New User</h2>
            <a href="view_user.php" class="btn btn-ghost btn-sm" style="border-radius:10px;">Back to Users</a>
        </div>

        <div class="form-card">
            <form method="post" action="insert_user_connection.php">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="firstname" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">First Name</label>
                        <input type="text" id="firstname" name="firstname" class="form-input" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%;" placeholder="Enter first name" required pattern="[A-Za-z_]+" title="Letters only (Use _ for spaces)" autofocus>
                    </div>

                    <div class="form-group">
                        <label for="lastname" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Last Name</label>
                        <input type="text" id="lastname" name="lastname" class="form-input" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%;" placeholder="Enter last name" required pattern="[A-Za-z_]+" title="Letters only (Use _ for spaces)">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%;" placeholder="user@example.com" required>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="mobile" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Mobile Number</label>
                        <input type="text" id="mobile" name="mobile" class="form-input" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%;" placeholder="10-digit number" required minlength="10" maxlength="10" pattern="[0-9]+">
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Initial Password</label>
                        <input type="password" id="password" name="password" class="form-input" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%;" placeholder="Min 6 characters" required minlength="6" pattern="[^' ']+" title="No Spaces">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:14px; border-radius:12px; border:none; font-weight:800; font-size:15px; cursor:pointer; margin-top:20px; box-shadow:0 4px 12px rgba(16,185,129,0.2);">
                    Create User Account
                </button>
            </form>
        </div>
    </div>
</div></div>
</body>
</html>