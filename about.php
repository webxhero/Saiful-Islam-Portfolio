<?php
/**
 * About Me Page - Editorial Layout
 * Portfolio Website for Saiful Islam
 */

$page_title = "About Me";
$page_description = "Learn more about Saiful Islam, a senior PHP backend engineer and WordPress specialist with 5+ years of custom web development experience.";

require_once __DIR__ . '/includes/header.php';
?>

<section class="section section-cream" style="padding-top: 10rem; padding-bottom: 5rem;">
    <div class="container">
        <div style="max-width: 850px;">
            <div class="editorial-meta">ABOUT SAIFUL ISLAM</div>
            <h1 class="display-title">Senior PHP Backend & WordPress Developer</h1>
            <p class="section-subtitle-editorial" style="font-size: 1.35rem;">
                Passionate about clean code, high-performance database design, custom plugins, and commercial WordPress products.
            </p>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <div class="about-editorial-grid">
            <div>
                <div class="editorial-meta">MY PHILOSOPHY</div>
                <h2 class="about-headline">
                    Engineering Clean Backends That Fuel Business Growth.
                </h2>
                
                <p class="about-body-text">
                    Hi! I'm <strong>Saiful Islam</strong>. For over half a decade, I have focused exclusively on modern PHP development, custom WordPress themes, bespoke plugins, and complex web applications.
                </p>
                <p class="about-body-text">
                    Unlike developers who rely heavily on bloated page builders or pre-made scripts, I write lightweight, modular PHP code engineered specifically for speed, security, and enterprise maintainability.
                </p>
                <p class="about-body-text" style="margin-bottom: 2.5rem;">
                    Whether I am building custom wholesale WooCommerce portals, REST API microservices, or commercial themes sold to thousands of users, my priority is always the same: clean architecture, robust security, and real business results.
                </p>
                
                <div style="display: flex; gap: 1.25rem; flex-wrap: wrap;">
                    <a href="contact.php" class="btn btn-primary">
                        Work With Me <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
                    </a>
                    <a href="assets/resume-saiful-islam.pdf" target="_blank" class="btn btn-secondary" onclick="alert('Resume download triggered. Link to your PDF file in production!'); return false;">
                        <?php echo get_icon('download', 'w-4 h-4'); ?> Download Resume
                    </a>
                </div>
            </div>
            
            <div class="stats-editorial-list">
                <?php foreach ($stats as $stat): ?>
                    <div class="stat-editorial-item">
                        <div class="stat-editorial-number"><?php echo e($stat['value']); ?></div>
                        <div class="stat-editorial-label"><?php echo e($stat['label']); ?></div>
                        <div class="stat-editorial-sub"><?php echo e($stat['sub']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- TECHNICAL SPECIALIZATIONS -->
<section class="section section-cream">
    <div class="container">
        <div>
            <div class="editorial-meta">CORE COMPETENCIES</div>
            <h2 class="display-title">Areas of Expertise</h2>
        </div>
        
        <div class="values-editorial-grid">
            <div class="value-editorial-item">
                <h3 class="value-editorial-title">Object-Oriented PHP</h3>
                <p style="color: var(--color-text-muted); font-size: 0.95rem;">
                    Strict OOP design, PSR standards, namespaces, Composer packages, and clean dependency management for maintainable software.
                </p>
            </div>
            
            <div class="value-editorial-item">
                <h3 class="value-editorial-title">WordPress Standards</h3>
                <p style="color: var(--color-text-muted); font-size: 0.95rem;">
                    Adheres 100% to official WordPress PHP Coding Standards, security sanitization, nonces, transits, and metadata APIs.
                </p>
            </div>
            
            <div class="value-editorial-item">
                <h3 class="value-editorial-title">REST API & JSON Data</h3>
                <p style="color: var(--color-text-muted); font-size: 0.95rem;">
                    Designing secure REST endpoints, OAuth2 token authentication, rate limiting, and third-party Webhook processing.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
