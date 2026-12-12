<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/database/create_class_booking_tables.php'; // Ensures tables exist & sample data is seeded

$pageTitle = 'Live Class Booking & Real-Time Seat Tracker';
$pageDescription = 'Reserve your spot in upcoming yoga sessions with real-time seat availability and concurrency protection.';

// Optional header integration
if (file_exists(__DIR__ . '/includes/header.php')) {
    require_once __DIR__ . '/includes/header.php';
}

$pdo = db();
$stmt = $pdo->query("
    SELECT id, class_name, schedule_time, total_seats, available_seats 
    FROM class_schedules 
    ORDER BY schedule_time ASC, id ASC
");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #15803d;
            --primary-dark: #14532d;
            --primary-light: #dcfce7;
            --amber: #d97706;
            --amber-light: #fef3c7;
            --rose: #e11d48;
            --rose-light: #ffe4e6;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-200: #e2e8f0;
            --slate-50: #f8fafc;
            --radius-lg: 16px;
            --radius-md: 12px;
            --shadow-card: 0 10px 25px -5px rgba(15, 23, 42, 0.06), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
            --shadow-hover: 0 20px 30px -10px rgba(21, 128, 61, 0.15);
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f1f5f9;
            color: var(--slate-900);
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        .booking-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px 60px;
        }

        /* ── Header Banner ── */
        .header-card {
            background: linear-gradient(135deg, #14532d 0%, #166534 50%, #15803d 100%);
            color: #ffffff;
            border-radius: var(--radius-lg);
            padding: 36px 32px;
            box-shadow: 0 20px 40px -15px rgba(20, 83, 45, 0.4);
            position: relative;
            overflow: hidden;
            margin-bottom: 36px;
        }

        .header-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 380px;
            height: 380px;
            background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .header-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: #4ade80;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.7);
            animation: livePulse 2s infinite;
        }

        @keyframes livePulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(74, 222, 128, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(74, 222, 128, 0); }
        }

        .header-title {
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
            font-weight: 800;
            margin: 0 0 8px;
            letter-spacing: -0.5px;
        }

        .header-desc {
            font-size: 15px;
            color: #bbf7d0;
            margin: 0;
            max-width: 650px;
        }

        /* ── Live Status Bar ── */
        .live-status-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            padding: 12px 20px;
            margin-bottom: 24px;
            font-size: 13.5px;
            color: var(--slate-700);
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }

        .sync-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
        }

        .sync-clock {
            font-family: monospace;
            background: var(--slate-50);
            padding: 2px 8px;
            border-radius: 6px;
            border: 1px solid var(--slate-200);
            font-size: 12px;
            color: var(--slate-900);
        }

        /* ── Class Grid ── */
        .classes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
        }

        /* ── Class Card ── */
        .class-card {
            background: #ffffff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--slate-200);
            padding: 24px;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            position: relative;
        }

        .class-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
            border-color: #86efac;
        }

        .class-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 12px;
        }

        .class-name {
            font-family: 'Outfit', sans-serif;
            font-size: 19px;
            font-weight: 700;
            color: var(--slate-900);
            margin: 0;
            line-height: 1.3;
        }

        .class-time {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--slate-500);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        /* ── Seat Indicator & Meter ── */
        .seat-section {
            background: var(--slate-50);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            border: 1px solid #f1f5f9;
            margin-bottom: 20px;
        }

        .seat-status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .seat-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--slate-700);
        }

        .seat-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12.5px;
            font-weight: 800;
            letter-spacing: 0.2px;
            transition: all 0.3s ease;
        }

        .seat-pill.available {
            background-color: var(--primary-light);
            color: var(--primary-dark);
        }

        .seat-pill.warning {
            background-color: var(--amber-light);
            color: #92400e;
        }

        .seat-pill.soldout {
            background-color: var(--rose-light);
            color: #9f1239;
        }

        /* Flash animation when polling detects change */
        @keyframes seatFlash {
            0% { transform: scale(1); filter: brightness(1); }
            50% { transform: scale(1.15); filter: brightness(1.2); }
            100% { transform: scale(1); filter: brightness(1); }
        }

        .seat-updated {
            animation: seatFlash 0.6s ease-in-out;
        }

        .progress-bar-bg {
            height: 8px;
            background-color: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background-color: var(--primary);
            border-radius: 4px;
            transition: width 0.4s ease, background-color 0.4s ease;
        }

        .progress-bar-fill.warning {
            background-color: var(--amber);
        }

        .progress-bar-fill.soldout {
            background-color: var(--rose);
        }

        /* ── Book Button ── */
        .btn-book {
            width: 100%;
            background-color: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: var(--radius-md);
            padding: 13px 20px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 4px 12px rgba(21, 128, 61, 0.2);
        }

        .btn-book:hover:not(:disabled) {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(20, 83, 45, 0.25);
        }

        .btn-book:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-book:disabled {
            background-color: #cbd5e1;
            color: #64748b;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        .btn-book.soldout {
            background-color: #f1f5f9;
            color: #94a3b8;
            border: 1px dashed #cbd5e1;
        }

        /* Spinner for AJAX state */
        .spinner {
            width: 16px;
            height: 16px;
            border: 2.5px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #ffffff;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ── Floating Notification Toast ── */
        .toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .toast {
            background: #ffffff;
            border-radius: var(--radius-md);
            padding: 14px 18px;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 280px;
            max-width: 420px;
            font-size: 14px;
            font-weight: 600;
            pointer-events: auto;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast.success {
            border-left: 5px solid var(--primary);
            color: var(--slate-900);
        }

        .toast.error {
            border-left: 5px solid var(--rose);
            color: #991b1b;
        }

        .toast-icon {
            font-size: 20px;
            flex-shrink: 0;
        }
    </style>
</head>
<body>

<div class="booking-container">
    <!-- Header Card -->
    <div class="header-card">
        <div class="header-badge">
            <span class="pulse-dot"></span>
            <span>Real-Time Seat Booking</span>
        </div>
        <h1 class="header-title">Yoga Class Live Booking &amp; Seat Tracker</h1>
        <p class="header-desc">
            Seats update in real time every 5 seconds. Thread-safe MySQL row locking ensures zero overbooking, even during peak simultaneous registrations.
        </p>
    </div>

    <!-- Live Status Bar -->
    <div class="live-status-bar">
        <div class="sync-indicator">
            <span class="pulse-dot"></span>
            <span>Live Polling Active:</span>
            <span style="color:var(--slate-500);font-weight:normal">Syncing every 5 seconds</span>
        </div>
        <div>
            <span>Last checked: </span>
            <span class="sync-clock" id="last-sync-clock">Connecting...</span>
        </div>
    </div>

    <!-- Classes Grid -->
    <div class="classes-grid" id="classes-container">
        <?php foreach ($classes as $c): ?>
            <?php 
                $avail = (int)$c['available_seats'];
                $total = (int)$c['total_seats'];
                $isSoldOut = ($avail <= 0);
                $isUrgent = ($avail > 0 && $avail <= 5);
                $percent = $total > 0 ? round(($avail / $total) * 100) : 0;
                $pillClass = $isSoldOut ? 'soldout' : ($isUrgent ? 'warning' : 'available');
                $formattedTime = date('D, M j • g:i A', strtotime($c['schedule_time']));
            ?>
            <div class="class-card" id="class-card-<?= (int)$c['id'] ?>" data-schedule-id="<?= (int)$c['id'] ?>">
                <div>
                    <div class="class-header">
                        <h2 class="class-name"><?= htmlspecialchars($c['class_name']) ?></h2>
                    </div>
                    <div class="class-time">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span><?= htmlspecialchars($formattedTime) ?></span>
                    </div>

                    <!-- Seat Counter Section -->
                    <div class="seat-section">
                        <div class="seat-status-row">
                            <span class="seat-label">Seats Remaining</span>
                            <!-- EXACT REQUIRED SPAN STRUCTURE -->
                            <div class="seat-pill <?= $pillClass ?>" id="seat-pill-<?= (int)$c['id'] ?>">
                                <span class="live-seats" id="seats-count-<?= (int)$c['id'] ?>" data-schedule-id="<?= (int)$c['id'] ?>"><?= $avail ?></span>
                                <span>/ <?= $total ?></span>
                            </div>
                        </div>

                        <!-- Visual Progress Bar -->
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill <?= $pillClass ?>" 
                                 id="progress-fill-<?= (int)$c['id'] ?>" 
                                 style="width: <?= $percent ?>%"></div>
                        </div>
                    </div>
                </div>

                <!-- Book Now Action Button -->
                <div>
                    <button class="btn-book <?= $isSoldOut ? 'soldout' : '' ?>" 
                            id="btn-book-<?= (int)$c['id'] ?>" 
                            data-schedule-id="<?= (int)$c['id'] ?>" 
                            <?= $isSoldOut ? 'disabled' : '' ?>
                            onclick="bookClass(<?= (int)$c['id'] ?>, this)">
                        <span class="btn-icon">⚡</span>
                        <span class="btn-text"><?= $isSoldOut ? 'Sold Out' : 'Book Now' ?></span>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Floating Toasts -->
<div class="toast-container" id="toast-container"></div>

<!-- ═════════════════════════════════════════════════════════════════════
     VANILLA JAVASCRIPT: BOOKING AJAX & LIVE POLLING
     ═════════════════════════════════════════════════════════════════════ -->
<script>
/**
 * 1. AJAX Function: Submit Booking
 * Submits the booking to book_class.php and instantly updates the DOM
 */
async function bookClass(scheduleId, btnElement) {
    if (!btnElement || btnElement.disabled) return;

    // Cache original button content & show spinner
    const btnText = btnElement.querySelector('.btn-text');
    const originalText = btnText ? btnText.textContent : 'Book Now';
    btnElement.disabled = true;
    btnElement.innerHTML = '<span class="spinner"></span> <span>Reserving Seat...</span>';

    try {
        const response = await fetch('book_class.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                schedule_id: scheduleId,
                user_id: 1 // Defaults to active member / session user
            })
        });

        const data = await response.json();

        if (response.ok && data.success) {
            // Instantly update DOM seat count
            updateSeatDisplay(scheduleId, data.available_seats, data.total_seats);
            showToast(data.message || 'Seat confirmed successfully!', 'success');

            // Reset button to booked state or sold out
            if (data.is_sold_out || data.available_seats <= 0) {
                btnElement.className = 'btn-book soldout';
                btnElement.innerHTML = '<span>✓ Booked (Class Now Full)</span>';
                btnElement.disabled = true;
            } else {
                btnElement.disabled = false;
                btnElement.innerHTML = '<span>⚡</span> <span class="btn-text">Book Another Seat</span>';
            }
        } else {
            // Handle Sold Out / Concurrency Conflict
            showToast(data.message || 'Unable to book seat.', 'error');
            if (data.is_sold_out || data.available_seats === 0) {
                updateSeatDisplay(scheduleId, 0, data.total_seats || 30);
                btnElement.className = 'btn-book soldout';
                btnElement.innerHTML = '<span>Sold Out</span>';
                btnElement.disabled = true;
            } else {
                btnElement.disabled = false;
                btnElement.innerHTML = `<span>⚡</span> <span class="btn-text">${originalText}</span>`;
            }
        }
    } catch (err) {
        console.error('Booking network error:', err);
        showToast('Network error while booking. Please try again.', 'error');
        btnElement.disabled = false;
        btnElement.innerHTML = `<span>⚡</span> <span class="btn-text">${originalText}</span>`;
    }
}

/**
 * 2. Helper: Update Seat DOM Elements
 */
function updateSeatDisplay(scheduleId, availableSeats, totalSeats) {
    const seatSpan = document.getElementById(`seats-count-` + scheduleId);
    const seatPill = document.getElementById(`seat-pill-` + scheduleId);
    const progressFill = document.getElementById(`progress-fill-` + scheduleId);
    const bookBtn = document.getElementById(`btn-book-` + scheduleId);

    if (!seatSpan) return;

    const oldSeats = parseInt(seatSpan.textContent, 10);
    const newSeats = parseInt(availableSeats, 10);

    // Update the counter text
    seatSpan.textContent = newSeats;

    // Flash animation if seat count changed
    if (oldSeats !== newSeats) {
        seatPill.classList.remove('seat-updated');
        void seatPill.offsetWidth; // Trigger reflow for re-animation
        seatPill.classList.add('seat-updated');
    }

    // Determine state styling
    const isSoldOut = newSeats <= 0;
    const isUrgent = newSeats > 0 && newSeats <= 5;
    const pillClass = isSoldOut ? 'soldout' : (isUrgent ? 'warning' : 'available');

    if (seatPill) {
        seatPill.className = `seat-pill ${pillClass}`;
    }

    if (progressFill && totalSeats > 0) {
        const percent = Math.max(0, Math.min(100, Math.round((newSeats / totalSeats) * 100)));
        progressFill.style.width = percent + '%';
        progressFill.className = `progress-bar-fill ${pillClass}`;
    }

    // Automatically sync button state
    if (bookBtn) {
        if (isSoldOut) {
            bookBtn.className = 'btn-book soldout';
            bookBtn.disabled = true;
            bookBtn.innerHTML = '<span>Sold Out</span>';
        } else if (bookBtn.disabled && bookBtn.classList.contains('soldout')) {
            // Re-enabled if seats were released
            bookBtn.className = 'btn-book';
            bookBtn.disabled = false;
            bookBtn.innerHTML = '<span>⚡</span> <span class="btn-text">Book Now</span>';
        }
    }
}

/**
 * 3. Real-Time Polling: Ping get_live_seats.php every 5 seconds
 * Keeps all open browser windows completely in sync with zero page refreshes.
 */
async function pollLiveSeats() {
    try {
        const response = await fetch('get_live_seats.php', {
            cache: 'no-store'
        });

        if (!response.ok) return;

        const data = await response.json();
        if (data && data.success && Array.isArray(data.schedules)) {
            data.schedules.forEach(item => {
                updateSeatDisplay(item.id, item.available_seats, item.total_seats);
            });

            // Update status clock
            const clockEl = document.getElementById('last-sync-clock');
            if (clockEl) {
                const d = new Date();
                clockEl.textContent = d.toLocaleTimeString();
            }
        }
    } catch (e) {
        console.warn('Seat sync polling skipped (offline or server busy):', e.message);
    }
}

// 4. Start 5-second polling timer
setInterval(pollLiveSeats, 5000);
document.addEventListener('DOMContentLoaded', pollLiveSeats);

/**
 * 5. Visual Notification Toast
 */
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    const icon = type === 'success' ? '✓' : '⚠️';
    toast.innerHTML = `<span class="toast-icon">${icon}</span> <span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => toast.classList.add('show'), 10);
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}
</script>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    require_once __DIR__ . '/includes/footer.php';
}
?>
</body>
</html>
