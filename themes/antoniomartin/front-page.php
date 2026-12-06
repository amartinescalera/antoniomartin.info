<?php get_header();
$profile = am_profile(); ?>
<main id="main">
    <?php get_template_part("template-parts/hero"); ?>
    <?php get_template_part("template-parts/about"); ?>
    <section class="section">
        <div class="wrap"><h2>Core expertise</h2>
            <div class="cards">
                <?php foreach (['AI Engineering' => 'LLMs, RAG, embeddings, semantic search and NLP.', 'Software Architecture' => 'Java, microservices, DDD and cloud-native systems.', 'Data Engineering' => 'Spark, Kafka, ETL and distributed data platforms.'] as $title => $description) : ?>
                    <article class="tile"><h3><?php echo esc_html($title); ?></h3>
                    <p><?php echo esc_html($description); ?></p></article><?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="section_last" id="latest-articles">
        <div class="wrap">
            <h2>Latest articles 🇪🇸</h2>
            <div class="cards">
                <?php
                $latest = new WP_Query([
                        'post_type'           => 'post',
                        'posts_per_page'      => 3,
                        'ignore_sticky_posts' => true,
                        'post_status'         => 'publish',
                ]);

                while ($latest->have_posts()):
                    $latest->the_post();
                    am_post_card();
                endwhile;

                wp_reset_postdata();
                ?>
            </div>

            <?php if ($url = am_blog_url()) : ?>
                <p>
                    <a href="<?php echo esc_url($url); ?>">
                        View all articles
                    </a>
                </p>
            <?php endif; ?>
        </div>
    </section>
    <section class="call-to-action ribbon-wrap" id="ribbon"
             style="background-image:url(<?php echo get_template_directory_uri(); ?>/assets/images/ten_jobs.jpg);text-align: center;" role="region"
             aria-label="Ribbon">
        <div class="section-overlay-layer">
            <div class="container">
                <div class="row">
                    <div>
                        <h2 class="white-text strong">
                            “If you just work on stuff that you like and you’re passionate about, you don’t have to have a master plan with how things will play out.”
                        </h2>
                    </div>
                </div>
            </div>
    </section>
    <?php get_template_part("template-parts/contact"); ?>
</main><?php get_footer(); ?>
