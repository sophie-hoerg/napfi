<?php
/**
 * Formular
 * ACF-Felder: heading (text), introduction (wysiwyg)
 */

$heading      = get_sub_field( 'heading' );
$introduction = get_sub_field( 'introduction' );
$paw_image_id = get_sub_field( 'overlap_image' );
?>
<div class="formular-section">
  <div class="formular-section__body">
    <?php if ( $heading ) : ?>
      <header class="formular-section__header text-center">
        <h2><?php echo esc_html( $heading ); ?></h2>
      </header>
    <?php endif; ?>

    <?php if ( $introduction ) : ?>
      <div class="formular-section__intro rte text-center"><?php echo wp_kses_post( $introduction ); ?></div>
    <?php endif; ?>

    <div class="formular-section__wpforms">
      <?php echo do_shortcode( '[wpforms id="200" title="false"]' ); ?>
    </div>

    <?php if ($paw_image_id): ?>
      <div class="formular-section__paws" aria-hidden="true">
        <?php
        echo wp_get_attachment_image($paw_image_id, 'medium', false, [
          'class'    => 'formular-section__paw',
          'loading'  => 'lazy',
          'decoding' => 'async',
        ]);
        ?>
      </div>
    <?php endif; ?>
  </div>
</div>
