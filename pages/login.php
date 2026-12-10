<?php
require_once __DIR__ . '/../back-end/database.php';

// Already logged in? Skip the login page.
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . (($_SESSION['role'] ?? '') === 'admin' ? '../admin/dashboard.php' : '../index.php'));
    exit;
}

// Set by back-end/database.php when a signed-in account was deactivated by an admin.
$accountNotice = [
    'deactivated' => 'Your account has been deactivated, so you were signed out. Please contact us if you think this is a mistake.',
    'password_changed' => 'Your password was changed, so you were signed out on this device. Please sign in with the new password.',
][$_SESSION['account_notice'] ?? ''] ?? '';
unset($_SESSION['account_notice']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Login | Bryvelrisse Travel and Tours</title>

    <!-- Icons (Font Awesome, stored locally) -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles (this page has its own full design, so it does not use style.css) -->
    <link rel="stylesheet" href="../assets/css/login.css">

    <!-- Scripts (defer = run after the HTML has loaded) -->
    <script src="../assets/js/login.js" defer></script>
</head>
<body>

<!-- ── Left Immersive Panel ── -->
<div class="left-panel">
    <div class="left-panel__bg"></div>
    <!-- Decorative scene: hidden from assistive tech -->
    <div class="stars" id="stars" aria-hidden="true"></div>
    <div class="sun" aria-hidden="true"></div>
    <div class="plane-anim" aria-hidden="true"><i class="fa-solid fa-plane"></i></div>
    <div class="wave wave--back" aria-hidden="true"></div>
    <div class="particles" id="particles" aria-hidden="true"></div>
    <div class="wave wave--mid" aria-hidden="true"></div>
    <div class="palm palm--b" aria-hidden="true">
        <svg viewBox="0 0 200 300" preserveAspectRatio="xMidYMax meet" focusable="false">
            <path d="M96 300 C100 220 108 150 124 96 L132 98 C118 152 112 222 110 300 Z"/>
            <path d="M128 96 C150 60 190 60 198 84 C176 72 152 78 128 96 Z"/>
            <path d="M128 96 C160 84 192 100 196 130 C178 108 154 100 128 96 Z"/>
            <path d="M128 96 C100 56 62 52 48 74 C72 66 100 74 128 96 Z"/>
            <path d="M128 96 C94 82 58 96 50 128 C70 106 98 98 128 96 Z"/>
            <path d="M128 96 C124 56 140 30 162 26 C146 44 138 68 128 96 Z"/>
            <path d="M128 96 C120 60 100 36 78 34 C96 50 110 72 128 96 Z"/>
        </svg>
    </div>
    <div class="palm palm--a" aria-hidden="true">
        <svg viewBox="0 0 200 300" preserveAspectRatio="xMidYMax meet" focusable="false">
            <path d="M96 300 C100 220 108 150 124 96 L132 98 C118 152 112 222 110 300 Z"/>
            <path d="M128 96 C150 60 190 60 198 84 C176 72 152 78 128 96 Z"/>
            <path d="M128 96 C160 84 192 100 196 130 C178 108 154 100 128 96 Z"/>
            <path d="M128 96 C100 56 62 52 48 74 C72 66 100 74 128 96 Z"/>
            <path d="M128 96 C94 82 58 96 50 128 C70 106 98 98 128 96 Z"/>
            <path d="M128 96 C124 56 140 30 162 26 C146 44 138 68 128 96 Z"/>
            <path d="M128 96 C120 60 100 36 78 34 C96 50 110 72 128 96 Z"/>
        </svg>
    </div>
    <div class="wave wave--front" aria-hidden="true"></div>
    <div class="left-content">
        <div class="left-content__tag"><i class="fa-solid fa-compass"></i> Since 2019</div>
        <h1 class="left-content__heading">Your Journey<br>Begins <em>Here</em></h1>
        <p class="left-content__sub">Sign in to see your bookings, keep your details up to date and book your next trip faster.</p>
        <div class="trust-pills">
            <div class="trust-pill"><i class="fa-solid fa-check"></i> Tailored Packages</div>
            <div class="trust-pill"><i class="fa-solid fa-check"></i> No Hidden Fees</div>
            <div class="trust-pill"><i class="fa-solid fa-check"></i> 24/7 Support</div>
            <div class="trust-pill"><i class="fa-solid fa-check"></i> Budget Friendly</div>
        </div>
    </div>
</div>

<!-- ── Right Form Panel ── -->
<div class="right-panel">
    <div class="login-box">

        <div class="login-logo">
            <a href="../index.php" aria-label="Bryvelrisse Travel and Tours home">
                <img src="../assets/images/Bryvelrisse-Logo.png" alt="Bryvelrisse Logo">
            </a>
        </div>

        <div class="login-greeting">
            <h1>Welcome Back</h1>
            <p>Sign in to continue your journey</p>
        </div>

        <div class="auth-tabs">
            <button type="button" class="auth-tab active" id="tabLogin">Sign In</button>
            <button type="button" class="auth-tab" id="tabRegister">Create Account</button>
        </div>

        <div class="alert-banner<?= $accountNotice ? ' show' : '' ?>" id="alertBanner" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span id="alertMsg"><?= $accountNotice ? htmlspecialchars($accountNotice, ENT_QUOTES, 'UTF-8') : 'Invalid email or password.' ?></span>
        </div>

        <!-- ── Login Panel ── -->
        <form class="form-panel active" id="panelLogin" novalidate>
            <div class="field">
                <label for="loginEmail">Email Address <span class="req">*</span></label>
                <div class="input-wrap">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" id="loginEmail" placeholder="juan@email.com" autocomplete="email" maxlength="100">
                </div>
                <div class="err-msg" id="loginEmailErr"></div>
            </div>

            <div class="field">
                <label for="loginPw">Password <span class="req">*</span></label>
                <div class="input-wrap">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="loginPw" placeholder="Enter your password" autocomplete="current-password" maxlength="64">
                    <button type="button" class="toggle-pw" data-target="loginPw" aria-label="Show password"><i class="fa-regular fa-eye-slash"></i></button>
                </div>
                <div class="err-msg" id="loginPwErr"></div>
            </div>

            <div class="forgot-row">
                <a href="forgot-password.php" id="forgotLink">Forgot password?</a>
            </div>

            <button class="btn-primary" type="submit">
                <i class="fa-solid fa-arrow-right-to-bracket"></i> Sign In
            </button>

            <div class="terms-note">
                By signing in, you agree to our
                <a href="terms.php" target="_blank">Terms of Service</a> &amp; <a href="privacy.php" target="_blank">Privacy Policy</a>
            </div>
        </form>

        <!-- ── Register Panel ── -->
        <form class="form-panel" id="panelRegister" novalidate>
            <div class="two-col">
                <div class="field">
                    <label for="regFirst">First Name <span class="req">*</span></label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="regFirst" placeholder="Juan" autocomplete="given-name" maxlength="40">
                    </div>
                    <div class="err-msg" id="regFirstErr"></div>
                </div>
                <div class="field">
                    <label for="regLast">Last Name <span class="req">*</span></label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="regLast" placeholder="Dela Cruz" autocomplete="family-name" maxlength="40">
                    </div>
                    <div class="err-msg" id="regLastErr"></div>
                </div>
            </div>

            <div class="field">
                <label for="regEmail">Email Address <span class="req">*</span></label>
                <div class="input-wrap">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" id="regEmail" placeholder="juan@email.com" autocomplete="email" maxlength="100">
                </div>
                <div class="err-msg" id="regEmailErr"></div>
            </div>

            <div class="field">
                <label for="regPhone">Phone Number <span class="req">*</span></label>
                <div class="input-wrap">
                    <span class="phone-prefix">🇵🇭 +63</span>
                    <input type="tel" id="regPhone" placeholder="9XX XXX XXXX" autocomplete="tel-national" maxlength="14">
                </div>
                <div class="err-msg" id="regPhoneErr"></div>
            </div>

            <div class="two-col">
                <div class="field pw-field">
                    <label for="regPw">Password <span class="req">*</span></label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="regPw" placeholder="Min. 8 characters" autocomplete="new-password" maxlength="64">
                        <button type="button" class="toggle-pw" data-target="regPw" aria-label="Show password"><i class="fa-regular fa-eye-slash"></i></button>
                    </div>
                    <div class="strength-wrap">
                        <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                        <div class="strength-label" id="strengthLabel"></div>
                    </div>
                    <div class="err-msg" id="regPwErr"></div>
                </div>
                <div class="field pw-field">
                    <label for="regPwConf">Confirm <span class="req">*</span></label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="regPwConf" placeholder="Repeat password" autocomplete="new-password" maxlength="64">
                        <button type="button" class="toggle-pw" data-target="regPwConf" aria-label="Show password"><i class="fa-regular fa-eye-slash"></i></button>
                    </div>
                    <div class="err-msg" id="regPwConfErr"></div>
                </div>
            </div>

            <button class="btn-primary" type="submit">
                <i class="fa-solid fa-user-plus"></i> Create Account
            </button>

            <div class="terms-note">
                By creating an account you agree to our
                <a href="terms.php" target="_blank">Terms</a> &amp; <a href="privacy.php" target="_blank">Privacy Policy</a>
            </div>
        </form>

        <!-- ── Success Screen ── -->
        <div class="login-success" id="loginSuccess">
            <div class="success-ring"><i class="fa-solid fa-check"></i></div>
            <h2 id="successHeading">Welcome back!</h2>
            <p id="successMsg">You've signed in successfully. Redirecting you now…</p>
            <a href="../index.php" class="btn-go"><i class="fa-solid fa-house"></i> Go to Home</a>
        </div>

        <a href="../index.php" class="back-site"><i class="fa-solid fa-arrow-left"></i> Back to Bryvelrisse</a>
    </div>
</div>

</body>

</html>
