<?php get_header(); $profile=am_profile(); ?>
<main id="main">
<section class="hero"><div class="wrap"><div class="eyebrow">Hello, I'm Antonio Martín</div><h1>Building intelligent, scalable and resilient software systems.</h1><p><strong><?php echo esc_html($profile["label"]); ?></strong></p><p>Combining software architecture, distributed data platforms and applied AI to design intelligent enterprise solutions.</p><div class="actions"><a class="btn" href="#projects">Explore my projects</a><?php if ($url=am_page_url('cv')) : ?><a class="btn secondary" href="<?php echo esc_url($url); ?>">View my CV</a><?php endif; ?></div></div></section>
<?php get_template_part("template-parts/about"); ?>
<section class="section"><div class="wrap"><h2>Core expertise</h2><div class="cards">
<?php foreach (['AI Engineering'=>'LLMs, RAG, embeddings, semantic search and NLP.','Software Architecture'=>'Java, microservices, DDD and cloud-native systems.','Data Engineering'=>'Spark, Kafka, ETL and distributed data platforms.'] as $title=>$description) : ?><article class="tile"><h3><?php echo esc_html($title); ?></h3><p><?php echo esc_html($description); ?></p></article><?php endforeach; ?>
</div></div></section>
<section class="section alt" id="projects"><div class="wrap"><h2>Selected projects</h2><div class="cards"><?php foreach ($profile['resume']['projects'] ?? [] as $project): ?><article class="tile"><span class="tag"><?php echo esc_html($project['type']); ?></span><h3><?php echo esc_html($project['name']); ?></h3><p><?php echo esc_html($project['description']); ?></p></article><?php endforeach; ?></div></div></section>
<?php get_template_part("template-parts/experience"); get_template_part("template-parts/education"); ?>
<?php if (is_page()) : while (have_posts()) : the_post(); if (trim(get_the_content()) !== '') : ?><section class="section"><div class="wrap content"><?php the_content(); ?></div></section><?php endif; endwhile; endif; ?>
<section class="section"><div class="wrap"><h2>Latest articles</h2><div class="cards"><?php $latest=new WP_Query(['post_type'=>'post','posts_per_page'=>3,'ignore_sticky_posts'=>true]); while($latest->have_posts()): $latest->the_post(); am_post_card(); endwhile; wp_reset_postdata(); ?></div><?php if ($url=am_blog_url()) : ?><p><a href="<?php echo esc_url($url); ?>">View all articles</a></p><?php endif; ?></div></section>
<?php get_template_part("template-parts/contact"); ?>
</main><?php get_footer(); ?>
