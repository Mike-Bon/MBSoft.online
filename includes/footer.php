<?php
/**
 * MBSoft — shared footer.
 * Expects $SITE, $SERVICES, $INDUSTRIES from config/data.php.
 */
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <a href="/index.php" class="brand" aria-label="<?= htmlspecialchars($SITE['name']) ?> home">
                    <?= mb_logo() ?>
                    <span>
                        <?= htmlspecialchars($SITE['name']) ?>
                        <small>Software &amp; Website Developers</small>
                    </span>
                </a>
                <p>MBSoft designs and builds custom business software, websites, and applications that help modern enterprises operate smarter and grow faster.</p>
                <div class="social-row">
                    <a class="social-btn" href="<?= htmlspecialchars($SITE['facebook']) ?>" target="_blank" rel="noopener" aria-label="MBSoft on Facebook"><?= mb_icon('facebook') ?></a>
                    <a class="social-btn" href="<?= htmlspecialchars($SITE['instagram']) ?>" target="_blank" rel="noopener" aria-label="MBSoft on Instagram"><?= mb_icon('instagram') ?></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="/index.php">Home</a></li>
                    <li><a href="/services.php">Services</a></li>
                    <li><a href="/our-work.php">Our Work</a></li>
                    <li><a href="/contact.php">Get in Touch</a></li>
                    <li><a href="<?= htmlspecialchars($SITE['app_url']) ?>">Client Login</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Services</h4>
                <ul>
                    <?php foreach ($SERVICES as $slug => $s): ?>
                        <li><a href="/services/<?= $slug ?>.php"><?= htmlspecialchars($s['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Get in Touch</h4>
                <ul>
                    <li><a href="tel:<?= htmlspecialchars($SITE['phone_href']) ?>"><?= htmlspecialchars($SITE['phone']) ?></a></li>
                    <li><a href="mailto:<?= htmlspecialchars($SITE['email']) ?>"><?= htmlspecialchars($SITE['email']) ?></a></li>
                    <li><span class="text-gray"><?= htmlspecialchars($SITE['address']) ?></span></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <span id="year">2026</span> <?= htmlspecialchars($SITE['name']) ?>. All rights reserved.</p>
            <div class="footer-legal">
                <a href="/privacy-policy.php">Privacy Policy</a>
                <a href="/terms-conditions.php">Terms &amp; Conditions</a>
            </div>
        </div>
    </div>
</footer>

<script src="/assets/js/main.js" defer></script>
</body>
</html>
