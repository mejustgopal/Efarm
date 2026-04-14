<?php
session_start();
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['usr'])) {
    header('Location: login.php');
    exit();
}

$items_id = intval($_GET['items_id'] ?? 0);
$item     = null;
$error    = '';

if ($items_id > 0) {
    try {
        $conn = getDbConnection();
        $stmt = $conn->prepare("SELECT * FROM items WHERE items_id = ?");
        $stmt->bind_param("i", $items_id);
        $stmt->execute();
        $item = $stmt->get_result()->fetch_assoc();
        if (!$item) $error = "Product not found.";
    } catch (Exception $e) {
        $error = "Database error: " . $e->getMessage();
    }
} else {
    $error = "No product ID provided.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | E-FARM Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
    <style>
        .form-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 32px;
            max-width: 680px;
            margin: 0 auto;
            box-shadow: 0 8px 32px rgba(0,0,0,0.04);
        }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }
        .field-label {
            font-weight: 700;
            font-size: 12px;
            color: var(--color-neutral-500);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 6px;
        }
        .field-input {
            width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1.5px solid rgba(0,0,0,0.09);
            font-size: 14px;
            font-family: inherit;
            background: rgba(255,255,255,0.8);
            color: var(--color-neutral-900);
            outline: none;
            transition: border-color 0.15s;
            box-sizing: border-box;
        }
        .field-input:focus { border-color: #10B981; }
        [data-theme="dark"] .field-input { background: rgba(255,255,255,0.05); color: white; border-color: rgba(255,255,255,0.1); }
        .field-input[readonly] { background: rgba(0,0,0,0.04); cursor: not-allowed; }
        .id-badge {
            display: inline-block;
            background: rgba(16,185,129,0.1);
            color: #065f46;
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 24px;
        }
    </style>
</head>
<body style="margin:0;padding:0;">
<?php $activePage = 'products'; include 'admin_sidebar.php'; ?>

    <div class="admin-content">
        <div class="section-header">
            <h2 class="section-title">✏️ Edit Product</h2>
            <a href="view_item.php" class="btn btn-ghost btn-sm" style="border-radius:10px;">← Back to Catalog</a>
        </div>

        <?php if ($error): ?>
            <div style="background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;border-radius:12px;padding:14px 18px;margin-bottom:16px;">
                ❌ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php elseif ($item): ?>

        <div class="form-card">
            <div class="id-badge">📦 Product #<?php echo $item['items_id']; ?> — <?php echo htmlspecialchars($item['name']); ?></div>

            <form method="post" action="edit_item_connection.php">
                <input type="hidden" name="items_id" value="<?php echo $item['items_id']; ?>">

                <div class="form-group" style="margin-bottom:18px;">
                    <label class="field-label">Product Name</label>
                    <input type="text" name="name" class="field-input"
                           value="<?php echo htmlspecialchars($item['name']); ?>"
                           required pattern="[a-zA-Z0-9 ]+" autofocus>
                </div>

                <div class="form-grid" style="margin-bottom:18px;">
                    <div class="form-group">
                        <label class="field-label">Brand</label>
                        <input type="text" name="brand" class="field-input"
                               value="<?php echo htmlspecialchars($item['brand']); ?>"
                               required>
                    </div>
                    <div class="form-group">
                        <label class="field-label">Category</label>
                        <input list="types_list" name="types" class="field-input"
                               value="<?php echo htmlspecialchars($item['types']); ?>"
                               required pattern="[A-Z]+" title="UPPERCASE letters only">
                        <datalist id="types_list">
                            <option value="FERTILIZER">
                            <option value="HERBICIDE">
                            <option value="INSECTICIDES">
                            <option value="PESTICIDES">
                            <option value="SPICES">
                            <option value="VEGETABLE">
                            <option value="FRUIT">
                            <option value="WAGON">
                            <option value="TOOLS">
                            <option value="MOTOR">
                            <option value="EARTHMOVER">
                            <option value="TRACTOR">
                            <option value="HARVESTER">
                            <option value="SPRAYER">
                            <option value="OTHER">
                        </datalist>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:18px;">
                    <label class="field-label">Description</label>
                    <textarea name="description" class="field-input"
                              style="min-height:90px;resize:vertical;" required><?php echo htmlspecialchars($item['description']); ?></textarea>
                </div>

                <div class="form-grid" style="margin-bottom:24px;">
                    <div class="form-group">
                        <label class="field-label">Price (₹)</label>
                        <input type="number" name="price" class="field-input"
                               value="<?php echo htmlspecialchars($item['price']); ?>"
                               min="1" required>
                    </div>
                    <div class="form-group">
                        <label class="field-label">Stock Quantity</label>
                        <input type="number" name="stock" class="field-input"
                               value="<?php echo htmlspecialchars($item['stock']); ?>"
                               min="0" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary"
                        style="width:100%;padding:14px;border-radius:12px;border:none;font-weight:800;font-size:15px;cursor:pointer;box-shadow:0 4px 12px rgba(16,185,129,0.2);">
                    💾 Save Changes
                </button>
            </form>
        </div>

        <?php endif; ?>
    </div>
</div></div>
</body>
</html>
