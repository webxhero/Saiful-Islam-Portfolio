<?php
/**
 * Dynamic Product Detail Page (WordPress Theme / Plugin)
 * Portfolio Website for Saiful Islam
 */

require_once __DIR__ . '/includes/functions.php';

$product_id = $_GET['id'] ?? 'cartiva-theme';
$product = get_product_by_id($product_id);

if (!$product) {
    $product = $products[0];
}

$page_title = $product['name'];
$page_description = $product['short_desc'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="section section-cream" style="padding-top: 9rem;">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <a href="products.php" style="display: inline-flex; align-items: center; gap: 0.5rem; color: var(--color-primary); font-weight: 600; margin-bottom: 1.5rem;">
                ← Back to Products Catalog
            </a>
            
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                <span class="tag-badge" style="background-color: var(--color-primary); color: #FFFFFF; font-size: 0.8125rem;">
                    <?php echo e($product['type']); ?>

                </span>
                <span class="tag-badge" style="background-color: var(--color-text-dark); color: #FFFFFF; font-size: 0.8125rem;">
                    <?php echo e($product['badge']); ?>

                </span>
            </div>
            
            <h1 class="section-title" style="font-size: 2.75rem; margin-bottom: 1rem;"><?php echo e($product['name']); ?></h1>
            <p style="font-size: 1.15rem; color: var(--color-text-muted); margin-bottom: 2rem; line-height: 1.7;">
                <?php echo e($product['short_desc']); ?>

            </p>
            
            <div style="display: flex; gap: 2rem; flex-wrap: wrap; padding-bottom: 2rem; border-bottom: 1px solid var(--color-border); font-size: 0.9375rem; color: var(--color-text-muted);">
                <div>
                    <strong style="color: var(--color-text-dark);">Version:</strong> <?php echo e($product['version']); ?>

                </div>
                <div>
                    <strong style="color: var(--color-text-dark);">Sales:</strong> <?php echo e($product['sales']); ?>

                </div>
                <div style="color: #F59E0B; font-weight: 700; display: flex; align-items: center; gap: 0.25rem;">
                    <?php echo get_icon('star', 'w-4 h-4'); ?> <?php echo e($product['rating']); ?> Rating
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container" style="max-width: 1000px;">
        <div style="display: grid; grid-template-columns: 1fr; gap: 3.5rem;" class="contact-grid">
            <!-- Left Side Main Details -->
            <div>
                <div class="project-img-wrapper" style="margin-bottom: 2.5rem; max-height: 420px;">
                    <img src="<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: var(--radius-lg);" loading="lazy">
                </div>
                
                <h2 style="font-size: 1.75rem; margin-bottom: 1.25rem;">Key Product Features</h2>
                <div style="display: flex; flex-direction: column; gap: 0.85rem; margin-bottom: 3rem;">
                    <?php foreach ($product['features'] as $feature): ?>
                        <div style="display: flex; align-items: center; gap: 0.75rem; background-color: var(--color-bg-cream); border: 1px solid var(--color-border); padding: 0.85rem 1.15rem; border-radius: var(--radius-md);">
                            <?php echo get_icon('check-circle', 'w-5 h-5 text-primary'); ?>
                            <span style="font-weight: 600; color: var(--color-text-dark);"><?php echo e($feature); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <h2 style="font-size: 1.75rem; margin-bottom: 1.25rem;">Changelog History</h2>
                <div style="background-color: var(--color-bg-cream); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.5rem; font-family: var(--font-code); font-size: 0.875rem; color: var(--color-text-dark); margin-bottom: 3rem;">
                    <?php foreach ($product['changelog'] as $log): ?>
                        <div style="margin-bottom: 0.5rem; padding-bottom: 0.5rem; border-bottom: 1px dashed var(--color-border);">
                            <?php echo e($log); ?>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Right Side Purchase Box -->
            <div>
                <div style="background-color: var(--color-bg-white); border: 2px solid var(--color-primary-border); border-radius: var(--radius-xl); padding: 2rem; box-shadow: var(--shadow-lg); position: sticky; top: 100px;">
                    <div style="font-size: 0.8125rem; font-weight: 700; color: var(--color-primary); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                        Commercial License
                    </div>
                    
                    <div style="display: flex; align-items: baseline; gap: 0.5rem; margin-bottom: 1.5rem;">
                        <span class="product-price" style="font-size: 3rem;"><?php echo e($product['price']); ?></span>
                        <span style="color: var(--color-text-muted); font-size: 0.9rem;">/ one-time payment</span>
                    </div>
                    
                    <ul style="margin-bottom: 2rem; display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.9375rem;">
                        <li style="display: flex; align-items: center; gap: 0.5rem;">
                            <?php echo get_icon('check-circle', 'w-4 h-4 text-primary'); ?> 1 Year Priority Updates & Support
                        </li>
                        <li style="display: flex; align-items: center; gap: 0.5rem;">
                            <?php echo get_icon('check-circle', 'w-4 h-4 text-primary'); ?> Unlimited Site License
                        </li>
                        <li style="display: flex; align-items: center; gap: 0.5rem;">
                            <?php echo get_icon('check-circle', 'w-4 h-4 text-primary'); ?> Clean PHP Source Code & Documentation
                        </li>
                    </ul>
                    
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <a href="contact.php?purchase=<?php echo urlencode($product['name']); ?>" class="btn btn-primary btn-lg" style="width: 100%;">
                            Purchase License Now <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
                        </a>
                        <a href="#" class="btn btn-secondary" style="width: 100%; justify-content: center;" onclick="alert('Live Demo preview mode active!'); return false;">
                            <?php echo get_icon('external-link', 'w-4 h-4'); ?> Launch Live Demo
                        </a>
                    </div>
                    
                    <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--color-border); font-size: 0.8125rem; color: var(--color-text-muted); text-align: center;">
                        🔒 Secure checkout • 14-day Money-back guarantee
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
