<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = is_telugu() ? 'ఫోటో గ్యాలరీ' : 'Photo Gallery';
$pageDescription = 'Supplied photographs from Sri Yoga Vikas Trust activities and yoga sessions.';
require __DIR__ . '/includes/header.php';

try {
    $dbCategories = db()->query("SELECT * FROM gallery_categories WHERE is_active = 1 ORDER BY display_order ASC, id ASC")->fetchAll();
    $dbPhotos = db()->query("
        SELECT p.*, c.name AS category_name, c.name_te AS category_name_te 
        FROM gallery_photos p 
        LEFT JOIN gallery_categories c ON p.category_id = c.id 
        WHERE p.is_active = 1 
        ORDER BY p.display_order ASC, p.id DESC
    ")->fetchAll();
} catch (Throwable $e) {
    $dbCategories = [];
    $dbPhotos = [];
}
?>
<section class="page-intro">
    <div class="container reveal">
        <p class="eyebrow"><span></span><?= is_telugu() ? 'మా గ్యాలరీ' : 'Our gallery' ?></p>
        <h1><?= is_telugu() ? 'యోగా, వెల్‌నెస్ &amp; పరివర్తన క్షణాలు' : 'Moments of Yoga, Wellness &amp; Transformation' ?></h1>
        <p class="lede"><?= is_telugu() ? 'శ్రీ యోగా వికాస్ ట్రస్ట్ తరగతులు, కార్యకలాపాలు మరియు కమ్యూనిటీ ఫోటోలను చూడండి.' : 'Explore glimpses of the institute’s classes, activities and community wellness sessions.' ?></p>
    </div>
</section>

<section class="section section--paper">
    <div class="container">
        <div class="gallery-toolbar reveal" role="toolbar" aria-label="Filter gallery photos">
            <button class="gallery-filter is-active" type="button" data-category="All" aria-pressed="true">▦ All Photos</button>
            <?php foreach ($dbCategories as $category): 
                $catName = is_telugu() && !empty($category['name_te']) ? $category['name_te'] : $category['name'];
            ?>
                <button class="gallery-filter" type="button" data-category="<?= h($category['name']) ?>" aria-pressed="false"><?= h($catName) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="gallery-grid">
        <?php if (!empty($dbPhotos)): ?>
            <?php foreach ($dbPhotos as $photo): 
                $cat = $photo['category_name'] ?? 'General';
                $caption = $photo['caption'] ?: $photo['title'] ?: 'Sri Yoga Vikas Trust';
                $alt = $photo['alt_text'] ?: $caption;
                $imgPath = $photo['image_path'];
            ?>
                <button class="gallery-tile reveal" type="button" data-category="<?= h($cat) ?>" data-image="<?= h(image_url($imgPath)) ?>" data-title="<?= h($caption) ?>" data-caption="<?= h($caption) ?>" data-alt="<?= h($alt) ?>">
                    <img src="<?= h(image_url($imgPath)) ?>" alt="<?= h($alt) ?>" loading="lazy" decoding="async">
                    <span class="gallery-tile__caption">
                        <small><?= h($cat) ?></small>
                        <strong><?= h($caption) ?></strong>
                        <b aria-hidden="true">▧</b>
                    </span>
                </button>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="data-notice" style="grid-column: 1 / -1">No photos in gallery yet.</p>
        <?php endif; ?>
        </div>
    </div>
</section>

<div class="lightbox" role="dialog" aria-modal="true" aria-label="Image viewer" hidden>
    <button class="lightbox__close" type="button" aria-label="Close image viewer">×</button>
    <button class="lightbox__prev" type="button" aria-label="Previous image">‹</button>
    <figure>
        <img class="lightbox__image" src="" alt="">
        <figcaption class="lightbox__caption">
            <strong data-lightbox-title></strong>
            <p data-lightbox-caption></p>
        </figcaption>
    </figure>
    <button class="lightbox__next" type="button" aria-label="Next image">›</button>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
