<?php get_header(); ?>
<main id="main" class="wrap section"><h1><?php if (is_search()) {
            echo 'Search: ' . esc_html(get_search_query());
        } elseif (is_archive()) {
            echo wp_kses_post(get_the_archive_title());
        } else {
            echo 'Blog';
        } ?></h1>
    <div class="cards"><?php if (have_posts()): while (have_posts()): the_post();
            am_post_card(); endwhile; else: ?><p>No articles found.</p><?php endif; ?>
    </div><?php the_posts_pagination(); ?></main><?php get_footer(); ?>
