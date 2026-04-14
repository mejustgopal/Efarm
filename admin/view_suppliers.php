<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['usr'])) {
    header('Location:login.php');
    exit();
}

try {
    $conn = getDbConnection();
    $search = trim($_POST['search'] ?? '');
    
    // Status Filter: all, pending (0), active (1), rejected (-1)
    $status_filter = $_GET['status'] ?? 'all';
    
    $query = "SELECT * FROM supplier WHERE 1=1";
    $params = [];
    $types = '';

    if ($status_filter !== 'all') {
        $query .= " AND status = ?";
        $params[] = (int)$status_filter;
        $types .= 'i';
    }

    if($search) {
        $query .= " AND (name LIKE ? OR email LIKE ? OR mobile LIKE ? OR aadhar LIKE ?)";
        $like = "%$search%";
        array_push($params, $like, $like, $like, $like);
        $types .= 'ssss';
    }
    
    $query .= " ORDER BY supplier_id DESC";

    if (!empty($params)) {
        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query($query);
    }

    $suppliers = [];
    while($r = $result->fetch_assoc()) {
        $suppliers[] = $r;
    }
} catch(Exception $e) { 
    $suppliers = []; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Farmers/Suppliers | E-FARM Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
    <style>
        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .filter-tab {
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            color: var(--color-neutral-600);
            background: rgba(0,0,0,0.05);
            transition: all 0.2s;
        }
        .filter-tab:hover {
            background: rgba(0,0,0,0.1);
        }
        .filter-tab.active {
            background: var(--color-primary-600);
            color: white;
        }
        [data-theme="dark"] .filter-tab {
            background: rgba(255,255,255,0.05);
            color: var(--color-neutral-300);
        }
        [data-theme="dark"] .filter-tab.active {
            background: var(--color-primary-500);
            color: white;
        }
        
        .badge-pending { background: #FEF3C7; color: #92400E; }
        .badge-active { background: #D1FAE5; color: #065F46; }
        .badge-rejected { background: #FEE2E2; color: #991B1B; }
    </style>
</head>
<body style="margin:0;padding:0;">
<?php $activePage = 'suppliers'; include 'admin_sidebar.php'; ?>

    <div class="admin-content">
        <div class="section-header">
            <h2 class="section-title">👨‍🌾 Farmer / Supplier Registrations <span style="font-weight:400;font-size:14px;color:var(--color-neutral-400);">(<?php echo count($suppliers); ?> total)</span></h2>
            <div style="display:flex;gap:8px;align-items:center;">
                <form method="POST" action="view_suppliers.php?status=<?php echo htmlspecialchars($status_filter); ?>" style="display:flex;gap:6px;">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search name/email/aadhar..." style="padding:8px 14px;border:1.5px solid rgba(0,0,0,0.1);border-radius:10px;font-size:13px;outline:none;font-family:inherit;background:rgba(255,255,255,0.9);width:220px;">
                    <button type="submit" class="btn btn-primary btn-sm" style="border-radius:10px;">Search</button>
                    <?php if($search): ?><a href="view_suppliers.php?status=<?php echo htmlspecialchars($status_filter); ?>" class="btn btn-ghost btn-sm" style="border-radius:10px;">✕</a><?php endif; ?>
                </form>
            </div>
        </div>

        <div class="filter-tabs">
            <a href="view_suppliers.php?status=all" class="filter-tab <?php echo $status_filter === 'all' ? 'active' : ''; ?>">All Status</a>
            <a href="view_suppliers.php?status=0" class="filter-tab <?php echo $status_filter === '0' ? 'active' : ''; ?>">Pending (0)</a>
            <a href="view_suppliers.php?status=1" class="filter-tab <?php echo $status_filter === '1' ? 'active' : ''; ?>">Active (1)</a>
            <a href="view_suppliers.php?status=-1" class="filter-tab <?php echo $status_filter === '-1' ? 'active' : ''; ?>">Rejected (-1)</a>
        </div>

        <?php
        if (isset($_SESSION['tmp_admin_msg'])) {
            $msg = $_SESSION['tmp_admin_msg'];
            echo "<div style='padding: 12px 20px; background: #ECFDF5; color: #065F46; border: 1px solid #6EE7B7; border-radius: 12px; margin-bottom: 20px; font-size: 14px;'>{$msg}</div>";
            unset($_SESSION['tmp_admin_msg']);
        }
        if (isset($_SESSION['tmp_admin_err'])) {
            $msg = $_SESSION['tmp_admin_err'];
            echo "<div style='padding: 12px 20px; background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; border-radius: 12px; margin-bottom: 20px; font-size: 14px;'>{$msg}</div>";
            unset($_SESSION['tmp_admin_err']);
        }
        ?>

        <div class="admin-table-wrapper">
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name / Company</th>
                            <th>Contact Info</th>
                            <th>Address & Region</th>
                            <th>Aadhar No.</th>
                            <th>Status</th>
                            <th style="text-align:center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(empty($suppliers)): ?>
                        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--color-neutral-400);">No suppliers found matching criteria.</td></tr>
                    <?php else: ?>
                        <?php foreach($suppliers as $row): ?>
                        <tr>
                            <td><span style="font-weight:700; color:var(--color-primary-600);">#<?php echo $row['supplier_id']; ?></span></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#6EE7B7,#10B981);color:#064E3B;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;">
                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                    </div>
                                    <div style="font-weight:700;color:var(--color-neutral-900);"><?php echo htmlspecialchars($row['name']); ?></div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:13px;color:var(--color-neutral-700);"><?php echo htmlspecialchars($row['email']); ?></div>
                                <div style="font-size:11px;color:var(--color-neutral-500);">📞 <?php echo htmlspecialchars($row['mobile']); ?></div>
                            </td>
                            <td>
                                <div style="font-size:12px;color:var(--color-neutral-700);max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?php echo htmlspecialchars($row['address']); ?>"><?php echo htmlspecialchars($row['address']); ?></div>
                                <div style="font-size:11px;color:var(--color-neutral-500);"><?php echo htmlspecialchars($row['district'] . ', ' . $row['state']); ?></div>
                            </td>
                            <td>
                                <span style="font-family:monospace;font-size:12px;color:var(--color-neutral-600);"><?php echo htmlspecialchars($row['aadhar']); ?></span>
                            </td>
                            <td>
                                <?php 
                                    $st = (int)$row['status'];
                                    if ($st === 0) {
                                        echo '<span class="status-pill badge-pending">Pending</span>';
                                    } elseif ($st === 1) {
                                        echo '<span class="status-pill badge-active">Active</span>';
                                    } else {
                                        echo '<span class="status-pill badge-rejected">Rejected</span>';
                                    }
                                ?>
                            </td>
                            <td>
                                <div style="display:flex;gap:5px;justify-content:center;">
                                    <?php if($st === 0): ?>
                                        <a href="approve_farmer.php?action=approve&id=<?php echo $row['supplier_id']; ?>" class="act-btn" style="border-color:#10B981; color:#059669; background:#ECFDF5;" title="Approve Registration" onclick="return confirm('Approve this farmer registration?')">✅</a>
                                        <a href="approve_farmer.php?action=reject&id=<?php echo $row['supplier_id']; ?>" class="act-btn" style="border-color:#EF4444; color:#B91C1C; background:#FEF2F2;" title="Reject Registration" onclick="return confirm('Reject this farmer registration?')">❌</a>
                                    <?php elseif($st === 1): ?>
                                        <a href="approve_farmer.php?action=reject&id=<?php echo $row['supplier_id']; ?>" class="act-btn" style="border-color:#EF4444; color:#B91C1C; background:#FEF2F2;" title="Revoke & Reject" onclick="return confirm('Revoke approval for this farmer?')">❌</a>
                                    <?php else: ?>
                                        <a href="approve_farmer.php?action=approve&id=<?php echo $row['supplier_id']; ?>" class="act-btn" style="border-color:#10B981; color:#059669; background:#ECFDF5;" title="Re-Approve" onclick="return confirm('Re-approve this rejected farmer?')">✅</a>
                                    <?php endif; ?>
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
</div></div>
</body>
</html>
