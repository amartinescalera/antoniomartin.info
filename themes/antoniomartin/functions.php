<?php
if (!defined('ABSPATH')) exit;
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    register_nav_menus(['primary' => __('Primary navigation', 'antoniomartin')]);
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('antoniomartin', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
});
function am_page_url($slug) {
    $page = get_page_by_path($slug);
    return $page && $page->post_status === 'publish' ? get_permalink($page) : '';
}
function am_blog_url() {
    $id = (int) get_option('page_for_posts');
    return $id ? get_permalink($id) : get_post_type_archive_link('post');
}
function am_post_card() { ?>
<article <?php post_class('tile'); ?>>
<?php if (has_post_thumbnail()) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large', ['class'=>'post-thumb']); ?></a><?php endif; ?>
<p class="tag"><?php echo esc_html(get_the_date()); ?></p>
<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
<?php the_excerpt(); ?>
</article>
<?php }

require_once get_template_directory() . '/inc/profile.php';
add_action('customize_register', function($customizer) {
    $customizer->add_section('am_identity', ['title'=>'Professional identity']);
    foreach (['linkedin'=>'LinkedIn URL','github'=>'GitHub URL','contact_email'=>'Public contact email'] as $key=>$label) {
        $customizer->add_setting('am_'.$key, ['default'=>'','sanitize_callback'=>$key==='contact_email'?'sanitize_email':'esc_url_raw']);
        $customizer->add_control('am_'.$key, ['section'=>'am_identity','label'=>$label,'type'=>$key==='contact_email'?'email':'url']);
    }
});
function am_social_links() {
    foreach (['linkedin'=>'LinkedIn','github'=>'GitHub'] as $key=>$label) {
        $url=get_theme_mod('am_'.$key,'');
        if ($url) echo '<a href="'.esc_url($url).'">'.esc_html($label).'</a> ';
    }
    if ($email=get_theme_mod('am_contact_email','')) echo '<a href="'.esc_url('mailto:'.$email).'">Email</a>';
}
function am_fallback_menu() {
    echo '<ul class="nav-list">';
    foreach (['Home'=>home_url('/'),'About'=>am_page_url('about') ?: home_url('/#about'),'Projects'=>home_url('/#projects'),'Blog'=>am_blog_url(),'CV'=>am_page_url('cv'),'Contact'=>am_page_url('contact') ?: home_url('/#contact')] as $label=>$url) {
        if ($url) echo '<li><a href="'.esc_url($url).'">'.esc_html($label).'</a></li>';
    }
    echo '</ul>';
}
