<?php
if (!defined('ABSPATH')) exit;
function am_header_number($value, $setting)
{
    $control = $setting->manager->get_control($setting->id);
    $min = (int)$control->input_attrs['min'];
    $max = (int)$control->input_attrs['max'];
    return max($min, min($max, (int)$value));
}

add_action('customize_register', function ($customizer) {
    $customizer->add_section('am_header_settings', [
        'title' => __('Header Settings', 'antoniomartin'),
        'priority' => 61,
    ]);
    $ranges = [
        'height' => ['Header height (px)', 450, 300, 700, 25],
        'overlay' => ['Image overlay opacity (%)', 25, 0, 90, 5],
        'tagline_opacity' => ['Tagline background opacity (%)', 65, 0, 100, 5],
        'tag_radius' => ['Tag border radius (px)', 6, 0, 15, 1],
    ];
    foreach ($ranges as $key => [$label, $default, $min, $max, $step]) {
        $id = 'am_header_' . $key;
        $customizer->add_setting($id, ['default' => $default, 'sanitize_callback' => 'am_header_number']);
        $customizer->add_control($id, [
            'section' => 'am_header_settings', 'label' => $label, 'type' => 'range',
            'input_attrs' => ['min' => $min, 'max' => $max, 'step' => $step],
        ]);
    }
    $customizer->add_setting('am_header_show_tags', [
        'default' => true, 'sanitize_callback' => function ($value) {
            return (bool)$value;
        },
    ]);
    $customizer->add_control('am_header_show_tags', [
        'section' => 'am_header_settings', 'label' => __('Show all WordPress tags', 'antoniomartin'), 'type' => 'checkbox',
    ]);
});

add_action('customize_register', function ($customizer) {
    $customizer->add_section('am_contact_section', [
        'title' => __('Contact Section', 'antoniomartin'),
        'priority' => 62,
    ]);
    $customizer->add_setting('am_contact_title', [
        'default' => 'Let’s connect',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $customizer->add_control('am_contact_title', [
        'section' => 'am_contact_section',
        'label' => __('Section title', 'antoniomartin'),
        'type' => 'text',
    ]);
    $customizer->add_setting('am_contact_description', [
        'default' => 'Interested in software architecture, applied AI or data engineering? Connect with me through my professional channels.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $customizer->add_control('am_contact_description', [
        'section' => 'am_contact_section',
        'label' => __('Section description', 'antoniomartin'),
        'type' => 'textarea',
    ]);
});

add_action('customize_register', function ($customizer) {
    $customizer->add_section('am_cv_settings', [
        'title' => __('CV Settings', 'antoniomartin'),
        'priority' => 63,
    ]);
    $customizer->add_setting('am_cv_docx_url', [
        'default' => '',
        'sanitize_callback' => function ($value) {
            return esc_url_raw($value, ['https', 'http']);
        },
    ]);
    $customizer->add_control('am_cv_docx_url', [
        'section' => 'am_cv_settings',
        'label' => __('DOCX download URL', 'antoniomartin'),
        'type' => 'url',
    ]);
});
