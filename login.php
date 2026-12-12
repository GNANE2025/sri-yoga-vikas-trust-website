<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/otp_service.php';

$pageTitle = is_telugu() ? 'సభ్యుల లాగిన్ & ఖాతా' : 'Member Account & Login';
$pageDescription = 'Sri Yoga Vikas Trust member account portal, class bookings, and login security.';
require __DIR__ . '/includes/header.php';

$flash = consume_flash();
$currentMember = get_member();
$tab = $_GET['tab'] ?? 'hub'; // 'hub', 'security', 'bookings'
$verifyParam = $_GET['verify'] ?? ''; // 'phone' or 'email'
$pendingVerify = $_SESSION['pending_security_verify'] ?? null;
$mode = $_GET['mode'] ?? 'password'; // 'password', 'otp', 'otp_verify', 'otp_complete'
$loginOtpState = $_SESSION['login_otp_state'] ?? null;
?>

<!-- Flash Toast / Notification -->
<?php if ($flash): ?>
<div class="container" style="max-width:1000px;margin:20px auto 0;padding:0 20px">
    <div class="flash flash--<?= h($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>" style="border-radius:8px">
        <?= h($flash['message']) ?>
    </div>
</div>
<?php endif; ?>

<?php if ($currentMember): 
    $myBookings = get_member_bookings((int)$currentMember['id']);
?>

<div class="amz-container">
    <?php if ($tab === 'security'): ?>
        <!-- ── TAB: LOGIN & SECURITY (Matches Amazon Screenshot 100%) ── -->
        <nav class="amz-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= h(url('login.php')) ?>">Your Account</a> &rsaquo;
            <span style="color:#c45500;font-weight:600">Login &amp; Security</span>
        </nav>

        <h1 class="amz-page-heading">Login &amp; Security</h1>

        <div class="amz-security-card">
            <!-- Row 1: Name -->
            <div class="amz-security-row">
                <div class="amz-security-info">
                    <div class="amz-security-label">Name:</div>
                    <div class="amz-security-value"><?= h($currentMember['full_name']) ?></div>
                    
                    <div class="amz-inline-edit" id="edit-drawer-name">
                        <form action="<?= h(url('actions/update-member-security.php')) ?>" method="post" class="amz-edit-form">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="action" value="update_name">
                            <label for="input_name">New name</label>
                            <input type="text" name="full_name" id="input_name" class="amz-edit-input" value="<?= h($currentMember['full_name']) ?>" required>
                            <div class="amz-edit-actions">
                                <button type="submit" class="amz-btn-save">Save changes</button>
                                <button type="button" class="amz-btn-cancel" onclick="toggleEditDrawer('name')">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div>
                    <button type="button" class="amz-security-btn" onclick="toggleEditDrawer('name')">Edit</button>
                </div>
            </div>

            <!-- Row 2: Primary Mobile Number -->
            <div class="amz-security-row">
                <div class="amz-security-info">
                    <div class="amz-security-label">
                        Primary mobile number:
                        <?php if (!empty($currentMember['phone'])): ?>
                            <?php if (!empty($currentMember['phone_verified'])): ?>
                                <span class="amz-badge amz-badge--verified">✓ Verified</span>
                            <?php else: ?>
                                <span class="amz-badge amz-badge--warning">⚠️ Unverified</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <div class="amz-security-value">
                        <?= !empty($currentMember['phone']) ? h($currentMember['phone']) : '<span style="color:#767676;font-style:italic">Not provided</span>' ?>
                    </div>
                    <div class="amz-security-help">
                        Quickly sign in, easily recover passwords, and receive security notifications with this mobile number.
                    </div>

                    <!-- Inline Edit / OTP Drawer for Mobile -->
                    <div class="amz-inline-edit <?= ($verifyParam === 'phone' || ($pendingVerify['type'] ?? '') === 'phone_verify') ? 'is-active' : '' ?>" id="edit-drawer-phone">
                        <?php if ($verifyParam === 'phone' || ($pendingVerify['type'] ?? '') === 'phone_verify'): ?>
                            <!-- Step 2: Enter 6-digit OTP for Phone -->
                            <form action="<?= h(url('actions/verify-security-otp.php')) ?>" method="post" class="amz-edit-form">
                                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                <input type="hidden" name="type" value="phone_verify">
                                <input type="hidden" name="destination" value="<?= h($pendingVerify['destination'] ?? $currentMember['phone']) ?>">
                                
                                <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:6px">
                                    Enter 6-digit OTP sent to <?= h($pendingVerify['destination'] ?? $currentMember['phone']) ?>
                                </div>
                                <?php render_otp_helper_box('#security_otp_input_phone'); ?>
                                <input type="text" name="otp" id="security_otp_input_phone" class="amz-edit-input amz-otp-digits" 
                                       pattern="\d{6}" maxlength="6" inputmode="numeric" placeholder="••••••" required autofocus>
                                
                                <div class="amz-edit-actions">
                                    <button type="submit" class="amz-btn-save">Verify code &amp; save</button>
                                    <button type="button" class="amz-btn-cancel" onclick="toggleEditDrawer('phone')">Cancel</button>
                                </div>
                            </form>
                        <?php else: ?>
                            <!-- Step 1: Edit number or Request OTP -->
                            <form action="<?= h(url('actions/send-verification-otp.php')) ?>" method="post" class="amz-edit-form">
                                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                <input type="hidden" name="type" value="phone_verify">
                                
                                <label for="input_phone">Mobile phone number</label>
                                <input type="tel" name="destination" id="input_phone" class="amz-edit-input" placeholder="e.g. 9889797463" value="<?= h($currentMember['phone'] ?? '') ?>" required>
                                
                                <div class="amz-edit-actions">
                                    <button type="submit" class="amz-btn-save">Send verification OTP</button>
                                    <button type="button" class="amz-btn-cancel" onclick="toggleEditDrawer('phone')">Cancel</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <button type="button" class="amz-security-btn" onclick="toggleEditDrawer('phone')">
                        <?= empty($currentMember['phone']) ? 'Add' : 'Edit' ?>
                    </button>
                </div>
            </div>

            <!-- Row 3: E-mail -->
            <div class="amz-security-row">
                <div class="amz-security-info">
                    <div class="amz-security-label">
                        E-mail:
                        <?php if (!empty($currentMember['email'])): ?>
                            <?php if (!empty($currentMember['email_verified'])): ?>
                                <span class="amz-badge amz-badge--verified">✓ Verified</span>
                            <?php else: ?>
                                <span class="amz-badge amz-badge--warning">⚠️ Unverified</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <div class="amz-security-value"><?= h($currentMember['email']) ?></div>
                    <div class="amz-security-help">
                        <span class="amz-warning-icon">⚠️</span> For stronger account security, add your email. If there's an unusual sign-in, we can email you and verify that it's really you.
                    </div>

                    <!-- Inline Edit / OTP Drawer for Email -->
                    <div class="amz-inline-edit <?= ($verifyParam === 'email' || ($pendingVerify['type'] ?? '') === 'email_verify') ? 'is-active' : '' ?>" id="edit-drawer-email">
                        <?php if ($verifyParam === 'email' || ($pendingVerify['type'] ?? '') === 'email_verify'): ?>
                            <!-- Step 2: Enter 6-digit OTP for Email -->
                            <form action="<?= h(url('actions/verify-security-otp.php')) ?>" method="post" class="amz-edit-form">
                                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                <input type="hidden" name="type" value="email_verify">
                                <input type="hidden" name="destination" value="<?= h($pendingVerify['destination'] ?? $currentMember['email']) ?>">
                                
                                <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:6px">
                                    Enter 6-digit OTP sent to <?= h($pendingVerify['destination'] ?? $currentMember['email']) ?>
                                </div>
                                <?php render_otp_helper_box('#security_otp_input_email'); ?>
                                <input type="text" name="otp" id="security_otp_input_email" class="amz-edit-input amz-otp-digits" 
                                       pattern="\d{6}" maxlength="6" inputmode="numeric" placeholder="••••••" required autofocus>
                                
                                <div class="amz-edit-actions">
                                    <button type="submit" class="amz-btn-save">Verify code &amp; save</button>
                                    <button type="button" class="amz-btn-cancel" onclick="toggleEditDrawer('email')">Cancel</button>
                                </div>
                            </form>
                        <?php else: ?>
                            <!-- Step 1: Edit email or Request OTP -->
                            <form action="<?= h(url('actions/send-verification-otp.php')) ?>" method="post" class="amz-edit-form">
                                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                <input type="hidden" name="type" value="email_verify">
                                
                                <label for="input_email">New email address</label>
                                <input type="email" name="destination" id="input_email" class="amz-edit-input" value="<?= h($currentMember['email']) ?>" required>
                                
                                <div class="amz-edit-actions">
                                    <button type="submit" class="amz-btn-save">Send verification OTP</button>
                                    <button type="button" class="amz-btn-cancel" onclick="toggleEditDrawer('email')">Cancel</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <button type="button" class="amz-security-btn" onclick="toggleEditDrawer('email')">Edit</button>
                </div>
            </div>

            <!-- Row 4: Passkey (Exact replica from Amazon screenshot) -->
            <div class="amz-security-row">
                <div class="amz-security-info">
                    <div class="amz-security-label">
                        Passkey:
                        <?php if (!empty($currentMember['two_factor_enabled'])): ?>
                            <span class="amz-badge amz-badge--verified">✓ Protection Active</span>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($currentMember['two_factor_enabled'])): ?>
                        <div class="amz-security-value" style="color:#166534;font-weight:600">
                            🛡️ Biometric sign-in &amp; Two-Step Verification is turned ON.
                        </div>
                    <?php endif; ?>
                    <div class="amz-security-help">
                        <span class="amz-warning-icon">⚠️</span> Sign in the same way you unlock your device by using your face, fingerprint or PIN.
                    </div>
                    
                    <div class="amz-inline-edit" id="edit-drawer-passkey">
                        <form action="<?= h(url('actions/update-member-security.php')) ?>" method="post" class="amz-edit-form">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="action" value="toggle_two_factor">
                            <input type="hidden" name="enable" value="<?= empty($currentMember['two_factor_enabled']) ? '1' : '0' ?>">
                            
                            <p style="font-size:13px;color:#334155;line-height:1.5;margin-bottom:12px">
                                Passkeys and Two-Step Verification provide industry-standard security. You can sign in using device biometrics (Windows Hello, Face ID, Fingerprint) or a 6-digit OTP code sent to your primary mobile phone.
                            </p>
                            
                            <div class="amz-edit-actions">
                                <button type="submit" class="amz-btn-save">
                                    <?= empty($currentMember['two_factor_enabled']) ? 'Turn on Passkey Protection' : 'Turn off Passkey Protection' ?>
                                </button>
                                <button type="button" class="amz-btn-cancel" onclick="toggleEditDrawer('passkey')">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div>
                    <button type="button" class="amz-security-btn" onclick="toggleEditDrawer('passkey')">
                        <?= empty($currentMember['two_factor_enabled']) ? 'Set up' : 'Manage' ?>
                    </button>
                </div>
            </div>

            <!-- Row 5: Password -->
            <div class="amz-security-row">
                <div class="amz-security-info">
                    <div class="amz-security-label">Password:</div>
                    <div class="amz-security-value">••••••••••••</div>
                    <div class="amz-security-help">
                        Use a temporary password for apps or devices which don't support passkeys or security codes.
                    </div>
                    <div class="amz-inline-edit" id="edit-drawer-password">
                        <form action="<?= h(url('actions/update-member-security.php')) ?>" method="post" class="amz-edit-form">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="action" value="update_password">
                            
                            <div style="margin-bottom:12px">
                                <label for="current_password">Current password</label>
                                <input type="password" name="current_password" id="current_password" class="amz-edit-input" required>
                            </div>

                            <div style="margin-bottom:12px">
                                <label for="new_password">New password (min 6 characters)</label>
                                <input type="password" name="new_password" id="new_password" class="amz-edit-input" minlength="6" required>
                            </div>

                            <div style="margin-bottom:12px">
                                <label for="confirm_password">Re-enter new password</label>
                                <input type="password" name="confirm_password" id="confirm_password" class="amz-edit-input" minlength="6" required>
                            </div>

                            <div class="amz-edit-actions">
                                <button type="submit" class="amz-btn-save">Save changes</button>
                                <button type="button" class="amz-btn-cancel" onclick="toggleEditDrawer('password')">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div>
                    <button type="button" class="amz-security-btn" onclick="toggleEditDrawer('password')">Edit</button>
                </div>
            </div>

            <!-- Row 6: Compromised account? (Exact replica from Amazon screenshot) -->
            <div class="amz-security-row">
                <div class="amz-security-info">
                    <div class="amz-security-label">Compromised account?</div>
                    <div class="amz-security-help">
                        Take steps, such as making sure that your phone number, email address and passkeys are up to date and signing out of all devices.
                    </div>

                    <div class="amz-inline-edit" id="edit-drawer-compromised">
                        <p style="font-size:13px;color:#334155;line-height:1.5;margin-bottom:14px">
                            If you suspect unauthorized access to your Sri Yoga Vikas member portal, click below to invalidate all existing sessions and sign out immediately across all phones and computers.
                        </p>
                        <form action="<?= h(url('actions/update-member-security.php')) ?>" method="post" style="display:inline">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="action" value="signout_all">
                            <button type="submit" class="amz-security-btn amz-security-btn--danger" style="border-radius:8px">
                                Sign out of all devices &amp; sessions
                            </button>
                        </form>
                    </div>
                </div>
                <div>
                    <button type="button" class="amz-security-btn" onclick="toggleEditDrawer('compromised')">Start</button>
                </div>
            </div>
        </div>

    <?php elseif ($tab === 'bookings'): ?>
        <!-- ── TAB: YOUR BOOKINGS ── -->
        <nav class="amz-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= h(url('login.php')) ?>">Your Account</a> &rsaquo;
            <span style="color:#c45500;font-weight:600">Your Bookings</span>
        </nav>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px">
            <h1 class="amz-page-heading" style="margin:0">Your Class Bookings</h1>
            <a class="button button--primary button--sm" href="<?= h(url('pay.php')) ?>" style="font-size:13px;padding:8px 18px">
                + Book Another Class
            </a>
        </div>

        <?php if (empty($myBookings)): ?>
            <div style="background:#fff;border:1px solid #d5d9d9;border-radius:8px;padding:48px 24px;text-align:center">
                <span style="font-size:48px;display:block;margin-bottom:12px">📅</span>
                <h3 style="font-size:18px;margin-bottom:8px;color:#0f172a">You haven't booked any classes yet</h3>
                <p style="color:#565959;font-size:14px;margin-bottom:20px">Explore our class timetable and reserve your seat with instant UPI pass generation.</p>
                <a class="button button--primary" href="<?= h(url('pay.php')) ?>">Book a Class Now →</a>
            </div>
        <?php else: ?>
            <div style="background:#fff;border:1px solid #d5d9d9;border-radius:8px;overflow:hidden;box-shadow:0 1px 2px rgba(0,0,0,0.03)">
                <div style="overflow-x:auto">
                    <table style="width:100%;border-collapse:collapse;text-align:left;font-size:13.5px">
                        <thead>
                            <tr style="background:#f8fafc;border-bottom:1px solid #d5d9d9;color:#565959;font-size:12px;text-transform:uppercase;letter-spacing:0.05em">
                                <th style="padding:12px 16px">Class &amp; Instructor</th>
                                <th style="padding:12px 16px">Schedule Date &amp; Time</th>
                                <th style="padding:12px 16px;text-align:center">Seats</th>
                                <th style="padding:12px 16px">Seat Status</th>
                                <th style="padding:12px 16px">Payment</th>
                                <th style="padding:12px 16px;text-align:right">Digital Pass</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($myBookings as $b): 
                            $title = is_telugu() && !empty($b['program_title_te']) ? $b['program_title_te'] : ($b['program_title'] ?? 'General Yoga Class');
                            $timeStr = !empty($b['start_time']) ? date('h:i A', strtotime($b['start_time'])) . (!empty($b['end_time']) ? ' – ' . date('h:i A', strtotime($b['end_time'])) : '') : 'Flexible Batch';
                            $dateStr = date('d M Y', strtotime($b['booking_date']));
                            
                            $statusBadge = [
                                'confirmed' => ['bg' => '#dcfce7', 'color' => '#166534', 'label' => 'Confirmed ✓'],
                                'pending' => ['bg' => '#fef3c7', 'color' => '#b45309', 'label' => 'Pending'],
                                'completed' => ['bg' => '#e0f2fe', 'color' => '#0369a1', 'label' => 'Completed'],
                                'cancelled' => ['bg' => '#fee2e2', 'color' => '#b91c1c', 'label' => 'Cancelled'],
                            ];
                            $sb = $statusBadge[$b['status']] ?? ['bg' => '#f1f5f9', 'color' => '#475569', 'label' => ucfirst($b['status'])];

                            $payBadge = [
                                'paid' => ['bg' => '#dcfce7', 'color' => '#166534', 'label' => 'Paid ✓'],
                                'pending_verification' => ['bg' => '#fef3c7', 'color' => '#b45309', 'label' => 'Verifying UTR'],
                                'unpaid' => ['bg' => '#fee2e2', 'color' => '#b91c1c', 'label' => 'Unpaid'],
                            ];
                            $pb = $payBadge[$b['payment_status']] ?? ['bg' => '#f1f5f9', 'color' => '#475569', 'label' => ucfirst($b['payment_status'])];
                        ?>
                            <tr style="border-bottom:1px solid #f1f5f9">
                                <td style="padding:16px">
                                    <strong style="color:#0f172a;font-size:14px"><?= h($title) ?></strong>
                                    <?php if (!empty($b['teacher_name'])): ?>
                                        <div style="font-size:12px;color:#565959;margin-top:2px">👤 <?= h($b['teacher_name']) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($b['booking_ref'])): ?>
                                        <div style="font-size:11px;font-family:monospace;color:#64748b;margin-top:3px"><?= h($b['booking_ref']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:16px;white-space:nowrap">
                                    <strong style="color:#0f172a"><?= h($dateStr) ?></strong>
                                    <div style="font-size:12px;color:#565959;margin-top:2px">⏰ <?= h($timeStr) ?></div>
                                </td>
                                <td style="padding:16px;text-align:center;font-weight:700;color:#0f172a">
                                    <?= (int)$b['number_of_seats'] ?>
                                </td>
                                <td style="padding:16px">
                                    <span style="display:inline-block;padding:3px 10px;border-radius:12px;font-size:11.5px;font-weight:700;background:<?= $sb['bg'] ?>;color:<?= $sb['color'] ?>">
                                        <?= h($sb['label']) ?>
                                    </span>
                                </td>
                                <td style="padding:16px">
                                    <span style="display:inline-block;padding:3px 10px;border-radius:12px;font-size:11.5px;font-weight:700;background:<?= $pb['bg'] ?>;color:<?= $pb['color'] ?>">
                                        <?= h($pb['label']) ?>
                                    </span>
                                </td>
                                <td style="padding:16px;text-align:right">
                                    <?php if (!empty($b['booking_ref'])): ?>
                                        <a href="<?= h(url('booking-status.php?ref=' . urlencode($b['booking_ref']))) ?>" class="amz-security-btn" style="padding:5px 14px;font-size:12px">
                                            🎟️ View Pass
                                        </a>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <!-- ── TAB: YOUR ACCOUNT HUB (Matches Amazon "Your Account" Screenshot) ── -->
        <h1 class="amz-page-heading">Your Account</h1>

        <div class="amz-hub-grid">
            <!-- Card 1: Your Bookings -->
            <a href="<?= h(url('login.php?tab=bookings')) ?>" class="amz-hub-card">
                <div class="amz-hub-icon-wrap">
                    📦
                </div>
                <div>
                    <h2 class="amz-hub-card-title">Your Bookings</h2>
                    <p class="amz-hub-card-desc">Track, return, or view your yoga class passes and attendance</p>
                </div>
            </a>

            <!-- Card 2: Login & Security -->
            <a href="<?= h(url('login.php?tab=security')) ?>" class="amz-hub-card">
                <div class="amz-hub-icon-wrap">
                    🔒
                </div>
                <div>
                    <h2 class="amz-hub-card-title">Login &amp; security</h2>
                    <p class="amz-hub-card-desc">Edit login, name, mobile number, and password</p>
                </div>
            </a>

            <!-- Card 3: Membership Status -->
            <a href="<?= h(url('schedule.php')) ?>" class="amz-hub-card">
                <div class="amz-hub-icon-wrap">
                    🧘
                </div>
                <div>
                    <h2 class="amz-hub-card-title"><?= h(ucfirst($currentMember['membership_type'] ?? 'regular')) ?> Member</h2>
                    <p class="amz-hub-card-desc">View class schedules, batch timings, and center programs</p>
                </div>
            </a>

            <!-- Card 4: UPI Payment Options -->
            <a href="<?= h(url('pay.php')) ?>" class="amz-hub-card">
                <div class="amz-hub-icon-wrap">
                    💳
                </div>
                <div>
                    <h2 class="amz-hub-card-title">Payment options</h2>
                    <p class="amz-hub-card-desc">Instant UPI QR payment, UTR verification, and seat checkout</p>
                </div>
            </a>

            <!-- Card 5: Contact Support -->
            <a href="<?= h(url('contact.php')) ?>" class="amz-hub-card">
                <div class="amz-hub-icon-wrap">
                    🎧
                </div>
                <div>
                    <h2 class="amz-hub-card-title">Contact Us</h2>
                    <p class="amz-hub-card-desc">Contact our instructors and center staff via WhatsApp or message</p>
                </div>
            </a>

            <!-- Card 6: Sign Out -->
            <a href="<?= h(url('actions/member-logout.php')) ?>" class="amz-hub-card" style="border-color:#fca5a5">
                <div class="amz-hub-icon-wrap" style="background:#fee2e2">
                    🚪
                </div>
                <div>
                    <h2 class="amz-hub-card-title" style="color:#b91c1c">Sign Out</h2>
                    <p class="amz-hub-card-desc">Safely sign out of your Sri Yoga Vikas member account</p>
                </div>
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
function toggleEditDrawer(field) {
    const drawer = document.getElementById('edit-drawer-' + field);
    if (!drawer) return;
    const isActive = drawer.classList.contains('is-active');
    document.querySelectorAll('.amz-inline-edit').forEach(el => el.classList.remove('is-active'));
    if (!isActive) {
        drawer.classList.add('is-active');
        const input = drawer.querySelector('input:not([type="hidden"])');
        if (input) input.focus();
    }
}

function fillAnyOtp(code) {
    const inputs = document.querySelectorAll('input[name="otp"]');
    inputs.forEach(inp => {
        inp.value = code;
        inp.focus();
    });
}
</script>

<?php else: ?>

<!-- ── GUEST / MEMBER SIGN IN (Matches Amazon Clean Sign-In Box) ── -->
<div class="amz-auth-wrapper">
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

    <div class="amz-auth-card">
        <?php if ($mode === 'otp'): ?>
            <!-- ── MODE: SIGN IN WITH OTP (Step 1: Enter Phone / Email) ── -->
            <h1 class="amz-auth-title">
                <?= is_telugu() ? 'OTP తో సైన్ ఇన్ చేయండి' : 'Sign in with OTP' ?>
            </h1>
            <p style="font-size:13.5px;color:#475569;margin-bottom:18px;line-height:1.5">
                <?= is_telugu() 
                    ? 'మీ మొబైల్ ఫోన్ లేదా ఈమెయిల్ నమోదు చేయండి. మేము 6 అంకెల OTP కోడ్‌ని పంపుతాము.' 
                    : 'Enter your mobile phone or email. We will send you a 6-digit login code.' ?>
            </p>

            <form action="<?= h(url('actions/process-otp-login.php')) ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="action" value="send_otp">
                <?php if (!empty($_GET['redirect'])): ?>
                    <input type="hidden" name="redirect" value="<?= h($_GET['redirect']) ?>">
                <?php endif; ?>

                <div>
                    <label for="login_id_otp" class="amz-auth-label">
                        <?= is_telugu() ? 'మొబైల్ ఫోన్ లేదా ఈమెయిల్' : 'Mobile phone or email' ?>
                    </label>
                    <input type="text" name="login_id" id="login_id_otp" class="amz-auth-input" value="<?= h($_GET['phone'] ?? $_GET['email'] ?? '') ?>" placeholder="e.g. 9889797463 or name@example.com" required autofocus>
                </div>

                <button type="submit" class="amz-auth-submit">
                    <?= is_telugu() ? 'OTP కోడ్ పొందండి' : 'Get OTP to Sign In' ?>
                </button>
            </form>

            <div style="margin-top:18px;text-align:center">
                <a href="<?= h(url('login.php' . (!empty($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''))) ?>" style="font-size:13px;color:#166534;font-weight:600;text-decoration:none">
                    &larr; <?= is_telugu() ? 'పాస్‌వర్డ్‌తో లాగిన్ అవ్వండి' : 'Sign in with password instead' ?>
                </a>
            </div>

        <?php elseif ($mode === 'otp_verify'): ?>
            <!-- ── MODE: SIGN IN WITH OTP (Step 2: Enter 6-digit code) ── -->
            <h1 class="amz-auth-title">
                <?= is_telugu() ? 'కోడ్‌ని ధృవీకరించండి' : 'Enter verification code' ?>
            </h1>
            <p style="font-size:13.5px;color:#475569;margin-bottom:12px">
                <?= is_telugu() ? 'మేము 6 అంకెల OTP ని పంపాము:' : 'We sent a 6-digit code to:' ?>
            </p>
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:9px 12px;font-size:13.5px;font-weight:700;color:#166534;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span><?= ($loginOtpState['channel'] ?? '') === 'email' ? '✉️' : '📱' ?></span>
                <span><?= h($loginOtpState['destination'] ?? 'Your contact') ?></span>
            </div>

            <!-- In-Card OTP Delivery & Auto-fill Helper -->
            <?php render_otp_helper_box('#otp_entry'); ?>

            <form action="<?= h(url('actions/process-otp-login.php')) ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="action" value="verify_otp">

                <div style="margin-bottom:16px">
                    <label for="otp_entry" class="amz-auth-label">
                        <?= is_telugu() ? '6 అంకెల OTP కోడ్‌ని నమోదు చేయండి' : '6-digit OTP code' ?>
                    </label>
                    <input type="text" name="otp" id="otp_entry" class="amz-auth-input amz-otp-digits" 
                           pattern="\d{6}" maxlength="6" inputmode="numeric" placeholder="••••••" required autofocus>
                </div>

                <?php if (!empty($loginOtpState['is_new'])): ?>
                    <div style="margin-bottom:16px">
                        <label for="full_name" class="amz-auth-label">
                            <?= is_telugu() ? 'మీ పూర్తి పేరు' : 'Your Full Name' ?>
                        </label>
                        <input type="text" name="full_name" id="full_name" class="amz-auth-input" placeholder="e.g. Ramesh Kumar" required>
                    </div>
                <?php endif; ?>

                <button type="submit" class="amz-auth-submit">
                    <?= is_telugu() ? 'లాగిన్ పూర్తి చేయండి' : 'Verify & Sign In' ?>
                </button>
            </form>

            <div style="margin-top:18px;display:flex;justify-content:space-between;align-items:center;font-size:12.5px">
                <a href="<?= h(url('login.php?mode=otp')) ?>" style="color:#166534;text-decoration:none">
                    <?= is_telugu() ? 'నంబర్ మార్చండి' : 'Change number' ?>
                </a>
                <a href="<?= h(url('login.php')) ?>" style="color:#64748b;text-decoration:none">
                    <?= is_telugu() ? 'పాస్‌వర్డ్‌తో లాగిన్' : 'Use password' ?>
                </a>
            </div>

        <?php elseif ($mode === 'otp_complete'): ?>
            <!-- ── MODE: ENTER NAME FOR NEW OTP ACCOUNT ── -->
            <h1 class="amz-auth-title">
                <?= is_telugu() ? 'స్వాగతం! మీ పేరును నమోదు చేయండి' : 'Welcome! Enter your name' ?>
            </h1>
            <p style="font-size:13.5px;color:#475569;margin-bottom:18px">
                <?= is_telugu() 
                    ? 'మీ ఫోన్ నంబర్ ధృవీకరించబడింది. దయచేసి మీ సభ్యుల ప్రొఫైల్ కోసం పూర్తి పేరు నమోదు చేయండి.' 
                    : 'Your number is verified. Please enter your name to complete your member profile.' ?>
            </p>

            <form action="<?= h(url('actions/process-otp-login.php')) ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="action" value="verify_otp">
                <input type="hidden" name="otp" value="<?= h($_SESSION['last_otp_preview']['code'] ?? '123456') ?>">

                <div style="margin-bottom:18px">
                    <label for="new_name" class="amz-auth-label">
                        <?= is_telugu() ? 'పూర్తి పేరు' : 'Full Name' ?>
                    </label>
                    <input type="text" name="full_name" id="new_name" class="amz-auth-input" placeholder="e.g. Ramesh Kumar" required autofocus>
                </div>

                <button type="submit" class="amz-auth-submit">
                    <?= is_telugu() ? 'సభ్యత్వాన్ని పూర్తి చేయండి' : 'Complete Registration & Enter' ?>
                </button>
            </form>

        <?php else: ?>
            <!-- ── DEFAULT MODE: SIGN IN WITH PASSWORD (Clean Amazon Replica) ── -->
            <h1 class="amz-auth-title">Sign in</h1>

            <form action="<?= h(url('actions/member-login.php')) ?>" method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <?php if (!empty($_GET['redirect'])): ?>
                    <input type="hidden" name="redirect" value="<?= h($_GET['redirect']) ?>">
                <?php endif; ?>

                <div>
                    <label for="login_id" class="amz-auth-label">
                        <?= is_telugu() ? 'ఇమెయిల్ లేదా మొబైల్ ఫోన్ నంబర్' : 'Email or mobile phone number' ?>
                    </label>
                    <input type="text" name="login_id" id="login_id" class="amz-auth-input" placeholder="e.g. name@example.com or 9889797463" autocomplete="username" required autofocus>
                </div>

                <div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
                        <label for="password" class="amz-auth-label" style="margin-bottom:0">
                            <?= is_telugu() ? 'పాస్‌వర్డ్' : 'Password' ?>
                        </label>
                        <a href="<?= h(url('forgot-password.php')) ?>" style="font-size:12px;color:#166534;text-decoration:none;font-weight:600">
                            <?= is_telugu() ? 'పాస్‌వర్డ్ మర్చిపోయారా?' : 'Forgot your password?' ?>
                        </a>
                    </div>
                    <input type="password" name="password" id="password" class="amz-auth-input" placeholder="••••••••" autocomplete="current-password" required>
                </div>

                <button type="submit" class="amz-auth-submit">
                    <?= is_telugu() ? 'సైన్ ఇన్' : 'Sign in' ?>
                </button>

                <div style="margin-top:16px;display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="remember" id="remember" style="accent-color:#16a34a;width:16px;height:16px">
                    <label for="remember" style="font-size:13px;color:#0f172a;cursor:pointer;margin:0">
                        <?= is_telugu() ? 'నన్ను సైన్ ఇన్ చేసి ఉంచండి' : 'Keep me signed in' ?>
                    </label>
                </div>

                <!-- 1-Click Fast Mobile OTP Sign In Option -->
                <div style="margin: 18px 0 12px; text-align: center;">
                    <div class="amz-auth-divider" style="margin: 14px 0;">
                        <span><?= is_telugu() ? 'లేదా' : 'or' ?></span>
                    </div>
                    <a href="<?= h(url('login.php?mode=otp' . (!empty($_GET['redirect']) ? '&redirect=' . urlencode($_GET['redirect']) : ''))) ?>" 
                       class="amz-btn-create-account" 
                       style="background:#ffffff;border:1.5px solid #cbd5e1;color:#1e293b;font-weight:600;display:flex;align-items:center;justify-content:center;gap:8px;padding:10px 14px">
                        <span>📱</span> <?= is_telugu() ? 'పాస్‌వర్డ్ లేకుండా OTP తో లాగిన్ అవ్వండి' : 'Sign in with Mobile OTP' ?>
                    </a>
                </div>

                <div style="font-size:12px;color:#565959;margin-top:14px;line-height:1.45">
                    By continuing, you agree to Sri Yoga Vikas Trust's <a href="<?= h(url('terms.php')) ?>" style="color:#166534">Conditions of Use</a> and <a href="<?= h(url('privacy.php')) ?>" style="color:#166534">Privacy Notice</a>.
                </div>

                <!-- Amazon "Need help?" Accordion -->
                <div class="amz-accordion" id="need-help-accordion">
                    <button type="button" class="amz-accordion-trigger" onclick="toggleNeedHelp()">
                        <span class="amz-accordion-icon" id="help-icon">▶</span>
                        <?= is_telugu() ? 'సహాయం కావాలా?' : 'Need help?' ?>
                    </button>
                    <div class="amz-accordion-content" id="help-content">
                        <a href="<?= h(url('forgot-password.php')) ?>">
                            <?= is_telugu() ? 'పాస్‌వర్డ్ మర్చిపోయారా?' : 'Forgot your password' ?>
                        </a>
                        <a href="<?= h(url('contact.php')) ?>">
                            <?= is_telugu() ? 'సైన్ ఇన్ సంబంధిత ఇతర సమస్యలు' : 'Other issues with Sign-In' ?>
                        </a>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <!-- Divider -->
    <div class="amz-auth-divider">
        <span><?= is_telugu() ? 'శ్రీ యోగా వికాస్ ట్రస్ట్‌కు కొత్తవారా?' : 'New to Sri Yoga Vikas Trust?' ?></span>
    </div>

    <!-- Create Account Button -->
    <a href="<?= h(url('register.php' . (!empty($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''))) ?>" class="amz-btn-create-account">
        <?= is_telugu() ? 'మీ శ్రీ యోగా వికాస్ ఖాతాను సృష్టించండి' : 'Create your Sri Yoga Vikas account' ?>
    </a>
</div>

<script>
function toggleNeedHelp() {
    const acc = document.getElementById('need-help-accordion');
    if (acc) {
        acc.classList.toggle('is-open');
    }
}
</script>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
