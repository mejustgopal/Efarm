<?php
session_start();
// Redirect if already logged in
if(isset($_SESSION['users_id'])) {
    header('Location: ../user/user_home.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-FARM</title>
    <meta name="description" content="Login to your E-FARM account to access the agricultural marketplace.">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            justify-content: center;
            align-items: center;
            padding: var(--space-6);
            background: linear-gradient(135deg, var(--color-primary-50) 0%, var(--color-accent-50) 100%);
            background-attachment: fixed;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.12), 0 10px 20px -6px rgba(0,0,0,0.05);
        }
        [data-theme="dark"] .auth-card {
            background: rgba(0,0,0,0.55);
            border-color: rgba(255,255,255,0.08);
        }
        .brand-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .brand-logo a {
            font-size: 2rem;
            font-weight: 900;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            letter-spacing: -1px;
        }
        .brand-logo p {
            color: var(--color-neutral-500);
            font-size: 0.95rem;
            margin: 0.4rem 0 0;
        }
        .input-wrap {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            pointer-events: none;
            color: var(--color-neutral-400);
        }
        .form-input.with-icon {
            padding-left: 42px;
        }
        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--color-neutral-400);
            font-size: 16px;
            padding: 0;
            line-height: 1;
        }
        .password-toggle:hover { color: var(--color-primary-600); }
        .divider {
            display: flex;
            align-items: center;
            gap: var(--space-4);
            margin: var(--space-5) 0;
            color: var(--color-neutral-400);
            font-size: 13px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(0,0,0,0.08);
        }
        [data-theme="dark"] .divider::before, [data-theme="dark"] .divider::after {
            background: rgba(255,255,255,0.08);
        }
        .alert-error-custom {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
            border-radius: 12px;
            padding: var(--space-3) var(--space-4);
            font-size: 14px;
            margin-bottom: var(--space-5);
            display: flex;
            gap: var(--space-2);
            align-items: flex-start;
        }
        [data-theme="dark"] .alert-error-custom {
            background: rgba(239,68,68,0.1);
            border-color: rgba(239,68,68,0.3);
            color: #FCA5A5;
        }
        .theme-corner {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        .attempts-bar {
            height: 3px;
            background: rgba(0,0,0,0.06);
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: var(--space-4);
        }
        .attempts-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.4s, background 0.4s;
        }
    </style>
</head>
<body>
    <div class="theme-corner">
        <button class="theme-toggle-btn" aria-label="Toggle Theme">
            <span class="icon-sun">☀️</span>
            <span class="icon-moon">🌙</span>
        </button>
    </div>

    <div class="auth-card">
        <div class="brand-logo">
            <a href="../index.php">E-FARM</a>
            <p>Welcome back! Sign in to continue.</p>
        </div>

        <?php
        if(isset($_SESSION['tmp'])) {
            echo '<div class="alert-error-custom"><span>⚠️</span><span>' . $_SESSION['tmp'] . '</span></div>';

            // Show attempts progress bar if attempts info exists
            if(isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] > 0) {
                $pct = min(($_SESSION['login_attempts'] / 5) * 100, 100);
                $color = $pct <= 40 ? '#F59E0B' : ($pct <= 80 ? '#EF4444' : '#7F1D1D');
                echo "<div class='attempts-bar'><div class='attempts-fill' style='width:{$pct}%; background:{$color};'></div></div>";
            }

            unset($_SESSION['tmp']);
        }
        ?>

        <form action="login_connection.php" method="POST" id="loginForm" novalidate>
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-wrap">
                    <span class="input-icon">📧</span>
                    <input type="email" id="email" name="email" class="form-input with-icon"
                           placeholder="you@example.com" required autofocus autocomplete="email">
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">🔑</span>
                    <input type="password" id="password" name="password" class="form-input with-icon"
                           placeholder="Your password" required autocomplete="current-password" style="padding-right: 42px;">
                    <button type="button" class="password-toggle" id="pwdToggle" title="Show/Hide password">👁️</button>
                </div>
            </div>

            <div style="text-align: right; margin-top: -12px; margin-bottom: var(--space-5);">
                <a href="reset.php" style="font-size: 13px; color: var(--color-neutral-500); text-decoration: none;">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-4); padding: var(--space-4); font-size: 1rem; border-radius: 12px;" id="loginBtn">
                Sign In
            </button>
        </form>

        <div class="divider">or</div>

        <div style="display: flex; gap: var(--space-3); justify-content: center; flex-wrap: wrap;">
            <a href="../signup/signup.php" class="btn btn-ghost btn-sm" style="flex: 1; border-radius: 10px;">Create Account</a>
            <a href="../index.php" class="btn btn-ghost btn-sm" style="flex: 1; border-radius: 10px;">← Home</a>
        </div>

        <p style="text-align: center; font-size: 12px; color: var(--color-neutral-400); margin: var(--space-5) 0 0;">
            🔒 Your connection is protected by 256-bit SSL encryption
        </p>
    </div>

    <script>
    // Password visibility toggle
    const pwdToggle = document.getElementById('pwdToggle');
    const pwdInput  = document.getElementById('password');
    pwdToggle.addEventListener('click', () => {
        const isHidden = pwdInput.type === 'password';
        pwdInput.type = isHidden ? 'text' : 'password';
        pwdToggle.textContent = isHidden ? '🙈' : '👁️';
    });

    // Prevent double-submit
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('loginBtn');
        btn.disabled = true;
        btn.textContent = 'Signing in...';
    });
    </script>
</body>
</html>