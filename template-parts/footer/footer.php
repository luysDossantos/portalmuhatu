   <?php
      $back_to_top = muhatu_option('back_to_top');

   ?>

   	<footer class="footer section">
    	<div class="section-content">
      		<div class="footer-container">
        		<div class="row">
					<div class="col-md-3 col-sm-6">
						<?php if ( is_active_sidebar( 'footer-area1' ) ) { 
							dynamic_sidebar('footer-area1');
						} ?>
					</div>
					<div class="col-md-3 col-sm-6">
						<?php if ( is_active_sidebar( 'footer-area2' ) ) { 
							dynamic_sidebar('footer-area2');
						} ?>
					</div>
					<div class="col-md-3 col-sm-6">
						<?php if ( is_active_sidebar( 'footer-area3' ) ) { 
							dynamic_sidebar('footer-area3');
						} ?>
					</div>
					<div class="col-md-3 col-sm-6">
						<?php if ( is_active_sidebar( 'footer-area4' ) ) { 
						dynamic_sidebar('footer-area4');
						} ?>
					</div>
        		</div>
      		</div>

      		<div class="footer-bottom">
				<p><?php echo wp_kses_post(get_theme_mod('muhatu_footer_copyright')); ?></p>

				<div class="footer-policies">
				<?php echo wp_kses_post(get_theme_mod('muhatu_footer_policies')); ?>
				</div>
			</div>
    	</div>
  	</footer>
  <!-- end footer -->
   <?php if($back_to_top=="yes"): ?>
      <div class="back_to_top">
         <a href="#" class="fa fa-angle-up" aria-hidden="true"></a>
      </div>
   <?php endif; ?>
