<?php
/**
 * Navbar Component - Software Studio Authority Navigation
 * Portfolio Website for Saiful Islam
 */
?>
<header class="navbar">
    <div class="container nav-container">
        <a href="index.php" class="brand-logo">
            Saiful Islam<span class="dot">.</span>
        </a>
        
        <nav class="nav-links" id="navLinks">
            <a href="index.php" class="nav-link <?php echo is_active_page('index.php'); ?>">Home</a>
            <a href="expertise.php" class="nav-link <?php echo is_active_page('expertise.php'); ?>">Expertise</a>
            <a href="services.php" class="nav-link <?php echo is_active_page('services.php'); ?>">Services</a>
            <a href="projects.php" class="nav-link <?php echo is_active_page('projects.php'); ?>">Projects</a>
            <a href="products.php" class="nav-link <?php echo is_active_page('products.php'); ?>">Products</a>
            <a href="about.php" class="nav-link <?php echo is_active_page('about.php'); ?>">About</a>
            <a href="contact.php" class="nav-link <?php echo is_active_page('contact.php'); ?>">Contact</a>
        </nav>
        
        <div style="display: flex; align-items: center; gap: 1rem;">
            <a href="contact.php" class="btn btn-primary btn-sm">
                Start a Project <?php echo get_icon('arrow-right', 'w-4 h-4'); ?>
            </a>
            
            <button class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Toggle Navigation Menu">
                <svg class="w-6 h-6" style="width:24px;height:24px" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>
</header>
