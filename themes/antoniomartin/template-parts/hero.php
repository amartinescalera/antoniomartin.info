<?php
if (!defined('ABSPATH')) exit;
    $image = get_header_image();
    $tagline = get_bloginfo('description');
    $height = max(300, min(700, (int)get_theme_mod('am_header_height', 450)));
    $overlay = max(0, min(90, (int)get_theme_mod('am_header_overlay', 25))) / 100;
    $tagline_opacity = max(0, min(100, (int)get_theme_mod('am_header_tagline_opacity', 65))) / 100;
    $radius = max(0, min(15, (int)get_theme_mod('am_header_tag_radius', 6)));
    $tags = get_theme_mod('am_header_show_tags', true) ? get_tags(['hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC']) : [];
    if (is_wp_error($tags)) $tags = [];
    $colors = ['#1d4ed8', '#6d28d9', '#047857', '#be185d', '#4338ca', '#c2410c', '#0369a1', '#b91c1c', '#0f766e', '#854d0e', '#475569', '#a21caf'];
    $style = "--am-header-height:{$height}px;--am-header-overlay:{$overlay};--am-tagline-opacity:{$tagline_opacity};--am-tag-radius:{$radius}px";
?>
<section class="am-home-hero" style="<?php echo esc_attr($style); ?>">
    <?php if ($image) : ?>
        <img class="am-hero-image" src="<?php echo esc_url($image); ?>" alt="" fetchpriority="high"  decoding="async">
    <?php endif; ?>
    <div class="wrap am-hero-grid<?php echo empty($tags) ? ' am-hero-no-tags' : ''; ?>">
        <div class="am-hero-identity">
            <h1><?php bloginfo('name'); ?></h1>
            <?php if ($tagline !== '') : ?>
                <p class="am-hero-tagline"><?php echo esc_html($tagline); ?></p>
            <?php endif; ?>
            <div class="actions">
                <?php if ($github_url = esc_url(get_theme_mod('am_github', ''))) : ?>
                    <a class="btn" href="<?php echo $github_url; ?>">
                        Explore my projects
                    </a>
                <?php endif; ?>
                <?php if ($url = am_page_url('cv')) : ?>
                    <a class="btn secondary"  href="<?php echo esc_url($url); ?>">View my CV</a>
                <?php endif; ?>
            </div>
        </div>
        <?php if (!empty($tags)) : ?>
            <nav class="am-hero-tags" aria-label="<?php esc_attr_e('Blog tags', 'antoniomartin'); ?>">
                <ul>
                    <?php foreach ($tags as $tag) : $url = get_tag_link($tag->term_id);
                        if (is_wp_error($url)) continue; ?>
                        <li><a href="<?php echo esc_url($url); ?>"
                               style="--am-tag-color:<?php echo esc_attr($colors[$tag->term_id % count($colors)]); ?>"><?php echo esc_html($tag->name); ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</section>
