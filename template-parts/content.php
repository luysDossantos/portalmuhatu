<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package PortalMuhatu
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<div class="news-events-content">
	<!-- Left Column: News -->
    <div class="news-list">
        <div class="news-item">
            <div class="news-image">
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
            </div>
            <div class="news-details">
                <article>
                    <span class="news-tag"><?php the_category(', '); ?></span>
                    <span class="news-date"><i class="fa fa-calendar"></i> <?php echo get_the_date(); ?></span>
                </article>
                <h3><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h3>
                <p><?php echo muhatu_excerpt( 40, null );?></p>
                <a href="<?php the_permalink(); ?>" class="btn-view-more">Ler mais <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>
</article><!-- #post-<?php the_ID(); ?> -->

