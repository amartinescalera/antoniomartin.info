<?php
/**
 * Plugin Name: AM Professional Profile
 * Version: 1.0.0
 * Requires PHP: 8.3
 */
if (!defined('ABSPATH')) exit;
function ampp_valid($r)
{
    if (!is_array($r) || !is_array($r['basics'] ?? null)) return false;
    foreach (['name', 'label', 'summary'] as $k) if (!is_string($r['basics'][$k] ?? null)) return false;
    foreach (['work' => ['name', 'position', 'dateLabel', 'highlights'], 'education' => ['institution', 'studyType', 'dateLabel', 'summary'], 'skills' => ['name', 'keywords'], 'projects' => ['name', 'type', 'description'], 'languages' => ['language', 'fluency']] as $section => $keys) {
        if (!is_array($r[$section] ?? null)) return false;
        foreach ($r[$section] as $row) {
            if (!is_array($row)) return false;
            foreach ($keys as $k) {
                $v = $row[$k] ?? null;
                if (in_array($k, ['highlights', 'keywords'], true)) {
                    if (!is_array($v) || count(array_filter($v, 'is_string')) !== count($v)) return false;
                } elseif (!is_string($v)) return false;
            }
        }
    }
    return is_array($r['internships'] ?? null) && count(array_filter($r['internships'], 'is_string')) === count($r['internships']);
}

function ampp_sync()
{
    $url = get_option('ampp_url', '');
    if (!preg_match('~^https://raw\.githubusercontent\.com/[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+/data/resume\.en\.json$~D', $url)) return 'Configure a valid GitHub raw URL.';
    $res = wp_safe_remote_get($url, ['timeout' => 15, 'redirection' => 0, 'limit_response_size' => 524288]);
    if (is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200) return 'Download failed; previous data retained.';
    $r = json_decode(wp_remote_retrieve_body($res), true);
    if (!ampp_valid($r)) return 'Invalid profile; previous data retained.';
    update_option('ampp_resume', $r, false);
    update_option('ampp_updated', time(), false);
    return 'Synchronised successfully.';
}

add_action('ampp_hourly', function () {
    update_option('ampp_status', ampp_sync(), false);
});
register_activation_hook(__FILE__, function () {
    if (!wp_next_scheduled('ampp_hourly')) wp_schedule_event(time() + 60, 'hourly', 'ampp_hourly');
});
register_deactivation_hook(__FILE__, function () {
    wp_clear_scheduled_hook('ampp_hourly');
});
add_action('admin_menu', function () {
    add_options_page('Professional Profile', 'Professional Profile', 'manage_options', 'ampp', 'ampp_admin');
});
function ampp_admin()
{
    if (!current_user_can('manage_options')) return;
    if (isset($_POST['ampp_save'])) {
        check_admin_referer('ampp_save');
        update_option('ampp_url', esc_url_raw(wp_unslash($_POST['url'] ?? '')), false);
        update_option('ampp_status', ampp_sync(), false);
    }
    echo '<div class="wrap"><h1>Professional Profile</h1><form method="post">';
    wp_nonce_field('ampp_save');
    echo '<p><label>GitHub raw JSON URL <input class="large-text" name="url" type="url" value="' . esc_attr(get_option('ampp_url', '')) . '"></label></p>';
    submit_button('Save and synchronise', 'primary', 'ampp_save');
    echo '</form><p>' . esc_html(get_option('ampp_status', 'Not synchronised')) . '</p><p>Last successful sync: ' . esc_html(get_option('ampp_updated') ? wp_date('Y-m-d H:i:s', get_option('ampp_updated')) : 'Never') . '</p></div>';
}

add_filter('am_professional_profile', function ($p) {
    $r = get_option('ampp_resume');
    if (!ampp_valid($r)) return $p;
    $p['name'] = $r['basics']['name'];
    $p['label'] = $r['basics']['label'];
    $p['summary'] = $r['basics']['summary'];
    $p['work'] = array_map(fn($w) => [$w['position'], $w['name'], $w['dateLabel'], implode(' ', $w['highlights'])], $r['work']);
    $p['education'] = array_map(fn($e) => [$e['studyType'], $e['institution'], $e['dateLabel']], $r['education']);
    $p['internships'] = $r['internships'];
    $p['resume'] = $r;
    return $p;
});
