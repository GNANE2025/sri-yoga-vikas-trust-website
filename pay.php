<?php
// pay.php — 3-Step Class Booking & UPI Payment Wizard
// ─────────────────────────────────────────────────────────────────────────────
// Step 1: Select a Program
// Step 2: Pay via QR / UPI (student pays in their UPI app and gets a UTR)
// Step 3: Enter UTR + confirm booking details → POST to actions/process-upi-booking.php
//
// The fee amount is always read server-side from the `programs` table.
// Identity in Step 3 is pre-filled from the member session (login required).

$pageTitle       = 'Book a Class — Pay & Reserve Seat';
$pageDescription = 'Select your yoga program, pay via UPI, and reserve your seat at Sri Yoga Vikas Trust.';
require_once __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/header.php';

// ─── Auth State ───────────────────────────────────────────────────────────────
$currentMember   = get_member();
$memberLoggedIn  = ($currentMember !== null);
$loginUrl        = url('login.php?redirect=' . urlencode('pay.php'));

// ─── Fee / Program Data ───────────────────────────────────────────────────────
ensure_programs_fees();
$standardFees = get_standard_program_fees();

$levelIcons = [
    'beginner'     => '🌱',
    'intermediate' => '🌿',
    'advanced'     => '🌳',
    'kids'         => '⭐',
    'senior'       => '💚',
    'all'          => '🧘',
];
$periodLabels = ['per_month' => '/ month', 'per_class' => '/ class', 'per_course' => '/ course'];

$class_fees = [];
try {
    $feeRows = db()->query("
        SELECT id, title, title_te, level, fee_amount, fee_period
        FROM programs
        WHERE is_active = 1
        ORDER BY display_order ASC, id ASC
    ")->fetchAll();
} catch (Throwable $e) {
    $feeRows = [];
}

foreach ($feeRows as $row) {
    $pId = (int)$row['id'];
    $std = $standardFees[$pId] ?? null;
    $fee = ($row['fee_amount'] !== null && (float)$row['fee_amount'] > 0)
        ? (float)$row['fee_amount']
        : ($std ? $std['fee'] : 1000.0);
    $period = !empty($row['fee_period']) ? $row['fee_period'] : ($std ? $std['period'] : 'per_month');

    $class_fees[$pId] = [
        'label'  => is_telugu() && !empty($row['title_te']) ? $row['title_te'] : $row['title'],
        'fee'    => $fee,
        'period' => $period,
        'icon'   => $levelIcons[$row['level']] ?? '🧘',
        'level'  => $row['level'] ?? 'all',
    ];
}

// ─── Selected Program ─────────────────────────────────────────────────────────
$class_id = isset($_GET['program_id']) ? (int)$_GET['program_id'] : (int)(array_key_first($class_fees) ?? 0);
if (!isset($class_fees[$class_id]) && !empty($class_fees)) {
    $class_id = (int)array_key_first($class_fees);
}
$selected     = $class_fees[$class_id] ?? null;
$amount       = $selected ? $selected['fee'] : 0;
$periodSuffix = $selected && !empty($selected['period']) ? ' ' . ($periodLabels[$selected['period']] ?? '') : '';

// ─── Schedule Slots for Selected Program (for Step 3 slot picker) ─────────────
$scheduleSlots = [];
if ($class_id > 0) {
    try {
        $slotStmt = db()->prepare("
            SELECT s.id, s.day_of_week, s.start_time, s.end_time, s.max_seats, s.location
            FROM class_schedule s
            WHERE s.program_id = :pid AND s.is_active = 1
            ORDER BY s.day_of_week, s.start_time
        ");
        $slotStmt->execute(['pid' => $class_id]);
        $scheduleSlots = $slotStmt->fetchAll();
    } catch (Throwable $e) {
        $scheduleSlots = [];
    }
}

// ─── UPI / QR Helpers ─────────────────────────────────────────────────────────
$upi_id     = UPI_ID;
$payee_name = UPI_PAYEE_NAME;
$upi_link   = '';
$qr_url     = '';

if ($amount > 0) {
    $cleanLabel = trim(preg_replace('/[^a-zA-Z0-9 ]/', ' ', (string)($selected['label'] ?? 'Yoga Class')));
    $upi_link = upi_intent_url($amount, 'Fee ' . substr($cleanLabel, 0, 25));
    $qr_url   = qr_image_url($upi_link, 300);
}

// Day-of-week display names
$dayNames = [0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'];

// Starting step (can be forced via ?step= to restore state after redirect, but guest always starts at step 1)
$initStep = ($memberLoggedIn && isset($_GET['step'])) ? max(1, min(3, (int)$_GET['step'])) : 1;
?>
<link rel="stylesheet" href="<?= h(url('assets/css/pay.css')) ?>">
<style>
/* ── Satvic Movement Inspired Modern Checkout Card ───────────────────────────── */
.satvic-checkout-wrap { max-width: 760px; margin: 0 auto; padding: 0 16px; }
.checkout-steps-bar { display: flex; align-items: center; justify-content: center; margin: 24px 0 32px; gap: 8px; font-size: 13px; font-weight: 700; }
.checkout-step-pill { display: inline-flex; align-items: center; gap: 8px; padding: 8px 18px; border-radius: 9999px; background: #f1f5f9; color: #64748b; transition: all 0.2s ease; }
.checkout-step-pill.is-active { background: #15803d; color: #ffffff; box-shadow: 0 4px 14px rgba(21,128,61,0.25); }
.checkout-step-pill.is-done { background: #dcfce7; color: #166534; }
.checkout-step-pill__num { display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 50%; font-size: 11px; background: rgba(0,0,0,0.1); }
.checkout-step-pill.is-active .checkout-step-pill__num { background: #ffffff; color: #15803d; font-weight: 800; }
.checkout-steps-arrow { color: #cbd5e1; font-weight: 900; }

/* ── Main Checkout Card ──────────────────────────────────────────────────────── */
.satvic-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; box-shadow: 0 10px 35px rgba(24,76,42,0.08); overflow: hidden; }

/* ── Order Summary Box (Satvic Style Header) ─────────────────────────────────── */
.order-summary-box { background: linear-gradient(135deg, #184c2a, #236538); color: #ffffff; padding: 24px 28px; position: relative; }
.order-summary-box__top { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
.order-summary-box__title-row { display: flex; align-items: center; gap: 14px; }
.order-summary-box__icon { font-size: 36px; background: rgba(255,255,255,0.12); border-radius: 14px; width: 56px; height: 56px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255,255,255,0.2); }
.order-summary-box__title { margin: 0; font-size: 20px; font-weight: 800; letter-spacing: -0.01em; color: #ffffff; }
.order-summary-box__sub { margin: 4px 0 0; font-size: 13px; opacity: 0.88; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.order-summary-box__badge { background: rgba(255,255,255,0.2); font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 12px; text-transform: uppercase; letter-spacing: 0.04em; }
.order-summary-box__price { text-align: right; }
.order-summary-box__price-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; opacity: 0.8; font-weight: 700; }
.order-summary-box__price-val { font-size: 28px; font-weight: 900; line-height: 1.1; margin-top: 2px; }
.order-summary-box__period { font-size: 12px; opacity: 0.85; font-weight: 600; }

.satvic-card__body { padding: 32px 30px; }

/* ── Verified Member Strip ──────────────────────────────────────────────────── */
.member-verified-strip { display: flex; align-items: center; justify-content: space-between; background: #f0fdf4; border: 1.5px solid #86efac; border-radius: 12px; padding: 12px 18px; margin-bottom: 24px; flex-wrap: wrap; gap: 10px; }
.member-verified-strip__left { display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #166534; font-weight: 700; }
.member-verified-strip__email { font-size: 12px; color: #15803d; font-weight: 500; }
.member-badge-check { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; background: #15803d; color: #fff; border-radius: 50%; }

/* ── Login Gate Notice ──────────────────────────────────────────────────────── */
.satvic-login-gate { background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 16px; padding: 32px 24px; text-align: center; margin-bottom: 24px; }
.satvic-login-gate__icon { font-size: 40px; margin-bottom: 12px; }
.satvic-login-gate h3 { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 8px; }
.satvic-login-gate p { font-size: 13.5px; color: #64748b; line-height: 1.6; max-width: 440px; margin: 0 auto 20px; }

/* ── Form Inputs ────────────────────────────────────────────────────────────── */
.field-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px; }
.field-group { display: flex; flex-direction: column; gap: 6px; }
.field-group label { font-size: 13px; font-weight: 700; color: #1e293b; }
.field-group select,
.field-group input,
.field-group textarea { padding: 12px 14px; border-radius: 10px; border: 1.5px solid #cbd5e1; font-size: 14px; font-family: inherit; color: #0f172a; background: #ffffff; transition: border-color 0.18s, box-shadow 0.18s; }
.field-group select:focus,
.field-group input:focus,
.field-group textarea:focus { outline: none; border-color: #15803d; box-shadow: 0 0 0 3px rgba(21,128,61,0.12); }

/* ── Program Selector Pills ──────────────────────────────────────────────────── */
.program-pill-selector { display: flex; flex-direction: column; gap: 8px; margin-bottom: 22px; }
.program-pill-opt { display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border: 1.5px solid #e2e8f0; border-radius: 12px; cursor: pointer; transition: all 0.18s ease; }
.program-pill-opt:hover { border-color: #86efac; background: #f0fdf4; }
.program-pill-opt.is-selected { border-color: #15803d; background: #f0fdf4; box-shadow: 0 0 0 2px rgba(21,128,61,0.15); }
.program-pill-opt__left { display: flex; align-items: center; gap: 12px; }
.program-pill-opt__title { font-size: 14px; font-weight: 700; color: #0f172a; }
.program-pill-opt__price { font-size: 14px; font-weight: 800; color: #15803d; }

/* ── 1-Tap UPI App Grid ──────────────────────────────────────────────────────── */
.upi-action-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 10px; margin: 18px 0 24px; }
.upi-app-btn { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; padding: 14px 10px; border-radius: 14px; border: 1.5px solid #e2e8f0; text-decoration: none; color: #0f172a; font-size: 12.5px; font-weight: 700; transition: all 0.2s ease; background: #ffffff; }
.upi-app-btn:hover { border-color: #15803d; transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.06); }
.upi-app-btn img, .upi-app-btn svg { width: 32px; height: 32px; object-fit: contain; }

/* ── QR Section ─────────────────────────────────────────────────────────────── */
.satvic-qr-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; text-align: center; margin-bottom: 24px; }
.satvic-qr-card__img { border-radius: 12px; border: 6px solid #ffffff; box-shadow: 0 4px 16px rgba(0,0,0,0.06); max-width: 220px; width: 100%; height: auto; }
.satvic-payee-info { display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 14px; flex-wrap: wrap; }
.satvic-upi-code { font-family: ui-monospace, monospace; font-size: 14px; font-weight: 700; color: #0f172a; background: #e2e8f0; padding: 6px 12px; border-radius: 8px; }
.btn-copy-upi { background: #15803d; color: #fff; border: none; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; cursor: pointer; transition: background 0.15s; }
.btn-copy-upi:hover { background: #166534; }

/* ── UTR Input Box ──────────────────────────────────────────────────────────── */
.satvic-utr-box { background: linear-gradient(145deg, #f0fdf4, #ffffff); border: 2px solid #86efac; border-radius: 16px; padding: 22px; margin-bottom: 24px; }
.satvic-utr-box label { display: block; font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
.satvic-utr-input { width: 100%; padding: 14px; border-radius: 10px; border: 1.5px solid #86efac; font-size: 16px; font-family: ui-monospace, monospace; font-weight: 700; letter-spacing: 0.05em; background: #ffffff; color: #0f172a; }
.satvic-utr-input:focus { outline: none; border-color: #15803d; box-shadow: 0 0 0 3px rgba(21,128,61,0.15); }
.satvic-utr-tip { font-size: 12px; color: #166534; margin-top: 8px; display: flex; align-items: flex-start; gap: 6px; line-height: 1.5; }

/* ── Buttons ────────────────────────────────────────────────────────────────── */
.btn-checkout { width: 100%; padding: 15px 20px; border: none; border-radius: 30px; font-size: 15px; font-weight: 800; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: all 0.2s ease; text-decoration: none; }
.btn-checkout--primary { background: #15803d; color: #ffffff; box-shadow: 0 4px 16px rgba(21,128,61,0.28); }
.btn-checkout--primary:hover { background: #166534; transform: translateY(-1px); }
.btn-checkout--outline { background: #ffffff; color: #15803d; border: 2px solid #15803d; }
.btn-checkout--outline:hover { background: #f0fdf4; }
.btn-checkout--whatsapp { background: #25d366; color: #ffffff; box-shadow: 0 4px 14px rgba(37,211,102,0.25); margin-top: 10px; }
.btn-checkout--whatsapp:hover { background: #1ebc59; }

.btn-checkout-back { background: none; border: none; color: #64748b; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; padding: 0; margin-bottom: 20px; }
.btn-checkout-back:hover { color: #0f172a; }

.checkout-stage { display: none; }
.checkout-stage.is-active { display: block; animation: stageIn 0.25s ease; }
@keyframes stageIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

@media (max-width: 600px) {
    .order-summary-box__top { flex-direction: column; align-items: flex-start; }
    .order-summary-box__price { text-align: left; }
    .satvic-card__body { padding: 22px 16px; }
}
</style>

<!-- ── Page Intro ──────────────────────────────────────────────────────────── -->
<section class="page-intro">
    <div class="container reveal">
        <p class="eyebrow"><span></span>Instant Seat Reservation</p>
        <h1>Class Checkout &amp; UPI Payment</h1>
        <p class="lede">Simple, secure, and instant seat confirmation for Sri Yoga Vikas classes.</p>
    </div>
</section>

<section class="section">
<div class="satvic-checkout-wrap">

    <!-- Flash message -->
    <?php $flash = consume_flash(); if ($flash): ?>
        <div class="flash flash--<?= h($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>" style="margin-bottom:24px">
            <?= h($flash['message']) ?>
        </div>
    <?php endif; ?>

    <!-- Breadcrumb Steps Bar -->
    <div class="checkout-steps-bar">
        <div class="checkout-step-pill is-active" id="pill-step-1">
            <span class="checkout-step-pill__num">1</span>
            <span>Details &amp; Slot</span>
        </div>
        <span class="checkout-steps-arrow">→</span>
        <div class="checkout-step-pill" id="pill-step-2">
            <span class="checkout-step-pill__num">2</span>
            <span>UPI Payment</span>
        </div>
        <span class="checkout-steps-arrow">→</span>
        <div class="checkout-step-pill" id="pill-step-3">
            <span class="checkout-step-pill__num">3</span>
            <span>Digital Pass</span>
        </div>
    </div>

    <!-- Main Card Container -->
    <div class="satvic-card">

        <!-- Top Order Summary (Satvic Style) -->
        <div class="order-summary-box">
            <div class="order-summary-box__top">
                <div class="order-summary-box__title-row">
                    <div class="order-summary-box__icon" id="top-card-icon"><?= $selected['icon'] ?? '🧘' ?></div>
                    <div>
                        <h2 class="order-summary-box__title" id="top-card-title"><?= h($selected['label'] ?? 'Select Program') ?></h2>
                        <div class="order-summary-box__sub">
                            <span class="order-summary-box__badge" id="top-card-level"><?= h(ucfirst($selected['level'] ?? 'all')) ?></span>
                            <span id="top-card-duration">· <?= h($selected['duration'] ?? '60 mins') ?></span>
                            <span id="top-card-slot-preview" style="color:#86efac;font-weight:700"></span>
                        </div>
                    </div>
                </div>
                <div class="order-summary-box__price">
                    <div class="order-summary-box__price-label">Fee to Pay</div>
                    <div class="order-summary-box__price-val">₹<span id="top-card-fee"><?= number_format($amount, 2) ?></span></div>
                    <div class="order-summary-box__period" id="top-card-period"><?= h($periodSuffix) ?></div>
                </div>
            </div>
        </div>

        <div class="satvic-card__body">

            <!-- ═══════════════════════════════════════════════════════════════
                 STAGE 1: Details & Slot Selection
            ════════════════════════════════════════════════════════════════ -->
            <div class="checkout-stage is-active" id="stage-1">

                <?php if ($memberLoggedIn): ?>
                    <!-- Member Status Verified -->
                    <div class="member-verified-strip">
                        <div class="member-verified-strip__left">
                            <span class="member-badge-check">✓</span>
                            <span>Member: <?= h($currentMember['full_name']) ?></span>
                            <span class="member-verified-strip__email">(<?= h($currentMember['email']) ?>)</span>
                        </div>
                        <span style="font-size:11.5px;color:#15803d;font-weight:700">Verified ✓</span>
                    </div>
                <?php else: ?>
                    <!-- Login Gate Requirement -->
                    <div class="satvic-login-gate">
                        <div class="satvic-login-gate__icon">🔐</div>
                        <h3>Member Login Required</h3>
                        <p>To reserve a seat and generate your Digital Pass, please log in or register. Your booking will automatically be linked to your student account.</p>
                        <a href="<?= h($loginUrl) ?>" class="btn-checkout btn-checkout--primary" style="max-width:320px;margin:0 auto 12px">
                            Log In to Book Class →
                        </a>
                        <p style="font-size:12px;margin:0;color:#94a3b8">
                            New to Sri Yoga Vikas? <a href="<?= h(url('register.php?redirect=' . urlencode('pay.php?program_id=' . $class_id))) ?>" style="color:#15803d;font-weight:700">Create account in 30 seconds →</a>
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Program Selection -->
                <div class="field-group" style="margin-bottom:20px">
                    <label>Selected Yoga Program</label>
                    <div class="program-pill-selector">
                        <?php foreach ($class_fees as $pid => $info):
                            $isSelected = ($class_id === $pid);
                            $cardSuffix = !empty($info['period']) ? ' ' . ($periodLabels[$info['period']] ?? '') : '';
                        ?>
                            <div class="program-pill-opt <?= $isSelected ? 'is-selected' : '' ?>"
                                 data-pid="<?= $pid ?>"
                                 onclick="onSelectProgram(<?= $pid ?>)">
                                <div class="program-pill-opt__left">
                                    <span style="font-size:24px"><?= $info['icon'] ?></span>
                                    <div>
                                        <div class="program-pill-opt__title"><?= h($info['label']) ?></div>
                                        <small style="color:#64748b"><?= h(ucfirst($info['level'])) ?> · <?= h($info['duration'] ?? '60 mins') ?></small>
                                    </div>
                                </div>
                                <div class="program-pill-opt__price">₹<?= number_format($info['fee'], 2) ?><small style="font-weight:500;color:#64748b"><?= h($cardSuffix) ?></small></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Schedule Slot & Date Selection -->
                <div class="field-grid">
                    <div class="field-group">
                        <label for="checkout-slot-select">Class Schedule Slot <span style="color:#ef4444">*</span></label>
                        <select id="checkout-slot-select" required onchange="onSlotChange(this)">
                            <option value="">— Select Class Timing —</option>
                            <?php
                            foreach ($scheduleSlots as $sl):
                                $dayName  = $dayNames[(int)$sl['day_of_week']] ?? 'Day';
                                $timeStr  = date('h:i A', strtotime($sl['start_time'])) . ' – ' . date('h:i A', strtotime($sl['end_time']));
                                $loc      = !empty($sl['location']) ? ' (' . $sl['location'] . ')' : '';
                            ?>
                                <option value="<?= (int)$sl['id'] ?>" data-text="<?= h($dayName . ' ' . $timeStr) ?>">
                                    <?= h($dayName . ' · ' . $timeStr . $loc) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field-group">
                        <label for="checkout-date-input">Booking Date <span style="color:#ef4444">*</span></label>
                        <input type="date" id="checkout-date-input" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <!-- Special Notes -->
                <div class="field-group" style="margin-bottom:24px">
                    <label for="checkout-notes-input">Health Notes / Experience <small style="color:#94a3b8;font-weight:400">(optional)</small></label>
                    <textarea id="checkout-notes-input" rows="2" placeholder="Any previous injuries, health concerns, or questions for the instructor..." style="resize:vertical"></textarea>
                </div>

                <!-- Proceed CTA -->
                <?php if ($memberLoggedIn): ?>
                    <button type="button" class="btn-checkout btn-checkout--primary" onclick="proceedToPaymentStage()">
                        Continue to UPI Payment
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </button>
                <?php else: ?>
                    <button type="button" class="btn-checkout btn-checkout--primary" onclick="window.location.href=_loginUrl">
                        Log In to Proceed to Payment →
                    </button>
                <?php endif; ?>

            </div><!-- /stage-1 -->

            <!-- ═══════════════════════════════════════════════════════════════
                 STAGE 2: UPI Payment
            ════════════════════════════════════════════════════════════════ -->
            <div class="checkout-stage" id="stage-2">

                <button type="button" class="btn-checkout-back" onclick="goToStage(1)">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                    Back to Slot &amp; Details
                </button>

                <!-- 1. Total Amount Strip & Payee Details -->
                <div style="background:linear-gradient(145deg, #ffffff, #f0fdf4);border:1.5px solid #86efac;border-radius:16px;padding:16px 20px;margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
                    <div>
                        <div style="display:inline-block;background:#dcfce7;color:#166534;font-size:10.5px;font-weight:800;padding:2px 10px;border-radius:12px;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:3px">
                            ONLINE UPI PAYMENT
                        </div>
                        <div style="font-size:15px;font-weight:800;color:#0f172a"><?= h($payee_name) ?></div>
                        <div style="font-size:12.5px;color:#166534;font-weight:700;font-family:monospace"><?= h($upi_id) ?></div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-size:11px;color:#166534;font-weight:700;text-transform:uppercase;letter-spacing:0.04em">Total Amount</div>
                        <div style="font-size:28px;font-weight:900;color:#0f172a;line-height:1.1">₹<span id="pay-amount-badge"><?= number_format($amount, 2) ?></span></div>
                    </div>
                </div>

                <!-- 2. PRIMARY: RECOMMENDED UPI PAYMENT (DYNAMIC QR CODE) -->
                <div style="background:#ffffff;border:2px solid #86efac;border-radius:18px;padding:22px 18px;text-align:center;margin-bottom:16px;box-shadow:0 4px 20px rgba(22,101,52,0.07)">
                    <div style="display:inline-flex;align-items:center;gap:6px;background:#15803d;color:#fff;font-size:12px;font-weight:800;padding:4px 14px;border-radius:18px;margin-bottom:14px;letter-spacing:0.03em">
                        ★ RECOMMENDED UPI PAYMENT
                    </div>

                    <!-- Dynamic QR Code Container -->
                    <div style="background:#f0fdf4;border:3px solid #86efac;border-radius:16px;padding:12px;display:inline-block;margin-bottom:14px">
                        <img id="checkout-qr-img" src="<?= h($qr_url) ?>" alt="Scan to pay Sri Yoga Vikas via UPI" width="220" height="220" style="display:block;border-radius:8px;max-width:100%;height:auto;margin:0 auto">
                    </div>

                    <!-- Scan Instructions -->
                    <p style="font-size:14px;color:#0f172a;font-weight:700;margin:0 0 12px;line-height:1.4">
                        Scan this QR code using PhonePe, Google Pay, Paytm or any UPI app.
                    </p>

                    <!-- Mobile Instructions -->
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;margin:12px auto 0;max-width:440px;text-align:left;font-size:12.5px;color:#334155;line-height:1.5">
                        <div style="font-weight:800;color:#0f172a;margin-bottom:4px;display:flex;align-items:center;gap:6px">
                            <span>📱</span> On mobile:
                        </div>
                        <div style="color:#475569">
                            Take a screenshot of this QR → open PhonePe / Google Pay / Paytm → choose Scan / Gallery → select the screenshot.
                        </div>
                    </div>

                    <!-- Desktop Note -->
                    <p style="font-size:11.5px;color:#64748b;margin:12px 0 0">
                        Scan this QR code using your UPI app. Works with PhonePe · Google Pay · Paytm · BHIM · any UPI app
                    </p>
                </div>

                <!-- 3. UPI ID & MOBILE NUMBER FALLBACK -->
                <div style="background:#ffffff;border:1.5px solid #e2e8f0;border-radius:16px;padding:18px;text-align:center;margin-bottom:16px">
                    <div style="font-size:11px;font-weight:800;color:#475569;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:6px">
                        UPI ID Fallback
                    </div>
                    <p style="font-size:12.5px;color:#334155;margin:0 0 12px;line-height:1.4">
                        If you prefer manual UPI transfer, copy the details below:
                    </p>
                    <div style="display:flex;align-items:center;justify-content:center;gap:10px;flex-wrap:wrap">
                        <div style="display:inline-flex;align-items:center;gap:8px;background:#f8fafc;padding:8px 12px;border-radius:10px;border:1.5px solid #cbd5e1;max-width:100%;box-sizing:border-box">
                            <div style="text-align:left;min-width:0">
                                <span style="color:#64748b;font-size:11px;font-weight:600;display:block">UPI ID:</span>
                                <code id="checkout-upi-id-display" style="font-size:13.5px;font-weight:800;font-family:monospace;color:#0f172a;word-break:break-all"><?= h($upi_id) ?></code>
                            </div>
                            <button type="button" onclick="copyCheckoutUpiId()" class="btn-copy-upi"
                                    style="background:#15803d;color:#fff;border:none;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:800;cursor:pointer;white-space:nowrap;display:inline-flex;align-items:center;gap:4px">
                                📋 Copy UPI ID
                            </button>
                        </div>
                        <div style="display:inline-flex;align-items:center;gap:8px;background:#f8fafc;padding:8px 12px;border-radius:10px;border:1.5px solid #cbd5e1;max-width:100%;box-sizing:border-box">
                            <div style="text-align:left;min-width:0">
                                <span style="color:#64748b;font-size:11px;font-weight:600;display:block">Mobile Number:</span>
                                <code style="font-size:13.5px;font-weight:800;font-family:monospace;color:#0f172a">7013339793</code>
                            </div>
                            <button type="button" onclick="copyCheckoutMobile()" class="btn-copy-mobile"
                                    style="background:#0f172a;color:#fff;border:none;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:800;cursor:pointer;white-space:nowrap;display:inline-flex;align-items:center;gap:4px">
                                📋 Copy Mobile
                            </button>
                        </div>
                    </div>
                    <div style="font-size:11px;color:#64748b;margin-top:8px">
                        Payee: <strong><?= h($payee_name) ?></strong> · Works in PhonePe, GPay, Paytm, BHIM.
                    </div>
                </div>

                <!-- NOTE: Raw upi://pay direct app links retained in JS logic for future merchant/gateway integration -->

                <!-- ── STEP 3: Enter UTR & Confirm Seat ──────────────────────────── -->
                <div style="background:#fff;border:2px solid #86efac;border-radius:18px;padding:20px;margin-bottom:14px">
                    <div style="display:inline-flex;align-items:center;gap:6px;background:#166534;color:#fff;font-size:11px;font-weight:800;padding:4px 12px;border-radius:20px;margin-bottom:14px">
                        FINAL STEP &nbsp;·&nbsp; Confirm Seat with UTR
                    </div>

                    <form id="satvic-booking-form" action="<?= h(url('actions/process-upi-booking.php')) ?>" method="post" onsubmit="return submitFinalBooking()">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="program_id" id="form-program-id" value="<?= $class_id ?>">
                        <input type="hidden" name="schedule_id" id="form-schedule-id" value="">
                        <input type="hidden" name="booking_date" id="form-booking-date" value="<?= date('Y-m-d') ?>">
                        <input type="hidden" name="notes" id="form-notes" value="">

                        <label for="checkout_utr_number" style="display:block;font-size:13.5px;font-weight:800;color:#0f172a;margin-bottom:6px">
                            🧾 Paste your UTR / UPI Transaction ID <span style="color:#ef4444">*</span>
                        </label>
                        <div style="position:relative;margin-bottom:8px">
                            <input type="text"
                                   id="checkout_utr_number"
                                   name="utr_number"
                                   required
                                   maxlength="30"
                                   placeholder="e.g. 425612345678"
                                   style="width:100%;font-size:16px;font-weight:700;letter-spacing:1px;font-family:monospace;padding:12px 14px;border:2px solid #cbd5e1;border-radius:10px;box-sizing:border-box">
                        </div>
                        <div style="display:flex;align-items:flex-start;gap:6px;font-size:12px;color:#64748b;margin-bottom:18px;line-height:1.4">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <span>After successful payment in your UPI app, copy the <strong>12-digit UTR / UPI Ref ID</strong> and paste it above to confirm your seat immediately.</span>
                        </div>

                        <div id="checkout-form-error" style="display:none;background:#fef2f2;color:#b91c1c;border-left:4px solid #ef4444;padding:12px 14px;border-radius:8px;font-size:13px;margin-bottom:18px"></div>

                        <!-- Confirm CTA -->
                        <button type="submit" class="btn-checkout btn-checkout--primary" id="btn-submit-booking">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            Confirm &amp; Reserve My Seat ✓
                        </button>

                        <!-- WhatsApp Verification Fallback -->
                        <a id="btn-whatsapp-verify" href="https://wa.me/917013339793?text=<?= urlencode("Hello Sri Yoga Vikas, I have completed the UPI payment for my yoga class booking. Please confirm my seat.") ?>" target="_blank" rel="noopener" class="btn-checkout btn-checkout--whatsapp">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            Instant Help? Message on WhatsApp (7013339793)
                        </a>
                    </form>

            </div>

        </div><!-- /.satvic-card__body -->
    </div><!-- /.satvic-card -->

</div><!-- /.satvic-checkout-wrap -->
</section>

<!-- ── How It Works ──────────────────────────────────────────────────────────── -->
<section class="section section--paper">
    <div class="container">
        <div class="section-heading reveal">
            <p class="eyebrow"><span></span>How it works</p>
            <h2>Book in 3 Simple Steps</h2>
            <p>Quick, secure, and completely transparent.</p>
        </div>
        <div class="steps-row">
            <article class="step-card reveal">
                <span class="step-card__number">1</span>
                <div class="step-card__icon"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
                <h3>Select Your Program</h3>
                <p>Choose the yoga class and log in to link it to your member account.</p>
            </article>
            <div class="step-arrow" aria-hidden="true">→</div>
            <article class="step-card reveal">
                <span class="step-card__number">2</span>
                <div class="step-card__icon"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="4" height="4" rx="1"/></svg></div>
                <h3>Pay via UPI</h3>
                <p>Scan the QR or tap to open your UPI app with the exact fee pre-filled.</p>
            </article>
            <div class="step-arrow" aria-hidden="true">→</div>
            <article class="step-card reveal">
                <span class="step-card__number">3</span>
                <div class="step-card__icon"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                <h3>Enter UTR &amp; Confirm</h3>
                <p>Paste your UTR transaction ID, choose your session slot, and confirm your seat.</p>
            </article>
        </div>
    </div>
</section>

<!-- ── Schedule Slots JSON ───────────────────────────────────────────────────── -->
<script>
var _INIT_STEP        = <?= $initStep ?>;
var _SELECTED_PID     = <?= $class_id ?>;
var _UPI_ID         = <?= json_encode(UPI_ID) ?>;
var _UPI_PAYEE_NAME = <?= json_encode(UPI_PAYEE_NAME) ?>;
var _DAY_NAMES        = <?= json_encode($dayNames) ?>;

// All program data keyed by program ID
var _PROGRAMS = <?= json_encode(array_map(function($id, $info) use ($periodLabels) {
    return [
        'id'     => $id,
        'label'  => $info['label'],
        'fee'    => $info['fee'],
        'period' => isset($periodLabels[$info['period']]) ? $periodLabels[$info['period']] : '',
        'icon'   => $info['icon'],
    ];
}, array_keys($class_fees), $class_fees), JSON_UNESCAPED_UNICODE) ?>;

// All schedule slots for every program keyed by program ID
var _ALL_SLOTS = {};
<?php
// Fetch all slots for all active programs at once and emit as JS
try {
    $allSlotsRows = db()->query("
        SELECT s.id, s.program_id, s.day_of_week, s.start_time, s.end_time, s.location
        FROM class_schedule s
        WHERE s.is_active = 1
        ORDER BY s.program_id, s.day_of_week, s.start_time
    ")->fetchAll();
    $allSlotsByProg = [];
    foreach ($allSlotsRows as $sr) {
        $allSlotsByProg[(int)$sr['program_id']][] = $sr;
    }
    foreach ($allSlotsByProg as $pid => $slots) {
        echo '_ALL_SLOTS[' . $pid . '] = ' . json_encode(array_values($slots), JSON_UNESCAPED_UNICODE) . ";\n";
    }
} catch (Throwable $e) {}
?>

// ── Satvic Checkout State & Logic ────────────────────────────────────────────
var _currentStage = 1;
var _isMemberLoggedIn = <?= json_encode($memberLoggedIn) ?>;
var _loginUrl = <?= json_encode($loginUrl) ?>;
var _selectedPid = <?= (int)$class_id ?>;

function goToStage(stage) {
    if (stage > 1 && !_isMemberLoggedIn) {
        window.location.href = _loginUrl;
        return;
    }

    // Toggle Stage Containers
    var s1 = document.getElementById('stage-1');
    var s2 = document.getElementById('stage-2');
    if (s1 && s2) {
        s1.classList.toggle('is-active', stage === 1);
        s2.classList.toggle('is-active', stage === 2);
    }

    // Update Breadcrumb Pills
    var p1 = document.getElementById('pill-step-1');
    var p2 = document.getElementById('pill-step-2');
    var p3 = document.getElementById('pill-step-3');

    if (p1 && p2 && p3) {
        if (stage === 1) {
            p1.className = 'checkout-step-pill is-active';
            p2.className = 'checkout-step-pill';
            p3.className = 'checkout-step-pill';
        } else if (stage === 2) {
            p1.className = 'checkout-step-pill is-done';
            p2.className = 'checkout-step-pill is-active';
            p3.className = 'checkout-step-pill';
        }
    }

    _currentStage = stage;
    window.scrollTo({ top: 120, behavior: 'smooth' });
}

function onSelectProgram(pid) {
    _selectedPid = pid;

    // Highlight selected pill
    document.querySelectorAll('.program-pill-opt').forEach(function(opt) {
        var optPid = parseInt(opt.getAttribute('data-pid'), 10);
        opt.classList.toggle('is-selected', optPid === pid);
    });

    // Find program data
    var prog = null;
    _PROGRAMS.forEach(function(p) { if (p.id === pid) prog = p; });
    if (!prog) return;

    var fee = prog.fee;
    var label = prog.label;
    var period = prog.period ? ' ' + prog.period : '';

    // Update Top Order Summary Card
    var topIcon = document.getElementById('top-card-icon');
    if (topIcon) topIcon.textContent = prog.icon || '🧘';
    setText('top-card-title', label);
    setText('top-card-fee', fee.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    setText('top-card-period', period);

    // Update Hidden Field
    var formPid = document.getElementById('form-program-id');
    if (formPid) formPid.value = pid;

    // Construct UPI Deep Link URL
    var cleanLabel = (label || 'Yoga Class').replace(/[^a-zA-Z0-9 ]/g, ' ').replace(/\s+/g, ' ').trim();
    var note = ('Fee ' + cleanLabel).substring(0, 25);
    var upiUrl = 'upi://pay?pa=' + encodeURIComponent(_UPI_ID)
               + '&pn=' + encodeURIComponent(_UPI_PAYEE_NAME)
               + '&am=' + encodeURIComponent(fee.toFixed(2))
               + '&cu=INR'
               + '&tn=' + encodeURIComponent(note);

    // Update 1-Tap UPI Apps Links (including hero PhonePe button)
    ['btn-phonepe-hero', 'btn-gpay', 'btn-paytm', 'btn-bhim'].forEach(function(btnId) {
        var el = document.getElementById(btnId);
        if (el) el.href = upiUrl;
    });

    // Update Dynamic QR Code
    var qrImg = document.getElementById('checkout-qr-img');
    if (qrImg) {
        qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&margin=0&data=' + encodeURIComponent(upiUrl);
    }

    // Update WhatsApp Verification Link
    var waBtn = document.getElementById('btn-whatsapp-verify');
    if (waBtn) {
        var waMsg = 'Hello Sri Yoga Vikas, I have completed the UPI payment of ₹' + fee.toFixed(2) + ' for ' + label + '. Please verify and confirm my seat.';
        waBtn.href = 'https://wa.me/917013339793?text=' + encodeURIComponent(waMsg);
    }

    // Rebuild Slot Dropdown
    var slots = _ALL_SLOTS[pid] || [];
    var slotSel = document.getElementById('checkout-slot-select');
    if (slotSel) {
        slotSel.innerHTML = '<option value="">— Select Class Timing —</option>';
        if (slots.length === 0) {
            var opt = document.createElement('option');
            opt.value = '';
            opt.disabled = true;
            opt.textContent = 'No slots configured — contact the institute';
            slotSel.appendChild(opt);
        } else {
            slots.forEach(function(sl) {
                var dayName = _DAY_NAMES[parseInt(sl.day_of_week, 10)] || 'Day';
                var start = formatTime(sl.start_time);
                var end   = formatTime(sl.end_time);
                var loc   = sl.location ? ' (' + sl.location + ')' : '';
                var opt   = document.createElement('option');
                opt.value = sl.id;
                opt.setAttribute('data-text', dayName + ' ' + start + ' - ' + end);
                opt.textContent = dayName + ' · ' + start + ' – ' + end + loc;
                slotSel.appendChild(opt);
            });
        }
        var formSched = document.getElementById('form-schedule-id');
        if (formSched) formSched.value = '';
        var slotPreview = document.getElementById('top-card-slot-preview');
        if (slotPreview) slotPreview.textContent = '';
    }
}

function onSlotChange(sel) {
    var formSched = document.getElementById('form-schedule-id');
    if (formSched) formSched.value = sel.value;

    var selectedOpt = sel.options[sel.selectedIndex];
    var slotText = selectedOpt ? selectedOpt.getAttribute('data-text') : '';
    var preview = document.getElementById('top-card-slot-preview');
    if (preview) {
        preview.textContent = slotText ? '· ' + slotText : '';
    }
}

function proceedToPaymentStage() {
    if (!_isMemberLoggedIn) {
        window.location.href = _loginUrl;
        return;
    }

    var slotSel = document.getElementById('checkout-slot-select');
    var dateIn  = document.getElementById('checkout-date-input');
    var notesIn = document.getElementById('checkout-notes-input');

    if (!slotSel || !slotSel.value) {
        alert('Please choose a class schedule slot (day & timing) first.');
        if (slotSel) slotSel.focus();
        return;
    }

    if (!dateIn || !dateIn.value) {
        alert('Please select a booking date.');
        if (dateIn) dateIn.focus();
        return;
    }

    // Sync to hidden form inputs
    var formSched = document.getElementById('form-schedule-id');
    var formDate  = document.getElementById('form-booking-date');
    var formNotes = document.getElementById('form-notes');

    if (formSched) formSched.value = slotSel.value;
    if (formDate)  formDate.value  = dateIn.value;
    if (formNotes) formNotes.value = notesIn ? notesIn.value.trim() : '';

    goToStage(2);
}

function submitFinalBooking() {
    var errBox = document.getElementById('checkout-form-error');
    if (errBox) { errBox.style.display = 'none'; errBox.innerHTML = ''; }

    var utrInput = document.getElementById('checkout_utr_number');
    var utr = utrInput ? utrInput.value.trim() : '';

    if (!utr) {
        showCheckoutError('Please enter your 12-digit UTR / UPI Reference Number from your payment app.');
        if (utrInput) utrInput.focus();
        return false;
    }

    if (utr.length < 6) {
        showCheckoutError('UTR must be at least 6 characters. Please double-check your UPI receipt.');
        if (utrInput) utrInput.focus();
        return false;
    }

    var btn = document.getElementById('btn-submit-booking');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" style="animation:spin 1s linear infinite"><line x1="12" y1="2" x2="12" y2="6"/><line x1="12" y1="18" x2="12" y2="22"/><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"/><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"/><line x1="2" y1="12" x2="6" y2="12"/><line x1="18" y1="12" x2="22" y2="12"/><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"/><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"/></svg> Reserving Your Seat…';
    }
    return true;
}

function showCheckoutError(msg) {
    var errBox = document.getElementById('checkout-form-error');
    if (errBox) {
        errBox.innerHTML = msg;
        errBox.style.display = 'block';
        errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function copyCheckoutUpiId() {
    var upiId = (_UPI_ID || '').trim();
    var btn = document.querySelector('.btn-copy-upi');
    var done = function() {
        if (btn) {
            var orig = btn.innerHTML;
            btn.innerHTML = '✓ Copied!';
            setTimeout(function() { btn.innerHTML = orig; }, 2000);
        }
    };
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(upiId).then(done, function() { window.prompt('Copy this UPI ID:', upiId); });
    } else {
        window.prompt('Copy this UPI ID:', upiId);
    }
}

function copyCheckoutMobile() {
    var mobile = '7013339793';
    var btn = document.querySelector('.btn-copy-mobile');
    var done = function() {
        if (btn) {
            var orig = btn.innerHTML;
            btn.innerHTML = '✓ Copied!';
            setTimeout(function() { btn.innerHTML = orig; }, 2000);
        }
    };
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(mobile).then(done, function() { window.prompt('Copy this Mobile Number:', mobile); });
    } else {
        window.prompt('Copy this Mobile Number:', mobile);
    }
}

function formatTime(timeStr) {
    if (!timeStr) return '';
    var parts = timeStr.split(':');
    var h = parseInt(parts[0], 10);
    var m = parts[1] || '00';
    var ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    return h + ':' + m + ' ' + ampm;
}

function setText(id, val) {
    var el = document.getElementById(id);
    if (el) el.textContent = val;
}

// ── Initialization on Load ──────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    if (_selectedPid) {
        onSelectProgram(_selectedPid);
    }
    if (_INIT_STEP >= 2 && _isMemberLoggedIn) {
        goToStage(2);
    }
});
</script>
<style>
@keyframes spin { to { transform: rotate(360deg); } }
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>
