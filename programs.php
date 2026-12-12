<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = is_telugu() ? 'మా యోగా తరగతులు' : 'Our Yoga Classes';
$pageDescription = 'Sri Yoga Vikas Trust yoga and wellness programme areas.';
require __DIR__ . '/includes/header.php';

ensure_programs_fees();
$standardFees = get_standard_program_fees();

try {
    $dbPrograms = db()->query("SELECT * FROM programs WHERE is_active = 1 ORDER BY display_order ASC, id ASC")->fetchAll();
} catch (Throwable $e) {
    $dbPrograms = [];
}

$programPoses = [
    'assets/images/outdoor-practice.jpeg',
    'assets/images/community-talk.jpeg',
    'assets/images/yoga-message.jpeg',
    'assets/images/meditation-class.jpeg',
    'assets/images/indoor-class.jpeg',
    'assets/images/kids-activity.jpeg',
];
?>
<section class="page-intro">
    <div class="container reveal">
        <p class="eyebrow"><span></span><?= is_telugu() ? 'తరగతుల పేజీ' : 'Classes page' ?></p>
        <h1><?= is_telugu() ? 'మా యోగా తరగతులు' : 'Our Yoga Classes' ?></h1>
        <p class="lede"><?= is_telugu() ? 'అన్ని వయసుల మరియు ఫిట్‌నెస్ స్థాయిల కోసం రూపొందించబడిన మా యోగా కార్యక్రమాలు.' : 'Classes and wellness sessions designed for all age groups (8+ years), from beginners to experienced practitioners.' ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="class-filters" role="tablist" aria-label="Class-level filters">
            <button class="is-active" type="button" data-class-filter="all">All Classes</button>
            <button type="button" data-class-filter="beginner">Beginner</button>
            <button type="button" data-class-filter="intermediate">Intermediate</button>
            <button type="button" data-class-filter="advanced">Advanced</button>
            <button type="button" data-class-filter="kids">Kids</button>
            <button type="button" data-class-filter="senior">Senior</button>
        </div>

        <div class="program-grid reference-class-grid">
        <?php if (!empty($dbPrograms)): ?>
            <?php foreach ($dbPrograms as $classIndex => $prog): 
                $pId = (int)$prog['id'];
                $title = is_telugu() && !empty($prog['title_te']) ? $prog['title_te'] : $prog['title'];
                $desc = is_telugu() && !empty($prog['description_te']) ? $prog['description_te'] : $prog['description'];
                $img = !empty($prog['image']) ? $prog['image'] : $programPoses[$classIndex % count($programPoses)];
                $lvl = $prog['level'] ?? 'all';

                // Fee determination: database value with fallback to standard rate schedule
                $std = $standardFees[$pId] ?? null;
                $feeVal = ($prog['fee_amount'] !== null && (float)$prog['fee_amount'] > 0) 
                    ? (float)$prog['fee_amount'] 
                    : ($std ? $std['fee'] : 1000.0);
                $feePeriod = !empty($prog['fee_period']) 
                    ? $prog['fee_period'] 
                    : ($std ? $std['period'] : 'per_month');
                $periodText = $feePeriod ? '/' . str_replace(['per_', '_'], ['', ' '], $feePeriod) : '/mo';
            ?>
                <article class="program-card reference-class-card reveal" data-class-level="<?= h($lvl) ?>" style="display:flex;flex-direction:column;justify-content:space-between">
                    <div>
                        <div style="position:relative;overflow:hidden">
                            <img src="<?= h(image_url($img)) ?>" alt="<?= h($title) ?>" loading="<?= $classIndex < 4 ? 'eager' : 'lazy' ?>" decoding="async">
                            <div style="position:absolute;top:12px;right:12px;background:rgba(15,23,42,0.85);backdrop-filter:blur(4px);color:#86efac;font-weight:800;font-size:13px;padding:4px 10px;border-radius:20px;border:1px solid rgba(134,239,172,0.4);box-shadow:0 4px 10px rgba(0,0,0,0.2)">
                                ₹<?= number_format($feeVal, 0) ?> <small style="font-size:10.5px;color:#dcfce7;font-weight:500"><?= h($periodText) ?></small>
                            </div>
                        </div>
                        <div style="padding:18px">
                            <h3 style="margin-top:0"><?= h($title) ?></h3>
                            <p><?= h($desc ?: $approvedContent['programmeSummary']) ?></p>
                            <div class="program-meta" style="margin-bottom:14px">
                                <span>Level: <strong><?= h(ucfirst($lvl)) ?></strong></span>
                                <?php if (!empty($prog['duration_minutes'])): ?>
                                    <span>Duration: <strong><?= (int)$prog['duration_minutes'] ?> mins</strong></span>
                                <?php endif; ?>
                                <span style="color:#166534;font-weight:700">
                                    💰 Fee Rate: <strong style="font-size:14px;color:#15803d">₹<?= number_format($feeVal, 0) ?></strong> <small><?= h($periodText) ?></small>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div style="padding:0 18px 18px 18px;display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                        <a class="button button--primary" href="<?= h(url('schedule.php')) ?>" style="flex:1;text-align:center;justify-content:center;padding:9px 12px;font-size:12px;white-space:nowrap">
                            <?= is_telugu() ? 'స్లాట్ బుక్ చేయండి' : 'Book Class' ?> →
                        </a>
                        <a class="button button--outline" href="<?= h(url('pay.php?program_id=' . $pId)) ?>" style="padding:9px 12px;font-size:12px;border-color:#16a34a;color:#166534;background:#f0fdf4;white-space:nowrap;font-weight:700" title="<?= is_telugu() ? 'డైరెక్ట్ చెల్లింపు' : 'Direct Payment' ?>">
                            💳 ₹<?= number_format($feeVal, 0) ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="data-notice">No classes currently listed. Please check back soon.</p>
        <?php endif; ?>
        </div>

        <p class="data-notice class-filter-empty" hidden>No classes found in this category.</p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
