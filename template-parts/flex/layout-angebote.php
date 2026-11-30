<?php
/**
 * Angebote
 * ACF-Felder: angebote_items (Repeater: image, angebot_title, angebot_link)
 */

if (have_rows('angebote_items')) :
  ?>
  <div class="angebote-list">
    <?php
    while (have_rows('angebote_items')) : the_row();
      $image_id = get_sub_field('angebot_image');
      $title    = get_sub_field('angebot_title');
      $color    = get_sub_field('angebot_color') ?: 'blue';
      $link     = get_sub_field('angebot_link');

      $allowed_colors = ['blue', 'green', 'orange', 'red_orange'];
      if (!in_array($color, $allowed_colors, true)) {
        $color = 'blue';
      }

      $color_class = str_replace('_', '-', $color);

      $link_url    = is_array($link) && !empty($link['url']) ? $link['url'] : '';
      $link_title  = is_array($link) && !empty($link['title']) ? $link['title'] : __('Mehr erfahren…', 'projecttheme');
      $link_target = is_array($link) && !empty($link['target']) ? $link['target'] : '_self';
      $link_rel    = $link_target === '_blank' ? 'noopener noreferrer' : '';
      ?>
      <article class="angebote-card angebote-card--<?php echo esc_attr($color_class); ?>">
        <?php if ($image_id): ?>
          <div class="angebote-card__image">
            <?php
            echo wp_get_attachment_image($image_id, 'medium', false, [
              'class'    => 'angebote-card__icon',
              'loading'  => 'lazy',
              'decoding' => 'async',
            ]);
            ?>
          </div>
        <?php endif; ?>

        <?php if ($title): ?>
          <h2 class="angebote-card__title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <?php if ($link_url): ?>
          <a
            class="angebote-card__button"
            href="<?php echo esc_url($link_url); ?>"
            target="<?php echo esc_attr($link_target); ?>"
            <?php if ($link_rel): ?>rel="<?php echo esc_attr($link_rel); ?>"<?php endif; ?>
          >
            <?php echo esc_html($link_title); ?>
          </a>
        <?php endif; ?>
      </article>
      <?php
    endwhile;
    ?>
  </div>
  <?php
endif;
?>
