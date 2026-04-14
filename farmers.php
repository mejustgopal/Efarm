<?php
session_start();
require_once __DIR__ . '/config.php';

try {
    $conn = getDbConnection();
    // Fetch active suppliers
    $stmt = $conn->prepare("SELECT * FROM supplier WHERE status = 1 ORDER BY supplier_id ASC");
    $stmt->execute();
    $farmers = $stmt->get_result();
    $farmerList = [];
    while($f = $farmers->fetch_assoc()) {
        $farmerList[] = $f;
    }
} catch (Exception $e) {
    $farmerList = [];
}

$cart_count = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += intval($item['qty']);
    }
}

// Emoji avatars based on state region
function getStateEmoji($state) {
    $map = [
        'KERALA' => '🌴', 'TAMIL NADU' => '🌾', 'GOA' => '🌊', 'ANDHRA PRADESH' => '🌽',
        'GUJARAT' => '🌿', 'DELHI' => '🏙️', 'MADHYA PRADESH' => '🌻', 'ASSAM' => '🍵',
        'BIHAR' => '🌱', 'HIMACHAL PRADESH' => '🏔️', 'SIKKIM' => '❄️', 'ODISHA' => '🌺',
        'MANIPUR' => '🌸',
    ];
    return $map[strtoupper($state)] ?? '🌾';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Farmers & Suppliers | E-FARM</title>
    <meta name="description" content="Meet the verified farmers and agricultural suppliers powering the E-FARM marketplace. Connect directly with the source.">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dark-theme.css">
    <script src="js/theme.js"></script>
    <style>
        /* Page-specific Hero */
        .farmer-hero {
            background: linear-gradient(135deg, #064e3b 0%, #065f46 40%, #047857 70%, #10b981 100%);
            color: white;
            padding: 100px var(--space-6) 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .farmer-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(255,255,255,0.05) 0%, transparent 40%);
        }
        .farmer-hero::after {
            content: '🌾';
            position: absolute;
            font-size: 280px;
            opacity: 0.06;
            bottom: -40px;
            right: -20px;
            line-height: 1;
            pointer-events: none;
        }
        .farmer-hero h1 {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: var(--space-4);
            letter-spacing: -1px;
            text-shadow: 0 2px 20px rgba(0,0,0,0.2);
        }
        .farmer-hero p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.7;
        }
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: var(--space-8);
            margin-top: var(--space-10);
            flex-wrap: wrap;
        }
        .hero-stat {
            text-align: center;
        }
        .hero-stat-number {
            font-size: 2.5rem;
            font-weight: 900;
            color: #6EE7B7;
            letter-spacing: -1px;
            line-height: 1;
        }
        .hero-stat-label {
            font-size: 0.85rem;
            opacity: 0.75;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: var(--space-1);
        }

        /* Filter Tabs */
        .filter-bar {
            display: flex;
            gap: var(--space-2);
            flex-wrap: wrap;
            justify-content: center;
            padding: var(--space-8) var(--space-6);
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        [data-theme="dark"] .filter-bar {
            background: rgba(0,0,0,0.4);
            border-bottom-color: rgba(255,255,255,0.05);
        }
        .filter-btn {
            padding: 8px 20px;
            border: 2px solid rgba(0,0,0,0.08);
            border-radius: 999px;
            background: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: var(--color-neutral-600);
            transition: all 0.2s;
            font-family: inherit;
        }
        .filter-btn:hover, .filter-btn.active {
            background: var(--gradient-primary);
            color: white;
            border-color: transparent;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16,185,129,0.3);
        }
        [data-theme="dark"] .filter-btn {
            background: rgba(255,255,255,0.05);
            border-color: rgba(255,255,255,0.1);
            color: var(--color-neutral-400);
        }

        /* Grid */
        .farmers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: var(--space-6);
            padding: var(--space-10) var(--space-6);
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Farmer Card */
        .farmer-card {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            display: flex;
            flex-direction: column;
        }
        .farmer-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            border-color: rgba(16,185,129,0.3);
        }
        .card-top-band {
            height: 6px;
            background: linear-gradient(90deg, #10B981, #34D399, #6EE7B7);
        }
        .card-body {
            padding: var(--space-6);
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .farmer-avatar-wrap {
            display: flex;
            align-items: center;
            gap: var(--space-4);
            margin-bottom: var(--space-5);
        }
        .farmer-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10B981, #047857);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 800;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(16,185,129,0.3);
            text-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
        .farmer-identity {}
        .farmer-name {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--color-neutral-900);
            margin-bottom: 2px;
        }
        .farmer-email {
            font-size: 0.85rem;
            color: var(--color-neutral-500);
        }
        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #D1FAE5;
            color: #065F46;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 10px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: var(--space-2);
        }
        .farmer-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--space-3);
            margin-bottom: var(--space-5);
        }
        .detail-item {
            background: rgba(0,0,0,0.02);
            border-radius: 10px;
            padding: var(--space-3);
        }
        .detail-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--color-neutral-400);
            font-weight: 700;
            margin-bottom: 3px;
        }
        .detail-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--color-neutral-700);
        }
        .location-full {
            display: flex;
            align-items: flex-start;
            gap: var(--space-2);
            margin-bottom: var(--space-5);
            color: var(--color-neutral-500);
            font-size: 0.9rem;
            line-height: 1.5;
        }
        .location-full .pin { font-size: 16px; flex-shrink: 0; }
        .state-tag {
            display: inline-block;
            background: rgba(16,185,129,0.08);
            color: var(--color-primary-600);
            border: 1px solid rgba(16,185,129,0.2);
            border-radius: 999px;
            padding: 3px 12px;
            font-size: 12px;
            font-weight: 700;
            margin-top: var(--space-1);
        }
        .card-footer {
            border-top: 1px solid rgba(0,0,0,0.05);
            padding: var(--space-4) var(--space-6);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(0,0,0,0.01);
        }
        .contact-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 600;
            color: var(--color-primary-600);
            text-decoration: none;
            transition: gap 0.2s;
        }
        .contact-link:hover { gap: 10px; color: var(--color-primary-700); }

        /* Dark theme */
        [data-theme="dark"] .farmer-card {
            background: rgba(0,0,0,0.5);
            border-color: rgba(255,255,255,0.07);
        }
        [data-theme="dark"] .detail-item { background: rgba(255,255,255,0.04); }
        [data-theme="dark"] .card-footer { background: rgba(255,255,255,0.02); border-top-color: rgba(255,255,255,0.06); }
        [data-theme="dark"] .verified-badge { background: rgba(16,185,129,0.15); color: #6EE7B7; }

        /* CTA Banner */
        .cta-banner {
            background: linear-gradient(135deg, #064e3b, #047857);
            color: white;
            text-align: center;
            padding: var(--space-16) var(--space-6);
            margin: var(--space-8) 0 0;
        }
        .cta-banner h2 { color: white; margin-bottom: var(--space-4); font-size: 2rem; font-weight: 800; }
        .cta-banner p { opacity: 0.85; max-width: 500px; margin: 0 auto var(--space-8); line-height: 1.7; }

        /* Responsive */
        @media(max-width: 768px) {
            .farmer-hero { padding: 120px var(--space-4) 60px; }
            .farmer-hero h1 { font-size: 2.2rem; }
            .farmers-grid { grid-template-columns: 1fr; padding: var(--space-6) var(--space-4); }
            .farmer-details { grid-template-columns: 1fr; }
            .hero-stat-number { font-size: 2rem; }
            .cta-banner { padding: var(--space-10) var(--space-4); }
            .cta-banner h2 { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" style="border-bottom: none; background: transparent; position: absolute; width: 100%; z-index: 200; padding-top: 16px;">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand" style="color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link" style="color: rgba(255,255,255,0.85);">Home</a></li>
                <li><a href="farmers.php" class="navbar-link" style="color: white; font-weight: bold;">Farmers</a></li>
                <li><a href="item.php" class="navbar-link" style="color: rgba(255,255,255,0.85);">Marketplace</a></li>
                <li><a href="about.php" class="navbar-link" style="color: rgba(255,255,255,0.85);">About</a></li>
                <?php if(isset($_SESSION['usr'])): ?>
                    <li><a href="user/cart.php" class="navbar-link" style="color: white; background: rgba(255,255,255,0.15); border-radius: 999px; padding: 6px 14px;">Cart🛒(<?php echo $cart_count; ?>)</a></li>
                    <li><a href="user/user_home.php" class="navbar-link" style="color: rgba(255,255,255,0.85);">Dashboard</a></li>
                <?php else: ?>
                    <li><a href="login/login.php" class="navbar-link" style="color: rgba(255,255,255,0.85);">Login</a></li>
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

    <!-- Hero -->
    <div class="farmer-hero">
        <div style="position: relative; z-index: 1;">
            <div style="font-size: 3rem; margin-bottom: var(--space-4);">👨‍🌾</div>
            <h1>Meet Our Farmers</h1>
            <p>Every product on E-FARM comes from real, verified farmers and agricultural suppliers. Meet the people who grow and deliver excellence.</p>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-number"><?php echo count($farmerList); ?>+</div>
                    <div class="hero-stat-label">Verified Farmers</div>
                </div>
                <?php
                $states = array_unique(array_column($farmerList, 'state'));
                ?>
                <div class="hero-stat">
                    <div class="hero-stat-number"><?php echo count($states); ?>+</div>
                    <div class="hero-stat-label">States Covered</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-number">100%</div>
                    <div class="hero-stat-label">Direct Sourcing</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar by State -->
    <div class="filter-bar" id="filterBar">
        <button class="filter-btn active" onclick="filterFarmers('all', this)">All Regions</button>
        <?php foreach($states as $state): ?>
            <button class="filter-btn" onclick="filterFarmers('<?php echo htmlspecialchars($state); ?>', this)">
                <?php echo getStateEmoji($state); ?> <?php echo htmlspecialchars(ucwords(strtolower($state))); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Farmers Grid -->
    <div class="farmers-grid" id="farmersGrid">
        <?php if(empty($farmerList)): ?>
            <div style="grid-column: 1/-1; text-align: center; padding: var(--space-16); color: var(--color-neutral-400);">
                No farmers registered yet.
            </div>
        <?php else: ?>
            <?php foreach($farmerList as $farmer): ?>
                <div class="farmer-card" data-state="<?php echo htmlspecialchars($farmer['state']); ?>">
                    <div class="card-top-band"></div>
                    <div class="card-body">
                        <div class="farmer-avatar-wrap">
                            <div class="farmer-avatar">
                                <?php echo getStateEmoji($farmer['state']); ?>
                            </div>
                            <div class="farmer-identity">
                                <div class="farmer-name"><?php echo htmlspecialchars($farmer['name']); ?></div>
                                <div class="farmer-email"><?php echo htmlspecialchars($farmer['email']); ?></div>
                                <div class="verified-badge">✓ Verified Supplier</div>
                            </div>
                        </div>

                        <div class="farmer-details">
                            <div class="detail-item">
                                <div class="detail-label">Mobile</div>
                                <div class="detail-value">📞 <?php echo htmlspecialchars($farmer['mobile']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">District</div>
                                <div class="detail-value">🏘️ <?php echo htmlspecialchars($farmer['district']); ?></div>
                            </div>
                        </div>

                        <div class="location-full">
                            <span class="pin">📍</span>
                            <div>
                                <?php echo htmlspecialchars($farmer['address']); ?>,
                                <?php echo htmlspecialchars($farmer['city']); ?>,
                                <?php echo htmlspecialchars($farmer['district']); ?>,
                                <?php echo htmlspecialchars($farmer['country']); ?>
                                <br>
                                <span class="state-tag"><?php echo getStateEmoji($farmer['state']); ?> <?php echo htmlspecialchars(ucwords(strtolower($farmer['state']))); ?></span>
                            </div>
                        </div>

                        <div style="flex: 1;"></div>
                    </div>
                    <div class="card-footer">
                        <span style="font-size: 13px; color: var(--color-neutral-400);">Regional: <?php echo htmlspecialchars(ucwords(strtolower($farmer['location']))); ?></span>
                        <a href="item.php" class="contact-link">Browse Products →</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- CTA Banner -->
    <div class="cta-banner">
        <h2>Are You a Farmer?</h2>
        <p>Join the E-FARM network and reach thousands of buyers across India. Get listed as a verified supplier today.</p>
        <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
            <a href="signup/farmer_signup.php" class="btn btn-secondary btn-lg">Register as Farmer</a>
            <a href="item.php" class="btn btn-lg" style="background: rgba(255,255,255,0.15); color: white; border: 2px solid rgba(255,255,255,0.4);">Browse Marketplace</a>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background: var(--color-neutral-900); color: var(--color-neutral-400); padding: var(--space-8) var(--space-6); text-align: center; font-size: 14px;">
        <a href="index.php" style="color: white; font-weight: 800; font-size: 1.5rem; text-decoration: none; display: inline-block; margin-bottom: var(--space-2);">E-FARM</a>
        <p>© <?php echo date('Y'); ?> E-FARM Inc. All rights reserved.</p>
        <div style="margin-top: var(--space-4); display: flex; gap: var(--space-6); justify-content: center; flex-wrap: wrap;">
            <a href="index.php" style="color: var(--color-neutral-400); text-decoration: none;">Home</a>
            <a href="farmers.php" style="color: var(--color-primary-400); text-decoration: none;">Farmers</a>
            <a href="item.php" style="color: var(--color-neutral-400); text-decoration: none;">Marketplace</a>
            <a href="about.php" style="color: var(--color-neutral-400); text-decoration: none;">About</a>
        </div>
    </footer>

    <script>
    function filterFarmers(state, btn) {
        // Update active button
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // Show/hide cards
        document.querySelectorAll('.farmer-card').forEach(card => {
            if(state === 'all' || card.dataset.state === state) {
                card.style.display = 'flex';
                card.style.animation = 'none';
                card.offsetHeight; // reflow
                card.style.animation = 'fadeInUp 0.35s ease-out';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Reveal animation on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.farmer-card').forEach((card, i) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(24px)';
        card.style.transition = `opacity 0.4s ease ${i * 0.06}s, transform 0.4s ease ${i * 0.06}s, box-shadow 0.3s, border-color 0.3s`;
        observer.observe(card);
    });
    </script>
</body>
</html>
