<?php
require_once __DIR__ . '/includes/functions.php';

// If already authenticated as admin, redirect to admin dashboard
if ((isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || is_admin_logged_in()) {
    header('Location: ' . url('admin/index.php'), true, 303);
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Security session expired. Please refresh and try again.';
    } else {
        // VULN-007 fix: rate-limit failed attempts — 5 failures in 15 min locks for 15 min
        $now = time();
        $lockWindow  = 15 * 60; // 15 minutes
        $maxAttempts = 5;
        $_SESSION['admin_login_fails']      = $_SESSION['admin_login_fails'] ?? 0;
        $_SESSION['admin_login_first_fail'] = $_SESSION['admin_login_first_fail'] ?? 0;

        // Reset counter if window has expired
        if ($now - $_SESSION['admin_login_first_fail'] > $lockWindow) {
            $_SESSION['admin_login_fails']      = 0;
            $_SESSION['admin_login_first_fail'] = 0;
        }

        if ($_SESSION['admin_login_fails'] >= $maxAttempts) {
            $remaining = $lockWindow - ($now - $_SESSION['admin_login_first_fail']);
            $error = 'Too many failed attempts. Please wait ' . ceil($remaining / 60) . ' minute(s) before trying again.';
        } else {
            $usernameOrEmail = trim((string)($_POST['username'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            if ($usernameOrEmail === '' || $password === '') {
                $error = 'Please enter both administrator username/email and password.';
            } else {
                try {
                    $admin = admin_login($usernameOrEmail, $password);
                    if ($admin) {
                        // Success — clear counters and regenerate session
                        $_SESSION['admin_login_fails']      = 0;
                        $_SESSION['admin_login_first_fail'] = 0;
                        $_SESSION['user_id'] = $admin['id'];
                        $_SESSION['role'] = 'admin';
                        unset($_SESSION['csrf_token']);
                        header('Location: ' . url('admin/index.php'), true, 303);
                        exit;
                    } else {
                        if ($_SESSION['admin_login_fails'] === 0) {
                            $_SESSION['admin_login_first_fail'] = $now;
                        }
                        $_SESSION['admin_login_fails']++;
                        $remaining_attempts = $maxAttempts - $_SESSION['admin_login_fails'];
                        $error = 'Invalid administrator credentials. Access denied.'
                               . ($remaining_attempts > 0 ? ' (' . $remaining_attempts . ' attempt' . ($remaining_attempts === 1 ? '' : 's') . ' remaining)' : '');
                    }
                } catch (\PDOException $e) {
                    error_log('Admin login DB error: ' . $e->getMessage());
                    $error = 'Database connection error: Could not connect to MySQL. Please make sure MySQL is started in your XAMPP Control Panel.';
                }
            }
        }
    }
}

$pageTitle = 'Secure Admin Portal';
$pageDescription = 'Restricted administrator login portal for Sri Yoga Vikas Trust.';
require __DIR__ . '/includes/header.php';
$flash = consume_flash();
?>

<section class="section section--paper" style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 2rem 0;">
    <div class="container">
        <div class="reveal" style="max-width: 450px; width: 90%; margin: 4rem auto; padding: 2.5rem; background: #ffffff; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; box-sizing: border-box;">
            
            <?php if ($flash): ?>
                <div class="flash flash--<?= h($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>" style="margin-bottom: 20px; padding: 12px 16px; border-radius: 8px; font-size: 14px; <?= $flash['type'] === 'error' ? 'background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;' : 'background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;' ?>">
                    <?= h($flash['message']) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="flash flash--error" role="alert" style="margin-bottom: 20px; padding: 12px 16px; border-radius: 8px; font-size: 14px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;">
                    <?= h($error) ?>
                </div>
            <?php endif; ?>

            <!-- Header & Subtitle -->
            <div style="text-align: center; margin-bottom: 24px;">
                <p class="eyebrow" style="justify-content: center; margin-bottom: 6px;"><span></span>🔒 Restricted Access</p>
                <h1 style="font-size: 26px; font-weight: 700; color: #0f172a; margin: 0 0 6px;">Secure Admin Portal</h1>
                <p style="color: var(--muted, #64748b); font-size: 14px; margin: 0;">Restricted Access. Please enter your administrator credentials.</p>
            </div>

            <!-- Admin Login Form -->
            <form action="<?= h(url('admin-login.php')) ?>" method="post" novalidate style="display: flex; flex-direction: column; gap: 16px;">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Administrator Email or Username <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" 
                           name="username" 
                           placeholder="admin@sriyogavikas.org or username" 
                           autocomplete="username" 
                           required 
                           autofocus
                           value="<?= h($_POST['username'] ?? '') ?>"
                           class="form-control"
                           style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; box-sizing: border-box; transition: border-color 0.2s, box-shadow 0.2s; outline: none;">
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Password <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="password" 
                           name="password" 
                           placeholder="••••••••" 
                           autocomplete="current-password" 
                           required 
                           class="form-control"
                           style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; box-sizing: border-box; transition: border-color 0.2s, box-shadow 0.2s; outline: none;">
                </div>

                <button class="button button--primary" type="submit" style="width: 100%; padding: 13px; font-size: 14px; font-weight: 700; border-radius: 8px; margin-top: 4px; justify-content: center; letter-spacing: 0.05em; text-transform: uppercase;">
                    ADMIN LOGIN <span aria-hidden="true" style="margin-left: 4px;">&rarr;</span>
                </button>
            </form>

            <!-- Return to Member Login -->
            <div style="text-align: center; margin-top: 24px; font-size: 14px; color: var(--muted, #64748b);">
                Not an administrator? 
                <a href="<?= h(url('login.php')) ?>" style="color: var(--forest, #184c2a); font-weight: 600; text-decoration: none; margin-left: 4px;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                    Member Login
                </a>
            </div>

        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
