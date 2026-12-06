<?php get_header();
$p = am_profile();
$r = $p['resume'] ?? []; ?>
<main id="main" class="section">
    <div class="wrap content am-resume">
        <h1><?php echo esc_html($p['name']); ?></h1>
        <p class="resume-meta"><?php echo esc_html($p['label']); ?></p>
        <p class="am-print">
            <button class="btn" type="button" onclick="window.print()">Print / Save as PDF</button>
            <?php if ($docx_url = esc_url(get_theme_mod('am_cv_docx_url', ''), ['https', 'http'])) : ?>
                <a class="btn" type="button" href="<?php echo $docx_url; ?>">Download DOCX</a>
            <?php endif; ?>
        </p>
        <h2>Professional summary</h2>
        <p><?php echo esc_html($p['summary']); ?></p>
        <?php foreach (['skills' => 'Technical skills', 'projects' => 'Selected AI engineering projects', 'work' => 'Professional experience', 'internships' => 'Early career & internships', 'education' => 'Education & specialisations', 'languages' => 'Languages'] as $key => $title): if (empty($r[$key])) continue; ?>
            <h2><?php echo esc_html($title); ?></h2>
            <?php foreach ($r[$key] as $item): ?>
                <article>
                <?php if (is_string($item)): ?><p><?php echo esc_html($item); ?></p>
                <?php elseif ($key === 'work'): ?><h3><?php echo esc_html($item['position']); ?></h3><p
                        class="resume-meta"><?php echo esc_html($item['name'] . ' · ' . $item['dateLabel']); ?></p>
                    <ul><?php foreach ($item['highlights'] as $v): ?>
                            <li><?php echo esc_html($v); ?></li><?php endforeach; ?></ul>
                <?php elseif ($key === 'education'): ?><h3><?php echo esc_html($item['studyType']); ?></h3><p
                        class="resume-meta"><?php echo esc_html($item['institution'] . ' · ' . $item['dateLabel']); ?></p>
                    <p><?php echo esc_html($item['summary']); ?></p>
                <?php elseif ($key === 'skills'): ?><h3><?php echo esc_html($item['name']); ?></h3>
                    <p><?php echo esc_html(implode(' · ', $item['keywords'])); ?></p>
                <?php elseif ($key === 'projects'): ?><h3><?php echo esc_html($item['name']); ?></h3><p
                        class="resume-meta"><?php echo esc_html($item['type']); ?></p>
                    <p><?php echo esc_html($item['description']); ?></p>
                <?php elseif ($key === 'languages'): ?>
                    <p><?php echo esc_html($item['language'] . ' · ' . $item['fluency']); ?></p><?php endif; ?>
                </article><?php endforeach; endforeach; ?>
    </div>
</main><?php get_footer(); ?>
