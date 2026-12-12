<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = is_telugu() ? 'హోమ్' : 'Home';
$pageDescription = is_telugu() ? 'శ్రీ యోగా వికాస్ ట్రస్ట్, యోగా మరియు ఫిట్‌నెస్ సెంటర్, రాజం, ఆంధ్రప్రదేశ్.' : 'Sri Yoga Vikas Trust, Yoga and Fitness Center in Rajam, Andhra Pradesh.';
require __DIR__ . '/includes/header.php';
$benefits = [
    [t('benefit_1_title'), t('benefit_1_desc'), 'certified'],
    [t('benefit_2_title'), t('benefit_2_desc'), 'guidance'],
    [t('benefit_3_title'), t('benefit_3_desc'), 'holistic'],
    [t('benefit_4_title'), t('benefit_4_desc'), 'community'],
    [t('benefit_5_title'), t('benefit_5_desc'), 'schedule'],
];

try {
    $dbTestimonials = db()->query("
        SELECT t.*, p.title AS program_title
        FROM testimonials t
        LEFT JOIN programs p ON p.id = t.program_id
        WHERE t.is_approved = 1
        ORDER BY t.is_featured DESC, t.display_order ASC, t.id DESC
        LIMIT 6
    ")->fetchAll();
} catch (Throwable $e) {
    $dbTestimonials = [];
}
?>
<section class="reference-hero">
    <div class="container reference-hero__grid">
        <div class="reference-hero__copy reveal">
            <p class="eyebrow"><span></span><?= h(t('hero_welcome')) ?></p>
            <h1><?= t('hero_title') ?></h1>
            <p><?= h(t('hero_subheading')) ?></p>
            <div class="hero-actions">
                <a class="button button--primary" href="<?= h(url('schedule.php')) ?>"><span class="btn-icon" aria-hidden="true">◉</span> <?= h(t('hero_book_class')) ?></a>
                <a class="button button--outline" href="<?= h(url('programs.php')) ?>"><span class="btn-icon" aria-hidden="true">▷</span> <?= h(t('hero_explore_programs')) ?></a>
            </div>
            <div class="hero-badge">
                <div class="hero-badge__avatars" aria-hidden="true">
                    <img class="hero-avatar" src="<?= h(image_url('assets/images/avatar-1.png')) ?>" alt="" width="34" height="34">
                    <img class="hero-avatar" src="<?= h(image_url('assets/images/avatar-2.png')) ?>" alt="" width="34" height="34">
                    <img class="hero-avatar" src="<?= h(image_url('assets/images/avatar-3.png')) ?>" alt="" width="34" height="34">
                    <img class="hero-avatar" src="<?= h(image_url('assets/images/avatar-4.png')) ?>" alt="" width="34" height="34">
                </div>
                <p class="hero-badge__text"><?= h($institute['tagline']) ?> <span aria-hidden="true">·</span> <?= h($approvedContent['whoCanJoin']) ?></p>
            </div>
        </div>
        <div class="reference-hero__art reveal" aria-label="Sri Yoga Vikas Trust yoga and spiritual heritage artwork">
            <span class="hero-sanskrit" lang="sa" aria-hidden="true">योगश्चित्तवृत्तिनिरोधः।</span>
            <img class="hero-center-art" src="<?= h(image_url('assets/images/hero-center.png')) ?>" alt="Meditating yogi in lotus chakra mandala" width="380" height="380">
            <img class="hero-guru" src="<?= h(image_url('assets/images/guru-sage.png')) ?>" alt="Traditional Indian yogic sage in meditation" width="320" height="428">
            <img class="hero-swami" src="<?= h(image_url('assets/images/swami-vivekananda.png')) ?>" alt="Swami Vivekananda in meditation posture" width="320" height="428">
            <img class="hero-leaf hero-leaf--1" src="<?= h(image_url('assets/images/hero-leaf.svg')) ?>" alt="" aria-hidden="true" width="70" height="105">
            <img class="hero-leaf hero-leaf--2" src="<?= h(image_url('assets/images/hero-leaf.svg')) ?>" alt="" aria-hidden="true" width="70" height="105">
        </div>
    </div>
</section>

<section class="reference-benefits" aria-label="Institute strengths">
    <div class="container reference-benefits__grid">
        <?php foreach ($benefits as [$title, $copy, $iconType]): ?>
            <article>
                <span class="benefit-icon benefit-icon--<?= h($iconType) ?>" aria-hidden="true">
                    <?php
                    $svgIcons = [
                        'certified' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 6 7 1-5 5 1.2 7L12 17.8 5.8 21 7 14 2 9l7-1z"/></svg>',
                        'guidance' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M6 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 4l2 2-6 6"/></svg>',
                        'holistic' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2v20M2 12h20M5.6 5.6l12.8 12.8M18.4 5.6L5.6 18.4"/></svg>',
                        'community' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="7" r="3"/><circle cx="17" cy="7" r="3"/><path d="M3 20c0-3 2.5-5.5 6-5.5 1.5 0 2.8.4 4 1.1"/><path d="M13 20c0-3 2-5.5 4-5.5s4 2.5 4 5.5"/></svg>',
                        'schedule' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
                    ];
                    echo $svgIcons[$iconType] ?? '';
                    ?>
                </span>
                <div><h2><?= h($title) ?></h2><p><?= h($copy) ?></p></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section reference-programs">
    <div class="container">
        <div class="section-heading reveal">
            <p class="eyebrow"><span></span><?= h(t('programs_eyebrow')) ?></p>
            <h2><?= h(t('programs_title')) ?></h2>
            <p><?= h(t('programs_subtitle')) ?></p>
        </div>
        <div class="reference-program-grid">
            <?php
            $programPoses = [
                'pose-asana.png',
                'pose-meditation.png',
                'pose-pranayama.png',
                'pose-kids.png',
                'pose-senior.png',
                'pose-wellness.png',
            ];
            foreach ($programs as $i => $program):
                $pose = $programPoses[$i % count($programPoses)];
            ?>
                <article class="reference-program-card reveal">
                    <div>
                        <h3><?= h($program['title']) ?></h3>
                        <p><?= h($program['description']) ?></p>
                        <a href="<?= h(url('programs.php')) ?>"><?= h(t('program_view_classes')) ?></a>
                    </div>
                    <img class="program-card__pose" src="<?= h(image_url('assets/images/' . $pose)) ?>" alt="" aria-hidden="true" width="110" height="110">
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="reference-schedule">
    <div class="container reference-schedule__inner">
        <div class="reference-schedule__nav">
            <p class="eyebrow"><span></span><?= h(t('schedule_eyebrow')) ?></p>
            <h2><?= h(t('schedule_title')) ?></h2>
            <a href="<?= h(url('schedule.php')) ?>"><?= h(t('schedule_view_full')) ?></a>
        </div>
        <div class="reference-schedule__carousel">
            <div class="reference-class-list" aria-label="Upcoming class schedule">
                <article class="schedule-card schedule-card--hatha">
                    <span class="schedule-card__time">06:00 AM</span>
                    <strong class="schedule-card__title"><?= h(t('schedule_hatha')) ?></strong>
                    <span class="schedule-card__level schedule-card__level--beginner"><?= h(t('level_beginner')) ?></span>
                    <small class="schedule-card__seats">12 / 20 <?= h(t('schedule_seats')) ?></small>
                    <img class="schedule-card__pose" src="<?= h(image_url('assets/images/schedule-pose.png')) ?>" alt="" aria-hidden="true" width="50" height="50">
                </article>
                <article class="schedule-card schedule-card--power">
                    <span class="schedule-card__time">08:00 AM</span>
                    <strong class="schedule-card__title"><?= h(t('schedule_power')) ?></strong>
                    <span class="schedule-card__level schedule-card__level--intermediate"><?= h(t('level_intermediate')) ?></span>
                    <small class="schedule-card__seats">8 / 15 <?= h(t('schedule_seats')) ?></small>
                    <img class="schedule-card__pose" src="<?= h(image_url('assets/images/schedule-pose.png')) ?>" alt="" aria-hidden="true" width="50" height="50">
                </article>
                <article class="schedule-card schedule-card--meditation">
                    <span class="schedule-card__time">06:00 PM</span>
                    <strong class="schedule-card__title"><?= h(t('schedule_meditation')) ?></strong>
                    <span class="schedule-card__level schedule-card__level--all"><?= h(t('level_all')) ?></span>
                    <small class="schedule-card__seats">15 / 20 <?= h(t('schedule_seats')) ?></small>
                    <img class="schedule-card__pose" src="<?= h(image_url('assets/images/schedule-pose.png')) ?>" alt="" aria-hidden="true" width="50" height="50">
                </article>
                <article class="schedule-card schedule-card--yin">
                    <span class="schedule-card__time">07:30 PM</span>
                    <strong class="schedule-card__title"><?= h(t('schedule_yin')) ?></strong>
                    <span class="schedule-card__level schedule-card__level--beginner"><?= h(t('level_beginner')) ?></span>
                    <small class="schedule-card__seats">10 / 15 <?= h(t('schedule_seats')) ?></small>
                    <img class="schedule-card__pose" src="<?= h(image_url('assets/images/schedule-pose.png')) ?>" alt="" aria-hidden="true" width="50" height="50">
                </article>
            </div>
        </div>
    </div>
</section>

<section class="section section--paper">
    <div class="container reference-about-grid">
        <img src="<?= h(image_url($images['community'])) ?>" alt="Sri Yoga Vikas Trust community activity photograph" width="540" height="340" loading="lazy" decoding="async">
        <div class="reveal">
            <p class="eyebrow"><span></span><?= h(t('about_eyebrow')) ?></p>
            <h2><?= h(t('about_title')) ?></h2>
            <p><?= h($approvedContent['about']) ?></p>
            <p><?= h($approvedContent['approach']) ?></p>
            <a class="button button--outline" href="<?= h(url('about.php')) ?>"><?= h(t('about_know_more')) ?></a>
        </div>
    </div>
</section>

<!-- TESTIMONIALS SECTION -->
<?php if (!empty($dbTestimonials)): ?>
<section class="section testimonials-section">
    <div class="container">
        <div class="section-heading reveal">
            <p class="eyebrow"><span></span>Testimonials</p>
            <h2>What Our Practitioners Say</h2>
            <p>Real experiences and transformations from members of our yoga community.</p>
        </div>
        <div class="testimonials-grid">
            <?php foreach ($dbTestimonials as $tm):
                $initial = strtoupper(substr(trim($tm['member_name']), 0, 1));
                $rating = max(1, min(5, (int)$tm['rating']));
            ?>
                <article class="testimonial-card reveal">
                    <span class="testimonial-card__quote" aria-hidden="true">&ldquo;</span>
                    <div class="testimonial-card__stars" aria-label="<?= $rating ?> out of 5 stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?><span class="<?= $i <= $rating ? 'is-filled' : '' ?>">★</span><?php endfor; ?>
                    </div>
                    <p class="testimonial-card__text">&ldquo;<?= h($tm['review_text']) ?>&rdquo;</p>
                    <div class="testimonial-card__author">
                        <?php if (!empty($tm['member_photo'])): ?>
                            <img src="<?= h(image_url($tm['member_photo'])) ?>" alt="" width="42" height="42" loading="lazy">
                        <?php else: ?>
                            <span class="testimonial-card__avatar" aria-hidden="true"><?= h($initial) ?></span>
                        <?php endif; ?>
                        <div>
                            <strong><?= h($tm['member_name']) ?></strong>
                            <span><?= h($tm['program_title'] ?? 'Community Member') ?></span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- FAQ SECTION -->
<section class="section section--paper">
    <div class="container">
        <div class="section-heading reveal">
            <p class="eyebrow"><span></span>FAQ</p>
            <h2>Frequently Asked Questions</h2>
            <p>Everything you need to know about joining our classes and practicing with us.</p>
        </div>
        <div class="event-grid">
            <div class="form-wrap reveal">
                <h3>Do I need prior experience to join?</h3>
                <p style="color:var(--muted);font-size:13px;line-height:1.6;margin-bottom:0;">No, prior experience is not required. Beginners are warmly welcome, and our instructors provide step-by-step guidance suitable for all fitness levels.</p>
            </div>
            <div class="form-wrap reveal">
                <h3>What should I bring to class?</h3>
                <p style="color:var(--muted);font-size:13px;line-height:1.6;margin-bottom:0;">Wear comfortable, flexible clothing and bring a water bottle. High-quality mats are provided at the center, though you may bring your own mat if preferred.</p>
            </div>
            <div class="form-wrap reveal">
                <h3>Are there age restrictions?</h3>
                <p style="color:var(--muted);font-size:13px;line-height:1.6;margin-bottom:0;">We offer specific batches for different age groups, including dedicated sessions for children (8+ years), adults, and senior citizens.</p>
            </div>
            <div class="form-wrap reveal">
                <h3>How do I book a class?</h3>
                <p style="color:var(--muted);font-size:13px;line-height:1.6;margin-bottom:0;">You can register a free account and book directly through our website schedule, or reach out to us via phone or visit the center directly.</p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
