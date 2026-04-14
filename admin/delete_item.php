<?php
session_start();
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['usr'])) {
    header('Location: login.php');
    exit();
}

$items_id = intval($_GET['items_id'] ?? 0);
$item_name = '';

if ($items_id > 0) {
    try {
        $conn  = getDbConnection();
        $stmt  = $conn->prepare("SELECT name FROM items WHERE items_id = ?");
        $stmt->bind_param("i", $items_id);
        $stmt->execute();
        $row   = $stmt->get_result()->fetch_assoc();
        if ($row) $item_name = $row['name'];
    } catch (Exception $e) { /* silent */ }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product | E-FARM Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
    <style>
        .delete-card {
            max-width: 520px;
            margin: 0 auto;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            border: 2px solid rgba(239,68,68,0.3);
            border-radius: 20px;
            padding: 40px 36px;
            box-shadow: 0 8px 32px rgba(239,68,68,0.08);
            text-align: center;
        }
        [data-theme="dark"] .delete-card {
            background: rgba(30,10,10,0.6);
            border-color: rgba(239,68,68,0.25);
        }
        .danger-icon {
            width: 72px; height: 72px; border-radius: 50%;
            background: rgba(239,68,68,0.1);
            display: flex; align-items: center; justify-content: center;
            font-size: 36px; margin: 0 auto 20px;
        }
        .product-name-box {
            background: rgba(239,68,68,0.05);
            border: 1px dashed rgba(239,68,68,0.3);
            border-radius: 12px;
            padding: 14px 20px;
            margin: 20px 0;
        }
        .product-name-box .label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--color-neutral-400); font-weight: 700; }
        .product-name-box .val { font-size: 16px; font-weight: 800; color: var(--color-neutral-900); margin-top: 4px; }
        [data-theme="dark"] .product-name-box .val { color: white; }
    </style>
</head>
<body style="margin:0;padding:0;">
<?php $activePage = 'products'; include 'admin_sidebar.php'; ?>

    <div class="admin-content">
        <div class="section-header">
            <h2 class="section-title" style="color:#EF4444;">🗑️ Delete Product</h2>
            <a href="view_item.php" class="btn btn-ghost btn-sm" style="border-radius:10px;">← Back to Catalog</a>
        </div>

        <?php if (!$items_id): ?>
            <div style="background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;border-radius:12px;padding:14px 18px;">
                ❌ No product ID provided. <a href="view_item.php">Return to catalog.</a>
            </div>
        <?php else: ?>

        <div class="delete-card">
            <div class="danger-icon">⚠️</div>
            <h2 style="color:#EF4444;margin:0 0 8px;font-size:1.4rem;font-weight:800;">Confirm Deletion</h2>
            <p style="color:var(--color-neutral-500);font-size:14px;margin:0 0 8px;">
                This action is <strong>permanent</strong> and cannot be undone.
            </p>

            <div class="product-name-box">
                <div class="label">Target Product</div>
                <div class="val">
                    <?php echo $item_name ? htmlspecialchars($item_name) : 'Unknown Product'; ?>
                    <span style="font-weight:400;color:var(--color-neutral-400);font-size:13px;"> · #<?php echo $items_id; ?></span>
                </div>
            </div>

            <p style="font-size:14px;color:var(--color-neutral-600);margin-bottom:24px;">
                Are you sure you want to permanently delete this product from the catalog?
            </p>

            <form method="post" action="delete_item_connection.php">
                <input type="hidden" name="items_id" value="<?php echo $items_id; ?>">
                <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                    <button type="submit" class="btn"
                            style="background:#EF4444;color:white;border:none;padding:12px 28px;border-radius:12px;font-weight:800;font-size:14px;cursor:pointer;box-shadow:0 4px 12px rgba(239,68,68,0.3);">
                        Yes, Delete
                    </button>
                    <a href="view_item.php" class="btn btn-ghost"
                       style="padding:12px 28px;border-radius:12px;font-weight:700;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <?php endif; ?>
    </div>
</div></div>
</body>
</html>