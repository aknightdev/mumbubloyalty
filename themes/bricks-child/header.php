<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php do_action( 'bricks_meta_tags' ); ?>
<?php wp_head(); ?>
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/custom-styles.css?ver=<?php echo time(); ?>">
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/responsive.css?ver=<?php echo time(); ?>">
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/owl.carousel.min.css">
 <link rel="stylesheet"  href="<?php echo get_stylesheet_directory_uri(); ?>/css/lightslider.css"/>
	<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/lightslider.js"></script> 
	<script>
		jQuery(document).ready(function() {
	    jQuery('#image-gallery').lightSlider({
	        gallery:true,
	        item:1,
	        thumbItem:4,
	        slideMargin: 0,
	        galleryMargin:14,
	        thumbMargin:14,
	        speed:500,
	        auto:true,
	        loop:true,
	        onSliderLoad: function() {
	            jQuery('#image-gallery').removeClass('cS-hidden');
	        },
	        responsive : [
		      {
		        breakpoint:1200,
		        settings: {
		          thumbItem:4,
		          galleryMargin:10,
	        		thumbMargin:10,
		        }
		      },
		      {
		        breakpoint:1000,
		        settings: {
		          thumbItem:4,
		          galleryMargin:10,
	        		thumbMargin:10,
		        }
		      },
		      {
		        breakpoint:700,
		        settings: {
		          thumbItem:3,
		          galleryMargin:0,
	        		thumbMargin:0,
		        }
		      }
		    ]
	    });
		});
	</script>
<!-- Facebook Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window,document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
 fbq('init', '689126359240275'); 
fbq('track', 'PageView');
</script>
<noscript>
 <img height="1" width="1" 
src="https://www.facebook.com/tr?id=689126359240275&ev=PageView
&noscript=1"/>
</noscript>
<!-- End Facebook Pixel Code -->
</head>

<?php
do_action( 'bricks_body' );

do_action( 'bricks_before_site_wrapper' );

do_action( 'bricks_before_header' );

do_action( 'render_header' );

do_action( 'bricks_after_header' );
