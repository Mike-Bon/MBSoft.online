<?php
require __DIR__ . '/config/data.php';
require __DIR__ . '/includes/icons.php';

$active            = '';
$page_title        = 'Privacy Policy';
$page_description  = 'How MBSoft collects, uses, and protects information submitted through mbsoft.online.';
$page_path         = '/privacy-policy.php';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb"><a href="/index.php">Home</a> / <span>Privacy Policy</span></div>
        <p class="eyebrow">Legal</p>
        <h1>Privacy Policy</h1>
        <p class="lead">Last updated: <?= date('F j, Y') ?></p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:820px;">
        <div style="display:grid; gap:32px;">
            <div>
                <h3>1. Information We Collect</h3>
                <p style="margin-top:12px;">When you submit our contact form, we collect the information you provide: your name, company, email address, phone number, industry, project type, estimated budget, and project description. We also automatically record your IP address and browser user agent for security and spam-prevention purposes.</p>
            </div>
            <div>
                <h3>2. How We Use Your Information</h3>
                <p style="margin-top:12px;">We use the information you submit solely to respond to your inquiry, prepare proposals, and, where relevant, deliver contracted services. We do not sell, rent, or trade your personal information to third parties.</p>
            </div>
            <div>
                <h3>3. Data Storage</h3>
                <p style="margin-top:12px;">Submissions are stored in a secured MySQL database hosted on our infrastructure provider. Access is limited to authorized MBSoft personnel. We retain inquiry data only as long as needed to respond to your request or as required by law.</p>
            </div>
            <div>
                <h3>4. Cookies &amp; Analytics</h3>
                <p style="margin-top:12px;">This website does not use third-party advertising cookies. Any analytics tools we adopt in the future will be disclosed here before deployment.</p>
            </div>
            <div>
                <h3>5. Your Rights</h3>
                <p style="margin-top:12px;">You may request access to, correction of, or deletion of your personal information at any time by emailing <a class="text-gold" href="mailto:<?= htmlspecialchars($SITE['email']) ?>"><?= htmlspecialchars($SITE['email']) ?></a>.</p>
            </div>
            <div>
                <h3>6. Contact</h3>
                <p style="margin-top:12px;">Questions about this policy can be directed to <a class="text-gold" href="mailto:<?= htmlspecialchars($SITE['email']) ?>"><?= htmlspecialchars($SITE['email']) ?></a> or <?= htmlspecialchars($SITE['phone']) ?>.</p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
