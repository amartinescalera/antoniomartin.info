<?php get_header(); ?>
<main id="main" class="wrap content"><h1>Page not found</h1>
    <p>The page you requested could not be found.</p><?php get_search_form(); ?>
        <p><a href="<?php echo esc_url(home_url('/')); ?>">Return home</a>
    </p>
</main>
<?php get_footer(); ?>
