<?php
declare(strict_types=1);
if (! defined('ABSPATH')) { exit; }
$brand_name = ontario_site_brand_name();
$address = function_exists('ontario_site_field') ? ontario_site_field('address') : '';
$t = static fn (string $key, string $fallback): string => ontario_t($key, ['brand_name' => $brand_name], $fallback);
$dynamic_headline = function_exists('ontario_dynamic_headline') ? ontario_dynamic_headline() : '';
$current_host = strtolower((string) (wp_parse_url(home_url('/'), PHP_URL_HOST) ?: ''));
$is_refundassist_site = $current_host === 'refundassist.info' || $current_host === 'www.refundassist.info';
$is_torontorefund_site = $current_host === 'torontorefund.com' || $current_host === 'www.torontorefund.com';
$is_requested_site = in_array($current_host, ['refundassist.info', 'www.refundassist.info', 'primeadvisorycanada.info', 'www.primeadvisorycanada.info'], true)
    || str_contains($current_host, 'ontarioclaims');
$uses_homepage_content = ontario_newsite_palette() === 'greenlight' || ontario_is_classic_preview();
$light_full_name = $uses_homepage_content ? ontario_t('form.light_full_name', [], 'Full Name') : null;
$light_phone = $uses_homepage_content ? ontario_t('form.light_phone', [], 'Phone Number') : null;
$light_email = $uses_homepage_content ? ontario_t('form.light_email', [], 'Email Address') : null;
$contact_phone = ontario_site_field('phone_number');
$contact_phone_href = ontario_site_field('phone_href');
$hero_copy = $is_torontorefund_site
    ? ontario_t_site_override_or('newsite.hero.copy', 'torontorefund.newsite.hero.copy', ['brand_name' => $brand_name], 'We review transaction paths, wallet activity, and the records available to you, then prepare clear findings that help explain practical next steps.')
    : $t('newsite.hero.copy', 'Lost money to an online scam, fraudulent investment platform, or cryptocurrency fraud? {brand_name} helps you review your case, trace transactions, organize evidence, and understand possible next steps.');
get_header();
?>
<main id="top" class="newsite-page<?php echo $is_torontorefund_site ? ' torontorefund-newsite' : ''; ?>">
  <section class="newsite-hero" aria-labelledby="newsite-title"><div class="container newsite-hero__grid"><div class="newsite-hero__intro">
    <p class="newsite-kicker"><?php echo esc_html($is_torontorefund_site ? ontario_t('torontorefund.newsite.hero.kicker', [], 'Blockchain tracing and forensic casework') : ontario_t('hero.badge', [], 'Private blockchain intelligence for fraud victims')); ?></p>
    <h1 id="newsite-title"><?php echo esc_html($dynamic_headline !== '' ? $dynamic_headline : ($is_torontorefund_site ? ontario_t('torontorefund.newsite.hero.title', [], 'Follow the evidence. Understand the next step.') : $t('newsite.hero.title', 'Report an Online Scam and Review Your Options'))); ?></h1>
    <h2 class="newsite-hero__supporting"><?php echo esc_html($is_torontorefund_site ? ontario_t('torontorefund.newsite.hero.supporting', [], 'Independent analysis for online fraud and digital asset cases') : $t('newsite.hero.supporting', 'Professional Assistance for Victims of Online Financial Fraud')); ?></h2>
    <p class="newsite-hero__lead"><?php echo esc_html($hero_copy); ?></p>
    <?php if (! $is_torontorefund_site) : ?><ul class="newsite-benefits newsite-hero-benefits" aria-label="<?php echo esc_attr(ontario_t('site.trust_signals', [], 'Trust signals')); ?>"><?php for ($benefit_index = 1; $benefit_index <= 3; $benefit_index++) : ?><li><?php echo esc_html(ontario_t('newsite.hero.benefit_' . $benefit_index, [], '')); ?></li><?php endfor; ?></ul><?php endif; ?>
    <div class="newsite-actions"><a class="btn btn-primary" href="#newsiteQuickForm"><?php echo esc_html($is_torontorefund_site ? ontario_t('torontorefund.newsite.hero.cta', [], 'Request a case review') : ($is_requested_site ? ontario_t('hero.request_free_case_review', [], 'Request Free Case Review') : ontario_t('hero.cta_primary', [], 'Get A Free Consultation'))); ?></a><a class="btn btn-secondary" href="#report"><?php echo esc_html(ontario_t('hero.cta_secondary', [], 'View Report Preview')); ?></a></div>
    <?php if ($is_torontorefund_site) : ?>
      <div class="torontorefund-trace-card" aria-label="<?php echo esc_attr(ontario_t('report.header_title', [], 'Sample Tracing Report')); ?>">
        <div class="torontorefund-trace-card__heading"><span><?php echo esc_html(ontario_t('report.source_tx', [], 'Source TX')); ?></span><span><?php echo esc_html(ontario_t('report.header_preview', [], 'Preview')); ?></span></div>
        <code>0x49d7...a81c9f7b2e</code>
        <div class="torontorefund-trace-card__route" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
        <p><?php echo esc_html(ontario_t('report.value_path', [], 'Victim wallet → intermediary wallets → mixer exposure → exchange deposit cluster')); ?></p>
      </div>
    <?php endif; ?>
  </div><div class="newsite-hero__conversion">
    <form class="newsite-hero-form" id="newsiteQuickForm" data-quick-form novalidate>
      <input type="hidden" name="formType" value="quickForm" />
      <input type="hidden" name="zc_gad" value="" />
      <input type="hidden" name="utm_source" value="" />
      <input type="hidden" name="utm_medium" value="" />
      <input type="hidden" name="utm_campaign" value="" />
      <input type="hidden" name="utm_term" value="" />
      <input type="hidden" name="utm_content" value="" />
      <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true" />
      <div class="newsite-hero-form__heading"><strong><?php echo esc_html($is_refundassist_site ? ontario_t('refundassist.form_title', [], 'Get a free consultation') : ($is_torontorefund_site ? ontario_t('torontorefund.newsite.form_title', [], 'Request a Case Review') : ontario_t('hero.form_title', [], 'Request a Case Review'))); ?></strong><span><?php echo esc_html($is_torontorefund_site ? ontario_t('torontorefund.newsite.form_copy', [], 'Share the timeline and records you have. We will explain what can be assessed.') : ontario_t('hero.form_copy', [], 'Tell us what happened for a free initial review.')); ?></span></div>
      <div class="field"><label for="newsiteQuickName"><?php echo esc_html($light_full_name ?? ontario_t('form.quick_name', [], 'Name')); ?></label><input id="newsiteQuickName" name="name" type="text" autocomplete="name" placeholder="<?php echo esc_attr($light_full_name ?? ontario_t('form.quick_name_placeholder', [], 'Enter first name')); ?>" required /></div>
      <div class="field"><label for="newsiteQuickPhone"><?php echo esc_html($light_phone ?? ontario_t('form.phone', [], 'Phone number')); ?></label><div class="phone-input"><span class="phone-prefix" aria-hidden="true"><span class="phone-flag">🇨🇦</span> +1</span><div class="phone-number-input"><input id="newsiteQuickPhone" name="phone" type="tel" inputmode="numeric" autocomplete="tel" placeholder="<?php echo esc_attr($light_phone ?? ontario_t('form.phone_placeholder_ca', [], '(647) 478-0877')); ?>" maxlength="14" required data-phone-mode="canada" /></div></div></div>
      <div class="field"><label for="newsiteQuickEmail"><?php echo esc_html($light_email ?? ontario_t('form.email', [], 'Email address')); ?></label><input id="newsiteQuickEmail" name="email" type="email" autocomplete="email" placeholder="<?php echo esc_attr($light_email ?? ontario_t('form.quick_email_placeholder', [], 'Enter your email')); ?>" required /></div>
      <div class="field"><label for="newsiteQuickMessage"><?php echo esc_html(ontario_t('form.quick_message', [], 'Message')); ?></label><textarea id="newsiteQuickMessage" name="message" rows="3" placeholder="<?php echo esc_attr(ontario_t('form.quick_message_placeholder', [], 'Briefly describe what happened (amount, dates, platform or wallets)')); ?>" required></textarea></div>
      <?php $contact_consent = ontario_form_contact_consent(); ?>
      <label class="checkbox-field" for="newsiteLossConfirm"><input id="newsiteLossConfirm" name="lossConfirm" type="checkbox" required data-label="<?php echo esc_attr(wp_strip_all_tags($contact_consent)); ?>" /><span><?php echo $contact_consent; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></label>
      <button class="btn btn-primary" type="submit"><?php echo esc_html($is_requested_site ? ontario_t('hero.request_free_case_review', [], 'Request Free Case Review') : ontario_t('hero.form_submit', [], 'Get A Free Consultation')); ?></button>
      <?php if ($is_requested_site && $contact_phone !== '' && $contact_phone_href !== '') : ?><p class="newsite-call-prompt"><?php echo esc_html(ontario_t('phone.tap_to_call_prefix', [], 'or tap to call')); ?> <a href="tel:<?php echo esc_attr($contact_phone_href); ?>"><?php echo esc_html($contact_phone); ?></a></p><?php endif; ?>
    </form>
    <?php if (! $is_torontorefund_site) : ?><div class="newsite-proof-under-form"><ul class="newsite-trust-badges"><?php for ($trust_badge_index = 1; $trust_badge_index <= 4; $trust_badge_index++) : ?><li><?php echo esc_html(ontario_t('newsite.hero.trust_' . $trust_badge_index, [], '')); ?></li><?php endfor; ?></ul></div><?php endif; ?>
  </div>
  <?php if (! $is_torontorefund_site) : ?>
    <section class="newsite-hero-testimonials testimonial-carousel" data-testimonial-carousel aria-label="<?php echo esc_attr(ontario_t('testimonials.aria_label', [], 'Client testimonials')); ?>">
      <div class="testimonial-carousel__viewport"><div class="testimonial-carousel__track" data-testimonial-track><?php for ($testimonial_index = 1; $testimonial_index <= 5; $testimonial_index++) : ?><article class="testimonial-carousel__slide<?php echo $testimonial_index === 1 ? ' is-active' : ''; ?>" data-testimonial-slide aria-hidden="<?php echo $testimonial_index === 1 ? 'false' : 'true'; ?>"><blockquote><p><?php echo esc_html(ontario_t('testimonials.quote_open', [], '“')); ?><?php echo esc_html(ontario_t('testimonials.quote_' . $testimonial_index, [], '')); ?><?php echo esc_html(ontario_t('testimonials.quote_close', [], '”')); ?></p><div class="testimonial-carousel__rating" aria-label="<?php echo esc_attr(ontario_t('testimonials.rating', [], 'Five stars')); ?>"><?php echo esc_html(ontario_t('testimonials.stars', [], '⭐⭐⭐⭐⭐')); ?></div><footer><cite><em><?php echo esc_html(ontario_t('testimonials.name_prefix', [], '—')); ?> <?php echo esc_html(ontario_t('testimonials.name_' . $testimonial_index, [], '')); ?></em></cite><span><?php echo esc_html(ontario_t('testimonials.case_' . $testimonial_index, [], '')); ?></span></footer></blockquote></article><?php endfor; ?></div></div>
      <div class="testimonial-carousel__controls"><button type="button" class="testimonial-carousel__button" data-testimonial-previous aria-label="<?php echo esc_attr(ontario_t('testimonials.previous', [], 'Show previous testimonial')); ?>">←</button><div class="testimonial-carousel__dots" aria-hidden="true"><?php for ($testimonial_index = 1; $testimonial_index <= 5; $testimonial_index++) : ?><span class="testimonial-carousel__dot<?php echo $testimonial_index === 1 ? ' is-active' : ''; ?>" data-testimonial-dot></span><?php endfor; ?></div><button type="button" class="testimonial-carousel__button" data-testimonial-next aria-label="<?php echo esc_attr(ontario_t('testimonials.next', [], 'Show next testimonial')); ?>">→</button></div>
    </section>
  <?php endif; ?>
  </div>
  <?php if ($is_torontorefund_site) : ?>
    <div class="container torontorefund-proofbar">
      <ul class="newsite-trust-badges"><?php for ($trust_badge_index = 1; $trust_badge_index <= 4; $trust_badge_index++) : ?><li><?php echo esc_html(ontario_t('newsite.hero.trust_' . $trust_badge_index, [], '')); ?></li><?php endfor; ?></ul>
      <ul class="newsite-benefits" aria-label="<?php echo esc_attr(ontario_t('site.trust_signals', [], 'Trust signals')); ?>"><?php for ($benefit_index = 1; $benefit_index <= 3; $benefit_index++) : ?><li><?php echo esc_html(ontario_t('newsite.hero.benefit_' . $benefit_index, [], '')); ?></li><?php endfor; ?></ul>
    </div>
  <?php endif; ?>
  </section>

  <?php
  $strip = static function () use ($address): void { ?>
  <section class="newsite-strip" aria-label="<?php echo esc_attr(ontario_t('site.trust_signals', [], 'Trust signals')); ?>">
    <div class="container newsite-strip__grid">
      <article class="newsite-strip__card">
        <h2><?php echo esc_html(ontario_t('strip.distinction_title', [], 'Important distinction')); ?></h2>
        <p><?php echo esc_html(ontario_t('strip.distinction_copy', [], 'We do not reverse blockchain transactions. We trace, document, and guide.')); ?></p>
      </article>
      <article class="newsite-strip__card">
        <h2><?php echo esc_html(ontario_t('strip.crypto_title', [], 'Crypto & digital assets')); ?></h2>
        <p><?php echo esc_html(ontario_t('strip.crypto_copy', [], 'Wallets, transaction hashes, exchanges, bridges, mixers, and suspicious fund movement.')); ?></p>
      </article>
      <article class="newsite-strip__card">
        <h2><?php echo esc_html(ontario_t('strip.reports_title', [], 'Evidence-based reports')); ?></h2>
        <p><?php echo esc_html(ontario_t('strip.reports_copy', [], 'Structured documentation for victims, institutions, counsel, and reporting workflows.')); ?></p>
      </article>
      <?php if ($address !== '') : ?>
        <article class="newsite-strip__card">
          <h2><?php echo esc_html(ontario_t('strip.support_title', [], 'Canadian support')); ?></h2>
          <p><?php echo esc_html($address); ?></p>
        </article>
      <?php endif; ?>
    </div>
  </section>
  <?php };

  $services = static function () use ($is_refundassist_site, $t): void { ?>
  <?php if ($is_refundassist_site) : ?>
    <section id="services" class="newsite-section"><div class="container newsite-copy-block"><p class="newsite-kicker"><?php echo esc_html(ontario_t('refundassist.services.kicker', [], 'Case review and transaction tracing')); ?></p><h2><?php echo esc_html(ontario_t('refundassist.services.title', [], 'Case Review, Transaction Tracing & Evidence')); ?></h2><p><?php echo esc_html(ontario_t('refundassist.services.copy_1', [], 'Refund Assist reviews the details and records you provide, analyzes relevant payment and transaction activity, and helps organize evidence for discussions with financial institutions or other relevant organizations.')); ?></p><p><?php echo esc_html(ontario_t('refundassist.services.copy_2', [], 'For cryptocurrency cases, blockchain analysis may provide additional information about recorded transfers and wallet activity.')); ?></p><p class="newsite-disclosure"><?php echo esc_html(ontario_t('refundassist.services.notice', [], 'Analysis cannot guarantee that funds will be identified or recovered.')); ?></p></div></section>
  <?php else : ?>
    <section id="services" class="newsite-section"><div class="container newsite-copy-block"><p class="newsite-kicker"><?php echo esc_html($t('newsite.assistance.kicker', 'Professional assistance')); ?></p><h2><?php echo esc_html($t('newsite.assistance.title', 'Professional Support After Online Financial Fraud')); ?></h2><p><?php echo esc_html($t('newsite.assistance.copy_1', "Whether you've been affected by an investment scam, a fraudulent trading platform, a cryptocurrency scam, or another form of online financial deception, understanding your next steps is essential.")); ?></p><p><?php echo esc_html($t('newsite.assistance.copy_2', 'Our team assists with financial transaction analysis, evidence preparation, and organizing documentation for relevant institutions.')); ?></p></div></section>
  <?php endif; ?>
  <?php };

  $fraudTypes = static function () use ($t): void { ?>
  <section id="fraud-types" class="newsite-section newsite-section--soft"><div class="container"><div class="newsite-heading"><h2><?php echo esc_html($t('newsite.types.title', 'Types of Online Financial Fraud We Assist With')); ?></h2></div><div class="newsite-type-grid"><?php for ($index = 1; $index <= 4; $index++) : ?><article><h3><?php echo esc_html($t('newsite.types.title_' . $index, '')); ?></h3><p><?php echo esc_html($t('newsite.types.copy_' . $index, '')); ?></p></article><?php endfor; ?></div></div></section>
  <?php };

  $process = static function () use ($t): void { ?>
  <section id="process" class="newsite-section"><div class="container"><div class="newsite-heading"><p class="newsite-kicker"><?php echo esc_html($t('newsite.process.kicker', 'Four-step process')); ?></p><h2><?php echo esc_html($t('newsite.process.title', 'How We Assist With Your Case')); ?></h2></div><ol class="newsite-process-cards"><?php for ($index = 1; $index <= 4; $index++) : ?><li><span aria-hidden="true">0<?php echo esc_html((string) $index); ?></span><h3><?php echo esc_html($t('newsite.process.title_' . $index, '')); ?></h3><p><?php echo esc_html($t('newsite.process.copy_' . $index, '')); ?></p></li><?php endfor; ?></ol></div></section>
  <?php };

  $sections = $uses_homepage_content
      ? [$fraudTypes, $process, $services, $strip]
      : [$strip, $services, $fraudTypes, $process];
  foreach ($sections as $render_section) {
      $render_section();
  }
  ?>

  <section id="after-scam" class="newsite-section newsite-actions-section"><div class="container newsite-actions-layout"><div><p class="newsite-kicker"><?php echo esc_html($t('newsite.after.kicker', 'Reporting and next steps')); ?></p><h2><?php echo esc_html($t('newsite.after.title', "What to Do If You've Been Scammed Online")); ?></h2><p><?php echo esc_html($t('newsite.after.copy', "If you've been scammed out of money, act promptly. Taking the right steps early may help protect your accounts and preserve important evidence.")); ?></p></div><ol class="newsite-checklist"><?php for ($index = 1; $index <= 5; $index++) : ?><li><?php echo esc_html($t('newsite.after.step_' . $index, '')); ?></li><?php endfor; ?></ol></div><div class="container"><p class="newsite-official-note"><?php echo esc_html($t('newsite.after.notice', 'Contacting {brand_name} is not the same as filing an official police or government report.')); ?></p></div></section>

  <?php if (! $is_refundassist_site) : ?>
    <section id="transaction-tracing" class="newsite-section"><div class="container newsite-copy-block"><p class="newsite-kicker"><?php echo esc_html($t('newsite.tracing.kicker', 'Transaction analysis')); ?></p><h2><?php echo esc_html($t('newsite.tracing.title', 'Financial Transaction Tracing & Evidence Documentation')); ?></h2><p><?php echo esc_html($t('newsite.tracing.copy_1', 'Financial transaction analysis can help establish payment timelines, identify relevant transaction destinations, and organize records for complaints or financial institution reviews.')); ?></p><p><?php echo esc_html($t('newsite.tracing.copy_2', 'For cryptocurrency-related cases, blockchain transaction tracing may provide additional information about recorded transfers and wallet activity.')); ?></p><p class="newsite-disclosure"><?php echo esc_html($t('newsite.tracing.notice', 'Transaction tracing cannot guarantee a particular outcome.')); ?></p></div></section>
  <?php endif; ?>

  <section id="report" class="newsite-section newsite-report"><div class="container split"><div><p class="newsite-kicker"><?php echo esc_html(ontario_t('report.badge', [], 'Forensic report preview')); ?></p><h2 class="section-title"><?php echo esc_html(ontario_t('report.title', [], 'Turn fragmented evidence into a structured investigation file.')); ?></h2><p class="section-copy-wide"><?php echo esc_html(ontario_t('report.copy', [], 'A clear report helps organize the timeline, wallet data, transaction paths, suspected services, case notes, and realistic next-step options.')); ?></p><div class="grid-3"><article class="card"><h3><?php echo esc_html(ontario_t('report.card_path_title', [], 'Transaction path')); ?></h3><p><?php echo esc_html(ontario_t('report.card_path_copy', [], 'Source wallet, intermediary wallets, exchanges, bridges, and destination clusters.')); ?></p></article><article class="card"><h3><?php echo esc_html(ontario_t('report.card_timeline_title', [], 'Evidence timeline')); ?></h3><p><?php echo esc_html(ontario_t('report.card_timeline_copy', [], 'Chronological structure for transfers, communication, fake platform activity, and reporting history.')); ?></p></article><article class="card"><h3><?php echo esc_html(ontario_t('report.card_notes_title', [], 'Actionable notes')); ?></h3><p><?php echo esc_html(ontario_t('report.card_notes_copy', [], 'Practical next steps based on the findings, not generic promises or pressure tactics.')); ?></p></article></div></div><aside class="report" aria-label="<?php echo esc_attr(ontario_t('site.sample_report', [], 'Sample report')); ?>"><div class="report-header"><strong><?php echo esc_html(ontario_t('report.header_title', [], 'Sample Tracing Report')); ?></strong><span><?php echo esc_html(ontario_t('report.header_preview', [], 'Preview')); ?></span></div><div class="report-body"><div class="report-row"><small><?php echo esc_html(ontario_t('report.case_id', [], 'Case ID')); ?></small><div class="hash">OR-CA-2026-0418</div></div><div class="report-row"><small><?php echo esc_html(ontario_t('report.scam_type', [], 'Scam type')); ?></small><div><?php echo esc_html(ontario_t('report.value_scam_type', [], 'Crypto investment platform')); ?></div></div><div class="report-row"><small><?php echo esc_html(ontario_t('report.source_tx', [], 'Source TX')); ?></small><div class="hash">0x49d7...a81c9f7b2e</div></div><div class="report-row"><small><?php echo esc_html(ontario_t('report.path', [], 'Observed path')); ?></small><div><?php echo esc_html(ontario_t('report.value_path', [], 'Victim wallet → intermediary wallets → mixer exposure → exchange deposit cluster')); ?></div></div><div class="report-row"><small><?php echo esc_html(ontario_t('report.findings', [], 'Findings')); ?></small><div><?php echo esc_html(ontario_t('report.value_findings', [], 'Multiple linked wallets identified. Further documentation recommended before institutional outreach.')); ?></div></div></div></aside></div>
  <?php if (ontario_is_classic_preview()) : ?>
    <div class="container">
      <img class="newsite-report-art"
        src="<?php echo esc_url(ontario_theme_asset_uri('assets/images/hero-forensic-dashboard.webp')); ?>"
        srcset="<?php echo esc_url(ontario_theme_asset_uri('assets/images/hero-forensic-dashboard-480.webp')); ?> 480w, <?php echo esc_url(ontario_theme_asset_uri('assets/images/hero-forensic-dashboard-960.webp')); ?> 960w, <?php echo esc_url(ontario_theme_asset_uri('assets/images/hero-forensic-dashboard.webp')); ?> 1448w"
        sizes="(max-width: 720px) calc(100vw - 40px), 420px"
        alt="" width="1448" height="1086" loading="lazy" decoding="async" />
    </div>
  <?php endif; ?>
  </section>


  <section id="why-us" class="newsite-section"><div class="container"><div class="newsite-heading"><p class="newsite-kicker"><?php echo esc_html($t('newsite.why.kicker', 'Why choose us')); ?></p><h2><?php echo esc_html($t('newsite.why.title', 'Professional Support Through Every Stage')); ?></h2></div><div class="newsite-why-grid"><?php for ($index = 1; $index <= 4; $index++) : ?><article><h3><?php echo esc_html($t('newsite.why.title_' . $index, '')); ?></h3><p><?php echo esc_html($t('newsite.why.copy_' . $index, '')); ?></p></article><?php endfor; ?></div></div></section>

  <section id="faq" class="newsite-section newsite-section--soft"><div class="container newsite-faq"><div class="newsite-heading"><h2><?php echo esc_html($t('newsite.faq.title', 'Frequently Asked Questions')); ?></h2></div><?php
    if ($is_refundassist_site) {
        $faq_items = [
            ['refundassist.faq.fees.q', 'refundassist.faq.fees.a'],
            ['refundassist.faq.eligibility.q', 'refundassist.faq.eligibility.a'],
            ['refundassist.faq.after_enquiry.q', 'refundassist.faq.after_enquiry.a'],
            ['newsite.faq.q8', 'newsite.faq.a8'],
            ['newsite.faq.q1', 'newsite.faq.a1'],
            ['newsite.faq.q2', 'newsite.faq.a2'],
            ['newsite.faq.q3', 'newsite.faq.a3'],
            ['newsite.faq.q4', 'newsite.faq.a4'],
            ['newsite.faq.q5', 'newsite.faq.a5'],
            ['newsite.faq.q6', 'newsite.faq.a6'],
            ['newsite.faq.q7', 'newsite.faq.a7'],
        ];
    } else {
        $faq_indexes = [8, 1, 2, 3, 4, 5, 6, 7];
        $faq_items = array_map(static fn (int $index): array => ['newsite.faq.q' . $index, 'newsite.faq.a' . $index], $faq_indexes);
    }
    foreach ($faq_items as $faq_index => $faq_item) : ?><details<?php echo $faq_index === 0 ? ' open' : ''; ?>><summary><?php echo esc_html($t($faq_item[0], '')); ?></summary><p><?php echo esc_html($t($faq_item[1], '')); ?></p></details><?php endforeach; ?></div></section>
  <section id="scanner" class="newsite-contact"><div class="container newsite-contact__grid"><div class="newsite-contact__info"><p class="newsite-kicker"><?php echo esc_html($t('newsite.contact.kicker', 'Private intake')); ?></p><h2><?php echo esc_html(ontario_t('scanner.title', [], 'Submit your case for a free initial review.')); ?></h2><p><?php echo esc_html(ontario_t('scanner.copy', [], 'The stronger your evidence, the more useful the tracing analysis can be. Prepare wallet addresses, transaction hashes, screenshots, platform URLs, chat logs, emails, and payment records.')); ?></p><ul class="check-list"><li><?php echo esc_html(ontario_t('scanner.point_1', [], 'Secure intake for online fraud and crypto loss cases.')); ?></li><li><?php echo esc_html(ontario_t('scanner.point_2', [], 'Initial feasibility check before deeper forensic work.')); ?></li><li><?php echo esc_html(ontario_t('scanner.point_3', [], 'Clear explanation of what can and cannot be done.')); ?></li><li><?php echo esc_html(ontario_t('scanner.point_4', [], 'No guaranteed results or misleading promises.')); ?></li></ul></div><div class="newsite-contact__form"><?php include locate_template('template-parts/front-page/case-form.php'); ?></div></div></section>
</main>
<?php get_footer();
