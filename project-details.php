<?php
/**
 * Dynamic Project Details Case Study - Editorial Layout
 * Portfolio Website for Saiful Islam
 */

require_once __DIR__ . '/includes/functions.php';

$project_id = $_GET['id'] ?? 'custom-woocommerce-b2b';
$project = get_project_by_id($project_id);

if (!$project) {
    $project = $projects[0];
}

$page_title = $project['title'];
$page_description = $project['short_desc'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="section section-cream" style="padding-top: 10rem; padding-bottom: 5rem;">
    <div class="container">
        <div style="max-width: 900px;">
            <a href="projects.php" style="display: inline-flex; align-items: center; gap: 0.5rem; color: var(--color-primary); font-weight: 600; margin-bottom: 1.5rem;">
                ← Back to All Case Studies
            </a>
            
            <div class="editorial-meta"><?php echo e($project['category']); ?></div>
            <h1 class="display-title" style="font-size: 3.25rem; margin-bottom: 1.5rem;"><?php echo e($project['title']); ?></h1>
            
            <div style="display: flex; gap: 2.5rem; flex-wrap: wrap; padding-bottom: 2rem; border-bottom: 1px solid var(--color-border); font-size: 0.9375rem; color: var(--color-text-muted);">
                <div>
                    <strong style="color: var(--color-text-dark);">Client:</strong> <?php echo e($project['client']); ?>

                </div>
                <div>
                    <strong style="color: var(--color-text-dark);">Year:</strong> <?php echo e($project['date']); ?>

                </div>
                <div>
                    <strong style="color: var(--color-text-dark);">Role:</strong> Lead PHP Backend Developer
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container" style="max-width: 950px;">
        <div class="project-visual-box" style="margin-bottom: 4rem;">
            <img src="<?php echo e($project['image']); ?>" alt="<?php echo e($project['title']); ?>" style="width: 100%; height: auto;" loading="lazy">
        </div>
        
        <!-- Problem & Solution Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; margin-bottom: 4.5rem;">
            <div style="border-left: 3px solid #EF4444; padding-left: 1.5rem;">
                <h2 style="font-size: 1.35rem; color: var(--color-text-dark); margin-bottom: 1rem;">The Challenge</h2>
                <p style="color: var(--color-text-muted); font-size: 1.05rem; line-height: 1.8;">
                    <?php echo e($project['problem']); ?>

                </p>
            </div>
            
            <div style="border-left: 3px solid #10B981; padding-left: 1.5rem;">
                <h2 style="font-size: 1.35rem; color: var(--color-text-dark); margin-bottom: 1rem;">The Engineering Solution</h2>
                <p style="color: var(--color-text-muted); font-size: 1.05rem; line-height: 1.8;">
                    <?php echo e($project['solution']); ?>

                </p>
            </div>
        </div>
        
        <!-- Engineering Approach -->
        <div style="margin-bottom: 4.5rem;">
            <div class="editorial-meta">ARCHITECTURE</div>
            <h2 style="font-size: 2.25rem; margin-bottom: 1.5rem;">Development Approach</h2>
            <p style="font-size: 1.1rem; color: var(--color-text-muted); line-height: 1.85; margin-bottom: 2rem;">
                <?php echo e($project['approach']); ?>

            </p>
            
            <div class="ide-card" style="margin-bottom: 2rem;">
                <div class="ide-header">
                    <div class="ide-dots">
                        <span class="ide-dot dot-red"></span>
                        <span class="ide-dot dot-yellow"></span>
                        <span class="ide-dot dot-green"></span>
                    </div>
                    <div class="ide-filename">ArchitectureHandler.php</div>
                    <div>
                        <button class="copy-code-btn btn btn-sm btn-secondary" data-target="projectCodeSample" style="padding: 0.25rem 0.65rem; font-size: 0.75rem; color: #FFFFFF !important; border-color: #334155;">Copy</button>
                    </div>
                </div>
                <div class="ide-body" id="projectCodeSample">
<pre><span class="code-keyword">namespace</span> Saiful\Projects;

<span class="code-keyword">class</span> <span class="code-class"><?php echo str_replace(' ', '', ucwords($project['title'])); ?>Handler</span>
{
    <span class="code-keyword">public function</span> <span class="code-function">processDataPipeline</span>(<span class="code-array">array</span> $payload): <span class="code-array">bool</span>
    {
        <span class="code-comment">// High-performance prepared query execution</span>
        $sanitized = <span class="code-function">array_map</span>(<span class="code-string">'sanitize_text_field'</span>, $payload);
        <span class="code-keyword">return</span> <span class="code-keyword">true</span>;
    }
}</pre>
                </div>
            </div>
        </div>
        
        <!-- Key Features List -->
        <div style="margin-bottom: 4.5rem;">
            <div class="editorial-meta">FEATURES</div>
            <h2 style="font-size: 2.25rem; margin-bottom: 1.75rem;">Key Technical Features</h2>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach ($project['features'] as $feature): ?>
                    <div style="display: flex; align-items: center; gap: 1rem; border-bottom: 1px solid var(--color-border); padding-bottom: 1rem;">
                        <span style="color: var(--color-primary); font-weight: 800; font-size: 1.1rem;">✓</span>
                        <span style="font-weight: 600; font-size: 1.05rem; color: var(--color-text-dark);"><?php echo e($feature); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Impact Metrics -->
        <div style="background-color: var(--color-bg-cream); border-top: 2px solid var(--color-primary); padding: 3rem; margin-bottom: 4.5rem;">
            <div class="editorial-meta">RESULTS & IMPACT</div>
            <h2 style="font-size: 2rem; color: var(--color-text-dark); margin-bottom: 2rem;">Measurable Outcomes</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem;">
                <?php foreach ($project['metrics'] as $metric): ?>
                    <div style="font-size: 1.15rem; font-weight: 700; color: var(--color-text-dark); border-left: 2px solid var(--color-text-dark); padding-left: 1rem;">
                        <?php echo e($metric); ?>

                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- CTA -->
        <div class="text-center" style="padding-top: 2rem;">
            <h3 style="font-size: 2rem; margin-bottom: 1rem;">Have a Similar Project Requirement?</h3>
            <p style="color: var(--color-text-muted); font-size: 1.1rem; margin-bottom: 2rem;">
                Let's discuss how we can build a scalable, reliable PHP solution for your business.
            </p>
            <a href="contact.php?project=<?php echo urlencode($project['title']); ?>" class="btn btn-primary btn-lg">
                Discuss Your Project <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
