<?php
session_start();
require_once __DIR__ . '/../config.php';

// Authentication check
if (!isset($_SESSION['usr'])) {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        try {
            $c = getDbConnection();
            $s = $c->prepare("SELECT * FROM admins WHERE username = ? AND is_active = 1");
            $s->bind_param("s", $_POST['username']);
            $s->execute();
            $res = $s->get_result();
            if ($admin = $res->fetch_assoc()) {
                if (password_verify($_POST['password'], $admin['password_hash'])) {
                    $_SESSION['usr'] = 'ADMIN';
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_name'] = $admin['fullname'];
                    $_SESSION['admin_role'] = $admin['role'];
                    $_SESSION['admin_avatar'] = $admin['avatar'];
                    
                    // Log Success
                    $log = $c->prepare("INSERT INTO admin_logs (admin_id, username, ip_address, user_agent, status) VALUES (?, ?, ?, ?, 'Success')");
                    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
                    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
                    $log->bind_param("isss", $admin['id'], $_POST['username'], $ip, $ua);
                    $log->execute();
                    
                    header('Location: admin_home.php'); 
                    exit();
                } else {
                    // Log Failure (Invalid Password)
                    $log = $c->prepare("INSERT INTO admin_logs (username, ip_address, user_agent, status) VALUES (?, ?, ?, 'Failed - Wrong Password')");
                    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
                    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
                    $log->bind_param("sss", $_POST['username'], $ip, $ua);
                    $log->execute();
                    $_SESSION['tmp'] = "Invalid Password!";
                    header('Location: login.php'); 
                    exit();
                }
            } else {
                // Log Failure (Account not found)
                $log = $c->prepare("INSERT INTO admin_logs (username, ip_address, user_agent, status) VALUES (?, ?, ?, 'Failed - Account Not Found')");
                $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
                $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
                $log->bind_param("sss", $_POST['username'], $ip, $ua);
                $log->execute();
                $_SESSION['tmp'] = "Account not found or disabled!";
                header('Location: login.php'); 
                exit();
            }
        } catch (Exception $e) {
            $_SESSION['tmp'] = "Error: " . $e->getMessage();
            header('Location: login.php'); 
            exit();
        }
    } else if (isset($_POST['CODE'])) {
        // Legacy fallback
        if ($_POST['CODE'] == ADMIN_ACCESS_CODE) {
            $_SESSION['usr'] = 'ADMIN';
            $_SESSION['admin_name'] = 'Super Admin';
            $_SESSION['admin_role'] = 'Administrator';
            header('Location: admin_home.php');
            exit();
        } else {
            $_SESSION['tmp'] = "Invalid Code!";
            header('Location: login.php'); 
            exit();
        }
    } else {
        header('Location: login.php');
        exit();
    }
}

// Stats fetching
$total_users = 0;
$total_products = 0;
$total_revenue = 0;
$total_orders = 0;
$recent_orders = [];

// Advanced Stats
$total_suppliers = 0;
$pending_suppliers = 0;
$monthly_sales_labels = [];
$monthly_sales_data = [];
$top_products_labels = [];
$top_products_data = [];

try {
    $conn = getDbConnection();
    // Refresh session if table exists
    if (isset($_SESSION['admin_id'])) {
        $refresh = $conn->prepare("SELECT fullname, role, avatar FROM admins WHERE id = ?");
        $refresh->bind_param("i", $_SESSION['admin_id']);
        $refresh->execute();
        if ($adm = $refresh->get_result()->fetch_assoc()) {
            $_SESSION['admin_name'] = $adm['fullname'];
            $_SESSION['admin_role'] = $adm['role'];
            $_SESSION['admin_avatar'] = $adm['avatar'];
        }
    }
    
    // Quick stats
    $total_users_res = $conn->query("SELECT COUNT(*) as c FROM users");
    $total_users = $total_users_res ? $total_users_res->fetch_assoc()['c'] : 0;
    
    $total_products_res = $conn->query("SELECT COUNT(*) as c FROM items");
    $total_products = $total_products_res ? $total_products_res->fetch_assoc()['c'] : 0;
    
    $total_sales_res = $conn->query("SELECT COUNT(*) as c, SUM(total) as rev FROM sales");
    if ($total_sales_res && $row = $total_sales_res->fetch_assoc()) {
        $total_orders = $row['c'] ?? 0;
        $total_revenue = $row['rev'] ?? 0;
    }

    // Suppliers
    $supp_res = $conn->query("SELECT COUNT(*) as c FROM supplier WHERE status != -1");
    $total_suppliers = $supp_res ? $supp_res->fetch_assoc()['c'] : 0;
    $pend_res = $conn->query("SELECT COUNT(*) as c FROM supplier WHERE status = 0");
    $pending_suppliers = $pend_res ? $pend_res->fetch_assoc()['c'] : 0;

    // Monthly Graph
    $monthly_res = $conn->query("
        SELECT DATE_FORMAT(date, '%b %Y') as m, SUM(total) as rev 
        FROM sales 
        GROUP BY DATE_FORMAT(date, '%Y-%m') 
        ORDER BY DATE_FORMAT(date, '%Y-%m') ASC LIMIT 6
    ");
    if ($monthly_res) {
        while ($r = $monthly_res->fetch_assoc()) {
            $monthly_sales_labels[] = $r['m'];
            $monthly_sales_data[] = $r['rev'];
        }
    }

    // Top Products Graph
    $top_res = $conn->query("
        SELECT i.name, SUM(s.qty) as volume 
        FROM sales s 
        JOIN items i ON s.items_id = i.items_id 
        GROUP BY s.items_id 
        ORDER BY volume DESC LIMIT 5
    ");
    if ($top_res) {
        while ($r = $top_res->fetch_assoc()) {
            // Trim long names for small charts
            $shortName = strlen($r['name']) > 15 ? substr($r['name'], 0, 15) . '...' : $r['name'];
            $top_products_labels[] = $shortName;
            $top_products_data[] = $r['volume'];
        }
    }
    
    // Recent orders
    $orders_res = $conn->query("
        SELECT s.sales_id, s.total, s.date, s.status, u.firstname, u.lastname, i.name as item_name
        FROM sales s
        LEFT JOIN users u ON s.users_id = u.users_id
        LEFT JOIN items i ON s.items_id = i.items_id
        ORDER BY s.date DESC LIMIT 5
    ");
    if ($orders_res) {
        while ($r = $orders_res->fetch_assoc()) {
            $recent_orders[] = $r;
        }
    }
} catch (Exception $e) {
    // Silent fail
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | E-FARM Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .grid-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .chart-box {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        }
        [data-theme="dark"] .chart-box {
            background: rgba(0,0,0,0.35);
            border-color: rgba(255,255,255,0.05);
        }
        @media(max-width: 768px) {
            .charts-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body style="margin:0;padding:0;">
<?php $activePage = 'dashboard'; include 'admin_sidebar.php'; ?>

    <div class="admin-content">
        <div class="section-header">
            <h2 class="section-title">📊 Admin Dashboard</h2>
            <div style="font-size:14px;color:var(--color-neutral-500);font-weight:600;">
                Today is <?php echo date('l, M j, Y'); ?>
            </div>
        </div>

        <div class="grid-cards">
            <!-- Revenue -->
            <div class="metric-card">
                <div class="metric-icon" style="background:rgba(16,185,129,0.1);color:#10B981;">💰</div>
                <div>
                    <div class="metric-label">Total Revenue</div>
                    <div class="metric-value">₹<?php echo number_format($total_revenue); ?></div>
                </div>
            </div>

            <!-- Orders -->
            <div class="metric-card">
                <div class="metric-icon" style="background:rgba(59,130,246,0.1);color:#3B82F6;">📦</div>
                <div>
                    <div class="metric-label">Total Orders</div>
                    <div class="metric-value"><?php echo number_format($total_orders); ?></div>
                </div>
            </div>

            <!-- Products -->
            <div class="metric-card">
                <div class="metric-icon" style="background:rgba(139,92,246,0.1);color:#8B5CF6;">🌾</div>
                <div>
                    <div class="metric-label">Total Products</div>
                    <div class="metric-value"><?php echo number_format($total_products); ?></div>
                </div>
            </div>

            <!-- Users -->
            <div class="metric-card">
                <div class="metric-icon" style="background:rgba(245,158,11,0.1);color:#F59E0B;">👥</div>
                <div>
                    <div class="metric-label">Registered Users</div>
                    <div class="metric-value"><?php echo number_format($total_users); ?></div>
                </div>
            </div>

            <!-- Suppliers -->
            <div class="metric-card">
                <div class="metric-icon" style="background:rgba(236,72,153,0.1);color:#EC4899;">👨‍🌾</div>
                <div>
                    <div class="metric-label">Suppliers</div>
                    <div class="metric-value"><?php echo number_format($total_suppliers); ?></div>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="metric-card">
                <div class="metric-icon" style="background:rgba(239,68,68,0.1);color:#EF4444;">⏳</div>
                <div>
                    <div class="metric-label">Pending Approval</div>
                    <div class="metric-value" style="color:#EF4444;"><?php echo number_format($pending_suppliers); ?></div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="charts-container">
            <div class="chart-box">
                <h3 style="margin-top:0;font-size:16px;font-weight:800;color:var(--color-neutral-800);">Revenue Over Time</h3>
                <div style="position: relative; height: 250px; width: 100%;">
                    <canvas id="revChart"></canvas>
                </div>
            </div>
            <div class="chart-box">
                <h3 style="margin-top:0;font-size:16px;font-weight:800;color:var(--color-neutral-800);">Top Selling Products (Units)</h3>
                <div style="position: relative; height: 250px; width: 100%;">
                    <canvas id="topProdChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Orders Table -->
        <div class="admin-table-wrapper" id="orders">
            <div style="padding:20px;border-bottom:1px solid rgba(0,0,0,0.05);display:flex;justify-content:space-between;align-items:center;">
                <h3 style="margin:0;font-size:16px;font-weight:800;color:var(--color-neutral-800);">Recent Orders</h3>
            </div>
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Date</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_orders)): ?>
                            <tr><td colspan="5" style="text-align:center;padding:30px;color:var(--color-neutral-400);">No orders found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recent_orders as $o): ?>
                                <tr>
                                    <td><span style="font-weight:700;color:var(--color-primary-600);">#<?php echo $o['sales_id']; ?></span></td>
                                    <td>
                                        <div style="font-weight:600;color:var(--color-neutral-800);"><?php echo htmlspecialchars($o['firstname'] . ' ' . $o['lastname']); ?></div>
                                    </td>
                                    <td><div style="font-weight:500;color:var(--color-neutral-600);"><?php echo htmlspecialchars($o['item_name']); ?></div></td>
                                    <td>
                                        <div style="font-size:13px;color:var(--color-neutral-500);"><?php echo date('M d, Y H:i', strtotime($o['date'])); ?></div>
                                    </td>
                                    <td><div style="font-weight:700;color:#10B981;">₹<?php echo number_format($o['total']); ?></div></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div></div>

<!-- Chart Graphics Initialization -->
<script>
    // Safe JSON rendering
    const revLabels = <?php echo json_encode($monthly_sales_labels); ?>;
    const revData = <?php echo json_encode($monthly_sales_data); ?>;
    const prodLabels = <?php echo json_encode($top_products_labels); ?>;
    const prodData = <?php echo json_encode($top_products_data); ?>;

    // Theming helper
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const textColor = isDark ? '#D4D4D8' : '#3F3F46';
    const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';

    // 1. Revenue Line Chart
    const ctx1 = document.getElementById('revChart');
    if (ctx1 && revLabels.length > 0) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: revLabels,
                datasets: [{
                    label: 'Revenue (₹)',
                    data: revData,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16,185,129,0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#10B981',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: textColor } },
                    y: { grid: { color: gridColor }, ticks: { color: textColor } }
                }
            }
        });
    } else if (ctx1) {
        ctx1.insertAdjacentHTML('afterend', '<p style="color:var(--color-neutral-400);font-size:13px;text-align:center;padding:40px 0;">No enough sales data for chart.</p>');
        ctx1.style.display = 'none';
    }

    // 2. Top Products Bar Chart
    const ctx2 = document.getElementById('topProdChart');
    if (ctx2 && prodLabels.length > 0) {
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: prodLabels,
                datasets: [{
                    label: 'Units Sold',
                    data: prodData,
                    backgroundColor: [
                        'rgba(59,130,246,0.8)',
                        'rgba(139,92,246,0.8)',
                        'rgba(236,72,153,0.8)',
                        'rgba(245,158,11,0.8)',
                        'rgba(16,185,129,0.8)'
                    ],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: textColor } },
                    y: { grid: { color: gridColor }, ticks: { color: textColor } }
                }
            }
        });
    } else if (ctx2) {
        ctx2.insertAdjacentHTML('afterend', '<p style="color:var(--color-neutral-400);font-size:13px;text-align:center;padding:40px 0;">No product data available.</p>');
        ctx2.style.display = 'none';
    }
</script>
</body>
</html>