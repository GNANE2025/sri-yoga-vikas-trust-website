<?php
$pageTitle = 'Get In Touch';
$pageDescription = 'Contact Sri Yoga Vikas Trust, Yoga and Fitness Center in Rajam.';
require __DIR__ . '/includes/header.php';
$flash = consume_flash();
?>
<section class="page-intro"><div class="container reveal"><p class="eyebrow"><span></span>Contact page</p><h1>Get In Touch</h1><p class="lede">We are here to help answer your questions about Sri Yoga Vikas Trust. Send a message through the secure enquiry form or contact the institute using the approved details below.</p></div></section>

<section class="section">
    <div class="container contact-grid">
        <aside>
            <p class="eyebrow" style="justify-content:flex-start"><span style="display:none"></span>Contact us</p>
            <h2 style="font-size:28px">Connect with us</h2>
            <dl class="contact-list">
                <div><dt>Visit Us</dt><dd><a href="<?= h($institute['mapUrl']) ?>" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline;text-underline-offset:3px" title="Open location in Google Maps"><?= h($institute['address']) ?> ↗</a></dd></div>
                <div><dt>Call Us</dt><dd><a href="tel:<?= h($institute['phone']) ?>"><?= h($institute['phone']) ?></a></dd></div>
                <div><dt>WhatsApp</dt><dd><a href="https://wa.me/<?= h($institute['whatsapp']) ?>" target="_blank" rel="noopener"><?= h($institute['whatsapp']) ?></a></dd></div>
                <div><dt>Email Us</dt><dd><a href="mailto:<?= h($institute['email']) ?>"><?= h($institute['email']) ?></a></dd></div>
                <div><dt>Timings</dt><dd><?= h($institute['hours']) ?></dd></div>
            </dl>
            <div class="social-inline" aria-label="Social links">
                <a href="<?= h($institute['facebook'] ?: '#') ?>" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook">f</a>
                <a href="<?= h($institute['instagram'] ?: '#') ?>" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram">◎</a>
                <a href="<?= h($institute['youtube'] ?: '#') ?>" target="_blank" rel="noopener" aria-label="YouTube" title="YouTube">▶</a>
                <a href="https://wa.me/<?= h($institute['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp">◌</a>
            </div>
        </aside>
        <section class="form-wrap">
            <p class="eyebrow"><span></span>Send message</p>
            <h2>Tell us how we can help.</h2>
            <?php if ($flash): ?><div class="flash flash--<?= h($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>"><?= h($flash['message']) ?></div><?php endif; ?>
            <?php render_enquiry_form(false); ?>
        </section>
        <aside class="map-placeholder" style="background:none;min-height:450px;width:100%;position:relative;overflow:hidden;border:1px solid #e3e8dd;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,0.06)">
            <div style="position:absolute;top:14px;left:14px;z-index:10;background:#ffffff;padding:6px 14px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,0.15);border:1px solid #e2e8f0;font-size:12px;font-weight:700">
                <a href="<?= h($institute['mapUrl']) ?>" target="_blank" rel="noopener" style="color:var(--forest,#184c2a);text-decoration:none;display:flex;align-items:center;gap:6px">
                    📍 Open in Google Maps ↗
                </a>
            </div>
            <iframe src="<?= h($institute['mapEmbed']) ?>" width="100%" height="450" style="border:0;width:100%;height:100%;min-height:450px;display:block;position:relative;z-index:3" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Sri Yoga Vikas Trust Location Map"></iframe>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
