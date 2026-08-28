<?php
require __DIR__ . '/config/data.php';
require __DIR__ . '/includes/icons.php';

$active            = 'home';
$page_title        = 'Custom Business Software, Websites & Web Apps';
$page_description  = 'MBSoft designs and develops POS systems, accounting software, HR systems, inventory management, websites, and web/mobile apps tailored to help modern businesses grow efficiently.';
$page_path         = '/index.php';

require __DIR__ . '/includes/header.php';
?>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-bg" aria-hidden="true">
        <svg viewBox="0 0 1200 700" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
            <g stroke="#D4AF37" stroke-width="1" opacity="0.35" fill="none">
                <path d="M60 120 L280 120 L340 180 L560 180"/>
                <path d="M120 300 L340 300 L400 360 L680 360"/>
                <path d="M900 90 L900 260 L820 340 L820 500"/>
                <path d="M1040 200 L1040 400 L960 480"/>
                <path d="M60 500 L220 500 L280 560"/>
            </g>
            <g fill="#D4AF37">
                <circle cx="60" cy="120" r="4"/>
                <circle cx="340" cy="180" r="4"/>
                <circle cx="560" cy="180" r="4"/>
                <circle cx="120" cy="300" r="4"/>
                <circle cx="680" cy="360" r="4"/>
                <circle cx="900" cy="90" r="4"/>
                <circle cx="820" cy="500" r="4"/>
                <circle cx="1040" cy="200" r="4"/>
                <circle cx="960" cy="480" r="4"/>
                <circle cx="60" cy="500" r="4"/>
                <circle cx="280" cy="560" r="4"/>
            </g>
        </svg>
    </div>

    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <p class="eyebrow">Custom Software &amp; Digital Transformation</p>
                <h1>Elevate Your Enterprise with Smart Business Solutions</h1>
                <p class="lead" style="margin-top:20px;">We design and develop powerful business software, websites, web applications, and enterprise systems tailored to help modern businesses grow efficiently.</p>

                <div class="hero-actions">
                    <a href="/contact.php" class="btn btn-primary">Book a Consultation</a>
                    <a href="/services.php" class="btn btn-secondary">View Our Services</a>
                </div>

                <div class="hero-badges">
                    <span class="hero-badge"><span class="dot"></span> Software Development</span>
                    <span class="hero-badge"><span class="dot"></span> Cloud Technology</span>
                    <span class="hero-badge"><span class="dot"></span> Business Automation</span>
                    <span class="hero-badge"><span class="dot"></span> Digital Transformation</span>
                </div>

                <div class="hero-stats">
                    <div>
                        <div class="stat-num">80+</div>
                        <div class="stat-label">Systems Delivered</div>
                    </div>
                    <div>
                        <div class="stat-num">10+</div>
                        <div class="stat-label">Industries Served</div>
                    </div>
                    <div>
                        <div class="stat-num">98%</div>
                        <div class="stat-label">Client Retention</div>
                    </div>
                </div>
            </div>

            <div class="hero-visual" data-reveal aria-hidden="true">
                <?php include __DIR__ . '/includes/dashboard-mock.php'; ?>
            </div>
        </div>
    </div>
</section>

<!-- ================= SERVICES ================= -->
<section class="section" id="services">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow" style="justify-content:center;">What We Build</p>
            <h2>Software Built Around How Your Business Runs</h2>
            <p class="lead" style="margin-top:16px;">From point-of-sale to full enterprise systems — every product is scoped around your workflow, not the other way around.</p>
        </div>

        <div class="grid grid-3">
            <?php foreach ($SERVICES as $slug => $s): ?>
            <a href="/services/<?= $slug ?>.php" class="card service-card" data-reveal>
                <div class="icon-tile"><?= mb_icon($s['icon']) ?></div>
                <h3><?= htmlspecialchars($s['title']) ?></h3>
                <p><?= htmlspecialchars($s['short']) ?></p>
                <span class="card-link">Learn more <?= mb_icon('arrow-right') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= INDUSTRIES ================= -->
<section class="section section-alt" id="industries">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow" style="justify-content:center;">Who We Serve</p>
            <h2>Industries We Serve</h2>
            <p class="lead" style="margin-top:16px;">Purpose-built systems for the operational realities of your sector — not generic templates.</p>
        </div>

        <div class="grid grid-5">
            <?php foreach ($INDUSTRIES as $ind): ?>
            <div class="card industry-card" data-reveal>
                <div class="icon-tile"><?= mb_icon($ind['icon']) ?></div>
                <h4><?= htmlspecialchars($ind['title']) ?></h4>
                <p><?= htmlspecialchars($ind['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= WHY MBSOFT ================= -->
<section class="section" id="why">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow" style="justify-content:center;">Why MBSoft</p>
            <h2>Built for Business Outcomes, Not Just Technology</h2>
        </div>

        <div class="grid grid-3">
            <?php foreach ($FEATURES as $f): ?>
            <div class="card feature-card" data-reveal>
                <div class="icon-tile"><?= mb_icon($f['icon']) ?></div>
                <h3><?= htmlspecialchars($f['title']) ?></h3>
                <p><?= htmlspecialchars($f['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= WORK PREVIEW ================= -->
<section class="section section-alt" id="work-preview">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow" style="justify-content:center;">Our Work</p>
            <h2>Real Systems, Real Business Results</h2>
        </div>

        <div class="grid grid-3">
            <?php foreach (array_slice($PROJECTS, 0, 3) as $i => $p): ?>
            <div class="card project-card" data-reveal>
                <div class="project-thumb">
                    <?php include __DIR__ . '/includes/project-thumb.php'; ?>
                    <span class="project-tag"><?= htmlspecialchars($p['tag']) ?></span>
                </div>
                <div class="project-body">
                    <h3><?= htmlspecialchars($p['title']) ?></h3>
                    <p style="font-size:0.9rem;"><?= htmlspecialchars($p['challenge']) ?></p>
                    <div class="project-result"><?= mb_icon('check') ?> <?= htmlspecialchars($p['result']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center" style="margin-top:48px;">
            <a href="/our-work.php" class="btn btn-secondary">View Full Portfolio</a>
        </div>
    </div>
</section>

<!-- ================= PROCESS ================= -->
<section class="section" id="process">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow" style="justify-content:center;">How We Work</p>
            <h2>A Clear, Predictable Development Process</h2>
        </div>

        <div class="process">
            <?php foreach ($PROCESS as $i => $step): ?>
            <div class="process-step" data-reveal>
                <span class="step-num"><?= $i + 1 ?></span>
                <h4><?= htmlspecialchars($step['title']) ?></h4>
                <p><?= htmlspecialchars($step['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= TESTIMONIALS ================= -->
<section class="section section-alt" id="testimonials">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow" style="justify-content:center;">Client Success</p>
            <h2>Trusted by Growing Businesses</h2>
        </div>

        <div class="testimonial-carousel">
            <div class="testimonial-track">
                <div class="testimonial-slides">
                    <?php foreach ($TESTIMONIALS as $t): ?>
                    <div class="testimonial-slide">
                        <div class="card testimonial-card">
                            <div class="testimonial-stars">★★★★★</div>
                            <p class="testimonial-quote">&ldquo;<?= htmlspecialchars($t['quote']) ?>&rdquo;</p>
                            <div class="testimonial-author"><?= htmlspecialchars($t['name']) ?></div>
                            <div class="testimonial-role"><?= htmlspecialchars($t['role']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="carousel-controls">
                <button class="carousel-arrow carousel-prev" aria-label="Previous testimonial"><?= mb_icon('chevron-left') ?></button>
                <div class="carousel-dots"></div>
                <button class="carousel-arrow carousel-next" aria-label="Next testimonial"><?= mb_icon('chevron-right') ?></button>
            </div>
        </div>

        <div class="logo-strip" aria-label="Industries we've worked with">
            <span>Retail</span><span>Construction</span><span>Cooperatives</span><span>Healthcare</span><span>Logistics</span><span>Manufacturing</span>
        </div>

        <div class="metrics-row">
            <div><div class="metric-num">80+</div><div class="metric-label">Projects Delivered</div></div>
            <div><div class="metric-num">10+</div><div class="metric-label">Industries Served</div></div>
            <div><div class="metric-num">98%</div><div class="metric-label">Client Retention</div></div>
            <div><div class="metric-num">24/7</div><div class="metric-label">System Uptime Focus</div></div>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="section">
    <div class="container">
        <div class="cta-band" data-reveal>
            <h2>If You Can Describe It, We Can Build It.</h2>
            <p>Let&rsquo;s transform your ideas into software that helps your business operate smarter and grow faster.</p>
            <a href="/contact.php" class="btn btn-primary">Schedule a Free Consultation</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
