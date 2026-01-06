<?php
class Muhatu_Quick_Links_Menu_Widget extends WP_Widget {

  public function __construct() {
    parent::__construct(
      'muhatu_quick_links_menu',
      __('Muhatu - Links Rápidos (Menu)', 'muhatu'),
      ['description' => __('Exibe um menu do WordPress no rodapé como links rápidos.', 'muhatu')]
    );
  }

  public function widget($args, $instance) {
    echo $args['before_widget'];

    $title = !empty($instance['title']) ? $instance['title'] : 'Links Rápidos';
    $menu = !empty($instance['menu']) ? $instance['menu'] : '';

    echo '<div class="footer-links">';
    echo '<h4>' . esc_html($title) . '</h4>';

    if (!empty($menu)) {
      wp_nav_menu([
        'menu' => $menu,
        'theme_location' => 'footer_quick_links',
        'menu_class' => '',
        'container' => false,
        'items_wrap' => '<ul>%3$s</ul>',
      ]);
    } else {
      echo '<p style="color:red;">Nenhum menu atribuído.</p>';
    }

    echo '</div>';
    echo $args['after_widget'];
  }

  public function form($instance) {
    $title = isset($instance['title']) ? $instance['title'] : '';
    $menu = isset($instance['menu']) ? $instance['menu'] : '';

    $menus = wp_get_nav_menus();

    ?>
    <p>
      <label for="<?php echo $this->get_field_id('title'); ?>">Título:</label>
      <input class="widefat" type="text"
             id="<?php echo $this->get_field_id('title'); ?>"
             name="<?php echo $this->get_field_name('title'); ?>"
             value="<?php echo esc_attr($title); ?>" />
    </p>

    <p>
      <label for="<?php echo $this->get_field_id('menu'); ?>">Selecionar Menu:</label>
      <select class="widefat"
              id="<?php echo $this->get_field_id('menu'); ?>"
              name="<?php echo $this->get_field_name('menu'); ?>">
        <option value="">-- Nenhum --</option>
        <?php foreach ($menus as $m): ?>
          <option value="<?php echo esc_attr($m->term_id); ?>" <?php selected($menu, $m->term_id); ?>>
            <?php echo esc_html($m->name); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </p>
    <?php
  }

  public function update($new_instance, $old_instance) {
    return [
      'title' => sanitize_text_field($new_instance['title']),
      'menu' => sanitize_text_field($new_instance['menu']),
    ];
  }
}
add_action('widgets_init', function(){
    register_widget('Muhatu_Quick_Links_Menu_Widget');
});
?>