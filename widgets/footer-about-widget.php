<?php

add_action('admin_enqueue_scripts', function($hook) {
  if ($hook === 'widgets.php') {
    wp_enqueue_media();
    wp_enqueue_script('muhatu-widget-media-upload', get_template_directory_uri() . '/assets/js/widget-media-upload.js', array('jquery'), false, true);
  }
});


class Muhatu_AboutUs_Widget extends WP_Widget {

  public function __construct() {
    parent::__construct(
      'Muhatu_AboutUs_Widget',
      __('Muhatu - Logo e Redes Sociais', 'muhatu'),
      array('description' => __('Exibe logo, descrição e redes sociais personalizáveis.', 'muhatu'))
    );
  }

  public function widget($args, $instance) {
    echo $args['before_widget'];

    $logo = !empty($instance['logo']) ? esc_url($instance['logo']) : '';
    $desc = !empty($instance['desc']) ? esc_html($instance['desc']) : '';
    $facebook  = !empty($instance['facebook']) ? esc_url($instance['facebook']) : '#';
    $instagram = !empty($instance['instagram']) ? esc_url($instance['instagram']) : '#';
    $twitter   = !empty($instance['twitter']) ? esc_url($instance['twitter']) : '#';
    $linkedin  = !empty($instance['linkedin']) ? esc_url($instance['linkedin']) : '#';

    ?>
    <div class="footer-about">
      <?php if ($logo): ?>
        <img src="<?php echo $logo; ?>" class="footer-logo" alt="Logo MUHATU">
      <?php endif; ?>
      <?php if ($desc): ?>
        <p><?php echo $desc; ?></p>
      <?php endif; ?>

      <div class="social-icons">
        <?php if ($facebook): ?>
          <a href="<?php echo $facebook; ?>" target="_blank">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/facebook-white.svg" alt="Facebook">
          </a>
        <?php endif; ?>
        <?php if ($instagram): ?>
          <a href="<?php echo $instagram; ?>" target="_blank">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/instagram-white.svg" alt="Instagram">
          </a>
        <?php endif; ?>
        <?php if ($twitter): ?>
          <a href="<?php echo $twitter; ?>" target="_blank">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/twitter-white.svg" alt="Twitter">
          </a>
        <?php endif; ?>
        <?php if ($linkedin): ?>
          <a href="<?php echo $linkedin; ?>" target="_blank">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/linkedin-white.svg" alt="LinkedIn">
          </a>
        <?php endif; ?>
      </div>
    </div>
    <?php

    echo $args['after_widget'];
  }

  public function form($instance) {
    $logo = !empty($instance['logo']) ? esc_url($instance['logo']) : '';
    $desc = !empty($instance['desc']) ? esc_attr($instance['desc']) : '';
    $facebook  = !empty($instance['facebook']) ? esc_url($instance['facebook']) : '';
    $instagram = !empty($instance['instagram']) ? esc_url($instance['instagram']) : '';
    $twitter   = !empty($instance['twitter']) ? esc_url($instance['twitter']) : '';
    $linkedin  = !empty($instance['linkedin']) ? esc_url($instance['linkedin']) : '';
    ?>
    <p>
      <label for="<?php echo $this->get_field_id('logo'); ?>">Logo:</label><br>
      <img class="custom-logo-preview" src="<?php echo esc_url($logo); ?>" style="max-width:100%;height:auto;display:<?php echo $logo ? 'block' : 'none'; ?>;margin-bottom:10px;" />
      <input type="hidden" class="widefat custom-logo-url" id="<?php echo $this->get_field_id('logo'); ?>" name="<?php echo $this->get_field_name('logo'); ?>" value="<?php echo esc_attr($logo); ?>" />
      <button type="button" class="button select-custom-logo">Selecionar Logo</button>
    </p>
    <!--<p>
      <label for="<php echo $this->get_field_id('logo'); ?>">URL da Logo:</label>

      <input class="widefat" id="<php echo $this->get_field_id('logo'); ?>" name="<php echo $this->get_field_name('logo'); ?>" type="text" value="<php echo esc_attr($logo); ?>">
    </p>-->
    <p>
      <label for="<?php echo $this->get_field_id('desc'); ?>">Descrição:</label>
      <textarea class="widefat" id="<?php echo $this->get_field_id('desc'); ?>" name="<?php echo $this->get_field_name('desc'); ?>"><?php echo esc_textarea($desc); ?></textarea>
    </p>
    <hr>
    <p><strong>Links das Redes Sociais:</strong></p>
    <p>
      <label for="<?php echo $this->get_field_id('facebook'); ?>">Facebook:</label>
      <input class="widefat" id="<?php echo $this->get_field_id('facebook'); ?>" name="<?php echo $this->get_field_name('facebook'); ?>" type="text" value="<?php echo esc_attr($facebook); ?>">
    </p>
    <p>
      <label for="<?php echo $this->get_field_id('instagram'); ?>">Instagram:</label>
      <input class="widefat" id="<?php echo $this->get_field_id('instagram'); ?>" name="<?php echo $this->get_field_name('instagram'); ?>" type="text" value="<?php echo esc_attr($instagram); ?>">
    </p>
    <p>
      <label for="<?php echo $this->get_field_id('twitter'); ?>">Twitter:</label>
      <input class="widefat" id="<?php echo $this->get_field_id('twitter'); ?>" name="<?php echo $this->get_field_name('twitter'); ?>" type="text" value="<?php echo esc_attr($twitter); ?>">
    </p>
    <p>
      <label for="<?php echo $this->get_field_id('linkedin'); ?>">LinkedIn:</label>
      <input class="widefat" id="<?php echo $this->get_field_id('linkedin'); ?>" name="<?php echo $this->get_field_name('linkedin'); ?>" type="text" value="<?php echo esc_attr($linkedin); ?>">
    </p>
    <?php
  }

  public function update($new_instance, $old_instance) {
    $instance = [];
    $instance['logo'] = (!empty($new_instance['logo'])) ? esc_url_raw($new_instance['logo']) : '';
    $instance['desc'] = (!empty($new_instance['desc'])) ? sanitize_text_field($new_instance['desc']) : '';
    $instance['facebook']  = (!empty($new_instance['facebook'])) ? esc_url_raw($new_instance['facebook']) : '';
    $instance['instagram'] = (!empty($new_instance['instagram'])) ? esc_url_raw($new_instance['instagram']) : '';
    $instance['twitter']   = (!empty($new_instance['twitter'])) ? esc_url_raw($new_instance['twitter']) : '';
    $instance['linkedin']  = (!empty($new_instance['linkedin'])) ? esc_url_raw($new_instance['linkedin']) : '';
    return $instance;
  }
}
add_action('widgets_init', function(){
    register_widget('Muhatu_AboutUs_Widget');
});
?>
