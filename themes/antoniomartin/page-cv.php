<?php get_header(); $p=am_profile(); $r=$p['resume'] ?? []; ?>
<main id="main" class="section"><div class="wrap content am-resume">
<h1><?php echo esc_html($r['basics']['name'] ?? $p['name']); ?></h1><p><?php echo esc_html($r['basics']['label'] ?? $p['label']); ?></p>
<p class="am-print"><button onclick="window.print()">Print / Save as PDF</button></p>
<h2>Professional summary</h2><p><?php echo esc_html($r['basics']['summary'] ?? $p['summary']); ?></p>
<?php foreach (['skills'=>'Technical skills','projects'=>'Selected AI engineering projects','work'=>'Professional experience','internships'=>'Early career & internships','education'=>'Education & specialisations','languages'=>'Languages'] as $key=>$title): ?><h2><?php echo esc_html($title); ?></h2><?php foreach ($r[$key] ?? [] as $item): ?><article><?php if(is_string($item)): ?><p><?php echo esc_html($item); ?></p><?php else: foreach($item as $field=>$value): if(is_array($value)): ?><ul><?php foreach($value as $v): ?><li><?php echo esc_html($v); ?></li><?php endforeach; ?></ul><?php else: ?><p><?php echo esc_html($value); ?></p><?php endif; endforeach; endif; ?></article><?php endforeach; endforeach; ?>
</div></main><?php get_footer(); ?>
