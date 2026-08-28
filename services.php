<?php
require __DIR__ . '/config/data.php';
require __DIR__ . '/includes/icons.php';

$active            = 'services';
$page_title        = 'Services — Custom Business Software & Websites';
$page_description  = 'Explore MBSoft\'s services: POS systems, accounting software, HR management, inventory management, websites & landing pages, and web/mobile applications.';
$page_path         = '/services.php';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb"><a href="/index.php">Home</a> / <span>Services</span></div>
        <p class="eyebrow">What We Build</p>
        <h1>Powerful Business Software, Built Around Your Workflow</h1>
        <p class="lead">Every MBSoft product is designed for a specific job — from checkout counters to full enterprise reporting. Explore each service to see what it includes.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-3">
            <?php foreach ($SERVICES as $slug => $s): ?>
            <a href="/services/<?= $slug ?>.php" class="card service-card" data-reveal>
                <div class="icon-tile"><?= mb_icon($s['icon']) ?></div>
                <h3><?= htmlspecialchars($s['title']) ?></h3>
                <p><?= htmlspecialchars($s['short']) ?></p>
                <span class="card-link">View details <?= mb_icon('arrow-right') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="cta-band" data-reveal>
            <h2>Not Sure Which Solution Fits Your Business?</h2>
            <p>Tell us about your operations and we&rsquo;ll recommend the right system — no obligation.</p>
            <a href="/contact.php" class="btn btn-primary">Book a Free Consultation</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
