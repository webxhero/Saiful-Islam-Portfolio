<?php
/**
 * Services Breakdown Page - Editorial Layout
 * Portfolio Website for Saiful Islam
 */

$page_title = "Services & Solutions";
$page_description = "Custom PHP development, WordPress theme & plugin engineering, WooCommerce custom features, and REST API backend integrations.";

require_once __DIR__ . '/includes/header.php';
?>

<section class="section section-cream" style="padding-top: 10rem; padding-bottom: 5rem;">
    <div class="container">
        <div style="max-width: 850px;">
            <div class="editorial-meta">SERVICES & CAPABILITIES</div>
            <h1 class="display-title">End-to-End PHP & WordPress Development</h1>
            <p class="section-subtitle-editorial" style="font-size: 1.35rem;">
                Engineered for scalability, security, speed, and real business objectives.
            </p>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <div style="display: flex; flex-direction: column; gap: 5rem;">
            <?php foreach ($services as $service): ?>
                <div id="<?php echo e($service['id']); ?>" style="border-bottom: 1px solid var(--color-border); padding-bottom: 4rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                        <div class="editorial-meta" style="margin-bottom: 0;">SERVICE <?php echo e($service['number']); ?></div>
                        <span class="service-num"><?php echo e($service['number']); ?></span>
                    </div>
                    
                    <h2 style="font-size: 2.5rem; margin-bottom: 1.25rem;"><?php echo e($service['title']); ?></h2>
                    
                    <p style="font-size: 1.15rem; color: var(--color-text-muted); margin-bottom: 2.5rem; max-width: 900px; line-height: 1.8;">
                        <?php echo e($service['full_desc']); ?>

                    </p>
                    
                    <h3 style="font-size: 1.1rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-dark); margin-bottom: 1.25rem;">Deliverables & Capabilities</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem; margin-bottom: 2.5rem;">
                        <?php foreach ($service['deliverables'] as $item): ?>
                            <div style="display: flex; align-items: center; gap: 0.75rem; background-color: var(--color-bg-cream); padding: 0.85rem 1.25rem; border-radius: var(--radius-sm); border: 1px solid var(--color-border);">
                                <span style="color: var(--color-primary); font-weight: 800;">✓</span>
                                <span style="font-weight: 600; font-size: 0.9375rem; color: var(--color-text-dark);"><?php echo e($item); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <a href="contact.php?service=<?php echo urlencode($service['title']); ?>" class="btn btn-primary">
                        Inquire About This Service <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FREQUENTLY ASKED QUESTIONS -->
<section class="section section-cream">
    <div class="container" style="max-width: 900px;">
        <div style="margin-bottom: 3.5rem;">
            <div class="editorial-meta">FAQ</div>
            <h2 class="display-title">Frequently Asked Questions</h2>
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <div style="border-bottom: 1px solid var(--color-border); padding-bottom: 1.5rem;">
                <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Do you build custom plugins from scratch?</h3>
                <p style="color: var(--color-text-muted); font-size: 1rem; line-height: 1.7;">
                    Yes! I build custom WordPress plugins strictly adhering to official WP hooks, nonces, and database metadata APIs. Whether for internal enterprise automation or commercial marketplace sales.
                </p>
            </div>
            
            <div style="border-bottom: 1px solid var(--color-border); padding-bottom: 1.5rem;">
                <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Can you integrate third-party APIs into my PHP system?</h3>
                <p style="color: var(--color-text-muted); font-size: 1rem; line-height: 1.7;">
                    Absolutely. I specialize in RESTful API development, OAuth2 authentication, webhooks, and data synchronization with Stripe, PayPal, Salesforce, Hubspot, and custom ERP systems.
                </p>
            </div>
            
            <div style="border-bottom: 1px solid var(--color-border); padding-bottom: 1.5rem;">
                <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">What is your turnaround time for custom web projects?</h3>
                <p style="color: var(--color-text-muted); font-size: 1rem; line-height: 1.7;">
                    Turnaround time depends on project complexity. Custom plugins or theme modifications usually take 1–2 weeks, while full enterprise web applications take 3–6 weeks.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
