<?php
declare(strict_types=1);

/**
 * book_class.php
 * Handles incoming AJAX booking requests with MySQL database transactions
 * and row locking (SELECT ... FOR UPDATE) to prevent race conditions and overbooking.
 */

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
}

// Allow OPTIONS preflight for APIs
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed. Use POST.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Start session if not started already
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    @session_start();
}

require_once __DIR__ . '/config/database.php';

// Parse incoming data (supports both JSON body and standard form POST)
$rawInput = file_get_contents('php://input');
$jsonData = json_decode($rawInput, true);

$scheduleId = 0;
$userId = 0;

if (is_array($jsonData)) {
    $scheduleId = (int)($jsonData['schedule_id'] ?? 0);
    $userId = (int)($jsonData['user_id'] ?? 0);
} else {
    $scheduleId = (int)($_POST['schedule_id'] ?? 0);
    $userId = (int)($_POST['user_id'] ?? 0);
}

// If no user_id passed, check logged-in session, otherwise assign guest/member default
if ($userId <= 0) {
    $userId = (int)($_SESSION['member_id'] ?? $_SESSION['user_id'] ?? 1);
}

if ($scheduleId <= 0) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid or missing schedule ID.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo = db();

    // ─────────────────────────────────────────────────────────────────
    // STRICT TRANSACTION & ROW-LOCKING IMPLEMENTATION
    // ─────────────────────────────────────────────────────────────────
    
    // 1. Begin MySQL ACID transaction
    $pdo->beginTransaction();

    // 2. Acquire exclusive row lock using "FOR UPDATE"
    // Any concurrent booking request on this same schedule row will BLOCK
    // and wait until this transaction completes (COMMIT or ROLLBACK).
    $lockStmt = $pdo->prepare("
        SELECT id, class_name, schedule_time, total_seats, available_seats 
        FROM class_schedules 
        WHERE id = :id 
        FOR UPDATE
    ");
    $lockStmt->execute(['id' => $scheduleId]);
    $schedule = $lockStmt->fetch(PDO::FETCH_ASSOC);

    // 3. Verify schedule existence
    if (!$schedule) {
        $pdo->rollBack();
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Class schedule not found.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $currentSeats = (int)$schedule['available_seats'];

    // 4. Thread-Safe Overbooking Check
    // If available seats are 0, safely reject the booking and release lock
    if ($currentSeats <= 0) {
        $pdo->rollBack();
        http_response_code(409); // Conflict / Sold Out
        echo json_encode([
            'success'         => false,
            'schedule_id'     => $scheduleId,
            'class_name'      => $schedule['class_name'],
            'available_seats' => 0,
            'is_sold_out'     => true,
            'message'         => 'Sorry, this class is completely sold out! No seats remaining.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 5. Decrement available seats atomically
    $updateStmt = $pdo->prepare("
        UPDATE class_schedules 
        SET available_seats = available_seats - 1 
        WHERE id = :id AND available_seats > 0
    ");
    $updateStmt->execute(['id' => $scheduleId]);

    // Safety verify: ensure row was actually updated
    if ($updateStmt->rowCount() === 0) {
        $pdo->rollBack();
        http_response_code(409);
        echo json_encode([
            'success'         => false,
            'schedule_id'     => $scheduleId,
            'available_seats' => 0,
            'is_sold_out'     => true,
            'message'         => 'Seat unavailable due to concurrent booking. Please try another class.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 6. Record booking in bookings table
    $insertStmt = $pdo->prepare("
        INSERT INTO bookings (user_id, schedule_id, booking_time) 
        VALUES (:user_id, :schedule_id, NOW())
    ");
    $insertStmt->execute([
        'user_id'     => $userId,
        'schedule_id' => $scheduleId,
    ]);
    $bookingId = (int)$pdo->lastInsertId();

    // 7. Commit transaction to permanently persist changes and release row lock
    $pdo->commit();

    $remainingSeats = $currentSeats - 1;

    // Return instant success response
    echo json_encode([
        'success'         => true,
        'booking_id'      => $bookingId,
        'schedule_id'     => $scheduleId,
        'class_name'      => $schedule['class_name'],
        'schedule_time'   => $schedule['schedule_time'],
        'available_seats' => $remainingSeats,
        'total_seats'     => (int)$schedule['total_seats'],
        'is_sold_out'     => ($remainingSeats <= 0),
        'message'         => 'Seat successfully reserved! We look forward to seeing you.'
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    // Safety rollback in case of any database error or timeout
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Booking transaction error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'A database error occurred while processing your booking. Please try again.'
    ], JSON_UNESCAPED_UNICODE);
}
