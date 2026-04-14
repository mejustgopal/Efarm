<?php
session_start();
require_once __DIR__ . '/config.php';

$cart_count = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) $cart_count += intval($item['qty']);
}

// Filters
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$sort     = isset($_GET['sort'])     ? trim($_GET['sort'])     : 'newest';
$search   = isset($_GET['search'])   ? trim($_GET['search'])   : '';
$page     = max(1, intval($_GET['page'] ?? 1));
$perPage  = 12;
$offset   = ($page - 1) * $perPage;

try {
    $conn = getDbConnection();

    // Build query
    $where  = ["1=1"];
    $params = [];
    $types  = '';

    if ($category !== '') {
        $where[] = "types = ?";
        $params[] = $category;
        $types   .= 's';
    }
    if ($search !== '') {
        $where[] = "(name LIKE ? OR brand LIKE ? OR description LIKE ?)";
        $like = '%' . $search . '%';
        $params[] = $like; $params[] = $like; $params[] = $like;
        $types   .= 'sss';
    }

    $orderBy = match($sort) {
        'price_asc'  => 'CAST(price AS DECIMAL(10,2)) ASC',
        'price_desc' => 'CAST(price AS DECIMAL(10,2)) DESC',
        'name_asc'   => 'name ASC',
        default      => 'items_id DESC',
    };

    $whereStr = implode(' AND ', $where);

    // Count for pagination
    $countStmt = $conn->prepare("SELECT COUNT(*) as cnt FROM items WHERE $whereStr");
    if ($types) $countStmt->bind_param($types, ...$params);
    $countStmt->execute();
    $totalItems = $countStmt->get_result()->fetch_assoc()['cnt'];
    $totalPages = max(1, ceil($totalItems / $perPage));

    // Fetch items with avg rating
    $stmt = $conn->prepare("
        SELECT i.*,
               COALESCE(AVG(s.rating), 0) as avg_rating,
               COUNT(DISTINCT CASE WHEN s.rating IS NOT NULL THEN s.sales_id END) as review_count
        FROM items i
        LEFT JOIN sales s ON i.items_id = s.items_id
        WHERE $whereStr
        GROUP BY i.items_id
        ORDER BY $orderBy
        LIMIT ? OFFSET ?
    ");
    $allParams = $params;
    $allParams[] = $perPage;
    $allParams[] = $offset;
    $allTypes = $types . 'ii';
    $stmt->bind_param($allTypes, ...$allParams);
    $stmt->execute();
    $items = $stmt->get_result();

    // Fetch distinct categories
    $cats = $conn->query("SELECT DISTINCT types FROM items ORDER BY types ASC");
    $categories = [];
    while ($row = $cats->fetch_assoc()) $categories[] = $row['types'];

} catch (Exception $e) {
    $items = null;
    $categories = [];
    $totalPages = 1;
    $totalItems = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace<?php echo $search ? " — \"$search\"" : ($category ? " — $category" : ''); ?> | E-FARM</title>
    <meta name="description" content="Browse thousands of agricultural products — fertilizers, tools, seeds, machinery and more on E-FARM.">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dark-theme.css">
    <script src="js/theme.js"></script>
    <style>
        /* ── Layout ── */
        .shop-layout {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: var(--space-6);
            max-width: 1280px;
            margin: 0 auto;
            padding: var(--space-6) var(--space-6) var(--space-16);
            align-items: start;
        }
        @media(max-width: 900px) { .shop-layout { grid-template-columns: 1fr; } .sidebar { display: none; } }

        /* ── Sidebar ── */
        .sidebar {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 18px;
            padding: var(--space-5);
            box-shadow: var(--shadow-md);
            position: sticky;
            top: 80px;
        }
        [data-theme="dark"] .sidebar { background: rgba(0,0,0,0.4); border-color: rgba(255,255,255,0.07); }
        .sidebar h3 { font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--color-neutral-400); font-weight: 700; margin-bottom: var(--space-3); }
        .cat-link {
            display: flex; align-items: center; justify-content: space-between;
            padding: 8px 12px; border-radius: 10px; text-decoration: none;
            color: var(--color-neutral-700); font-size: 14px; font-weight: 500;
            transition: all 0.15s; margin-bottom: 2px;
        }
        .cat-link:hover { background: rgba(16,185,129,0.08); color: var(--color-primary-600); }
        .cat-link.active { background: rgba(16,185,129,0.12); color: var(--color-primary-700); font-weight: 700; }
        [data-theme="dark"] .cat-link { color: var(--color-neutral-400); }
        [data-theme="dark"] .cat-link:hover, [data-theme="dark"] .cat-link.active { color: #6EE7B7; }
        .price-range { display: flex; gap: 8px; margin-top: var(--space-2); }
        .price-range input { width: 100%; padding: 8px; border: 1.5px solid rgba(0,0,0,0.1); border-radius: 8px; font-size: 13px; background: rgba(255,255,255,0.9); }
        [data-theme="dark"] .price-range input { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: white; }

        /* ── Product Grid ── */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: var(--space-5);
        }

        /* ── Product Card ── */
        .product-card {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .product-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-xl); border-color: rgba(16,185,129,0.2); }
        [data-theme="dark"] .product-card { background: rgba(0,0,0,0.45); border-color: rgba(255,255,255,0.07); }

        .product-img-wrap {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
            height: 200px;
        }
        [data-theme="dark"] .product-img-wrap { background: rgba(255,255,255,0.04); }
        .product-img-wrap img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.4s ease;
        }
        .product-card:hover .product-img-wrap img { transform: scale(1.07); }

        .stock-badge {
            position: absolute; top: 10px; left: 10px;
            font-size: 11px; font-weight: 700; padding: 3px 10px;
            border-radius: 999px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .in-stock  { background: #D1FAE5; color: #065F46; }
        .low-stock { background: #FEF3C7; color: #92400E; }
        .out-stock { background: #FEE2E2; color: #991B1B; }

        .wishlist-btn {
            position: absolute; top: 10px; right: 10px;
            width: 32px; height: 32px; border-radius: 50%;
            background: rgba(255,255,255,0.9); backdrop-filter: blur(4px);
            border: none; cursor: pointer; font-size: 15px;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s; box-shadow: var(--shadow-sm);
            text-decoration: none;
        }
        .wishlist-btn:hover { transform: scale(1.2); background: white; }

        .product-body { padding: var(--space-4); flex: 1; display: flex; flex-direction: column; }
        .product-type-tag {
            display: inline-block; font-size: 10px; text-transform: uppercase;
            letter-spacing: 1px; font-weight: 700;
            color: var(--color-primary-600); background: rgba(16,185,129,0.08);
            border-radius: 999px; padding: 2px 10px; margin-bottom: var(--space-2);
        }
        .product-name {
            font-weight: 700; font-size: 15px; color: var(--color-neutral-900);
            margin-bottom: 3px; line-height: 1.3;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .product-brand { font-size: 12px; color: var(--color-neutral-400); margin-bottom: var(--space-2); }
        .product-stars { color: #F59E0B; font-size: 12px; letter-spacing: 1px; margin-bottom: var(--space-3); }
        .product-stars span { color: var(--color-neutral-400); font-size: 11px; }
        .product-footer {
            display: flex; align-items: center; justify-content: space-between;
            padding: var(--space-3) var(--space-4);
            border-top: 1px solid rgba(0,0,0,0.05);
            background: rgba(0,0,0,0.01);
        }
        [data-theme="dark"] .product-footer { border-top-color: rgba(255,255,255,0.05); }
        .product-price { font-size: 1.2rem; font-weight: 800; color: var(--color-primary-600); }
        .add-cart-btn {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--gradient-primary); color: white; border: none;
            cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center;
            transition: all 0.2s; box-shadow: 0 4px 12px rgba(16,185,129,0.3);
            text-decoration: none;
        }
        .add-cart-btn:hover { transform: scale(1.15) rotate(5deg); box-shadow: 0 6px 18px rgba(16,185,129,0.4); }

        /* ── Toolbar ── */
        .toolbar {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: var(--space-5); flex-wrap: wrap; gap: var(--space-3);
        }
        .results-info { font-size: 14px; color: var(--color-neutral-500); }
        .sort-select {
            padding: 8px 14px; border: 1.5px solid rgba(0,0,0,0.1);
            border-radius: 10px; font-size: 14px; font-family: inherit;
            background: rgba(255,255,255,0.9); cursor: pointer; outline: none;
            color: var(--color-neutral-700);
        }
        [data-theme="dark"] .sort-select { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: white; }

        /* ── Pagination ── */
        .pagination { display: flex; gap: 6px; justify-content: center; margin-top: var(--space-8); flex-wrap: wrap; }
        .page-btn {
            width: 40px; height: 40px; border-radius: 10px; border: 1.5px solid rgba(0,0,0,0.1);
            background: rgba(255,255,255,0.8); color: var(--color-neutral-700);
            font-weight: 600; font-size: 14px; cursor: pointer; text-decoration: none;
            display: flex; align-items: center; justify-content: center; transition: all 0.2s;
        }
        .page-btn:hover, .page-btn.active { background: var(--gradient-primary); color: white; border-color: transparent; }
        [data-theme="dark"] .page-btn { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: var(--color-neutral-300); }

        /* ── Search bar top ── */
        .search-top {
            max-width: 1280px; margin: 0 auto;
            padding: var(--space-4) var(--space-6) 0;
        }
        .search-top form {
            display: flex; gap: 8px;
            background: rgba(255,255,255,0.85); backdrop-filter: blur(8px);
            border: 1.5px solid rgba(0,0,0,0.08); border-radius: 14px;
            padding: 4px 4px 4px 16px;
            box-shadow: var(--shadow-sm);
        }
        [data-theme="dark"] .search-top form { background: rgba(0,0,0,0.3); border-color: rgba(255,255,255,0.1); }
        .search-top input { flex: 1; border: none; background: transparent; font-size: 15px; outline: none; color: inherit; font-family: inherit; }
        .search-top input::placeholder { color: var(--color-neutral-400); }

        /* ── Empty state ── */
        .empty-state { text-align: center; padding: var(--space-16); color: var(--color-neutral-400); }
        .empty-state .big-emoji { font-size: 4rem; margin-bottom: var(--space-4); }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link">Home</a></li>
                <li><a href="farmers.php" class="navbar-link">👨‍🌾 Farmers</a></li>
                <li><a href="item.php" class="navbar-link active">Marketplace</a></li>
                <?php if(isset($_SESSION['users_id'])): ?>
                    <li><a href="user/cart.php" class="navbar-link" style="font-weight:bold; background: rgba(16,185,129,0.1); border-radius: 999px; padding: 6px 14px;">Cart 🛒 (<?php echo $cart_count; ?>)</a></li>
                    <li><a href="user/user_home.php" class="navbar-link">Dashboard</a></li>
                    <li><a href="user/u_logout.php" class="navbar-link">Logout</a></li>
                <?php else: ?>
                    <li><a href="login/login.php" class="navbar-link">Login</a></li>
                    <li><a href="signup/signup.php" class="navbar-link" style="background: var(--gradient-primary); color: white; border-radius: 999px; padding: 6px 16px;">Register</a></li>
                <?php endif; ?>
                <li>
                    <button class="btn btn-ghost btn-sm theme-toggle-btn" aria-label="Toggle Theme" style="border:none;">
                        <span class="icon-sun">☀️</span>
                        <span class="icon-moon">🌙</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Search Bar -->
    <div class="search-top">
        <form method="GET" action="item.php">
            <?php if($category): ?><input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>"><?php endif; ?>
            <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
            <span style="font-size:18px; margin-right:4px;">🔍</span>
            <input type="text" name="search" placeholder="Search products, brands, types..." value="<?php echo htmlspecialchars($search); ?>" id="searchInput">
            <button type="submit" class="btn btn-primary" style="border-radius: 10px; padding: 8px 20px;">Search</button>
        </form>
    </div>

    <!-- Main Layout -->
    <div class="shop-layout">

        <!-- Sidebar -->
        <aside class="sidebar">
            <h3>Categories</h3>
            <a href="item.php?sort=<?php echo $sort; ?>" class="cat-link <?php echo $category === '' ? 'active' : ''; ?>">
                🛍️ All Products
                <span style="font-size:11px; background:rgba(0,0,0,0.05); border-radius:999px; padding:2px 8px;"><?php echo $totalItems; ?></span>
            </a>
            <?php
            $catEmojis = ['FERTILIZER'=>'🌱','HERBICIDE'=>'🌿','INSECTICIDES'=>'🐛','PESTICIDES'=>'🦟','SPICES'=>'🌶️','VEGETABLE'=>'🥬','FRUIT'=>'🍎','WAGON'=>'🚜','TOOLS'=>'🔧','MOTOR'=>'⚙️','EARTHMOVER'=>'🏗️','TRACTOR'=>'🚛','HARVESTER'=>'🌾','SPRAYER'=>'💦','OTHER'=>'📦','SEED'=>'🌰','GRAIN'=>'🌾'];
            foreach ($categories as $cat):
                $emoji = $catEmojis[$cat] ?? '📦';
                $isActive = $category === $cat;
            ?>
            <a href="item.php?category=<?php echo urlencode($cat); ?>&sort=<?php echo $sort; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?>"
               class="cat-link <?php echo $isActive ? 'active' : ''; ?>">
                <?php echo $emoji . ' ' . htmlspecialchars(ucwords(strtolower($cat))); ?>
            </a>
            <?php endforeach; ?>

            <!-- Price filter -->
            <h3 style="margin-top: var(--space-6);">Sort By</h3>
            <a href="?<?php echo http_build_query(array_merge($_GET, ['sort'=>'newest'])); ?>" class="cat-link <?php echo $sort==='newest'?'active':''; ?>">⭐ Newest</a>
            <a href="?<?php echo http_build_query(array_merge($_GET, ['sort'=>'price_asc'])); ?>" class="cat-link <?php echo $sort==='price_asc'?'active':''; ?>">💰 Price: Low → High</a>
            <a href="?<?php echo http_build_query(array_merge($_GET, ['sort'=>'price_desc'])); ?>" class="cat-link <?php echo $sort==='price_desc'?'active':''; ?>">💎 Price: High → Low</a>
            <a href="?<?php echo http_build_query(array_merge($_GET, ['sort'=>'name_asc'])); ?>" class="cat-link <?php echo $sort==='name_asc'?'active':''; ?>">🔤 Name A–Z</a>
        </aside>

        <!-- Product Grid -->
        <main>
            <!-- Toolbar -->
            <div class="toolbar">
                <div class="results-info">
                    <?php if($search): ?>
                        Showing <strong><?php echo $totalItems; ?></strong> result<?php echo $totalItems!==1?'s':''; ?> for "<strong><?php echo htmlspecialchars($search); ?></strong>"
                        <?php if($category): ?> in <strong><?php echo htmlspecialchars($category); ?></strong><?php endif; ?>
                    <?php elseif($category): ?>
                        <strong><?php echo $totalItems; ?></strong> products in <strong><?php echo htmlspecialchars(ucwords(strtolower($category))); ?></strong>
                    <?php else: ?>
                        <strong><?php echo $totalItems; ?></strong> products available
                    <?php endif; ?>
                </div>
                <div style="display:flex; gap:8px; align-items:center;">
                    <?php if($category || $search): ?>
                        <a href="item.php" class="btn btn-ghost btn-sm" style="border-radius:8px; font-size:13px;">✕ Clear filters</a>
                    <?php endif; ?>
                    <select class="sort-select" id="sortSelect">
                        <option value="newest"     <?php echo $sort==='newest'    ?'selected':''; ?>>⭐ Newest</option>
                        <option value="price_asc"  <?php echo $sort==='price_asc' ?'selected':''; ?>>💰 Price: Low → High</option>
                        <option value="price_desc" <?php echo $sort==='price_desc'?'selected':''; ?>>💎 Price: High → Low</option>
                        <option value="name_asc"   <?php echo $sort==='name_asc'  ?'selected':''; ?>>🔤 Name A–Z</option>
                    </select>
                </div>
            </div>

            <!-- Grid -->
            <div class="products-grid" id="productsGrid">
            <?php
            $isLoggedIn = isset($_SESSION['users_id']);
            $productLink = $isLoggedIn ? 'user/item_individual.php' : 'item_individual.php';
            $cartLink = $isLoggedIn ? 'user/add_to_cart.php' : 'login/login.php';

            if ($items && $items->num_rows > 0):
                while ($row = $items->fetch_assoc()):
                    $stockQty = intval($row['stock']);
                    $stockClass = $stockQty > 10 ? 'in-stock' : ($stockQty > 0 ? 'low-stock' : 'out-stock');
                    $stockLabel = $stockQty > 10 ? 'In Stock' : ($stockQty > 0 ? 'Only '.$stockQty.' left' : 'Out of Stock');
                    $avgRating = round(floatval($row['avg_rating']), 1);
                    $reviewCount = intval($row['review_count']);
                    $stars = '';
                    for($i=1;$i<=5;$i++) $stars .= $i <= round($avgRating) ? '★' : '☆';
            ?>
                <div class="product-card">
                    <div class="product-img-wrap">
                        <img src="admin/image/<?php echo htmlspecialchars($row['img']); ?>"
                             alt="<?php echo htmlspecialchars($row['name']); ?>"
                             loading="lazy"
                             onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22200%22><rect fill=%22%23f0fdf4%22 width=%22200%22 height=%22200%22/><text x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%220.3em%22 font-size=%2248%22>📦</text></svg>'">
                        <span class="stock-badge <?php echo $stockClass; ?>"><?php echo $stockLabel; ?></span>
                        <?php if($isLoggedIn): ?>
                        <a href="user/wishlist.php?items_id=<?php echo $row['items_id']; ?>" class="wishlist-btn" title="Add to Wishlist">❤️</a>
                        <?php endif; ?>
                    </div>

                    <a href="<?php echo $productLink; ?>?items_id=<?php echo $row['items_id']; ?>" style="text-decoration:none; flex:1; display:flex; flex-direction:column;">
                        <div class="product-body">
                            <span class="product-type-tag"><?php echo htmlspecialchars($row['types']); ?></span>
                            <div class="product-name"><?php echo htmlspecialchars($row['name']); ?></div>
                            <div class="product-brand"><?php echo htmlspecialchars($row['brand']); ?></div>
                            <?php if($reviewCount > 0): ?>
                            <div class="product-stars">
                                <?php echo $stars; ?>
                                <span><?php echo $avgRating; ?> (<?php echo $reviewCount; ?>)</span>
                            </div>
                            <?php else: ?>
                            <div class="product-stars" style="color: var(--color-neutral-300);">☆☆☆☆☆ <span>No reviews yet</span></div>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="product-footer">
                        <div class="product-price">₹<?php echo number_format(floatval($row['price']), 0); ?></div>
                        <?php if($stockQty > 0): ?>
                            <?php if($isLoggedIn): ?>
                            <form method="post" action="user/add_to_cart.php" style="margin:0;">
                                <input type="hidden" name="items_id" value="<?php echo $row['items_id']; ?>">
                                <input type="hidden" name="price" value="<?php echo floatval($row['price']); ?>">
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="add-cart-btn" title="Add to Cart">🛒</button>
                            </form>
                            <?php else: ?>
                            <a href="login/login.php" class="add-cart-btn" title="Login to add to cart">🛒</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="font-size:12px; color: #991B1B; font-weight:600;">Sold Out</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php
                endwhile;
            else: ?>
                <div class="empty-state" style="grid-column:1/-1;">
                    <div class="big-emoji">🔍</div>
                    <h3 style="color: var(--color-neutral-600); margin-bottom: var(--space-3);">No products found</h3>
                    <p>Try a different search or category.</p>
                    <a href="item.php" class="btn btn-primary" style="margin-top: var(--space-4);">Browse All</a>
                </div>
            <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if($totalPages > 1): ?>
            <div class="pagination">
                <?php
                $baseParams = array_filter(['category'=>$category,'sort'=>$sort,'search'=>$search]);
                if($page > 1): ?>
                    <a href="?<?php echo http_build_query(array_merge($baseParams, ['page'=>$page-1])); ?>" class="page-btn">‹</a>
                <?php endif;
                for($p = max(1,$page-2); $p <= min($totalPages,$page+2); $p++): ?>
                    <a href="?<?php echo http_build_query(array_merge($baseParams, ['page'=>$p])); ?>"
                       class="page-btn <?php echo $p===$page?'active':''; ?>"><?php echo $p; ?></a>
                <?php endfor;
                if($page < $totalPages): ?>
                    <a href="?<?php echo http_build_query(array_merge($baseParams, ['page'=>$page+1])); ?>" class="page-btn">›</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
    // Sort select redirect
    document.getElementById('sortSelect').addEventListener('change', function() {
        const params = new URLSearchParams(window.location.search);
        params.set('sort', this.value);
        params.delete('page');
        window.location.search = params.toString();
    });

    // Live search with debounce
    let searchTimeout;
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const q = this.value;
        searchTimeout = setTimeout(() => {
            if(q.length > 2 || q.length === 0) {
                const params = new URLSearchParams(window.location.search);
                params.set('search', q);
                params.delete('page');
                window.location.search = params.toString();
            }
        }, 600);
    });
    </script>
</body>
</html>