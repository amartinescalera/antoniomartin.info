<?php get_header(); ?>
<main id="main" class="wrap content"><?php while (have_posts()): the_post(); ?>
        <article <?php post_class(); ?>><p class="tag"><?php echo esc_html(get_the_date()); ?></p>
        <h1><?php the_title(); ?></h1><?php if (has_post_thumbnail()) the_post_thumbnail('large');
        the_content();
        wp_link_pages(); ?></article><?php the_post_navigation();
        if (comments_open() || get_comments_number()) comments_template(); endwhile; ?></main><?php get_footer(); ?>
