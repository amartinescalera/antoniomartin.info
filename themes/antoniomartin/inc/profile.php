<?php
if (!defined('ABSPATH')) exit;
function am_profile()
{
    static $profile = null;
    if ($profile !== null) return $profile;
    $r = json_decode((string)file_get_contents(__DIR__ . '/resume.en.json'), true);
    $r = is_array($r) ? $r : [];
    $p = ['name' => $r['basics']['name'] ?? get_bloginfo('name'), 'label' => $r['basics']['label'] ?? '', 'summary' => $r['basics']['summary'] ?? '', 'about' => '', 'resume' => $r,
        'work' => array_map(fn($w) => [$w['position'], $w['name'], $w['dateLabel'], implode(' ', $w['highlights'])], $r['work'] ?? []),
        'education' => array_map(fn($e) => [$e['studyType'], $e['institution'], $e['dateLabel']], $r['education'] ?? []), 'internships' => $r['internships'] ?? []];
    return $profile = apply_filters('am_professional_profile', $p);
}
