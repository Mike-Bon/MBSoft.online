<?php
/** Decorative hero visual: a self-contained HTML/CSS dashboard mockup (no external images). */
?>
<div class="mock-window">
    <div class="mock-titlebar">
        <span class="mock-dot" style="background:#f87171;"></span>
        <span class="mock-dot" style="background:#facc15;"></span>
        <span class="mock-dot" style="background:#4ade80;"></span>
        <span class="mock-url">app.mbsoft.online/dashboard</span>
    </div>
    <div class="mock-body">
        <div class="mock-sidebar">
            <span class="mock-side-item active"></span>
            <span class="mock-side-item"></span>
            <span class="mock-side-item"></span>
            <span class="mock-side-item"></span>
            <span class="mock-side-item"></span>
        </div>
        <div class="mock-main">
            <div class="mock-stats">
                <div class="mock-stat">
                    <span class="mock-stat-label">Monthly Sales</span>
                    <span class="mock-stat-value">₱109,337</span>
                </div>
                <div class="mock-stat">
                    <span class="mock-stat-label">Net Profit</span>
                    <span class="mock-stat-value">₱27,758</span>
                </div>
                <div class="mock-stat">
                    <span class="mock-stat-label">Inventory Value</span>
                    <span class="mock-stat-value">₱8.1M</span>
                </div>
            </div>
            <div class="mock-chart">
                <svg viewBox="0 0 400 140" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="mockFill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#D4AF37" stop-opacity="0.35"/>
                            <stop offset="1" stop-color="#D4AF37" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M0 100 L40 70 L80 90 L120 40 L160 60 L200 30 L240 55 L280 20 L320 45 L360 15 L400 35 L400 140 L0 140 Z" fill="url(#mockFill)"/>
                    <path d="M0 100 L40 70 L80 90 L120 40 L160 60 L200 30 L240 55 L280 20 L320 45 L360 15 L400 35" fill="none" stroke="#D4AF37" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="mock-rows">
                <div class="mock-row"><span class="mock-row-bar" style="width:78%;"></span></div>
                <div class="mock-row"><span class="mock-row-bar" style="width:55%;"></span></div>
                <div class="mock-row"><span class="mock-row-bar" style="width:64%;"></span></div>
            </div>
        </div>
    </div>
</div>
