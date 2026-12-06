<?php
if (!defined('ABSPATH')) exit;
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('custom-header', [
            'width' => 1920, 'height' => 650, 'flex-width' => true,
            'flex-height' => true, 'header-text' => false, 'uploads' => true,
    ]);
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    register_nav_menus(['primary' => __('Primary navigation', 'antoniomartin')]);
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('antoniomartin', get_stylesheet_uri(), [], wp_get_theme()->get('Version') . '-' . filemtime(get_stylesheet_directory() . '/style.css'));
    wp_enqueue_script('am-navigation', get_template_directory_uri() . '/assets/js/navigation.js', [], filemtime(get_template_directory() . '/assets/js/navigation.js'), true);
});
function am_page_url($slug)
{
    $page = get_page_by_path($slug);
    return $page && $page->post_status === 'publish' ? get_permalink($page) : '';
}

function am_blog_url()
{
    $id = (int)get_option('page_for_posts');
    return $id ? get_permalink($id) : get_post_type_archive_link('post');
}

function am_post_card()
{ ?>
    <article <?php post_class('tile'); ?>>
        <?php if (has_post_thumbnail()) : ?><a
            href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large', ['class' => 'post-thumb']); ?></a><?php endif; ?>
        <p class="tag"><?php echo esc_html(get_the_date()); ?></p>
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <?php the_excerpt(); ?>
    </article>
<?php }

require_once get_template_directory() . '/inc/profile.php';
add_action('customize_register', function ($customizer) {
    $customizer->add_section('am_identity', ['title' => 'Professional identity']);
    foreach ([
                     'linkedin' => 'LinkedIn URL',
                     'github' => 'GitHub URL',
                     'x' => 'X URL',
                     'contact_email' => 'Public contact email'
             ] as $key => $label) {
        $customizer->add_setting('am_' . $key, ['default' => '', 'sanitize_callback' => $key === 'contact_email' ? 'sanitize_email' : 'esc_url_raw']);
        $customizer->add_control('am_' . $key, ['section' => 'am_identity', 'label' => $label, 'type' => $key === 'contact_email' ? 'email' : 'url']);
    }
});
function am_social_links()
{
    $icons = [
            'x' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.64 7.584H.47l8.6-9.835L0 1.154h7.594l5.243 6.932 6.064-6.933zm-1.29 19.49h2.039L6.488 3.24H4.3z"/></svg>',
            'linkedin' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M20.45 2H3.55C2.69 2 2 2.68 2 3.52v16.96c0 .84.69 1.52 1.55 1.52h16.9c.86 0 1.55-.68 1.55-1.52V3.52C22 2.68 21.31 2 20.45 2zM8 19H5V9h3v10zM6.5 7.7a1.75 1.75 0 1 1 0-3.5 1.75 1.75 0 0 1 0 3.5zM19 19h-3v-5.3c0-1.3-.5-2-1.5-2-1.2 0-1.8.8-1.8 2V19h-3V9h2.9v1.4c.5-.9 1.5-1.6 3-1.6 2.4 0 3.4 1.5 3.4 4.1V19z"/></svg>',
            'github' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 .75a11.25 11.25 0 0 0-3.56 21.92c.56.1.77-.24.77-.54v-2.1c-3.13.68-3.79-1.33-3.79-1.33-.51-1.3-1.25-1.65-1.25-1.65-1.02-.7.08-.69.08-.69 1.13.08 1.72 1.16 1.72 1.16 1 1.71 2.65 1.22 3.3 .93.1-.73.39-1.23.71-1.51-2.5-.28-5.12-1.25-5.12-5.56 0-1.23.44-2.23 1.16-3.02-.12-.28-.5-1.43.11-2.98 0 0 .95-.3 3.09 1.15a10.7 10.7 0 0 1 5.62 0c2.14-1.45 3.08-1.15 3.08-1.15.62 1.55.23 2.7.12 2.98.72.79 1.15 1.79 1.15 3.02 0 4.32-2.63 5.27-5.14 5.55.4.35.76 1.03.76 2.08v2.88c0 .3.2.65.78.54A11.25 11.25 0 0 0 12 .75z"/></svg>',
            'email' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>',
    ];
    $links = [
            'linkedin' => ['LinkedIn', get_theme_mod('am_linkedin', '')],
            'github' => ['GitHub', get_theme_mod('am_github', '')],
            'x' => ['X', get_theme_mod('am_x', '')],
            'email' => ['Email', ($email = get_theme_mod('am_contact_email', '')) ? 'mailto:' . $email : ''],
    ];
    foreach ($links as $key => [$label, $url]) {
        if (!$url) continue;
        echo '<a class="social-link social-link--' . esc_attr($key) . '" href="' . esc_url($url) . '">' . $icons[$key] . '<span>' . esc_html($label) . '</span></a>';
    }
}

function am_fallback_menu()
{
    echo '<ul class="nav-list">';
    foreach (['Home' => home_url('/'), 'About' => am_page_url('about') ?: home_url('/#about'), 'Blog' => home_url('/#latest-articles'), 'CV' => am_page_url('cv'), 'Contact' => am_page_url('contact') ?: home_url('/#contact')] as $label => $url) {
        if ($url) echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
    }
    echo '</ul>';
}

add_action('wp_head', function () {
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION')) return;
    if (!is_front_page() && !is_page('cv')) return;
    $p = am_profile();
    $description = wp_trim_words($p['summary'], 28, '…');
    $url = is_front_page() ? home_url('/') : get_permalink();
    foreach (['og:title' => wp_get_document_title(), 'og:description' => $description, 'og:url' => $url, 'og:type' => 'website'] as $key => $value) echo '<meta property="' . esc_attr($key) . '" content="' . esc_attr($value) . '">' . "\n";
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    if (is_front_page()) echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@type' => 'Person', 'name' => $p['name'], 'jobTitle' => $p['label'], 'url' => home_url('/')], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . '</script>';
});

require_once get_template_directory() . '/inc/customizer.php';
add_filter('get_the_archive_title_prefix', '__return_empty_string');