<?php
/**
 * Selected Projects & Portfolio Case Studies Page
 * Portfolio Website for Saiful Islam
 */

$page_title = "Selected Projects & Portfolio Case Studies";
$page_description = "Browse real-world case studies of custom PHP backend applications, WooCommerce wholesale portals, SaaS analytics dashboards, and enterprise WordPress themes built by Saiful Islam.";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Refined Hero / Intro Section -->
<section class="section section-cream" style="padding-top: 10rem; padding-bottom: 4.5rem;">
    <div class="container">
        <div style="max-width: 850px;">
            <div class="label-badge">SELECTED WORK</div>
            <h1 class="display-headline">Projects Built to Solve Real Problems</h1>
            <p class="subtitle-editorial" style="font-size: 1.25rem;">
                Browse through real-world case studies showcasing custom backend architectures, high-scale WooCommerce stores, and scalable web applications.
            </p>
        </div>
    </div>
</section>

<!-- Filter Controls & Case Studies List -->
<section class="section section-white">
    <div class="container">
        <!-- Category Filter Tabs -->
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 3.5rem;" id="projectFilters">
            <button class="btn btn-primary btn-sm" data-filter="all">All Work</button>
            <button class="btn btn-secondary btn-sm" data-filter="PHP">PHP Backend</button>
            <button class="btn btn-secondary btn-sm" data-filter="WordPress">WordPress</button>
            <button class="btn btn-secondary btn-sm" data-filter="WooCommerce">WooCommerce</button>
        </div>
        
        <!-- Alternating Projects Case Study List -->
        <div class="projects-case-list">
            <?php 
            $i = 0;
            foreach ($projects as $project): 
                $alternate_class = ($i % 2 !== 0) ? 'alternate' : '';
                $i++;
                $data_categories = implode(' ', $project['tags']);
            ?>
                <div class="project-case-card <?php echo $alternate_class; ?>" data-category="<?php echo e($data_categories); ?>">
                    <div class="product-visual-wrapper">
                        <img src="<?php echo e($project['image']); ?>" alt="<?php echo e($project['title']); ?>" loading="lazy">
                    </div>
                    
                    <div>
                        <span class="product-type-label"><?php echo e($project['category']); ?></span>
                        <h2 style="font-size: 1.65rem; font-weight: 800; color: var(--color-text-dark); margin-bottom: 0.5rem;">
                            <?php echo e($project['title']); ?>

                        </h2>
                        
                        <p style="color: var(--color-text-muted); font-size: 0.9375rem; line-height: 1.65; margin-bottom: 1.25rem;">
                            <?php echo e($project['short_desc']); ?>

                        </p>
                        
                        <!-- Structured Labels Box -->
                        <div class="case-study-meta-box">
                            <div class="case-study-label-item">
                                <div class="case-study-label-title">Challenge</div>
                                <div class="case-study-label-desc"><?php echo e($project['challenge']); ?></div>
                            </div>
                            
                            <div class="case-study-label-item">
                                <div class="case-study-label-title">Solution</div>
                                <div class="case-study-label-desc"><?php echo e($project['solution']); ?></div>
                            </div>
                            
                            <div class="case-study-label-item">
                                <div class="case-study-label-title">Role</div>
                                <div class="case-study-label-desc"><?php echo e($project['role']); ?></div>
                            </div>
                            
                            <div class="case-study-label-item">
                                <div class="case-study-label-title">Stack</div>
                                <div class="case-study-label-desc" style="font-family: var(--font-code); color: var(--color-primary); font-weight: 700;">
                                    <?php echo e($project['stack']); ?>

                                </div>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <a href="project-details.php?id=<?php echo e($project['id']); ?>" class="btn btn-primary">
                                View Case Study <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
                            </a>
                            <?php if (!empty($project['live_url']) && $project['live_url'] !== '#'): ?>
                                <a href="<?php echo e($project['live_url']); ?>" target="_blank" rel="noopener" class="btn btn-secondary">
                                    Live Preview ↗
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Bottom CTA Banner -->
<section class="section section-indigo-cta text-center">
    <div class="container" style="max-width: 800px;">
        <h2 style="font-size: 2.75rem; margin-bottom: 1rem; color: var(--color-text-dark);">
            Have a similar project in mind?
        </h2>
        <p style="font-size: 1.15rem; color: var(--color-text-muted); margin-bottom: 2.25rem;">
            Let's build something powerful, reliable and scalable together.
        </p>
        <a href="contact.php" class="btn btn-primary btn-lg">
            Start a Project <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
