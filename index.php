<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package PortalMuhatu
 */

get_header();

$blog_sidebar = muhatu_option('blog_sidebar');

$column = ($blog_sidebar == 1 || !is_active_sidebar('sidebar-1')) ? 'col-lg-12' : 'col-lg-8 col-md-12';

?>
<section class="news-events" id="news" role="main">
	<div class="container">
		<div class="section-content">
			<div class="row">
				<?php if($blog_sidebar == 2){
					get_sidebar();
				}  ?>

				<div class="<?php echo esc_attr($column);?>">
					<?php if ( have_posts() ) : ?>

						<?php while ( have_posts() ) : the_post(); ?>
							<?php 
							/*
								* Include the Post-Type-specific template for the content.
								* If you want to override this in a child theme, then include a file
								* called content-___.php (where ___ is the Post Type name) and that will be used instead.
								*/
								get_template_part( 'template-parts/content', get_post_format() );
							?>
						<?php endwhile; ?>

						<?php get_template_part( 'template-parts/paginations/pagination', 'style1' ); ?>
					<?php else : ?>
						<?php get_template_part( 'template-parts/content', 'none' ); ?>
					<?php endif; ?>
				</div><!-- .col-md-8 -->

			<?php if($blog_sidebar == 3){
					get_sidebar();
				}  ?>
			</div><!-- .row -->
		</div><!-- .section-content -->
	</div><!-- .container -->
</section><!-- #main-content -->
<?php get_footer(); ?>

