<?php
/**
 * Decorative abstract SVG thumbnail for a portfolio project card.
 * Expects $p (project array) in scope; varies pattern deterministically by title.
 */
$seed = array_sum(array_map('ord', str_split(substr($p['title'], 0, 8))));
$a = 20 + ($seed % 40);
$b = 40 + (($seed * 3) % 60);
$c = 60 + (($seed * 7) % 50);
?>
<svg viewBox="0 0 400 250" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="<?= htmlspecialchars($p['title']) ?> preview">
    <defs>
        <linearGradient id="thumbGrad<?= $seed ?>" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#2A2A2D"/>
            <stop offset="1" stop-color="#1c1c1e"/>
        </linearGradient>
    </defs>
    <rect width="400" height="250" fill="url(#thumbGrad<?= $seed ?>)"/>
    <g stroke="#D4AF37" stroke-width="1" opacity="0.4" fill="none">
        <path d="M0 <?= $a ?> H400"/>
        <path d="M0 <?= $b ?> H400"/>
        <circle cx="<?= $c ?>" cy="<?= $a + 30 ?>" r="46"/>
    </g>
    <g fill="#D4AF37" opacity="0.9">
        <circle cx="<?= $c ?>" cy="<?= $a + 30 ?>" r="4"/>
    </g>
    <rect x="140" y="95" width="120" height="60" rx="10" fill="rgba(212,175,55,0.1)" stroke="#D4AF37" stroke-width="1.4"/>
    <rect x="156" y="112" width="88" height="6" rx="3" fill="#D4AF37" opacity="0.6"/>
    <rect x="156" y="126" width="60" height="6" rx="3" fill="#D4AF37" opacity="0.35"/>
    <rect x="156" y="140" width="72" height="6" rx="3" fill="#D4AF37" opacity="0.35"/>
</svg>
