<?php
require __DIR__ . '/config/data.php';
require __DIR__ . '/includes/icons.php';

$active            = 'work';
$page_title        = 'Our Work — Custom Software Portfolio';
$page_description  = 'Browse MBSoft\'s portfolio of POS systems, ERP platforms, HR systems, inventory tools, websites, and mobile apps delivered for real businesses across industries.';
$page_path         = '/our-work.php';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb"><a href="/index.php">Home</a> / <span>Our Work</span></div>
        <p class="eyebrow">Our Work</p>
        <h1>Real Systems We&rsquo;ve Built for Real Businesses</h1>
        <p class="lead">Every project starts with a specific operational problem. Here&rsquo;s how we solved a few of them &mdash; and what changed for the business afterward.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar" role="tablist" aria-label="Filter portfolio by category">
            <?php foreach ($FILTERS as $i => $f): ?>
            <button class="filter-btn <?= $i === 0 ? 'active' : '' ?>" data-filter="<?= $f['key'] ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"><?= htmlspecialchars($f['label']) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="grid grid-3">
            <?php foreach ($PROJECTS as $p): ?>
            <div class="card project-card" data-category="<?= htmlspecialchars(implode(' ', $p['categories'])) ?>" data-reveal>
                <div class="project-thumb">
                    <?php include __DIR__ . '/includes/project-thumb.php'; ?>
                    <span class="project-tag"><?= htmlspecialchars($p['tag']) ?></span>
                </div>
                <div class="project-body">
                    <p class="eyebrow" style="margin-bottom:10px;"><?= htmlspecialchars($p['industry']) ?></p>
                    <h3><?= htmlspecialchars($p['title']) ?></h3>

                    <dl class="project-meta">
                        <div><dt>Challenge: </dt><dd><?= htmlspecialchars($p['challenge']) ?></dd></div>
                        <div><dt>Solution: </dt><dd><?= htmlspecialchars($p['solution']) ?></dd></div>
                    </dl>

                    <div class="project-stack">
                        <?php foreach ($p['stack'] as $tech): ?>
                        <span class="chip"><?= htmlspecialchars($tech) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="project-result"><?= mb_icon('check') ?> <?= htmlspecialchars($p['result']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="cta-band" data-reveal>
            <h2>Ready to Be Our Next Success Story?</h2>
            <p>Tell us what you&rsquo;re trying to solve. We&rsquo;ll show you exactly how we&rsquo;d approach it.</p>
            <a href="/contact.php" class="btn btn-primary">Schedule a Free Consultation</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
