<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details - E-FARM</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dark-theme.css">
    <script src="js/theme.js"></script>
    <style>
        .reviews-wrapper {
            margin-top: var(--space-8);
            border-top: 2px solid rgba(0,0,0,0.06);
            padding-top: var(--space-8);
        }
        .reviews-header {
            display: flex;
            gap: var(--space-8);
            margin-bottom: var(--space-8);
            align-items: flex-start;
            flex-wrap: wrap;
        }
        .rating-summary { text-align: center; min-width: 160px; }
        .avg-rating-big {
            font-size: 4rem; font-weight: 800; color: var(--color-neutral-900);
            line-height: 1; letter-spacing: -2px;
        }
        .avg-stars { color: #F59E0B; font-size: 22px; letter-spacing: 2px; margin: var(--space-2) 0; }
        .total-reviews { font-size: var(--font-size-sm); color: var(--color-neutral-500); }
        .rating-bars { flex: 1; min-width: 250px; }
        .rating-bar-row {
            display: flex; align-items: center; gap: var(--space-3); margin-bottom: var(--space-2);
        }
        .bar-label { font-size: var(--font-size-sm); color: var(--color-neutral-600); min-width: 35px; text-align: right; font-weight: 600; }
        .bar-track { flex: 1; background: rgba(0,0,0,0.06); border-radius: 999px; height: 10px; overflow: hidden; }
        .bar-fill { height: 100%; background: linear-gradient(90deg, #F59E0B, #FBBF24); border-radius: 999px; transition: width 0.6s; }
        .bar-count { font-size: var(--font-size-sm); color: var(--color-neutral-400); min-width: 20px; }
        .review-card {
            background: rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.05);
            border-radius: 14px; padding: var(--space-5); margin-bottom: var(--space-4); transition: all 0.2s;
        }
        .review-card:hover { background: rgba(0,0,0,0.03); border-color: rgba(0,0,0,0.08); }
        .review-card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-2); }
        .reviewer-info { display: flex; align-items: center; gap: var(--space-3); }
        .reviewer-avatar {
            width: 40px; height: 40px; border-radius: 50%; background: var(--gradient-primary);
            color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px;
        }
        .reviewer-name { font-weight: 700; color: var(--color-neutral-800); }
        .review-date { font-size: var(--font-size-sm); color: var(--color-neutral-400); }
        .review-stars { color: #F59E0B; font-size: 16px; letter-spacing: 1px; }
        .review-text { color: var(--color-neutral-700); line-height: 1.6; font-size: 15px; }
        .no-reviews { text-align: center; color: var(--color-neutral-400); padding: var(--space-8); font-style: italic; }

        [data-theme="dark"] .review-card { background: rgba(255,255,255,0.03); border-color: rgba(255,255,255,0.06); }
        [data-theme="dark"] .bar-track { background: rgba(255,255,255,0.08); }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Product Details</p>
    </div>

    <!-- Search Bar -->
    <div class="container">
        <div class="flex justify-center mb-6">
            <form method="post" action="search.php" class="search-wrapper">
                <input type="text" name="search" placeholder="Search for products..." class="search-input">
                <button type="submit" name="submit" class="btn btn-primary btn-sm search-btn">Search</button>
            </form>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link">Home</a></li>
                <li><a href="item.php" class="navbar-link active">All Items</a></li>
                <li><a href="login/login.php" class="navbar-link">Login</a></li>
                <li><a href="signup/signup.php" class="navbar-link">Register</a></li>
                <li><a href="admin/login.php" class="navbar-link">Admin</a></li>
                <li>
                    <button class="btn btn-ghost btn-sm theme-toggle-btn" aria-label="Toggle Theme" style="border:none;">
                        <span class="icon-sun">☀️</span>
                        <span class="icon-moon">🌙</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Product Details -->
    <div class="container" style="max-width: 900px; margin-top: var(--space-8);">
        <div class="glass-card">
<?php
require_once __DIR__ . '/config.php';

try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die('Database connection failed.');
}

$items_id = isset($_GET['items_id']) ? intval($_GET['items_id']) : 0;
if($items_id === 0) { die('Invalid product.'); }

$stmt = $conn->prepare("SELECT * FROM items WHERE items_id = ?");
$stmt->bind_param("i", $items_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if(!$product) { die('Product not found.'); }

// Display product info
$pathx = "admin/image/";
$file = $product["img"];
?>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-8); margin-bottom: var(--space-6);">
                <div style="text-align: center;">
                    <img src="<?php echo $pathx . htmlspecialchars($file); ?>" style="width: 100%; max-width: 400px; border-radius: var(--radius-xl); box-shadow: var(--shadow-lg);">
                </div>
                <div>
                    <h2 style="margin-bottom: var(--space-4);"><?php echo htmlspecialchars($product['name']); ?></h2>
                    <p style="color: var(--color-neutral-600); margin-bottom: var(--space-2);"><strong>Brand:</strong> <?php echo htmlspecialchars($product['brand']); ?></p>
                    <p style="color: var(--color-neutral-600); margin-bottom: var(--space-2);"><strong>Type:</strong> <?php echo htmlspecialchars($product['types']); ?></p>
<?php
// Fetch reviews for rating summary
$reviewStmt = $conn->prepare("
    SELECT s.review, s.rating, s.date, u.firstname, u.lastname 
    FROM sales s 
    JOIN users u ON s.users_id = u.users_id 
    WHERE s.items_id = ? AND s.review IS NOT NULL AND s.review != '' AND s.rating IS NOT NULL
    ORDER BY s.date DESC
");
$reviewStmt->bind_param("i", $items_id);
$reviewStmt->execute();
$reviews = $reviewStmt->get_result();

$allReviews = [];
$ratingCounts = [1=>0, 2=>0, 3=>0, 4=>0, 5=>0];
$totalRating = 0;
while($r = $reviews->fetch_assoc()) {
    $allReviews[] = $r;
    $ratingCounts[intval($r['rating'])]++;
    $totalRating += intval($r['rating']);
}
$reviewCount = count($allReviews);
$avgRating = $reviewCount > 0 ? round($totalRating / $reviewCount, 1) : 0;

if($reviewCount > 0):
?>
                    <div style="display: flex; align-items: center; gap: var(--space-2); margin: var(--space-2) 0;">
                        <span style="color: #F59E0B; font-size: 18px;"><?php for($i=1;$i<=5;$i++) echo ($i <= round($avgRating)) ? '★' : '☆'; ?></span>
                        <span style="font-weight: 700; color: var(--color-neutral-700);"><?php echo $avgRating; ?></span>
                        <span style="color: var(--color-neutral-400); font-size: var(--font-size-sm);">(<?php echo $reviewCount; ?> review<?php echo $reviewCount !== 1 ? 's' : ''; ?>)</span>
                    </div>
<?php endif; ?>
                    <p style="font-size: var(--font-size-2xl); color: var(--color-primary-600); font-weight: var(--font-weight-bold); margin: var(--space-4) 0;">₹<?php echo htmlspecialchars($product['price']); ?></p>
                    <p style="color: var(--color-neutral-600); margin-bottom: var(--space-2);"><strong>Stock:</strong> <?php echo intval($product['stock']); ?> units</p>
                    <p style="color: var(--color-neutral-700); margin-bottom: var(--space-6);"><?php echo htmlspecialchars($product['description']); ?></p>
                </div>
            </div>

            <div class="text-center mt-6" style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
                <a href="index.php" class="btn btn-primary">Back to Home</a>
                <a href="item.php" class="btn btn-secondary">View All Items</a>
                <a href="login/login.php" class="btn btn-accent">Login to Purchase</a>
            </div>

            <!-- Reviews Section -->
            <div class="reviews-wrapper">
                <h3 style="margin-bottom: var(--space-6); font-weight: 800;">⭐ Customer Reviews</h3>

                <?php if($reviewCount > 0): ?>
                    <div class="reviews-header">
                        <div class="rating-summary">
                            <div class="avg-rating-big"><?php echo $avgRating; ?></div>
                            <div class="avg-stars"><?php for($i=1;$i<=5;$i++) echo ($i <= round($avgRating)) ? '★' : '☆'; ?></div>
                            <div class="total-reviews"><?php echo $reviewCount; ?> review<?php echo $reviewCount !== 1 ? 's' : ''; ?></div>
                        </div>
                        <div class="rating-bars">
                            <?php for($i = 5; $i >= 1; $i--): ?>
                                <?php $pct = $reviewCount > 0 ? round(($ratingCounts[$i] / $reviewCount) * 100) : 0; ?>
                                <div class="rating-bar-row">
                                    <div class="bar-label"><?php echo $i; ?> ★</div>
                                    <div class="bar-track"><div class="bar-fill" style="width: <?php echo $pct; ?>%"></div></div>
                                    <div class="bar-count"><?php echo $ratingCounts[$i]; ?></div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <?php foreach($allReviews as $rev): ?>
                        <div class="review-card">
                            <div class="review-card-header">
                                <div class="reviewer-info">
                                    <div class="reviewer-avatar"><?php echo strtoupper(substr($rev['firstname'], 0, 1)); ?></div>
                                    <div>
                                        <div class="reviewer-name"><?php echo htmlspecialchars($rev['firstname'] . ' ' . substr($rev['lastname'], 0, 1) . '.'); ?></div>
                                        <div class="review-stars"><?php for($i=1;$i<=5;$i++) echo ($i <= intval($rev['rating'])) ? '★' : '☆'; ?></div>
                                    </div>
                                </div>
                                <div class="review-date"><?php echo date('M d, Y', strtotime($rev['date'])); ?></div>
                            </div>
                            <div class="review-text"><?php echo htmlspecialchars($rev['review']); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-reviews">No reviews yet for this product. <a href="login/login.php" style="color: var(--color-primary-600); font-weight: bold;">Login</a> to leave a review after purchasing!</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>