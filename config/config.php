<?php
/**
 * Configuration & Data Store
 * Portfolio & Software Studio Website for Saiful Islam
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site Configuration Constants
define('SITE_NAME', 'Saiful Islam');
define('SITE_TAGLINE', 'PHP Backend Engineer & WordPress Product Developer');
define('SITE_URL', 'http://localhost:8000');
define('AUTHOR_NAME', 'Saiful Islam');
define('AUTHOR_ROLE', 'PHP Backend Engineer & WordPress Product Developer');
define('AUTHOR_EMAIL', 'hello@saifulislam.dev');
define('AUTHOR_LOCATION', 'Dhaka, Bangladesh (Available Worldwide)');
define('AUTHOR_IMAGE', 'https://saifulislam.net/wp-content/uploads/2026/01/saiful-islam.webp');
define('PRIMARY_COLOR', '#FF6200');

// Database Settings Stub
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'saiful_portfolio');
define('DB_USER', 'root');
define('DB_PASS', '');

// Core Editable Stats (Placeholders as requested: XX+ Projects, XX+ Products, XX+ Clients)
$stats = [
    [
        'value' => 'XX+',
        'label' => 'Projects Completed',
        'sub' => 'PHP & WordPress Web Apps'
    ],
    [
        'value' => 'XX+',
        'label' => 'Products Released',
        'sub' => 'Commercial Themes & Plugins'
    ],
    [
        'value' => 'XX+',
        'label' => 'Global Clients',
        'sub' => 'Agencies, SaaS Founders & Stores'
    ],
    [
        'value' => '99.9%',
        'label' => 'Uptime & Reliability',
        'sub' => 'Clean OOP Code & DB Tuning'
    ]
];

// Tech Strip Powered By Technologies
$tech_strip = [
    ['name' => 'PHP', 'icon' => 'code-bracket'],
    ['name' => 'WordPress', 'icon' => 'wordpress'],
    ['name' => 'WooCommerce', 'icon' => 'shopping-cart'],
    ['name' => 'MySQL', 'icon' => 'database'],
    ['name' => 'REST API', 'icon' => 'arrows-right-left'],
    ['name' => 'JavaScript', 'icon' => 'javascript'],
    ['name' => 'Git', 'icon' => 'git'],
    ['name' => 'GitHub', 'icon' => 'github']
];

// 12 Realistic Developer Products for Saiful Islam
$products = [
    [
        'id' => 'cartiva',
        'number' => '01',
        'name' => 'Cartiva',
        'category' => 'Themes',
        'type' => 'Theme',
        'subtitle' => 'Premium WooCommerce Theme',
        'price' => '$59',
        'short_desc' => 'High-performance WooCommerce theme built for flexible online stores with zero builder bloat.',
        'image' => 'assets/images/product-cartiva.webp',
        'tags' => ['WordPress', 'WooCommerce', 'Elementor'],
        'compatibility' => 'WordPress 6.x+, WooCommerce 8.x+',
        'version' => 'v2.4.1',
        'demo_url' => '#'
    ],
    [
        'id' => 'variation-master',
        'number' => '02',
        'name' => 'Variation Master',
        'category' => 'Plugins',
        'type' => 'Plugin',
        'subtitle' => 'Advanced WooCommerce Variation Swatches',
        'price' => '$29',
        'short_desc' => 'Transform plain WooCommerce drop-downs into elegant color swatches and image pickers.',
        'image' => 'assets/images/product-swatch.webp',
        'tags' => ['PHP', 'WooCommerce', 'AJAX'],
        'compatibility' => 'WordPress 5.8+, WooCommerce 7.0+',
        'version' => 'v1.8.2',
        'demo_url' => '#'
    ],
    [
        'id' => 'quick-checkout-pro',
        'number' => '03',
        'name' => 'Quick Checkout Pro',
        'category' => 'Plugins',
        'type' => 'Plugin',
        'subtitle' => 'WooCommerce Checkout Optimization',
        'price' => '$35',
        'short_desc' => 'Streamline WooCommerce checkout into a single-step conversion engine with AJAX validation.',
        'image' => 'assets/images/product-devadmin.webp',
        'tags' => ['WordPress', 'PHP', 'WooCommerce'],
        'compatibility' => 'WordPress 6.0+, WooCommerce 7.5+',
        'version' => 'v1.4.0',
        'demo_url' => '#'
    ],
    [
        'id' => 'woocommerce-invoice-manager',
        'number' => '04',
        'name' => 'WooCommerce Invoice Manager',
        'category' => 'Plugins',
        'type' => 'Plugin',
        'subtitle' => 'PDF Invoice & Packing Slip Engine',
        'price' => '$25',
        'short_desc' => 'Automated PDF invoice generation and order document attachment for WooCommerce stores.',
        'image' => 'assets/images/product-apex.webp',
        'tags' => ['PHP', 'WooCommerce', 'PDF'],
        'compatibility' => 'WordPress 5.9+, WooCommerce 7.0+',
        'version' => 'v2.1.0',
        'demo_url' => '#'
    ],
    [
        'id' => 'smart-booking-system',
        'number' => '05',
        'name' => 'Smart Booking System',
        'category' => 'Plugins',
        'type' => 'Plugin',
        'subtitle' => 'Appointment & Service Booking Plugin',
        'price' => '$49',
        'short_desc' => 'Flexible booking calendar engine with custom service durations and automated notifications.',
        'image' => 'assets/images/project-plugin.webp',
        'tags' => ['PHP', 'WordPress', 'MySQL'],
        'compatibility' => 'WordPress 6.0+',
        'version' => 'v2.0.5',
        'demo_url' => '#'
    ],
    [
        'id' => 'business-crm',
        'number' => '06',
        'name' => 'Business CRM',
        'category' => 'PHP Scripts',
        'type' => 'PHP Script',
        'subtitle' => 'Customer & Lead Management System',
        'price' => '$149',
        'short_desc' => 'Custom lightweight PHP CRM for tracking sales leads, recurring invoices, and client portals.',
        'image' => 'assets/images/product-devadmin.webp',
        'tags' => ['PHP', 'MySQL', 'REST API'],
        'compatibility' => 'PHP 8.0+, MySQL 5.7+',
        'version' => 'v3.1.0',
        'demo_url' => '#'
    ],
    [
        'id' => 'inventory-manager',
        'number' => '07',
        'name' => 'Inventory Manager',
        'category' => 'PHP Scripts',
        'type' => 'PHP Script',
        'subtitle' => 'Stock & Purchase Management System',
        'price' => '$129',
        'short_desc' => 'Track stock levels, purchase orders, supplier logs, and multi-location inventory alerts.',
        'image' => 'assets/images/project-saas.webp',
        'tags' => ['PHP', 'MySQL', 'Dashboard'],
        'compatibility' => 'PHP 8.0+, MySQL 8.0+',
        'version' => 'v2.3.0',
        'demo_url' => '#'
    ],
    [
        'id' => 'saas-admin-kit',
        'number' => '08',
        'name' => 'SaaS Admin Kit',
        'category' => 'SaaS / Systems',
        'type' => 'SaaS / System',
        'subtitle' => 'PHP SaaS Administration Starter Kit',
        'price' => '$199',
        'short_desc' => 'Multi-tenant PHP SaaS starter engine featuring subscriptions, webhooks, and team workspaces.',
        'image' => 'assets/images/product-apex.webp',
        'tags' => ['PHP', 'MySQL', 'Authentication'],
        'compatibility' => 'PHP 8.1+, MySQL 8.0+',
        'version' => 'v1.2.0',
        'demo_url' => '#'
    ],
    [
        'id' => 'rest-api-connector',
        'number' => '09',
        'name' => 'REST API Connector',
        'category' => 'Plugins',
        'type' => 'Plugin',
        'subtitle' => 'External API Sync Plugin',
        'price' => '$39',
        'short_desc' => 'Connect external REST APIs to WordPress custom post types with scheduled background sync.',
        'image' => 'assets/images/project-plugin.webp',
        'tags' => ['PHP', 'WP REST API', 'JSON'],
        'compatibility' => 'WordPress 6.0+',
        'version' => 'v1.5.0',
        'demo_url' => '#'
    ],
    [
        'id' => 'license-manager',
        'number' => '10',
        'name' => 'License Manager',
        'category' => 'PHP Scripts',
        'type' => 'PHP Script',
        'subtitle' => 'Software License Key & Activation API',
        'price' => '$99',
        'short_desc' => 'Manage product license activation keys, domain limits, and automated updates API.',
        'image' => 'assets/images/product-devadmin.webp',
        'tags' => ['PHP', 'API', 'MySQL'],
        'compatibility' => 'PHP 8.0+',
        'version' => 'v2.2.0',
        'demo_url' => '#'
    ],
    [
        'id' => 'support-ticket-system',
        'number' => '11',
        'name' => 'Support Ticket System',
        'category' => 'PHP Scripts',
        'type' => 'PHP Script',
        'subtitle' => 'Customer Support Ticket Application',
        'price' => '$89',
        'short_desc' => 'Customer support ticket portal with staff assignments, department routing, and file uploads.',
        'image' => 'assets/images/project-saas.webp',
        'tags' => ['PHP', 'MySQL', 'AJAX'],
        'compatibility' => 'PHP 8.0+, MySQL 5.7+',
        'version' => 'v1.9.0',
        'demo_url' => '#'
    ],
    [
        'id' => 'woocommerce-product-sync',
        'number' => '12',
        'name' => 'WooCommerce Product Sync',
        'category' => 'Plugins',
        'type' => 'Plugin',
        'subtitle' => 'Multi-Store Inventory Sync Engine',
        'price' => '$59',
        'short_desc' => 'Synchronize products, prices, and stock counts between multiple WooCommerce stores via REST API.',
        'image' => 'assets/images/project-b2b.webp',
        'tags' => ['WooCommerce', 'REST API', 'PHP'],
        'compatibility' => 'WordPress 6.0+, WooCommerce 7.8+',
        'version' => 'v2.1.2',
        'demo_url' => '#'
    ]
];

// Backend Engineering Capabilities
$backend_capabilities = [
    'Authentication & Sessions',
    'Role & Permission Management',
    'Database Schema Architecture',
    'RESTful API Development',
    'Payment Gateway Integration',
    'Third-party API Sync',
    'Custom Admin Dashboards',
    'Automated Background Workers',
    'Data Synchronization Pipelines',
    'Core Business Logic',
    'Security & SQL Protection',
    'Performance & Cache Tuning'
];

// Six Development Services
$services = [
    [
        'id' => 'php-development',
        'number' => '01',
        'title' => 'PHP Backend Development',
        'short_desc' => 'Custom PHP applications, backend architecture, business logic and database systems built for high traffic and maximum uptime.',
        'full_desc' => 'I engineer robust, high-performance PHP backends designed for enterprise reliability. Whether you need a standalone custom web portal, a RESTful microservice, or an intuitive database management system, I build maintainable code using modern PHP patterns.',
        'icon' => 'code-bracket',
        'deliverables' => [
            'Object-Oriented PHP Architecture (PSR Standards)',
            'Custom Admin Dashboards & Portals',
            'Prepared PDO MySQL Database Schema Design',
            'Session, Auth & Permission Controls',
            'Automated Data Processing & Scheduled Cron Jobs'
        ]
    ],
    [
        'id' => 'wordpress-development',
        'number' => '02',
        'title' => 'WordPress Engineering',
        'short_desc' => 'Custom websites and WordPress solutions designed beyond standard off-the-shelf templates and bloated page builders.',
        'full_desc' => 'Avoid slow, bloated pre-made templates. I build bespoke WordPress websites engineered for lightning-fast page load times, custom post types, Gutenberg blocks, and seamless admin management.',
        'icon' => 'wordpress',
        'deliverables' => [
            'Bespoke WordPress Theme Engineering',
            'Gutenberg & Custom Block Development',
            'Headless / Decoupled WordPress Architecture',
            'Page Speed Optimization & Security Hardening',
            'Database Cleanup & Server Migration'
        ]
    ],
    [
        'id' => 'theme-plugin-development',
        'number' => '03',
        'title' => 'Theme & Plugin Development',
        'short_desc' => 'Custom commercial WordPress plugins and themes designed for unique business workflows and ThemeForest/Envato marketplace release.',
        'full_desc' => 'Extend WordPress functionality cleanly. I build lightweight, secure, object-oriented plugins and themes adhering strictly to WordPress coding standards, ready for internal business use or commercial sale.',
        'icon' => 'puzzle-piece',
        'deliverables' => [
            'Custom Business Logic Plugins',
            'Third-Party API Integration Plugins',
            'Custom Admin Controls & Settings API',
            'Hook, Action & Filter Architecture',
            'Plugin Security & Anti-Exploit Audits'
        ]
    ],
    [
        'id' => 'saas-crm-development',
        'number' => '04',
        'title' => 'SaaS & CRM Development',
        'short_desc' => 'Custom SaaS platforms, CRM systems, subscription engines, and web-based business applications built for growth.',
        'full_desc' => 'Transform your digital business idea into a SaaS platform. I build custom multi-tenant subscription engines, customer portals, billing integrations, and analytics dashboards using light PHP architecture.',
        'icon' => 'server',
        'deliverables' => [
            'Multi-tenant Account & Data Partitioning',
            'Stripe Recurring Billing & Webhook Processing',
            'Customer Relationship Management (CRM) Dashboards',
            'Custom Report Generators & PDF Exporters'
        ]
    ],
    [
        'id' => 'woocommerce-solutions',
        'number' => '05',
        'title' => 'WooCommerce Development',
        'short_desc' => 'Custom WooCommerce checkout flows, product rule engines, payment gateway integrations, and high-volume store optimizations.',
        'full_desc' => 'Transform your online store into a conversion engine. I specialize in extending WooCommerce core features, creating custom product fields, dynamic pricing rules, and custom payment processors.',
        'icon' => 'shopping-cart',
        'deliverables' => [
            'Custom WooCommerce Checkout Workflows',
            'B2B Wholesale & Tiered Pricing Engines',
            'Payment Gateway API Integrations',
            'Custom Product Variation Toolkits',
            'Inventory & Order Processing Hooks'
        ]
    ],
    [
        'id' => 'api-integration',
        'number' => '06',
        'title' => 'API & Third-party Integration',
        'short_desc' => 'REST APIs, payment gateways, third-party platforms, data synchronization, and automated backend pipelines.',
        'full_desc' => 'Connect your PHP web application or WordPress ecosystem to external services. I build secure RESTful API endpoints and integrate third-party platforms like Stripe, PayPal, Hubspot, Salesforce, and Zapier.',
        'icon' => 'arrows-right-left',
        'deliverables' => [
            'RESTful API Development & OAuth2 Security',
            'Stripe & PayPal Custom Checkout Flows',
            'CRM & ERP Data Synchronization',
            'Webhook Listeners & Event Dispatchers',
            'JSON & XML Data Parsing Engines'
        ]
    ]
];

// Compact Trust Strip Below Services
$service_trust_strip = [
    'Backend First',
    'Clean Architecture',
    'Performance Focused',
    'Built to Scale'
];

// Four Selected Projects (With REAL Screenshot Assets)
$projects = [
    [
        'id' => 'custom-ecommerce-platform',
        'title' => 'Custom Wholesale E-commerce Platform',
        'category' => 'PHP / WooCommerce / API',
        'tags' => ['PHP 8', 'WooCommerce', 'REST API', 'MySQL'],
        'short_desc' => 'High-volume B2B wholesale extension for WooCommerce featuring custom tax handling, tiered bulk pricing, and ERP sync.',
        'image' => 'assets/images/project-b2b.webp',
        'client' => 'Nordic Goods Distribution',
        'date' => '2025',
        'challenge' => 'The business needed a scalable product and order management workflow to handle wholesale pricing tiers and automated ERP order sync for 1,200+ retailers without slowing down their retail store.',
        'solution' => 'Built a custom WooCommerce/PHP architecture with API-based integrations, multi-tier customer pricing matrix, and asynchronous background webhook dispatchers.',
        'role' => 'Backend Development / WordPress Engineering',
        'stack' => 'PHP • WooCommerce • MySQL • REST API',
        'features' => [
            'Role-based wholesale price calculation at cart & checkout level',
            'Asynchronous background order push to client ERP system',
            'Custom tax exemption certificate upload and validation',
            'Instant AJAX quick-order grid for wholesale buyers'
        ],
        'metrics' => [
            'Processing time cut by 65%',
            '$1.2M+ annual wholesale transaction volume',
            'Zero impact on B2C page speed'
        ],
        'live_url' => '#'
    ],
    [
        'id' => 'business-erp-dashboard',
        'title' => 'Business ERP & Analytics Dashboard',
        'category' => 'PHP / MySQL / JavaScript',
        'tags' => ['PHP', 'MySQL', 'Stripe API', 'Chart.js'],
        'short_desc' => 'Custom lightweight PHP backend dashboard for business metrics tracking, recurring billing automation, and user permission management.',
        'image' => 'assets/images/project-saas.webp',
        'client' => 'MetricPulse Software',
        'date' => '2025',
        'challenge' => 'Heavy framework overhead was causing slow server execution and high cloud hosting bills for a fast-growing analytics SaaS startup.',
        'solution' => 'Developed a custom lightweight PHP framework-less backend with optimized MySQL queries, user auth, Stripe Webhooks integration, and real-time subscription management.',
        'role' => 'Lead PHP Engineer & Systems Architect',
        'stack' => 'PHP 8 • MySQL • Stripe API • Vanilla JS',
        'features' => [
            'Stripe subscription webhooks with automatic account state updates',
            'Granular user permissions (Admin, Team Member, Viewer)',
            'Real-time data aggregation via scheduled cron workers',
            'Exportable CSV and PDF reporting engine'
        ],
        'metrics' => [
            'Average server response time: 42ms',
            'Handled 250,000+ daily analytics ping events',
            '70% lower hosting resource utilization'
        ],
        'live_url' => '#'
    ],
    [
        'id' => 'wordpress-marketplace',
        'title' => 'Enterprise WordPress Theme & Marketplace',
        'category' => 'WordPress / WooCommerce / Plugin',
        'tags' => ['WordPress', 'PHP', 'Gutenberg', 'CSS3'],
        'short_desc' => 'Commercial WordPress corporate theme featuring custom block structures, schema markup, and speed scores above 95.',
        'image' => 'assets/images/project-theme.webp',
        'client' => 'Commercial Release & Enterprise Clients',
        'date' => '2024',
        'challenge' => 'Many commercial WordPress themes suffer from excessive plugin dependencies, slow page loads, and fragile page builders that break on updates.',
        'solution' => 'Engineered a standalone, dependency-free corporate theme utilizing native WordPress Gutenberg blocks, clean Customizer options, and semantic HTML5.',
        'role' => 'Theme Architect & Product Developer',
        'stack' => 'WordPress • PHP • Gutenberg • CSS3',
        'features' => [
            'Built-in 15+ custom Gutenberg blocks for services, portfolios, and team showcase',
            'Full WPML and Polylang multilingual readiness out of the box',
            'Automated dark/light theme toggle mode',
            'Schema.org structured data engine for Google Rich Snippets'
        ],
        'metrics' => [
            '98/100 Google PageSpeed Mobile score',
            '1,500+ commercial theme licenses sold',
            'Sub-1 second LCP load time'
        ],
        'live_url' => '#'
    ],
    [
        'id' => 'custom-crm-system',
        'title' => 'Custom PHP CRM & Client Portal',
        'category' => 'PHP / REST API / MySQL',
        'tags' => ['PHP', 'REST API', 'MySQL', 'AJAX'],
        'short_desc' => 'Purpose-built CRM web application managing leads, automated email triggers, project milestones, and client invoicing.',
        'image' => 'assets/images/project-plugin.webp',
        'client' => 'Vanguard Digital Agency',
        'date' => '2024',
        'challenge' => 'The agency was using 4 fragmented SaaS tools for client onboarding, invoice tracking, and support ticketing, leading to high recurring costs and lost data.',
        'solution' => 'Created an all-in-one PHP web application unifying client contact history, Stripe invoices, ticket queues, and project file sharing into a single fast dashboard.',
        'role' => 'Full-Stack PHP Developer',
        'stack' => 'PHP • REST API • MySQL • AJAX',
        'features' => [
            'Unified client timeline tracking emails, calls, and invoices',
            'Automated Stripe invoice generator and payment reminder triggers',
            'Secure client document portal with encrypted uploads',
            'Role-based access for account managers and developers'
        ],
        'metrics' => [
            'Saved agency $600/month in third-party SaaS fees',
            '100% data ownership on private server',
            'Zero data security incidents'
        ],
        'live_url' => '#'
    ]
];

// Four Backend Development Process Steps
$process_steps = [
    ['num' => '01', 'title' => 'Discover', 'desc' => 'Understand business goals, project requirements, data models, and technical constraints.'],
    ['num' => '02', 'title' => 'Architect', 'desc' => 'Plan the system, prepared database schemas, REST API routes, and technical architecture.'],
    ['num' => '03', 'title' => 'Build', 'desc' => 'Develop clean, modular PHP code, WordPress hooks, custom plugins, themes, and API endpoints.'],
    ['num' => '04', 'title' => 'Launch & Scale', 'desc' => 'Deploy, optimize server queries, setup SSL/caching, and prepare the system for future growth.']
];

// Tech Stack Categories
$tech_stack_categories = [
    'Backend' => ['PHP 8.x', 'MySQL', 'REST API'],
    'WordPress' => ['WordPress', 'WooCommerce', 'Elementor', 'Custom Themes', 'Custom Plugins'],
    'Frontend' => ['HTML5', 'CSS3', 'JavaScript'],
    'Workflow' => ['Git', 'GitHub', 'cPanel', 'Hosting']
];

// Testimonials Data Array (Auto-Scrolling Marquee)
$testimonials = [
    [
        'tag' => 'CMS & Custom WP',
        'rating' => 5,
        'quote' => 'An outstanding WordPress specialist. Saiful delivered our organization portal on schedule with custom donation integrations and flawless multi-language support.',
        'initials' => 'TM',
        'name' => 'Dr. Tariq Al-Mansoor',
        'role' => 'Program Director',
        'company' => 'Foundation Other Chance',
        'country' => 'Saudi Arabia'
    ],
    [
        'tag' => 'WooCommerce Optimization',
        'rating' => 5,
        'quote' => 'Our WooCommerce store load speeds dropped below 1.2 seconds after Saiful optimized our checkout funnel and assets. Managing 500+ SKUs is completely painless.',
        'initials' => 'ER',
        'name' => 'Elena Rostova',
        'role' => 'E-Commerce Lead',
        'company' => 'Velour Store',
        'country' => 'Estonia'
    ],
    [
        'tag' => 'Figma to WordPress',
        'rating' => 5,
        'quote' => 'Saiful transformed our Figma design frames into an exceptionally fast Elementor Pro site. His attention to pixel-perfect alignment, responsive breakpoints, and clean DOM structure is top-tier.',
        'initials' => 'LH',
        'name' => 'Liam Henderson',
        'role' => 'Founder & Creative Lead',
        'company' => 'WebX Hero Agency',
        'country' => 'United Kingdom'
    ],
    [
        'tag' => 'LMS & Business Site',
        'rating' => 5,
        'quote' => 'Saiful managed our LMS infrastructure with flawless execution. He configured course modules, timed quizzes, and payment gateways while maintaining 99+ PageSpeed scores. A highly reliable professional!',
        'initials' => 'MV',
        'name' => 'Marcus Vance',
        'role' => 'Director of Technology',
        'company' => 'Camsprep LLC',
        'country' => 'United States'
    ],
    [
        'tag' => 'API & Form Integrations',
        'rating' => 5,
        'quote' => 'Saiful integrated our custom CRM webhooks directly into our WordPress lead forms with instant email notifications and automated routing. Fast communication, zero downtime, and exceptional quality.',
        'initials' => 'AH',
        'name' => 'Ahmed Hassan',
        'role' => 'Operations Director',
        'company' => 'Emirates Consulting Group',
        'country' => 'United Arab Emirates'
    ],
    [
        'tag' => 'Custom Theme & WPML',
        'rating' => 5,
        'quote' => 'Working with Saiful felt like having a senior in-house WordPress architect. He solved complex layout glitches across Safari iOS and implemented custom WPML language switchers perfectly.',
        'initials' => 'CD',
        'name' => 'Claire Dubois',
        'role' => 'Brand Manager',
        'company' => 'Lumière Atelier',
        'country' => 'France'
    ],
    [
        'tag' => 'Speed & Core Web Vitals',
        'rating' => 5,
        'quote' => 'We hired Saiful for Core Web Vitals optimization across 12 client sites. Every single site jumped from red/amber to 95+ mobile performance scores without breaking any custom layouts or analytics tags.',
        'initials' => 'DK',
        'name' => 'David Kowalski',
        'role' => 'Head of Growth',
        'company' => 'Apex Digital Studio',
        'country' => 'Australia'
    ],
    [
        'tag' => 'Gutenberg & Migration',
        'rating' => 5,
        'quote' => 'Migrating our landing pages from Webflow to WordPress Gutenberg was seamless. Saiful preserved all animations, created reusable custom blocks for our team, and drastically simplified our publishing pipeline.',
        'initials' => 'SJ',
        'name' => 'Sarah Jenkins',
        'role' => 'Product Marketing Manager',
        'company' => 'BrightMind SaaS',
        'country' => 'Canada'
    ]
];
