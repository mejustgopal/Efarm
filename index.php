<?php
session_start();
require_once __DIR__ . '/config.php';

$cart_count = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += intval($item['qty']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Welcome to E-FARM - Modern Agriculture Marketplace</title>
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/dark-theme.css">
    <script src="js/theme.js"></script>
    <style>
        /* Specific Homepage Overrides for Modern Look */
        body {
            /* Removes spacing around full width hero */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .hero-modern {
            background: var(--gradient-primary);
            color: white;
            padding: var(--space-16) var(--space-6);
            text-align: center;
            border-radius: 0 0 32px 32px;
            margin-bottom: var(--space-12);
            box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.4);
            position: relative;
        }
        
        .hero-modern .search-wrapper {
            max-width: 600px;
            margin: var(--space-6) auto 0;
            background: rgba(255, 255, 255, 0.95);
            padding: var(--space-2);
            border-radius: 999px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transition: transform 0.2s, background 0.2s;
        }

        .hero-modern .search-wrapper:focus-within {
            transform: scale(1.02);
            background: white;
        }

        .category-matrix {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: var(--space-4);
            margin-bottom: var(--space-16);
        }

        .matrix-card {
            background: var(--color-surface);
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 16px;
            padding: var(--space-6) var(--space-4);
            text-align: center;
            text-decoration: none;
            color: var(--color-neutral-800);
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: var(--space-2);
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }

        .matrix-card:hover {
            transform: translateY(-5px) scale(1.02);
            border-color: var(--color-primary-200);
            color: var(--color-primary-600);
            background: var(--color-primary-50);
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.2);
        }

        .matrix-icon {
            font-size: 36px;
            margin-bottom: 4px;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--space-6);
            margin-bottom: var(--space-16);
        }
        
        .product-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        footer {
            background: var(--color-neutral-900);
            color: var(--color-neutral-400);
            padding: var(--space-12) var(--space-6);
            margin-top: auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-8);
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-logo {
            color: white;
            font-size: var(--font-size-2xl);
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: var(--space-4);
            display: inline-block;
            text-decoration: none;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: var(--space-2);
        }

        .footer-links a {
            color: var(--color-neutral-400);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: var(--color-primary-400);
        }
        
        /* Dark Theme Specifics */
        [data-theme="dark"] .hero-modern {
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.8);
        }
        [data-theme="dark"] .hero-modern .search-wrapper {
            background: var(--color-surface);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body>
    <!-- Premium Navigation -->
    <nav class="navbar" style="border-bottom: none; background: transparent; position: absolute; width: 100%; z-index: 10; padding-top: 20px;">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand" style="color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link" style="color: white; opacity: 1; font-weight: bold;">Home</a></li>
                <li><a href="about.php" class="navbar-link" style="color: white; opacity: 0.85;">About Us</a></li>
                <li><a href="item.php" class="navbar-link" style="color: white; opacity: 0.85;">Marketplace</a></li>
                <li><a href="farmers.php" class="navbar-link" style="color: white; opacity: 0.85;">👨‍🌾 Farmers</a></li>
                <?php if(isset($_SESSION['usr'])): ?>
                    <li><a href="user/cart.php" class="navbar-link" style="color: white; opacity: 1; font-weight: bold; background: rgba(0,0,0,0.2); border-radius: 999px; padding: 4px 12px;">Cart🛒(<?php echo $cart_count; ?>)</a></li>
                    <li><a href="user/user_home.php" class="navbar-link" style="color: white; opacity: 0.85;">Dashboard</a></li>
                <?php else: ?>
                    <li><a href="login/login.php" class="navbar-link" style="color: white; opacity: 0.85;">Login</a></li>
                    <li><a href="signup/signup.php" class="navbar-link" style="background: white; color: var(--color-primary-700); border-radius: 999px; padding: 6px 16px; font-weight: bold !important;">Register</a></li>
                <?php endif; ?>
                <li>
                    <button class="btn btn-ghost btn-sm theme-toggle-btn" aria-label="Toggle Theme" style="border:none; color: white;">
                        <span class="icon-sun">☀️</span>
                        <span class="icon-moon">🌙</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Immersive Hero Section -->
    <div class="hero-modern">
        <div class="container" style="padding-top: var(--space-12);">
            <h1 class="text-responsive-h1" style="margin-bottom: var(--space-4); text-shadow: 0 2px 10px rgba(0,0,0,0.1);">Empowering Global Agriculture</h1>
            <p class="text-responsive-p" style="max-width: 600px; margin: 0 auto;">Connect directly with verified suppliers for seeds, fertilizers, logistics, and advanced farming machinery.</p>            
            <form method="post" action="search.php" class="search-wrapper" style="display: flex; gap: 8px;">
                <input type="text" name="search" placeholder="Search products, tools, and machinery..." style="flex-grow: 1; padding: 12px 24px; border: none; background: transparent; font-size: 16px; font-weight: 500; outline: none; color: var(--color-neutral-800);" required>
                <button type="submit" name="submit" class="btn btn-primary" style="border-radius: 999px; padding: 12px 28px; font-weight:bold;">Discover</button>
            </form>
        </div>
    </div>

    <!-- Main Content Container -->
    <div class="container" style="max-width: 1200px;">
        
        <!-- Live "Fresh Arrivals" Feed -->
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: var(--space-6);">
            <div>
                <h2 style="font-size: var(--font-size-2xl); color: var(--color-neutral-800); margin: 0; font-weight: 800; letter-spacing: -0.5px;">✨ Fresh Arrivals</h2>
                <p style="color: var(--color-neutral-500); margin-top: 4px; font-size: 15px;">The newest products directly pulled from active suppliers.</p>
            </div>
            <a href="item.php" class="btn btn-ghost btn-sm">View All &rarr;</a>
        </div>

        <div class="product-grid">
            <?php
            try {
                $conn = getDbConnection();
                // Pull the 4 most recently added products from `items` table
                $sql = "SELECT * FROM items ORDER BY items_id DESC LIMIT 4";
                $result = mysqli_query($conn, $sql);
                
                if(mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="glass-card product-card">
                            <div style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(16, 185, 129, 0.1)); height: 180px; border-radius: 12px; margin-bottom: var(--space-4); display: flex; align-items: center; justify-content: center; overflow: hidden; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02)">
                                <?php if (!empty($row['img'])): ?>
                                    <img src="admin/image/<?php echo htmlspecialchars($row['img']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.outerHTML='<div style=\'display:flex;align-items:center;justify-content:center;font-size:54px;width:100%;height:100%;\'>📦</div>'">
                                <?php else: ?>
                                    <div style="font-size: 54px;">📦</div>
                                <?php endif; ?>
                            </div>
                            <div style="flex-grow: 1;">
                                <h3 style="font-size: var(--font-size-lg); margin-bottom: var(--space-2); color: var(--color-neutral-900); font-weight: 700;">
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </h3>
                                <p style="font-size: var(--font-size-sm); color: var(--color-neutral-500); margin-bottom: var(--space-4); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                                    <?php echo htmlspecialchars($row['description']); ?>
                                </p>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: auto; border-top: 1px solid rgba(0,0,0,0.05); padding-top: var(--space-4);">
                                <span style="font-size: var(--font-size-xl); font-weight: 800; color: var(--color-primary-600);">
                                    ₹<?php echo number_format((float)$row['price'], 2); ?>
                                </span>
                                <?php if(isset($_SESSION['usr'])): ?>
                                    <a href="item_individual.php?items_id=<?php echo $row['items_id']; ?>" class="btn btn-primary btn-sm" style="border-radius: 999px;">Buy Now</a>
                                <?php else: ?>
                                    <a href="login/login.php" class="btn btn-secondary btn-sm" style="border-radius: 999px;">Login to Buy</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='glass-card' style='grid-column: 1 / -1; text-align: center; color: var(--color-neutral-500); padding: var(--space-12);'>No products available right now in the marketplace.</div>";
                }
            } catch (Exception $e) {   
                echo "<div class='glass-card' style='grid-column: 1 / -1; text-align: center; color: var(--color-error); padding: var(--space-8);'>Database Error loading dynamic feed products.</div>";
            }
            ?>
        </div>

        <!-- Interactive Categories Matrix -->
        <h2 style="font-size: var(--font-size-2xl); color: var(--color-neutral-800); margin-bottom: var(--space-6); margin-top: var(--space-12); text-align: center; font-weight: 800; letter-spacing: -0.5px;">Browse by Category</h2>
        <p style="text-align: center; color: var(--color-neutral-500); margin-bottom: var(--space-8); font-size: 16px;">Whatever agricultural supply you need, you will find it here.</p>
        
        <div class="category-matrix">
            <a href="view.php?choice=FERTILIZER" class="matrix-card">
                <span class="matrix-icon">🌱</span>
                <span>Fertilizer</span>
            </a>
            <a href="view.php?choice=HERBICIDE" class="matrix-card">
                <span class="matrix-icon">🌿</span>
                <span>Herbicide</span>
            </a>
            <a href="view.php?choice=INSECTICIDES" class="matrix-card">
                <span class="matrix-icon">🐛</span>
                <span>Insecticides</span>
            </a>
            <a href="view.php?choice=PESTICIDES" class="matrix-card">
                <span class="matrix-icon">🦟</span>
                <span>Pesticides</span>
            </a>
            <a href="view.php?choice=SPICES" class="matrix-card">
                <span class="matrix-icon">🌶️</span>
                <span>Spices</span>
            </a>
            <a href="view.php?choice=VEGETABLE" class="matrix-card">
                <span class="matrix-icon">🥬</span>
                <span>Vegetable</span>
            </a>
            <a href="view.php?choice=FRUIT" class="matrix-card">
                <span class="matrix-icon">🍎</span>
                <span>Fruit</span>
            </a>
            <a href="view.php?choice=WAGON" class="matrix-card">
                <span class="matrix-icon">🚜</span>
                <span>Wagon</span>
            </a>
            <a href="view.php?choice=TOOLS" class="matrix-card">
                <span class="matrix-icon">🔧</span>
                <span>Tools</span>
            </a>
            <a href="view.php?choice=MOTOR" class="matrix-card">
                <span class="matrix-icon">⚙️</span>
                <span>Motor</span>
            </a>
            <a href="view.php?choice=EARTHMOVER" class="matrix-card">
                <span class="matrix-icon">🏗️</span>
                <span>Earthmover</span>
            </a>
            <a href="view.php?choice=TRACTOR" class="matrix-card">
                <span class="matrix-icon">🚜</span>
                <span>Tractor</span>
            </a>
            <a href="view.php?choice=HARVESTER" class="matrix-card">
                <span class="matrix-icon">🌾</span>
                <span>Harvester</span>
            </a>
            <a href="view.php?choice=SPRAYER" class="matrix-card">
                <span class="matrix-icon">💦</span>
                <span>Sprayer</span>
            </a>
            <a href="view.php?choice=OTHER" class="matrix-card">
                <span class="matrix-icon">🛍️</span>
                <span>Other</span>
            </a>
        </div>

        <!-- ====== FARMER SPOTLIGHT SECTION ====== -->
        <div style="margin-top: var(--space-16); margin-bottom: var(--space-16);">
            <!-- Section Header -->
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: var(--space-8);">
                <div>
                    <h2 style="font-size: var(--font-size-2xl); color: var(--color-neutral-800); margin: 0; font-weight: 800; letter-spacing: -0.5px;">👨‍🌾 Meet Our Farmers</h2>
                    <p style="color: var(--color-neutral-500); margin-top: 4px; font-size: 15px;">Verified suppliers delivering straight from source to you.</p>
                </div>
                <a href="farmers.php" class="btn btn-ghost btn-sm">All Farmers &rarr;</a>
            </div>

            <!-- Farmer Cards Row -->
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: var(--space-5);">
            <?php
            try {
                $fConn = getDbConnection();
                $fResult = $fConn->query("SELECT * FROM supplier WHERE status = 1 ORDER BY supplier_id ASC LIMIT 4");
                if($fResult && $fResult->num_rows > 0) {
                    while($f = $fResult->fetch_assoc()) {
                        $stateEmojis = ['KERALA'=>'🌴','TAMIL NADU'=>'🌾','GOA'=>'🌊','ANDHRA PRADESH'=>'🌽','GUJARAT'=>'🌿','DELHI'=>'🏙️','MADHYA PRADESH'=>'🌻','ASSAM'=>'🍵','BIHAR'=>'🌱','HIMACHAL PRADESH'=>'🏔️'];
                        $emoji = $stateEmojis[strtoupper($f['state'])] ?? '🌾';
                        ?>
                        <div class="glass-card" style="padding: 0; overflow: hidden; transition: all 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='var(--shadow-xl)'" onmouseout="this.style.transform=''; this.style.boxShadow='var(--shadow-lg)'">
                            <div style="height: 5px; background: linear-gradient(90deg, #10B981, #34D399, #6EE7B7);"></div>
                            <div style="padding: var(--space-5);">
                                <div style="display: flex; align-items: center; gap: var(--space-3); margin-bottom: var(--space-4);">
                                    <div style="width: 52px; height: 52px; border-radius: 50%; background: linear-gradient(135deg,#10B981,#047857); display:flex; align-items:center; justify-content:center; font-size:24px; flex-shrink:0; box-shadow: 0 4px 12px rgba(16,185,129,0.3);"><?php echo $emoji; ?></div>
                                    <div>
                                        <div style="font-weight: 800; font-size: var(--font-size-base); color: var(--color-neutral-900);"><?php echo htmlspecialchars($f['name']); ?></div>
                                        <div style="font-size: 12px; color: var(--color-neutral-400);"><?php echo htmlspecialchars($f['city']) . ', ' . htmlspecialchars(ucwords(strtolower($f['state']))); ?></div>
                                        <span style="display:inline-block; background:#D1FAE5; color:#065F46; font-size:10px; font-weight:700; padding:2px 8px; border-radius:999px; margin-top:3px; text-transform:uppercase; letter-spacing:0.5px;">✓ Verified</span>
                                    </div>
                                </div>
                                <div style="display:flex; align-items:center; gap:var(--space-2); color:var(--color-neutral-500); font-size:13px;">
                                    <span>📍</span>
                                    <span><?php echo htmlspecialchars($f['district']); ?>, <?php echo htmlspecialchars($f['country']); ?></span>
                                </div>
                            </div>
                            <div style="border-top: 1px solid rgba(0,0,0,0.05); padding: var(--space-3) var(--space-5); display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-size:12px; color:var(--color-neutral-400);">📞 <?php echo htmlspecialchars($f['mobile']); ?></span>
                                <a href="farmers.php" style="font-size:13px; font-weight:600; color:var(--color-primary-600); text-decoration:none;">View →</a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div style="grid-column:1/-1;text-align:center;color:var(--color-neutral-400);padding:var(--space-8);">No farmers listed yet.</div>';
                }
            } catch(Exception $e) {}
            ?>
            </div>

            <!-- Banner CTA -->
            <div style="margin-top: var(--space-8); background: linear-gradient(135deg, #064e3b 0%, #10B981 100%); border-radius: 20px; padding: var(--space-10) var(--space-8); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:var(--space-6); box-shadow: 0 10px 30px rgba(16,185,129,0.25);">
                <div>
                    <div style="font-size:2rem; margin-bottom:var(--space-2);">🤝</div>
                    <h3 style="color:white; font-size:var(--font-size-xl); font-weight:800; margin:0 0 var(--space-2);">Farm-to-Table. No Middlemen.</h3>
                    <p style="color:rgba(255,255,255,0.8); margin:0; font-size:15px;">Every purchase directly supports a verified Indian farmer.</p>
                </div>
                <a href="farmers.php" class="btn btn-lg" style="background: white; color: #047857; font-weight:800; border-radius:999px; white-space:nowrap; flex-shrink:0;">Meet All Farmers →</a>
            </div>
        </div>
        <!-- ====== /FARMER SPOTLIGHT ====== -->

    </div> <!-- / Main Container -->

    <!-- Premium Footer -->
    <footer>
        <div class="footer-grid">
            <div>
                <a href="#" class="footer-logo">E-FARM</a>
                <p style="line-height: 1.6; margin-bottom: var(--space-4); font-size: 14px;">Revolutionizing global agriculture with a dedicated modern market software connecting passionate producers and buyers.</p>
                <div style="display: flex; gap: 12px;">
                    <!-- Social placeholders -->
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='rgba(59, 130, 246, 0.4)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">🐦</div>
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='rgba(59, 130, 246, 0.4)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">📘</div>
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='rgba(59, 130, 246, 0.4)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">📸</div>
                </div>
            </div>
            
            <div>
                <h4 style="color: white; font-size: 16px; margin-bottom: var(--space-4); font-weight: 700;">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="farmers.php">Our Farmers</a></li>
                    <li><a href="item.php">Marketplace</a></li>
                    <li><a href="signup/signup.php">Register an Account</a></li>
                    <li><a href="login/login.php">User Login</a></li>
                </ul>
            </div>

            <div>
                <h4 style="color: white; font-size: 16px; margin-bottom: var(--space-4); font-weight: 700;">Support</h4>
                <ul class="footer-links">
                    <li><a href="#">FAQ & Help Center</a></li>
                    <li><a href="#">Shipping & Logistics</a></li>
                    <li><a href="#">Return Policy</a></li>
                    <li><a href="admin/login.php">Admin Portal</a></li>
                </ul>
            </div>

            <div>
                <h4 style="color: white; font-size: 16px; margin-bottom: var(--space-4); font-weight: 700;">Contact</h4>
                <ul class="footer-links" style="line-height: 1.8;">
                    <li>📍 123 Boring road<br>Patna, IN 800002</li>
                    <li>📞 +91 7857979054</li>
                    <li>✉️ support@e-farm.com</li>

                </ul>
            </div>
        </div>
        
        <div style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: var(--space-12); padding-top: var(--space-6); text-align: center; font-size: 14px; opacity: 0.5;">
            &copy; <?php echo date('Y'); ?> E-FARM Inc. All rights reserved.
        </div>
    </footer>
</body>
</html>