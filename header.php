<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package PortalMuhatu
 */

$portalmuhatu_description = get_bloginfo( 'description', 'display' );

$muhatu_header_login_button_link   = get_theme_mod('muhatu_header_login_button_link','muhatu');
$muhatu_header_login_button_target = get_theme_mod('muhatu_header_login_button_target',0);
$redes_sociais_link_target         = get_theme_mod('redes_sociais_link_target',0);
$target                            = $redes_sociais_link_target ? " target='_blank' rel='noopener noreferrer'" : "";

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'portalmuhatu' ); ?></a>
		<!-- Scroll-top -->
		<button class="scroll-top scroll-to-target" data-target="html">
			<i class="fa fa-arrow-up"></i>
		</button>
		<!-- Scroll-top-end-->
		<div class="landing-page">
			
			<header class="header section">
				<div id="sticky-header" class="section-content">
					<!-- Logo -->
					<div class="logo-header">
						<?php
							the_custom_logo();
							if ( is_front_page() && is_home() ) : ?>
								<h1 class="site-title">
									<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
								</h1>
								<?php
							else : ?>
								<p class="site-title">
									<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
								</p>
								<?php
							endif;
							if ( $portalmuhatu_description || is_customize_preview() ) : ?>
								<p class="site-description"><?php echo $portalmuhatu_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
							<?php endif; 
						?>
					</div>

					<!-- Conteúdo Topo -->
					<div class="header-content">
						<div class="content-top">
							<div class="info-tel">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/phone-plus.svg" alt="">
								<span>
									<?php $header_phone = get_theme_mod('header_phone','(+244) 940 222 222');
									if( !empty($header_phone) ): echo $header_phone;
									endif; ?>
								</span>
							</div>

							<div class="action-user">
								<a href="<?php echo esc_url($muhatu_header_login_button_link); ?>" <?php if( $muhatu_header_login_button_target ) { echo "target='_blank'"; }?> class="login-link">
									<?php $muhatu_header_login_button = get_theme_mod('muhatu_header_login_button','Login User');
									if( !empty($muhatu_header_login_button) ): echo esc_html($muhatu_header_login_button);
									endif; ?>
								</a>
								<div class="language">
									<?php
									echo do_shortcode('[gtranslate]');
									?>
								</div>
							</div>
						</div>

						<!-- Conteúdo Inferior -->
						<div class="content-bottom">
							<!-- Redes sociais -->
							<div class="menu-area__inner">
								<div class="social-links">
									<?php foreach (['facebook','instagram','twitter','linkedin'] as $rede): 
										$url = get_theme_mod("social_{$rede}", '');
										if ($url): ?>
											<a href="<?php echo esc_url($url); ?>"<?php echo $target; ?>>
												<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/<?php echo $rede; ?>.svg" alt="<?php echo ucfirst($rede); ?>">
											</a>
										<?php endif; 
									endforeach; ?>
								</div>
								<div class="mobile-nav-toggler"><i class="fa fa-bars"></i></div>

								<!-- Menu desktop -->
								<nav class="main-nav">
									<?php
									 get_template_part( 'template-parts/navigations/nav', 'primary' );
									?>
								</nav>
							</div>

							<!-- Mobile Menu -->
							<div class="mobile-menu">
								<nav class="menu-box">
									<div class="close-btn"><i class="fa fa-times"></i></div>
									<div class="nav-logo">
										<?php
											the_custom_logo();
											if ( is_front_page() && is_home() ) : ?>
												<h1 class="site-title">
													<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
												</h1>
												<?php
											else : ?>
												<p class="site-title">
													<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
												</p>
												<?php
											endif;
											if ( $portalmuhatu_description || is_customize_preview() ) : ?>
												<p class="site-description"><?php echo $portalmuhatu_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
											<?php endif; 
										?>
									</div>
									<div class="menu-outer"></div>
									<div class="contact-info">
										<div class="icon-box">
											<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/phone-plus.svg" alt="">
										</div>
										<p><?php echo esc_html(get_theme_mod('header_phone','(+244) 940 222 222')); ?></p>
									</div>
									<div class="social-links">
										<ul class="clearfix list-wrap">
											<?php foreach (['facebook','instagram','twitter','linkedin'] as $rede): 
												$url = get_theme_mod("social_{$rede}", '');
												if ($url): ?>
													<li>
														<a href="<?php echo esc_url($url); ?>"<?php echo $target; ?>>
															<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/<?php echo $rede; ?>.svg" alt="<?php echo ucfirst($rede); ?>">
														</a>
													</li>
												<?php endif; 
											endforeach; ?>
										</ul>
									</div>
								</nav>
							</div>
							<div class="menu-backdrop"></div>
						</div>
					</div>
				</div>
			</header>
			<?php muhatu_page_title_layout(); ?>