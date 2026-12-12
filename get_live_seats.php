<?php
declare(strict_types=1);

/**
 * get_live_seats.php
 * Lightweight polling endpoint returning up-to-the-millisecond seat availability.
 * Designed for frequent polling (every 5 seconds) by connected clients.
 */

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

require_once __DIR__ . '/config/database.php';

try {
    $pdo = db();

    $scheduleId = isset($_GET['schedule_id']) ? (int)$_GET['schedule_id'] : 0;

    if ($scheduleId > 0) {
        $stmt = $pdo->prepare("
            SELECT id, class_name, schedule_time, total_seats, available_seats 
            FROM class_schedules 
            WHERE id = :id 
            LIMIT 1
        ");
        $stmt->execute(['id' => $scheduleId]);
        $schedule = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$schedule) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Schedule not found.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $avail = (int)$schedule['available_seats'];
        $total = (int)$schedule['total_seats'];

        echo json_encode([
            'success'         => true,
            'schedule_id'     => (int)$schedule['id'],
            'class_name'      => $schedule['class_name'],
            'schedule_time'   => $schedule['schedule_time'],
            'available_seats' => $avail,
            'total_seats'     => $total,
            'is_sold_out'     => ($avail <= 0),
            'timestamp'       => time()
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Return all schedules for multi-class listing
    $stmt = $pdo->query("
        SELECT id, class_name, schedule_time, total_seats, available_seats 
        FROM class_schedules 
        ORDER BY schedule_time ASC, id ASC
    ");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $schedules = [];
    foreach ($rows as $row) {
        $avail = (int)$row['available_seats'];
        $total = (int)$row['total_seats'];
        $schedules[] = [
            'id'              => (int)$row['id'],
            'class_name'      => $row['class_name'],
            'schedule_time'   => $row['schedule_time'],
            'available_seats' => $avail,
            'total_seats'     => $total,
            'is_sold_out'     => ($avail <= 0),
            'percent_left'    => $total > 0 ? round(($avail / $total) * 100, 1) : 0,
        ];
    }

    echo json_encode([
        'success'   => true,
        'schedules' => $schedules,
        'count'     => count($schedules),
        'timestamp' => time(),
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch live seat data: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
