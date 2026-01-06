<?php
/**
 * Template part for displaying posts in loop
 *
 *
 * @package Portalmuhatu
 */
?>

 <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <?php if (has_post_thumbnail()) {
		echo '<div class="news-events-details-img">'; ?>
			<?php
				$post_thumbnail_url = portalmuhatu_post_thumbnail();
				if ( !empty( $post_thumbnail_url ) ) {
				
				if ( is_home() && ! is_front_page() ) :?>
					<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute();?>" >
						<?php echo $post_thumbnail_url; ?>
					</a>
				<?php
				endif;
			} ?>
		<?php echo '</div>';
	} ?>
    <div class="news-events-details-content">
        <h1 class="news-events-details-title"><?php the_title(); ?></h1>
        <div class="post-meta">
            <span class="post-category"> <?php the_category(', '); ?></span> |
            <span class="post-date"><i class="fa fa-calendar"></i> <?php echo get_the_date(); ?></span> |
            <span class="post-author"><i class="fa fa-user"></i> <?php the_author(); ?></span>
        </div>
        <div class="post-content">
			<p><?php echo the_excerpt(); ?></p>
        </div>
    </div>
    
</article>
<!-- #post-<?php the_ID(); ?> -->
