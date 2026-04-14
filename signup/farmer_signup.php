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
    <title>Farmer Sign Up - E-FARM</title>
    <meta name="description" content="Register as a farmer or supplier on E-FARM to sell your products directly.">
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
            max-width: 700px;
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

        @media(max-width: 600px) {
            .form-row { grid-template-columns: 1fr; gap: 0; }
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

        .theme-corner {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .section-title {
            font-size: 1rem;
            color: var(--color-primary-700);
            border-bottom: 2px solid rgba(16,185,129,0.2);
            padding-bottom: 8px;
            margin-bottom: var(--space-4);
            margin-top: var(--space-2);
            font-weight: 800;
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
            <p>Become a Verified Farmer / Supplier</p>
        </div>

        <?php
        if (isset($_SESSION['tmp10'])) {
            $msg = $_SESSION['tmp10'];
            $isSuccess = strpos($msg, '✅') !== false;
            $cls = $isSuccess ? 'alert-success-custom' : 'alert-error-custom';
            echo "<div class='alert-custom {$cls}'>{$msg}</div>";
            unset($_SESSION['tmp10']);
        }
        ?>

        <form method="post" action="farmer_signup_connection.php" id="signupForm" novalidate>
            <div class="section-title">Personal Details</div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="name" class="form-label">Full Name / Company Name</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input type="text" id="name" name="name" class="form-input with-icon" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-wrap">
                        <span class="input-icon">📧</span>
                        <input type="email" id="email" name="email" class="form-input with-icon" required>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="mobile" class="form-label">Mobile Number</label>
                    <div class="input-wrap">
                        <span class="input-icon">📱</span>
                        <input type="tel" id="mobile" name="mobile" class="form-input with-icon" required minlength="10" maxlength="10" pattern="[0-9]{10}">
                    </div>
                </div>
                <div class="form-group">
                    <label for="aadhar" class="form-label">Aadhar Number</label>
                    <div class="input-wrap">
                        <span class="input-icon">🪪</span>
                        <input type="text" id="aadhar" name="aadhar" class="form-input with-icon" required minlength="12" maxlength="12" pattern="[0-9]{12}" placeholder="12-digit number">
                    </div>
                </div>
            </div>

            <div class="section-title">Location Details</div>

            <div class="form-group">
                <label for="address" class="form-label">Full Address / Street</label>
                <div class="input-wrap">
                    <span class="input-icon">📍</span>
                    <input type="text" id="address" name="address" class="form-input with-icon" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="city" class="form-label">City</label>
                    <div class="input-wrap">
                        <span class="input-icon">🏙️</span>
                        <input type="text" id="city" name="city" class="form-input with-icon" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="district" class="form-label">District</label>
                    <div class="input-wrap">
                        <span class="input-icon">🗺️</span>
                        <input type="text" id="district" name="district" class="form-input with-icon" required>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="state" class="form-label">State</label>
                    <div class="input-wrap">
                        <span class="input-icon">🏛️</span>
                        <select id="state" name="state" class="form-select with-icon" required>
                            <option value="">Select State</option>
                            <option value="ANDHRA PRADESH">Andhra Pradesh</option>
                            <option value="ASSAM">Assam</option>
                            <option value="BIHAR">Bihar</option>
                            <option value="DELHI">Delhi</option>
                            <option value="GOA">Goa</option>
                            <option value="GUJARAT">Gujarat</option>
                            <option value="HIMACHAL PRADESH">Himachal Pradesh</option>
                            <option value="KERALA">Kerala</option>
                            <option value="MADHYA PRADESH">Madhya Pradesh</option>
                            <option value="MANIPUR">Manipur</option>
                            <option value="ODISHA">Odisha</option>
                            <option value="SIKKIM">Sikkim</option>
                            <option value="TAMIL NADU">Tamil Nadu</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="country" class="form-label">Country</label>
                    <div class="input-wrap">
                        <span class="input-icon">🌐</span>
                        <input type="text" id="country" name="country" class="form-input with-icon" value="India" readonly>
                    </div>
                </div>
            </div>
            
            <div class="section-title">Security</div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">🔑</span>
                    <input type="password" id="password" name="password" class="form-input with-icon" required minlength="8" style="padding-right: 42px;">
                    <button type="button" class="password-toggle" id="pwdToggle">👁️</button>
                </div>

                <div class="strength-bar-wrap">
                    <div class="strength-bar" id="strengthBar"></div>
                </div>
                <div class="strength-label" id="strengthLabel" style="color: var(--color-neutral-400);">Min 8 chars, 1 Upper, 1 Number</div>
            </div>

            <button type="submit" id="submitBtn" class="btn btn-primary" style="width:100%; margin-top: var(--space-4); padding: var(--space-4); font-size:1rem; border-radius:12px;">
                Submit Application
            </button>
        </form>

        <div style="display: flex; gap: var(--space-3); justify-content: center; margin-top: var(--space-6);">
            <a href="../login/login.php" class="btn btn-ghost btn-sm" style="flex:1; border-radius:10px;">Sign In</a>
            <a href="signup.php" class="btn btn-ghost btn-sm" style="flex:1; border-radius:10px;">Buyer Signup</a>
        </div>
    </div>

    <script>
        const pwdInput = document.getElementById('password');
        const pwdToggle = document.getElementById('pwdToggle');
        const strengthBar = document.getElementById('strengthBar');
        const strengthLabel = document.getElementById('strengthLabel');

        pwdToggle.addEventListener('click', () => {
            const isHidden = pwdInput.type === 'password';
            pwdInput.type = isHidden ? 'text' : 'password';
            pwdToggle.textContent = isHidden ? '🙈' : '👁️';
        });

        pwdInput.addEventListener('input', () => {
            const p = pwdInput.value;
            let score = 0;
            if (p.length >= 8) score++;
            if (/[A-Z]/.test(p)) score++;
            if (/[0-9]/.test(p)) score++;
            if (/[^A-Za-z0-9]/.test(p)) score++;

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
            if(score > 0) {
                strengthLabel.textContent = lvl.label;
                strengthLabel.style.color = lvl.color;
            } else {
                strengthLabel.textContent = "Min 8 chars, 1 Upper, 1 Num";
                strengthLabel.style.color = "var(--color-neutral-400)";
            }
        });

        document.getElementById('signupForm').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.textContent = 'Submitting...';
        });
    </script>
</body>
</html>
