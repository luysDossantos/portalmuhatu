<?php
class Proximos_Eventos_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'proximos_eventos_widget',
            __('Muhatu - Próximos Eventos', 'muhatu'),
            array('description' => __('Exibe uma lista de próximos eventos.', 'muhatu'))
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];

        // Aqui você pode recuperar eventos de um CPT ou campos fixos
        // Para exemplo, vamos usar HTML fixo:
        ?>
        <div class="events-list">
          <h3>Próximos Eventos</h3>
        <div class="event-item">
            <h4><?php echo esc_html($instance['title'] ?? 'Evento Exemplo'); ?></h4>
            <p class="event-date">
                <i class="fa fa-calendar"></i> <?php echo esc_html($instance['date'] ?? 'Data'); ?>
            </p>
            <p class="event-location">
                <i class="fa fa-map-marker"></i> <?php echo esc_html($instance['location'] ?? 'Local'); ?>
            </p>
            <p class="event-participants">
                <i class="fa fa-users"></i> <?php echo esc_html($instance['participants'] ?? '0'); ?> participantes
            </p>
            <button class="event-register"><a href="<?php echo esc_url($instance['register_url']); ?>"  target="_blank" rel="noopener noreferrer">Inscrever-se</a></button>
            </div>
        </div>
        <?php

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = $instance['title'] ?? '';
        $date = $instance['date'] ?? '';
        $location = $instance['location'] ?? '';
        $participants = $instance['participants'] ?? '';
        $register_url = $instance['register_url'] ?? '';
        ?>
        <p><label>Título:</label>
        <input class="widefat" name="<?php echo $this->get_field_name('title'); ?>" value="<?php echo esc_attr($title); ?>" type="text"></p>
        
        <p><label>Data:</label>
        <input class="widefat" name="<?php echo $this->get_field_name('date'); ?>" value="<?php echo esc_attr($date); ?>" type="text"></p>

        <p><label>Local:</label>
        <input class="widefat" name="<?php echo $this->get_field_name('location'); ?>" value="<?php echo esc_attr($location); ?>" type="text"></p>

        <p><label>Participantes:</label>
        <input class="widefat" name="<?php echo $this->get_field_name('participants'); ?>" value="<?php echo esc_attr($participants); ?>" type="number"></p>

        <p><label>Link de Inscrição:</label>
        <input class="widefat" name="<?php echo $this->get_field_name('register_url'); ?>" type="url" value="<?php echo esc_attr($register_url); ?>"></p>
    <?php
    }

    public function update($new_instance, $old_instance) {
        return [
            'title' => sanitize_text_field($new_instance['title']),
            'date' => sanitize_text_field($new_instance['date']),
            'location' => sanitize_text_field($new_instance['location']),
            'participants' => sanitize_text_field($new_instance['participants']),
            'register_url'  => esc_url_raw($new_instance['register_url']),
        ];
    }
}

function registrar_widget_eventos() {
    register_widget('Proximos_Eventos_Widget');
}
add_action('widgets_init', 'registrar_widget_eventos');
?>
