<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = is_telugu() ? 'బుకింగ్ స్థితి & డిజిటల్ పాస్' : 'Booking Status & Digital Pass';
$pageDescription = 'Track your class seat reservation and view your digital booking pass.';
require __DIR__ . '/includes/header.php';

$flash = consume_flash();
$pdo = db();

$searchQuery = trim($_GET['ref'] ?? $_GET['search'] ?? $_GET['phone'] ?? '');
$booking = null;
$multipleBookings = [];

if ($searchQuery !== '') {
    // 1. Try exact match on booking_ref
    $stmt = $pdo->prepare("
        SELECT b.*, p.title AS program_title, p.title_te AS program_title_te, p.level AS program_level,
               s.start_time, s.end_time, s.location AS slot_location, s.day_of_week,
               t.name AS teacher_name, t.photo AS teacher_photo
        FROM bookings b
        LEFT JOIN programs p ON b.program_id = p.id
        LEFT JOIN class_schedule s ON b.schedule_id = s.id
        LEFT JOIN teachers t ON s.teacher_id = t.id
        WHERE b.booking_ref = :ref OR b.utr_number = :utr
        ORDER BY b.created_at DESC
        LIMIT 1
    ");
    $stmt->execute(['ref' => $searchQuery, 'utr' => $searchQuery]);
    $booking = $stmt->fetch();

    // 2. If not found by exact ref/utr, search by phone number or email
    if (!$booking) {
        $stmtPhone = $pdo->prepare("
            SELECT b.*, p.title AS program_title, p.title_te AS program_title_te, p.level AS program_level,
                   s.start_time, s.end_time, s.location AS slot_location, s.day_of_week,
                   t.name AS teacher_name, t.photo AS teacher_photo
            FROM bookings b
            LEFT JOIN programs p ON b.program_id = p.id
            LEFT JOIN class_schedule s ON b.schedule_id = s.id
            LEFT JOIN teachers t ON s.teacher_id = t.id
            WHERE b.phone LIKE :phone OR b.payer_phone LIKE :payer_phone OR b.email = :email
            ORDER BY b.created_at DESC
            LIMIT 10
        ");
        $cleanPhone = preg_replace('/[^0-9]/', '', $searchQuery);
        $searchParam = '%' . ($cleanPhone ?: $searchQuery) . '%';
        $stmtPhone->execute([
            'phone' => $searchParam,
            'payer_phone' => $searchParam,
            'email' => $searchQuery
        ]);
        $results = $stmtPhone->fetchAll();

        if (count($results) === 1) {
            $booking = $results[0];
        } elseif (count($results) > 1) {
            $multipleBookings = $results;
        }
    }
}

$statusMeta = [
    'pending' => [
        'badge' => 'badge--orange',
        'title' => is_telugu() ? 'ధృవీకరణ పెండింగ్‌లో ఉంది' : 'Pending Verification',
        'desc' => is_telugu() 
            ? 'మీ చెల్లింపు మరియు UTR వివరాలు అందాయి. నిర్వాహకులు త్వరలోనే ధృవీకరించి మీ సీటును కన్ఫర్మ్ చేస్తారు.' 
            : 'Your booking and UPI payment details have been received. Our team will verify your UTR and confirm your seat shortly.',
        'color' => '#d97706',
        'bg' => '#fffbeb',
        'border' => '#fde68a',
        'icon' => '⏳'
    ],
    'confirmed' => [
        'badge' => 'badge--green',
        'title' => is_telugu() ? 'సీటు ఖరారైంది (ధృవీకరించబడింది)' : 'Seat Confirmed',
        'desc' => is_telugu() 
            ? 'మీ సీటు విజయవంతంగా నిర్ధారించబడింది! దయచేసి తరగతి సమయానికి 10 నిమిషాల ముందుగా రండి.' 
            : 'Congratulations! Your seat has been successfully verified & confirmed. Please arrive 10 minutes prior to session time.',
        'color' => '#16a34a',
        'bg' => '#f0fdf4',
        'border' => '#bbf7d0',
        'icon' => '✓'
    ],
    'cancelled' => [
        'badge' => 'badge--red',
        'title' => is_telugu() ? 'రద్దు చేయబడింది' : 'Cancelled',
        'desc' => is_telugu() 
            ? 'ఈ బుకింగ్ రద్దు చేయబడింది. మరింత సమాచారం కోసం ట్రస్ట్‌ను సంప్రదించండి.' 
            : 'This booking reservation has been cancelled. Please contact us for assistance or rescheduling.',
        'color' => '#dc2626',
        'bg' => '#fef2f2',
        'border' => '#fecaca',
        'icon' => '✕'
    ],
    'completed' => [
        'badge' => 'badge--blue',
        'title' => is_telugu() ? 'పూర్తయింది' : 'Session Completed',
        'desc' => is_telugu() 
            ? 'ఈ యోగా తరగతి సెషన్ పూర్తయింది. పాల్గొన్నందుకు ధన్యవాదాలు.' 
            : 'This yoga session has been completed. Thank you for practicing with us.',
        'color' => '#2563eb',
        'bg' => '#eff6ff',
        'border' => '#bfdbfe',
        'icon' => '★'
    ],
];
?>

<section class="page-intro">
    <div class="container reveal">
        <p class="eyebrow"><span></span><?= is_telugu() ? 'లైవ్ ట్రాకింగ్' : 'Live Status & Pass' ?></p>
        <h1><?= is_telugu() ? 'బుకింగ్ స్థితి & డిజిటల్ పాస్' : 'Check Booking Status & Digital Pass' ?></h1>
        <p class="lede">
            <?= is_telugu() ? 'మీ బుకింగ్ రిఫరెన్స్ ఐడీ లేదా ఫోన్ నంబర్‌తో మీ తరగతి సీటు స్థితిని ఎప్పుడైనా తనిఖీ చేయండి.' : 'Track your class seat confirmation in real-time or view and print your official digital seat pass.' ?>
        </p>
    </div>
</section>

<section class="section section--paper" style="min-height:550px">
    <div class="container" style="max-width:820px">

        <?php if ($flash): ?>
            <div class="flash flash--<?= h($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>" style="margin-bottom:24px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.05)">
                <?= h($flash['message']) ?>
            </div>
        <?php endif; ?>

        <!-- Search / Tracker Bar -->
        <div class="auth-card reveal" style="padding:22px 24px;border-radius:16px;box-shadow:0 6px 20px rgba(24,76,42,0.06);background:#ffffff;border:1px solid var(--border,#e2e8f0);margin-bottom:30px">
            <form method="get" action="<?= h(url('booking-status.php')) ?>" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center">
                <div style="flex:1;min-width:260px;position:relative">
                    <input type="text" 
                           name="ref" 
                           value="<?= h($searchQuery) ?>" 
                           placeholder="<?= is_telugu() ? 'రిఫరెన్స్ ఐడీ (SYV-...) లేదా ఫోన్ లేదా UTR నంబర్...' : 'Enter Booking Ref (e.g. SYV-2026-...) / Phone / UTR' ?>" 
                           style="width:100%;padding:12px 16px;border-radius:30px;border:1.5px solid var(--border,#cbd5e1);font-family:inherit;font-size:14px;background:#f8fafc" 
                           required>
                </div>
                <button type="submit" class="button button--primary" style="padding:12px 24px;border-radius:30px;font-size:13px;white-space:nowrap">
                    🔍 <?= is_telugu() ? 'స్థితిని తనిఖీ చేయండి' : 'Check Status' ?>
                </button>
            </form>
            <div style="font-size:11px;color:var(--text-muted,#64748b);margin-top:10px;margin-left:8px">
                💡 <?= is_telugu() ? 'గెస్ట్ యూజర్లు మరియు సభ్యులు ఎవరైనా తమ ఫోన్ నంబర్ లేదా UTR లేదా రిఫరెన్స్ ఐడీతో నేరుగా తనిఖీ చేయవచ్చు.' : 'Guest users & members can lookup status anytime using Phone Number, Booking Reference, or UTR.' ?>
            </div>
        </div>

        <?php if ($booking): 
            $st = $booking['status'] ?? 'pending';
            $meta = $statusMeta[$st] ?? $statusMeta['pending'];
            $bDate = date('D, d M Y', strtotime($booking['booking_date']));
            $timeStr = !empty($booking['start_time']) ? date('h:i A', strtotime($booking['start_time'])) . (!empty($booking['end_time']) ? ' – ' . date('h:i A', strtotime($booking['end_time'])) : '') : 'Scheduled Slot';
            $progTitle = is_telugu() && !empty($booking['program_title_te']) ? $booking['program_title_te'] : ($booking['program_title'] ?? 'Yoga Class');
            $passUrl = url('booking-status.php?ref=' . urlencode($booking['booking_ref']));
            $whatsappText = urlencode("Hello Sri Yoga Vikas Trust, I have booked a seat for {$progTitle} on {$bDate}. Booking Ref: {$booking['booking_ref']}, UTR: {$booking['utr_number']}. Please verify my digital pass: {$passUrl}");
            $qrApiUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&margin=0&data=" . urlencode($passUrl);
        ?>
            <!-- ================= ENHANCED DIGITAL ADMISSION TICKET ================= -->
            <div id="printable-booking-pass" class="reveal" style="background:#ffffff;border-radius:18px;border:2px solid #cbd5e1;box-shadow:0 12px 36px rgba(24,76,42,0.12);overflow:hidden;margin-bottom:30px;position:relative">
                
                <!-- Ticket Top Header Band -->
                <div class="ticket-header-band" style="background:linear-gradient(100deg,#184c2a 0%,#2d6f31 55%,#ec842e 100%);color:#fff;padding:16px 22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
                    <div style="display:flex;align-items:center;gap:14px">
                        <img src="<?= h(image_url('assets/images/logo-192.png')) ?>" 
                             alt="Sri Yoga Vikas Trust Logo" 
                             width="48" 
                             height="48" 
                             style="width:48px;height:48px;border-radius:50%;background:#ffffff;padding:2px;box-shadow:0 2px 8px rgba(0,0,0,0.25);object-fit:contain;flex-shrink:0"
                             onerror="this.src='<?= h(image_url('assets/images/favicon.png')) ?>'">
                        <div>
                            <strong style="font-size:16px;letter-spacing:0.03em;text-transform:uppercase;display:block;font-family:var(--serif,Georgia,serif);line-height:1.2">SRI YOGA VIKAS TRUST</strong>
                            <small style="opacity:0.92;font-size:11px;letter-spacing:0.02em"><?= is_telugu() ? 'అధికారిక యోగా తరగతి ప్రవేశ పాస్' : 'Official Yoga Class Entry & Reservation Pass' ?></small>
                        </div>
                    </div>
                    <div style="background:rgba(255,255,255,0.18);padding:6px 14px;border-radius:20px;border:1.5px solid rgba(255,255,255,0.35);font-family:monospace;font-size:13px;font-weight:800;letter-spacing:1px;white-space:nowrap">
                        <?= h($booking['booking_ref']) ?>
                    </div>
                </div>

                <!-- Status Banner Strip -->
                <div id="ticket-status-strip" class="ticket-status-strip" style="background:<?= $meta['bg'] ?>;border-bottom:1.5px solid <?= $meta['border'] ?>;padding:12px 22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;transition:all 0.4s ease">
                    <div style="display:flex;align-items:center;gap:10px">
                        <div id="ticket-status-icon" style="width:32px;height:32px;border-radius:50%;background:<?= $meta['color'] ?>;color:#fff;display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:bold;flex-shrink:0;transition:all 0.3s">
                            <?= $meta['icon'] ?>
                        </div>
                        <div>
                            <span id="ticket-status-title" style="font-size:13px;font-weight:800;color:<?= $meta['color'] ?>;text-transform:uppercase;letter-spacing:0.04em;display:block">
                                <?= $meta['title'] ?>
                            </span>
                            <span id="ticket-status-desc" style="font-size:11.5px;color:#334155;line-height:1.3;display:block">
                                <?= $meta['desc'] ?>
                            </span>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px">
                        <span id="live-pulse-badge" style="font-size:10px;font-weight:700;color:#16a34a;background:#dcfce7;padding:3px 8px;border-radius:10px;display:inline-flex;align-items:center;gap:4px">
                            <span style="width:6px;height:6px;border-radius:50%;background:#16a34a;display:inline-block;animation:pulse 1.2s infinite"></span>
                            LIVE SYNC
                        </span>
                        <div id="ticket-admission-badge" style="font-size:11px;font-weight:700;color:<?= $meta['color'] ?>;background:#fff;padding:4px 10px;border-radius:12px;border:1px solid <?= $meta['border'] ?>;white-space:nowrap">
                            <?= $st === 'confirmed' ? 'ADMISSION GRANTED' : 'AWAITING APPROVAL' ?>
                        </div>
                    </div>
                </div>

                <!-- Main Ticket Body & Perforated Stub Grid -->
                <div class="ticket-main-grid" style="display:grid;grid-template-columns:1fr 180px;gap:0;border-bottom:1.5px dashed #cbd5e1;background:#fff">
                    
                    <!-- Left Section: Details -->
                    <div class="ticket-left-col" style="padding:20px 22px;border-right:1.5px dashed #cbd5e1">
                        <div class="ticket-details-grid" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(190px, 1fr));gap:14px">
                            
                            <!-- Class & Program -->
                            <div style="background:#f8fafc;padding:12px 14px;border-radius:10px;border-left:3.5px solid var(--forest,#184c2a)">
                                <small style="text-transform:uppercase;color:#64748b;font-weight:700;font-size:10px;letter-spacing:0.05em"><?= is_telugu() ? 'తరగతి / ప్రోగ్రామ్' : 'Class / Session' ?></small>
                                <div style="font-size:15px;font-weight:800;color:#0f172a;margin-top:2px;line-height:1.3"><?= h($progTitle) ?></div>
                                <div style="font-size:11px;color:#475569;margin-top:4px">
                                    <?php if (!empty($booking['program_level'])): ?>
                                        <span style="background:#e2e8f0;padding:1px 6px;border-radius:4px;font-weight:600;font-size:10px"><?= h(ucfirst($booking['program_level'])) ?></span> · 
                                    <?php endif; ?>
                                    Instructor: <strong><?= h($booking['teacher_name'] ?? 'Assigned Instructor') ?></strong>
                                </div>
                            </div>

                            <!-- Schedule & Date -->
                            <div style="background:#f8fafc;padding:12px 14px;border-radius:10px;border-left:3.5px solid var(--orange,#ec842e)">
                                <small style="text-transform:uppercase;color:#64748b;font-weight:700;font-size:10px;letter-spacing:0.05em"><?= is_telugu() ? 'తేదీ & సమయం' : 'Date & Schedule' ?></small>
                                <div style="font-size:14px;font-weight:800;color:#0f172a;margin-top:2px">📅 <?= h($bDate) ?></div>
                                <div style="font-size:12px;color:#475569;margin-top:3px">⏰ <?= h($timeStr) ?></div>
                                <div style="font-size:11px;color:#15803d;font-weight:700;margin-top:3px">
                                    🎟️ <?= (int)$booking['number_of_seats'] ?> <?= (int)$booking['number_of_seats'] === 1 ? 'Reserved Seat' : 'Reserved Seats' ?>
                                </div>
                            </div>

                            <!-- Attendee Contact Info -->
                            <div style="background:#f8fafc;padding:12px 14px;border-radius:10px;border-left:3.5px solid #3b82f6">
                                <small style="text-transform:uppercase;color:#64748b;font-weight:700;font-size:10px;letter-spacing:0.05em"><?= is_telugu() ? 'హాజరయ్యే వ్యక్తి' : 'Attendee' ?></small>
                                <div style="font-size:14px;font-weight:800;color:#0f172a;margin-top:2px"><?= h($booking['full_name']) ?></div>
                                <div style="font-size:11.5px;color:#475569;margin-top:2px">📞 <?= h($booking['phone'] ?: '—') ?></div>
                                <div style="font-size:11px;color:#475569;margin-top:1px"><?= h($booking['email']) ?></div>
                            </div>

                            <!-- UPI / Center Payment Status -->
                            <div style="background:#f8fafc;padding:12px 14px;border-radius:10px;border-left:3.5px solid #8b5cf6">
                                <small style="text-transform:uppercase;color:#64748b;font-weight:700;font-size:10px;letter-spacing:0.05em"><?= is_telugu() ? 'చెల్లింపు సమాచారం' : 'Payment Status' ?></small>
                                <div style="font-size:12px;font-weight:700;color:#0f172a;margin-top:2px">
                                    UTR: <code style="background:#ede9fe;color:#6d28d9;padding:1px 5px;border-radius:4px;font-size:11px"><?= h($booking['utr_number'] ?: (is_telugu() ? 'సెంటర్‌లో చెల్లింపు' : 'Pay at Center')) ?></code>
                                </div>
                                <?php
                                $paymentLabels = [
                                    'unpaid' => is_telugu() ? 'చెల్లించాల్సి ఉంది (సెంటర్‌లో లేదా ఆన్‌లైన్)' : 'Payable at Center / Online',
                                    'pending_verification' => is_telugu() ? 'ధృవీకరణ పెండింగ్‌లో ఉంది' : 'Awaiting Verification',
                                    'paid' => is_telugu() ? 'పూర్తిగా చెల్లించబడింది' : 'Paid & Verified',
                                    'refunded' => is_telugu() ? 'వాపసు చేయబడింది' : 'Refunded',
                                ];
                                $paymentColors = [
                                    'unpaid' => '#d97706',
                                    'pending_verification' => '#7c3aed',
                                    'paid' => '#16a34a',
                                    'refunded' => '#dc2626',
                                ];
                                $pStatus = $booking['payment_status'] ?? 'unpaid';
                                ?>
                                <div id="ticket-payment-status" style="font-size:11px;color:<?= h($paymentColors[$pStatus] ?? '#64748b') ?>;font-weight:700;margin-top:3px">
                                    Status: <?= h($paymentLabels[$pStatus] ?? strtoupper($pStatus)) ?>
                                </div>
                                <?php if ($pStatus === 'unpaid'): 
                                    $dueAmt = !empty($booking['amount_due']) ? (float)$booking['amount_due'] : 0.0;
                                    $passUpi = $dueAmt > 0 ? upi_intent_url($dueAmt, "Booking - " . ($booking['booking_ref'] ?? 'SYV')) : '';
                                ?>
                                    <div style="margin-top:6px;display:flex;gap:6px;flex-wrap:wrap">
                                        <?php if ($passUpi): ?>
                                            <a href="<?= h($passUpi) ?>" target="_blank" style="display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#5F259F,#7c3aed);color:#fff;font-size:10.5px;font-weight:700;padding:5px 12px;border-radius:12px;text-decoration:none">
                                                <svg viewBox="0 0 24 24" width="13" height="13"><circle fill="rgba(255,255,255,0.3)" cx="12" cy="12" r="10"/><path fill="#fff" d="M9 7h3l3 5v5h-2v-4l-2.5-4H9V7z"/></svg>
                                                Pay via PhonePe (₹<?= number_format($dueAmt, 0) ?>)
                                            </a>
                                        <?php endif; ?>
                                        <a href="https://wa.me/917013339793?text=<?= urlencode('Hello Sri Yoga Vikas, I have made the UPI payment for my booking. Please verify and confirm.') ?>" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:4px;background:#25d366;color:#fff;font-size:10.5px;font-weight:700;padding:5px 12px;border-radius:12px;text-decoration:none">
                                            <?= is_telugu() ? 'WhatsApp లో నిర్ధారించండి' : 'Confirm via WhatsApp →' ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($booking['payer_name']) && $booking['payer_name'] !== $booking['full_name']): ?>
                                    <div style="font-size:10px;color:#64748b;margin-top:2px">Payer: <?= h($booking['payer_name']) ?></div>
                                <?php endif; ?>
                            </div>

                        </div>

                        <?php if (!empty($booking['message'])): ?>
                            <div style="background:#f8fafc;padding:8px 12px;border-radius:6px;font-size:11px;color:#475569;margin-top:12px;border:1px solid #e2e8f0">
                                <strong>Notes:</strong> <?= h($booking['message']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Right Section: Verification Stub & QR -->
                    <div class="ticket-right-col" style="padding:18px 14px;background:#fcfdfa;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center">
                        <div style="font-size:10px;font-weight:800;color:#64748b;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px">
                            SCAN TO VERIFY
                        </div>
                        <div style="background:#fff;padding:6px;border-radius:10px;border:1px solid #cbd5e1;box-shadow:0 2px 6px rgba(0,0,0,0.06);margin-bottom:6px">
                            <img src="<?= h($qrApiUrl) ?>" 
                                 alt="Pass Verification QR Code" 
                                 width="100" 
                                 height="100" 
                                 style="display:block;border-radius:4px"
                                 onerror="this.style.display='none'; document.getElementById('qr-fallback').style.display='block';">
                            <div id="qr-fallback" style="display:none;width:100px;height:100px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:bold;color:#475569">
                                <?= h($booking['booking_ref']) ?>
                            </div>
                        </div>
                        <span style="font-family:monospace;font-size:11px;font-weight:800;color:#0f172a"><?= h($booking['booking_ref']) ?></span>
                        <small style="font-size:9.5px;color:#94a3b8;margin-top:2px">Live Digital Stamp</small>
                    </div>

                </div>

                <!-- Footer Location & Instructions Strip -->
                <div class="ticket-footer-strip" style="background:#f8fafc;padding:10px 22px;display:flex;justify-content:space-between;align-items:center;font-size:10.5px;color:#64748b;flex-wrap:wrap;gap:8px">
                    <span>📍 <strong>Venue:</strong> <a href="<?= h($institute['mapUrl']) ?>" target="_blank" rel="noopener" style="color:#184c2a;font-weight:600;text-decoration:underline;text-underline-offset:2px" title="Open location in Google Maps">Sri Yoga Vikas Trust, Main Hall, Rajam, A.P. ↗</a></span>
                    <span>Issued: <?= date('d M Y, h:i A', strtotime($booking['created_at'])) ?></span>
                </div>

                <!-- Action Toolbar (Hidden during Print) -->
                <div class="ticket-actions-toolbar no-print" style="background:#ffffff;border-top:1px solid #e2e8f0;padding:16px 22px;display:flex;gap:10px;flex-wrap:wrap">
                    <button type="button" class="button button--primary" onclick="printPassTicket()" style="flex:1;min-width:140px;justify-content:center;border-radius:30px;font-size:12px;padding:11px 18px;cursor:pointer">
                        🖨️ <?= is_telugu() ? 'పాస్ ప్రింట్ / PDF సేవ్ చేయండి' : 'Print / Save Pass (PDF)' ?>
                    </button>
                    <a href="https://wa.me/919014063431?text=<?= $whatsappText ?>" target="_blank" rel="noopener" class="button" style="flex:1;min-width:150px;justify-content:center;border-radius:30px;background:#25D366;color:#fff;font-size:12px;padding:11px 18px;text-decoration:none">
                        💬 <?= is_telugu() ? 'WhatsApp లో షేర్ చేయండి' : 'Share on WhatsApp' ?>
                    </a>
                    <button type="button" id="btn-copy-pass" class="button button--outline" onclick="copyPassUrl(this)" style="flex:1;min-width:130px;justify-content:center;border-radius:30px;font-size:12px;padding:11px 18px;cursor:pointer;transition:all 0.2s">
                        <span id="copy-btn-text">🔗 <?= is_telugu() ? 'లింక్ కాపీ చేయండి' : 'Copy Pass Link' ?></span>
                    </button>
                </div>

            </div>

            <!-- Live Status Toast Container -->
            <div id="live-toast" style="display:none;position:fixed;bottom:30px;right:30px;background:#184c2a;color:#fff;padding:14px 20px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.2);z-index:9999;font-size:13px;animation:slideIn 0.3s ease">
                <span id="toast-msg">🎉 Booking status updated live!</span>
            </div>

            <script>
            (function() {
                var currentStatus = "<?= addslashes($st) ?>";
                var currentPayment = "<?= addslashes($booking['payment_status'] ?? '') ?>";
                var bookingRef = "<?= addslashes($booking['booking_ref']) ?>";
                var isTelugu = <?= is_telugu() ? 'true' : 'false' ?>;

                var statusDict = {
                    'pending': {
                        title: isTelugu ? 'ధృవీకరణ పెండింగ్‌లో ఉంది' : 'Pending Verification',
                        desc: isTelugu ? 'మీ చెల్లింపు మరియు UTR వివరాలు అందాయి. నిర్వాహకులు త్వరలోనే ధృవీకరించి మీ సీటును కన్ఫర్మ్ చేస్తారు.' : 'Your booking and UPI payment details have been received. Our team will verify your UTR and confirm your seat shortly.',
                        color: '#d97706', bg: '#fffbeb', border: '#fde68a', icon: '⏳', admission: 'AWAITING APPROVAL'
                    },
                    'confirmed': {
                        title: isTelugu ? 'సీటు ఖరారైంది (ధృవీకరించబడింది)' : 'Seat Confirmed',
                        desc: isTelugu ? 'మీ సీటు విజయవంతంగా నిర్ధారించబడింది! దయచేసి తరగతి సమయానికి 10 నిమిషాల ముందుగా రండి.' : 'Congratulations! Your seat has been successfully verified & confirmed. Please arrive 10 minutes prior to session time.',
                        color: '#16a34a', bg: '#f0fdf4', border: '#bbf7d0', icon: '✓', admission: 'ADMISSION GRANTED'
                    },
                    'cancelled': {
                        title: isTelugu ? 'రద్దు చేయబడింది' : 'Cancelled',
                        desc: isTelugu ? 'ఈ బుకింగ్ రద్దు చేయబడింది. మరింత సమాచారం కోసం ట్రస్ట్‌ను సంప్రదించండి.' : 'This booking reservation has been cancelled. Please contact us for assistance or rescheduling.',
                        color: '#dc2626', bg: '#fef2f2', border: '#fecaca', icon: '✕', admission: 'BOOKING CANCELLED'
                    },
                    'completed': {
                        title: isTelugu ? 'పూర్తయింది' : 'Session Completed',
                        desc: isTelugu ? 'ఈ యోగా తరగతి సెషన్ పూర్తయింది. పాల్గొన్నందుకు ధన్యవాదాలు.' : 'This yoga session has been completed. Thank you for practicing with us.',
                        color: '#2563eb', bg: '#eff6ff', border: '#bfdbfe', icon: '★', admission: 'SESSION COMPLETED'
                    }
                };

                function applyLiveUpdate(newStatus, newPayment) {
                    if (newStatus === currentStatus && newPayment === currentPayment) {
                        return;
                    }

                    var meta = statusDict[newStatus] || statusDict['pending'];
                    
                    var strip = document.getElementById('ticket-status-strip');
                    var iconEl = document.getElementById('ticket-status-icon');
                    var titleEl = document.getElementById('ticket-status-title');
                    var descEl = document.getElementById('ticket-status-desc');
                    var admissionEl = document.getElementById('ticket-admission-badge');
                    var paymentEl = document.getElementById('ticket-payment-status');

                    if (strip) {
                        strip.style.background = meta.bg;
                        strip.style.borderBottomColor = meta.border;
                    }
                    if (iconEl) {
                        iconEl.style.background = meta.color;
                        iconEl.innerHTML = meta.icon;
                    }
                    if (titleEl) {
                        titleEl.style.color = meta.color;
                        titleEl.textContent = meta.title;
                    }
                    if (descEl) {
                        descEl.textContent = meta.desc;
                    }
                    if (admissionEl) {
                        admissionEl.style.color = meta.color;
                        admissionEl.style.borderColor = meta.border;
                        admissionEl.textContent = meta.admission;
                    }
                    if (paymentEl && newPayment) {
                        var paymentLabels = {
                            'unpaid': 'Not Paid',
                            'pending_verification': 'Awaiting Verification',
                            'paid': 'Paid & Verified',
                            'refunded': 'Refunded'
                        };
                        var paymentColors = {
                            'unpaid': '#64748b',
                            'pending_verification': '#d97706',
                            'paid': '#16a34a',
                            'refunded': '#dc2626'
                        };
                        paymentEl.textContent = 'Status: ' + (paymentLabels[newPayment] || newPayment.toUpperCase());
                        paymentEl.style.color = paymentColors[newPayment] || '#64748b';
                    }

                    // Show Toast Notification
                    var toast = document.getElementById('live-toast');
                    var toastMsg = document.getElementById('toast-msg');
                    if (toast && toastMsg) {
                        toastMsg.innerHTML = (newStatus === 'confirmed')
                            ? '🎉 <strong>Seat Confirmed!</strong> Your class booking has been verified.'
                            : '⚡ <strong>Status Updated:</strong> ' + meta.title;
                        toast.style.display = 'block';
                        toast.style.background = meta.color;
                        setTimeout(function() { toast.style.display = 'none'; }, 6000);
                    }

                    currentStatus = newStatus;
                    currentPayment = newPayment;
                }

                // 1. Establish SSE Connection
                if (typeof EventSource !== 'undefined') {
                    try {
                        var sseUrl = "<?= h(url('actions/stream-booking-status.php')) ?>?ref=" + encodeURIComponent(bookingRef);
                        var sse = new EventSource(sseUrl);
                        sse.onmessage = function(event) {
                            try {
                                var data = JSON.parse(event.data);
                                if (data && data.status) {
                                    applyLiveUpdate(data.status, data.payment_status);
                                }
                            } catch (e) {}
                        };
                    } catch (err) {}
                }

                // 2. Periodic Polling Fallback (every 3 seconds)
                setInterval(function() {
                    var pollUrl = "<?= h(url('actions/check-booking-status.php')) ?>?ref=" + encodeURIComponent(bookingRef);
                    var xhr = new XMLHttpRequest();
                    xhr.open('GET', pollUrl, true);
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === 4 && xhr.status === 200) {
                            try {
                                var res = JSON.parse(xhr.responseText);
                                if (res && res.status) {
                                    applyLiveUpdate(res.status, res.payment_status);
                                }
                            } catch (e) {}
                        }
                    };
                    xhr.send();
                }, 3000);

            })();
            </script>

        <?php elseif (!empty($multipleBookings)): ?>
            <!-- Multiple Results found for Phone Number -->
            <div class="auth-card reveal" style="padding:28px;border-radius:16px;background:#ffffff;border:1px solid #e2e8f0;margin-bottom:30px">
                <h3 style="font-size:18px;color:#0f172a;margin-top:0">
                    <?= is_telugu() ? 'ఈ ఫోన్ నంబర్‌తో బుకింగ్‌లు కనుగొనబడ్డాయి' : 'Multiple Bookings Found' ?> (<?= count($multipleBookings) ?>)
                </h3>
                <p style="color:#64748b;font-size:13px">Please select a booking below to view its digital pass:</p>

                <div style="display:flex;flex-direction:column;gap:12px;margin-top:16px">
                    <?php foreach ($multipleBookings as $mb): 
                        $mbProg = is_telugu() && !empty($mb['program_title_te']) ? $mb['program_title_te'] : ($mb['program_title'] ?? 'Yoga Class');
                        $mbDate = date('d M Y', strtotime($mb['booking_date']));
                    ?>
                        <a href="<?= h(url('booking-status.php?ref=' . urlencode($mb['booking_ref']))) ?>" style="text-decoration:none;display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;transition:all 0.2s" onmouseover="this.style.background='#f0fdf4';this.style.borderColor='#16a34a'" onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                            <div>
                                <strong style="color:#0f172a;font-size:14px"><?= h($mbProg) ?></strong>
                                <div style="font-size:12px;color:#64748b;margin-top:2px">Ref: <strong><?= h($mb['booking_ref']) ?></strong> · Date: <?= h($mbDate) ?> · <?= (int)$mb['number_of_seats'] ?> Seat(s)</div>
                            </div>
                            <span class="badge badge--<?= $mb['status'] === 'confirmed' ? 'green' : ($mb['status'] === 'pending' ? 'orange' : 'gray') ?>" style="text-transform:capitalize">
                                <?= h($mb['status']) ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php elseif ($searchQuery !== ''): ?>
            <!-- No Record Found -->
            <div class="auth-card reveal" style="padding:48px 24px;text-align:center;border-radius:16px;background:#ffffff;border:1px solid #e2e8f0;margin-bottom:30px">
                <span style="font-size:40px;display:block;margin-bottom:12px">🔍</span>
                <h3 style="font-size:18px;color:#0f172a;margin-top:0">
                    <?= is_telugu() ? 'బుకింగ్ వివరాలు కనుగొనబడలేదు' : 'No Booking Found' ?>
                </h3>
                <p style="color:#64748b;font-size:13px;max-width:440px;margin:0 auto 20px">
                    <?= is_telugu() ? 'నమోదు చేసిన రిఫరెన్స్ లేదా ఫోన్ నంబర్‌తో సరిపోలే బుకింగ్ రికార్డ్ ఏదీ కనిపించలేదు. దయచేసి సరైన వివరాలను తనిఖీ చేసి మళ్లీ ప్రయత్నించండి.' : 'We could not find any active booking matching your search. Please double-check your Booking Reference ID, Phone Number, or UTR.' ?>
                </p>
                <a href="<?= h(url('schedule.php#booking-section')) ?>" class="button button--primary" style="padding:10px 20px;border-radius:24px;font-size:12px">
                    <?= is_telugu() ? 'కొత్త తరగతిని బుక్ చేసుకోండి' : 'Book a New Yoga Class' ?> →
                </a>
            </div>
        <?php else: ?>
            <!-- Initial Search Prompt -->
            <div class="auth-card reveal" style="padding:40px 24px;text-align:center;border-radius:16px;background:#ffffff;border:1px solid #e2e8f0;margin-bottom:30px">
                <span style="font-size:44px;display:block;margin-bottom:12px">🎟️</span>
                <h3 style="font-size:18px;color:#0f172a;margin-top:0">
                    <?= is_telugu() ? 'మీ బుకింగ్ రిఫరెన్స్ లేదా ఫోన్ నంబర్‌ను నమోదు చేయండి' : 'Look Up Your Booking Status Anytime' ?>
                </h3>
                <p style="color:#64748b;font-size:13px;max-width:460px;margin:0 auto 20px">
                    <?= is_telugu() ? 'తరగతిని బుక్ చేసుకున్న తర్వాత మీకు కేటాయించిన రిఫరెన్స్ ఐడీ (SYV-...) లేదా మీ ఫోన్ నంబర్‌ను పైన ఉన్న సెర్చ్ బాక్స్‌లో నమోదు చేయండి.' : 'Enter your Booking Reference ID (SYV-2026-...) or your registered Phone Number above to track your seat confirmation in real-time.' ?>
                </p>
                <a href="<?= h(url('schedule.php')) ?>" class="button button--outline" style="border-radius:24px;font-size:12px">
                    ← <?= is_telugu() ? 'సమయ పట్టికకు వెళ్ళండి' : 'View Weekly Schedule' ?>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>

<style>
/* Responsive Mobile Ticket Styles */
@media (max-width: 680px) {
    .ticket-main-grid {
        display: flex !important;
        flex-direction: column !important;
    }
    .ticket-left-col {
        border-right: none !important;
        border-bottom: 1.5px dashed #cbd5e1 !important;
        padding: 16px 14px !important;
    }
    .ticket-right-col {
        padding: 20px 14px !important;
        background: #fcfdfa !important;
        border-top: none !important;
    }
    .ticket-details-grid {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
    .ticket-header-band {
        padding: 14px 14px !important;
    }
    .ticket-status-strip {
        padding: 12px 14px !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 8px !important;
    }
    .ticket-footer-strip {
        padding: 10px 14px !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 4px !important;
    }
    .ticket-actions-toolbar {
        padding: 14px 14px !important;
        flex-direction: column !important;
    }
    .ticket-actions-toolbar > * {
        width: 100% !important;
    }
}

@page {
    size: portrait;
    margin: 8mm;
}

@media print {
    html, body {
        background: #ffffff !important;
        color: #000000 !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        font-size: 11pt !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    header, footer, .page-intro, .auth-card, .utility-bar, .main-nav-wrap, .no-print, .flash {
        display: none !important;
    }

    .section {
        padding: 0 !important;
        margin: 0 !important;
        background: none !important;
    }

    .container {
        max-width: 100% !important;
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    #printable-booking-pass {
        display: block !important;
        visibility: visible !important;
        position: relative !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 auto !important;
        box-shadow: none !important;
        border: 2px solid #334155 !important;
        border-radius: 12px !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    #printable-booking-pass * {
        visibility: visible !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>

<script>
function printPassTicket() {
    window.print();
}

function copyPassUrl(btn) {
    var url = window.location.href;
    var btnText = document.getElementById('copy-btn-text');
    var originalHtml = btnText ? btnText.innerHTML : '🔗 Copy Pass Link';

    function showSuccess() {
        if (btnText) {
            btnText.innerHTML = '✓ Copied!';
        }
        if (btn) {
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#16a34a';
            btn.style.background = '#f0fdf4';
        }
        var toast = document.getElementById('live-toast');
        var toastMsg = document.getElementById('toast-msg');
        if (toast && toastMsg) {
            toastMsg.innerHTML = '🔗 <strong>Link Copied!</strong> Booking pass URL copied to clipboard.';
            toast.style.display = 'block';
            toast.style.background = '#16a34a';
            setTimeout(function() { toast.style.display = 'none'; }, 3500);
        }
        setTimeout(function() {
            if (btnText) btnText.innerHTML = originalHtml;
            if (btn) {
                btn.style.borderColor = '';
                btn.style.color = '';
                btn.style.background = '';
            }
        }, 2200);
    }

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(showSuccess).catch(function() {
            fallbackCopy(url, showSuccess);
        });
    } else {
        fallbackCopy(url, showSuccess);
    }
}

function fallbackCopy(text, callback) {
    var textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.top = '0';
    textArea.style.left = '0';
    textArea.style.width = '2em';
    textArea.style.height = '2em';
    textArea.style.padding = '0';
    textArea.style.border = 'none';
    textArea.style.outline = 'none';
    textArea.style.boxShadow = 'none';
    textArea.style.background = 'transparent';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    try {
        var success = document.execCommand('copy');
        document.body.removeChild(textArea);
        if (success && callback) {
            callback();
        } else {
            prompt('Copy your booking pass link:', text);
        }
    } catch (e) {
        document.body.removeChild(textArea);
        prompt('Copy your booking pass link:', text);
    }
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
