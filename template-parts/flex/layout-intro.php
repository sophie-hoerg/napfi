<?php
/**
 * Partial: Intro (Hero)
 * ACF-Felder: kicker (subheading), title, text, background_image,
 *             overlap_image, cta
 */

$kicker      = get_sub_field('kicker');
$title       = get_sub_field('title');
$body        = get_sub_field('text');
$img_id      = get_sub_field('background_image');
$overlap_id  = get_sub_field('overlap_image');
$cta         = get_sub_field('cta');

$heading_tag = apply_filters('theme_intro_heading_tag', 'h1');

$cta_url    = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title  = is_array($cta) && !empty($cta['title']) ? $cta['title'] : __('Mehr erfahren…', 'projecttheme');
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel    = $cta_target === '_blank' ? 'noopener noreferrer' : '';
?>
<section class="hero-section">
  <div class="hero-section__inner">
    <div class="hero-section__content">
      <div class="hero-section__text">
        <<?php echo tag_escape($heading_tag); ?> class="hero-section__title">
          <?php echo esc_html($title ?: __('Hallöchen!', 'projecttheme')); ?>
        </<?php echo tag_escape($heading_tag); ?>>

        <?php if ($kicker): ?>
          <p class="hero-section__subheading"><?php echo esc_html($kicker); ?></p>
        <?php endif; ?>

        <?php if ($body): ?>
          <div class="hero-section__body rte"><?php echo wp_kses_post($body); ?></div>
        <?php endif; ?>

        <?php if ($cta_url): ?>
          <a
            class="hero-section__button"
            href="<?php echo esc_url($cta_url); ?>"
            target="<?php echo esc_attr($cta_target); ?>"
            <?php if ($cta_rel): ?>rel="<?php echo esc_attr($cta_rel); ?>"<?php endif; ?>
          >
            <?php echo esc_html($cta_title); ?>
          </a>
        <?php endif; ?>
      </div>

      <div class="hero-section__media">
        <?php if ($img_id): ?>
          <?php
          echo wp_get_attachment_image($img_id, 'large', false, [
            'class'    => 'hero-section__image',
            'loading'  => 'eager',
            'fetchpriority' => 'high',
            'decoding' => 'async',
          ]);
          ?>
        <?php else: ?>
          <img
            class="hero-section__image"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/napfi-hero.png'); ?>"
            alt=""
            loading="eager"
            fetchpriority="high"
            decoding="async"
          >
        <?php endif; ?>
      </div>
    </div>

    <?php if ($overlap_id): ?>
      <div class="hero-section__overlap hero-section__overlap--acf" aria-hidden="true">
        <?php
        echo wp_get_attachment_image($overlap_id, 'medium', false, [
          'class'    => 'hero-section__overlap-image',
          'loading'  => 'lazy',
          'decoding' => 'async',
        ]);
        ?>
      </div>
    <?php else: ?>
      <div class="hero-section__overlap hero-section__overlap--default" aria-hidden="true">
        <img
          class="hero-section__overlap-image"
          src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero-flower.png'); ?>"
          alt=""
          loading="lazy"
          decoding="async"
        >
      </div>
    <?php endif; ?>
  </div>
</section>