<?php
/**
 * Mission
 * ACF-Felder: title (text), text (wysiwyg), image (image id)
 */

$headline       = get_sub_field('title');
$text           = get_sub_field('text');
$image_id       = get_sub_field('image');
$subheading     = get_sub_field('subheading');
$body_title     = get_sub_field('body_title');
$wave_top       = get_template_directory_uri() . '/assets/images/mission-wave-top.svg';
$wave_bottom    = get_template_directory_uri() . '/assets/images/mission-wave-bottom.svg';

$subheading_html = $subheading ?: '';
$body_title_html = $body_title ?: '';
$body_html       = $text ?: '';

if ($text && (!$subheading || !$body_title)) {
  $text = trim($text);

  if (preg_match('/^\s*(<(?:p|h[1-6])\b[^>]*>.*?<\/(?:p|h[1-6])>)\s*(.*)$/is', $text, $match)) {
    if (!$subheading_html) {
      $subheading_html = $match[1];
    }
    $remaining_text = trim($match[2]);

    if (preg_match('/^\s*(<(?:p|h[1-6])\b[^>]*>.*?<\/(?:p|h[1-6])>)\s*(.*)$/is', $remaining_text, $match)) {
      if (!$body_title_html) {
        $body_title_html = $match[1];
      }
      $body_html = trim($match[2]);
    } else {
      $body_html = $remaining_text;
    }
  }
}
?>
<section class="mission-section">
  <div class="mission-section__wave mission-section__wave--top" aria-hidden="true">
    <img src="<?php echo esc_url($wave_top); ?>" alt="" loading="lazy" decoding="async">
  </div>

  <div class="mission-section__body">
    <div class="mission-section__inner">
      <header class="mission-section__header text-center">
        <?php if ($headline): ?>
          <h2 class="mission-section__headline"><?php echo esc_html($headline); ?></h2>
        <?php endif; ?>

        <?php if ($subheading_html): ?>
          <div class="mission-section__subheading"><?php echo wp_kses_post($subheading_html); ?></div>
        <?php endif; ?>
      </header>

      <div class="mission-section__content">
        <div class="mission-section__text-col">
          <?php if ($body_title_html): ?>
            <?php if (preg_match('/^\s*</', $body_title_html)): ?>
              <div class="mission-section__body-title"><?php echo wp_kses_post($body_title_html); ?></div>
            <?php else: ?>
              <h3 class="mission-section__body-title"><?php echo esc_html($body_title_html); ?></h3>
            <?php endif; ?>
          <?php endif; ?>

          <?php if ($body_html): ?>
            <div class="rte mission-section__rte"><?php echo wp_kses_post($body_html); ?></div>
          <?php endif; ?>
        </div>

        <div class="mission-section__media-col">
          <?php
          if ($image_id) {
            echo wp_get_attachment_image($image_id, 'large', false, [
              'class'    => 'img-fluid mission-section__image',
              'loading'  => 'lazy',
              'decoding' => 'async',
            ]);
          }
          ?>
        </div>
      </div>
    </div>
  </div>

  <div class="mission-section__wave mission-section__wave--bottom" aria-hidden="true">
    <img src="<?php echo esc_url($wave_bottom); ?>" alt="" loading="lazy" decoding="async">
  </div>
</section>
