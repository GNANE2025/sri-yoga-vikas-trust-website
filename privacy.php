<?php
$pageTitle = 'Privacy Policy';
$pageDescription = 'Privacy Policy for Sri Yoga Vikas Trust - Learn how we collect, protect, and handle your information with transparency and care.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro">
    <div class="container reveal">
        <p class="eyebrow"><span></span>Privacy &amp; Data Protection</p>
        <h1>Privacy Policy</h1>
        <p class="lede">Sri Yoga Vikas Trust is committed to protecting your personal information and handling your data with transparency, respect, and utmost care.</p>
    </div>
</section>

<section class="section section--paper">
    <div class="container legal-copy reveal">
        <div class="legal-box">
            <p><strong>Effective Date:</strong> August 2026 | <strong>Last Updated:</strong> August 2026</p>
            <p><strong>Entity:</strong> Sri Yoga Vikas Trust (Yoga &amp; Fitness Center), Rajam, Andhra Pradesh, India.</p>
            <p><strong>Trust Registration:</strong> <?= h($institute['registration']) ?> <em>[TO BE CONFIRMED: Official Trust Registration Number 8/BKIV/24]</em></p>
        </div>

        <h2>1. Introduction &amp; Scope</h2>
        <p>This Privacy Policy applies to all individuals who visit the website of <strong>Sri Yoga Vikas Trust</strong>, submit online contact/enquiry forms, participate in our Yoga programs, workshops, or yoga therapy sessions, or communicate with us through electronic or physical channels.</p>
        <p>We respect your privacy and adhere to the fundamental principles of data minimization, lawful processing, and confidentiality under the applicable Information Technology laws of India and standard global privacy best practices.</p>

        <h2>2. Information We Collect</h2>
        <p>We collect only the information necessary to provide you with meaningful yogic guidance, respond to your inquiries, and conduct our community and institutional programs safely.</p>
        
        <h3>A. Personal Contact Information</h3>
        <p>When you submit a contact or consultation form on our website, or register in person at our center, we may collect:</p>
        <ul>
            <li>Full Name</li>
            <li>Email Address</li>
            <li>Phone Number / WhatsApp Number</li>
            <li>City or Locality</li>
            <li>Subject and message details related to your inquiry</li>
        </ul>

        <h3>B. Health &amp; Yoga Therapy Information (Voluntary)</h3>
        <p>For individuals enrolling in specialized <em>Yoga Therapy for Particular Diseases</em> or personalized sessions, you may choose to share relevant health background, lifestyle habits, or physical limitations. This sensitive information is treated with strict confidentiality and is used exclusively by certified instructors to customize practices safely.</p>

        <h3>C. Technical &amp; Log Data</h3>
        <p>When you browse our website, our web server automatically logs basic technical information, including your IP address, browser type, operating system, referring URL, and date/time of visit. This data is collected strictly for system administration, spam prevention, and server security analysis.</p>

        <h2>3. Purpose of Data Collection</h2>
        <p>Sri Yoga Vikas Trust uses your personal information for the following legitimate purposes:</p>
        <ul>
            <li><strong>Enquiry Response:</strong> To answer your questions regarding our Ashtanga Yoga, Pranayama, Meditation, and Therapy courses.</li>
            <li><strong>Program Scheduling &amp; Coordination:</strong> To notify registered students about class timings, special workshops, International Yoga Day events, or changes in schedules.</li>
            <li><strong>Personalized Instruction:</strong> To adapt yogic asanas and breathing techniques to individual physical conditions and age groups (8+ years).</li>
            <li><strong>Website Security:</strong> To prevent abuse, automated spam submissions, and cross-site request forgery (CSRF).</li>
            <li><strong>Legal &amp; Compliance Obligations:</strong> To maintain requisite organizational records in accordance with Indian trust and regulatory requirements.</li>
        </ul>

        <h2>4. Data Retention &amp; Security Safeguards</h2>
        <p>We implement appropriate physical, technical, and procedural safeguards to protect your personal information against unauthorized access, loss, misuse, or alteration.</p>
        <ul>
            <li><strong>Storage Security:</strong> Digital inquiries are stored in secure databases with parameterized queries, CSRF validation, and input sanitization.</li>
            <li><strong>Access Control:</strong> Access to participant records is strictly limited to authorized trust administrators and senior instructors.</li>
            <li><strong>Retention Period:</strong> Enquiry and participant records are retained only for as long as necessary to fulfill the operational purpose or meet legal obligations <em>[TO BE CONFIRMED BY SRI YOGA VIKAS TRUST: Recommended Data Retention Period — 3 Years from Last Interaction]</em>.</li>
        </ul>

        <h2>5. Sharing &amp; Third-Party Disclosures</h2>
        <p><strong>Sri Yoga Vikas Trust does NOT sell, rent, trade, or commercialize your personal information to third parties or marketing agencies under any circumstances.</strong></p>
        <p>Information is only shared under the following limited conditions:</p>
        <ul>
            <li><strong>Legal Requirements:</strong> Where required by applicable Indian law, court order, or authorized government bodies.</li>
            <li><strong>Direct Consent:</strong> When you have granted explicit consent for specific community or event recognition.</li>
        </ul>

        <h2>6. Cookies &amp; Tracking Technologies</h2>
        <p>Our website utilizes minimal, non-intrusive cookies essential for site functionality:</p>
        <ul>
            <li><strong>Language Preference Cookie:</strong> <code>sri_yoga_lang</code> stores your preferred language selection (English or Telugu) for a seamless browsing experience.</li>
            <li><strong>Session Cookie:</strong> Temporary session cookies utilized for secure form submission and CSRF token verification.</li>
        </ul>
        <p>We do not deploy third-party advertising cookies or behavioral tracking pixels.</p>

        <h2>7. External Links &amp; Third-Party Services</h2>
        <p>Our website may contain links to external platforms, including:</p>
        <ul>
            <li><strong>Google Maps:</strong> To help visitors locate Sri Yoga Vikas Building in Rajam, Andhra Pradesh.</li>
            <li><strong>YouTube:</strong> To share instructional and inspirational video content (<a href="<?= h($institute['youtube']) ?>" target="_blank" rel="noopener noreferrer">@sriyogavikastrust</a>).</li>
            <li><strong>Social Media:</strong> Official presence pages on Facebook or Instagram <em>[TO BE CONFIRMED: Official Trust Social Media URLs]</em>.</li>
        </ul>
        <p>Please note that Sri Yoga Vikas Trust does not control the privacy practices of external third-party websites. We encourage you to review their respective privacy policies.</p>

        <h2>8. Your Privacy Rights &amp; Choices</h2>
        <p>You possess the following rights regarding your personal information:</p>
        <ul>
            <li><strong>Right to Access:</strong> You may request a summary of personal information we hold about you.</li>
            <li><strong>Right to Rectification:</strong> You may request corrections to any outdated or inaccurate contact details.</li>
            <li><strong>Right to Erasure:</strong> You may request the deletion of your enquiry records from our active database.</li>
            <li><strong>Opt-out:</strong> You may opt-out of receiving program announcements or schedule notifications at any time.</li>
        </ul>

        <h2>9. Grievance Redressal &amp; Contact Details</h2>
        <p>If you have questions, feedback, or grievance concerns regarding this Privacy Policy or your personal information, please reach out to us:</p>
        
        <div class="legal-box">
            <p><strong>Sri Yoga Vikas Trust</strong> (Yoga &amp; Fitness Center)</p>
            <p><strong>Address:</strong> <?= h($institute['address']) ?></p>
            <p><strong>Phone / Calling:</strong> <a href="tel:<?= h($institute['phone']) ?>"><?= h($institute['phone']) ?></a></p>
            <p><strong>WhatsApp:</strong> <a href="https://wa.me/91<?= h($institute['whatsapp']) ?>" target="_blank" rel="noopener noreferrer"><?= h($institute['whatsapp']) ?></a></p>
            <p><strong>Email:</strong> <a href="mailto:<?= h($institute['email']) ?>"><?= h($institute['email']) ?></a></p>
            <p><strong>Grievance Officer:</strong> <em>[TO BE CONFIRMED BY SRI YOGA VIKAS TRUST: Designated Grievance Officer Name &amp; Direct Contact]</em></p>
        </div>

        <h2>10. Updates to This Policy</h2>
        <p>Sri Yoga Vikas Trust reserves the right to update or modify this Privacy Policy periodically to reflect changes in our practices or statutory requirements. Any revisions will be published on this page with an updated "Last Updated" timestamp.</p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
