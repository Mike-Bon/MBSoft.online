<?php
/**
 * Shared body markup for a single service detail page.
 * Expects $slug, $SERVICES, $ICONS-helper in scope.
 */
$service = $SERVICES[$slug];
?>
<section class="page-hero">
    <div class="container">
        <div class="breadcrumb"><a href="/index.php">Home</a> / <a href="/services.php">Services</a> / <span><?= htmlspecialchars($service['title']) ?></span></div>
        <p class="eyebrow">Service</p>
        <h1><?= htmlspecialchars($service['title']) ?></h1>
        <p class="lead"><?= htmlspecialchars($service['summary']) ?></p>
        <div class="hero-actions" style="margin-top:32px;">
            <a href="/contact.php" class="btn btn-primary">Book a Consultation</a>
            <a href="/our-work.php" class="btn btn-secondary">See Related Work</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="detail-grid">
            <div>
                <p class="eyebrow">What&rsquo;s Included</p>
                <h2>Everything You Need, Nothing You Don&rsquo;t</h2>
                <div class="detail-list">
                    <?php foreach ($service['features'] as $feat): ?>
                    <div class="detail-list-item" data-reveal>
                        <?= mb_icon('check') ?>
                        <span><?= htmlspecialchars($feat) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <aside>
                <div class="card sidebar-card">
                    <h4>Explore Other Services</h4>
                    <div class="sidebar-list">
                        <?php foreach ($SERVICES as $s_slug => $s): ?>
                        <a href="/services/<?= $s_slug ?>.php" class="<?= $s_slug === $slug ? 'active' : '' ?>">
                            <?= htmlspecialchars($s['title']) ?>
                            <?= mb_icon('arrow-right') ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <a href="/contact.php" class="btn btn-primary btn-block" style="margin-top:24px;">Get a Free Quote</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php if (!empty($service['related'])): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Pairs Well With</p>
            <h2>Related Services</h2>
        </div>
        <div class="grid grid-3">
            <?php foreach ($service['related'] as $r_slug):
                $r = $SERVICES[$r_slug]; ?>
            <a href="/services/<?= $r_slug ?>.php" class="card service-card" data-reveal>
                <div class="icon-tile"><?= mb_icon($r['icon']) ?></div>
                <h3><?= htmlspecialchars($r['title']) ?></h3>
                <p><?= htmlspecialchars($r['short']) ?></p>
                <span class="card-link">Learn more <?= mb_icon('arrow-right') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="cta-band" data-reveal>
            <h2>If You Can Describe It, We Can Build It.</h2>
            <p>Let&rsquo;s scope your <?= htmlspecialchars(strtolower($service['title'])) ?> project — free, no-obligation consultation.</p>
            <a href="/contact.php" class="btn btn-primary">Schedule a Free Consultation</a>
        </div>
    </div>
</section>
