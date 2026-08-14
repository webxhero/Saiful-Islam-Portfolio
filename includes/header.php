<?php
/**
 * Header Component
 * Portfolio Website for Saiful Islam
 */

require_once __DIR__ . '/functions.php';

$title = isset($page_title) ? $page_title . ' | ' . SITE_NAME : SITE_NAME . ' | ' . SITE_TAGLINE;
$description = $page_description ?? 'Saiful Islam is an experienced PHP backend and WordPress developer specializing in custom PHP applications, custom WordPress themes, plugins, WooCommerce and scalable backend systems.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- Primary Meta Tags -->
    <title><?php echo e($title); ?></title>
    <meta name="title" content="<?php echo e($title); ?>">
    <meta name="description" content="<?php echo e($description); ?>">
    <meta name="author" content="<?php echo e(AUTHOR_NAME); ?>">
    <meta name="keywords" content="PHP Developer, WordPress Specialist, Plugin Developer, Theme Developer, Backend Systems, WooCommerce, REST API">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(SITE_URL); ?>">
    <meta property="og:title" content="<?php echo e($title); ?>">
    <meta property="og:description" content="<?php echo e($description); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚡</text></svg>">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/style.css'); ?>">
</head>
<body>
<?php require_once __DIR__ . '/navbar.php'; ?>
