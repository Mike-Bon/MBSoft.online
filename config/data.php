<?php
/**
 * MBSoft — central content data
 * Single source of truth for services, industries, features, process, testimonials, and portfolio.
 */

$SITE = [
    'name'        => 'MBSoft',
    'tagline'     => 'Software & Website Developers',
    'domain'      => 'https://mbsoft.online',
    'app_url'     => 'https://app.mbsoft.online',
    'phone'       => '+63 917 876 3363',
    'phone_href'  => '+639178763363',
    'email'       => 'mb_dev@mbsoft.online',
    'address'     => 'Philippines (remote-first, on-site by appointment)',
    'hours'       => 'Mon–Fri, 9:00 AM – 6:00 PM (PHT)',
    'facebook'    => 'https://facebook.com/mbsoft_dev',
    'instagram'   => 'https://instagram.com/mbsoft_dev',
];

$SERVICES = [
    'pos-systems' => [
        'title' => 'POS Systems',
        'short' => 'Custom point-of-sale solutions for retail, restaurants, and specialty businesses.',
        'icon'  => 'pos',
        'summary' => 'A point-of-sale system built around how your business actually sells — fast checkout, real-time stock sync, and reporting that tells you what\'s working.',
        'features' => [
            'Fast, offline-capable checkout for retail, F&B, and specialty counters',
            'Real-time inventory sync across branches and warehouses',
            'Multiple payment methods: cash, card, e-wallets, split payments',
            'Shift management, cash drawer reconciliation, and audit trails',
            'Sales, product performance, and cashier reports in one dashboard',
            'Barcode scanning and receipt printing out of the box',
        ],
        'related' => ['inventory-management', 'accounting-software'],
    ],
    'accounting-software' => [
        'title' => 'Accounting Software',
        'short' => 'Accounting, finance, invoicing, payroll, and business reporting systems.',
        'icon'  => 'accounting',
        'summary' => 'Financial software that keeps your books accurate automatically — invoicing, payables, payroll, and statements generated from the same live data.',
        'features' => [
            'Invoicing, billing, and accounts receivable tracking',
            'Accounts payable and supplier payment scheduling',
            'Payroll computation with statutory deductions',
            'Trial balance, income statement, and balance sheet reports',
            'Tax reports (VAT/output-input) built for local compliance',
            'Bank reconciliation and cash flow visibility',
        ],
        'related' => ['pos-systems', 'hr-management'],
    ],
    'hr-management' => [
        'title' => 'HR Management Systems',
        'short' => 'Employee management, payroll integration, attendance, recruitment, and HR automation.',
        'icon'  => 'hr',
        'summary' => 'HR software that automates the repetitive parts of people management, so your team can focus on the people, not the paperwork.',
        'features' => [
            'Centralized employee records and document management',
            'Attendance, time tracking, and shift scheduling',
            'Leave management with approval workflows',
            'Recruitment pipeline and onboarding checklists',
            'Payroll integration with automatic statutory computations',
            'Performance reviews and reporting dashboards',
        ],
        'related' => ['accounting-software', 'web-mobile-apps'],
    ],
    'inventory-management' => [
        'title' => 'Inventory Management',
        'short' => 'Warehouse, stock movement, purchasing, and inventory control.',
        'icon'  => 'inventory',
        'summary' => 'Full visibility over stock — from purchase order to warehouse to point of sale — so you never oversell or over-order again.',
        'features' => [
            'Multi-warehouse stock levels and transfer tracking',
            'Purchase order creation and supplier management',
            'Low-stock and out-of-stock alerts',
            'Stock adjustments, ledgers, and audit history',
            'Barcode and SKU-based product organization',
            'Inventory valuation and stock movement reports',
        ],
        'related' => ['pos-systems', 'accounting-software'],
    ],
    'websites-landing-pages' => [
        'title' => 'Websites & Landing Pages',
        'short' => 'Professional corporate websites, landing pages, and company profiles designed to convert visitors into customers.',
        'icon'  => 'websites',
        'summary' => 'Fast, modern websites built to represent your brand well and turn visitors into leads — optimized for search from day one.',
        'features' => [
            'Corporate websites and company profile sites',
            'High-converting landing pages for campaigns and launches',
            'Mobile-first, responsive, and accessibility-conscious design',
            'On-page SEO: metadata, structured data, sitemaps',
            'Content management for easy self-service updates',
            'Fast hosting-ready builds with optimized assets',
        ],
        'related' => ['web-mobile-apps'],
    ],
    'web-mobile-apps' => [
        'title' => 'Web Applications & Mobile Apps',
        'short' => 'Custom business applications accessible from desktop and mobile devices.',
        'icon'  => 'apps',
        'summary' => 'Purpose-built applications for the workflows off-the-shelf software can\'t handle — accessible from any device, built to scale with you.',
        'features' => [
            'Custom web applications tailored to your business process',
            'Cross-platform mobile apps for iOS and Android',
            'API integrations with existing tools and systems',
            'Role-based access control and multi-user support',
            'Cloud-ready architecture for scale and reliability',
            'Ongoing maintenance and feature roadmap support',
        ],
        'related' => ['websites-landing-pages', 'hr-management'],
    ],
];

$INDUSTRIES = [
    ['title' => 'Construction Companies', 'icon' => 'construction', 'desc' => 'Project costing, materials inventory, and site-to-office reporting in one system.'],
    ['title' => 'Retail Businesses', 'icon' => 'retail', 'desc' => 'POS, multi-branch inventory, and sales analytics built for busy storefronts.'],
    ['title' => 'Service Companies', 'icon' => 'service', 'desc' => 'Job tracking, invoicing, and scheduling software for service-based teams.'],
    ['title' => 'Trading & Logistics', 'icon' => 'logistics', 'desc' => 'Fleet, warehouse, and shipment visibility from order to delivery.'],
    ['title' => 'Cooperatives', 'icon' => 'cooperative', 'desc' => 'Member management, savings, loans, and dividend systems built for co-ops.'],
    ['title' => 'Healthcare Organizations', 'icon' => 'healthcare', 'desc' => 'Patient records, scheduling, and billing systems for clinics and providers.'],
    ['title' => 'Manufacturing', 'icon' => 'manufacturing', 'desc' => 'Production tracking, raw material planning, and quality control workflows.'],
    ['title' => 'Financial Services', 'icon' => 'finance', 'desc' => 'Secure transaction processing and reporting for lending and finance firms.'],
    ['title' => 'Educational Institutions', 'icon' => 'education', 'desc' => 'Enrollment, tuition, grading, and communication systems for schools.'],
    ['title' => 'Hospitality', 'icon' => 'hospitality', 'desc' => 'Bookings, front-desk, and guest management for hotels and resorts.'],
];

$FEATURES = [
    ['title' => 'Custom Built', 'icon' => 'custom', 'desc' => 'Every solution is designed specifically for your business.'],
    ['title' => 'Scalable', 'icon' => 'scalable', 'desc' => 'Systems grow alongside your company.'],
    ['title' => 'Secure', 'icon' => 'secure', 'desc' => 'Enterprise-grade security and best development practices.'],
    ['title' => 'User Friendly', 'icon' => 'friendly', 'desc' => 'Modern interfaces designed for everyday users.'],
    ['title' => 'Local Support', 'icon' => 'support', 'desc' => 'Responsive implementation, training, and ongoing technical support.'],
    ['title' => 'Future Ready', 'icon' => 'future', 'desc' => 'Cloud-ready architecture with API integration capabilities.'],
];

$PROCESS = [
    ['title' => 'Discovery', 'desc' => 'We learn your workflows, goals, and pain points before writing a single line of code.'],
    ['title' => 'Planning', 'desc' => 'Scope, timeline, and technical architecture are mapped into a clear project plan.'],
    ['title' => 'Design', 'desc' => 'Wireframes and UI design tailored to your brand and your users.'],
    ['title' => 'Development', 'desc' => 'Agile builds with regular check-ins so you always know where the project stands.'],
    ['title' => 'Deployment & Support', 'desc' => 'Launch, training, and ongoing support to keep everything running smoothly.'],
];

$TESTIMONIALS = [
    [
        'quote' => 'MBSoft rebuilt our point-of-sale and inventory system from scratch. Stock discrepancies dropped to almost zero and our cashiers picked it up in a day.',
        'name' => 'Maricel Santos',
        'role' => 'Operations Manager, Retail Chain',
    ],
    [
        'quote' => 'They understood our construction billing process better than vendors we had used for years. The custom system paid for itself within two projects.',
        'name' => 'Engr. Paolo Reyes',
        'role' => 'Project Director, Construction Firm',
    ],
    [
        'quote' => 'From the first call to launch, communication was clear and deadlines were met. Our new website has already doubled our inbound inquiries.',
        'name' => 'Angela Cruz',
        'role' => 'Marketing Head, Service Company',
    ],
    [
        'quote' => 'Our cooperative finally has a system that handles member savings and loans without spreadsheets. Reporting to the board takes minutes now, not days.',
        'name' => 'Roberto Villanueva',
        'role' => 'General Manager, Cooperative',
    ],
];

$PROJECTS = [
    [
        'title' => 'RetailFlow POS & Inventory Suite',
        'categories' => ['software', 'pos', 'inventory'],
        'tag' => 'POS · Inventory',
        'industry' => 'Retail',
        'challenge' => 'A multi-branch retail chain was tracking stock across spreadsheets, causing frequent stockouts and mismatched counts between branches.',
        'solution' => 'Built a unified POS and inventory platform with real-time stock sync, low-stock alerts, and centralized reporting across all branches.',
        'stack' => ['PHP', 'MySQL', 'JavaScript', 'REST API'],
        'result' => 'Stock discrepancies reduced by 92% and checkout time cut by 40%.',
    ],
    [
        'title' => 'BuildTrack Construction ERP',
        'categories' => ['software', 'erp'],
        'tag' => 'ERP',
        'industry' => 'Construction',
        'challenge' => 'Project costs and material usage were tracked manually across job sites, delaying budget visibility for management.',
        'solution' => 'Delivered a project-based ERP covering procurement, material inventory, labor costing, and site-to-office reporting.',
        'stack' => ['PHP', 'MySQL', 'Vanilla JS', 'Chart.js'],
        'result' => 'Budget reporting time dropped from 5 days to same-day visibility.',
    ],
    [
        'title' => 'CoopManage Member Portal',
        'categories' => ['software', 'erp'],
        'tag' => 'Cooperative System',
        'industry' => 'Cooperative',
        'challenge' => 'A savings cooperative relied on manual ledgers for member savings, loans, and dividend computation.',
        'solution' => 'Built a member management system automating savings, loan amortization, dividends, and board-ready reports.',
        'stack' => ['PHP', 'MySQL', 'JavaScript'],
        'result' => 'Monthly reporting cycle shortened from 2 weeks to 2 days.',
    ],
    [
        'title' => 'MedCare Clinic Management System',
        'categories' => ['software', 'hr'],
        'tag' => 'Healthcare Software',
        'industry' => 'Healthcare',
        'challenge' => 'A multi-doctor clinic needed to replace paper patient records with something staff could actually search and schedule from.',
        'solution' => 'Delivered patient records, appointment scheduling, and billing in a single system accessible to front-desk and clinical staff.',
        'stack' => ['PHP', 'MySQL', 'JavaScript'],
        'result' => 'No-show rate dropped 18% after automated appointment reminders.',
    ],
    [
        'title' => 'Corporate Website & Lead Funnel',
        'categories' => ['websites'],
        'tag' => 'Website',
        'industry' => 'Professional Services',
        'challenge' => 'An outdated website was not mobile-friendly and generated almost no inbound inquiries.',
        'solution' => 'Designed and built a fast, SEO-optimized corporate site with clear service pages and a conversion-focused contact flow.',
        'stack' => ['HTML5', 'CSS3', 'JavaScript', 'PHP'],
        'result' => 'Inbound inquiries increased 2.1x within the first quarter.',
    ],
    [
        'title' => 'FieldServe Mobile App',
        'categories' => ['software', 'mobile-apps'],
        'tag' => 'Mobile App',
        'industry' => 'Field Services',
        'challenge' => 'Technicians had no way to update job status or capture signatures while on-site, causing delays in invoicing.',
        'solution' => 'Built a cross-platform mobile app for job assignment, on-site status updates, photo capture, and digital sign-off.',
        'stack' => ['JavaScript', 'REST API', 'MySQL'],
        'result' => 'Invoice turnaround time reduced from 5 days to 1 day.',
    ],
    [
        'title' => 'PayrollPro HR & Payroll System',
        'categories' => ['software', 'hr'],
        'tag' => 'HR System',
        'industry' => 'Manufacturing',
        'challenge' => 'HR staff manually computed payroll and statutory deductions for over 200 employees each cycle.',
        'solution' => 'Automated attendance-to-payroll computation with statutory deduction rules and self-service leave requests.',
        'stack' => ['PHP', 'MySQL', 'JavaScript'],
        'result' => 'Payroll processing time cut from 3 days to 4 hours.',
    ],
    [
        'title' => 'TradeLog Logistics Dashboard',
        'categories' => ['software', 'inventory'],
        'tag' => 'Logistics',
        'industry' => 'Trading & Logistics',
        'challenge' => 'A trading company lacked visibility into shipment status and warehouse stock levels across two provinces.',
        'solution' => 'Built a logistics dashboard tracking shipments, warehouse transfers, and purchasing in real time.',
        'stack' => ['PHP', 'MySQL', 'Chart.js'],
        'result' => 'Order fulfillment accuracy improved to 99.2%.',
    ],
];

$FILTERS = [
    ['key' => 'all', 'label' => 'All Work'],
    ['key' => 'software', 'label' => 'Software'],
    ['key' => 'websites', 'label' => 'Websites'],
    ['key' => 'mobile-apps', 'label' => 'Mobile Apps'],
    ['key' => 'erp', 'label' => 'ERP'],
    ['key' => 'pos', 'label' => 'POS'],
    ['key' => 'hr', 'label' => 'HR'],
    ['key' => 'inventory', 'label' => 'Inventory'],
];

/** Contact form option lists — shared by the form markup and server-side validation. */
$CONTACT_OPTIONS = [
    'industry' => [
        'Construction', 'Retail', 'Service Company', 'Trading & Logistics',
        'Cooperative', 'Healthcare', 'Manufacturing', 'Financial Services',
        'Education', 'Hospitality', 'Other',
    ],
    'project_type' => [
        'POS System', 'Accounting Software', 'HR Management System',
        'Inventory Management', 'Website / Landing Page',
        'Web Application / Mobile App', 'Not Sure Yet',
    ],
    'budget' => [
        'Under ₱50,000', '₱50,000 – ₱150,000', '₱150,000 – ₱300,000',
        '₱300,000 – ₱600,000', '₱600,000+', 'Prefer to discuss',
    ],
];
