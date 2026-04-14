<?php
session_start();
require_once __DIR__ . '/../config.php';
if(!isset($_SESSION['usr'])) { header('Location: login.php'); exit(); }

try {
    $conn = getDbConnection();
    $search = trim($_GET['s'] ?? '');
    if($search) {
        $stmt = $conn->prepare("SELECT * FROM items WHERE name LIKE ? OR brand LIKE ? OR types LIKE ? ORDER BY items_id DESC");
        $like = '%'.$search.'%';
        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query("SELECT * FROM items ORDER BY items_id DESC");
    }
    $items = [];
    while($r = $result->fetch_assoc()) $items[] = $r;
} catch(Exception $e) { $items = []; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | E-FARM Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body style="margin:0;padding:0;">
<?php $activePage = 'products'; include 'admin_sidebar.php'; ?>

    <div class="admin-content">
        <div class="section-header">
            <h2 class="section-title">🌾 Product Catalog <span style="font-weight:400;font-size:14px;color:var(--color-neutral-400);">(<?php echo count($items); ?> total)</span></h2>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <form method="GET" style="display:flex;gap:6px;">
                    <input type="text" name="s" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products..." style="padding:8px 14px;border:1.5px solid rgba(0,0,0,0.1);border-radius:10px;font-size:13px;outline:none;font-family:inherit;background:rgba(255,255,255,0.9);" id="productSearch">
                    <button type="submit" class="btn btn-ghost btn-sm" style="border-radius:10px;">Search</button>
                    <?php if($search): ?><a href="view_item.php" class="btn btn-ghost btn-sm" style="border-radius:10px;">✕</a><?php endif; ?>
                </form>
                <a href="insert_item.php" class="btn btn-primary btn-sm" style="border-radius:10px;">+ Add Product</a>
            </div>
        </div>

        <?php if(isset($_SESSION['tmp'])): ?>
            <div style="background:#ECFDF5;color:#065F46;border:1px solid #6EE7B7;border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:14px;">
                ✅ <?php echo $_SESSION['tmp']; unset($_SESSION['tmp']); ?>
            </div>
        <?php endif; ?>

        <div class="admin-table-wrapper">
            <div style="overflow-x:auto;">
                <table class="admin-table" id="productsTable">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th style="text-align:center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(empty($items)): ?>
                        <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--color-neutral-400);">No products found. <a href="insert_item.php" style="color:var(--color-primary-600);">Add one?</a></td></tr>
                    <?php else: ?>
                        <?php foreach($items as $row):
                            $stock = intval($row['stock']);
                            $stockClass = $stock > 10 ? 'in-stock' : ($stock > 0 ? 'low-stock' : 'out-stock');
                            $stockLabel = $stock > 10 ? 'In Stock ('.$stock.')' : ($stock > 0 ? '⚠️ Low ('.$stock.')' : '❌ Out');
                        ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <img src="image/<?php echo htmlspecialchars($row['img']); ?>"
                                         style="width:48px;height:48px;border-radius:10px;object-fit:cover;flex-shrink:0;border:1px solid rgba(0,0,0,0.06);"
                                         onerror="this.outerHTML='<div style=\'width:48px;height:48px;border-radius:10px;background:rgba(16,185,129,0.08);display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;\'>📦</div>'">
                                    <div>
                                        <div style="font-weight:700;color:var(--color-neutral-900);font-size:14px;"><?php echo htmlspecialchars($row['name']); ?></div>
                                        <div style="font-size:12px;color:var(--color-neutral-400);margin-top:1px;"><?php echo htmlspecialchars($row['brand']); ?> · #<?php echo $row['items_id']; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="background:rgba(16,185,129,0.08);color:var(--color-primary-700);border-radius:999px;padding:3px 10px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;"><?php echo htmlspecialchars($row['types']); ?></span>
                            </td>
                            <td style="font-weight:800;color:#10B981;font-size:15px;">₹<?php echo number_format(floatval($row['price']),0); ?></td>
                            <td>
                                <span class="status-pill <?php echo $stockClass === 'in-stock' ? 's-5' : ($stockClass === 'low-stock' ? 's-3' : 's-0'); ?>"><?php echo $stockLabel; ?></span>
                            </td>
                            <td>
                                <div style="display:flex;gap:5px;justify-content:center;">
                                    <a href="item_individual.php?items_id=<?php echo $row['items_id']; ?>" class="act-btn act-btn-view" title="View">👁️</a>
                                    <a href="item_image.php?items_id=<?php echo $row['items_id']; ?>" class="act-btn act-btn-upload" title="Upload Image">🖼️</a>
                                    <a href="edit_item.php?items_id=<?php echo $row['items_id']; ?>" class="act-btn act-btn-edit" title="Edit">✏️</a>
                                    <a href="delete_item.php?items_id=<?php echo $row['items_id']; ?>" class="act-btn act-btn-delete" title="Delete"
                                       onclick="return confirm('Delete \'<?php echo addslashes($row['name']); ?>\'? This cannot be undone.')">🗑️</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    // Live filter
    document.getElementById('productSearch').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#productsTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
    </script>
</div></div>
</body>
</html>