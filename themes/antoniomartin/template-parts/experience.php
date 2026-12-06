<?php $profile=am_profile(); $full=!empty($args['full']); ?>
<section class="section alt" id="experience"><div class="wrap"><h2>Professional journey</h2><div class="timeline">
<?php foreach ($full?$profile['work']:array_slice($profile['work'],0,4) as $job): ?>
<article><p class="tag"><?php echo esc_html($job[2]); ?></p><h3><?php echo esc_html($job[0]); ?></h3><strong><?php echo esc_html($job[1]); ?></strong><p><?php echo esc_html($job[3]); ?></p></article>
<?php endforeach; ?></div>
<?php if ($full): ?><h3>Early career &amp; internships</h3><ul><?php foreach ($profile['internships'] as $item): ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?></ul><?php elseif ($url=am_page_url('about')): ?><a href="<?php echo esc_url($url); ?>">View full career history</a><?php endif; ?></div></section>
