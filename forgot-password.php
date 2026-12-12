<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/otp_service.php';

$pageTitle = is_telugu() ? 'పాస్‌వర్డ్ సహాయం & ధృవీకరణ' : 'Password Assistance & OTP Verification';
$pageDescription = 'Recover or reset your Sri Yoga Vikas Trust member account password with secure OTP verification.';
require __DIR__ . '/includes/header.php';

$flash = consume_flash();
$sessionData = $_SESSION['pwd_reset'] ?? null;
$step = $_GET['step'] ?? ($sessionData['step'] ?? 'identify');

// Sanity check step transitions
if (($step === 'otp' || $step === 'new_password') && empty($sessionData['destination'])) {
    $step = 'identify';
}
if ($step === 'new_password' && (empty($sessionData['verified']) || empty($sessionData['reset_token']))) {
    $step = 'otp';
}

$now = time();
$resendCooldown = max(0, (int)($sessionData['resend_available_at'] ?? 0) - $now);
$otpExpiresIn = max(0, (int)($sessionData['expires_at'] ?? 0) - $now);

// Channel availability for switching
$userEmail = $sessionData['email'] ?? '';
$userPhone = $sessionData['phone'] ?? '';
$currentChannel = $sessionData['channel'] ?? 'phone';
$canSwitch = false;
$switchTargetChannel = '';
$switchTargetLabel = '';

if ($step === 'otp') {
    if ($currentChannel === 'phone' && !empty($userEmail)) {
        $canSwitch = true;
        $switchTargetChannel = 'email';
        $switchTargetLabel = is_telugu() 
            ? 'ఈమెయిల్‌కి కోడ్ పంపండి (' . mask_destination($userEmail) . ')' 
            : 'Send OTP to Email instead (' . mask_destination($userEmail) . ')';
    } elseif ($currentChannel === 'email' && !empty($userPhone)) {
        $canSwitch = true;
        $switchTargetChannel = 'phone';
        $switchTargetLabel = is_telugu() 
            ? 'మొబైల్‌కి కోడ్ పంపండి (' . mask_destination($userPhone) . ')' 
            : 'Send OTP to Mobile SMS / WhatsApp (' . mask_destination($userPhone) . ')';
    }
}
?>

<style>
/* ── Enhanced OTP & Password Assistance Styles ── */
.fp-steps-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 24px;
    gap: 8px;
}
.fp-step-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #94a3b8;
}
.fp-step-item.active {
    color: #166534;
}
.fp-step-item.completed {
    color: #15803d;
}
.fp-step-num {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #f1f5f9;
    color: #64748b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 800;
}
.fp-step-item.active .fp-step-num {
    background: #166534;
    color: #ffffff;
    box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.15);
}
.fp-step-item.completed .fp-step-num {
    background: #dcfce7;
    color: #15803d;
}
.fp-step-sep {
    width: 24px;
    height: 2px;
    background: #e2e8f0;
    border-radius: 1px;
}

/* Destination Pill */
.fp-dest-box {
    background: #f8fafc;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    padding: 10px 14px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
.fp-dest-info {
    display: flex;
    align-items: center;
    gap: 10px;
}
.fp-dest-icon {
    font-size: 18px;
    line-height: 1;
}
.fp-dest-text {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: 0.3px;
}

/* Channel Switch Link */
.fp-channel-switch {
    margin-bottom: 16px;
    text-align: center;
}
.fp-channel-switch-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f0fdf4;
    border: 1px dashed #16a34a;
    border-radius: 6px;
    padding: 6px 12px;
    color: #166534;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.15s ease;
}
.fp-channel-switch-btn:hover {
    background: #dcfce7;
    border-color: #15803d;
}

/* 6-Digit Segmented OTP Input */
.otp-boxes-group {
    display: flex;
    gap: 8px;
    justify-content: center;
    margin: 12px 0 16px;
}
.otp-digit-box {
    width: 44px;
    height: 52px;
    font-size: 24px;
    font-weight: 800;
    text-align: center;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    color: #14532d;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    border-radius: 8px;
    outline: none;
    transition: all 0.15s ease;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.otp-digit-box:focus {
    border-color: #16a34a;
    box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.2);
    background: #f0fdf4;
}
.otp-digit-box.filled {
    border-color: #166534;
    background: #ffffff;
}

/* Live Timers Row */
.fp-timers-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
    color: #64748b;
    margin-bottom: 16px;
    padding: 0 4px;
}
.fp-expiry-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: #b45309;
    font-weight: 600;
}
.fp-resend-btn {
    background: none;
    border: none;
    padding: 0;
    color: #007185;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.fp-resend-btn:disabled {
    color: #94a3b8;
    cursor: not-allowed;
    text-decoration: none;
}
.fp-resend-btn:not(:disabled):hover {
    color: #c45500;
    text-decoration: underline;
}

/* Dynamic Inline Alert */
.fp-inline-alert {
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 12.5px;
    font-weight: 600;
    margin-bottom: 14px;
    display: none;
    line-height: 1.4;
}
.fp-inline-alert.error {
    background: #fef2f2;
    border: 1.5px solid #fca5a5;
    color: #991b1b;
}
.fp-inline-alert.success {
    background: #f0fdf4;
    border: 1.5px solid #86efac;
    color: #166534;
}

/* Password Strength Meter */
.fp-strength-meter {
    margin-top: 8px;
    margin-bottom: 14px;
}
.fp-strength-track {
    height: 6px;
    background: #e2e8f0;
    border-radius: 3px;
    overflow: hidden;
    display: flex;
    gap: 3px;
}
.fp-strength-segment {
    flex: 1;
    height: 100%;
    background: #e2e8f0;
    transition: background 0.25s ease;
}
.fp-strength-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11.5px;
    margin-top: 5px;
    color: #64748b;
}
.fp-strength-text {
    font-weight: 700;
}

/* Password Checklist */
.fp-pwd-checklist {
    list-style: none;
    padding: 0;
    margin: 8px 0 16px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
}
.fp-checklist-item {
    font-size: 11.5px;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 5px;
}
.fp-checklist-item.valid {
    color: #166534;
    font-weight: 600;
}
.fp-checklist-item .icon {
    font-size: 12px;
}

/* Match Confirmation Badge */
.fp-match-badge {
    font-size: 11.5px;
    font-weight: 600;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
}
.fp-match-badge.matched {
    color: #16a34a;
}
.fp-match-badge.mismatch {
    color: #dc2626;
}
</style>

<!-- Flash Toast Notification -->
<?php if ($flash): ?>
<div class="container" style="max-width:480px;margin:18px auto 0;padding:0 16px">
    <div class="flash flash--<?= h($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>" style="border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.06)">
        <?= h($flash['message']) ?>
    </div>
</div>
<?php endif; ?>

<div class="amz-auth-wrapper" style="padding-top:24px;padding-bottom:40px">
    <!-- Brand Title -->
    <div class="amz-auth-logo">
        <a href="<?= h(url('index.php')) ?>" style="display:inline-flex;align-items:center;gap:12px;text-decoration:none">
            <img src="<?= h(image_url('assets/images/logo.png')) ?>" alt="Sri Yoga Vikas Trust" width="46" height="46" style="border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.08)">
            <div style="text-align:left">
                <span style="font-size:20px;font-weight:800;color:#14532d;display:block;line-height:1.2;letter-spacing:-0.3px">
                    Sri <b style="color:#16a34a">Yoga</b> Vikas Trust
                </span>
                <span style="font-size:11.5px;color:#64748b;font-weight:600;display:block">Yoga &amp; Fitness Center • Rajam</span>
            </div>
        </a>
    </div>

    <!-- Main Card -->
    <div class="amz-auth-card" style="max-width:420px;margin:0 auto">

        <!-- Progress Steps Wizard -->
        <div class="fp-steps-nav" aria-label="Password Reset Progress">
            <div class="fp-step-item <?= $step === 'identify' ? 'active' : 'completed' ?>">
                <span class="fp-step-num"><?= $step === 'identify' ? '1' : '✓' ?></span>
                <span><?= is_telugu() ? 'గుర్తింపు' : 'Identify' ?></span>
            </div>
            <div class="fp-step-sep"></div>
            <div class="fp-step-item <?= $step === 'otp' ? 'active' : ($step === 'new_password' ? 'completed' : '') ?>">
                <span class="fp-step-num"><?= $step === 'new_password' ? '✓' : '2' ?></span>
                <span><?= is_telugu() ? 'OTP కోడ్' : 'Verify OTP' ?></span>
            </div>
            <div class="fp-step-sep"></div>
            <div class="fp-step-item <?= $step === 'new_password' ? 'active' : '' ?>">
                <span class="fp-step-num">3</span>
                <span><?= is_telugu() ? 'కొత్త పాస్‌వర్డ్' : 'Reset' ?></span>
            </div>
        </div>

        <?php if ($step === 'identify'): ?>
            <!-- ════════════════════════════════════════════════════════════════
                 STEP 1: IDENTIFY ACCOUNT
                 ════════════════════════════════════════════════════════════════ -->
            <h1 class="amz-auth-title" style="margin-bottom:8px">
                <?= is_telugu() ? 'పాస్‌వర్డ్ సహాయం' : 'Password assistance' ?>
            </h1>
            <p style="font-size:13px;color:#334155;line-height:1.5;margin-bottom:18px">
                <?= is_telugu() 
                    ? 'మీ శ్రీ యోగా వికాస్ ఖాతాతో అనుబంధించబడిన ఇమెయిల్ లేదా మొబైల్ నంబర్‌ను నమోదు చేయండి. మేము ధృవీకరణ OTP ని పంపుతాము.' 
                    : 'Enter the email address or mobile phone number associated with your Sri Yoga Vikas account to receive a secure OTP code.' ?>
            </p>

            <?php 
            $notFoundId = $_SESSION['not_found_login_id'] ?? null;
            unset($_SESSION['not_found_login_id']); 
            ?>
            <?php if ($notFoundId): ?>
                <div style="background:#f0fdf4;border:1.5px solid #86efac;border-radius:10px;padding:16px;margin-bottom:18px;text-align:center">
                    <p style="font-size:13px;color:#166534;margin:0 0 12px;font-weight:600;line-height:1.4">
                        <?= is_telugu() 
                            ? "ఈ నంబర్/ఇమెయిల్‌తో ఖాతా కనుగొనబడలేదు: <strong>" . h($notFoundId) . "</strong>"
                            : "No registered account found for <strong>" . h($notFoundId) . "</strong>." ?>
                    </p>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        <a href="<?= h(url('login.php?mode=otp')) ?>" class="amz-auth-submit" style="text-decoration:none;display:inline-block;padding:9px 14px;font-size:13px;line-height:1.4">
                            📱 <?= is_telugu() ? 'OTP తో తక్షణమే సైన్ ఇన్ చేయండి' : 'Sign in directly with Mobile OTP →' ?>
                        </a>
                        <a href="<?= h(url('register.php?' . (filter_var($notFoundId, FILTER_VALIDATE_EMAIL) ? 'email=' : 'phone=') . urlencode($notFoundId))) ?>" class="amz-btn-create-account" style="padding:9px 14px;font-size:13px">
                            + <?= is_telugu() ? 'ఉచిత కొత్త ఖాతాను సృష్టించండి' : 'Create an account with this number' ?>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <form action="<?= h(url('actions/process-forgot-password.php')) ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="step" value="identify">

                <div style="margin-bottom:18px">
                    <label for="login_id" class="amz-auth-label">
                        <?= is_telugu() ? 'నమోదిత ఇమెయిల్ లేదా మొబైల్ ఫోన్ నంబర్' : 'Email or mobile phone number' ?>
                    </label>
                    <input type="text" name="login_id" id="login_id" class="amz-auth-input" 
                           value="<?= h($notFoundId ?? '') ?>" 
                           placeholder="e.g. 9889797463 or student@example.com" 
                           required autofocus autocomplete="username">
                </div>

                <button type="submit" class="amz-auth-submit">
                    <?= is_telugu() ? 'ధృవీకరణ కోడ్ పొందండి →' : 'Continue to Verification →' ?>
                </button>
            </form>

            <div style="margin-top:24px;border-top:1px solid #e2e8f0;padding-top:16px;font-size:12px;color:#565959;line-height:1.5">
                <strong style="color:#0f172a;display:block;margin-bottom:4px">
                    <?= is_telugu() ? 'సహాయం కావాలా?' : 'Need assistance?' ?>
                </strong>
                <?= is_telugu()
                    ? 'మీరు మీ నమోదిత ఫోన్ లేదా ఈమెయిల్‌ను ఉపయోగించకపోతే, మా ట్రస్ట్ కేంద్ర సహాయకులను సంప్రదించండి.'
                    : 'If you no longer use your registered email or mobile number, please contact our trust support team.' ?>
                <div style="margin-top:6px">
                    <a href="<?= h(url('contact.php')) ?>" style="color:#007185;text-decoration:none;font-weight:600">
                        <?= is_telugu() ? 'సహాయ కేంద్రాన్ని సంప్రదించండి →' : 'Contact Support & Help Desk →' ?>
                    </a>
                </div>
            </div>

        <?php elseif ($step === 'otp'): ?>
            <!-- ════════════════════════════════════════════════════════════════
                 STEP 2: VERIFICATION OTP
                 ════════════════════════════════════════════════════════════════ -->
            <h1 class="amz-auth-title" style="margin-bottom:8px">
                <?= is_telugu() ? 'ధృవీకరణ అవసరం' : 'Verification required' ?>
            </h1>
            <p style="font-size:13px;color:#334155;line-height:1.5;margin-bottom:14px">
                <?= is_telugu()
                    ? 'మీ భద్రత కొరకు, మేము 6-అంకెల వన్-టైమ్ పాస్‌వర్డ్ (OTP) పంపాము:'
                    : "To secure your account, we've sent a 6-digit One-Time Password (OTP) to:" ?>
            </p>

            <!-- Destination Card with Masking -->
            <div class="fp-dest-box">
                <div class="fp-dest-info">
                    <span class="fp-dest-icon"><?= ($sessionData['channel'] ?? '') === 'email' ? '✉️' : '📱' ?></span>
                    <div>
                        <div style="font-size:11px;color:#64748b;font-weight:600;text-transform:uppercase">
                            <?= ($sessionData['channel'] ?? '') === 'email' ? 'Email Address' : 'Mobile Number' ?>
                        </div>
                        <div class="fp-dest-text"><?= h(mask_destination((string)($sessionData['destination'] ?? ''))) ?></div>
                    </div>
                </div>
                <span style="font-size:11px;background:#dcfce7;color:#15803d;font-weight:700;padding:3px 8px;border-radius:12px;display:flex;align-items:center;gap:4px">
                    🔒 <?= is_telugu() ? 'సురక్షితం' : 'Protected' ?>
                </span>
            </div>

            <!-- Optional Channel Switcher Button -->
            <?php if ($canSwitch): ?>
                <div class="fp-channel-switch">
                    <form action="<?= h(url('actions/process-forgot-password.php')) ?>" method="post" style="margin:0">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="step" value="switch_channel">
                        <input type="hidden" name="target_channel" value="<?= h($switchTargetChannel) ?>">
                        <button type="submit" class="fp-channel-switch-btn">
                            <span>🔄</span> <?= h($switchTargetLabel) ?>
                        </button>
                    </form>
                </div>
            <?php endif; ?>

            <!-- Enhanced In-Card OTP Delivery & Auto-fill Helper (Localhost & WhatsApp) -->
            <?php render_otp_helper_box('#otp_hidden'); ?>

            <!-- Dynamic Error / Notice Banner -->
            <div id="otp-inline-alert" class="fp-inline-alert"></div>

            <form id="otp-verify-form" action="<?= h(url('actions/process-forgot-password.php')) ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="step" value="verify_otp">
                <input type="hidden" name="otp" id="otp_hidden" required>

                <div style="margin-bottom:12px">
                    <label class="amz-auth-label" style="text-align:center;margin-bottom:8px">
                        <?= is_telugu() ? '6 అంకెల OTP కోడ్‌ని నమోదు చేయండి' : 'Enter 6-digit verification code' ?>
                    </label>

                    <!-- Segmented 6-digit Inputs -->
                    <div class="otp-boxes-group" id="otp-boxes-container">
                        <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="0" autocomplete="off" autofocus>
                        <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="1" autocomplete="off">
                        <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="2" autocomplete="off">
                        <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="3" autocomplete="off">
                        <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="4" autocomplete="off">
                        <input type="text" class="otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="5" autocomplete="off">
                    </div>
                </div>

                <!-- Live Timers Row -->
                <div class="fp-timers-row">
                    <div class="fp-expiry-badge">
                        <span>⏱️</span>
                        <span><?= is_telugu() ? 'గడువు:' : 'Expires:' ?> <strong id="otp-expiry-clock"><?= sprintf('%02d:%02d', floor($otpExpiresIn / 60), $otpExpiresIn % 60) ?></strong></span>
                    </div>

                    <div>
                        <button type="button" id="btn-resend-trigger" class="fp-resend-btn" <?= $resendCooldown > 0 ? 'disabled' : '' ?>>
                            <span id="resend-label">
                                <?php if ($resendCooldown > 0): ?>
                                    <?= is_telugu() ? "మరలా కోడ్ ({$resendCooldown}s)" : "Resend in {$resendCooldown}s" ?>
                                <?php else: ?>
                                    ↻ <?= is_telugu() ? 'మరలా కోడ్ పంపండి' : 'Resend code' ?>
                                <?php endif; ?>
                            </span>
                        </button>
                    </div>
                </div>

                <button type="submit" id="btn-submit-otp" class="amz-auth-submit">
                    <span id="btn-submit-text"><?= is_telugu() ? 'కోడ్‌ని ధృవీకరించండి →' : 'Verify Code & Continue →' ?></span>
                </button>
            </form>

            <!-- Hidden Standalone Form for Resending OTP -->
            <form id="resend-form" action="<?= h(url('actions/process-forgot-password.php')) ?>" method="post" style="display:none">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="step" value="resend_otp">
            </form>

            <div style="margin-top:20px;text-align:center;border-top:1px solid #e2e8f0;padding-top:14px">
                <a href="<?= h(url('forgot-password.php?step=identify')) ?>" style="color:#565959;font-size:12.5px;text-decoration:none">
                    ← <?= is_telugu() ? 'ఇతర నంబర్ లేదా ఈమెయిల్ నమోదు చేయండి' : 'Change mobile number or email' ?>
                </a>
            </div>

        <?php elseif ($step === 'new_password'): ?>
            <!-- ════════════════════════════════════════════════════════════════
                 STEP 3: CREATE NEW PASSWORD
                 ════════════════════════════════════════════════════════════════ -->
            <h1 class="amz-auth-title" style="margin-bottom:8px">
                <?= is_telugu() ? 'కొత్త పాస్‌వర్డ్‌ని సృష్టించండి' : 'Create new password' ?>
            </h1>
            <p style="font-size:13px;color:#475569;line-height:1.5;margin-bottom:18px">
                <?= is_telugu()
                    ? 'మీ గుర్తింపు ధృవీకరించబడింది. భవిష్యత్తు లాగిన్‌ల కోసం బలమైన కొత్త పాస్‌వర్డ్‌ని ఎంచుకోండి.'
                    : "Identity verified! Please set a strong, memorable new password for your account." ?>
            </p>

            <form action="<?= h(url('actions/process-forgot-password.php')) ?>" method="post" id="reset-pwd-form">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="step" value="reset_password">
                <input type="hidden" name="reset_token" value="<?= h($sessionData['reset_token'] ?? '') ?>">

                <!-- New Password Field -->
                <div style="margin-bottom:12px">
                    <label for="new_password" class="amz-auth-label">
                        <?= is_telugu() ? 'కొత్త పాస్‌వర్డ్' : 'New password' ?>
                    </label>
                    <div style="position:relative">
                        <input type="password" name="new_password" id="new_password" class="amz-auth-input" 
                               minlength="6" placeholder="<?= is_telugu() ? 'కనీసం 6 అక్షరాలు' : 'At least 6 characters' ?>" 
                               style="padding-right:42px;margin-bottom:0" required autofocus autocomplete="new-password">
                        <button type="button" onclick="togglePwd('new_password', this)" 
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;color:#64748b" 
                                title="Show or hide password" aria-label="Show password">
                            👁️
                        </button>
                    </div>

                    <!-- Password Strength Meter -->
                    <div class="fp-strength-meter">
                        <div class="fp-strength-track">
                            <div class="fp-strength-segment" id="str-seg-1"></div>
                            <div class="fp-strength-segment" id="str-seg-2"></div>
                            <div class="fp-strength-segment" id="str-seg-3"></div>
                            <div class="fp-strength-segment" id="str-seg-4"></div>
                        </div>
                        <div class="fp-strength-label">
                            <span><?= is_telugu() ? 'పాస్‌వర్డ్ బలం:' : 'Password strength:' ?></span>
                            <span id="str-text" class="fp-strength-text" style="color:#94a3b8">
                                <?= is_telugu() ? 'నమోదు చేయండి' : 'Enter password' ?>
                            </span>
                        </div>
                    </div>

                    <!-- Dynamic Requirements Checklist -->
                    <ul class="fp-pwd-checklist">
                        <li class="fp-checklist-item" id="req-len">
                            <span class="icon">○</span>
                            <span><?= is_telugu() ? 'కనీసం 6 అక్షరాలు' : 'At least 6 chars' ?></span>
                        </li>
                        <li class="fp-checklist-item" id="req-num">
                            <span class="icon">○</span>
                            <span><?= is_telugu() ? 'కనీసం 1 సంఖ్య (0-9)' : 'At least 1 number' ?></span>
                        </li>
                        <li class="fp-checklist-item" id="req-case">
                            <span class="icon">○</span>
                            <span><?= is_telugu() ? 'పెద్ద &amp; చిన్న అక్షరాలు' : 'Mixed case letters' ?></span>
                        </li>
                        <li class="fp-checklist-item" id="req-sym">
                            <span class="icon">○</span>
                            <span><?= is_telugu() ? 'ప్రత్యేక చిహ్నం (!@#$)' : 'Special character' ?></span>
                        </li>
                    </ul>
                </div>

                <!-- Confirm Password Field -->
                <div style="margin-bottom:20px">
                    <label for="confirm_password" class="amz-auth-label">
                        <?= is_telugu() ? 'పాస్‌వర్డ్‌ను తిరిగి నమోదు చేయండి' : 'Re-enter password' ?>
                    </label>
                    <div style="position:relative">
                        <input type="password" name="confirm_password" id="confirm_password" class="amz-auth-input" 
                               minlength="6" placeholder="••••••••" style="padding-right:42px;margin-bottom:0" 
                               required autocomplete="new-password">
                        <button type="button" onclick="togglePwd('confirm_password', this)" 
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;color:#64748b" 
                                title="Show or hide password" aria-label="Show password">
                            👁️
                        </button>
                    </div>
                    <div id="match-status" class="fp-match-badge" style="display:none"></div>
                </div>

                <button type="submit" id="btn-save-pwd" class="amz-auth-submit">
                    <?= is_telugu() ? 'పాస్‌వర్డ్‌ని భద్రపరిచి లాగిన్ అవ్వండి →' : 'Save Changes & Sign In →' ?>
                </button>
            </form>
        <?php endif; ?>

    </div>

    <!-- Back to Sign in link -->
    <div style="text-align:center;margin-top:20px;font-size:13px">
        <a href="<?= h(url('login.php')) ?>" style="color:#007185;text-decoration:none;font-weight:600">
            &larr; <?= is_telugu() ? 'తిరిగి సైన్ ఇన్ పేజీకి' : 'Back to Sign-in' ?>
        </a>
    </div>
</div>

<script>
// Show/Hide Password Toggle
function togglePwd(inputId, btn) {
    var input = document.getElementById(inputId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🔒';
    } else {
        input.type = 'password';
        btn.textContent = '👁️';
    }
}

// ── Step 2: Segmented OTP Input & Timers Controller ──
document.addEventListener('DOMContentLoaded', function() {
    var step = <?= json_encode($step) ?>;
    var isTelugu = <?= json_encode(is_telugu()) ?>;

    if (step === 'otp') {
        var boxes = Array.from(document.querySelectorAll('.otp-digit-box'));
        var hiddenInput = document.getElementById('otp_hidden');
        var form = document.getElementById('otp-verify-form');
        var resendBtn = document.getElementById('btn-resend-trigger');
        var resendForm = document.getElementById('resend-form');
        var inlineAlert = document.getElementById('otp-inline-alert');
        var submitBtn = document.getElementById('btn-submit-otp');
        var submitText = document.getElementById('btn-submit-text');

        function syncHiddenOtp() {
            var val = boxes.map(function(b) { return b.value; }).join('');
            if (hiddenInput) {
                hiddenInput.value = val;
            }
            return val;
        }

        // Segmented box typing navigation
        boxes.forEach(function(box, idx) {
            box.addEventListener('input', function(e) {
                var val = box.value.replace(/\D/g, '');
                box.value = val ? val.slice(-1) : '';

                if (box.value) {
                    box.classList.add('filled');
                    if (idx < boxes.length - 1) {
                        boxes[idx + 1].focus();
                    }
                } else {
                    box.classList.remove('filled');
                }

                var fullCode = syncHiddenOtp();
                if (fullCode.length === 6) {
                    // All 6 digits entered
                    submitBtn.focus();
                }
            });

            box.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace') {
                    if (!box.value && idx > 0) {
                        boxes[idx - 1].focus();
                        boxes[idx - 1].value = '';
                        boxes[idx - 1].classList.remove('filled');
                        syncHiddenOtp();
                        e.preventDefault();
                    } else if (box.value) {
                        box.value = '';
                        box.classList.remove('filled');
                        syncHiddenOtp();
                        e.preventDefault();
                    }
                } else if (e.key === 'ArrowLeft' && idx > 0) {
                    boxes[idx - 1].focus();
                } else if (e.key === 'ArrowRight' && idx < boxes.length - 1) {
                    boxes[idx + 1].focus();
                }
            });

            // Clipboard paste handling
            box.addEventListener('paste', function(e) {
                e.preventDefault();
                var text = (e.clipboardData || window.clipboardData).getData('text');
                var digits = text.replace(/\D/g, '').slice(0, 6);
                if (digits) {
                    for (var i = 0; i < 6; i++) {
                        if (boxes[i]) {
                            boxes[i].value = digits[i] || '';
                            if (digits[i]) {
                                boxes[i].classList.add('filled');
                            } else {
                                boxes[i].classList.remove('filled');
                            }
                        }
                    }
                    syncHiddenOtp();
                    if (digits.length >= 6) {
                        submitBtn.focus();
                    } else if (boxes[digits.length]) {
                        boxes[digits.length].focus();
                    }
                }
            });
        });

        // Form submission with AJAX and graceful fallback
        if (form) {
            form.addEventListener('submit', function(e) {
                var code = syncHiddenOtp();
                if (code.length !== 6) {
                    e.preventDefault();
                    showInlineAlert(
                        isTelugu ? 'దయచేసి పూర్తి 6-అంకెల కోడ్‌ని నమోదు చేయండి.' : 'Please enter the complete 6-digit code.', 
                        'error'
                    );
                    var firstEmpty = boxes.find(function(b) { return !b.value; });
                    if (firstEmpty) firstEmpty.focus();
                    return;
                }

                // Attempt AJAX submission for smooth UX
                e.preventDefault();
                submitBtn.disabled = true;
                submitText.textContent = isTelugu ? 'ధృవీకరిస్తోంది...' : 'Verifying...';

                var formData = new FormData(form);
                formData.append('format', 'json');

                fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data.success) {
                        showInlineAlert(data.message || (isTelugu ? 'ధృవీకరించబడింది! రీడైరెక్ట్ అవుతోంది...' : 'Verified! Redirecting...'), 'success');
                        window.location.href = data.redirect || '<?= h(url("forgot-password.php?step=new_password")) ?>';
                    } else {
                        submitBtn.disabled = false;
                        submitText.textContent = isTelugu ? 'కోడ్‌ని ధృవీకరించండి →' : 'Verify Code & Continue →';
                        var msg = data.message || (isTelugu ? 'తప్పు కోడ్. మళ్ళీ ప్రయత్నించండి.' : 'Incorrect code. Please try again.');
                        if (data.attempts_left !== undefined && data.attempts_left > 0) {
                            msg += ' (' + (isTelugu ? data.attempts_left + ' ప్రయత్నాలు మిగిలి ఉన్నాయి' : data.attempts_left + ' attempt' + (data.attempts_left === 1 ? '' : 's') + ' remaining') + ')';
                        }
                        showInlineAlert(msg, 'error');
                        // Clear boxes
                        boxes.forEach(function(b) { b.value = ''; b.classList.remove('filled'); });
                        syncHiddenOtp();
                        boxes[0].focus();
                    }
                })
                .catch(function() {
                    // Network or server error -> fallback to standard form submit
                    form.submit();
                });
            });
        }

        function showInlineAlert(msg, type) {
            if (!inlineAlert) return;
            inlineAlert.className = 'fp-inline-alert ' + type;
            inlineAlert.textContent = msg;
            inlineAlert.style.display = 'block';
        }

        // Live Resend Cooldown Countdown
        var resendCooldown = <?= (int)$resendCooldown ?>;
        var resendLabel = document.getElementById('resend-label');

        function updateResendTimer() {
            if (resendCooldown > 0) {
                if (resendBtn) resendBtn.disabled = true;
                if (resendLabel) {
                    resendLabel.textContent = isTelugu ? 'మరలా కోడ్ (' + resendCooldown + 's)' : 'Resend in ' + resendCooldown + 's';
                }
                resendCooldown--;
                setTimeout(updateResendTimer, 1000);
            } else {
                if (resendBtn) resendBtn.disabled = false;
                if (resendLabel) {
                    resendLabel.textContent = isTelugu ? '↻ మరలా కోడ్ పంపండి' : '↻ Resend code';
                }
            }
        }
        if (resendCooldown > 0) {
            updateResendTimer();
        }

        // Resend Button Click Handler
        if (resendBtn) {
            resendBtn.addEventListener('click', function() {
                if (resendBtn.disabled) return;
                resendBtn.disabled = true;
                if (resendLabel) resendLabel.textContent = isTelugu ? 'పంపుతోంది...' : 'Sending...';

                var formData = new FormData(resendForm);
                formData.append('format', 'json');

                fetch(resendForm.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data.success) {
                        showInlineAlert(data.message, 'success');
                        resendCooldown = data.cooldown_seconds || 60;
                        updateResendTimer();
                        // Reset expiry clock if returned
                        if (data.expiration_seconds) {
                            otpExpiresIn = data.expiration_seconds;
                        }
                    } else {
                        showInlineAlert(data.message, 'error');
                        resendBtn.disabled = false;
                    }
                })
                .catch(function() {
                    resendForm.submit();
                });
            });
        }

        // Live OTP Expiry Clock
        var otpExpiresIn = <?= (int)$otpExpiresIn ?>;
        var expiryClock = document.getElementById('otp-expiry-clock');

        function updateExpiryClock() {
            if (otpExpiresIn > 0) {
                var m = Math.floor(otpExpiresIn / 60);
                var s = otpExpiresIn % 60;
                var str = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
                if (expiryClock) expiryClock.textContent = str;
                otpExpiresIn--;
                setTimeout(updateExpiryClock, 1000);
            } else {
                if (expiryClock) {
                    expiryClock.textContent = isTelugu ? 'గడువు ముగిసింది' : 'Expired';
                    expiryClock.style.color = '#dc2626';
                }
                showInlineAlert(
                    isTelugu ? 'ఈ కోడ్ గడువు ముగిసింది. దయచేసి కొత్త కోడ్ పంపమని అభ్యర్థించండి.' : 'This verification code has expired. Please request a new code.', 
                    'error'
                );
            }
        }
        if (otpExpiresIn > 0) {
            updateExpiryClock();
        }
    }

    // ── Step 3: Password Strength & Match Controller ──
    if (step === 'new_password') {
        var pwdInput = document.getElementById('new_password');
        var confirmInput = document.getElementById('confirm_password');
        var matchStatus = document.getElementById('match-status');
        var saveBtn = document.getElementById('btn-save-pwd');

        var seg1 = document.getElementById('str-seg-1');
        var seg2 = document.getElementById('str-seg-2');
        var seg3 = document.getElementById('str-seg-3');
        var seg4 = document.getElementById('str-seg-4');
        var strText = document.getElementById('str-text');

        var reqLen = document.getElementById('req-len');
        var reqNum = document.getElementById('req-num');
        var reqCase = document.getElementById('req-case');
        var reqSym = document.getElementById('req-sym');

        function evaluatePassword() {
            var pwd = pwdInput ? pwdInput.value : '';
            var conf = confirmInput ? confirmInput.value : '';

            // Criteria
            var hasLen = pwd.length >= 6;
            var hasNum = /\d/.test(pwd);
            var hasCase = /[a-z]/.test(pwd) && /[A-Z]/.test(pwd);
            var hasSym = /[^a-zA-Z0-9]/.test(pwd);

            // Update checklist items
            updateChecklist(reqLen, hasLen);
            updateChecklist(reqNum, hasNum);
            updateChecklist(reqCase, hasCase);
            updateChecklist(reqSym, hasSym);

            // Calculate score (0-4)
            var score = 0;
            if (pwd.length >= 6) score++;
            if (pwd.length >= 8) score++;
            if (hasNum) score++;
            if (hasCase || hasSym) score++;
            if (pwd.length >= 10 && hasCase && hasNum && hasSym) score = 4;

            // Render strength bars
            var colors = ['#e2e8f0', '#ef4444', '#f97316', '#eab308', '#16a34a'];
            var labels = [
                isTelugu ? 'నమోదు చేయండి' : 'Enter password',
                isTelugu ? 'బలహీనం' : 'Weak',
                isTelugu ? 'మధ్యస్థం' : 'Fair',
                isTelugu ? 'మంచిది' : 'Good',
                isTelugu ? 'చాలా బలమైనది' : 'Strong'
            ];

            seg1.style.background = score >= 1 ? colors[score] : '#e2e8f0';
            seg2.style.background = score >= 2 ? colors[score] : '#e2e8f0';
            seg3.style.background = score >= 3 ? colors[score] : '#e2e8f0';
            seg4.style.background = score >= 4 ? colors[score] : '#e2e8f0';

            strText.textContent = labels[score];
            strText.style.color = score > 0 ? colors[score] : '#94a3b8';

            // Match confirmation
            if (!conf) {
                matchStatus.style.display = 'none';
            } else if (pwd === conf) {
                matchStatus.style.display = 'flex';
                matchStatus.className = 'fp-match-badge matched';
                matchStatus.innerHTML = '✓ ' + (isTelugu ? 'పాస్‌వర్డ్‌లు సరిపోలాయి' : 'Passwords match');
            } else {
                matchStatus.style.display = 'flex';
                matchStatus.className = 'fp-match-badge mismatch';
                matchStatus.innerHTML = '✗ ' + (isTelugu ? 'పాస్‌వర్డ్‌లు సరిపోలడం లేదు' : 'Passwords do not match');
            }
        }

        function updateChecklist(el, isValid) {
            if (!el) return;
            if (isValid) {
                el.classList.add('valid');
                el.querySelector('.icon').textContent = '✓';
            } else {
                el.classList.remove('valid');
                el.querySelector('.icon').textContent = '○';
            }
        }

        if (pwdInput) {
            pwdInput.addEventListener('input', evaluatePassword);
        }
        if (confirmInput) {
            confirmInput.addEventListener('input', evaluatePassword);
        }
    }
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>

