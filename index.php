<?php
/**
 * Refined Homepage — Saiful Islam Portfolio & Product Studio
 * 14-Section Flow | Senior PHP Engineer & WordPress Product Developer
 * Electric Orange (#FF6200) Branding & Real Screenshot Image Visuals
 */

$page_title = "Saiful Islam | PHP Backend Engineer & WordPress Product Developer";
$page_description = "Saiful Islam is a senior PHP backend engineer and WordPress product developer building custom web applications, themes, plugins, APIs, and commercial software products.";

require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. HEADER (included in header.php via navbar.php) -->

<!-- 2. HERO SECTION -->
<section class="hero-section">
    <div class="container hero-grid">
        <!-- Left Side Content -->
        <div class="hero-content">
            <div class="hero-eyebrow-name">Saiful Islam<span style="color: var(--color-primary);">.</span></div>
            <div class="hero-role-label">PHP Backend Engineer · WordPress Product Developer</div>
            
            <h1 class="hero-title">
                I Build Reliable Web Products,<br>Backends &amp; WordPress Systems.
            </h1>
            
            <p class="hero-subtitle">
                PHP backend systems, custom WordPress products, and scalable web solutions built for real-world businesses.
            </p>
            
            <div class="hero-actions">
                <a href="projects.php" class="btn btn-primary btn-lg">
                    View My Work <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
                </a>
                <a href="contact.php" class="btn btn-secondary btn-lg">
                    Let's Work Together
                </a>
            </div>
            
            <div class="hero-tech-line">
                PHP · WordPress · WooCommerce · MySQL · REST API · SaaS
            </div>
        </div>
        
        <!-- Right Side: Compact Professional Visual Card -->
        <div class="hero-workspace-visual">
            <div class="hero-card-frame">
                <!-- Card top bar -->
                <div class="hero-card-topbar">
                    <div style="display:flex; align-items:center; gap: 0.4rem;">
                        <span class="mockup-dot" style="background:#EF4444;"></span>
                        <span class="mockup-dot" style="background:#F59E0B;"></span>
                        <span class="mockup-dot" style="background:#10B981;"></span>
                    </div>
                    <span class="hero-card-filepath">backend-engine.php</span>
                    <span class="hero-card-status">● Live</span>
                </div>

                <!-- Tech Badges -->
                <div class="hero-card-badges">
                    <span class="hero-badge-orange">PHP 8+ · OOP</span>
                    <span class="hero-badge-gray">REST API</span>
                    <span class="hero-badge-gray">WordPress</span>
                    <span class="hero-badge-gray">WooCommerce</span>
                </div>

                <!-- Pipeline chart -->
                <div class="hero-pipeline-box">
                    <div class="hero-pipeline-header">
                        <span>SYSTEM PIPELINE</span>
                        <span class="hero-uptime">● 99.9% UPTIME</span>
                    </div>
                    <svg viewBox="0 0 360 80" style="width:100%; height:65px; display:block;">
                        <path d="M0,65 Q45,20 90,45 T180,10 T270,38 T360,5" fill="none" stroke="#FF6200" stroke-width="2" stroke-linecap="round"/>
                        <path d="M0,65 Q45,20 90,45 T180,10 T270,38 T360,5 L360,80 L0,80 Z" fill="rgba(255,98,0,0.06)"/>
                    </svg>
                </div>

                <!-- Divider -->
                <div style="border-top: 1px solid var(--color-border); margin: 1rem 0;"></div>

                <!-- Code block -->
                <div class="hero-code-block">
                    <div class="hero-code-line"><span class="code-keyword">class</span> <span class="code-class">SaifulIslam</span> {</div>
                    <div class="hero-code-line pl1"><span class="code-keyword">public function</span> <span class="code-function">build</span>(): <span class="code-class">Product</span></div>
                    <div class="hero-code-line pl1">{</div>
                    <div class="hero-code-line pl2"><span class="code-keyword">return new</span> <span class="code-class">PHPBackend</span>([</div>
                    <div class="hero-code-line pl3"><span class="code-string">'stack'</span>  => <span class="code-string">'Clean OOP'</span>,</div>
                    <div class="hero-code-line pl3"><span class="code-string">'cms'</span>    => <span class="code-string">'WordPress'</span>,</div>
                    <div class="hero-code-line pl3"><span class="code-string">'speed'</span>  => <span class="code-string">'Sub-50ms'</span></div>
                    <div class="hero-code-line pl2">]);</div>
                    <div class="hero-code-line pl1">}</div>
                    <div class="hero-code-line">}</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. TECHNOLOGY / TRUST STRIP -->
<section class="trust-strip">
    <div class="container">
        <div class="trust-title">POWERED BY MODERN TECHNOLOGIES</div>
        <div class="trust-flex">
            <?php foreach ($tech_strip as $item): ?>
                <div class="trust-tech-item">
                    <?php echo get_icon($item['icon'], 'w-5 h-5'); ?>
                    <span><?php echo e($item['name']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. ABOUT SAIFUL (MOVED HIGH DIRECTLY AFTER TRUST STRIP) -->
<section class="section section-cream" id="about">
    <div class="container about-section-grid">
        <div class="developer-avatar-box">
            <img src="<?php echo e(AUTHOR_IMAGE); ?>" alt="<?php echo e(AUTHOR_NAME); ?>" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        
        <div>
            <div class="label-badge">ABOUT</div>
            <h2 class="display-headline">Meet Saiful Islam.</h2>
            <p style="font-size: 1.15rem; color: var(--color-text-dark); font-weight: 600; line-height: 1.7; margin-bottom: 1.25rem;">
                “I'm Saiful Islam, a backend-focused PHP and WordPress developer who turns complex business requirements into reliable, scalable digital products.”
            </p>
            <p style="color: var(--color-text-muted); line-height: 1.8; margin-bottom: 1.75rem;">
                My technical expertise spans full PHP Backend Engineering, WordPress Core Architecture, Custom Theme & Plugin Development, WooCommerce Extensions, SaaS Systems, CRM Development, and robust API Integrations. Rather than relying on slow page builders or off-the-shelf wrappers, I build clean object-oriented systems engineered for speed and uptime.
            </p>
            
            <div class="stats-grid-compact">
                <?php foreach ($stats as $stat): ?>
                    <div>
                        <div class="stat-num"><?php echo e($stat['value']); ?></div>
                        <div class="stat-label"><?php echo e($stat['label']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 5. FEATURED PRODUCTS SHOWCASE (WITH REAL SCREENSHOT IMAGES) -->
<section class="section section-white" id="products">
    <div class="container">
        <div>
            <div class="label-badge">MY PRODUCTS</div>
            <h2 class="display-headline">Products Built for Real Businesses.</h2>
            <p class="subtitle-editorial">
                Commercial themes, plugins and software products designed for performance, scalability and real-world workflows.
            </p>
        </div>
        
        <div class="products-showcase-list">
            <?php foreach (array_slice($products, 0, 4) as $idx => $prod): ?>
                <?php $is_reverse = ($idx % 2 === 1) ? 'reverse' : ''; ?>
                <div class="product-showcase-item <?php echo $is_reverse; ?>">
                    <div class="product-visual-wrapper">
                        <img src="<?php echo e($prod['image']); ?>" alt="<?php echo e($prod['name']); ?>" loading="lazy">
                    </div>
                    
                    <div>
                        <div class="product-type-label"><?php echo e($prod['number']); ?> / <?php echo e($prod['type']); ?></div>
                        <h3 class="product-showcase-title"><?php echo e($prod['name']); ?></h3>
                        <div class="product-showcase-subtitle"><?php echo e($prod['subtitle']); ?></div>
                        <p class="product-showcase-desc"><?php echo e($prod['short_desc']); ?></p>
                        
                        <div class="product-tags-flex">
                            <?php foreach ($prod['tags'] as $tag): ?>
                                <span class="product-tag-pill"><?php echo e($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                        
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <a href="product-details.php?id=<?php echo e($prod['id']); ?>" class="btn btn-primary">
                                View Product <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
                            </a>
                            <a href="<?php echo e($prod['demo_url']); ?>" target="_blank" rel="noopener" class="btn btn-secondary">
                                Live Demo ↗
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 4rem;">
            <a href="products.php" class="btn btn-secondary btn-lg">
                Explore All Products <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
            </a>
        </div>
    </div>
</section>

<!-- 6. BACKEND CAPABILITIES (MORE THAN WORDPRESS) -->
<section class="section section-cream">
    <div class="container">
        <div style="text-align: center; max-width: 750px; margin: 0 auto;">
            <div class="label-badge">BACKEND ENGINEERING</div>
            <h2 class="display-headline">More Than WordPress.</h2>
            <p class="subtitle-editorial" style="margin: 0 auto;">
                I build the systems, APIs and backend architecture that power modern digital products.
            </p>
        </div>
        
        <div class="architecture-visual-box">
            <div class="pipeline-flex">
                <div class="pipeline-node">Frontend UI</div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-node">REST API</div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-node" style="color: var(--color-primary); border-color: var(--color-primary);">PHP Backend</div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-node">MySQL Database</div>
                <div class="pipeline-arrow">→</div>
                <div class="pipeline-node">External Services</div>
            </div>
            
            <div style="text-align: center; margin-bottom: 1.5rem; font-family: var(--font-code); font-size: 0.8125rem; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.08em;">
                CORE BACKEND CAPABILITIES & MODULES
            </div>
            
            <div class="capabilities-badge-grid">
                <?php foreach ($backend_capabilities as $cap): ?>
                    <span class="capability-badge-pill"><?php echo e($cap); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 7. SERVICES SECTION -->
<section class="section section-white" id="services">
    <div class="container">
        <div>
            <div class="label-badge">SERVICES</div>
            <h2 class="display-headline">Development Services Built Around Your Business.</h2>
            <p class="subtitle-editorial">
                Specialized PHP backend and WordPress development services tailored to your technical requirements.
            </p>
        </div>
        
        <div class="services-numbered-grid">
            <?php foreach ($services as $service): ?>
                <div class="service-grid-cell">
                    <div class="service-cell-num"><?php echo e($service['number']); ?></div>
                    <h3 class="service-cell-title"><?php echo e($service['title']); ?></h3>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.7; margin-bottom: 1.5rem;">
                        <?php echo e($service['short_desc']); ?>

                    </p>
                    <a href="services.php#<?php echo e($service['id']); ?>" style="font-weight: 700; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.35rem;">
                        Learn More <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Compact Trust Strip under Services -->
        <div class="services-compact-strip">
            <?php foreach ($service_trust_strip as $trust_item): ?>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="color: var(--color-primary);">✓</span>
                    <span><?php echo e($trust_item); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 9. DEVELOPMENT PROCESS (4 STEPS) -->
<section class="section section-white">
    <div class="container">
        <div>
            <div class="label-badge">HOW I WORK</div>
            <h2 class="display-headline">From Requirement to Launch.</h2>
            <p class="subtitle-editorial">
                A structured, backend-focused process to ensure reliable systems and zero production surprises.
            </p>
        </div>
        
        <div class="timeline-process-grid">
            <?php foreach ($process_steps as $step): ?>
                <div class="timeline-node">
                    <div class="timeline-node-num"><?php echo e($step['num']); ?></div>
                    <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;"><?php echo e($step['title']); ?></h3>
                    <p style="color: var(--color-text-muted); font-size: 0.925rem; line-height: 1.6;"><?php echo e($step['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 10. TECH STACK -->
<section class="section section-cream">
    <div class="container">
        <div>
            <div class="label-badge">MY DEVELOPMENT STACK</div>
            <h2 class="display-headline">Technology Stack & Tooling</h2>
            <p class="subtitle-editorial">
                Proven core technologies used for backend systems, WordPress architecture, and frontend integrations.
            </p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2rem; margin-top: 3rem;">
            <?php foreach ($tech_stack_categories as $cat_name => $cat_items): ?>
                <div style="background-color: var(--color-bg-white); border: 1px solid var(--color-border); padding: 1.75rem; border-radius: var(--radius-lg);">
                    <h3 style="font-size: 1.2rem; margin-bottom: 1.25rem; color: var(--color-text-dark); border-bottom: 2px solid var(--color-primary-light); padding-bottom: 0.5rem; display: inline-block;">
                        <?php echo e($cat_name); ?>

                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                        <?php foreach ($cat_items as $item): ?>
                            <div style="font-weight: 600; color: var(--color-text-body); font-size: 0.95rem;">
                                • <?php echo e($item); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 11. FEATURED TESTIMONIALS SECTION (3 FEATURED CARDS ON HOMEPAGE) -->
<section class="section section-cream" id="testimonials">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1.5rem; margin-bottom: 3.5rem;">
            <div style="max-width: 650px;">
                <div class="label-badge">CLIENT REVIEWS</div>
                <h2 class="display-headline" style="margin-bottom: 0.5rem;">Feedback from International Clients & Agency Owners.</h2>
                <p class="subtitle-editorial" style="margin: 0;">
                    Real feedback from business owners and agency directors who rely on Saiful for high-performance PHP & WordPress architecture.
                </p>
            </div>
            
            <div style="display: flex; align-items: center; gap: 0.85rem; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 0.4rem; background: #FFFFFF; padding: 0.5rem 1rem; border-radius: var(--radius-full); border: 1px solid var(--color-border); font-size: 0.875rem; font-weight: 700;">
                    <span style="color: #F59E0B;">5.0 ★★★★★</span> 5.0 Rating
                </div>
                <div style="display: flex; align-items: center; gap: 0.4rem; background: #FFFFFF; padding: 0.5rem 1rem; border-radius: var(--radius-full); border: 1px solid var(--color-border); font-size: 0.875rem; font-weight: 700; color: #10B981;">
                    ✓ 100% Satisfaction
                </div>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <?php foreach (array_slice($testimonials, 0, 3) as $item): ?>
                <div class="testimonial-card-item" style="width: 100%; min-width: 0;">
                    <div class="testimonial-card-header">
                        <span class="testimonial-tag-pill"># <?php echo e($item['tag']); ?></span>
                        <div class="testimonial-stars">★★★★★</div>
                    </div>
                    <p class="testimonial-quote-text">
                        "<?php echo e($item['quote']); ?>"
                    </p>
                    <div class="testimonial-client-footer">
                        <div class="client-avatar-circle"><?php echo e($item['initials']); ?></div>
                        <div style="flex: 1; min-width: 0;">
                            <div class="client-name"><?php echo e($item['name']); ?></div>
                            <div class="client-role"><?php echo e($item['role']); ?> • <?php echo e($item['company']); ?></div>
                        </div>
                        <span class="client-country-pill"><?php echo e($item['country']); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 12. MAIN CTA SECTION -->
<section class="section section-indigo-cta">
    <div class="bg-watermark-text">BUILD • SCALE • GROW</div>
    <div class="container big-cta-box">
        <h2 style="font-size: 3rem; margin-bottom: 1.25rem; color: var(--color-text-dark);">
            Have an Idea? Let's Turn It Into a Real Product.
        </h2>
        <p style="font-size: 1.2rem; color: var(--color-text-muted); margin-bottom: 2.5rem; line-height: 1.7;">
            From PHP applications and SaaS platforms to WordPress themes, plugins and custom backend systems.
        </p>
        <div style="display: flex; gap: 1.25rem; justify-content: center; flex-wrap: wrap;">
            <a href="contact.php" class="btn btn-primary btn-lg">
                Start Your Project <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
            </a>
            <a href="contact.php" class="btn btn-secondary btn-lg">
                Let's Talk
            </a>
        </div>
    </div>
</section>

<!-- 13. CONTACT INQUIRY SECTION -->
<section class="section section-cream" id="contact" style="border-top: 1px solid var(--color-border);">
    <div class="container contact-grid">
        <div>
            <div class="label-badge">INQUIRY SYSTEM</div>
            <h2 class="display-headline">Let's Build Something Great.</h2>
            <p class="subtitle-editorial" style="margin-bottom: 2rem;">
                Tell me what you are building and I'll help you determine the right technical approach.
            </p>
            
            <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--color-primary-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center;">
                        <?php echo get_icon('mail', 'w-5 h-5'); ?>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 700;">EMAIL ENQUIRIES</div>
                        <a href="mailto:<?php echo e(AUTHOR_EMAIL); ?>" style="font-weight: 700; color: var(--color-text-dark);"><?php echo e(AUTHOR_EMAIL); ?></a>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--color-primary-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center;">
                        <?php echo get_icon('globe', 'w-5 h-5'); ?>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 700;">LOCATION</div>
                        <div style="font-weight: 700; color: var(--color-text-dark);"><?php echo e(AUTHOR_LOCATION); ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div>
            <form action="contact.php" method="POST" style="background-color: #FFFFFF; border: 1px solid var(--color-border); padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="text" name="website" class="honeypot-field" tabindex="-1" autocomplete="off">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
                    <div>
                        <label style="display: block; font-weight: 700; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--color-text-dark);">Your Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Alex Morgan" required>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 700; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--color-text-dark);">Your Email *</label>
                        <input type="email" name="email" class="form-control" placeholder="alex@company.com" required>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
                    <div>
                        <label style="display: block; font-weight: 700; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--color-text-dark);">Company / Website</label>
                        <input type="text" name="company" class="form-control" placeholder="e.g. Acme Corp">
                    </div>
                    <div>
                        <label style="display: block; font-weight: 700; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--color-text-dark);">Project Type *</label>
                        <select name="service" class="form-control" required>
                            <option value="PHP Development">PHP Development</option>
                            <option value="WordPress Development">WordPress Development</option>
                            <option value="Theme Development">Theme Development</option>
                            <option value="Plugin Development">Plugin Development</option>
                            <option value="WooCommerce">WooCommerce</option>
                            <option value="SaaS">SaaS Platform</option>
                            <option value="CRM">CRM System</option>
                            <option value="API Integration">API Integration</option>
                            <option value="Other">Other Custom System</option>
                        </select>
                    </div>
                </div>
                
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 700; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--color-text-dark);">Budget Range</label>
                    <select name="budget" class="form-control">
                        <option value="$1,000 - $3,000">$1,000 - $3,000</option>
                        <option value="$3,000 - $5,000">$3,000 - $5,000</option>
                        <option value="$5,000 - $10,000+">$5,000 - $10,000+</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 1.75rem;">
                    <label style="display: block; font-weight: 700; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--color-text-dark);">Project Details *</label>
                    <textarea name="message" class="form-control" rows="4" placeholder="Tell me about your system requirements, goals, and timeline..." required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    Send Project Inquiry <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
                </button>
            </form>
        </div>
    </div>
</section>

<!-- 14. FOOTER (included via footer.php) -->
<?php require_once __DIR__ . '/includes/footer.php'; ?>
