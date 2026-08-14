<?php
/**
 * Contact Page - Editorial Layout with Secure PHP Form Handler
 * Portfolio Website for Saiful Islam
 */

require_once __DIR__ . '/includes/functions.php';

$page_title = "Contact & Project Inquiries";
$page_description = "Get in touch with Saiful Islam for custom PHP development, WordPress themes, plugin engineering, or API integration projects.";

$errors = [];
$success_message = '';

$preset_project_type = $_GET['service'] ?? ($_GET['project'] ?? ($_GET['purchase'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['website'])) {
        die('Spam detected.');
    }
    
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrf_token)) {
        $errors[] = 'Invalid security token. Please refresh the page and try submitting again.';
    } else {
        $name = sanitize_input($_POST['full_name'] ?? '');
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $company = sanitize_input($_POST['company'] ?? '');
        $project_type = sanitize_input($_POST['project_type'] ?? '');
        $budget = sanitize_input($_POST['budget'] ?? '');
        $details = sanitize_input($_POST['project_details'] ?? '');
        
        if (empty($name)) {
            $errors[] = 'Please enter your full name.';
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }
        
        if (empty($details) || strlen($details) < 10) {
            $errors[] = 'Please provide at least 10 characters describing your project details.';
        }
        
        if (empty($errors)) {
            $success_message = "Thank you, <strong>" . e($name) . "</strong>! Your project inquiry has been received. I will review your requirements and respond within 24 hours.";
        }
    }
}

$token = generate_csrf_token();
require_once __DIR__ . '/includes/header.php';
?>

<section class="section section-cream" style="padding-top: 10rem; padding-bottom: 5rem;">
    <div class="container">
        <div style="max-width: 850px;">
            <div class="editorial-meta">GET IN TOUCH</div>
            <h1 class="display-title">Let's Build Something Great.</h1>
            <p class="section-subtitle-editorial" style="font-size: 1.35rem;">
                Have a custom PHP project, WooCommerce optimization, plugin development requirement, or theme inquiry? Send a message below.
            </p>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Sidebar Info -->
            <div>
                <h2 style="font-size: 2.25rem; margin-bottom: 1.5rem;">Start a Conversation</h2>
                <p style="color: var(--color-text-muted); font-size: 1.1rem; line-height: 1.8; margin-bottom: 3rem;">
                    I am currently available for new custom backend development projects, WordPress plugin engineering, and technical consultations.
                </p>
                
                <div style="display: flex; flex-direction: column; gap: 2rem; margin-bottom: 3.5rem;">
                    <div style="border-left: 2px solid var(--color-primary); padding-left: 1.25rem;">
                        <div style="font-size: 0.8125rem; font-weight: 700; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Direct Email</div>
                        <a href="mailto:<?php echo e(AUTHOR_EMAIL); ?>" style="font-weight: 700; color: var(--color-text-dark); font-size: 1.2rem;">
                            <?php echo e(AUTHOR_EMAIL); ?>

                        </a>
                    </div>
                    
                    <div style="border-left: 2px solid var(--color-primary); padding-left: 1.25rem;">
                        <div style="font-size: 0.8125rem; font-weight: 700; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Location</div>
                        <div style="font-weight: 700; color: var(--color-text-dark); font-size: 1.2rem;">
                            <?php echo e(AUTHOR_LOCATION); ?>

                        </div>
                    </div>
                    
                    <div style="border-left: 2px solid var(--color-primary); padding-left: 1.25rem;">
                        <div style="font-size: 0.8125rem; font-weight: 700; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Response Time</div>
                        <div style="font-weight: 700; color: var(--color-text-dark); font-size: 1.2rem;">
                            Under 24 Hours
                        </div>
                    </div>
                </div>
                
                <h3 style="font-size: 1.1rem; margin-bottom: 1rem;">Social Networks:</h3>
                <div class="footer-socials" style="margin-top: 0;">
                    <a href="https://github.com" target="_blank" class="social-icon-btn" style="background-color: var(--color-bg-cream); color: var(--color-text-dark);" aria-label="GitHub">
                        <?php echo get_icon('github', 'w-5 h-5'); ?>
                    </a>
                    <a href="https://linkedin.com" target="_blank" class="social-icon-btn" style="background-color: var(--color-bg-cream); color: var(--color-text-dark);" aria-label="LinkedIn">
                        <?php echo get_icon('linkedin', 'w-5 h-5'); ?>
                    </a>
                    <a href="https://facebook.com" target="_blank" class="social-icon-btn" style="background-color: var(--color-bg-cream); color: var(--color-text-dark);" aria-label="Facebook">
                        <?php echo get_icon('facebook', 'w-5 h-5'); ?>
                    </a>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="form-editorial">
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success">
                        <?php echo get_icon('check-circle', 'w-5 h-5'); ?>
                        <div><?php echo $success_message; ?></div>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <div>
                            <strong>Please fix the following errors:</strong>
                            <ul style="margin-top: 0.5rem; padding-left: 1.25rem;">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form action="contact.php" method="POST" id="contactForm">
                    <input type="hidden" name="csrf_token" value="<?php echo e($token); ?>">
                    
                    <div class="honeypot-field">
                        <label for="website">Leave this field blank</label>
                        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem;">
                        <div class="form-group">
                            <label for="full_name" class="form-label">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" placeholder="e.g. Alex Chen" required value="<?php echo e($_POST['full_name'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="alex@company.com" required value="<?php echo e($_POST['email'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem;">
                        <div class="form-group">
                            <label for="company" class="form-label">Company / Organization</label>
                            <input type="text" id="company" name="company" class="form-control" placeholder="e.g. Apex Media Ltd." value="<?php echo e($_POST['company'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="project_type" class="form-label">Project Type</label>
                            <select id="project_type" name="project_type" class="form-control">
                                <option value="PHP Development" <?php echo ($preset_project_type == 'PHP Development') ? 'selected' : ''; ?>>PHP Backend Development</option>
                                <option value="WordPress Website" <?php echo ($preset_project_type == 'WordPress Website') ? 'selected' : ''; ?>>WordPress Website Development</option>
                                <option value="Plugin Development" <?php echo ($preset_project_type == 'Plugin Development') ? 'selected' : ''; ?>>Custom Plugin Engineering</option>
                                <option value="Theme Development" <?php echo ($preset_project_type == 'Theme Development') ? 'selected' : ''; ?>>Custom Theme Architecture</option>
                                <option value="WooCommerce" <?php echo ($preset_project_type == 'WooCommerce') ? 'selected' : ''; ?>>WooCommerce Customization</option>
                                <option value="API Integration" <?php echo ($preset_project_type == 'API Integration') ? 'selected' : ''; ?>>API & System Integration</option>
                                <option value="Other">Other Requirement</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="budget" class="form-label">Estimated Budget Range</label>
                        <select id="budget" name="budget" class="form-control">
                            <option value="< $1k">&lt; $1,000 USD</option>
                            <option value="$1k - $3k" selected>$1,000 – $3,000 USD</option>
                            <option value="$3k - $5k">$3,000 – $5,000 USD</option>
                            <option value="$5k - $10k">$5,000 – $10,000 USD</option>
                            <option value="$10k+">$10,000+ USD</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="project_details" class="form-label">Project Details *</label>
                        <textarea id="project_details" name="project_details" rows="5" class="form-control" placeholder="Describe your project goals, technical requirements, timeline, or links..." required><?php echo e($_POST['project_details'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        Send Project Inquiry <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
