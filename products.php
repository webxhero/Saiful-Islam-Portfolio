<?php
/**
 * WordPress Themes, Plugins & Software Marketplace Page
 * Portfolio Website for Saiful Islam
 */

$page_title = "Commercial Software Marketplace & Products";
$page_description = "Explore commercial WordPress themes, custom plugins, PHP scripts, CRM portals, and SaaS starter engines built by Saiful Islam.";

require_once __DIR__ . '/includes/header.php';
?>

<section class="section section-cream" style="padding-top: 10rem; padding-bottom: 4.5rem;">
    <div class="container">
        <div style="max-width: 850px;">
            <div class="label-badge">COMMERCIAL MARKETPLACE</div>
            <h1 class="display-headline">Developer Products & Marketplace</h1>
            <p class="subtitle-editorial" style="font-size: 1.25rem;">
                Production-ready, highly optimized WordPress themes, custom plugins, PHP web scripts, and SaaS starter engines engineered with clean OOP code standards.
            </p>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <!-- Category Filter Tabs -->
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 2.5rem;" id="productFilters">
            <button class="btn btn-primary btn-sm" data-filter="all">All</button>
            <button class="btn btn-secondary btn-sm" data-filter="Themes">WordPress Themes</button>
            <button class="btn btn-secondary btn-sm" data-filter="Plugins">Plugins</button>
            <button class="btn btn-secondary btn-sm" data-filter="PHP Scripts">PHP Scripts</button>
            <button class="btn btn-secondary btn-sm" data-filter="SaaS / Systems">SaaS / Systems</button>
        </div>
        
        <!-- Compact 3-Column Product Grid -->
        <div class="products-compact-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card-compact" data-category="<?php echo e($product['category']); ?>">
                    <div class="product-thumbnail-box">
                        <img src="<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>" loading="lazy">
                    </div>
                    
                    <div class="product-card-body">
                        <div class="product-badge-type"><?php echo e($product['type']); ?></div>
                        <h3 class="product-card-title"><?php echo e($product['name']); ?></h3>
                        <p class="product-card-desc"><?php echo e($product['short_desc']); ?></p>
                        
                        <div class="product-tags-row">
                            <?php foreach ($product['tags'] as $tag): ?>
                                <span class="product-tag-micro"><?php echo e($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="product-card-footer">
                            <span class="product-price-tag"><?php echo e($product['price']); ?></span>
                            
                            <div style="display: flex; gap: 0.5rem; align-items: center;">
                                <a href="product-details.php?id=<?php echo e($product['id']); ?>" class="btn btn-primary btn-sm">
                                    View Details
                                </a>
                                <?php if (!empty($product['demo_url']) && $product['demo_url'] !== '#'): ?>
                                    <a href="<?php echo e($product['demo_url']); ?>" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">
                                        Live Demo ↗
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="section section-indigo-cta text-center">
    <div class="container" style="max-width: 800px;">
        <h2 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--color-text-dark);">
            Need a Custom Plugin or Tailored PHP Solution?
        </h2>
        <p style="font-size: 1.1rem; color: var(--color-text-muted); margin-bottom: 2rem;">
            I build custom commercial plugins, enterprise themes, and proprietary backend tools tailored specifically to your business workflows.
        </p>
        <a href="contact.php" class="btn btn-primary btn-lg">
            Request Custom Product Development <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
