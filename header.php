<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hand-coded WordPress websites with built-in SEO, lead funnels, and workflow automation. One builder, one system, everything connected. Book a free discovery call.">
    <meta property="og:title" content="ENB Webcraft — Custom Websites, SEO & Automation">
    <meta property="og:description" content="Hand-coded WordPress websites with built-in SEO, lead funnels, and workflow automation. One builder, one system, everything connected.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://enbwebcraft.com">
    <meta property="og:image" content="<?php echo enb_get_logo_url(); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <!-- Header -->
    <header class="enb-header" id="top">
        <div class="enb-header-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="enb-logo">
                <img src="<?php echo esc_url(enb_get_logo_url()); ?>" alt="<?php bloginfo('name'); ?>" class="enb-logo-img">
            </a>
            <nav class="enb-nav">
                <ul class="enb-nav-links">
                    <li><a href="#services">Services</a></li>
                    <li><a href="#work">Work</a></li>
                    <li><a href="#process">How It Works</a></li>
                    <li><a href="#about">About</a></li>
                </ul>
            </nav>
            <a href="https://calendar.app.google/39NoczYMnA7PuEYVA" target="_blank" rel="noopener" class="enb-btn enb-btn--primary enb-header-cta">Book a Call</a>
            <button class="enb-mobile-toggle" aria-label="Open navigation menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <!-- Mobile Nav Overlay -->
    <div class="enb-mobile-nav">
        <ul class="enb-mobile-nav-links">
            <li><a href="#services">Services</a></li>
            <li><a href="#work">Work</a></li>
            <li><a href="#process">How It Works</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="https://calendar.app.google/39NoczYMnA7PuEYVA" target="_blank" rel="noopener" class="enb-btn enb-btn--primary">Book a Call</a></li>
        </ul>
    </div>
