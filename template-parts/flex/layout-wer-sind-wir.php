<?php
/**
 * Wer sind wir
 * ACF-Felder: heading (text), text (wysiwyg), image (image id)
 */

$heading  = get_sub_field('heading');
$text     = get_sub_field('text');
$image_id = get_sub_field('image');
$heading  = $heading ?: __('Wer sind wir', 'projecttheme');
?>
<div class="wer-sind-wir">
  <div class="wer-sind-wir__wave wer-sind-wir__wave--top" aria-hidden="true">
    <svg viewBox="0 0 1440 180" preserveAspectRatio="none" focusable="false">
      <path d="M0,120 C180,50 330,170 540,92 C760,10 930,170 1120,92 C1260,36 1360,55 1440,76 L1440,0 L0,0 Z" fill="currentColor"></path>
    </svg>
  </div>

  <?php if ($heading): ?>
    <header class="wer-sind-wir__header text-center">
      <h2><?php echo esc_html($heading); ?></h2>
    </header>
  <?php endif; ?>

  <div class="row align-items-center g-5 wer-sind-wir__content">
    <div class="col-lg-6">
      <?php if ($image_id): ?>
        <?php echo wp_get_attachment_image($image_id, 'large', false, [
          'class'    => 'img-fluid wer-sind-wir__image',
          'loading'  => 'lazy',
          'decoding' => 'async',
        ]); ?>
      <?php endif; ?>
    </div>

    <div class="col-lg-6">
      <?php if ($text): ?>
        <div class="wer-sind-wir__text rte"><?php echo wp_kses_post($text); ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="wer-sind-wir__wave wer-sind-wir__wave--bottom" aria-hidden="true">
    <svg viewBox="0 0 1440 180" preserveAspectRatio="none" focusable="false">
      <path d="M0,80 C180,150 330,30 540,108 C760,190 930,30 1120,108 C1260,164 1360,145 1440,124 L1440,180 L0,180 Z" fill="currentColor"></path>
    </svg>
  </div>
</div>
