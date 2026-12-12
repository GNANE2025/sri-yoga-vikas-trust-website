<?php
require_once __DIR__ . '/includes/functions.php';

// Allow viewing the last rendered outgoing email in browser for local development and verification
$previewFile = __DIR__ . '/storage/logs/last_email_preview.html';
if (!file_exists($previewFile)) {
    echo '<div style="font-family:sans-serif;padding:40px;text-align:center;color:#64748b;"><h2>No email preview available yet.</h2><p>Trigger an OTP or system notification first.</p></div>';
    exit;
}

$content = file_get_contents($previewFile);
echo $content;
