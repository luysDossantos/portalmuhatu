<?php
        wp_nav_menu([
        'menu'            => 'primary',
        'theme_location'  => 'primary',
        'container'       => false,
        'container_id'    => 'primary-nav',
        'container_class' => 'collapse navbar-collapse',
        'menu_id'         => 'main-menu',
        'menu_class'      => 'list-nav-links',
        'link_before'    => '<span>',
        'link_after'     => '</span>',
        'depth'           => 3,
        'walker'          => new muhatu_navwalker(),
        'fallback_cb'     => 'muhatu_navwalker::fallback',
        ]);
?>
