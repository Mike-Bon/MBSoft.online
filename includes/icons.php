<?php
/**
 * MBSoft — inline SVG icon library.
 * Returns raw <svg> markup (stroke = currentColor) so icons inherit card color via CSS.
 */
function mb_icon(string $name): string
{
    $icons = [
        // Services
        'pos' => '<path d="M3 8h18M3 8v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8M3 8l2-4h14l2 4M8 13h2M8 17h8" stroke-linecap="round" stroke-linejoin="round"/>',
        'accounting' => '<path d="M4 4h12l4 4v12H4z" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 12h8M8 16h5M9 4v4H5" stroke-linecap="round" stroke-linejoin="round"/>',
        'hr' => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M16 6.5a3 3 0 1 1 0 5.9M21 20c0-2.6-1.8-4.8-4.2-5.6" stroke-linecap="round" stroke-linejoin="round"/>',
        'inventory' => '<path d="M3 7l9-4 9 4-9 4-9-4Z" stroke-linejoin="round"/><path d="M3 7v10l9 4 9-4V7M12 11v10" stroke-linecap="round" stroke-linejoin="round"/>',
        'websites' => '<rect x="3" y="4" width="18" height="14" rx="2"/><path d="M3 9h18M7 6.2h.01M10 6.2h.01" stroke-linecap="round"/>',
        'apps' => '<rect x="4" y="3" width="9" height="14" rx="1.5"/><rect x="15" y="7" width="6" height="10" rx="1.5"/><path d="M8 17.5h1" stroke-linecap="round"/>',
        // Industries
        'construction' => '<path d="M3 21h18M5 21V10l6-4 6 4v11M10 21v-6h4v6" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 10h.01M12 10h.01M15 10h.01" stroke-linecap="round"/>',
        'retail' => '<path d="M6 8V6a4 4 0 0 1 8 0v2M4 8h12l1 12H3L4 8Z" stroke-linecap="round" stroke-linejoin="round"/>',
        'service' => '<path d="M14.7 6.3a4 4 0 0 1-5.4 5.4L4 17l3 3 5.3-5.3a4 4 0 0 1 5.4-5.4L15 12l-3-3 2.7-2.7Z" stroke-linecap="round" stroke-linejoin="round"/>',
        'logistics' => '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z" stroke-linecap="round" stroke-linejoin="round"/><circle cx="7" cy="18" r="1.6"/><circle cx="17.5" cy="18" r="1.6"/>',
        'cooperative' => '<circle cx="8" cy="9" r="2.6"/><circle cx="16" cy="9" r="2.6"/><path d="M3.5 19c.5-3 2.2-5 4.5-5s4 2 4.5 5M11.5 19c.5-3 2.2-5 4.5-5s4 2 4.5 5" stroke-linecap="round" stroke-linejoin="round"/>',
        'healthcare' => '<path d="M12 21s-7-4.4-9.4-8.8C1.2 8.8 3 5.5 6.4 5c2-.3 3.7.8 5.6 3 1.9-2.2 3.6-3.3 5.6-3 3.4.5 5.2 3.8 3.8 7.2C19 16.6 12 21 12 21Z" stroke-linecap="round" stroke-linejoin="round"/>',
        'manufacturing' => '<path d="M3 21V11l5 3v-3l5 3V8l5 3v10H3Z" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 21v-4M12 21v-4M17 21v-4" stroke-linecap="round"/>',
        'finance' => '<rect x="3" y="10" width="18" height="10" rx="1.5"/><path d="M3 10 12 4l9 6M8 14v3M12 14v3M16 14v3" stroke-linecap="round" stroke-linejoin="round"/>',
        'education' => '<path d="M2 8l10-4 10 4-10 4-10-4Z" stroke-linejoin="round"/><path d="M6 10.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-5.5M22 8v6" stroke-linecap="round" stroke-linejoin="round"/>',
        'hospitality' => '<path d="M3 20V9l9-5 9 5v11M9 20v-6h6v6M3 20h18" stroke-linecap="round" stroke-linejoin="round"/>',
        // Why MBSoft
        'custom' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2" stroke-linecap="round" stroke-linejoin="round"/>',
        'scalable' => '<path d="M4 20V13M10 20V8M16 20v-6M22 20V4M4 20h18" stroke-linecap="round" stroke-linejoin="round"/>',
        'secure' => '<path d="M12 3l7 3v6c0 4.5-3 7.7-7 9-4-1.3-7-4.5-7-9V6l7-3Z" stroke-linecap="round" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>',
        'friendly' => '<circle cx="12" cy="12" r="9"/><path d="M8.5 10.5h.01M15.5 10.5h.01M8 15c1.1 1 2.5 1.5 4 1.5s2.9-.5 4-1.5" stroke-linecap="round" stroke-linejoin="round"/>',
        'support' => '<path d="M4 13a8 8 0 0 1 16 0M4 13v4a2 2 0 0 0 2 2h1v-6H5a1 1 0 0 0-1 1Zm16 0v4a2 2 0 0 1-2 2h-1v-6h2a1 1 0 0 1 1 1Z" stroke-linecap="round" stroke-linejoin="round"/>',
        'future' => '<path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1" stroke-linecap="round"/><circle cx="12" cy="12" r="4"/>',
        // UI / contact
        'phone' => '<path d="M5 4h4l1.5 5L8 11a13 13 0 0 0 5 5l2-2.5 5 1.5v4a2 2 0 0 1-2 2C9.2 21 3 14.8 3 6a2 2 0 0 1 2-2Z" stroke-linecap="round" stroke-linejoin="round"/>',
        'email' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6 8.5 7 8.5-7" stroke-linecap="round" stroke-linejoin="round"/>',
        'location' => '<path d="M12 21s7-6.6 7-12a7 7 0 1 0-14 0c0 5.4 7 12 7 12Z" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="9" r="2.4"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2" stroke-linecap="round" stroke-linejoin="round"/>',
        'facebook' => '<path d="M14 9h3V5h-3a4 4 0 0 0-4 4v2H7v4h3v6h4v-6h3l1-4h-4v-2a1 1 0 0 1 1-1Z" stroke-linejoin="round"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01" stroke-linecap="round"/>',
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>',
        'check' => '<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18" stroke-linecap="round"/>',
        'chevron-left' => '<path d="M15 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/>',
        'chevron-right' => '<path d="M9 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>',
    ];

    $path = $icons[$name] ?? $icons['check'];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' . $path . '</svg>';
}

/** Brand mark: official MBSoft gold shield emblem (cropped from the brand logo artwork). */
function mb_logo(): string
{
    return '<img class="brand-logo" src="/assets/images/logo-mark.png" alt="" width="229" height="240" loading="eager">';
}
