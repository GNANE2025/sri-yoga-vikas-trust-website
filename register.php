<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/otp_service.php';

$pageTitle = is_telugu() ? 'సభ్యుల నమోదు & ధృవీకరణ' : 'Member Registration & Verification';
$pageDescription = 'Create a verified account to join the Sri Yoga Vikas Trust yoga community with secure OTP verification.';
require __DIR__ . '/includes/header.php';
$flash = consume_flash();
$currentMember = get_member();

if ($currentMember) {
    header('Location: ' . url('login.php'), true, 303);
    exit;
}

$sessionData = $_SESSION['reg_otp'] ?? null;
$step = $_GET['step'] ?? ($sessionData['step'] ?? 'details');

// Sanity check step transitions
if ($step === 'otp' && empty($sessionData['destination'])) {
    $step = 'details';
}

$now = time();
$resendCooldown = max(0, (int)($sessionData['resend_available_at'] ?? 0) - $now);
$otpExpiresIn = max(0, (int)($sessionData['expires_at'] ?? 0) - $now);

// Channel switching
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
/* ── Registration OTP Wizard Styles ── */
.reg-steps-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 24px;
    gap: 8px;
}
.reg-step-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #94a3b8;
}
.reg-step-item.active { color: #166534; }
.reg-step-item.completed { color: #15803d; }
.reg-step-num {
    width: 22px; height: 22px; border-radius: 50%;
    background: #f1f5f9; color: #64748b;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 800;
}
.reg-step-item.active .reg-step-num {
    background: #166534; color: #fff;
    box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.15);
}
.reg-step-item.completed .reg-step-num {
    background: #dcfce7; color: #15803d;
}
.reg-step-sep {
    width: 24px; height: 2px; background: #e2e8f0; border-radius: 1px;
}

/* Destination Pill */
.reg-dest-box {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border: 1.5px solid #e2e8f0; border-radius: 12px;
    padding: 12px 16px; margin-bottom: 16px;
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
}
.reg-dest-info { display: flex; align-items: center; gap: 12px; }
.reg-dest-icon { font-size: 22px; line-height: 1; flex-shrink: 0; }
.reg-dest-text { font-size: 14px; font-weight: 700; color: #0f172a; letter-spacing: 0.5px; }

/* Channel Switch */
.reg-channel-switch { margin-bottom: 16px; text-align: center; }
.reg-channel-switch-btn {
    display: inline-flex; align-items: center; gap: 6px;
    background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 20px;
    padding: 6px 14px; color: #166534; font-size: 12px; font-weight: 600;
    text-decoration: none; cursor: pointer; transition: all 0.2s ease;
}
.reg-channel-switch-btn:hover { background: #dcfce7; border-color: #86efac; transform: translateY(-1px); }

/* 6-Digit Segmented OTP Input */
.reg-otp-boxes-group {
    display: flex; gap: 10px; justify-content: center; margin: 16px 0 20px;
}
.reg-otp-digit-box {
    width: 48px; height: 56px; font-size: 26px; font-weight: 800;
    text-align: center;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    color: #14532d; background: #fff;
    border: 2px solid #cbd5e1; border-radius: 10px;
    outline: none; transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.reg-otp-digit-box:focus {
    border-color: #16a34a;
    box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.18);
    background: #f0fdf4;
    transform: translateY(-2px);
}
.reg-otp-digit-box.filled {
    border-color: #166534; background: #ffffff;
}
.reg-otp-digit-box.shake {
    animation: otpShake 0.4s ease-in-out;
    border-color: #ef4444; background: #fef2f2;
}

@keyframes otpShake {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-6px); }
    40%, 80% { transform: translateX(6px); }
}

/* Timers Row */
.reg-timers-row {
    display: flex; align-items: center; justify-content: space-between;
    font-size: 12.5px; color: #64748b; margin-bottom: 20px; padding: 0 4px;
}
.reg-expiry-badge {
    display: inline-flex; align-items: center; gap: 5px;
    color: #b45309; font-weight: 600;
}
.reg-resend-btn {
    background: none; border: none; padding: 4px 8px;
    color: #166534; font-size: 12.5px; font-weight: 700;
    cursor: pointer; text-decoration: none;
    display: inline-flex; align-items: center; gap: 4px;
    border-radius: 6px; transition: all 0.15s ease;
}
.reg-resend-btn:disabled { color: #94a3b8; cursor: not-allowed; opacity: 0.8; }
.reg-resend-btn:not(:disabled):hover { background: #f0fdf4; color: #15803d; }

/* Inline Alert */
.reg-inline-alert {
    border-radius: 10px; padding: 12px 16px; font-size: 13px; font-weight: 600;
    margin-bottom: 16px; display: none; line-height: 1.45;
}
.reg-inline-alert.error {
    background: #fef2f2; border: 1.5px solid #fca5a5; color: #991b1b;
}
.reg-inline-alert.success {
    background: #f0fdf4; border: 1.5px solid #86efac; color: #166534;
}

/* Password Strength Meter */
.reg-strength-meter { margin-top: 8px; margin-bottom: 14px; }
.reg-strength-track {
    height: 6px; background: #e2e8f0; border-radius: 3px;
    overflow: hidden; display: flex; gap: 3px;
}
.reg-strength-segment {
    flex: 1; height: 100%; background: #e2e8f0; transition: background 0.25s ease;
}
.reg-strength-label {
    display: flex; align-items: center; justify-content: space-between;
    font-size: 11.5px; margin-top: 5px; color: #64748b;
}
.reg-strength-text { font-weight: 700; }
.reg-pwd-checklist {
    list-style: none; padding: 0; margin: 6px 0 14px;
    display: grid; grid-template-columns: 1fr 1fr; gap: 5px;
}
.reg-checklist-item {
    font-size: 11.5px; color: #64748b;
    display: flex; align-items: center; gap: 5px;
}
.reg-checklist-item.valid { color: #166534; font-weight: 600; }
.reg-checklist-item .icon { font-size: 12px; }

/* Success animation */
@keyframes regSuccessPop {
    0% { transform: scale(0.5); opacity: 0; }
    60% { transform: scale(1.1); }
    100% { transform: scale(1); opacity: 1; }
}
.reg-success-icon {
    font-size: 64px; display: block; text-align: center;
    animation: regSuccessPop 0.5s ease-out;
}
</style>

<!-- Flash Toast -->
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

        <!-- Progress Steps -->
        <div class="reg-steps-nav" aria-label="Registration Progress">
            <div class="reg-step-item <?= $step === 'details' ? 'active' : 'completed' ?>">
                <span class="reg-step-num"><?= $step === 'details' ? '1' : '✓' ?></span>
                <span><?= is_telugu() ? 'వివరాలు' : 'Details' ?></span>
            </div>
            <div class="reg-step-sep"></div>
            <div class="reg-step-item <?= $step === 'otp' ? 'active' : ($step === 'success' ? 'completed' : '') ?>">
                <span class="reg-step-num"><?= $step === 'success' ? '✓' : '2' ?></span>
                <span><?= is_telugu() ? 'OTP ధృవీకరణ' : 'Verify OTP' ?></span>
            </div>
            <div class="reg-step-sep"></div>
            <div class="reg-step-item <?= $step === 'success' ? 'active' : '' ?>">
                <span class="reg-step-num">3</span>
                <span><?= is_telugu() ? 'ఖాతా' : 'Account' ?></span>
            </div>
        </div>

        <?php if ($step === 'details'): ?>
            <!-- ════════════════════════════════════════════════════════════════
                 STEP 1: ENTER DETAILS
                 ════════════════════════════════════════════════════════════════ -->
            <h1 class="amz-auth-title" style="margin-bottom:8px">
                <?= is_telugu() ? 'ఖాతా సృష్టించండి' : 'Create account' ?>
            </h1>
            <p style="font-size:13px;color:#334155;line-height:1.5;margin-bottom:18px">
                <?= is_telugu()
                    ? 'మీ వివరాలను నమోదు చేయండి. ధృవీకరణ కోసం మీకు 6-అంకెల OTP కోడ్ పంపబడుతుంది.'
                    : 'Enter your details below. We\'ll send you a 6-digit OTP code to verify your identity before creating your account.' ?>
            </p>

            <form action="<?= h(url('actions/process-register-otp.php')) ?>" method="post" id="reg-details-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="step" value="send_otp">
                <?php if (!empty($_GET['redirect'])): ?>
                    <input type="hidden" name="redirect" value="<?= h($_GET['redirect']) ?>">
                <?php endif; ?>

                <div style="margin-bottom:14px">
                    <label for="full_name" class="amz-auth-label">
                        <?= is_telugu() ? 'పూర్తి పేరు' : 'Your name' ?> <span style="color:#dc2626">*</span>
                    </label>
                    <input type="text" name="full_name" id="full_name" class="amz-auth-input" 
                           placeholder="<?= is_telugu() ? 'ఉదా: రమేష్ కుమార్' : 'First and last name' ?>" 
                           autocomplete="name" required maxlength="100" autofocus
                           value="<?= h($_GET['name'] ?? '') ?>">
                </div>

                <div style="margin-bottom:14px">
                    <label for="email" class="amz-auth-label">
                        <?= is_telugu() ? 'ఈమెయిల్ చిరునామా' : 'Email' ?> <span style="color:#dc2626">*</span>
                    </label>
                    <input type="email" name="email" id="email" class="amz-auth-input" 
                           placeholder="name@example.com" 
                           autocomplete="email" required maxlength="254"
                           value="<?= h($_GET['email'] ?? '') ?>">
                </div>

                <div style="margin-bottom:14px">
                    <label for="phone" class="amz-auth-label">
                        <?= is_telugu() ? 'మొబైల్ ఫోన్ నంబర్' : 'Mobile number' ?>
                        <span style="font-size:11px;color:#64748b;font-weight:400">(<?= is_telugu() ? 'WhatsApp OTP కోసం' : 'for WhatsApp OTP' ?>)</span>
                    </label>
                    <input type="tel" name="phone" id="phone" class="amz-auth-input" 
                           placeholder="e.g. 9876543210" 
                           autocomplete="tel" maxlength="40"
                           value="<?= h($_GET['phone'] ?? '') ?>">
                </div>

                <div style="margin-bottom:12px">
                    <label for="reg_password" class="amz-auth-label">
                        <?= is_telugu() ? 'పాస్‌వర్డ్' : 'Password' ?> <span style="color:#dc2626">*</span>
                    </label>
                    <div style="position:relative">
                        <input type="password" name="password" id="reg_password" class="amz-auth-input" 
                               placeholder="<?= is_telugu() ? 'కనీసం 6 అక్షరాలు' : 'At least 6 characters' ?>" 
                               autocomplete="new-password" required minlength="6"
                               style="padding-right:42px;margin-bottom:0">
                        <button type="button" onclick="toggleRegPwd('reg_password', this)" 
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;color:#64748b" 
                                title="Show or hide password" aria-label="Show password">
                            👁️
                        </button>
                    </div>

                    <!-- Password Strength Meter -->
                    <div class="reg-strength-meter">
                        <div class="reg-strength-track">
                            <div class="reg-strength-segment" id="reg-seg-1"></div>
                            <div class="reg-strength-segment" id="reg-seg-2"></div>
                            <div class="reg-strength-segment" id="reg-seg-3"></div>
                            <div class="reg-strength-segment" id="reg-seg-4"></div>
                        </div>
                        <div class="reg-strength-label">
                            <span><?= is_telugu() ? 'పాస్‌వర్డ్ బలం:' : 'Password strength:' ?></span>
                            <span id="reg-str-text" class="reg-strength-text" style="color:#94a3b8">
                                <?= is_telugu() ? 'నమోదు చేయండి' : 'Enter password' ?>
                            </span>
                        </div>
                    </div>

                    <ul class="reg-pwd-checklist">
                        <li class="reg-checklist-item" id="reg-req-len">
                            <span class="icon">○</span>
                            <span><?= is_telugu() ? 'కనీసం 6 అక్షరాలు' : 'At least 6 chars' ?></span>
                        </li>
                        <li class="reg-checklist-item" id="reg-req-num">
                            <span class="icon">○</span>
                            <span><?= is_telugu() ? 'కనీసం 1 సంఖ్య' : 'At least 1 number' ?></span>
                        </li>
                        <li class="reg-checklist-item" id="reg-req-case">
                            <span class="icon">○</span>
                            <span><?= is_telugu() ? 'పెద్ద & చిన్న అక్షరాలు' : 'Mixed case letters' ?></span>
                        </li>
                        <li class="reg-checklist-item" id="reg-req-sym">
                            <span class="icon">○</span>
                            <span><?= is_telugu() ? 'ప్రత్యేక చిహ్నం' : 'Special character' ?></span>
                        </li>
                    </ul>
                </div>

                <div style="margin-bottom:18px">
                    <label for="confirm_password" class="amz-auth-label">
                        <?= is_telugu() ? 'పాస్‌వర్డ్ నిర్ధారించండి' : 'Re-enter password' ?> <span style="color:#dc2626">*</span>
                    </label>
                    <div style="position:relative">
                        <input type="password" name="confirm_password" id="confirm_password" class="amz-auth-input" 
                               placeholder="••••••••" autocomplete="new-password" required minlength="6"
                               style="padding-right:42px;margin-bottom:0">
                        <button type="button" onclick="toggleRegPwd('confirm_password', this)" 
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;color:#64748b" 
                                title="Show or hide password" aria-label="Show password">
                            👁️
                        </button>
                    </div>
                    <div id="reg-match-status" style="font-size:11.5px;font-weight:600;margin-top:4px;display:none;align-items:center;gap:4px"></div>
                </div>

                <button type="submit" class="amz-auth-submit" id="reg-submit-btn">
                    <?= is_telugu() ? 'OTP కోడ్ పొందండి & ధృవీకరించండి →' : 'Continue — Verify with OTP →' ?>
                </button>

                <div style="font-size:12px;color:#565959;margin-top:14px;line-height:1.45">
                    <?= is_telugu()
                        ? 'కొనసాగించడం ద్వారా, మీరు శ్రీ యోగా వికాస్ ట్రస్ట్ '
                        : 'By creating an account, you agree to Sri Yoga Vikas Trust\'s ' ?>
                    <a href="<?= h(url('terms.php')) ?>" style="color:#166534"><?= is_telugu() ? 'నిబంధనలు' : 'Conditions of Use' ?></a>
                    <?= is_telugu() ? ' మరియు ' : ' and ' ?>
                    <a href="<?= h(url('privacy.php')) ?>" style="color:#166534"><?= is_telugu() ? 'గోప్యతా విధానం' : 'Privacy Notice' ?></a><?= is_telugu() ? 'కు అంగీకరిస్తున్నారు.' : '.' ?>
                </div>
            </form>

        <?php elseif ($step === 'otp'): ?>
            <!-- ════════════════════════════════════════════════════════════════
                 STEP 2: OTP VERIFICATION
                 ════════════════════════════════════════════════════════════════ -->
            <h1 class="amz-auth-title" style="margin-bottom:8px">
                <?= is_telugu() ? 'ధృవీకరణ అవసరం' : 'Verification required' ?>
            </h1>
            <p style="font-size:13px;color:#334155;line-height:1.5;margin-bottom:14px">
                <?= is_telugu()
                    ? 'మీ ఖాతాను సురక్షితం చేయడానికి, మేము 6-అంకెల వన్-టైమ్ పాస్‌వర్డ్ (OTP) పంపాము:'
                    : "To verify your identity, we've sent a 6-digit One-Time Password (OTP) to:" ?>
            </p>

            <!-- Destination Card -->
            <div class="reg-dest-box">
                <div class="reg-dest-info">
                    <span class="reg-dest-icon"><?= ($sessionData['channel'] ?? '') === 'email' ? '✉️' : '📱' ?></span>
                    <div>
                        <div style="font-size:11px;color:#64748b;font-weight:600;text-transform:uppercase">
                            <?= ($sessionData['channel'] ?? '') === 'email' ? 'Email Address' : 'Mobile Number' ?>
                        </div>
                        <div class="reg-dest-text"><?= h(mask_destination((string)($sessionData['destination'] ?? ''))) ?></div>
                    </div>
                </div>
                <span style="font-size:11px;background:#dcfce7;color:#15803d;font-weight:700;padding:3px 8px;border-radius:12px;display:flex;align-items:center;gap:4px">
                    🔒 <?= is_telugu() ? 'సురక్షితం' : 'Protected' ?>
                </span>
            </div>

            <!-- Channel Switcher -->
            <?php if ($canSwitch): ?>
                <div class="reg-channel-switch">
                    <form action="<?= h(url('actions/process-register-otp.php')) ?>" method="post" style="margin:0">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="step" value="switch_channel">
                        <input type="hidden" name="target_channel" value="<?= h($switchTargetChannel) ?>">
                        <button type="submit" class="reg-channel-switch-btn">
                            <span>🔄</span> <?= h($switchTargetLabel) ?>
                        </button>
                    </form>
                </div>
            <?php endif; ?>

            <!-- OTP Auto-fill Helper -->
            <?php render_otp_helper_box('#reg_otp_hidden'); ?>

            <!-- Dynamic Error Banner -->
            <div id="reg-otp-inline-alert" class="reg-inline-alert"></div>

            <form id="reg-otp-verify-form" action="<?= h(url('actions/process-register-otp.php')) ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="step" value="verify_otp">
                <input type="hidden" name="otp" id="reg_otp_hidden" required>
                <?php if (!empty($_GET['redirect'])): ?>
                    <input type="hidden" name="redirect" value="<?= h($_GET['redirect']) ?>">
                <?php endif; ?>

                <div style="margin-bottom:12px">
                    <label class="amz-auth-label" style="text-align:center;margin-bottom:8px">
                        <?= is_telugu() ? '6 అంకెల OTP కోడ్‌ని నమోదు చేయండి' : 'Enter 6-digit verification code' ?>
                    </label>

                    <!-- Segmented 6-digit Inputs -->
                    <div class="reg-otp-boxes-group" id="reg-otp-boxes-container">
                        <input type="text" class="reg-otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="0" autocomplete="off" autofocus>
                        <input type="text" class="reg-otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="1" autocomplete="off">
                        <input type="text" class="reg-otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="2" autocomplete="off">
                        <input type="text" class="reg-otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="3" autocomplete="off">
                        <input type="text" class="reg-otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="4" autocomplete="off">
                        <input type="text" class="reg-otp-digit-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-index="5" autocomplete="off">
                    </div>
                </div>

                <!-- Live Timers Row -->
                <div class="reg-timers-row">
                    <div class="reg-expiry-badge">
                        <span>⏱️</span>
                        <span><?= is_telugu() ? 'గడువు:' : 'Expires:' ?> <strong id="reg-otp-expiry-clock"><?= sprintf('%02d:%02d', floor($otpExpiresIn / 60), $otpExpiresIn % 60) ?></strong></span>
                    </div>
                    <div>
                        <button type="button" id="reg-btn-resend-trigger" class="reg-resend-btn" <?= $resendCooldown > 0 ? 'disabled' : '' ?>>
                            <span id="reg-resend-label">
                                <?php if ($resendCooldown > 0): ?>
                                    <?= is_telugu() ? "మరలా కోడ్ ({$resendCooldown}s)" : "Resend in {$resendCooldown}s" ?>
                                <?php else: ?>
                                    ↻ <?= is_telugu() ? 'మరలా కోడ్ పంపండి' : 'Resend code' ?>
                                <?php endif; ?>
                            </span>
                        </button>
                    </div>
                </div>

                <button type="submit" id="reg-btn-submit-otp" class="amz-auth-submit">
                    <span id="reg-btn-submit-text"><?= is_telugu() ? 'ధృవీకరించి ఖాతా సృష్టించండి →' : 'Verify & Create Account →' ?></span>
                </button>
            </form>

            <!-- Hidden Resend Form -->
            <form id="reg-resend-form" action="<?= h(url('actions/process-register-otp.php')) ?>" method="post" style="display:none">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="step" value="resend_otp">
            </form>

            <div style="margin-top:20px;text-align:center;border-top:1px solid #e2e8f0;padding-top:14px">
                <a href="<?= h(url('register.php')) ?>" style="color:#565959;font-size:12.5px;text-decoration:none"
                   onclick="if(confirm('<?= is_telugu() ? 'మీరు వివరాలను మళ్ళీ నమోదు చేయాలి. కొనసాగించాలా?' : 'You will need to re-enter your details. Continue?' ?>')){return true;}else{return false;}">
                    ← <?= is_telugu() ? 'వివరాలు మార్చండి & మళ్ళీ ప్రారంభించండి' : 'Change details & start over' ?>
                </a>
            </div>

        <?php endif; ?>
    </div>

    <!-- Back to Sign in -->
    <div style="text-align:center;margin-top:20px;font-size:13px">
        <span style="color:#565959"><?= is_telugu() ? 'ఇప్పటికే ఖాతా ఉందా?' : 'Already have an account?' ?></span>
        <a href="<?= h(url('login.php' . (!empty($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''))) ?>" style="color:#007185;text-decoration:none;font-weight:600;margin-left:4px">
            <?= is_telugu() ? 'సైన్ ఇన్ చేయండి' : 'Sign in' ?> &rarr;
        </a>
    </div>
</div>

<script>
// Show/Hide Password Toggle
function toggleRegPwd(inputId, btn) {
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

document.addEventListener('DOMContentLoaded', function() {
    var step = <?= json_encode($step) ?>;
    var isTelugu = <?= json_encode(is_telugu()) ?>;

    // ── STEP 1: Password Strength & Match ──
    if (step === 'details') {
        var pwdInput = document.getElementById('reg_password');
        var confirmInput = document.getElementById('confirm_password');
        var matchStatus = document.getElementById('reg-match-status');

        var seg1 = document.getElementById('reg-seg-1');
        var seg2 = document.getElementById('reg-seg-2');
        var seg3 = document.getElementById('reg-seg-3');
        var seg4 = document.getElementById('reg-seg-4');
        var strText = document.getElementById('reg-str-text');

        var reqLen = document.getElementById('reg-req-len');
        var reqNum = document.getElementById('reg-req-num');
        var reqCase = document.getElementById('reg-req-case');
        var reqSym = document.getElementById('reg-req-sym');

        function evaluateRegPassword() {
            var pwd = pwdInput ? pwdInput.value : '';
            var conf = confirmInput ? confirmInput.value : '';

            var hasLen = pwd.length >= 6;
            var hasNum = /\d/.test(pwd);
            var hasCase = /[a-z]/.test(pwd) && /[A-Z]/.test(pwd);
            var hasSym = /[^a-zA-Z0-9]/.test(pwd);

            updateRegChecklist(reqLen, hasLen);
            updateRegChecklist(reqNum, hasNum);
            updateRegChecklist(reqCase, hasCase);
            updateRegChecklist(reqSym, hasSym);

            var score = 0;
            if (pwd.length >= 6) score++;
            if (pwd.length >= 8) score++;
            if (hasNum) score++;
            if (hasCase || hasSym) score++;
            if (pwd.length >= 10 && hasCase && hasNum && hasSym) score = 4;

            var colors = ['#e2e8f0', '#ef4444', '#f97316', '#eab308', '#16a34a'];
            var labels = [
                isTelugu ? 'నమోదు చేయండి' : 'Enter password',
                isTelugu ? 'బలహీనం' : 'Weak',
                isTelugu ? 'మధ్యస్థం' : 'Fair',
                isTelugu ? 'మంచిది' : 'Good',
                isTelugu ? 'చాలా బలమైనది' : 'Strong'
            ];

            if (seg1) seg1.style.background = score >= 1 ? colors[score] : '#e2e8f0';
            if (seg2) seg2.style.background = score >= 2 ? colors[score] : '#e2e8f0';
            if (seg3) seg3.style.background = score >= 3 ? colors[score] : '#e2e8f0';
            if (seg4) seg4.style.background = score >= 4 ? colors[score] : '#e2e8f0';

            if (strText) {
                strText.textContent = labels[score];
                strText.style.color = score > 0 ? colors[score] : '#94a3b8';
            }

            if (matchStatus) {
                if (!conf) {
                    matchStatus.style.display = 'none';
                } else if (pwd === conf) {
                    matchStatus.style.display = 'flex';
                    matchStatus.style.color = '#16a34a';
                    matchStatus.innerHTML = '✓ ' + (isTelugu ? 'పాస్‌వర్డ్‌లు సరిపోలాయి' : 'Passwords match');
                } else {
                    matchStatus.style.display = 'flex';
                    matchStatus.style.color = '#dc2626';
                    matchStatus.innerHTML = '✗ ' + (isTelugu ? 'పాస్‌వర్డ్‌లు సరిపోలడం లేదు' : 'Passwords do not match');
                }
            }
        }

        function updateRegChecklist(el, isValid) {
            if (!el) return;
            if (isValid) {
                el.classList.add('valid');
                el.querySelector('.icon').textContent = '✓';
            } else {
                el.classList.remove('valid');
                el.querySelector('.icon').textContent = '○';
            }
        }

        if (pwdInput) pwdInput.addEventListener('input', evaluateRegPassword);
        if (confirmInput) confirmInput.addEventListener('input', evaluateRegPassword);
    }

    // ── STEP 2: Segmented OTP Input & Timers ──
    if (step === 'otp') {
        var boxes = Array.from(document.querySelectorAll('.reg-otp-digit-box'));
        var hiddenInput = document.getElementById('reg_otp_hidden');
        var form = document.getElementById('reg-otp-verify-form');
        var resendBtn = document.getElementById('reg-btn-resend-trigger');
        var resendForm = document.getElementById('reg-resend-form');
        var inlineAlert = document.getElementById('reg-otp-inline-alert');
        var submitBtn = document.getElementById('reg-btn-submit-otp');
        var submitText = document.getElementById('reg-btn-submit-text');

        function syncRegHiddenOtp() {
            var val = boxes.map(function(b) { return b.value; }).join('');
            if (hiddenInput) hiddenInput.value = val;
            return val;
        }

        // Segmented box typing navigation
        boxes.forEach(function(box, idx) {
            box.addEventListener('input', function(e) {
                var val = box.value.replace(/\D/g, '');
                box.value = val ? val.slice(-1) : '';

                if (box.value) {
                    box.classList.add('filled');
                    if (idx < boxes.length - 1) boxes[idx + 1].focus();
                } else {
                    box.classList.remove('filled');
                }

                var fullCode = syncRegHiddenOtp();
                if (fullCode.length === 6) submitBtn.focus();
            });

            box.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace') {
                    if (!box.value && idx > 0) {
                        boxes[idx - 1].focus();
                        boxes[idx - 1].value = '';
                        boxes[idx - 1].classList.remove('filled');
                        syncRegHiddenOtp();
                        e.preventDefault();
                    } else if (box.value) {
                        box.value = '';
                        box.classList.remove('filled');
                        syncRegHiddenOtp();
                        e.preventDefault();
                    }
                } else if (e.key === 'ArrowLeft' && idx > 0) {
                    boxes[idx - 1].focus();
                } else if (e.key === 'ArrowRight' && idx < boxes.length - 1) {
                    boxes[idx + 1].focus();
                }
            });

            box.addEventListener('paste', function(e) {
                e.preventDefault();
                var text = (e.clipboardData || window.clipboardData).getData('text');
                var digits = text.replace(/\D/g, '').slice(0, 6);
                if (digits) {
                    for (var i = 0; i < 6; i++) {
                        if (boxes[i]) {
                            boxes[i].value = digits[i] || '';
                            if (digits[i]) boxes[i].classList.add('filled');
                            else boxes[i].classList.remove('filled');
                        }
                    }
                    syncRegHiddenOtp();
                    if (digits.length >= 6) submitBtn.focus();
                    else if (boxes[digits.length]) boxes[digits.length].focus();
                }
            });
        });

        // AJAX form submission
        if (form) {
            form.addEventListener('submit', function(e) {
                var code = syncRegHiddenOtp();
                if (code.length !== 6) {
                    e.preventDefault();
                    showRegAlert(isTelugu ? 'దయచేసి పూర్తి 6-అంకెల కోడ్‌ని నమోదు చేయండి.' : 'Please enter the complete 6-digit code.', 'error');
                    var firstEmpty = boxes.find(function(b) { return !b.value; });
                    if (firstEmpty) firstEmpty.focus();
                    return;
                }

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
                        showRegAlert(data.message || (isTelugu ? 'ధృవీకరించబడింది! ఖాతా సృష్టించబడుతోంది...' : 'Verified! Creating your account...'), 'success');
                        submitText.textContent = isTelugu ? 'ఖాతా సృష్టించబడుతోంది...' : 'Creating account...';
                        setTimeout(function() {
                            window.location.href = data.redirect || '<?= h(url("schedule.php")) ?>';
                        }, 800);
                    } else {
                        submitBtn.disabled = false;
                        submitText.textContent = isTelugu ? 'ధృవీకరించి ఖాతా సృష్టించండి →' : 'Verify & Create Account →';
                        var msg = data.message || (isTelugu ? 'తప్పు కోడ్. మళ్ళీ ప్రయత్నించండి.' : 'Incorrect code. Please try again.');
                        if (data.attempts_left !== undefined && data.attempts_left > 0) {
                            msg += ' (' + (isTelugu ? data.attempts_left + ' ప్రయత్నాలు మిగిలి ఉన్నాయి' : data.attempts_left + ' attempt' + (data.attempts_left === 1 ? '' : 's') + ' remaining') + ')';
                        }
                        showRegAlert(msg, 'error');
                        boxes.forEach(function(b) { b.value = ''; b.classList.remove('filled'); });
                        syncRegHiddenOtp();
                        boxes[0].focus();
                    }
                })
                .catch(function() {
                    form.submit();
                });
            });
        }

        function showRegAlert(msg, type) {
            if (!inlineAlert) return;
            inlineAlert.className = 'reg-inline-alert ' + type;
            inlineAlert.textContent = msg;
            inlineAlert.style.display = 'block';
        }

        // Live Resend Cooldown
        var resendCooldown = <?= (int)$resendCooldown ?>;
        var resendLabel = document.getElementById('reg-resend-label');

        function updateRegResendTimer() {
            if (resendCooldown > 0) {
                if (resendBtn) resendBtn.disabled = true;
                if (resendLabel) resendLabel.textContent = isTelugu ? 'మరలా కోడ్ (' + resendCooldown + 's)' : 'Resend in ' + resendCooldown + 's';
                resendCooldown--;
                setTimeout(updateRegResendTimer, 1000);
            } else {
                if (resendBtn) resendBtn.disabled = false;
                if (resendLabel) resendLabel.textContent = isTelugu ? '↻ మరలా కోడ్ పంపండి' : '↻ Resend code';
            }
        }
        if (resendCooldown > 0) updateRegResendTimer();

        // Resend Handler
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
                        showRegAlert(data.message, 'success');
                        resendCooldown = data.cooldown_seconds || 60;
                        updateRegResendTimer();
                        if (data.expiration_seconds) otpExpiresIn = data.expiration_seconds;
                    } else {
                        showRegAlert(data.message, 'error');
                        resendBtn.disabled = false;
                    }
                })
                .catch(function() { resendForm.submit(); });
            });
        }

        // Live OTP Expiry Clock
        var otpExpiresIn = <?= (int)$otpExpiresIn ?>;
        var expiryClock = document.getElementById('reg-otp-expiry-clock');

        function updateRegExpiryClock() {
            if (otpExpiresIn > 0) {
                var m = Math.floor(otpExpiresIn / 60);
                var s = otpExpiresIn % 60;
                var str = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
                if (expiryClock) expiryClock.textContent = str;
                otpExpiresIn--;
                setTimeout(updateRegExpiryClock, 1000);
            } else {
                if (expiryClock) {
                    expiryClock.textContent = isTelugu ? 'గడువు ముగిసింది' : 'Expired';
                    expiryClock.style.color = '#dc2626';
                }
                showRegAlert(
                    isTelugu ? 'ఈ కోడ్ గడువు ముగిసింది. దయచేసి కొత్త కోడ్ పంపమని అభ్యర్థించండి.' : 'This verification code has expired. Please request a new code.',
                    'error'
                );
            }
        }
        if (otpExpiresIn > 0) updateRegExpiryClock();
    }
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
