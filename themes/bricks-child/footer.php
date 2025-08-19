<?php
namespace Bricks;

do_action( 'bricks_before_footer' );

do_action( 'render_footer' );

do_action( 'bricks_after_footer' );

do_action( 'bricks_after_site_wrapper' );

wp_footer();

?>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/owl.carousel.js"></script>
<script type="text/javascript">
		jQuery(document).ready(function() {
		       jQuery('.winner-images').addClass('owl-carousel');
            jQuery('.winner-images	').owlCarousel({
		        loop: true,
		        dots:true,
		        nav:false,
		        touchDrag:true,
		        mouseDrag:true,
		        autoplay: true,
		        slideSpeed: 2000,
		        items:3,
		        margin:25,
		        	responsive: {
				      0: {
			            items:1,
			            margin:5
			          },
			          600: {
			            items: 2
			          },
			          900: {
			            items:3
			          },
			          1000:{
			          	 items:3
			          } 
			        }	
		    	});
		  });

		jQuery(document).ready(function() {
        var owl = jQuery('#prize-slider');
        owl.owlCarousel({
          loop: true,
          dots:true, 
          nav:false,
          touchDrag:true,
          mouseDrag:true,
          autoplay:true,
          autoplayTimeout:5000,
          responsive: {
            0: {
              items: 1
            },
            480: {
              items: 2
            },
            900: {
              items: 2
            },
            1000: {
              items: 3
            },
            1200: {
              items: 3
            }
          }
        })
       });



		 jQuery(document).ready(function(){
        jQuery('.evepr_row').addClass('owl-carousel');
        jQuery('.evepr_row').owlCarousel({
              loop: false,
              dots:false, 
              nav:true,
              touchDrag:true,
              mouseDrag:true, 
              autoplay: true, 
              smartSpeed: 1000,
              items:3,
              margin:30,
              responsive: {
                    
                    0: {
                      items:1
                    },
                    534:{
                        items:2
                    },
                    768: {
                      items:2
                    },
                  992: {
                      items:3
                    }
                   
              }
         })
          });

      // model
      var elements = jQuery('.modal-overlay, .modal');
      jQuery('.brndlogo').click(function(){
          elements.addClass('active');
      });
      jQuery('.close-modal').click(function(){
          elements.removeClass('active');
      });

    jQuery('.why_sec a[href="#"]').click(function() {
        jQuery('html, body').animate({
            scrollTop: jQuery("#brx-header").offset().top
        }, 1000);
      });

    if(jQuery('.evepr_row .upceve_grid').length==0) jQuery('.upcoming-sec').hide();
		 
</script>

 <?php 
    global $post;
    if( $post->ID == 4688) { ?>
      <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", () => {
             function counter(id, start, end, duration) {
              let obj = document.getElementById(id),
               current = start,
               range = end - start,
               increment = end > start ? 1 : -1,
               step = Math.abs(Math.floor(duration / range)),
               timer = setInterval(() => {
                current += increment;
                obj.textContent = current;
                if (current == end) {
                 clearInterval(timer);
                }
               }, step);
             }
             counter("count1", 0, 110, 3000);
             counter("count2", 0, 30, 2500); 
            });
     </script>

    <?php } ?>
    <?php if(is_page( 'member-discounts' )){ ?>
    <script type="text/javascript">
      jQuery(document).ready(function(){
        jQuery(document).on('click','a[href="#cn-top"]',function(e){
          e.preventDefault();
          jQuery(jQuery(this).closest('.modal')).animate({ scrollTop: 0 },'slow');
        });
      });
    </script>
    <?php } ?>
<?php if (isset($_SESSION['pixelsess']) && !empty($_SESSION['pixelsess'])) { $extrack = explode("_", $_SESSION['pixelsess']); ?>
<script type="text/javascript">
  jQuery(document).ready(function(){
    jQuery.post('/wp-admin/admin-ajax.php?timestamp='+(new Date().getTime()),{action:'verify_purchase'},function(data){
      if(data.status=='success'){
        fbq('track', 'Purchase',
          {
            value: <?php echo (float)$extrack[1]; ?>,
            currency: 'AUD',
            contents: [
              {
                id: '<?php echo $extrack[0]; ?>',
                quantity: 1
              }
            ],
            content_type: 'product',
            delivery_category: 'in_store'
          }
        );
      }
    });
  });
</script>
<?php } ?>
<script type="text/javascript">fbq('set', 'autoConfig', false, '689126359240275')</script>
<?php

echo '</body>';
echo '</html>';
