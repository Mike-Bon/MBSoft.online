<?php
/**
 * MBSoft — shared header/nav.
 * Expects $SITE and $active (one of: home, services, work, contact) set by the calling page.
 */
$active = $active ?? '';
$nav_items = [
    'home'     => ['label' => 'Home',     'href' => '/index.php'],
    'services' => ['label' => 'Services', 'href' => '/services.php'],
    'work'     => ['label' => 'Our Work', 'href' => '/our-work.php'],
    'contact'  => ['label' => 'Get in Touch', 'href' => '/contact.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/meta.php'; ?>
</head>
<body>
<canvas id="glitter-canvas" aria-hidden="true"></canvas>
<a href="#main" class="skip-link">Skip to main content</a>

<header class="site-header">
    <div class="container nav">
        <a href="/index.php" class="brand" aria-label="<?= htmlspecialchars($SITE['name']) ?> home">
            <?= mb_logo() ?>
            <span>
                <?= htmlspecialchars($SITE['name']) ?>
                <small>Software &amp; Website Developers</small>
            </span>
        </a>

        <nav class="nav-links" aria-label="Primary">
            <?php foreach ($nav_items as $key => $item): ?>
                <a href="<?= $item['href'] ?>" <?= $active === $key ? 'aria-current="page"' : '' ?>><?= $item['label'] ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="nav-actions">
            <a href="<?= htmlspecialchars($SITE['app_url']) ?>" class="nav-login">Client Login</a>
            <a href="/contact.php" class="btn btn-primary nav-cta">Book a Free Consultation</a>
            <button class="nav-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
                <?= mb_icon('menu') ?>
            </button>
        </div>
    </div>
</header>

<div class="mobile-menu" id="mobile-menu">
    <?php foreach ($nav_items as $key => $item): ?>
        <a href="<?= $item['href'] ?>" <?= $active === $key ? 'aria-current="page"' : '' ?>><?= $item['label'] ?></a>
    <?php endforeach; ?>
    <a href="<?= htmlspecialchars($SITE['app_url']) ?>">Client Login</a>
    <a href="/contact.php" class="btn btn-primary btn-block">Book a Free Consultation</a>
</div>

<main id="main">
