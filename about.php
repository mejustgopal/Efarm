<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - E-FARM</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dark-theme.css">
    <script src="js/theme.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link">Home</a></li>
                <li><a href="about.php" class="navbar-link active">About Us</a></li>
                <li><a href="item.php" class="navbar-link">All Items</a></li>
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

    <!-- Hero Section -->
    <div class="hero">
        <h1 class="hero-title">About E-FARM</h1>
        <p class="hero-subtitle">Empowering Farmers & Revolutionizing Modern Agriculture</p>
    </div>

    <!-- About Content -->
    <div class="container" style="max-width: 1100px; margin-top: var(--space-12); margin-bottom: var(--space-16);">
        
        <div class="glass-card" style="margin-bottom: var(--space-8); padding: var(--space-10);">
            <h2 class="text-center text-responsive-h2" style="margin-bottom: var(--space-6); color: var(--color-primary-700);">Our Mission</h2>
            <p class="text-responsive-p" style="color: var(--color-neutral-700); text-align: center;">
                E-FARM is dedicated to bridging the technological gap between modern software distribution and traditional agriculture. We provide a seamless marketplace for farmers, suppliers, and agricultural buyers to connect. Our core goal is to secure fair pricing, guarantee highly reliable agricultural inputs, and establish rapid delivery of vital farming equipment utilizing our modern digital ecosystem.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--space-8); margin-bottom: var(--space-8);">
            <div class="glass-card" style="text-align: center; padding: var(--space-8); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 56px; margin-bottom: var(--space-4);">🌾</div>
                <h3 style="color: var(--color-neutral-800);">Quality Products</h3>
                <p style="color: var(--color-neutral-600); font-size: var(--font-size-lg);">From strictly verified seeds and fertilizers to resilient heavy machinery, all E-FARM products are documented for maximum yield potential.</p>
            </div>
            
            <div class="glass-card" style="text-align: center; padding: var(--space-8); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 56px; margin-bottom: var(--space-4);">🤝</div>
                <h3 style="color: var(--color-neutral-800);">Direct Connection</h3>
                <p style="color: var(--color-neutral-600); font-size: var(--font-size-lg);">We strictly eliminate aggressive middlemen to guarantee that hardworking farmers keep the majority of the profits they deserve.</p>
            </div>
            
            <div class="glass-card" style="text-align: center; padding: var(--space-8); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 56px; margin-bottom: var(--space-4);">🚀</div>
                <h3 style="color: var(--color-neutral-800);">Rapid Logistics</h3>
                <p style="color: var(--color-neutral-600); font-size: var(--font-size-lg);">Our internal logistics network guarantees immediate transportation of critical agricultural resources exactly when they are needed.</p>
            </div>
        </div>

        <div class="glass-card text-center" style="background: var(--gradient-primary); color: white; padding: var(--space-12);">
            <h2 class="text-responsive-h2" style="color: white; margin-bottom: var(--space-4);">Join the E-FARM Revolution</h2>
            <p class="text-responsive-p" style="color: rgba(255,255,255,0.9); margin-bottom: var(--space-8);">Whether you're a farmer looking to upgrade your tools or a supplier wanting to expand your reach digitally.</p>
            <div style="display: flex; gap: var(--space-6); justify-content: center; flex-wrap: wrap;">
                <a href="signup/signup.php" class="btn" style="background: white; color: var(--color-primary-700); padding: var(--space-4) var(--space-8); font-size: var(--font-size-lg); font-weight: bold; border-radius: 999px;">Register Now</a>
                <a href="item.php" class="btn" style="border: 2px solid white; color: white; padding: var(--space-4) var(--space-8); font-size: var(--font-size-lg); font-weight: bold; border-radius: 999px;">Explore The Market</a>
            </div>
        </div>

    </div>
</body>
</html>
