<?php 
/**
 * Register/enqueue custom scripts and styles
 */
add_action( 'wp_enqueue_scripts', function() {
	// Enqueue your files on the canvas & frontend, not the builder panel. Otherwise custom CSS might affect builder)
	if ( ! bricks_is_builder_main() ) {
		wp_enqueue_style( 'bricks-child', get_stylesheet_uri(), ['bricks-frontend'], filemtime( get_stylesheet_directory() . '/style.css' ) );
	}
} );

/**
 * Register custom elements
 */
add_action( 'init', function() {
  $element_files = [
    __DIR__ . '/elements/title.php',
  ];

  foreach ( $element_files as $file ) {
    \Bricks\Elements::register_element( $file );
  }
}, 11 );

/**
 * Add text strings to builder
 */
add_filter( 'bricks/builder/i18n', function( $i18n ) {
  // For element category 'custom'
  $i18n['custom'] = esc_html__( 'Custom', 'bricks' );

  return $i18n;
} );

function promotions_func() {
  ob_start();
  get_template_part( 'inc/promotions' );
  $output = ob_get_clean();
  ob_flush();
  return $output;
}
add_shortcode( 'promotions', 'promotions_func' );

add_shortcode('giveaway_faqs','giveaway_faqs_func');
function giveaway_faqs_func(){
  ob_start();
  ?>
  
  <div>
    <?php $faqs = get_posts(['post_type'=>'faq','numberposts'=>-1]); foreach($faqs as $k=>$faq){?>
   <div class="faq_block">
    <div class="fq_title <?php if($k==0) ;?>">
      <h3><?php echo get_the_title($faq->ID);?></h3>
    </div>
    <div class="fq_content" style="<?php if($k==0) ;?>;">
        <?php echo apply_filters('the_content',$faq->post_content);?>
      </div>
  </div>
  <?php } ?>
  </div>
  <script>
    jQuery(document).ready(function() {
        jQuery(".faq_block .fq_title").on("click", function() {
        if (jQuery(this).hasClass("active")) {
          jQuery(this).removeClass("active");
          jQuery(this)
            .siblings(".fq_content")
            .slideUp(200);
        } else {
        jQuery(".faq_block .fq_title").removeClass("active");
            jQuery(this).addClass("active");
            jQuery(".fq_content").slideUp(200);
            jQuery(this)
              .siblings(".fq_content")
              .slideDown(200);
          }
        });
    });
  </script>
  <?php
  $output = ob_get_clean();
  ob_flush();
  return $output;
}


function previous_winners_func() {
  ob_start();
  get_template_part( 'inc/previous-winners' );
  $output = ob_get_clean();
  ob_flush();
  return $output;
}
add_shortcode( 'previous-winners', 'previous_winners_func' );

add_image_size('prm_thum',407,0,true);
add_image_size('upc_thum',380,0,true);
add_image_size('img_1000_1000',436,0,true);
add_image_size('img_120_120',120,0,true);



add_filter('show_admin_bar', function() {
    if (is_admin()) {
        return true; // Allow admin bar in the backend
    }
    
    // Disable admin bar on frontend for all users except administrators
    return current_user_can('administrator') ? true : false;
});
add_action('wp_ajax_nopriv_verify_purchase', 'verify_purchase_func');
add_action('wp_ajax_verify_purchase', 'verify_purchase_func');
function verify_purchase_func(){
  global $wpdb;
  $status = 'error';
  if (isset($_SESSION['pixelsess'])) {
    $status = 'success';
    $wpdb->query("INSERT INTO fb_purchases SET payment_info='".$_SESSION['pixelsess']."', `timestamp`='".$_GET['timestamp']."'");
    unset($_SESSION['pixelsess']); 
  }
  wp_send_json(['status'=>$status]);
  die();
}