<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?> class="notranslate" translate="no">
<head>
  <?php
  $effective_display_mode = function_exists('ontario_effective_display_mode') ? ontario_effective_display_mode() : 'full';
  $hero_preload = function_exists('ontario_theme_asset_uri') ? ontario_theme_asset_uri('assets/images/old-1.webp') : get_template_directory_uri() . '/assets/images/old-1.webp';
  ?>
  <?php echo ontario_render_tracking_code('head_open'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <script>
    // Telegram's in-app iOS browser overlays its address controls over the
    // layout viewport. Mark it before the page renders so mobile CSS can keep
    // the sticky navigation below those controls.
    const isTelegramWebView =
      /(?:Telegram|TgWebView)/i.test(navigator.userAgent)
      || typeof window.TelegramWebviewProxy !== 'undefined'
      || (window.Telegram && typeof window.Telegram.WebApp !== 'undefined');
    const isIOS = /iP(?:ad|hone|od)/.test(navigator.userAgent)
      || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);

    if (isTelegramWebView) {
      document.documentElement.classList.add('is-telegram-webview');
    }
    if (isIOS) {
      document.documentElement.classList.add('is-ios-webkit');
    }
  </script>
  <meta name="google" content="notranslate" />
  <meta name="googlebot" content="notranslate" />
  <meta name="translator" content="no" />
  <meta name="description" content="<?php echo esc_attr(ontario_uses_newsite_design() ? ontario_t('newsite.meta_description', ['brand_name' => ontario_site_brand_name()], 'Request a professional assessment for an online scam or cybercrime case.') : ontario_site_field('meta_description', ontario_t('hero.copy', ['brand_name' => ontario_site_brand_name()], 'Ontario Refunds helps victims of online financial fraud trace digital assets, prepare evidence-based reports, and understand practical next steps.'))); ?>" />
  <?php if (is_front_page() && $effective_display_mode === 'simple') : ?>
    <link rel="preload" as="image" href="<?php echo esc_url($hero_preload); ?>" type="image/webp" />
  <?php endif; ?>
  <?php wp_head(); ?>
</head>
<body <?php body_class('notranslate'); ?> translate="no">
<?php wp_body_open(); ?>
<?php
$brand_name = ontario_site_brand_name();
$logo_url = ontario_site_logo_url();
$phone_href = ontario_site_field('phone_href');
$phone_number = ontario_site_field('phone_number');
$enabled_languages = ontario_enabled_languages();
$current_language = ontario_current_language();
$is_newsite_page = ontario_uses_newsite_design();
$header_host = strtolower((string) (wp_parse_url(home_url('/'), PHP_URL_HOST) ?: ''));
$is_refundassist_site = $header_host === 'refundassist.info' || $header_host === 'www.refundassist.info';
$is_phone_cta_site = in_array($header_host, ['refundassist.info', 'www.refundassist.info', 'primeadvisorycanada.info', 'www.primeadvisorycanada.info'], true)
    || str_contains($header_host, 'ontarioclaims');
$has_local_sections = in_array(ontario_requested_site_path(), ['', 'newsite1', 'newsite2', 'newsite3', 'newsite4'], true);
$section_href = static fn (string $id): string => $has_local_sections ? '#' . $id : home_url('/#' . $id);
$header_cta_href = $has_local_sections
    ? '#' . ontario_primary_form_anchor()
    : home_url('/#' . ontario_primary_form_anchor());
?>
<div class="top-notice">
  <div class="container">
    <?php echo esc_html($is_newsite_page
        ? ontario_t('green.site_notice', [], 'Not A Trading Platform • Free consultation • We do not accept US citizens • Not a government agency')
        : ontario_t('site.notice', [], 'Private case review • Free consultation • We do not accept US citizens • Not a government agency')); ?>
  </div>
</div>

<header class="site-header">
  <div class="container">
    <nav class="nav" id="nav">
      <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(ontario_t('site.brand_home', ['brand_name' => $brand_name], $brand_name . ' home')); ?>">
        <?php if ($logo_url !== '') : ?>
          <img src="<?php echo esc_url($logo_url); ?>" width="300" height="35" fetchpriority="high" decoding="async" alt="<?php echo esc_attr($brand_name); ?>" />
        <?php else : ?>
          <span><?php echo esc_html($brand_name); ?></span>
        <?php endif; ?>
      </a>

      <div class="nav-links" aria-label="<?php echo esc_attr(ontario_t('site.primary_navigation', [], 'Primary navigation')); ?>">
        <a href="<?php echo esc_url($section_href('services')); ?>"><?php echo esc_html(ontario_t('nav.services', [], 'Services')); ?></a>
        <a href="<?php echo esc_url($section_href('scanner')); ?>"><?php echo esc_html(ontario_t('nav.case_review', [], 'Case Review')); ?></a>
        <a href="<?php echo esc_url($section_href('report')); ?>"><?php echo esc_html(ontario_t('nav.report_preview', [], 'Report Preview')); ?></a>
        <a href="<?php echo esc_url($section_href('faq')); ?>"><?php echo esc_html(ontario_t('nav.faq', [], 'FAQ')); ?></a>
      </div>

      <div class="nav-actions">
        <?php if (count($enabled_languages) > 1) : ?>
          <div class="language-switcher" data-language-switcher>
            <button class="language-switcher__button" type="button" aria-expanded="false" aria-controls="ontario-language-menu" aria-label="<?php echo esc_attr(ontario_t('site.language_switcher', [], 'Select website language')); ?>">
              <?php
              foreach ($enabled_languages as $language) :
                  if ($language['code'] !== $current_language) {
                      continue;
                  }
                  ?>
                <span class="language-switcher__flag"><?php echo esc_html((string) $language['flag']); ?></span>
              <?php endforeach; ?>
            </button>
            <div class="language-switcher__menu" id="ontario-language-menu" hidden>
              <?php foreach ($enabled_languages as $language) : ?>
                <a class="language-switcher__item<?php echo $language['code'] === $current_language ? ' is-active' : ''; ?>" href="<?php echo esc_url(ontario_language_switch_url((string) $language['code'])); ?>">
                  <span class="language-switcher__flag"><?php echo esc_html((string) $language['flag']); ?></span>
                  <span><?php echo esc_html((string) $language['native_name']); ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
        <?php if (! $is_phone_cta_site && $phone_href !== '' && $phone_number !== '') : ?>
          <a class="phone" href="tel:<?php echo esc_attr($phone_href); ?>"><?php echo esc_html($phone_number); ?></a>
        <?php endif; ?>
        <?php if ($is_phone_cta_site && $phone_href !== '' && $phone_number !== '') : ?>
        <a class="btn btn-primary phone-cta-pulse" href="tel:<?php echo esc_attr($phone_href); ?>" aria-label="<?php echo esc_attr(ontario_t('phone.call', ['phone' => $phone_number], 'Call {phone}')); ?>">
          <svg aria-hidden="true" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.8a2 2 0 0 1-.45 2.11L8.08 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.57 2.8.69A2 2 0 0 1 22 16.92z"/></svg><span><?php echo esc_html($phone_number); ?></span>
        </a>
        <?php else : ?><a class="btn btn-primary" href="<?php echo esc_url($header_cta_href); ?>" aria-label="<?php echo esc_attr(ontario_t('nav.free_consultation', [], 'Request a Case Review')); ?>">
          <span class="refundassist-header-label"><?php echo esc_html(ontario_t('nav.free_consultation', [], 'Request a Case Review')); ?></span>
          <?php if ($is_refundassist_site) : ?><span class="refundassist-mobile-label"><?php echo esc_html(ontario_t('refundassist.mobile_case_review', [], 'Case Review')); ?></span><?php endif; ?>
        </a>
        <?php endif; ?>
        <button class="mobile-menu-btn" type="button" aria-label="<?php echo esc_attr(ontario_t('site.open_menu', [], 'Open menu')); ?>" aria-expanded="false" id="menuBtn">☰</button>
      </div>
    </nav>
  </div>
</header>
