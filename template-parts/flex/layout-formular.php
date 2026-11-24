<?php
/**
 * Formular
 * ACF-Felder: heading (text), introduction (wysiwyg), submit_label (text)
 */

$heading      = get_sub_field('heading');
$introduction = get_sub_field('introduction');
$submit_label = get_sub_field('submit_label');
$submit_label = $submit_label ?: __('Absenden', 'projecttheme');
$form_id      = 'formular-' . wp_unique_id();
?>
<div class="formular-section">
  <?php if ($heading): ?>
    <header class="formular-section__header text-center">
      <h2><?php echo esc_html($heading); ?></h2>
    </header>
  <?php endif; ?>

  <?php if ($introduction): ?>
    <div class="formular-section__intro rte text-center"><?php echo wp_kses_post($introduction); ?></div>
  <?php endif; ?>

  <form class="formular-section__form" action="" method="post" novalidate>
    <?php wp_nonce_field('projecttheme_formular_submit', 'projecttheme_formular_nonce'); ?>

    <div class="row g-4">
      <div class="col-md-6">
        <label class="formular-section__label" for="<?php echo esc_attr($form_id); ?>-name">
          <?php echo esc_html__('Name', 'projecttheme'); ?>
        </label>
        <input
          class="formular-section__input form-control"
          id="<?php echo esc_attr($form_id); ?>-name"
          name="formular_name"
          type="text"
          autocomplete="name"
          required
        >
      </div>

      <div class="col-md-6">
        <label class="formular-section__label" for="<?php echo esc_attr($form_id); ?>-nachname">
          <?php echo esc_html__('Nachname', 'projecttheme'); ?>
        </label>
        <input
          class="formular-section__input form-control"
          id="<?php echo esc_attr($form_id); ?>-nachname"
          name="formular_nachname"
          type="text"
          autocomplete="nachname"
          required
        >
      </div>

      <div class="col-md-6">
        <label class="formular-section__label" for="<?php echo esc_attr($form_id); ?>-email">
          <?php echo esc_html__('E-Mail', 'projecttheme'); ?>
        </label>
        <input
          class="formular-section__input form-control"
          id="<?php echo esc_attr($form_id); ?>-email"
          name="formular_email"
          type="email"
          autocomplete="email"
          required
        >
      </div>

      <div class="col-12">
        <label class="formular-section__label" for="<?php echo esc_attr($form_id); ?>-message">
          <?php echo esc_html__('Nachricht', 'projecttheme'); ?>
        </label>
        <textarea
          class="formular-section__textarea form-control"
          id="<?php echo esc_attr($form_id); ?>-message"
          name="formular_message"
          rows="7"
          required
        ></textarea>
      </div>

      <div class="col-12 text-center">
        <button class="formular-section__submit btn btn-primary" type="submit">
          <?php echo esc_html($submit_label); ?>
        </button>
      </div>
    </div>
  </form>
</div>
