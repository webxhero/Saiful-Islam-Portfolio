<?php
/**
 * Dedicated Technical Expertise & Technology Stack Page
 * Portfolio Website for Saiful Islam
 */

$page_title = "Technical Expertise & Stack";
$page_description = "Explore Saiful Islam's technical specializations in PHP 8.x backend engineering, custom WordPress theme & plugin architecture, WooCommerce, REST APIs, and database performance.";

require_once __DIR__ . '/includes/header.php';
?>

<section class="section section-cream" style="padding-top: 10rem; padding-bottom: 5rem;">
    <div class="container">
        <div style="max-width: 850px;">
            <div class="label-badge">TECHNICAL EXPERTISE</div>
            <h1 class="display-headline">Backend, WordPress & Product Engineering Capabilities</h1>
            <p class="subtitle-editorial" style="font-size: 1.35rem;">
                A comprehensive look at the backend technologies, frameworks, and engineering standards used to build high-scale web software.
            </p>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <!-- 4 Core Expertise Pillars -->
        <div style="display: flex; flex-direction: column; gap: 4.5rem;">
            <!-- Pillar 1: Backend Engineering -->
            <div style="border-bottom: 1px solid var(--color-border); padding-bottom: 3.5rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 44px; height: 44px; border-radius: var(--radius-md); background-color: var(--color-primary-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center;">
                        <?php echo get_icon('code-bracket', 'w-6 h-6'); ?>
                    </div>
                    <h2 style="font-size: 2.25rem;">PHP Backend Architecture & Database Engineering</h2>
                </div>
                
                <p style="font-size: 1.1rem; color: var(--color-text-muted); line-height: 1.8; margin-bottom: 2rem; max-width: 900px;">
                    Writing scalable, object-oriented PHP code adhering strictly to modern PSR standards (PSR-4 autoloading, PSR-12 coding styles). Focused on efficient memory utilization, prepared PDO statements, session management, and microservice REST APIs.
                </p>
                
                <div class="tech-pills-wrap" style="gap: 0.75rem; margin-bottom: 2rem;">
                    <span class="tech-monochrome-badge" style="color: var(--color-primary); border-color: var(--color-primary);">PHP 8.x (OOP)</span>
                    <span class="tech-monochrome-badge">MySQL / PDO</span>
                    <span class="tech-monochrome-badge">RESTful APIs</span>
                    <span class="tech-monochrome-badge">JSON / XML</span>
                    <span class="tech-monochrome-badge">Composer</span>
                    <span class="tech-monochrome-badge">Laravel (Basic)</span>
                    <span class="tech-monochrome-badge">Microservices</span>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">
                    <div style="background-color: var(--color-bg-cream); border: 1px solid var(--color-border); padding: 1.25rem; border-radius: var(--radius-md);">
                        <strong style="color: var(--color-text-dark); display: block; margin-bottom: 0.35rem;">Prepared PDO Queries:</strong>
                        <span style="font-size: 0.9rem; color: var(--color-text-muted);">100% protection against SQL injection vulnerabilities.</span>
                    </div>
                    <div style="background-color: var(--color-bg-cream); border: 1px solid var(--color-border); padding: 1.25rem; border-radius: var(--radius-md);">
                        <strong style="color: var(--color-text-dark); display: block; margin-bottom: 0.35rem;">Custom REST Endpoints:</strong>
                        <span style="font-size: 0.9rem; color: var(--color-text-muted);">OAuth2 token validation & automated rate limiting.</span>
                    </div>
                </div>
            </div>
            
            <!-- Pillar 2: WordPress & WooCommerce -->
            <div style="border-bottom: 1px solid var(--color-border); padding-bottom: 3.5rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 44px; height: 44px; border-radius: var(--radius-md); background-color: var(--color-primary-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center;">
                        <?php echo get_icon('wordpress', 'w-6 h-6'); ?>
                    </div>
                    <h2 style="font-size: 2.25rem;">WordPress Core & WooCommerce Engineering</h2>
                </div>
                
                <p style="font-size: 1.1rem; color: var(--color-text-muted); line-height: 1.8; margin-bottom: 2rem; max-width: 900px;">
                    Deep mastery of WordPress core hooks, actions, filters, custom taxonomy metadata APIs, Gutenberg block development, and WooCommerce custom checkout workflows without relying on slow page builder dependencies.
                </p>
                
                <div class="tech-pills-wrap" style="gap: 0.75rem; margin-bottom: 2rem;">
                    <span class="tech-monochrome-badge" style="color: var(--color-primary); border-color: var(--color-primary);">WP Core API</span>
                    <span class="tech-monochrome-badge">Custom Plugin Architecture</span>
                    <span class="tech-monochrome-badge">Bespoke Themes</span>
                    <span class="tech-monochrome-badge">WooCommerce Hooks</span>
                    <span class="tech-monochrome-badge">Gutenberg Blocks</span>
                    <span class="tech-monochrome-badge">WP REST API</span>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">
                    <div style="background-color: var(--color-bg-cream); border: 1px solid var(--color-border); padding: 1.25rem; border-radius: var(--radius-md);">
                        <strong style="color: var(--color-text-dark); display: block; margin-bottom: 0.35rem;">Zero Builder Bloat:</strong>
                        <span style="font-size: 0.9rem; color: var(--color-text-muted);">Clean PHP templates that load in under 1 second.</span>
                    </div>
                    <div style="background-color: var(--color-bg-cream); border: 1px solid var(--color-border); padding: 1.25rem; border-radius: var(--radius-md);">
                        <strong style="color: var(--color-text-dark); display: block; margin-bottom: 0.35rem;">Custom Swatch & Billing:</strong>
                        <span style="font-size: 0.9rem; color: var(--color-text-muted);">B2B tiered pricing engines & AJAX term swatches.</span>
                    </div>
                </div>
            </div>
            
            <!-- Pillar 3: Frontend & Web Standards -->
            <div style="border-bottom: 1px solid var(--color-border); padding-bottom: 3.5rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 44px; height: 44px; border-radius: var(--radius-md); background-color: var(--color-primary-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center;">
                        <?php echo get_icon('javascript', 'w-6 h-6'); ?>
                    </div>
                    <h2 style="font-size: 2.25rem;">Frontend Integration & Web Performance</h2>
                </div>
                
                <p style="font-size: 1.1rem; color: var(--color-text-muted); line-height: 1.8; margin-bottom: 2rem; max-width: 900px;">
                    Modern HTML5 semantic markup, CSS3 Flexbox/Grid systems, vanilla JavaScript ES6+ logic, AJAX asynchronous calls, and Google PageSpeed mobile optimizations.
                </p>
                
                <div class="tech-pills-wrap" style="gap: 0.75rem;">
                    <span class="tech-monochrome-badge">HTML5</span>
                    <span class="tech-monochrome-badge">CSS3 / Modern Layouts</span>
                    <span class="tech-monochrome-badge">Vanilla JS ES6+</span>
                    <span class="tech-monochrome-badge">AJAX / Fetch API</span>
                    <span class="tech-monochrome-badge">Responsive Grid</span>
                </div>
            </div>
            
            <!-- Pillar 4: Tools & DevOps -->
            <div>
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 44px; height: 44px; border-radius: var(--radius-md); background-color: var(--color-primary-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center;">
                        <?php echo get_icon('server', 'w-6 h-6'); ?>
                    </div>
                    <h2 style="font-size: 2.25rem;">Tools, DevOps & Infrastructure</h2>
                </div>
                
                <p style="font-size: 1.1rem; color: var(--color-text-muted); line-height: 1.8; margin-bottom: 2rem; max-width: 900px;">
                    Version control with Git/GitHub, cPanel/WHM server management, Linux Apache/Nginx web server tuning, Postman API testing, and Xdebug profiling.
                </p>
                
                <div class="tech-pills-wrap" style="gap: 0.75rem;">
                    <span class="tech-monochrome-badge">Git & GitHub</span>
                    <span class="tech-monochrome-badge">cPanel / WHM</span>
                    <span class="tech-monochrome-badge">Linux Apache / Nginx</span>
                    <span class="tech-monochrome-badge">Postman</span>
                    <span class="tech-monochrome-badge">Xdebug</span>
                    <span class="tech-monochrome-badge">Composer & NPM</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- INTERACTIVE TECH MATRIX -->
<section class="section section-cream">
    <div class="container">
        <div>
            <div class="label-badge">ALL TECHNOLOGIES</div>
            <h2 class="display-headline">Full Development Stack</h2>
            <p class="subtitle-editorial">
                Hover over any badge to view active brand specialization.
            </p>
        </div>
        
        <div class="tech-monochrome-grid">
            <?php foreach ($tech_stack_list as $tech): ?>
                <div class="tech-monochrome-badge">
                    <?php echo e($tech); ?>

                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="section section-indigo-cta text-center">
    <div class="container" style="max-width: 800px;">
        <h2 style="font-size: 2.75rem; margin-bottom: 1.25rem; color: var(--color-text-dark);">
            Have a Complex Technical Requirement?
        </h2>
        <p style="font-size: 1.15rem; color: var(--color-text-muted); margin-bottom: 2.25rem;">
            Whether you need a custom PHP backend, WordPress plugin engineering, or API synchronization — let's build it properly.
        </p>
        <a href="contact.php" class="btn btn-primary btn-lg">
            Discuss Your Tech Stack <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
