<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}
?>
<div class="newsite-trust-columns">
  <?php foreach ([[1, 3], [2, 4]] as $badge_column) : ?>
    <ul class="newsite-trust-badges" role="list">
      <?php foreach ($badge_column as $badge_index) : ?>
        <li><?php echo esc_html(ontario_t('newsite.hero.trust_' . $badge_index, [], '')); ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endforeach; ?>
</div>
