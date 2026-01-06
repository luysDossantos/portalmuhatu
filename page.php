<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package PortalMuhatu
 */

get_header();

$blog_sidebar = muhatu_option('blog_sidebar',3);
//get_template_part( 'template-parts/banner/content', 'banner-page' );

$column = ($blog_sidebar == 1 || !is_active_sidebar('sidebar-1')) ? 'col-lg-10 mx-auto' : 'col-lg-8 col-md-12';

?>

<div id="main-content" class="main-container"  role="main">
    <div class="container">
        <div class="row">
			<?php if($blog_sidebar == 2){
				get_sidebar();
			  }  ?>
			<div class="<?php echo esc_attr($column);?>">
				<?php while ( have_posts() ) : the_post(); ?>
					<div class="single-content">

						<div class="entry-content">
							<?php get_template_part( 'template-parts/content', 'page' ); ?>
						</div> <!-- .entry-content -->
					</div>

					<?php 
						// If comments are open or we have at least one comment, load up the comment template.
						if (! is_front_page() && (comments_open() || get_comments_number() )) :
							comments_template();
						endif;
					?>
				<?php endwhile; ?>
            </div> <!-- .col-md-8 -->

            <?php if($blog_sidebar == 3){
				get_sidebar();
			  }  ?>
        </div> <!-- .row -->
    </div> <!-- .container -->
</div> <!--#main-content -->

<?php
get_footer();
?>