<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package PortalMuhatu
 */

?>

<?php if ( is_active_sidebar( 'sidebar-1' ) && !is_singular('muhatu-case-study') ) { ?>
   <div class="col-lg-4 col-md-12">
      <aside id="sidebar" class="sidebar widget-area" role="complementary">
         <?php dynamic_sidebar( 'sidebar-1' ); ?>
      </aside> <!-- #sidebar -->
   </div><!-- Sidebar col end -->
<?php }

if(is_singular('muhatu-case-study') && is_active_sidebar( 'mh_case_study' )){
    ?>
    <div class="col-lg-4 col-md-12">
        <aside id="sidebar" class="sidebar widget-area" role="complementary">
            <?php dynamic_sidebar( 'mh_case_study' ); ?>
        </aside> <!-- #sidebar -->
    </div><!-- Sidebar col end -->
<?php
}

?>