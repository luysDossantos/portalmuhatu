<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package PortalMuhatu
 */

get_header();

$blog_sidebar = muhatu_option('blog_sidebar',1);
$column = ($blog_sidebar == 1 || !is_active_sidebar('sidebar-1')) ? 'col-lg-12' : 'col-lg-8 col-md-12';

?>
<div id="main-content" class="main-container blog-single"  role="main">
    <div class="container">
        <div class="row">
          <?php if($blog_sidebar == 2){
				    get_sidebar();
			    }  ?>
          <div class="<?php echo esc_attr($column);?>">
            <div class="news-events-details">
							<?php
								while ( have_posts() ) :
									the_post();

									get_template_part( 'template-parts/content', 'single' );
                  
                  muhatu_post_nav();
              ?>
              <?php get_template_part( 'template-parts/post-parts/part', 'related-post' ); ?>
              <?php get_template_part( 'template-parts/post-parts/part', 'author' ); ?>
              <?php
                comments_template();
              ?>
				      <?php endwhile; ?>
            </div> <!-- .col-md-8 -->
            <?php if($blog_sidebar == 3){
				      get_sidebar();
			      }  ?>

        </div> <!-- .row -->
    </div> <!-- .container -->
</div> <!--#main-content -->
<?php get_footer(); ?>

