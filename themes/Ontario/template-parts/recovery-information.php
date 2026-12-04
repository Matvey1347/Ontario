<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$brand = ontario_t('recovery.brand_name');
$language = ontario_current_language();
$theme_uri = wp_make_link_relative(content_url('themes/Ontario'));
?>
<!doctype html>
<html lang="<?php echo esc_attr($language); ?>">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo esc_html($brand); ?></title>
  <link rel="stylesheet" href="<?php echo esc_url($theme_uri . '/assets/css/styles.css'); ?>">
  <link rel="stylesheet" href="<?php echo esc_url($theme_uri . '/assets/css/newsite.css'); ?>">
  <link rel="canonical" href="<?php echo esc_url('https://' . ONTARIO_RECOVERY_PRIMARY_DOMAIN . '/'); ?>">
  <style>
    .newsite-hero .recovery-languages {display:flex;flex-flow:row wrap;gap:.5rem;margin:0 0 2rem}
    .newsite-hero .recovery-languages a {padding:.45rem .8rem;min-height:44px}
    .newsite-hero .recovery-languages a[aria-current] {border-color:#52dfff}
    #recovery-title {overflow-wrap:anywhere}
  </style>
</head>
<body class="ontario-newsite">
  <main class="newsite-page">
    <section class="newsite-hero" aria-labelledby="recovery-title">
      <div class="container newsite-hero__intro">
        <nav class="newsite-actions recovery-languages" aria-label="<?php echo esc_attr(ontario_t('site.language_switcher')); ?>">
          <?php foreach (ontario_enabled_languages() as $option) : ?>
            <a class="btn btn-secondary" href="<?php echo esc_url(ontario_language_switch_url($option['code'])); ?>"
               lang="<?php echo esc_attr($option['code']); ?>"<?php echo $option['code'] === $language ? ' aria-current="true"' : ''; ?>>
              <?php echo esc_html($option['native_name']); ?>
            </a>
          <?php endforeach; ?>
        </nav>
        <h1 id="recovery-title"><?php echo esc_html($brand); ?></h1>
        <p class="newsite-hero__lead"><?php echo esc_html(ontario_t('recovery.intake_paused')); ?></p>
      </div>
    </section>
    <section class="newsite-section newsite-section--soft" aria-labelledby="recovery-steps">
      <div class="container">
        <div class="newsite-heading">
          <h2 id="recovery-steps"><?php echo esc_html(ontario_t('newsite.after.title')); ?></h2>
          <ul>
            <?php for ($step = 1; $step <= 4; $step++) : ?>
              <li><?php echo esc_html(ontario_t('newsite.after.step_' . $step)); ?></li>
            <?php endfor; ?>
          </ul>
        </div>
        <div class="newsite-heading">
          <h2><?php echo esc_html(ontario_t('warning.title')); ?></h2>
          <p><?php echo esc_html(ontario_t('newsite.safety.copy')); ?></p>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
