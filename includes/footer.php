<?php
/**
 * Light Warm Cream Footer Component
 * Portfolio Website for Saiful Islam
 */
?>
<footer class="footer-light">
    <div class="container">
        <div class="footer-light-grid">
            <div class="footer-brand-col">
                <a href="index.php" class="brand-logo" style="font-size: 1.75rem;">
                    Saiful Islam<span class="dot">.</span>
                </a>
                <p class="footer-subtitle-tag">
                    PHP Backend Developer • WordPress Engineer • Digital Product Developer
                </p>
                <p style="color: var(--color-text-muted); font-size: 0.9375rem; margin-top: 1rem; line-height: 1.7;">
                    Building scalable digital products, custom WordPress themes, plugins, and custom web applications for businesses worldwide.
                </p>
                <div class="footer-socials-light">
                    <a href="https://github.com" target="_blank" rel="noopener" class="social-light-btn" aria-label="GitHub">
                        <?php echo get_icon('github', 'w-4 h-4'); ?>
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener" class="social-light-btn" aria-label="LinkedIn">
                        <?php echo get_icon('linkedin', 'w-4 h-4'); ?>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener" class="social-light-btn" aria-label="Facebook">
                        <?php echo get_icon('facebook', 'w-4 h-4'); ?>
                    </a>
                    <a href="mailto:<?php echo e(AUTHOR_EMAIL); ?>" class="social-light-btn" aria-label="Email">
                        <?php echo get_icon('mail', 'w-4 h-4'); ?>
                    </a>
                </div>
            </div>
            
            <div>
                <h4 class="footer-light-heading">Navigation</h4>
                <div class="footer-light-links">
                    <a href="index.php">Home</a>
                    <a href="about.php">About Saiful</a>
                    <a href="services.php">Services</a>
                    <a href="projects.php">Selected Projects</a>
                    <a href="products.php">Digital Products</a>
                    <a href="contact.php">Contact & Inquiries</a>
                </div>
            </div>
            
            <div>
                <h4 class="footer-light-heading">Development Services</h4>
                <div class="footer-light-links">
                    <a href="services.php#php-development">PHP Backend Engineering</a>
                    <a href="services.php#wordpress-development">WordPress Engineering</a>
                    <a href="services.php#plugin-development">Plugin Engineering</a>
                    <a href="services.php#theme-development">Theme Architecture</a>
                    <a href="services.php#saas-crm-development">SaaS & CRM Systems</a>
                    <a href="services.php#api-integration">API & Webhook Integration</a>
                </div>
            </div>
            
            <div>
                <h4 class="footer-light-heading">Connect & Enquire</h4>
                <p style="font-size: 0.9375rem; color: var(--color-text-muted); margin-bottom: 1rem;">
                    Have a project or custom software idea in mind? Let's build it properly.
                </p>
                <a href="mailto:<?php echo e(AUTHOR_EMAIL); ?>" style="font-weight: 700; color: var(--color-primary); font-size: 1rem; display: block; margin-bottom: 0.5rem;">
                    <?php echo e(AUTHOR_EMAIL); ?>

                </a>
                <span style="font-size: 0.85rem; color: var(--color-text-muted); display: block;">
                    📍 <?php echo e(AUTHOR_LOCATION); ?>

                </span>
            </div>
        </div>
        
        <div class="footer-light-bottom">
            <div>
                &copy; <?php echo date('Y'); ?> Saiful Islam. All rights reserved.
            </div>
            <div style="font-size: 0.875rem; color: var(--color-text-muted);">
                Designed & Developed with <strong style="color: var(--color-text-dark);">PHP</strong>.
            </div>
        </div>
    </div>
</footer>

<!-- Scroll To Top Animated Button -->
<button id="scrollToTopBtn" class="scroll-to-top-btn" aria-label="Scroll to top">
    <?php echo get_icon('arrow-up', 'w-5 h-5'); ?>
</button>

<script src="assets/js/main.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/main.js'); ?>"></script>
</body>
</html>
