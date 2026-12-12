<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = is_telugu() ? 'కార్యక్రమాలు & చర్యలు' : 'Events & Activities';
$pageDescription = 'Sri Yoga Vikas Trust events, workshops, and community yoga activities.';
require __DIR__ . '/includes/header.php';

try {
    $dbEvents = db()->query("
        SELECT * FROM events
        WHERE status != 'cancelled'
        ORDER BY is_featured DESC, event_date ASC
    ")->fetchAll();
} catch (Throwable $e) {
    $dbEvents = [];
}

$eventTypeLabels = [
    'workshop' => 'Workshop',
    'community' => 'Community',
    'institutional' => 'Institutional',
    'yoga_day' => 'Yoga Day',
    'special' => 'Special Event',
];
$eventTypeColors = [
    'workshop' => 'blue',
    'community' => 'green',
    'institutional' => 'gray',
    'yoga_day' => 'orange',
    'special' => 'orange',
];
$statusLabels = ['ongoing' => 'Happening Now', 'completed' => 'Completed', 'upcoming' => null];
?>
<section class="page-intro">
    <div class="container reveal">
        <p class="eyebrow"><span></span><?= is_telugu() ? 'కార్యక్రమాలు' : 'Events & activities' ?></p>
        <h1><?= is_telugu() ? 'సమాజం & సంస్థలలో యోగా' : 'Yoga in Community &amp; Institutions' ?></h1>
        <p class="lede"><?= h($approvedContent['eventContext']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($dbEvents)): ?>
            <p class="data-notice" style="text-align:center;"><strong>No events are scheduled right now.</strong> Check back soon, or follow our WhatsApp/YouTube channel for announcements.</p>
        <?php else: ?>
        <div class="event-grid">
            <?php foreach ($dbEvents as $ev):
                $title = is_telugu() && !empty($ev['title_te']) ? $ev['title_te'] : $ev['title'];
                $desc = is_telugu() && !empty($ev['description_te']) ? $ev['description_te'] : $ev['description'];
                $dateFormatted = date('d M Y', strtotime($ev['event_date']));
                $timeStr = !empty($ev['start_time'])
                    ? date('h:i A', strtotime($ev['start_time'])) . (!empty($ev['end_time']) ? ' – ' . date('h:i A', strtotime($ev['end_time'])) : '')
                    : null;
                $venue = trim(($ev['venue_name'] ?? '') . (($ev['venue_name'] && $ev['location']) ? ', ' : '') . ($ev['location'] ?? ''));
                $fee = $ev['registration_fee'] !== null ? '₹' . number_format((float)$ev['registration_fee'], 0) : 'Free';
            ?>
                <article class="event-card reveal">
                    <?php if (!empty($ev['image'])): ?>
                        <img src="<?= h(image_url($ev['image'])) ?>" alt="<?= h($title) ?>" loading="lazy">
                    <?php endif; ?>
                    <div>
                        <p class="card-kicker">
                            <span class="event-tag event-tag--<?= h($eventTypeColors[$ev['event_type']] ?? 'gray') ?>"><?= h($eventTypeLabels[$ev['event_type']] ?? ucfirst($ev['event_type'])) ?></span>
                            <?php if (!empty($statusLabels[$ev['status']])): ?>
                                <span class="event-tag event-tag--<?= $ev['status'] === 'ongoing' ? 'orange' : 'gray' ?>"><?= h($statusLabels[$ev['status']]) ?></span>
                            <?php endif; ?>
                        </p>
                        <h3><?= h($title) ?></h3>
                        <?php if ($desc): ?><p><?= h($desc) ?></p><?php endif; ?>
                        <p>
                            <strong><?= is_telugu() ? 'తేదీ:' : 'Date:' ?></strong> <?= h($dateFormatted) ?><?= $timeStr ? ' · ' . h($timeStr) : '' ?><br>
                            <?php if ($venue): ?><strong><?= is_telugu() ? 'స్థలం:' : 'Location:' ?></strong> <?= h($venue) ?><br><?php endif; ?>
                            <strong><?= is_telugu() ? 'రుసుము:' : 'Fee:' ?></strong> <?= h($fee) ?>
                            <?php if (!empty($ev['max_participants'])): ?> · <strong><?= is_telugu() ? 'సీట్లు:' : 'Capacity:' ?></strong> <?= (int)$ev['max_participants'] ?><?php endif; ?>
                        </p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
