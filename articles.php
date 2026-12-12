<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = is_telugu() ? 'యోగా & వెల్‌నెస్ బ్లాగ్' : 'Yoga & Wellness Blog';
$pageDescription = 'Sri Yoga Vikas Trust blog and wellness article insights.';
require __DIR__ . '/includes/header.php';

$articles = [
    [
        'title' => is_telugu() ? 'ఉదయం వేళ యోగాసనాల ప్రాముఖ్యత' : 'The Benefits of Early Morning Asanas',
        'summary' => is_telugu() 
            ? 'ఉదయం సాధన చేయడం ద్వారా రోజంతా శరీరం ఉత్సాహంగా, మనస్సు ప్రశాంతంగా ఉంటుంది.' 
            : 'Starting your morning with mindful postures awakens the nervous system, stimulates digestion, and sets an energising tone for the day.',
        'image' => 'outdoor',
        'alt' => 'Practicing early morning yoga asanas outdoors',
        'meta' => 'By Sri Yoga Vikas Team • August 2026',
    ],
    [
        'title' => is_telugu() ? 'ప్రాణాయామం మరియు శ్వాస పద్ధతులు' : 'Understanding Pranayama Breathing',
        'summary' => is_telugu() 
            ? 'సరైన శ్వాస పద్ధతులు ఊపిరితిత్తుల సామర్థ్యాన్ని పెంచి మానసిక ఒత్తిడిని తగ్గిస్తాయి.' 
            : 'Harness the power of conscious breath control to steady the mind, enhance vital capacity, and restore inner equilibrium.',
        'image' => 'meditation',
        'alt' => 'Pranayama breathing and meditation session',
        'meta' => 'By Sri Yoga Vikas Team • August 2026',
    ],
    [
        'title' => is_telugu() ? 'కీళ్ళ ఆరోగ్యం కోసం యోగా' : 'Yoga for Joint Health',
        'summary' => is_telugu() 
            ? 'సున్నితమైన వ్యాయామాలు మరియు కదలికలు కీళ్ళ నొప్పులను నివారించి చలనశీలతను పెంచుతాయి.' 
            : 'Gentle joint rotations and therapeutic movements preserve range of motion, improve circulation, and support long-term mobility.',
        'image' => 'kids',
        'alt' => 'Gentle yoga practice for mobility and joint health',
        'meta' => 'By Sri Yoga Vikas Team • August 2026',
    ],
    [
        'title' => is_telugu() ? 'ధ్యానం ద్వారా మానసిక ప్రశాంతత' : 'Finding Mental Peace Through Meditation',
        'summary' => is_telugu() 
            ? 'రోజూ కొద్దిసేపు చేసే ధ్యానం మనస్సులోని ఆందోళనను తొలగించి ఏకాగ్రతను పెంపొందిస్తుంది.' 
            : 'Discover simple daily stillness practices that calm mental chatter and nurture lasting emotional balance and clarity.',
        'image' => 'indoor',
        'alt' => 'Quiet indoor meditation practice',
        'meta' => 'By Sri Yoga Vikas Team • August 2026',
        'content' => is_telugu()
            ? '<p>ధ్యానం అనేది కేవలం ఆలోచనలను ఆపడం కాదు, మనస్సును ఒక క్రమపద్ధతిలో ఏకాగ్రత వైపు నడిపించడం.</p><p><strong>రోజువారీ చిట్కాలు:</strong></p><ul><li>ఉదయం 10-15 నిమిషాలు ప్రశాంత వాతావరణంలో కూర్చోండి.</li><li>శ్వాస గమనాన్ని గమనిస్తూ మనస్సును నిశ్చలంగా ఉంచండి.</li><li>క్రమమైన సాధన ద్వారా ఒత్తిడి మరియు అలసట తగ్గుతాయి.</li></ul>'
            : '<p>Meditation is not about eliminating thoughts; it is the practice of observing them with non-judgmental awareness and finding peace beneath mental turbulence.</p><p><strong>Practical Daily Steps:</strong></p><ul><li>Set aside 10-15 minutes every morning in a quiet, dedicated corner.</li><li>Focus gently on the rhythm of your natural breath.</li><li>Consistent daily practice reduces stress, enhances memory, and cultivates lasting emotional calm.</li></ul>',
    ],
];

// Add content for the other articles
$articles[0]['content'] = is_telugu()
    ? '<p>ఉదయం సాధన చేయడం వల్ల శరీరంలోని రక్త ప్రసరణ మెరుగుపడి జీర్ణవ్యవస్థ చురుగ్గా పనిచేస్తుంది.</p><p><strong>ముఖ్య ప్రయోజనాలు:</strong></p><ul><li>రోజంతా శరీరంలో శక్తి మరియు చురుకుదనం పెరుగుతుంది.</li><li>సూర్య నమస్కారాల ద్వారా వెన్నెముక మరియు కండరాలు దృఢపడతాయి.</li><li>మానసిక ప్రశాంతత లభిస్తుంది.</li></ul>'
    : '<p>Practicing yoga in the morning helps activate your lymphatic system, improves digestion, and balances cortisol levels naturally.</p><p><strong>Key Benefits:</strong></p><ul><li>Enhances mental clarity and sustained physical energy throughout the day.</li><li>Sun Salutations (Surya Namaskar) improve cardiovascular health and flexibility.</li><li>Builds mental discipline and grounding before daily tasks begin.</li></ul>';

$articles[1]['content'] = is_telugu()
    ? '<p>ప్రాణాయామం ప్రాణ శక్తిని నియంత్రించే శాస్త్రీయ పద్ధతి. అనులోమ విలోమ, కపాలభాతి వంటి ప్రక్రియలు ఊపిరితిత్తులను శుభ్రపరుస్తాయి.</p><p><strong>అభ్యాస సూచనలు:</strong></p><ul><li>ఖాళీ కడుపుతో ప్రశాంతమైన చోట కూర్చోవాలి.</li><li>నెమ్మదిగా, దీర్ఘంగా శ్వాస తీసుకోవాలి మరియు వదలాలి.</li><li>రోజూ 10 నిమిషాల ప్రాణాయామం రక్తపోటును సమతుల్యం చేస్తుంది.</li></ul>'
    : '<p>Pranayama is the science of conscious breath regulation. Practices like Nadi Shodhana and Kapalabhati cleanse the respiratory pathways and energize the nervous system.</p><p><strong>Guidelines:</strong></p><ul><li>Practice on an empty stomach in a well-ventilated space.</li><li>Keep the spine upright and breathe rhythmically without force.</li><li>Just 10 minutes daily regulates blood pressure and quiets overactive thoughts.</li></ul>';

$articles[2]['content'] = is_telugu()
    ? '<p>వయస్సుతో పాటు కీళ్ళలో వచ్చే దృఢత్వాన్ని మరియు నొప్పులను సున్నితమైన యోగా కదలికలతో నివారించవచ్చు.</p><p><strong>సూచించిన ఆసనాలు:</strong></p><ul><li>తాడాసనం, వృక్షాసనం మరియు సూక్ష్మ వ్యాయామాలు.</li><li>కీళ్ళ వద్ద రక్త ప్రసరణను మెరుగుపరిచి సయాటికా, మోకాళ్ళ నొప్పులను తగ్గిస్తాయి.</li></ul>'
    : '<p>Gentle therapeutic yoga poses stimulate synovial fluid circulation, lubricating joints and relieving stiffness caused by prolonged sitting or age-related wear.</p><p><strong>Recommended Routines:</strong></p><ul><li>Sukshma Vyayama (micro-movements) for ankles, knees, wrists, and neck.</li><li>Gentle Tadasana and supported standing postures build stability safely.</li></ul>';
?>
<section class="page-intro">
    <div class="container reveal">
        <p class="eyebrow"><span></span><?= is_telugu() ? 'బ్లాగ్ పేజీ' : 'Blog page' ?></p>
        <h1><?= is_telugu() ? 'యోగా &amp; వెల్‌నెస్ బ్లాగ్' : 'Yoga &amp; Wellness Blog' ?></h1>
        <p class="lede"><?= is_telugu() ? 'శ్రీ యోగా వికాస్ ట్రస్ట్ నిపుణుల నుండి యోగా చిట్కాలు, ఆరోగ్య సూచనలు మరియు సాంప్రదాయ జ్ఞానం.' : 'Practical wellness guidance, traditional yogic insights, and healthy living practices from our experienced instructors.' ?></p>
    </div>
</section>

<section class="section section--paper">
    <div class="container">
        <div class="article-grid">
            <?php foreach ($articles as $index => $article): ?>
                <article class="article-card reveal" style="display: flex; flex-direction: column; height: 100%; border-radius: 12px; overflow: hidden; background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(0,0,0,0.04);">
                    <img src="<?= h(image_url($images[$article['image']])) ?>" 
                         alt="<?= h($article['alt']) ?>" 
                         style="aspect-ratio:16/9;width:100%;height:auto;object-fit:cover;display:block" 
                         loading="lazy" 
                         decoding="async">
                    <div style="display: flex; flex-direction: column; height: 100%; padding: 20px;">
                        <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted,#64748b); margin-bottom: 8px; display: block; font-weight: 600;"><?= h($article['meta']) ?></span>
                        <h3 style="margin-bottom: 10px; font-size: 18px; line-height: 1.3; color: var(--forest,#184c2a);"><?= h($article['title']) ?></h3>
                        <p style="color: var(--text-muted,#64748b); font-size: 13.5px; line-height: 1.6; margin-bottom: 20px; flex-grow: 1;"><?= h($article['summary']) ?></p>
                        <button type="button" 
                                onclick="openArticleModal(<?= (int)$index ?>)"
                                class="button button--outline" 
                                style="color: var(--forest,#184c2a); font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; gap: 6px; margin-top: auto; border-radius: 20px; padding: 8px 16px; width: 100%; cursor: pointer;">
                            <?= is_telugu() ? 'వ్యాసం చదవండి' : 'Read Full Article' ?> <span aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:36px">
            <a class="button button--primary" href="<?= h(url('schedule.php')) ?>"><?= is_telugu() ? 'తరగతుల సమయ పట్టిక చూడండి' : 'Join a Yoga Class Session' ?> →</a>
        </div>
    </div>
</section>

<!-- Full Article Reader Modal Dialog -->
<div id="article-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.65);z-index:9999;backdrop-filter:blur(4px);padding:20px;overflow-y:auto;align-items:center;justify-content:center" onclick="if(event.target===this)closeArticleModal()">
    <div style="background:#ffffff;border-radius:18px;max-width:680px;width:100%;margin:auto;box-shadow:0 20px 50px rgba(0,0,0,0.25);overflow:hidden;position:relative;animation:slideUp 0.3s ease">
        <div style="background:linear-gradient(100deg,#184c2a 0%,#2d6f31 100%);color:#fff;padding:20px 24px;display:flex;justify-content:space-between;align-items:center">
            <h3 id="modal-article-title" style="margin:0;font-size:18px;color:#fff;font-family:var(--serif,Georgia,serif);line-height:1.3"></h3>
            <button type="button" onclick="closeArticleModal()" style="background:rgba(255,255,255,0.2);border:none;color:#fff;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center" aria-label="Close modal">✕</button>
        </div>
        <div style="padding:24px;max-height:70vh;overflow-y:auto;line-height:1.7;color:#334155;font-size:14.5px" id="modal-article-body"></div>
        <div style="background:#f8fafc;border-top:1px solid #e2e8f0;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
            <span style="font-size:12px;color:#64748b">Sri Yoga Vikas Trust · Wellness Knowledge</span>
            <button type="button" onclick="closeArticleModal()" class="button button--outline button--sm" style="border-radius:20px;padding:6px 16px;font-size:12px">Close</button>
        </div>
    </div>
</div>

<script>
var articlesData = <?= json_encode($articles) ?>;

function openArticleModal(idx) {
    var art = articlesData[idx];
    if (!art) return;
    document.getElementById('modal-article-title').textContent = art.title;
    document.getElementById('modal-article-body').innerHTML = '<div style="margin-bottom:16px;font-weight:600;color:var(--forest,#184c2a)">' + art.summary + '</div>' + art.content;
    var modal = document.getElementById('article-modal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeArticleModal() {
    var modal = document.getElementById('article-modal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeArticleModal();
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
