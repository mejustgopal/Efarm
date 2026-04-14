<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['usr'])) {
    header('Location:login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | E-FARM Admin</title>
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
<?php $activePage = 'add-product'; include 'admin_sidebar.php'; ?>

    <div class="admin-content">
        <div class="section-header">
            <h2 class="section-title">➕ Add New Product</h2>
            <a href="view_item.php" class="btn btn-ghost btn-sm" style="border-radius:10px;">Back to Catalog</a>
        </div>

        <div class="form-card">
            <form method="post" action="insert_item_connection.php">
                <div class="form-group">
                    <label for="name" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Product Name</label>
                    <input type="text" id="name" name="name" class="form-input" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%;" required pattern="[a-zA-Z0-9 ]+" autofocus>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="brand" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Brand</label>
                        <input type="text" id="brand" name="brand" class="form-input" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%;" required pattern="[a-zA-z ]+" title="Letters only">
                    </div>

                    <div class="form-group">
                        <label for="types" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Category</label>
                        <input list="types_list" id="types" name="types" class="form-input" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%;" placeholder="Select category" required pattern="[A-Z]+" title="UPPERCASE letters only">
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

                <div class="form-group">
                    <label for="description" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Description</label>
                    <textarea id="description" name="description" class="form-textarea" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%; min-height:100px;" required></textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="price" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Price (₹)</label>
                        <input type="number" id="price" name="price" class="form-input" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%;" min="1" required>
                    </div>

                    <div class="form-group">
                        <label for="stock" class="form-label" style="font-weight:700; color:var(--color-neutral-600); font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">Initial Stock</label>
                        <input type="number" id="stock" name="stock" class="form-input" style="padding:12px 16px; border-radius:12px; border:1.5px solid rgba(0,0,0,0.1); width:100%;" min="1" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:14px; border-radius:12px; border:none; font-weight:800; font-size:15px; cursor:pointer; margin-top:20px; box-shadow:0 4px 12px rgba(16,185,129,0.2);">
                    Add Product to Catalog
                </button>
            </form>
        </div>
    </div>
</div></div>
</body>
</html>
