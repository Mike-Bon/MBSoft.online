<?php
require __DIR__ . '/config/data.php';
require __DIR__ . '/includes/icons.php';

$active            = '';
$page_title        = 'Terms & Conditions';
$page_description  = 'Terms and conditions for using the mbsoft.online website and engaging MBSoft for software development services.';
$page_path         = '/terms-conditions.php';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb"><a href="/index.php">Home</a> / <span>Terms &amp; Conditions</span></div>
        <p class="eyebrow">Legal</p>
        <h1>Terms &amp; Conditions</h1>
        <p class="lead">Last updated: <?= date('F j, Y') ?></p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:820px;">
        <div style="display:grid; gap:32px;">
            <div>
                <h3>1. Acceptance of Terms</h3>
                <p style="margin-top:12px;">By accessing mbsoft.online, you agree to these terms. If you do not agree, please discontinue use of the site.</p>
            </div>
            <div>
                <h3>2. Services</h3>
                <p style="margin-top:12px;">MBSoft provides custom software, website, and application development services. Specific scope, timelines, and pricing for any engagement are defined in a separate written proposal or agreement between MBSoft and the client.</p>
            </div>
            <div>
                <h3>3. Website Content</h3>
                <p style="margin-top:12px;">Portfolio descriptions, results, and figures shown on this site are illustrative summaries of past work prepared for general audiences and may be adapted to protect client confidentiality. They do not constitute a guarantee of specific results for future engagements.</p>
            </div>
            <div>
                <h3>4. Intellectual Property</h3>
                <p style="margin-top:12px;">Unless otherwise agreed in writing, all content on this website — including text, graphics, and branding — is the property of MBSoft and may not be reproduced without permission.</p>
            </div>
            <div>
                <h3>5. Limitation of Liability</h3>
                <p style="margin-top:12px;">MBSoft is not liable for any indirect, incidental, or consequential damages arising from the use of this website. Liability related to delivered services is governed by the applicable service agreement.</p>
            </div>
            <div>
                <h3>6. Governing Law</h3>
                <p style="margin-top:12px;">These terms are governed by the laws of the Republic of the Philippines.</p>
            </div>
            <div>
                <h3>7. Contact</h3>
                <p style="margin-top:12px;">Questions about these terms can be directed to <a class="text-gold" href="mailto:<?= htmlspecialchars($SITE['email']) ?>"><?= htmlspecialchars($SITE['email']) ?></a>.</p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
