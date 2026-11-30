<?php
/**
 * Wer sind wir
 * ACF-Felder: heading, subheading, body_title, text, caption, image, button
 */

$heading      = get_sub_field('heading');
$subheading   = get_sub_field('subheading');
$body_title   = get_sub_field('body_title');
$text         = get_sub_field('text');
$caption      = get_sub_field('caption');
$image_id     = get_sub_field('image');
$button       = get_sub_field('button');
$wave_top     = get_template_directory_uri() . '/assets/images/wir-welle-top.svg';
$wave_bottom  = get_template_directory_uri() . '/assets/images/wir-welle-bottom.svg';

$button_url    = is_array($button) && !empty($button['url']) ? $button['url'] : '';
$button_title  = is_array($button) && !empty($button['title']) ? $button['title'] : __('Mehr erfahren…', 'projecttheme');
$button_target = is_array($button) && !empty($button['target']) ? $button['target'] : '_self';
$button_rel    = $button_target === '_blank' ? 'noopener noreferrer' : '';
?>
<section class="wer-sind-wir-section">
  <div class="wer-sind-wir-section__wave wer-sind-wir-section__wave--top" aria-hidden="true">
    <img src="<?php echo esc_url($wave_top); ?>" alt="" loading="lazy" decoding="async">
  </div>

  <div class="wer-sind-wir-section__body">
    <div class="wer-sind-wir-section__inner">
      <header class="wer-sind-wir-section__header">
        <?php if ($heading): ?>
          <h2 class="wer-sind-wir-section__headline"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>

        <?php if ($subheading): ?>
          <div class="wer-sind-wir-section__subheading"><?php echo wp_kses_post($subheading); ?></div>
        <?php endif; ?>
      </header>

      <div class="wer-sind-wir-section__content">
        <div class="wer-sind-wir-section__text-col">
          <?php if ($body_title): ?>
            <div class="wer-sind-wir-section__body-title"><?php echo wp_kses_post($body_title); ?></div>
          <?php endif; ?>

          <?php if ($text): ?>
            <div class="rte wer-sind-wir-section__text"><?php echo wp_kses_post($text); ?></div>
          <?php endif; ?>

          <?php if ($caption): ?>
            <div class="wer-sind-wir-section__caption"><?php echo wp_kses_post($caption); ?></div>
          <?php endif; ?>
        </div>

        <div class="wer-sind-wir-section__media-col">
          <?php
          if ($image_id) {
            echo wp_get_attachment_image($image_id, 'large', false, [
              'class'    => 'img-fluid wer-sind-wir-section__image',
              'loading'  => 'lazy',
              'decoding' => 'async',
            ]);
          }
          ?>
        </div>
      </div>

      <?php if ($button_url): ?>
        <div class="wer-sind-wir-section__button-wrap">
          <a
            class="wer-sind-wir-section__button"
            href="<?php echo esc_url($button_url); ?>"
            target="<?php echo esc_attr($button_target); ?>"
            <?php if ($button_rel): ?>rel="<?php echo esc_attr($button_rel); ?>"<?php endif; ?>
          >
            <?php echo esc_html($button_title); ?>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="wer-sind-wir-section__wave wer-sind-wir-section__wave--bottom" aria-hidden="true">
    <img src="<?php echo esc_url($wave_bottom); ?>" alt="" loading="lazy" decoding="async">
  </div>
</section>
