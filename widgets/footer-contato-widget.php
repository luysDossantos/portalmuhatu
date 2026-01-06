<?php
class Muhatu_Contato_Widget extends WP_Widget {

  public function __construct() {
    parent::__construct(
      'muhatu_contato_widget',
      __('Muhatu - Contato', 'muhatu'),
      ['description' => __('Widget para mostrar informações de contato no rodapé.', 'muhatu')]
    );
  }

  public function widget($args, $instance) {
    $title = !empty($instance['title']) ? $instance['title'] : 'Contacto';
    $address = !empty($instance['address']) ? $instance['address'] : '';
    $phone = !empty($instance['phone']) ? $instance['phone'] : '';
    $email = !empty($instance['email']) ? $instance['email'] : '';

    echo $args['before_widget'];
    echo '<div class="footer-contact">';
    echo '<h4>' . esc_html($title) . '</h4>';

    if ($address) {
      echo '<p><i class="pi pi-map-marker"></i> ' . esc_html($address) . '</p>';
    }
    if ($phone) {
      echo '<p><i class="pi pi-phone"></i> ' . esc_html($phone) . '</p>';
    }
    if ($email) {
      echo '<p><i class="pi pi-envelope"></i> <a style="color: #fff;" href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></p>';
    }

    echo '</div>';
    echo $args['after_widget'];
  }

  public function form($instance) {
    $title = isset($instance['title']) ? $instance['title'] : '';
    $address = isset($instance['address']) ? $instance['address'] : '';
    $phone = isset($instance['phone']) ? $instance['phone'] : '';
    $email = isset($instance['email']) ? $instance['email'] : '';
    ?>

    <p>
      <label for="<?php echo $this->get_field_id('title'); ?>">Título:</label>
      <input class="widefat" type="text"
             id="<?php echo $this->get_field_id('title'); ?>"
             name="<?php echo $this->get_field_name('title'); ?>"
             value="<?php echo esc_attr($title); ?>" />
    </p>

    <p>
      <label for="<?php echo $this->get_field_id('address'); ?>">Endereço:</label>
      <textarea class="widefat"
                id="<?php echo $this->get_field_id('address'); ?>"
                name="<?php echo $this->get_field_name('address'); ?>"><?php echo esc_textarea($address); ?></textarea>
    </p>

    <p>
      <label for="<?php echo $this->get_field_id('phone'); ?>">Telefone:</label>
      <input class="widefat" type="text"
             id="<?php echo $this->get_field_id('phone'); ?>"
             name="<?php echo $this->get_field_name('phone'); ?>"
             value="<?php echo esc_attr($phone); ?>" />
    </p>

    <p>
      <label for="<?php echo $this->get_field_id('email'); ?>">Email:</label>
      <input class="widefat" type="email" id="<?php echo $this->get_field_id('email'); ?>"
        name="<?php echo $this->get_field_name('email'); ?>" value="<?php echo esc_attr($email); ?>" />
    </p>

    <?php
  }

  public function update($new_instance, $old_instance) {
    return [
      'title' => sanitize_text_field($new_instance['title']),
      'address' => sanitize_textarea_field($new_instance['address']),
      'phone' => sanitize_text_field($new_instance['phone']),
      'email' => sanitize_email($new_instance['email']),
    ];
  }
}
add_action('widgets_init', function(){
    register_widget('Muhatu_Contato_Widget');
});
?>