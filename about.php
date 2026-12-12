<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = is_telugu() ? 'శ్రీ యోగా వికాస్ ట్రస్ట్ గురించి' : 'About Sri Yoga Vikas Trust';
$pageDescription = is_telugu() ? 'శ్రీ యోగా వికాస్ ట్రస్ట్ - రాజం, ఆంధ్రప్రదేశ్‌లో నమోదిత యోగా మరియు ఫిట్‌నెస్ సెంటర్.' : 'About Sri Yoga Vikas Trust, Registered Yoga and Fitness Center in Rajam, Andhra Pradesh.';
require __DIR__ . '/includes/header.php';

if (is_telugu()) {
    $values = [
        ['సత్యం (Satya - Integrity)', 'ప్రతి యోగా మరియు ఫిట్‌నెస్ సాధనలో నిజాయితీ, నైతిక మార్గదర్శకత్వం మరియు పారదర్శక సేవ.', '◉'],
        ['కరుణ (Karuna - Compassion)', 'అన్ని వయసుల వారి సమగ్ర శ్రేయస్సు కోసం దయ, సానుభూతి మరియు నిస్వార్థ మార్గదర్శకత్వం.', '♥'],
        ['అభ్యాసం (Abhyasa - Excellence)', 'శారీరక శక్తి, మానసిక ప్రశాంతత మరియు ఆధ్యాత్మిక ఎదుగుదల కోసం నిరంతర సాధన.', '✦'],
        ['సంఘం (Sangha - Community)', 'పిల్లలు, విద్యార్థులు, విద్యాసంస్థలు, కోర్టులు మరియు పోలీసు శాఖలకు బహిరంగ సేవ.', '⌘'],
        ['పరంపర (Parampara - Tradition)', 'పతంజలి మహర్షి శాస్త్రీయ అష్టాంగ యోగ సూత్రాలు మరియు ప్రామాణిక పద్ధతులు.', '☸'],
    ];
} else {
    $values = [
        ['Integrity (Satya)', 'Dedicated to truthfulness, ethical guidance, and transparent practice in every yoga and fitness session.', '◉'],
        ['Compassion (Karuna)', 'Cultivating kindness, empathy, and holistic well-being for participants of all ages and backgrounds.', '♥'],
        ['Excellence (Abhyasa)', 'Continuous mindful dedication towards personal growth, physical vitality, and mental calmness.', '✦'],
        ['Community (Sangha)', 'Serving kids, students, schools, colleges, institutes, and public-service communities with an open heart.', '⌘'],
        ['Tradition (Parampara)', 'Authentic yoga practices informed by classical Patanjali yogic wisdom and proven techniques.', '☸'],
    ];
}
?>

<section class="page-intro">
    <div class="container reveal">
        <p class="eyebrow"><span></span><?= is_telugu() ? 'మా గురించి & విశ్వసనీయత' : 'About Us & Trust' ?></p>
        <h1><?= is_telugu() ? 'శ్రీ యోగా వికాస్ ట్రస్ట్ గురించి' : 'About Sri Yoga Vikas Trust' ?></h1>
        <p class="lede"><?= h($institute['tagline']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container about-story">
        <div class="reveal">
            <p class="eyebrow"><span></span><?= is_telugu() ? 'మా కథ & ఉద్దేశం' : 'Our Story' ?></p>
            <h2><?= is_telugu() ? 'ఆరోగ్యకరమైన, సంతోషకరమైన మరియు సామరస్యపూర్వకమైన జీవితాలను సృష్టించడం.' : 'Creating healthier, happier and harmonious lives.' ?></h2>
            <p><?= h($approvedContent['about']) ?></p>
            <p><?= h($approvedContent['approach']) ?></p>

            <!-- Sequence: Our Mission -> Our Vision -> Our Values -->
            <div class="about-pillars">
                <!-- 1. Our Mission -->
                <div class="about-pillar-card">
                    <span class="about-pillar-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                    </span>
                    <div class="about-pillar-body">
                        <strong class="about-pillar-title"><?= is_telugu() ? 'మా లక్ష్యం (Our Mission)' : 'Our Mission' ?></strong>
                        <p class="about-pillar-text"><?= h($approvedContent['mission']) ?></p>
                    </div>
                </div>

                <!-- 2. Our Vision -->
                <div class="about-pillar-card">
                    <span class="about-pillar-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                    </span>
                    <div class="about-pillar-body">
                        <strong class="about-pillar-title"><?= is_telugu() ? 'మా దృష్టి (Our Vision)' : 'Our Vision' ?></strong>
                        <p class="about-pillar-text"><?= h($approvedContent['vision']) ?></p>
                    </div>
                </div>

                <!-- 3. Our Values -->
                <div class="about-pillar-card">
                    <span class="about-pillar-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </span>
                    <div class="about-pillar-body">
                        <strong class="about-pillar-title"><?= is_telugu() ? 'మా విలువలు (Our Values)' : 'Our Values' ?></strong>
                        <p class="about-pillar-text"><?= is_telugu() ? 'సత్యం (Integrity), కరుణ (Compassion), అభ్యాసం (Excellence), సంఘం (Community), పరంపర (Tradition) — పతంజలి మహర్షి యోగ సూత్రాలు మరియు నిరంతర ప్రజాసేవ.' : 'Integrity (Satya), Compassion (Karuna), Excellence (Abhyasa), Community (Sangha), and Tradition (Parampara) — Rooted in classical yogic ethics and community upliftment.' ?></p>
                    </div>
                </div>
            </div>

            <!-- Adjusted Founded UI & Trust Verification Card -->
            <div class="about-founded-card">
                <div class="about-founded-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
                </div>
                <div class="about-founded-content">
                    <div class="about-founded-badges">
                        <span class="about-badge-trust">
                            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            <?= is_telugu() ? 'అధికారిక నమోదిత పబ్లిక్ ట్రస్ట్' : 'Registered Public Wellness Trust' ?>
                        </span>
                        <span class="about-badge-reg"><?= is_telugu() ? 'రిజిస్ట్రేషన్ సంఖ్య:' : 'Reg. No:' ?> <strong><?= h($institute['registration']) ?></strong></span>
                    </div>
                    <p class="about-founded-text">
                        <strong><?= is_telugu() ? 'స్థాపన: ' . h($institute['established']) : 'Founded in ' . h($institute['established']) ?></strong> · <?= is_telugu() ? 'శ్రీ యోగా వికాస్ భవనం, శ్రీకాకుళం రోడ్, రాజం, ఆంధ్రప్రదేశ్ (PIN 532127). పిల్లలు, విద్యాసంస్థలు, కోర్టులు మరియు పోలీసు శాఖలకు నిరంతర ప్రామాణిక యోగా శిక్షణ అందిస్తున్నాము.' : 'Headquartered at Sri Yoga Vikas Building, Near Maruthi Car Showroom, Srikakulam Road, Rajam, Andhra Pradesh (PIN 532127). Dedicated to authentic yoga education across schools, colleges, police departments, and communities.' ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="about-story__photos reveal">
            <img src="<?= h(image_url($images['seated'])) ?>" alt="Participants in an authentic Sri Yoga Vikas Trust indoor yoga session in Rajam" loading="lazy">
            <img src="<?= h(image_url($images['message'])) ?>" alt="Sri Yoga Vikas Trust yoga message across the years chart" loading="lazy">
        </div>
    </div>
</section>

<!-- Institutional Trust & Credibility Highlights Strip -->
<section class="trust-strip" aria-label="Trust and Credibility Highlights">
    <div class="container trust-strip__grid">
        <div class="trust-strip__item reveal">
            <span class="trust-strip__number"><?= h($institute['established']) ?></span>
            <span class="trust-strip__label"><?= is_telugu() ? 'స్థాపిత సంవత్సరం' : 'Year Established' ?></span>
            <small class="trust-strip__sub"><?= is_telugu() ? 'రిజిస్టర్డ్ ట్రస్ట్: ' . h($institute['registration']) : 'Reg. No: ' . h($institute['registration']) ?></small>
        </div>
        <div class="trust-strip__item reveal">
            <span class="trust-strip__number">12+</span>
            <span class="trust-strip__label"><?= is_telugu() ? 'సంవత్సరాల గురు అనుభవం' : 'Years Teaching Experience' ?></span>
            <small class="trust-strip__sub"><?= is_telugu() ? 'M.Sc యోగా & కాన్షియస్‌నెస్' : 'M.Sc Yoga & Consciousness' ?></small>
        </div>
        <div class="trust-strip__item reveal">
            <span class="trust-strip__number">1,000+</span>
            <span class="trust-strip__label"><?= is_telugu() ? 'శిక్షణ పొందిన విద్యార్థులు' : 'Students & Citizens Trained' ?></span>
            <small class="trust-strip__sub"><?= is_telugu() ? 'పాఠశాలలు, కళాశాలలు & శిబిరాలు' : 'Schools, Colleges & Camps' ?></small>
        </div>
        <div class="trust-strip__item reveal">
            <span class="trust-strip__number">100%</span>
            <span class="trust-strip__label"><?= is_telugu() ? 'ప్రామాణిక శాస్త్రీయ యోగా' : 'Classical Yogic Tradition' ?></span>
            <small class="trust-strip__sub"><?= is_telugu() ? 'పతంజలి అష్టాంగ పరంపర' : 'Patanjali Ashtanga Lineage' ?></small>
        </div>
    </div>
</section>

<!-- Dedicated Values Section -->
<section class="section section--paper" id="values">
    <div class="container">
        <div class="section-heading reveal">
            <p class="eyebrow"><span></span><?= is_telugu() ? 'మా ప్రధాన విలువలు' : 'Our Core Values' ?></p>
            <h2><?= is_telugu() ? 'యోగా, నిరంతర సాధన మరియు సమాజ సేవ మార్గదర్శకత్వం.' : 'Guided by yoga, learning and community.' ?></h2>
            <p><?= is_telugu() ? 'శాస్త్రీయ యోగ సూత్రాలపై ఆధారపడి, ప్రతి ఒక్కరి శారీరక, మానసిక, సామాజిక మరియు ఆధ్యాత్మిక శ్రేయస్సుకు కట్టుబడి ఉన్నాము.' : 'Rooted in classical yogic philosophy and committed to lifelong physical, mental, social, and spiritual well-being.' ?></p>
        </div>
        <div class="values-row">
            <?php foreach ($values as [$title, $copy, $icon]): ?>
                <article class="value-card reveal">
                    <span aria-hidden="true"><?= h($icon) ?></span>
                    <h3><?= h($title) ?></h3>
                    <p><?= h($copy) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Community Journey Section -->
<section class="section">
    <div class="container reference-about-grid">
        <img src="<?= h(image_url($images['demonstration'])) ?>" alt="Supplied Sri Yoga Vikas Trust outdoor yoga community demonstration" loading="lazy">
        <div class="reveal">
            <p class="eyebrow"><span></span><?= is_telugu() ? 'మా ప్రస్థానం' : 'Our Journey' ?></p>
            <h2><?= is_telugu() ? 'ప్రజలు మరియు సమాజం కోసం యోగ విద్య.' : 'Yoga learning for people and communities.' ?></h2>
            <p><?= h($approvedContent['journey']) ?></p>
            <p><?= is_telugu() ? 'సంస్థ భారతదేశంలోని అనేక ప్రసిద్ధ యోగా సంస్థలను సందర్శించి, పరిశోధించి, తన జ్ఞానాన్ని మరియు అనుభవాన్ని నిరంతరం పెంపొందించుకుంటోంది.' : 'The institute has visited and studied at several reputed Yoga institutions across India, continually enriching its knowledge and experience.' ?></p>
            <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px;">
                <a class="button" href="<?= h(url('teachers.php')) ?>"><?= is_telugu() ? 'గురువులను కలవండి' : 'Meet the teachers' ?></a>
                <a class="button button--outline" href="<?= h(url('programs.php')) ?>"><?= is_telugu() ? 'కార్యక్రమాలు చూడండి' : 'Explore Programs' ?></a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
