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
    if($search) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE firstname LIKE ? OR lastname LIKE ? OR email LIKE ? OR mobile LIKE ?");
        $like = "%$search%";
        $stmt->bind_param("ssss", $like, $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query("SELECT * FROM users ORDER BY users_id DESC");
    }
    $users = [];
    while($r = $result->fetch_assoc()) $users[] = $r;
} catch(Exception $e) { $users = []; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | E-FARM Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body style="margin:0;padding:0;">
<?php $activePage = 'users'; include 'admin_sidebar.php'; ?>

    <div class="admin-content">
        <div class="section-header">
            <h2 class="section-title">👥 User Management <span style="font-weight:400;font-size:14px;color:var(--color-neutral-400);">(<?php echo count($users); ?> total)</span></h2>
            <div style="display:flex;gap:8px;align-items:center;">
                <form method="POST" style="display:flex;gap:6px;">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search users..." style="padding:8px 14px;border:1.5px solid rgba(0,0,0,0.1);border-radius:10px;font-size:13px;outline:none;font-family:inherit;background:rgba(255,255,255,0.9);">
                    <button type="submit" class="btn btn-ghost btn-sm" style="border-radius:10px;">Search</button>
                    <?php if($search): ?><a href="view_user.php" class="btn btn-ghost btn-sm" style="border-radius:10px;">✕</a><?php endif; ?>
                </form>
                <a href="insert_user.php" class="btn btn-primary btn-sm" style="border-radius:10px;">+ Add User</a>
            </div>
        </div>

        <div class="admin-table-wrapper">
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Contact Info</th>
                            <th>Address</th>
                            <th style="text-align:center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(empty($users)): ?>
                        <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--color-neutral-400);">No users found.</td></tr>
                    <?php else: ?>
                        <?php foreach($users as $row): ?>
                        <tr>
                            <td><span style="font-weight:700; color:var(--color-primary-600);">#<?php echo $row['users_id']; ?></span></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#6EE7B7,#10B981);color:#064E3B;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;">
                                        <?php echo strtoupper(substr($row['firstname'], 0, 1)); ?>
                                    </div>
                                    <div style="font-weight:700;color:var(--color-neutral-900);"><?php echo htmlspecialchars($row['firstname'] . ' ' . $row['lastname']); ?></div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:13px;color:var(--color-neutral-700);"><?php echo htmlspecialchars($row['email']); ?></div>
                                <div style="font-size:11px;color:var(--color-neutral-400);"><?php echo htmlspecialchars($row['mobile']); ?></div>
                            </td>
                            <td>
                                <div style="font-size:12px;color:var(--color-neutral-500);max-width:200px;"><?php echo htmlspecialchars($row['adr']); ?></div>
                            </td>
                            <td>
                                <div style="display:flex;gap:5px;justify-content:center;">
                                    <a href="user_individual.php?users_id=<?php echo $row['users_id']; ?>" class="act-btn act-btn-view" title="View Detail">👁️</a>
                                    <a href="delete_user.php?users_id=<?php echo $row['users_id']; ?>" class="act-btn act-btn-delete" title="Delete" onclick="return confirm('Delete user \'<?php echo addslashes($row['firstname']); ?>\'?')">🗑️</a>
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