<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = is_telugu() ? 'తరగతుల సమయ పట్టిక' : 'Class Schedule';
$pageDescription = 'Sri Yoga Vikas Trust weekly yoga class schedule and timetable.';
require __DIR__ . '/includes/header.php';

$flash = consume_flash();
$currentMember = get_member();

$dayNames = [
    'Sunday' => is_telugu() ? 'ఆదివారం' : 'Sunday',
    'Monday' => is_telugu() ? 'సోమవారం' : 'Monday',
    'Tuesday' => is_telugu() ? 'మంగళవారం' : 'Tuesday',
    'Wednesday' => is_telugu() ? 'బుధవారం' : 'Wednesday',
    'Thursday' => is_telugu() ? 'గురువారం' : 'Thursday',
    'Friday' => is_telugu() ? 'శుక్రవారం' : 'Friday',
    'Saturday' => is_telugu() ? 'శనివారం' : 'Saturday',
];
$daysKeys = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$daysIndexMap = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 0 => 'Sunday'];

ensure_programs_fees();
$standardFees = get_standard_program_fees();

try {
    $rawSchedule = db()->query("
        SELECT s.*, p.title AS program_title, p.title_te AS program_title_te, p.level, p.fee_amount, p.fee_period, t.name AS teacher_name
        FROM class_schedule s
        LEFT JOIN programs p ON s.program_id = p.id
        LEFT JOIN teachers t ON s.teacher_id = t.id
        WHERE s.is_active = 1
        ORDER BY s.start_time, s.day_of_week
    ")->fetchAll();
} catch (Throwable $e) {
    $rawSchedule = [];
}

// Ensure every slot has a defined fee_amount
foreach ($rawSchedule as &$slotItem) {
    if ($slotItem['fee_amount'] === null || (float)$slotItem['fee_amount'] <= 0) {
        $pId = (int)$slotItem['program_id'];
        $slotItem['fee_amount'] = isset($standardFees[$pId]) ? $standardFees[$pId]['fee'] : 1000.0;
        $slotItem['fee_period'] = isset($standardFees[$pId]) ? $standardFees[$pId]['period'] : 'per_month';
    }
}
unset($slotItem);

// Group schedule by day
$scheduleByDay = [];
foreach ($daysKeys as $dk) {
    $scheduleByDay[$dk] = [];
}
foreach ($rawSchedule as $slot) {
    $dayName = $daysIndexMap[(int)$slot['day_of_week']] ?? 'Monday';
    $scheduleByDay[$dayName][] = $slot;
}
?>
<section class="page-intro">
    <div class="container reveal">
        <p class="eyebrow"><span></span><?= is_telugu() ? 'సమయ పట్టిక' : 'Schedule page' ?></p>
        <h1><?= is_telugu() ? 'తరగతుల సమయ పట్టిక' : 'Weekly Class Schedule' ?></h1>
        <p class="lede"><?= is_telugu() ? 'ఉదయం మరియు సాయంత్రం సెషన్ల పూర్తి వివరాలు.' : 'Explore our weekly timetable with certified instructor-led morning and evening yoga sessions.' ?></p>
    </div>
</section>

<section class="section section--paper">
    <div class="container">
        <?php if ($flash): ?>
            <div class="flash flash--<?= h($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>" style="margin-bottom:28px">
                <?= h($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:20px">
            <?php foreach ($daysKeys as $dk): 
                $slots = $scheduleByDay[$dk] ?? [];
            ?>
                <div class="auth-card reveal" style="padding:22px;border:1px solid var(--border,#e2e8f0)">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:2px solid var(--primary,#16a34a);padding-bottom:8px">
                        <h2 style="font-size:18px;margin:0;color:var(--text,#1e293b)"><?= h($dayNames[$dk]) ?></h2>
                        <span style="font-size:12px;font-weight:600;color:var(--primary,#16a34a)"><?= count($slots) ?> <?= count($slots) === 1 ? 'Class' : 'Classes' ?></span>
                    </div>
                    <?php if (empty($slots)): ?>
                        <p style="color:var(--text-muted,#64748b);font-size:13px;margin:12px 0">No classes scheduled on this day.</p>
                    <?php else: ?>
                        <div style="display:flex;flex-direction:column;gap:12px">
                            <?php foreach ($slots as $slot): 
                                $pTitle = is_telugu() && !empty($slot['program_title_te']) ? $slot['program_title_te'] : $slot['program_title'];
                                $timeStr = date('h:i A', strtotime($slot['start_time'])) . ' – ' . date('h:i A', strtotime($slot['end_time']));
                                $slotLabel = h($pTitle . ' (' . $dayNames[$dk] . ' ' . $timeStr . ')');
                            ?>
                                <div style="background:#f8fafc;padding:12px;border-radius:8px;border-left:3px solid var(--primary,#16a34a);display:flex;flex-direction:column;justify-content:space-between;gap:8px">
                                    <div>
                                        <div style="display:flex;justify-content:space-between;align-items:center">
                                            <strong style="font-size:14px"><?= h($pTitle) ?></strong>
                                            <span style="font-size:11px;padding:2px 8px;border-radius:10px;background:var(--primary-light,#dcfce7);color:var(--primary,#16a34a);font-weight:600"><?= h(ucfirst($slot['level'] ?? 'all')) ?></span>
                                        </div>
                                        <div style="font-size:12px;color:var(--text-muted,#64748b);margin-top:4px">
                                            ⏰ <?= h($timeStr) ?>
                                            <?php if (!empty($slot['teacher_name'])): ?> · 👤 <?= h($slot['teacher_name']) ?><?php endif; ?>
                                        </div>
                                        <?php if (!empty($slot['max_seats'])): ?>
                                            <div style="font-size:11px;color:var(--text-muted,#64748b);margin-top:2px">Capacity: <?= (int)$slot['max_seats'] ?> seats</div>
                                        <?php endif; ?>
                                        <div style="margin-top:6px;display:flex;align-items:center;gap:6px">
                                            <span style="font-size:12px;font-weight:700;color:#166534;background:#dcfce7;padding:2px 8px;border-radius:6px">
                                                ₹<?= number_format((float)$slot['fee_amount'], 0) ?> <?= h($slot['fee_period'] ? '/' . str_replace(['per_', '_'], ['', ' '], $slot['fee_period']) : '/mo') ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div style="margin-top:4px;display:flex;gap:6px;align-items:center">
                                        <button type="button"
                                           class="button button--primary button--sm" 
                                           style="font-size:12px;padding:6px 14px;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:4px"
                                           onclick="openBookingModal(<?= (int)$slot['id'] ?>)">
                                            <?= is_telugu() ? 'బుక్ చేయండి' : 'Book Now' ?> →
                                        </button>
                                        <a href="<?= h(url('pay.php?program_id=' . (int)$slot['program_id'])) ?>"
                                           class="button button--outline button--sm"
                                           style="font-size:11.5px;padding:5px 10px;border-color:#16a34a;color:#166534;background:#fff;text-decoration:none;font-weight:700"
                                           title="Direct Payment">
                                            💳 Pay
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Class Booking Form Section -->
        <div style="max-width:760px;margin:50px auto 0" id="booking-section">
            
            <!-- Quick Status Lookup Banner -->
            <div style="display:flex;align-items:center;justify-content:space-between;background:#f0fdf4;border:1.5px dashed #86efac;border-radius:14px;padding:14px 20px;margin-bottom:20px;flex-wrap:wrap;gap:10px">
                <div style="display:flex;align-items:center;gap:12px">
                    <span style="font-size:24px">🎟️</span>
                    <div>
                        <strong style="font-size:14px;color:#166534;display:block"><?= is_telugu() ? 'ఇప్పటికే తరగతిని బుక్ చేసుకున్నారా?' : 'Already booked a yoga class?' ?></strong>
                        <span style="font-size:12px;color:#4b7a5a;display:block"><?= is_telugu() ? 'మీ సీటు నిర్ధారణ స్థితిని తనిఖీ చేయండి & డిజిటల్ పాస్ పొందండి.' : 'Check live seat confirmation status & view your official digital pass.' ?></span>
                    </div>
                </div>
                <a href="<?= h(url('booking-status.php')) ?>" class="button button--outline" style="padding:9px 18px;font-size:12.5px;border-radius:20px;border-color:#16a34a;color:#166534;background:#fff;white-space:nowrap;font-weight:700">
                    🔍 <?= is_telugu() ? 'స్థితిని తనిఖీ చేయండి →' : 'Check Status →' ?>
                </a>
            </div>

            <section class="auth-card reveal" style="padding:32px 28px;border-radius:16px;box-shadow:0 12px 36px rgba(24,76,42,0.08);background:#ffffff;border:1px solid var(--border,#e2e8f0);" id="booking-card-main">
                
                <div style="margin-bottom:24px;border-bottom:1px solid #f1f5f9;padding-bottom:14px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
                    <div>
                        <p class="eyebrow" style="margin-bottom:4px"><span></span><?= is_telugu() ? 'రిజర్వేషన్' : 'Class Reservation' ?></p>
                        <h2 style="font-size:24px;margin:0;color:var(--forest,#184c2a)"><?= is_telugu() ? 'మీ యోగా సీటును బుక్ చేసుకోండి' : 'Reserve Your Yoga Class Seat' ?></h2>
                    </div>
                    <span class="badge badge--green" style="font-size:12px;padding:4px 12px;border-radius:20px;background:#dcfce7;color:#15803d;font-weight:700">
                        ✓ <?= is_telugu() ? 'త్వరిత బుకింగ్' : 'Instant Reservation' ?>
                    </span>
                </div>

                <?php if (!$currentMember): ?>
                    <div style="text-align:center;padding:24px 16px;">
                        <div style="font-size:42px;margin-bottom:12px">🔐</div>
                        <h3 style="font-size:18px;color:#0f172a;margin:0 0 8px"><?= is_telugu() ? 'తరగతిని బుక్ చేయడానికి లాగిన్ అవ్వండి' : 'Member Login Required to Book a Class' ?></h3>
                        <p style="color:#64748b;font-size:13.5px;max-width:440px;margin:0 auto 20px;line-height:1.5">
                            <?= is_telugu() 
                                ? 'తరగతి సీటును రిజర్వ్ చేసుకోవడానికి మరియు మీ డిజిటల్ పాస్‌ను పొందడానికి దయచేసి మీ సభ్యుల ఖాతాతో లాగిన్ అవ్వండి.' 
                                : 'To reserve your seat and track your official digital pass, please sign in with your member account.' ?>
                        </p>
                        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
                            <a href="<?= h(url('login.php?redirect=' . urlencode('schedule.php#booking-section'))) ?>" class="button button--primary" style="padding:12px 24px;border-radius:24px;font-size:13.5px;font-weight:700">
                                <?= is_telugu() ? 'సభ్యుల లాగిన్ →' : 'Sign In to Book →' ?>
                            </a>
                            <a href="<?= h(url('register.php?redirect=' . urlencode('schedule.php#booking-section'))) ?>" class="button button--outline" style="padding:12px 22px;border-radius:24px;font-size:13.5px;font-weight:700">
                                <?= is_telugu() ? 'కొత్త ఖాతా తెరవండి' : 'Create Free Account' ?>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div style="display:inline-flex;align-items:center;gap:6px;background:#dcfce7;color:#15803d;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;margin-bottom:18px">
                        <span>👤</span> <?= is_telugu() ? 'లాగిన్ అయ్యారు:' : 'Booking as:' ?> <?= h($currentMember['full_name']) ?> (<?= h($currentMember['email']) ?>)
                    </div>

                    <form id="booking-form" action="<?= h(url('actions/book-class.php')) ?>" method="post" novalidate onsubmit="return validateBookingSubmission();">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="schedule_id" id="booking_schedule_id" value="<?= !empty($rawSchedule[0]['id']) ? (int)$rawSchedule[0]['id'] : '' ?>">

                    <div id="booking-error-box" style="display:none;background:#fef2f2;border-left:4px solid #ef4444;color:#b91c1c;padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:18px;line-height:1.5"></div>

                    <!-- Step 1: Select Slot -->
                    <div style="margin-bottom:18px">
                        <label for="slot_selector" style="font-weight:700;font-size:13px;color:#1e293b;display:block;margin-bottom:6px">
                            <?= is_telugu() ? 'తరగతి సమయ పట్టిక స్లాట్' : 'Select Class & Schedule Slot' ?> <span style="color:#ef4444">*</span>
                        </label>
                        <select id="slot_selector" class="form-control" style="width:100%;padding:12px 14px;border-radius:10px;border:1.5px solid var(--border,#cbd5e1);font-family:inherit;font-size:14px;background:#fff;font-weight:600" onchange="document.getElementById('booking_schedule_id').value = this.value; updateSelectedSummary();" required>
                            <option value="">— <?= is_telugu() ? 'స్లాట్‌ను ఎంచుకోండి' : 'Choose a Class Slot' ?> —</option>
                            <?php foreach ($rawSchedule as $s): 
                                $sTitle = is_telugu() && !empty($s['program_title_te']) ? $s['program_title_te'] : $s['program_title'];
                                $sDay = $dayNames[$daysIndexMap[(int)$s['day_of_week']] ?? 'Monday'];
                                $sTime = date('h:i A', strtotime($s['start_time'])) . ' – ' . date('h:i A', strtotime($s['end_time']));
                            ?>
                                <option value="<?= (int)$s['id'] ?>" data-title="<?= h($sTitle) ?>" data-day="<?= h($sDay) ?>" data-time="<?= h($sTime) ?>" data-fee="<?= $s['fee_amount'] !== null ? h((string)$s['fee_amount']) : '' ?>" <?= (!empty($rawSchedule[0]['id']) && (int)$rawSchedule[0]['id'] === (int)$s['id']) ? 'selected' : '' ?>>
                                    <?= h($sTitle) ?> · <?= h($sDay) ?> (<?= h($sTime) ?>)<?= $s['fee_amount'] !== null ? ' — ₹' . number_format((float)$s['fee_amount'], 0) : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Date & Seats Row -->
                    <div class="form-grid" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:16px;margin-bottom:18px">
                        <label style="font-weight:700;font-size:13px;color:#1e293b">
                            <?= is_telugu() ? 'బుకింగ్ తేదీ' : 'Booking Date' ?> <span style="color:#ef4444">*</span>
                            <input type="date" name="booking_date" id="booking_date" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required style="margin-top:6px;width:100%;padding:11px 12px;border-radius:10px;border:1.5px solid #cbd5e1;font-family:inherit" onchange="updateSelectedSummary()">
                        </label>
                        <label style="font-weight:700;font-size:13px;color:#1e293b">
                            <?= is_telugu() ? 'సీట్ల సంఖ్య' : 'Number of Seats' ?> <span style="color:#ef4444">*</span>
                            <input type="number" name="number_of_seats" id="number_of_seats" min="1" max="10" value="1" required style="margin-top:6px;width:100%;padding:11px 12px;border-radius:10px;border:1.5px solid #cbd5e1;font-family:inherit" onchange="updateSelectedSummary()">
                        </label>
                    </div>

                    <!-- Name & Email Row -->
                    <div class="form-grid" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:16px;margin-bottom:18px">
                        <label style="font-weight:700;font-size:13px;color:#1e293b">
                            <?= is_telugu() ? 'పూర్తి పేరు' : 'Full Name' ?> <span style="color:#ef4444">*</span>
                            <input type="text" name="full_name" id="step1_full_name" placeholder="Your Name" autocomplete="name" value="<?= h($currentMember['full_name'] ?? '') ?>" required maxlength="100" style="margin-top:6px;width:100%;padding:11px 12px;border-radius:10px;border:1.5px solid #cbd5e1;font-family:inherit">
                        </label>
                        <label style="font-weight:700;font-size:13px;color:#1e293b">
                            <?= is_telugu() ? 'ఈమెయిల్ చిరునామా' : 'Email Address' ?> <span style="color:#ef4444">*</span>
                            <input type="email" name="email" id="step1_email" placeholder="name@example.com" autocomplete="email" value="<?= h($currentMember['email'] ?? '') ?>" required maxlength="254" style="margin-top:6px;width:100%;padding:11px 12px;border-radius:10px;border:1.5px solid #cbd5e1;font-family:inherit">
                        </label>
                    </div>

                    <!-- Phone Number -->
                    <div style="margin-bottom:20px">
                        <label style="font-weight:700;font-size:13px;color:#1e293b">
                            <?= is_telugu() ? 'ఫోన్ నంబర్ / వాట్సాప్' : 'Phone / WhatsApp Number' ?> <span style="color:#ef4444">*</span>
                            <input type="tel" name="phone" id="step1_phone" placeholder="9876543210" autocomplete="tel" value="<?= h($currentMember['phone'] ?? '') ?>" required maxlength="40" style="margin-top:6px;width:100%;padding:11px 12px;border-radius:10px;border:1.5px solid #cbd5e1;font-family:inherit">
                        </label>
                    </div>

                    <!-- Payment Mode Selection -->
                    <div style="margin-bottom:22px;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:14px;padding:18px">
                        <label style="font-weight:800;font-size:13px;color:#0f172a;display:block;margin-bottom:12px">
                            <?= is_telugu() ? 'చెల్లింపు విధానాన్ని ఎంచుకోండి:' : 'Select Payment Option:' ?>
                        </label>
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:12px">
                            
                            <!-- Option 1: Pay at Center -->
                            <label style="display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border-radius:10px;border:2px solid #cbd5e1;background:#fff;cursor:pointer;transition:all 0.2s" id="label-pay-center">
                                <input type="radio" name="payment_method" value="center" checked onchange="togglePaymentUi()" style="margin-top:3px">
                                <div>
                                    <strong style="font-size:13.5px;color:#0f172a;display:block"><?= is_telugu() ? 'సెంటర్‌లో చెల్లించండి (క్యాష్ / UPI)' : 'Pay at Center (Cash / UPI)' ?></strong>
                                    <span style="font-size:11.5px;color:#64748b"><?= is_telugu() ? 'ముందుగా చెల్లింపు అవసరం లేదు. సీటు వెంటనే రిజర్వ్ అవుతుంది.' : 'Reserve immediately. Pay when attending the session.' ?></span>
                                </div>
                            </label>

                            <!-- Option 2: Pay Online via UPI -->
                            <label style="display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border-radius:10px;border:2px solid #cbd5e1;background:#fff;cursor:pointer;transition:all 0.2s" id="label-pay-online">
                                <input type="radio" name="payment_method" value="online_upi" onchange="togglePaymentUi()" style="margin-top:3px">
                                <div>
                                    <strong style="font-size:13.5px;color:#0f172a;display:block"><?= is_telugu() ? 'ఆన్‌లైన్ UPI ద్వారా చెల్లించండి (PhonePe / GPay)' : 'Pay Online via UPI (PhonePe / GPay / Paytm)' ?></strong>
                                    <span style="font-size:11.5px;color:#64748b"><?= is_telugu() ? 'Google Pay, PhonePe, Paytm తో సురక్షితంగా చెల్లించండి.' : 'Google Pay, PhonePe, Paytm — amount pre-filled automatically.' ?></span>
                                </div>
                            </label>

                        </div>

                        <!-- Online Payment Drawer (shown when online_upi selected) -->
                        <div id="online-payment-drawer" style="display:none;margin-top:16px;border-top:1.5px dashed #cbd5e1;padding-top:16px">
                            
                            <!-- 1. Total Amount Strip -->
                            <div style="background:linear-gradient(145deg, #ffffff, #f0fdf4);border:1.5px solid #86efac;border-radius:14px;padding:16px;text-align:center;margin-bottom:14px">
                                <div style="display:inline-block;background:#dcfce7;color:#166534;font-size:11px;font-weight:800;padding:2px 10px;border-radius:12px;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px">
                                    <?= is_telugu() ? 'ఆన్‌లైన్ UPI చెల్లింపు' : 'ONLINE UPI PAYMENT' ?>
                                </div>
                                <div style="font-size:12px;color:#166534;font-weight:700;margin-bottom:2px">
                                    <?= is_telugu() ? 'మొత్తం రుసుము' : 'Total Amount' ?>
                                </div>
                                <div id="drawer-amount-display" style="font-size:32px;font-weight:900;color:#0f172a;letter-spacing:-0.5px">₹0.00</div>
                                <div id="drawer-calc-breakdown" style="font-size:12px;color:#15803d;font-weight:600;margin-top:2px">1 seat</div>
                            </div>

                            <!-- 2. PRIMARY: RECOMMENDED UPI PAYMENT CARD WITH DYNAMIC QR CODE -->
                            <div style="background:#ffffff;border:2px solid #86efac;border-radius:16px;padding:20px 16px;text-align:center;margin-bottom:14px;box-shadow:0 4px 18px rgba(22,101,52,0.06)">
                                <div style="display:inline-flex;align-items:center;gap:6px;background:#15803d;color:#fff;font-size:11.5px;font-weight:800;padding:4px 12px;border-radius:16px;margin-bottom:12px;letter-spacing:0.03em">
                                    ★ <?= is_telugu() ? 'సిఫార్సు చేయబడిన UPI చెల్లింపు' : 'RECOMMENDED UPI PAYMENT' ?>
                                </div>

                                <!-- Dynamic QR Code Container -->
                                <div style="display:inline-block;padding:10px;background:#f0fdf4;border:2px solid #86efac;border-radius:14px;margin-bottom:12px">
                                    <img id="drawer-qr-img" src="" alt="Payment QR Code" width="200" height="200" style="display:block;border-radius:8px;margin:0 auto;max-width:100%;height:auto">
                                </div>

                                <!-- Scan Instructions (General / Desktop) -->
                                <p style="font-size:13px;color:#1e293b;font-weight:600;margin:0 0 10px;line-height:1.4">
                                    <?= is_telugu() 
                                        ? 'PhonePe, Google Pay, Paytm లేదా ఏదైనా UPI యాప్‌తో ఈ QR కోడ్‌ను స్కాన్ చేయండి.' 
                                        : 'Scan this QR code using PhonePe, Google Pay, Paytm or any UPI app.' ?>
                                </p>

                                <!-- Mobile Specific Instructions -->
                                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 14px;margin:10px auto 0;max-width:400px;text-align:left;font-size:12px;color:#334155;line-height:1.5">
                                    <div style="font-weight:800;color:#0f172a;margin-bottom:3px;display:flex;align-items:center;gap:5px">
                                        <span>📱</span> <?= is_telugu() ? 'మొబైల్‌లో:' : 'On mobile:' ?>
                                    </div>
                                    <div style="color:#475569">
                                        <?= is_telugu() 
                                            ? 'ఈ QR ని స్క్రీన్‌షాట్ తీయండి → PhonePe / Google Pay / Paytm తెరవండి → Scan / Gallery ఎంచుకోండి → స్క్రీన్‌షాట్ ఎంచుకుని చెల్లించండి.' 
                                            : 'Take a screenshot of this QR → open PhonePe / Google Pay / Paytm → choose Scan / Gallery → select the screenshot.' ?>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. UPI ID & MOBILE NUMBER FALLBACK -->
                            <div style="background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:14px;padding:14px;margin-bottom:14px">
                                <div style="font-size:11px;font-weight:800;color:#475569;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:8px">
                                    <?= is_telugu() ? 'UPI ID ద్వారా చెల్లింపు' : 'UPI ID Fallback' ?>
                                </div>
                                <div style="display:flex;flex-direction:column;gap:8px">
                                    <!-- Copy UPI ID -->
                                    <div style="display:flex;align-items:center;justify-content:space-between;background:#ffffff;border:1px solid #cbd5e1;border-radius:10px;padding:8px 12px;gap:8px;flex-wrap:wrap">
                                        <div style="min-width:0;flex:1">
                                            <span style="color:#64748b;font-size:11px;font-weight:600;display:block">UPI ID:</span>
                                            <code style="font-weight:800;font-size:13.5px;color:#0f172a;word-break:break-all"><?= h(UPI_ID) ?></code>
                                        </div>
                                        <button type="button" id="btn-copy-drawer-upi" onclick="copyTextToClipboard('<?= h(UPI_ID) ?>', 'btn-copy-drawer-upi', '✓ Copied!')"
                                                style="background:#15803d;color:#fff;border:none;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:800;cursor:pointer;white-space:nowrap;display:inline-flex;align-items:center;gap:4px">
                                            📋 Copy UPI ID
                                        </button>
                                    </div>
                                    <!-- Copy Mobile Number -->
                                    <div style="display:flex;align-items:center;justify-content:space-between;background:#ffffff;border:1px solid #cbd5e1;border-radius:10px;padding:8px 12px;gap:8px;flex-wrap:wrap">
                                        <div style="min-width:0;flex:1">
                                            <span style="color:#64748b;font-size:11px;font-weight:600;display:block">Mobile Number:</span>
                                            <code style="font-weight:800;font-size:13.5px;color:#0f172a">7013339793</code>
                                        </div>
                                        <button type="button" id="btn-copy-drawer-mobile" onclick="copyTextToClipboard('7013339793', 'btn-copy-drawer-mobile', '✓ Copied!')"
                                                style="background:#0f172a;color:#fff;border:none;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:800;cursor:pointer;white-space:nowrap;display:inline-flex;align-items:center;gap:4px">
                                            📋 Copy Mobile
                                        </button>
                                    </div>
                                </div>
                                <div style="font-size:11px;color:#64748b;margin-top:8px">
                                    Payee: <strong><?= h(UPI_PAYEE_NAME) ?></strong> · Works in PhonePe, GPay, Paytm, BHIM.
                                </div>
                            </div>

                            <!-- NOTE: Raw upi://pay direct app link is retained in JS logic for future merchant/gateway integration -->

                            <!-- 4. STEP 3: UTR Input -->
                            <div style="background:#fff;border:1.5px solid #86efac;border-radius:14px;padding:14px;margin-bottom:14px">
                                <label for="drawer_utr" style="font-weight:800;font-size:12.5px;color:#166534;display:block;margin-bottom:4px">
                                    🧾 <?= is_telugu() ? 'చెల్లింపు తర్వాత: UTR / UPI రిఫరెన్స్ నంబర్' : 'After Payment: Paste UTR / Transaction Ref ID' ?>
                                </label>
                                <input type="text" name="utr_number" id="drawer_utr" placeholder="e.g. 423589123456" maxlength="50" style="width:100%;padding:10px 12px;border-radius:8px;border:1.5px solid #cbd5e1;font-family:monospace;font-size:14px;box-sizing:border-box">
                                <div style="font-size:11px;color:#64748b;margin-top:4px">
                                    <?= is_telugu() ? 'మీ UPI యాప్‌లోని 12 అంకెల UTR నంబర్‌ను ఇక్కడ పేస్ట్ చేయండి.' : 'Copy the 12-digit UTR from your UPI payment receipt and paste here.' ?>
                                </div>
                            </div>

                            <!-- 5. WhatsApp Confirmation -->
                            <a href="https://wa.me/917013339793?text=<?= urlencode('Hello Sri Yoga Vikas, I have made the UPI payment for my class reservation. Please confirm my seat.') ?>" target="_blank" rel="noopener"
                               style="display:flex;align-items:center;justify-content:center;gap:8px;padding:11px 16px;border-radius:12px;font-size:12.5px;font-weight:700;text-decoration:none;background:#25d366;color:#fff;width:100%;box-sizing:border-box;margin-bottom:12px">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                <?= is_telugu() ? 'వాట్సాప్ ద్వారా నిర్ధారించండి' : 'Need Help? Message on WhatsApp (7013339793)' ?>
                            </a>

                            <div style="text-align:center">
                                <a href="<?= h(url('pay.php')) ?>" style="font-size:12px;color:#15803d;font-weight:700;text-decoration:underline">
                                    <?= is_telugu() ? 'పూర్తి స్క్రీన్ డెడికేటెడ్ చెక్అవుట్ పేజీ తెరవండి →' : 'Prefer Full-Screen Checkout Page? Click here →' ?>
                                </a>
                            </div>

                        </div>
                    </div>

                    <!-- Notes -->
                    <div style="margin-bottom:24px">
                        <label style="font-weight:700;font-size:13px;color:#1e293b">
                            <?= is_telugu() ? 'సందేశం / ప్రత్యేక ఆరోగ్య గమనికలు' : 'Special Notes / Health Conditions' ?> <small style="color:#64748b;font-weight:normal">(<?= is_telugu() ? 'ఐచ్ఛికం' : 'optional' ?>)</small>
                            <textarea name="message" rows="2" placeholder="<?= is_telugu() ? 'ఏవైనా ప్రశ్నలు లేదా శారీరక సమస్యలు ఉంటే ఇక్కడ రాయండి...' : 'Any previous yoga experience, injuries, or questions...' ?>" maxlength="1000" style="margin-top:6px;width:100%;padding:10px 12px;border-radius:10px;border:1.5px solid #cbd5e1;font-family:inherit"></textarea>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button class="button button--primary" id="submit-booking-btn" type="submit" style="width:100%;justify-content:center;padding:15px;font-size:14px;font-weight:800;border-radius:30px;cursor:pointer;letter-spacing:0.02em">
                        <?= is_telugu() ? 'బుకింగ్‌ను ఖరారు చేయండి ✓' : 'CONFIRM & RESERVE SEAT NOW ✓' ?>
                    </button>

                </form>
                <?php endif; ?>
            </section>
        </div>
    </div>
</section>

<!-- ================= INTERACTIVE POPUP / MODAL ================= -->
<div id="booking-modal-overlay" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(15,23,42,0.65);backdrop-filter:blur(4px);z-index:99999;align-items:center;justify-content:center;padding:16px;overflow-y:auto">
    <div style="background:#ffffff;width:100%;max-width:580px;border-radius:18px;box-shadow:0 20px 48px rgba(0,0,0,0.28);overflow:hidden;position:relative;animation:modalSlideUp 0.25s ease-out">
        
        <!-- Modal Header -->
        <div style="background:linear-gradient(100deg,#184c2a,#2d6f31);color:#fff;padding:16px 22px;display:flex;align-items:center;justify-content:space-between">
            <div style="display:flex;align-items:center;gap:10px">
                <span style="font-size:22px">🧘</span>
                <div>
                    <strong style="font-size:16px;display:block"><?= is_telugu() ? 'తరగతి సీటు రిజర్వేషన్' : 'Class Seat Reservation' ?></strong>
                    <span id="modal-slot-title" style="font-size:12px;opacity:0.9">Select your session</span>
                </div>
            </div>
            <button type="button" onclick="closeBookingModal()" style="background:rgba(255,255,255,0.2);border:none;color:#fff;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;transition:background 0.2s" aria-label="Close modal">
                ✕
            </button>
        </div>

        <!-- Modal Body Container (moves form smoothly or fast scroll) -->
        <div style="padding:22px 24px;max-height:80vh;overflow-y:auto" id="modal-content-area">
            <!-- Form will be dynamically placed here when modal opens -->
        </div>

    </div>
</div>

<style>
@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(0.85); }
}
</style>

<script>
var UPI_ID = <?= json_encode(UPI_ID) ?>;
var UPI_PAYEE_NAME = <?= json_encode(UPI_PAYEE_NAME) ?>;
var _CURRENT_UPI_URL = '';

function launchDirectUpi(e) {
    if (e) e.preventDefault();
    if (!_CURRENT_UPI_URL) return;

    // Silently copy UPI ID to clipboard as a seamless safeguard
    copyTextToClipboard(UPI_ID);

    // Direct navigation on user gesture without target="_blank"
    window.location.href = _CURRENT_UPI_URL;
}

function copyTextToClipboard(text, btnId, successMsg) {
    var done = function() {
        if (btnId) {
            var btn = document.getElementById(btnId);
            if (btn) {
                var orig = btn.innerHTML;
                btn.innerHTML = successMsg || '✓ Copied!';
                setTimeout(function() { btn.innerHTML = orig; }, 2000);
            }
        }
    };
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done, function() {
            promptFallback(text);
        });
    } else {
        promptFallback(text);
    }
}

function promptFallback(text) {
    window.prompt('Copy to clipboard:', text);
}

function togglePaymentUi() {
    var radios = document.getElementsByName('payment_method');
    var selected = 'center';
    for (var i = 0; i < radios.length; i++) {
        if (radios[i].checked) {
            selected = radios[i].value;
            break;
        }
    }
    var drawer = document.getElementById('online-payment-drawer');
    var labelCenter = document.getElementById('label-pay-center');
    var labelOnline = document.getElementById('label-pay-online');

    if (selected === 'online_upi') {
        if (drawer) drawer.style.display = 'block';
        if (labelOnline) {
            labelOnline.style.borderColor = '#16a34a';
            labelOnline.style.background = '#f0fdf4';
        }
        if (labelCenter) {
            labelCenter.style.borderColor = '#cbd5e1';
            labelCenter.style.background = '#fff';
        }
    } else {
        if (drawer) drawer.style.display = 'none';
        if (labelCenter) {
            labelCenter.style.borderColor = '#16a34a';
            labelCenter.style.background = '#f0fdf4';
        }
        if (labelOnline) {
            labelOnline.style.borderColor = '#cbd5e1';
            labelOnline.style.background = '#fff';
        }
    }
    updateSelectedSummary();
}

function updateSelectedSummary() {
    var selector = document.getElementById('slot_selector');
    var dateInput = document.getElementById('booking_date');
    var seatsInput = document.getElementById('number_of_seats');
    var amountDisplay = document.getElementById('drawer-amount-display');
    var breakdownDisplay = document.getElementById('drawer-calc-breakdown');
    var qrImg = document.getElementById('drawer-qr-img');
    var upiBtn = document.getElementById('drawer-upi-direct-btn');
    var upiLabel = document.getElementById('drawer-upi-direct-label');
    var modalSlotTitle = document.getElementById('modal-slot-title');

    if (!selector) return;
    var opt = selector.options[selector.selectedIndex];
    var fee = opt ? parseFloat(opt.getAttribute('data-fee')) : NaN;
    var seats = Math.max(1, parseInt(seatsInput ? seatsInput.value : '1', 10) || 1);
    var totalAmount = (!isNaN(fee) && fee > 0) ? (fee * seats) : 0;

    var sTitle = '';
    if (opt && opt.value) {
        sTitle = opt.getAttribute('data-title') || opt.text;
        var sDay = opt.getAttribute('data-day') || '';
        var sTime = opt.getAttribute('data-time') || '';
        if (modalSlotTitle) {
            modalSlotTitle.textContent = sTitle + (sDay ? ' · ' + sDay : '') + (sTime ? ' (' + sTime + ')' : '');
        }
    }

    if (amountDisplay) {
        amountDisplay.textContent = '₹' + totalAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    if (breakdownDisplay) {
        if (!isNaN(fee) && fee > 0) {
            breakdownDisplay.textContent = seats + (seats === 1 ? ' seat' : ' seats') + ' × ₹' + fee.toLocaleString('en-IN') + ' = ₹' + totalAmount.toLocaleString('en-IN');
        } else {
            breakdownDisplay.textContent = seats + (seats === 1 ? ' seat' : ' seats');
        }
    }

    // Build standard UPI intent deep-link with the EXACT pre-filled calculated amount
    // Keep transaction note safe and clean (alphanumeric only, no hyphens or special chars)
    var cleanTitle = (sTitle || 'Yoga Class').replace(/[^a-zA-Z0-9 ]/g, ' ').replace(/\s+/g, ' ').trim();
    var upiNote = 'Fee ' + cleanTitle.substring(0, 25);
    var upiUrl = 'upi://pay?pa=' + encodeURIComponent(UPI_ID)
               + '&pn=' + encodeURIComponent(UPI_PAYEE_NAME)
               + '&am=' + encodeURIComponent(totalAmount.toFixed(2))
               + '&cu=INR'
               + '&tn=' + encodeURIComponent(upiNote);

    _CURRENT_UPI_URL = upiUrl;

    if (upiBtn) {
        upiBtn.href = upiUrl;
    }
    if (upiLabel) {
        upiLabel.textContent = totalAmount > 0 
            ? 'Pay via UPI App (₹' + totalAmount.toLocaleString('en-IN') + ')'
            : 'Pay via UPI App';
    }

    // Dynamic QR code — always uses the pre-filled UPI deep-link
    if (qrImg) {
        qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=0&data=' + encodeURIComponent(upiUrl);
    }
}

function openBookingModal(slotId) {
    var hiddenInput = document.getElementById('booking_schedule_id');
    var selector = document.getElementById('slot_selector');
    if (hiddenInput) hiddenInput.value = slotId;
    if (selector) selector.value = slotId;
    
    updateSelectedSummary();

    var overlay = document.getElementById('booking-modal-overlay');
    var modalArea = document.getElementById('modal-content-area');
    var cardMain = document.getElementById('booking-card-main');

    if (overlay && modalArea && cardMain) {
        // Move form into modal smoothly
        if (!modalArea.contains(cardMain)) {
            modalArea.appendChild(cardMain);
        }
        cardMain.style.boxShadow = 'none';
        cardMain.style.padding = '10px 0';
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    } else {
        var section = document.getElementById('booking-section');
        if (section) section.scrollIntoView({ behavior: 'smooth' });
    }
}

function closeBookingModal() {
    var overlay = document.getElementById('booking-modal-overlay');
    var cardMain = document.getElementById('booking-card-main');
    var originalContainer = document.getElementById('booking-section');

    if (overlay) overlay.style.display = 'none';
    document.body.style.overflow = '';

    if (cardMain && originalContainer && !originalContainer.contains(cardMain)) {
        originalContainer.appendChild(cardMain);
        cardMain.style.boxShadow = '0 12px 36px rgba(24,76,42,0.08)';
        cardMain.style.padding = '32px 28px';
    }
}

function validateBookingSubmission() {
    var errBox = document.getElementById('booking-error-box');
    if (errBox) {
        errBox.style.display = 'none';
        errBox.innerHTML = '';
    }

    var slotEl = document.getElementById('slot_selector');
    var dateEl = document.getElementById('booking_date');
    var seatsEl = document.getElementById('number_of_seats');
    var nameEl = document.getElementById('step1_full_name');
    var emailEl = document.getElementById('step1_email');
    var phoneEl = document.getElementById('step1_phone');

    var slot = slotEl ? slotEl.value : '';
    var date = dateEl ? dateEl.value : '';
    var seats = seatsEl ? seatsEl.value : '1';
    var name = nameEl ? nameEl.value.trim() : '';
    var email = emailEl ? emailEl.value.trim() : '';
    var phone = phoneEl ? phoneEl.value.trim() : '';

    var errors = [];
    if (!slot) errors.push('Please select a class schedule slot.');
    if (!date) errors.push('Please select a booking date.');
    if (!seats || parseInt(seats, 10) < 1) errors.push('Please specify at least 1 seat.');
    if (!name || name.length < 2) errors.push('Please enter your full name (minimum 2 characters).');
    if (!email || email.indexOf('@') === -1 || email.indexOf('.') === -1) errors.push('Please enter a valid email address.');
    if (!phone || phone.length < 7) errors.push('Please enter a valid phone number.');

    if (errors.length > 0) {
        if (errBox) {
            errBox.innerHTML = errors.join('<br>');
            errBox.style.display = 'block';
            errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return false;
    }

    var btn = document.getElementById('submit-booking-btn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = 'Securing Your Reservation...';
    }
    return true;
}

// Close modal when tapping outside content
window.addEventListener('click', function(e) {
    var overlay = document.getElementById('booking-modal-overlay');
    if (e.target === overlay) {
        closeBookingModal();
    }
});

// Close modal on Escape key
window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeBookingModal();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    togglePaymentUi();
});
</script>

<style>
@keyframes modalSlideUp {
    from { opacity: 0; transform: translateY(20px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
#modal-content-area {
    -webkit-overflow-scrolling: touch;
}
@media (max-width: 640px) {
    #booking-modal-overlay {
        padding: 6px !important;
        align-items: flex-end !important;
    }
    #booking-modal-overlay > div {
        max-height: 94vh !important;
        border-radius: 20px 20px 0 0 !important;
        width: 100% !important;
    }
    .form-grid {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
    #booking-section .auth-card {
        padding: 16px 12px !important;
    }
    #modal-content-area {
        padding: 14px 12px !important;
        max-height: 82vh !important;
    }
    #submit-booking-btn {
        padding: 13px !important;
        font-size: 13.5px !important;
    }
}
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>
