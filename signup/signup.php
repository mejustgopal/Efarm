<?php
session_start();
// Redirect if already logged in
if (isset($_SESSION['users_id'])) {
    header('Location: ../user/user_home.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - E-FARM</title>
    <meta name="description" content="Create your E-FARM account and join the agricultural marketplace.">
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
            padding: var(--space-8) var(--space-6);
            background: linear-gradient(135deg, var(--color-primary-50) 0%, var(--color-accent-50) 100%);
            background-attachment: fixed;
        }

        .auth-card {
            width: 100%;
            max-width: 480px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.12);
        }

        [data-theme="dark"] .auth-card {
            background: rgba(0, 0, 0, 0.55);
            border-color: rgba(255, 255, 255, 0.08);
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

        .password-toggle:hover {
            color: var(--color-primary-600);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--space-4);
        }

        /* Password Strength Meter */
        .strength-bar-wrap {
            height: 4px;
            background: rgba(0, 0, 0, 0.08);
            border-radius: 999px;
            overflow: hidden;
            margin-top: var(--space-2);
        }

        .strength-bar {
            height: 100%;
            border-radius: 999px;
            width: 0%;
            transition: width 0.3s, background 0.3s;
        }

        .strength-label {
            font-size: 12px;
            text-align: right;
            margin-top: 4px;
            font-weight: 600;
            transition: color 0.3s;
        }

        .pw-rules {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 12px;
            margin-top: var(--space-3);
        }

        .pw-rule {
            font-size: 12px;
            color: var(--color-neutral-400);
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s;
        }

        .pw-rule.pass {
            color: #059669;
        }

        .pw-rule .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--color-neutral-300);
            flex-shrink: 0;
            transition: background 0.2s;
        }

        .pw-rule.pass .dot {
            background: #059669;
        }

        .alert-custom {
            border-radius: 12px;
            padding: var(--space-3) var(--space-4);
            font-size: 14px;
            margin-bottom: var(--space-5);
            line-height: 1.6;
        }

        .alert-error-custom {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .alert-success-custom {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #6EE7B7;
        }

        [data-theme="dark"] .alert-error-custom {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.3);
            color: #FCA5A5;
        }

        [data-theme="dark"] .alert-success-custom {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.3);
            color: #6EE7B7;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: var(--space-4);
            margin: var(--space-5) 0;
            color: var(--color-neutral-400);
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(0, 0, 0, 0.08);
        }

        [data-theme="dark"] .divider::before,
        [data-theme="dark"] .divider::after {
            background: rgba(255, 255, 255, 0.08);
        }

        .theme-corner {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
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
            <p>Join thousands of farmers & buyers.</p>
        </div>

        <?php
        if (isset($_SESSION['tmp10'])) {
            $msg = $_SESSION['tmp10'];
            $isSuccess = strpos($msg, '✅') !== false;
            $cls = $isSuccess ? 'alert-success-custom' : 'alert-error-custom';
            $icon = $isSuccess ? '✅' : '⚠️';
            echo "<div class='alert-custom {$cls}'>{$msg}</div>";
            unset($_SESSION['tmp10']);
        }
        ?>

        <form method="post" action="signup_connection.php" id="signupForm" novalidate>
            <div class="form-row">
                <div class="form-group">
                    <label for="firstname" class="form-label">First Name</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input type="text" id="firstname" name="firstname" class="form-input with-icon" required
                            pattern="[A-Za-z_]+" title="Letters only" autofocus autocomplete="given-name">
                    </div>
                </div>
                <div class="form-group">
                    <label for="lastname" class="form-label">Last Name</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input type="text" id="lastname" name="lastname" class="form-input with-icon" required
                            pattern="[A-Za-z_]+" title="Letters only" autocomplete="family-name">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-wrap">
                    <span class="input-icon">📧</span>
                    <input type="email" id="email" name="email" class="form-input with-icon" required
                        placeholder="you@example.com" autocomplete="email">
                </div>
            </div>

            <div class="form-group">
                <label for="mobile" class="form-label">Mobile Number</label>
                <div class="input-wrap">
                    <span class="input-icon">📱</span>
                    <input type="tel" id="mobile" name="mobile" class="form-input with-icon" required minlength="10"
                        maxlength="10" pattern="[0-9]{10}" placeholder="10-digit number" autocomplete="tel">
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">🔑</span>
                    <input type="password" id="password" name="password" class="form-input with-icon" required
                        minlength="8" placeholder="Min. 8 characters" autocomplete="new-password"
                        style="padding-right: 42px;">
                    <button type="button" class="password-toggle" id="pwdToggle">👁️</button>
                </div>

                <!-- Strength Meter -->
                <div class="strength-bar-wrap">
                    <div class="strength-bar" id="strengthBar"></div>
                </div>
                <div class="strength-label" id="strengthLabel" style="color: var(--color-neutral-400);">Enter a password
                </div>

                <!-- Rules Checklist -->
                <div class="pw-rules">
                    <div class="pw-rule" id="rule-len">
                        <div class="dot"></div>8+ characters
                    </div>
                    <div class="pw-rule" id="rule-upper">
                        <div class="dot"></div>Uppercase letter
                    </div>
                    <div class="pw-rule" id="rule-num">
                        <div class="dot"></div>One number
                    </div>
                    <div class="pw-rule" id="rule-special">
                        <div class="dot"></div>Special character
                    </div>
                </div>
            </div>

            <button type="submit" id="submitBtn" class="btn btn-primary"
                style="width:100%; margin-top: var(--space-5); padding: var(--space-4); font-size:1rem; border-radius:12px;">
                Create Account
            </button>
        </form>

        <div class="divider">already have an account?</div>

        <div style="display: flex; gap: var(--space-3); justify-content: center; margin-bottom: var(--space-3);">
            <a href="../login/login.php" class="btn btn-ghost btn-sm" style="flex:1; border-radius:10px;">Sign In</a>
            <a href="../index.php" class="btn btn-ghost btn-sm" style="flex:1; border-radius:10px;">← Home</a>
        </div>
        
        <div class="divider">want to sell?</div>
        
        <div style="display: flex; gap: var(--space-3); justify-content: center;">
            <a href="farmer_signup.php" class="btn btn-ghost btn-sm" style="flex:1; border-radius:10px; color: var(--color-primary-600); border: 1px solid rgba(16,185,129,0.3);">Register as Farmer</a>
        </div>

        <p style="text-align:center; font-size:12px; color:var(--color-neutral-400); margin: var(--space-5) 0 0;">
            🔒 Your data is protected and never shared.
        </p>
    </div>

    <script>
        const pwdInput = document.getElementById('password');
        const pwdToggle = document.getElementById('pwdToggle');
        const strengthBar = document.getElementById('strengthBar');
        const strengthLabel = document.getElementById('strengthLabel');

        const rules = {
            len: { el: document.getElementById('rule-len'), test: p => p.length >= 8 },
            upper: { el: document.getElementById('rule-upper'), test: p => /[A-Z]/.test(p) },
            num: { el: document.getElementById('rule-num'), test: p => /[0-9]/.test(p) },
            special: { el: document.getElementById('rule-special'), test: p => /[^A-Za-z0-9]/.test(p) },
        };

        pwdToggle.addEventListener('click', () => {
            const isHidden = pwdInput.type === 'password';
            pwdInput.type = isHidden ? 'text' : 'password';
            pwdToggle.textContent = isHidden ? '🙈' : '👁️';
        });

        pwdInput.addEventListener('input', () => {
            const p = pwdInput.value;
            let score = 0;

            for (const key in rules) {
                const passes = rules[key].test(p);
                rules[key].el.classList.toggle('pass', passes);
                if (passes) score++;
            }

            const levels = [
                { label: '', color: '', width: '0%' },
                { label: 'Weak', color: '#EF4444', width: '25%' },
                { label: 'Fair', color: '#F59E0B', width: '50%' },
                { label: 'Good', color: '#3B82F6', width: '75%' },
                { label: 'Strong 💪', color: '#10B981', width: '100%' },
            ];

            const lvl = levels[score];
            strengthBar.style.width = lvl.width;
            strengthBar.style.background = lvl.color;
            strengthLabel.textContent = lvl.label;
            strengthLabel.style.color = lvl.color || 'var(--color-neutral-400)';
        });

        // Prevent double-submit
        document.getElementById('signupForm').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.textContent = 'Creating account...';
        });
    </script>
</body>

</html>