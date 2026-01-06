<?php
$banner_title  = get_the_title();
$banner_image  = '';
$banner_overlay = muhatu_option('show_page_banner_overlay', 'yes');

$page_show_banner      = muhatu_option('page_show_banner', 'yes');
$page_meta_show_banner = muhatu_meta_option( get_the_ID(), 'page_meta_show_banner', 'yes');

if ( $page_show_banner !== 'yes' || $page_meta_show_banner !== 'yes' ) {
    return;
}

$page_banner_title       = muhatu_option('page_banner_title', '');
$page_banner_title_color = muhatu_option('page_banner_title_color', '#FFFFFF');
$page_show_breadcrumb    = muhatu_option('page_show_breadcrumb', 'yes');
$banner_overlay_color    = muhatu_option('page_banner_overlay_color', 'rgba(0,0,0,.35)');

$banner_page_image = muhatu_option('banner_page_image');
$meta_image        = muhatu_meta_option( get_the_ID(), 'header_image' );

// Title priority
if ( muhatu_meta_option( get_the_ID(), 'header_title' ) !== '' ) {
    $banner_title = muhatu_meta_option( get_the_ID(), 'header_title' );
} elseif ( $page_banner_title !== '' ) {
    $banner_title = $page_banner_title;
}

// Image priority
if ( is_numeric( $meta_image ) ) {
    $banner_image = wp_get_attachment_image_url( $meta_image, 'full' );
} elseif ( is_numeric( $banner_page_image ) ) {
    $banner_image = wp_get_attachment_image_url( $banner_page_image, 'full' );
} else {
    $banner_image = MUHATU_IMG . '/banner/banner-muhatu.png';
}

$banner_style = $banner_image ? 'style="background-image:url('.esc_url($banner_image).');"' : '';
?>

<section class="xs-jumbotron xs-innner-page-banner d-flex align-items-center <?php echo esc_attr($banner_image == ''?'banner-solid':'banner-bg'); ?>" <?php echo wp_kses_post( $banner_style ); ?>>
    <?php if ($banner_overlay === 'yes') {
        $banner_overlay_color = "";
		if ( !$banner_overlay_color ) {
			$banner_overlay_color = muhatu_option("page_banner_overlay_color",
    'rgba(0,0,0,.35)');
		}
        ?>
    <div class="xs-solid-overlay" style="background-color: <?php echo esc_attr($banner_overlay_color === '' ? 'rgba(0,0,0,.35)' : $banner_overlay_color); ?>"></div>
    <?php }; ?>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="xs-jumbotron-content-wraper text-center">
                    <h1 class="xs-jumbotron-title" style="color: <?php echo esc_attr($page_banner_title_color === '' ? '#FFFFFF' : $page_banner_title_color); ?>">
                        <?php
                        if(is_archive()){
                            the_archive_title();
                        } elseif (is_single() ){
                            the_title();
                        } else {
                            echo wp_kses_post( $banner_title );
                        }
                        ?>
                    </h1>
                    <?php
                    if( $page_show_breadcrumb === 'yes' ){
                        muhatu_get_breadcrumbs(" / ");
                    } elseif ( $page_meta_show_breadcumb === 'yes' ){
                        muhatu_get_breadcrumbs(" / ");
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>