<?php
// Register and load the widget

class muhatu_recentnews_widget extends WP_Widget{
    //set up the widget name, descriptions
    public function __construct() {
        $widget_ops=array(
            'classname'=>'cellwave-blog',
            'description'=>'Recent News section widget'
        );
        parent::__construct(
            'cellwave_recentnews_widget','cw-recent news section', $widget_ops
        );
    }

    
}

add_action('widgets_init', function(){
    register_widget('cellwave_recentnews_widget');
});

?>