<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = is_telugu() ? 'మా గురువులు' : 'Our Instructors';
$pageDescription = 'Sri Yoga Vikas Trust instructor information and qualifications.';
require __DIR__ . '/includes/header.php';

try {
    $dbTeachers = db()->query("SELECT * FROM teachers WHERE is_active = 1 ORDER BY display_order ASC, id ASC")->fetchAll();
} catch (Throwable $e) {
    $dbTeachers = [];
}
?>
<section class="page-intro">
    <div class="container reveal">
        <p class="eyebrow"><span></span><?= is_telugu() ? 'బోధకులు' : 'Instructors page' ?></p>
        <h1><?= is_telugu() ? 'మా నిపుణులైన గురువులు' : 'Our Expert Instructors' ?></h1>
        <p class="lede"><?= is_telugu() ? 'శ్రీ యోగా వికాస్ ట్రస్ట్ అనుభవజ్ఞులైన మరియు సర్టిఫైడ్ యోగా గురువుల నుండి నేర్చుకోండి.' : 'Learn from the Sri Yoga Vikas Trust certified teaching team with deep expertise in traditional yoga, asanas, and wellness.' ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="teacher-grid">
        <?php if (!empty($dbTeachers)): ?>
            <?php foreach ($dbTeachers as $teacher): 
                $name = is_telugu() && !empty($teacher['name_te']) ? $teacher['name_te'] : $teacher['name'];
                $bio = is_telugu() && !empty($teacher['bio_te']) ? $teacher['bio_te'] : $teacher['bio'];
            ?>
                <article class="teacher-card reveal">
                    <div class="teacher-card__image" style="height: 280px; overflow: hidden;">
                        <?php if (!empty($teacher['photo'])): ?>
                            <img src="<?= h(image_url($teacher['photo'])) ?>" alt="<?= h($name) ?>" style="width: 100%; height: 280px; object-fit: cover; display: block; border-bottom: 1px solid #eee;">
                        <?php else: ?>
                            <span style="font-size:32px;display:flex;align-items:center;justify-content:center;height:100%;background:var(--primary-light,#dcfce7);color:var(--primary,#16a34a)">🧘</span>
                        <?php endif; ?>
                    </div>
                    <div style="background-color: #ffffff; padding: 1.5rem; position: relative; z-index: 2;">
                        <h2><?= h($name) ?></h2>
                        <?php if (!empty($teacher['role'])): ?><h3><?= h($teacher['role']) ?></h3><?php endif; ?>
                        <p>
                            <?php if (!empty($teacher['qualification'])): ?><strong><?= h($teacher['qualification']) ?></strong><br><?php endif; ?>
                            <?php if (!empty($teacher['specialisation'])): ?><?= h($teacher['specialisation']) ?><br><?php endif; ?>
                            <?php if (!empty($teacher['experience_years'])): ?><?= (int)$teacher['experience_years'] ?> years experience<br><?php endif; ?>
                            <?php if (!empty($bio)): ?><?= h($bio) ?><?php endif; ?>
                        </p>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="data-notice">No instructor profiles available at this moment.</p>
        <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
