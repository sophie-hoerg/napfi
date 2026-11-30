<?php
/**
 * Infofeld
 * ACF-Felder: heading (text), subheading (wysiwyg), left_image (image id), right_image (image id)
 */

$heading      = get_sub_field('heading');
$subheading   = get_sub_field('subheading');
$left_image_id  = get_sub_field('left_image');
$right_image_id = get_sub_field('right_image');
$default_leaves = get_template_directory_uri() . '/assets/images/infofeld-leaves.png';
?>
<div class="infofeld-section">
  <?php if ($left_image_id): ?>
    <div class="infofeld-section__corner infofeld-section__corner--left">
      <?php echo wp_get_attachment_image($left_image_id, 'medium', false, [
        'class' => 'infofeld-section__corner-image',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php else: ?>
    <div class="infofeld-section__corner infofeld-section__corner--left">
      <img class="infofeld-section__corner-image" src="<?php echo esc_url($default_leaves); ?>" alt="" loading="lazy" decoding="async">
    </div>
  <?php endif; ?>

  <?php if ($right_image_id): ?>
    <div class="infofeld-section__corner infofeld-section__corner--right">
      <?php echo wp_get_attachment_image($right_image_id, 'medium', false, [
        'class' => 'infofeld-section__corner-image',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php else: ?>
    <div class="infofeld-section__corner infofeld-section__corner--right">
      <img class="infofeld-section__corner-image" src="<?php echo esc_url($default_leaves); ?>" alt="" loading="lazy" decoding="async">
    </div>
  <?php endif; ?>

  <div class="infofeld-section__box">
    <?php if ($heading): ?>
      <h2 class="infofeld-section__headline"><?php echo esc_html($heading); ?></h2>
    <?php endif; ?>

    <?php if ($subheading): ?>
      <div class="infofeld-section__subheading"><?php echo wp_kses_post($subheading); ?></div>
    <?php endif; ?>
  </div>
</div>
