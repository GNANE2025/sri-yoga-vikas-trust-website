<?php
/**
 * Sri Yoga Vikas Trust — Database Seeding Script
 * 
 * Securely populates verified trust content into:
 *  - programs
 *  - class_schedule
 *  - testimonials
 *  - events
 *  - teachers (ensures prerequisite instructor foreign keys exist)
 * 
 * Enforces utf8mb4 encoding for pristine Telugu character support and uses
 * PDO prepared statements for all database operations.
 */

declare(strict_types=1);

// Set strict UTF-8 header immediately
header('Content-Type: text/html; charset=UTF-8');

// Load database configuration
require_once __DIR__ . '/config/database.php';

$pageTitle = "Sri Yoga Vikas Trust — Database Seeder";
$error = null;
$seedStats = [
    'programs'       => 0,
    'class_schedule' => 0,
    'testimonials'   => 0,
    'events'         => 0,
    'teachers'       => 0,
];
$seededDetails = [
    'programs'       => [],
    'class_schedule' => [],
    'testimonials'   => [],
    'events'         => [],
];

try {
    // 1. Establish secure PDO connection
    $pdo = db();

    // 2. Strictly enforce utf8mb4 encoding
    $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Begin database transaction for atomic safety
    $pdo->beginTransaction();

    // -------------------------------------------------------------
    // STEP 0: Ensure Prerequisite Teachers Exist (Foreign Key Target)
    // -------------------------------------------------------------
    $teacherStmt = $pdo->prepare("SELECT id, name FROM teachers WHERE name LIKE :query LIMIT 1");
    $insertTeacherStmt = $pdo->prepare("
        INSERT INTO teachers (
            name, name_te, role, qualification, specialisation,
            experience_years, bio, is_active, display_order
        ) VALUES (
            :name, :name_te, :role, :qualification, :specialisation,
            :experience_years, :bio, 1, :display_order
        )
    ");

    $teacherMap = [];

    // Teacher 1: K.Srinivasarao
    $teacherStmt->execute([':query' => '%Srinivasarao%']);
    $t1 = $teacherStmt->fetch();
    if ($t1) {
        $teacherMap['K.Srinivasarao'] = (int)$t1['id'];
    } else {
        $insertTeacherStmt->execute([
            ':name'             => 'K. Srinivasarao',
            ':name_te'          => 'కె. శ్రీనివాసరావు',
            ':role'             => 'Founder & Head Instructor',
            ':qualification'    => 'M.Sc. Yoga and Consciousness',
            ':specialisation'   => 'Ashtanga Yoga',
            ':experience_years' => 12,
            ':bio'              => 'Founder of Sri Yoga Vikas Trust with 12 years of dedicated experience in yoga teaching and practice. Specializes in Ashtanga Yoga and conducts programs across Andhra Pradesh.',
            ':display_order'    => 1,
        ]);
        $teacherMap['K.Srinivasarao'] = (int)$pdo->lastInsertId();
        $seedStats['teachers']++;
    }

    // Teacher 2: K.Sowndarya
    $teacherStmt->execute([':query' => '%Sowndarya%']);
    $t2 = $teacherStmt->fetch();
    if ($t2) {
        $teacherMap['K.Sowndarya'] = (int)$t2['id'];
    } else {
        $insertTeacherStmt->execute([
            ':name'             => 'K. Sowndarya',
            ':name_te'          => 'కె. సౌందర్య',
            ':role'             => 'Yoga Instructor',
            ':qualification'    => 'PG Diploma in Yoga',
            ':specialisation'   => 'Ashtanga Yoga, Divya Garbhasamskar Yoga',
            ':experience_years' => 5,
            ':bio'              => 'Experienced yoga instructor with 5 years of teaching experience, specializing in Ashtanga Yoga and Divya Garbhasamskar Yoga for prenatal wellness.',
            ':display_order'    => 2,
        ]);
        $teacherMap['K.Sowndarya'] = (int)$pdo->lastInsertId();
        $seedStats['teachers']++;
    }


    // -------------------------------------------------------------
    // STEP 1: Insert PROGRAMS
    // -------------------------------------------------------------
    $programsData = [
        [
            'title'            => 'Ashtanga Yoga Practices',
            'title_te'         => 'అష్టాంగ యోగ సాధనలు',
            'description'      => 'A structured, progressive series of classical postures synchronized with rhythmic breath to build internal heat, core stamina, and mental clarity.',
            'description_te'   => 'శ్వాస మరియు శరీర కదలికలను సమన్వయం చేస్తూ అంతర్గత శక్తిని, శారీరక దృఢత్వాన్ని మరియు ఏకాగ్రతను పెంచే సంప్రదాయ అష్టాంగ యోగ సాధన.',
            'level'            => 'beginner',
            'duration_minutes' => 60,
            'fee_amount'       => 1000.00,
            'fee_period'       => 'per_month',
            'display_order'    => 1,
        ],
        [
            'title'            => 'Satvik Food & Healthy Living',
            'title_te'         => 'సాత్విక ఆహారం',
            'description'      => 'Foundational guidance in yogic nutrition, natural lifestyle practices, and mindful dietary balance for sustained vitality and digestive wellness.',
            'description_te'   => 'యోగ సంప్రదాయం ప్రకారం సహజ జీవన విధానం, సాత్విక ఆహార సూత్రాలు మరియు సంపూర్ణ శారీరక, మానసిక ఆరోగ్యానికి మార్గదర్శకాలు.',
            'level'            => 'all',
            'duration_minutes' => 45,
            'fee_amount'       => 800.00,
            'fee_period'       => 'per_month',
            'display_order'    => 2,
        ],
        [
            'title'            => 'Pranayama, Meditation & Mindfulness',
            'title_te'         => 'ప్రాణాయామం మరియు ధ్యానం',
            'description'      => 'Conscious breath regulation and guided silent meditation designed to steady the autonomic nervous system, release stress, and cultivate inner peace.',
            'description_te'   => 'ప్రాణాయామ శ్వాస ప్రక్రియలు మరియు నిశ్శబ్ద ధ్యాన సాధన ద్వారా ఒత్తిడి నివారణ, నాడీ వ్యవస్థ సమతుల్యత మరియు మానసిక ప్రశాంతత.',
            'level'            => 'all',
            'duration_minutes' => 60,
            'fee_amount'       => 800.00,
            'fee_period'       => 'per_month',
            'display_order'    => 3,
        ],
        [
            'title'            => 'Yoga Therapy',
            'title_te'         => 'యోగా థెరపీ',
            'description'      => 'Targeted therapeutic asanas and gentle rehabilitation sequences customized for managing chronic ailments, musculoskeletal tension, and individual health recovery.',
            'description_te'   => 'దీర్ఘకాలిక శారీరక సమస్యలు, నొప్పుల నివారణ మరియు సంపూర్ణ స్వస్థత కొరకు ప్రత్యేకంగా రూపొందించిన అనుకూల చికిత్సా యోగా పద్ధతులు.',
            'level'            => 'advanced',
            'duration_minutes' => 90,
            'fee_amount'       => 1500.00,
            'fee_period'       => 'per_month',
            'display_order'    => 4,
        ],
    ];

    $checkProgramStmt = $pdo->prepare("SELECT id FROM programs WHERE title = :title LIMIT 1");
    $insertProgramStmt = $pdo->prepare("
        INSERT INTO programs (
            title, title_te, description, description_te,
            level, duration_minutes, fee_amount, fee_period,
            is_active, display_order
        ) VALUES (
            :title, :title_te, :description, :description_te,
            :level, :duration_minutes, :fee_amount, :fee_period,
            1, :display_order
        )
    ");

    $programIds = [];

    foreach ($programsData as $prog) {
        $checkProgramStmt->execute([':title' => $prog['title']]);
        $existing = $checkProgramStmt->fetch();

        if ($existing) {
            $progId = (int)$existing['id'];
            // Update to latest verified specifications
            $updateProgStmt = $pdo->prepare("
                UPDATE programs SET
                    title_te = :title_te,
                    description = :description,
                    description_te = :description_te,
                    level = :level,
                    duration_minutes = :duration_minutes,
                    fee_amount = :fee_amount,
                    fee_period = :fee_period,
                    is_active = 1,
                    display_order = :display_order
                WHERE id = :id
            ");
            $updateProgStmt->execute([
                ':title_te'         => $prog['title_te'],
                ':description'      => $prog['description'],
                ':description_te'   => $prog['description_te'],
                ':level'            => $prog['level'],
                ':duration_minutes' => $prog['duration_minutes'],
                ':fee_amount'       => $prog['fee_amount'],
                ':fee_period'       => $prog['fee_period'],
                ':display_order'    => $prog['display_order'],
                ':id'               => $progId,
            ]);
            $actionLabel = 'Updated';
        } else {
            $insertProgramStmt->execute([
                ':title'            => $prog['title'],
                ':title_te'         => $prog['title_te'],
                ':description'      => $prog['description'],
                ':description_te'   => $prog['description_te'],
                ':level'            => $prog['level'],
                ':duration_minutes' => $prog['duration_minutes'],
                ':fee_amount'       => $prog['fee_amount'],
                ':fee_period'       => $prog['fee_period'],
                ':display_order'    => $prog['display_order'],
            ]);
            $progId = (int)$pdo->lastInsertId();
            $seedStats['programs']++;
            $actionLabel = 'Inserted';
        }

        $programIds[$prog['title']] = $progId;
        $seededDetails['programs'][] = [
            'id'       => $progId,
            'title'    => $prog['title'],
            'title_te' => $prog['title_te'],
            'level'    => ucfirst($prog['level']),
            'duration' => $prog['duration_minutes'] . ' mins',
            'fee'      => '₹' . number_format($prog['fee_amount'], 2),
            'action'   => $actionLabel,
        ];
    }


    // -------------------------------------------------------------
    // STEP 2: Insert CLASS SCHEDULE
    // -------------------------------------------------------------
    // Day of week mapping: 0=Sunday, 1=Monday, 2=Tuesday, 3=Wednesday, 4=Thursday, 5=Friday, 6=Saturday
    $scheduleDefinitions = [
        [
            'program_title' => 'Ashtanga Yoga Practices',
            'teacher_key'   => 'K.Srinivasarao',
            'days'          => [
                ['day_num' => 1, 'name' => 'Monday'],
                ['day_num' => 3, 'name' => 'Wednesday'],
                ['day_num' => 5, 'name' => 'Friday'],
            ],
            'start_time'    => '06:00:00',
            'end_time'      => '07:00:00',
            'time_label'    => '06:00 AM - 07:00 AM',
            'location'      => 'Sri Yoga Vikas Main Hall, Rajam',
            'max_seats'     => 25,
        ],
        [
            'program_title' => 'Pranayama, Meditation & Mindfulness',
            'teacher_key'   => 'K.Sowndarya',
            'days'          => [
                ['day_num' => 2, 'name' => 'Tuesday'],
                ['day_num' => 4, 'name' => 'Thursday'],
            ],
            'start_time'    => '18:30:00',
            'end_time'      => '19:30:00',
            'time_label'    => '06:30 PM - 07:30 PM',
            'location'      => 'Meditation Sanctuary, Rajam',
            'max_seats'     => 30,
        ],
        [
            'program_title' => 'Yoga Therapy',
            'teacher_key'   => 'K.Srinivasarao',
            'days'          => [
                ['day_num' => 6, 'name' => 'Saturday'],
                ['day_num' => 0, 'name' => 'Sunday'],
            ],
            'start_time'    => '05:30:00',
            'end_time'      => '07:00:00',
            'time_label'    => '05:30 AM - 07:00 AM',
            'location'      => 'Therapy & Wellness Suite, Rajam',
            'max_seats'     => 15,
        ],
    ];

    $checkSchedStmt = $pdo->prepare("
        SELECT id FROM class_schedule 
        WHERE program_id = :program_id 
          AND day_of_week = :day_of_week 
          AND start_time = :start_time
        LIMIT 1
    ");

    $insertSchedStmt = $pdo->prepare("
        INSERT INTO class_schedule (
            program_id, teacher_id, day_of_week, start_time,
            end_time, max_seats, location, is_active
        ) VALUES (
            :program_id, :teacher_id, :day_of_week, :start_time,
            :end_time, :max_seats, :location, 1
        )
    ");

    foreach ($scheduleDefinitions as $schedDef) {
        $progId = $programIds[$schedDef['program_title']] ?? null;
        $teacherId = $teacherMap[$schedDef['teacher_key']] ?? null;

        if (!$progId) {
            continue;
        }

        foreach ($schedDef['days'] as $d) {
            $checkSchedStmt->execute([
                ':program_id'  => $progId,
                ':day_of_week' => $d['day_num'],
                ':start_time'  => $schedDef['start_time'],
            ]);
            $existingSched = $checkSchedStmt->fetch();

            if ($existingSched) {
                $schedId = (int)$existingSched['id'];
                $updateSchedStmt = $pdo->prepare("
                    UPDATE class_schedule SET
                        teacher_id = :teacher_id,
                        end_time = :end_time,
                        max_seats = :max_seats,
                        location = :location,
                        is_active = 1
                    WHERE id = :id
                ");
                $updateSchedStmt->execute([
                    ':teacher_id' => $teacherId,
                    ':end_time'   => $schedDef['end_time'],
                    ':max_seats'  => $schedDef['max_seats'],
                    ':location'   => $schedDef['location'],
                    ':id'         => $schedId,
                ]);
                $actionLabel = 'Updated';
            } else {
                $insertSchedStmt->execute([
                    ':program_id'  => $progId,
                    ':teacher_id'  => $teacherId,
                    ':day_of_week' => $d['day_num'],
                    ':start_time'  => $schedDef['start_time'],
                    ':end_time'    => $schedDef['end_time'],
                    ':max_seats'   => $schedDef['max_seats'],
                    ':location'    => $schedDef['location'],
                ]);
                $schedId = (int)$pdo->lastInsertId();
                $seedStats['class_schedule']++;
                $actionLabel = 'Inserted';
            }

            $seededDetails['class_schedule'][] = [
                'id'         => $schedId,
                'program'    => $schedDef['program_title'],
                'day'        => $d['name'],
                'time'       => $schedDef['time_label'],
                'instructor' => $schedDef['teacher_key'],
                'location'   => $schedDef['location'],
                'action'     => $actionLabel,
            ];
        }
    }


    // -------------------------------------------------------------
    // STEP 3: Insert TESTIMONIALS
    // -------------------------------------------------------------
    $testimonialsData = [
        [
            'member_name'   => 'Ramesh Kumar',
            'review_text'   => 'The peaceful environment in Rajam provides the perfect sanctuary for daily practice.',
            'rating'        => 5,
            'is_approved'   => 1,
            'is_featured'   => 1,
            'display_order' => 1,
        ],
        [
            'member_name'   => 'Lakshmi Devi',
            'review_text'   => 'The expertise of the instructors is truly outstanding. Highly recommend.',
            'rating'        => 5,
            'is_approved'   => 1,
            'is_featured'   => 1,
            'display_order' => 2,
        ],
    ];

    $checkTestimonialStmt = $pdo->prepare("
        SELECT id FROM testimonials 
        WHERE member_name = :member_name 
        LIMIT 1
    ");

    $insertTestimonialStmt = $pdo->prepare("
        INSERT INTO testimonials (
            member_name, review_text, rating,
            is_approved, is_featured, display_order
        ) VALUES (
            :member_name, :review_text, :rating,
            :is_approved, :is_featured, :display_order
        )
    ");

    foreach ($testimonialsData as $testim) {
        $checkTestimonialStmt->execute([':member_name' => $testim['member_name']]);
        $existing = $checkTestimonialStmt->fetch();

        if ($existing) {
            $testimId = (int)$existing['id'];
            $updateTestimStmt = $pdo->prepare("
                UPDATE testimonials SET
                    review_text = :review_text,
                    rating = :rating,
                    is_approved = :is_approved,
                    is_featured = :is_featured,
                    display_order = :display_order
                WHERE id = :id
            ");
            $updateTestimStmt->execute([
                ':review_text'   => $testim['review_text'],
                ':rating'        => $testim['rating'],
                ':is_approved'   => $testim['is_approved'],
                ':is_featured'   => $testim['is_featured'],
                ':display_order' => $testim['display_order'],
                ':id'            => $testimId,
            ]);
            $actionLabel = 'Updated';
        } else {
            $insertTestimonialStmt->execute([
                ':member_name'   => $testim['member_name'],
                ':review_text'   => $testim['review_text'],
                ':rating'        => $testim['rating'],
                ':is_approved'   => $testim['is_approved'],
                ':is_featured'   => $testim['is_featured'],
                ':display_order' => $testim['display_order'],
            ]);
            $testimId = (int)$pdo->lastInsertId();
            $seedStats['testimonials']++;
            $actionLabel = 'Inserted';
        }

        $seededDetails['testimonials'][] = [
            'id'          => $testimId,
            'member_name' => $testim['member_name'],
            'rating'      => str_repeat('★', $testim['rating']),
            'review_text' => $testim['review_text'],
            'action'      => $actionLabel,
        ];
    }


    // -------------------------------------------------------------
    // STEP 4: Insert EVENTS
    // -------------------------------------------------------------
    $eventsData = [
        [
            'title'            => 'Community Yoga Awareness Camp',
            'title_te'         => 'కమ్యూనిటీ యోగా అవగాహన శిబిరం',
            'description'      => 'Free open-air yoga session.',
            'description_te'   => 'ప్రజలందరికీ ఉచితంగా నిర్వహించే బహిరంగ యోగా అవగాహన శిబిరం, ప్రాణాయామ సాధన మరియు సంపూర్ణ ఆరోగ్య మార్గదర్శకాలు.',
            'event_type'       => 'community',
            'event_date'       => '2026-10-15',
            'start_time'       => '06:30:00',
            'end_time'         => '08:30:00',
            'location'         => 'Near Maruthi Car Showroom, Srikakulam Road, Rajam',
            'venue_name'       => 'Sri Yoga Vikas Bhavan Grounds',
            'max_participants' => 100,
            'registration_fee' => 0.00,
            'is_featured'      => 1,
            'status'           => 'upcoming',
        ],
    ];

    $checkEventStmt = $pdo->prepare("SELECT id FROM events WHERE title = :title LIMIT 1");
    $insertEventStmt = $pdo->prepare("
        INSERT INTO events (
            title, title_te, description, description_te,
            event_type, event_date, start_time, end_time,
            location, venue_name, max_participants, registration_fee,
            is_featured, status
        ) VALUES (
            :title, :title_te, :description, :description_te,
            :event_type, :event_date, :start_time, :end_time,
            :location, :venue_name, :max_participants, :registration_fee,
            :is_featured, :status
        )
    ");

    foreach ($eventsData as $evt) {
        $checkEventStmt->execute([':title' => $evt['title']]);
        $existing = $checkEventStmt->fetch();

        if ($existing) {
            $evtId = (int)$existing['id'];
            $updateEvtStmt = $pdo->prepare("
                UPDATE events SET
                    title_te = :title_te,
                    description = :description,
                    description_te = :description_te,
                    event_type = :event_type,
                    event_date = :event_date,
                    start_time = :start_time,
                    end_time = :end_time,
                    location = :location,
                    venue_name = :venue_name,
                    max_participants = :max_participants,
                    registration_fee = :registration_fee,
                    is_featured = :is_featured,
                    status = :status
                WHERE id = :id
            ");
            $updateEvtStmt->execute([
                ':title_te'         => $evt['title_te'],
                ':description'      => $evt['description'],
                ':description_te'   => $evt['description_te'],
                ':event_type'       => $evt['event_type'],
                ':event_date'       => $evt['event_date'],
                ':start_time'       => $evt['start_time'],
                ':end_time'         => $evt['end_time'],
                ':location'         => $evt['location'],
                ':venue_name'       => $evt['venue_name'],
                ':max_participants' => $evt['max_participants'],
                ':registration_fee' => $evt['registration_fee'],
                ':is_featured'      => $evt['is_featured'],
                ':status'           => $evt['status'],
                ':id'               => $evtId,
            ]);
            $actionLabel = 'Updated';
        } else {
            $insertEventStmt->execute([
                ':title'            => $evt['title'],
                ':title_te'         => $evt['title_te'],
                ':description'      => $evt['description'],
                ':description_te'   => $evt['description_te'],
                ':event_type'       => $evt['event_type'],
                ':event_date'       => $evt['event_date'],
                ':start_time'       => $evt['start_time'],
                ':end_time'         => $evt['end_time'],
                ':location'         => $evt['location'],
                ':venue_name'       => $evt['venue_name'],
                ':max_participants' => $evt['max_participants'],
                ':registration_fee' => $evt['registration_fee'],
                ':is_featured'      => $evt['is_featured'],
                ':status'           => $evt['status'],
            ]);
            $evtId = (int)$pdo->lastInsertId();
            $seedStats['events']++;
            $actionLabel = 'Inserted';
        }

        $seededDetails['events'][] = [
            'id'           => $evtId,
            'title'        => $evt['title'],
            'title_te'     => $evt['title_te'],
            'date'         => $evt['event_date'],
            'max_students' => $evt['max_participants'],
            'status'       => ucfirst($evt['status']),
            'action'       => $actionLabel,
        ];
    }

    // Commit all changes
    $pdo->commit();

} catch (\Throwable $ex) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $error = $ex->getMessage();
}

$totalInserted = array_sum($seedStats);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        :root {
            --primary: #1b4332;
            --primary-light: #2d6a4f;
            --accent: #52b788;
            --accent-soft: #d8f3dc;
            --bg-page: #f8faf9;
            --surface: #ffffff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --shadow: 0 4px 6px -1px rgba(0,0,0,0.06), 0 2px 4px -2px rgba(0,0,0,0.04);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.08), 0 4px 6px -4px rgba(0,0,0,0.03);
            --radius: 12px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            line-height: 1.5;
            padding: 32px 16px;
        }

        .container {
            max-width: 1040px;
            margin: 0 auto;
        }

        .header-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: #ffffff;
            border-radius: var(--radius);
            padding: 32px;
            margin-bottom: 28px;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .header-card::after {
            content: "";
            position: absolute;
            top: -40px;
            right: -40px;
            width: 180px;
            height: 180px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            padding: 4px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 9999px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 12px;
        }

        .header-card h1 {
            font-size: 1.85rem;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.01em;
        }

        .header-card p {
            color: rgba(255, 255, 255, 0.88);
            font-size: 0.98rem;
            max-width: 680px;
        }

        .meta-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.9);
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .meta-item code {
            background: rgba(0, 0, 0, 0.25);
            padding: 2px 6px;
            border-radius: 4px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            transition: transform 0.15s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1.1;
        }

        .stat-sub {
            font-size: 0.82rem;
            color: var(--success);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .content-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            margin-bottom: 24px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .content-header {
            padding: 18px 24px;
            background: #fafbfc;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content-header h2 {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--primary);
        }

        .count-badge {
            background: var(--accent-soft);
            color: var(--primary);
            font-size: 0.78rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 9999px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
            text-align: left;
        }

        th {
            background: #fdfdfd;
            color: var(--text-muted);
            font-weight: 600;
            padding: 12px 18px;
            border-bottom: 1px solid var(--border);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            color: var(--text-main);
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #f9fbf9;
        }

        .telugu-text {
            font-family: "Gautami", "Vani", "Nirmala UI", sans-serif;
            color: #047857;
            font-size: 0.96rem;
            font-weight: 500;
        }

        .badge-status {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 6px;
        }

        .badge-inserted {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .badge-updated {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 20px;
            border-radius: var(--radius);
            margin-bottom: 24px;
        }

        .alert-error h3 {
            font-size: 1.05rem;
            margin-bottom: 6px;
        }

        .action-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 32px;
            padding: 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            align-items: center;
            justify-content: space-between;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.15s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--primary-light);
            color: #ffffff;
        }

        .btn-outline {
            background: #ffffff;
            color: var(--primary);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            background: #f9fafb;
            border-color: #cbd5e1;
        }
    </style>
</head>
<body>

<div class="container">

    <?php if ($error): ?>
        <div class="alert-error">
            <h3>⚠️ Seeding Failed</h3>
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php endif; ?>

    <div class="header-card">
        <span class="brand-badge">Sri Yoga Vikas Trust</span>
        <h1>Database Seeding Successful</h1>
        <p>
            Verified trust content has been successfully seeded using PDO prepared statements.
            Strict <code>utf8mb4</code> encoding ensures high-fidelity Telugu script representation.
        </p>

        <div class="meta-strip">
            <div class="meta-item">
                <span>Database:</span>
                <code><?= htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') ?></code>
            </div>
            <div class="meta-item">
                <span>Charset:</span>
                <code>utf8mb4_unicode_ci</code>
            </div>
            <div class="meta-item">
                <span>Total Operations:</span>
                <strong><?= count($seededDetails['programs']) + count($seededDetails['class_schedule']) + count($seededDetails['testimonials']) + count($seededDetails['events']) ?> items verified</strong>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Programs</div>
            <div class="stat-value"><?= count($seededDetails['programs']) ?></div>
            <div class="stat-sub">
                ✓ <?= $seedStats['programs'] ?> newly inserted, <?= count($seededDetails['programs']) - $seedStats['programs'] ?> synchronized
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Schedule Slots</div>
            <div class="stat-value"><?= count($seededDetails['class_schedule']) ?></div>
            <div class="stat-sub">
                ✓ <?= $seedStats['class_schedule'] ?> newly inserted, <?= count($seededDetails['class_schedule']) - $seedStats['class_schedule'] ?> synchronized
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Testimonials</div>
            <div class="stat-value"><?= count($seededDetails['testimonials']) ?></div>
            <div class="stat-sub">
                ✓ <?= $seedStats['testimonials'] ?> newly inserted, <?= count($seededDetails['testimonials']) - $seedStats['testimonials'] ?> synchronized
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Events</div>
            <div class="stat-value"><?= count($seededDetails['events']) ?></div>
            <div class="stat-sub">
                ✓ <?= $seedStats['events'] ?> newly inserted, <?= count($seededDetails['events']) - $seedStats['events'] ?> synchronized
            </div>
        </div>
    </div>

    <!-- Table 1: Programs -->
    <div class="content-card">
        <div class="content-header">
            <h2>Yoga Programs (<code>programs</code>)</h2>
            <span class="count-badge"><?= count($seededDetails['programs']) ?> Records</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title (English)</th>
                        <th>Title (Telugu / తెలుగు)</th>
                        <th>Level</th>
                        <th>Duration</th>
                        <th>Monthly Fee</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($seededDetails['programs'] as $row): ?>
                        <tr>
                            <td>#<?= (int)$row['id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><span class="telugu-text"><?= htmlspecialchars($row['title_te'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars($row['level'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['duration'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><strong><?= htmlspecialchars($row['fee'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td>
                                <span class="badge-status <?= $row['action'] === 'Inserted' ? 'badge-inserted' : 'badge-updated' ?>">
                                    <?= htmlspecialchars($row['action'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table 2: Class Schedule -->
    <div class="content-card">
        <div class="content-header">
            <h2>Weekly Class Schedule (<code>class_schedule</code>)</h2>
            <span class="count-badge"><?= count($seededDetails['class_schedule']) ?> Timetable Slots</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Program</th>
                        <th>Day</th>
                        <th>Timing</th>
                        <th>Instructor</th>
                        <th>Location</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($seededDetails['class_schedule'] as $row): ?>
                        <tr>
                            <td>#<?= (int)$row['id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['program'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars($row['day'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['time'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['instructor'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="badge-status <?= $row['action'] === 'Inserted' ? 'badge-inserted' : 'badge-updated' ?>">
                                    <?= htmlspecialchars($row['action'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table 3: Testimonials -->
    <div class="content-card">
        <div class="content-header">
            <h2>Student Testimonials (<code>testimonials</code>)</h2>
            <span class="count-badge"><?= count($seededDetails['testimonials']) ?> Reviews</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member Name</th>
                        <th>Rating</th>
                        <th>Review Text</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($seededDetails['testimonials'] as $row): ?>
                        <tr>
                            <td>#<?= (int)$row['id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['member_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td style="color: #f59e0b; font-size: 1.05rem;"><?= htmlspecialchars($row['rating'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>&ldquo;<?= htmlspecialchars($row['review_text'], ENT_QUOTES, 'UTF-8') ?>&rdquo;</td>
                            <td>
                                <span class="badge-status <?= $row['action'] === 'Inserted' ? 'badge-inserted' : 'badge-updated' ?>">
                                    <?= htmlspecialchars($row['action'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table 4: Events -->
    <div class="content-card">
        <div class="content-header">
            <h2>Events & Awareness Camps (<code>events</code>)</h2>
            <span class="count-badge"><?= count($seededDetails['events']) ?> Event</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title (English)</th>
                        <th>Title (Telugu / తెలుగు)</th>
                        <th>Event Date</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($seededDetails['events'] as $row): ?>
                        <tr>
                            <td>#<?= (int)$row['id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><span class="telugu-text"><?= htmlspecialchars($row['title_te'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars($row['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int)$row['max_students'] ?> seats</td>
                            <td><span style="color: #059669; font-weight: 600;"><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>
                                <span class="badge-status <?= $row['action'] === 'Inserted' ? 'badge-inserted' : 'badge-updated' ?>">
                                    <?= htmlspecialchars($row['action'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="action-bar">
        <div>
            <span style="font-size: 0.88rem; color: var(--text-muted);">Quick Navigation to Live Pages:</span>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="programs.php" class="btn btn-outline">Explore Classes</a>
            <a href="schedule.php" class="btn btn-outline">View Timetable</a>
            <a href="events.php" class="btn btn-outline">Upcoming Events</a>
            <a href="admin/" class="btn btn-primary">Open Admin Portal &rarr;</a>
        </div>
    </div>

</div>

</body>
</html>
