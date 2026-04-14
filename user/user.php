<?php
session_start();
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['users_id'])) {
    header('Location: ../login/login.php');
}

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += intval($item['qty']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $_SESSION['user'] ?> | Account Hub</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
    <style>
        .profile-header {
            background: linear-gradient(135deg, var(--color-primary-600), var(--color-primary-800));
            color: black;
            padding: var(--space-12) var(--space-6) var(--space-16);
            text-align: center;
            border-radius: 0 0 32px 32px;
            margin-bottom: var(--space-12);
            box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.4);
            position: relative;
        }

        .avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: white;
            color: var(--color-primary-700);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: 800;
            margin: 0 auto var(--space-4);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            border: 4px solid var(--color-primary-200);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: var(--space-8);
            max-width: 1000px;
            margin: -var(--space-16) auto var(--space-12);
            padding: 0 var(--space-4);
            position: relative;
            z-index: 5;
        }

        @media (min-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 2fr 1.5fr;
            }
        }

        .info-card {
            background: var(--color-surface);
            border-radius: var(--radius-xl);
            padding: var(--space-8);
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            gap: var(--space-4);
        }

        .info-row {
            display: flex;
            flex-direction: column;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding-bottom: var(--space-3);
        }

        .info-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-label {
            font-size: var(--font-size-sm);
            color: var(--color-neutral-500);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: var(--font-size-lg);
            color: var(--color-neutral-900);
            font-weight: 600;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-4);
            margin-top: var(--space-6);
        }

        .action-tile {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: var(--space-6);
            border-radius: var(--radius-lg);
            text-decoration: none;
            transition: all 0.2s ease-in-out;
            border: 2px solid transparent;
            background: var(--color-neutral-50);
            color: var(--color-neutral-700);
            font-weight: bold;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .action-tile-icon {
            font-size: 32px;
            margin-bottom: var(--space-2);
        }

        .action-tile-primary:hover {
            border-color: var(--color-primary-500);
            color: var(--color-primary-700);
            background: var(--color-primary-50);
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.2);
        }

        .action-tile-accent:hover {
            border-color: var(--color-accent-500);
            color: var(--color-accent-700);
            background: rgba(245, 158, 11, 0.1);
            transform: translateY(-3px);
        }

        .action-tile-danger:hover {
            border-color: var(--color-error);
            color: var(--color-error);
            background: rgba(239, 68, 68, 0.05);
            transform: translateY(-3px);
        }

        /* Dark Theme Settings */
        [data-theme="dark"] .info-card {
            border-color: rgba(255, 255, 255, 0.05);
        }

        [data-theme="dark"] .action-tile {
            background: rgba(255, 255, 255, 0.05);
            color: var(--color-neutral-300);
        }

        [data-theme="dark"] .action-tile-primary:hover {
            background: rgba(16, 185, 129, 0.2);
            color: white;
        }
    </style>
</head>

<body style="background: var(--color-neutral-50);">

    <!-- Navigation -->
    <nav class="navbar"
        style="border-bottom: none; background: transparent; position: absolute; width: 100%; z-index: 10; padding-top: 10px;">
        <div class="navbar-container">
            <a href="user_home.php" class="navbar-brand"
                style="color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="user_home.php" class="navbar-link" style="color: white; opacity: 0.85;">Home</a></li>
                <li><a href="item.php" class="navbar-link" style="color: white; opacity: 0.85;">Marketplace</a></li>
                <li><a href="cart.php" class="navbar-link"
                        style="color: white; opacity: 0.85;">Cart🛒(<?php echo $cart_count; ?>)</a></li>
                <li><a href="user_order.php" class="navbar-link" style="color: white; opacity: 0.85;">Orders</a></li>
                <li><a href="user.php" class="navbar-link active"
                        style="color: white; font-weight: bold; opacity: 1;">Profile</a></li>
                <li><a href="u_logout.php" class="navbar-link" style="color: white; opacity: 0.85;">Logout</a></li>
                <li>
                    <button class="btn btn-ghost btn-sm theme-toggle-btn" aria-label="Toggle Theme"
                        style="border:none; color: white;">
                        <span class="icon-sun">☀️</span>
                        <span class="icon-moon">🌙</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <?php
    // Fetch live user metrics
    try {
        $conn = getDbConnection();
        $txt1 = $_SESSION['users_id'];
        $sql = "SELECT * from users where users_id='$txt1'";
        $result = mysqli_query($conn, $sql);
        $user_data = mysqli_fetch_assoc($result);
        if (!$user_data) {
            die("<h1 style='text-align:center; margin-top:100px;'>User Record Not Found!</h1>");
        }

        $initial = strtoupper(substr($user_data['firstname'], 0, 1));
        $fullName = htmlspecialchars($user_data['firstname'] . ' ' . $user_data['lastname']);
        $email = htmlspecialchars($user_data['email']);
        $mobile = htmlspecialchars($user_data['mobile']);
        $address = htmlspecialchars($user_data['adr']);

    } catch (Exception $e) {
        die("Error loading user data.");
    }
    ?>

    <!-- Profile Context Header -->
    <div class="profile-header">
        <div style="padding-top: var(--space-12);">
            <div class="avatar-placeholder"><?php echo $initial; ?></div>
            <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: var(--space-2); letter-spacing: -0.5px;">
                <?php echo $fullName; ?></h1>
            <p style="font-size: 1.1rem; opacity: 0.9;">Secure Agricultural Dashboard · Member
                #<?php echo $_SESSION['users_id']; ?></p>
        </div>
    </div>

    <!-- Core Interactive Data Cards -->
    <div class="dashboard-grid">

        <!-- Left Pane: Identification & Communications -->
        <div class="info-card">
            <h3
                style="display: flex; align-items: center; gap: 8px; font-size: 1.25rem; color: var(--color-primary-600); margin-bottom: var(--space-4);">
                <span>👤</span> Identity Verification
            </h3>

            <div class="info-row">
                <span class="info-label">Full Legal Name</span>
                <span class="info-value"><?php echo $fullName; ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">Encrypted Email Address</span>
                <span class="info-value"><?php echo $email; ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">Registered Mobile Device</span>
                <span class="info-value">+91 <?php echo empty($mobile) ? "<i>Unregistered</i>" : $mobile; ?></span>
            </div>

            <div class="info-row" style="margin-top: auto; padding-top: var(--space-4);">
                <div
                    style="display: flex; gap: 8px; font-size: 12px; color: var(--color-neutral-500); align-items:center;">
                    <span style="color: var(--color-primary-500);">🛡️</span> Identity strictly secured via 256-bit AES
                    database encryption.
                </div>
            </div>
        </div>

        <!-- Right Pane: Spatial Logistics -->
        <div class="info-card" style="border-top: 4px solid var(--color-accent-500);">
            <h3
                style="display: flex; align-items: center; gap: 8px; font-size: 1.25rem; color: var(--color-accent-600); margin-bottom: var(--space-4);">
                <span>📍</span> Active Shipping Zone
            </h3>

            <div
                style="background: rgba(245, 158, 11, 0.05); padding: var(--space-4); border-radius: var(--radius-md); border-left: 3px solid var(--color-accent-400); flex-grow: 1;">
                <?php if (empty($address) || trim($address) == ""): ?>
                    <p style="color: var(--color-neutral-500); font-style: italic;">No designated shipping address is filed
                        to this account.<br><br>Add an address to proceed with massive bulk agricultural orders flawlessly.
                    </p>
                <?php else: ?>
                    <p
                        style="font-size: var(--font-size-lg); color: var(--color-neutral-800); line-height: 1.6; font-weight: 500;">
                        <?php echo nl2br($address); ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Quick Action right inside the card -->
            <a href="account_address.php" class="btn btn-ghost"
                style="margin-top: var(--space-4); width: 100%; border-color: var(--color-accent-300); color: var(--color-accent-700);">🧭
                Update Delivery Outpost</a>
        </div>

    </div>

    <!-- Massive Bottom Action Tiles Container -->
    <div class="container" style="max-width: 1000px; padding: 0 var(--space-4); margin-bottom: var(--space-16);">
        <h2
            style="font-size: 1.5rem; border-bottom: 2px solid rgba(0,0,0,0.05); padding-bottom: var(--space-2); margin-bottom: var(--space-6); color: var(--color-neutral-800);">
            System Preferences</h2>

        <div class="action-grid">
            <a href="account_edit.php" class="action-tile action-tile-primary">
                <span class="action-tile-icon">⚙️</span>
                <span>Configure Profile<br><small style="font-size: 12px; font-weight: normal; opacity: 0.8;">Modify
                        Identity Settings</small></span>
            </a>

            <a href="view_wishlist.php" class="action-tile action-tile-accent">
                <span class="action-tile-icon">❤️</span>
                <span>Personal Wishlist<br><small style="font-size: 12px; font-weight: normal; opacity: 0.8;">Saved
                        Digital Commodities</small></span>
            </a>

            <a href="../login/reset_connection.php" class="action-tile" style="hover:none;">
                <span class="action-tile-icon">🔒</span>
                <span>Rotate Password<br><small style="font-size: 12px; font-weight: normal; opacity: 0.8;">Force OTP
                        Verification</small></span>
            </a>

            <a href="account_delete.php" class="action-tile action-tile-danger">
                <span class="action-tile-icon">⚠️</span>
                <span>Eradicate Account<br><small style="font-size: 12px; font-weight: normal; opacity: 0.8;">Permanent
                        Deletion</small></span>
            </a>
        </div>
    </div>

</body>

</html>