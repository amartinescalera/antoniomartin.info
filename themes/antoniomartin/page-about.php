<?php get_header(); ?>
<main id="main"><?php get_template_part('template-parts/about');
    get_template_part('template-parts/experience', null, ['full' => true]);
    get_template_part('template-parts/education');
    while (have_posts()): the_post();
        if (trim(get_the_content()) !== ''): ?>
            <div class="wrap content"><?php the_content(); ?></div><?php endif; endwhile; ?>
</main><?php get_footer(); ?>
