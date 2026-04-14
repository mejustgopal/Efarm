<?php
// Admin Sidebar Include
// Usage: $activePage = 'dashboard'; include 'admin_sidebar.php';
$activePage = $activePage ?? '';
?>
<!-- Admin Shell -->
<style>
    /* ── Admin Layout ── */
    .admin-shell {
        display: flex;
        min-height: 100vh;
    }
    /* ── Sidebar ── */
    .admin-sidebar {
        width: 240px;
        flex-shrink: 0;
        background: linear-gradient(170deg, #0f2517 0%, #0a3d20 60%, #064e3b 100%);
        color: white;
        display: flex;
        flex-direction: column;
        position: sticky;
        top: 0;
        height: 100vh;
        z-index: 100;
        overflow-y: auto;
    }
    .sidebar-brand {
        padding: 28px 24px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .sidebar-brand-logo {
        font-size: 1.5rem;
        font-weight: 900;
        color: #6EE7B7;
        letter-spacing: -0.5px;
        text-decoration: none;
        display: block;
    }
    .sidebar-brand-sub {
        font-size: 11px;
        color: rgba(255,255,255,0.35);
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-top: 3px;
    }
    .sidebar-nav { padding: 16px 12px; flex: 1; }
    .sidebar-section-label {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: rgba(255,255,255,0.25);
        font-weight: 700;
        padding: 0 12px;
        margin-bottom: 6px;
        margin-top: 16px;
    }
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        color: rgba(255,255,255,0.6);
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.18s;
        margin-bottom: 2px;
    }
    .sidebar-link:hover {
        background: rgba(255,255,255,0.07);
        color: white;
    }
    .sidebar-link.active {
        background: rgba(110, 231, 183, 0.15);
        color: #6EE7B7;
        font-weight: 700;
    }
    .sidebar-link .icon { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }
    .sidebar-footer {
        padding: 16px 12px;
        border-top: 1px solid rgba(255,255,255,0.06);
    }
    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        border-radius: 10px;
        background: rgba(255,255,255,0.04);
        margin-bottom: 8px;
    }
    .sidebar-user-avatar {
        width: 32px; height: 32px; border-radius: 50%;
        background: linear-gradient(135deg, #10B981, #047857);
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 13px; color: white; flex-shrink: 0;
    }
    .sidebar-user-name { font-size: 13px; color: rgba(255,255,255,0.8); font-weight: 600; }
    .sidebar-user-role { font-size: 11px; color: rgba(255,255,255,0.35); }

    /* ── Main content ── */
    .admin-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
        background: linear-gradient(135deg, hsl(100,10%,97%) 0%, hsl(15,10%,97%) 100%);
        background-attachment: fixed;
        min-height: 100vh;
    }
    [data-theme="dark"] .admin-main {
        background: linear-gradient(135deg, hsl(100,10%,10%) 0%, hsl(15,10%,8%) 100%);
    }

    /* ── Topbar ── */
    .admin-topbar {
        background: rgba(255,255,255,0.8);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid rgba(0,0,0,0.06);
        padding: 12px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        position: sticky;
        top: 0;
        z-index: 50;
    }
    [data-theme="dark"] .admin-topbar {
        background: rgba(0,0,0,0.4);
        border-bottom-color: rgba(255,255,255,0.05);
    }
    .topbar-page-title {
        font-size: 1rem;
        font-weight: 800;
        color: var(--color-neutral-800);
        letter-spacing: -0.3px;
    }
    .topbar-actions { display: flex; align-items: center; gap: 10px; }
    .topbar-search {
        display: flex;
        align-items: center;
        background: rgba(0,0,0,0.04);
        border: 1.5px solid rgba(0,0,0,0.08);
        border-radius: 10px;
        padding: 6px 12px;
        gap: 8px;
    }
    [data-theme="dark"] .topbar-search {
        background: rgba(255,255,255,0.04);
        border-color: rgba(255,255,255,0.07);
    }
    .topbar-search input {
        border: none; background: transparent; outline: none;
        font-size: 13px; font-family: inherit; color: inherit; width: 180px;
    }

    /* ── Content area ── */
    .admin-content { padding: 24px 28px; flex: 1; }

    /* ── Admin Table ── */
    .admin-table-wrapper {
        background: rgba(255,255,255,0.85);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.4);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }
    [data-theme="dark"] .admin-table-wrapper {
        background: rgba(0,0,0,0.35);
        border-color: rgba(255,255,255,0.07);
    }
    .admin-table { width: 100%; border-collapse: collapse; }
    .admin-table thead { background: rgba(0,0,0,0.02); }
    [data-theme="dark"] .admin-table thead { background: rgba(255,255,255,0.02); }
    .admin-table th {
        padding: 12px 16px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--color-neutral-500);
        font-weight: 700;
        border-bottom: 1px solid rgba(0,0,0,0.06);
    }
    [data-theme="dark"] .admin-table th { border-bottom-color: rgba(255,255,255,0.05); }
    .admin-table td {
        padding: 13px 16px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        font-size: 14px;
        color: var(--color-neutral-700);
        vertical-align: middle;
    }
    [data-theme="dark"] .admin-table td { border-bottom-color: rgba(255,255,255,0.04); color: var(--color-neutral-300); }
    .admin-table tbody tr { transition: background 0.15s; }
    .admin-table tbody tr:hover { background: rgba(16,185,129,0.03); }
    [data-theme="dark"] .admin-table tbody tr:hover { background: rgba(110,231,183,0.04); }
    .admin-table tbody tr:last-child td { border-bottom: none; }

    /* ── Status Badges ── */
    .status-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .s-0 { background: #FEF3C7; color: #92400E; }
    .s-1 { background: #DBEAFE; color: #1D4ED8; }
    .s-2 { background: #EDE9FE; color: #6D28D9; }
    .s-3 { background: #FEF3C7; color: #B45309; }
    .s-4 { background: #CFFAFE; color: #0E7490; }
    .s-5 { background: #D1FAE5; color: #065F46; }

    /* ── Action Buttons ── */
    .act-btn {
        display: inline-flex; align-items: center; justify-content: center;
        width: 30px; height: 30px; border-radius: 8px;
        border: 1.5px solid rgba(0,0,0,0.1); background: white;
        color: var(--color-neutral-600); font-size: 14px;
        text-decoration: none; cursor: pointer;
        transition: all 0.15s;
    }
    .act-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-sm); }
    .act-btn-edit:hover { border-color: #3B82F6; background: #EFF6FF; color: #1D4ED8; }
    .act-btn-delete:hover { border-color: #EF4444; background: #FEF2F2; color: #B91C1C; }
    .act-btn-view:hover { border-color: #8B5CF6; background: #F5F3FF; color: #6D28D9; }
    .act-btn-upload:hover { border-color: #F59E0B; background: #FFFBEB; color: #B45309; }
    [data-theme="dark"] .act-btn { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: var(--color-neutral-300); }

    /* ── Section Header ── */
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .section-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--color-neutral-900);
        margin: 0;
    }

    /* ── Metric Card ── */
    .metric-card {
        background: rgba(255,255,255,0.85);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.4);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.2s;
    }
    .metric-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
    [data-theme="dark"] .metric-card { background: rgba(0,0,0,0.35); border-color: rgba(255,255,255,0.05); }
    .metric-icon {
        width: 50px; height: 50px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; flex-shrink: 0;
    }
    .metric-label { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--color-neutral-500); font-weight: 600; margin-bottom: 4px; }
    .metric-value { font-size: 1.7rem; font-weight: 900; color: var(--color-neutral-900); letter-spacing: -1px; line-height: 1; }
    [data-theme="dark"] .metric-value { color: white; }
    .metric-change { font-size: 12px; margin-top: 4px; font-weight: 600; }

    @media(max-width: 768px) {
        .admin-sidebar { display: none; }
        .admin-content { padding: 16px; }
    }
</style>

<div class="admin-shell">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <a href="admin_home.php" class="sidebar-brand-logo">⚡ E-FARM</a>
            <div class="sidebar-brand-sub">Admin Panel</div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Overview</div>
            <a href="admin_home.php" class="sidebar-link <?php echo $activePage==='dashboard'?'active':''; ?>">
                <span class="icon">📊</span> Dashboard
            </a>

            <div class="sidebar-section-label">Catalog</div>
            <a href="view_item.php" class="sidebar-link <?php echo $activePage==='products'?'active':''; ?>">
                <span class="icon">🌾</span> Products
            </a>
            <a href="insert_item.php" class="sidebar-link <?php echo $activePage==='add-product'?'active':''; ?>">
                <span class="icon">➕</span> Add Product
            </a>

            <div class="sidebar-section-label">People</div>
            <a href="view_user.php" class="sidebar-link <?php echo $activePage==='users'?'active':''; ?>">
                <span class="icon">👥</span> Users
            </a>
            <a href="insert_user.php" class="sidebar-link <?php echo $activePage==='add-user'?'active':''; ?>">
                <span class="icon">👤</span> Add User
            </a>
            <a href="view_suppliers.php" class="sidebar-link <?php echo $activePage==='suppliers'?'active':''; ?>">
                <span class="icon">👨‍🌾</span> Suppliers
            </a>

            <div class="sidebar-section-label">Orders</div>
            <a href="admin_home.php#orders" class="sidebar-link <?php echo $activePage==='orders'?'active':''; ?>">
                <span class="icon">📦</span> All Orders
            </a>

            <div class="sidebar-section-label">Account</div>
            <a href="admin_profile.php" class="sidebar-link <?php echo $activePage==='profile'?'active':''; ?>">
                <span class="icon">⚙️</span> Profile Settings
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="admin_profile.php" class="sidebar-user" style="text-decoration:none; display:flex;">
                <div class="sidebar-user-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)); ?>
                </div>
                <div>
                    <div class="sidebar-user-name"><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></div>
                    <div class="sidebar-user-role"><?php echo htmlspecialchars($_SESSION['admin_role'] ?? 'Super Admin'); ?></div>
                </div>
            </a>
            <a href="a_logout.php" class="sidebar-link" style="color: rgba(239,68,68,0.7);">
                <span class="icon">🚪</span> Logout
            </a>
        </div>
    </aside>

    <!-- Main -->
    <div class="admin-main">
        <!-- Topbar -->
        <div class="admin-topbar">
            <div class="topbar-page-title">
                <?php
                $titles = [
                    'dashboard' => '📊 Dashboard',
                    'products'  => '🌾 Products',
                    'add-product' => '➕ Add Product',
                    'users'     => '👥 Users',
                    'add-user'  => '👤 Add User',
                    'suppliers' => '👨‍🌾 Suppliers',
                    'orders'    => '📦 Orders',
                ];
                echo $titles[$activePage] ?? 'Admin Panel';
                ?>
            </div>
            <div class="topbar-actions">
                <div class="topbar-search">
                    <span>🔍</span>
                    <input type="text" placeholder="Quick search..." id="adminQuickSearch">
                </div>
                <button class="btn btn-ghost btn-sm theme-toggle-btn" aria-label="Toggle Theme" style="border:none; font-size:16px;">
                    <span class="icon-sun">☀️</span>
                    <span class="icon-moon">🌙</span>
                </button>
            </div>
        </div>
        <!-- Content starts below -->
