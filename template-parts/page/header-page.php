<?php
if ( is_404() ) {
    return;
}
?>

<div class="breadcumb_on">
    
        <?php 
        // Exibe breadcrumb em todas as páginas, exceto na front-page
        if ( ! is_front_page() ) {
            ?>
            <div class="breadcumb">
                <div class="container">
                <?php muhatu_get_breadcrumbs(); ?>
            </div>
        </div>
       <?php }
        ?>
    
</div>
