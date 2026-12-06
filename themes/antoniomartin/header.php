<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <div class="wrap header-inner">
        <?php if (has_custom_logo()) {
            the_custom_logo();
        } else { ?><a class="brand"
                      href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a><?php } ?>
        <nav aria-label="Primary navigation"><?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-list', 'fallback_cb' => 'am_fallback_menu']); ?></nav>
    </div>
</header>
