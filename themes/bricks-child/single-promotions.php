<?php
/**
* The template for displaying all single posts
*
* @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
*
* @package WordPress
* @subpackage Twenty_Twenty_One
* @since Twenty Twenty-One 1.0
*/
unset($_SESSION['showoffer']); if (isset($_SESSION['justpaid'])) unset($_SESSION['justpaid']);
get_header('new');?>
<?php $tc_data = get_field('terms_and_conditions'); ?>
<input type="hidden" name="tc_data" id="tc_data" value="<?php echo htmlentities( $tc_data ) ?>">
<style type="text/css">
#promotionsslider_big.owl-carousel .animated { 
animation-duration: 5000ms;
animation-fill-mode: both; 
}
</style>
<?php 
$raffle_status = '';
$draw_date = get_field('date').' '.get_field('time');
$date1=date_create(current_time( 'Y-m-d H:i:s' ));
$date2=date_create($draw_date);
$diff=date_diff($date1,$date2);
$date = new DateTime($draw_date);
$now = new DateTime(current_time( 'Y-m-d H:i:s' ));
if(get_field('go_live') && ($date > $now) && (get_field('show_button') == 'Yes') && !get_field('entries_closed')){
$raffle_status = 'active';
} elseif(($date < $now) || get_field('entries_closed') || (get_field('show_button') != 'Yes')) {
$raffle_status = 'closed';
} else {
$raffle_status = 'upcoming';
}
?>
</div>
<div class="spr_top">
<div class="sp_container">

<div class="wtsgs_ttl">
<?php if(get_field('win_this_text')){ ?>
<h2><?php echo get_field('win_this_text'); ?></h2>
<?php } else { ?>
<h2>WIN THIS STYLE BUNDLE</h2>
<?php } ?>
</div>

<div class="sprt_inner">
	<div class="spr_left">
		<?php if (get_field('vip_draw') == 'Yes') { ?>
			<div class="vip_label">
				<p>VIP only draw</p>
			</div>
		<?php } ?>
		<?php $gallery = get_field('gallery'); ?>
		<?php if ($gallery) { foreach($gallery as $gal){ ?>
			<img src="<?php echo wp_get_attachment_image_src($gal['image'],'img_1000_1000')[0];?>" style="display: none !important;" />
		<?php } } ?>
		<ul id="image-gallery" class="gallery list-unstyled cS-hidden">
			<?php if ($gallery) { foreach($gallery as $gal){ ?>
				<li data-thumb="<?php echo wp_get_attachment_image_src($gal['image'],'img_120_120')[0];?>"> 
					<img src="<?php echo wp_get_attachment_image_src($gal['image'],'img_1000_1000')[0];?>" id="imageZoomExtra" />
				</li>
			<?php } } ?>
		</ul>
	</div>
	<div class="spr_right">
		<h3><?php the_title(); ?></h3>
		<?php //if($raffle_status == 'active'){ ?>
		<?php if(get_field('capped_text')){ ?>
		<h4><?php echo get_field('capped_text'); ?></h4>
		<?php } ?>
		<h6>Closing Date: <?php echo date("j",strtotime(get_field('date'))).'<sup>'.date("S",strtotime(get_field('date'))).'</sup> of '.date("F, Y",strtotime(get_field('date')));?></h6>
		<?php //} ?>
		<?php if(get_field('prize_amount')){ ?>
		<h5>Valued at $<?php echo number_format(get_field('prize_amount'),0); ?></h5>
		<?php } ?>
		<?php //if($raffle_status == 'active'){ ?>
		<div class="prm_desc">
		<?php the_content(); ?>
		</div>
		<?php if (get_field('enable_draw_closes_text') == 'Yes') { ?>
		<div class="drw_close">
		Draw Closes: <?php echo date("j",strtotime(get_field('date'))).'<sup>'.date("S",strtotime(get_field('date'))).'</sup> of '.date("F, Y",strtotime(get_field('date')));?>. <br />Winner Drawn: <?php echo date("j",strtotime(get_field('winner_drawn'))).'<sup>'.date("S",strtotime(get_field('winner_drawn'))).'</sup> of '.date("F, Y",strtotime(get_field('winner_drawn')));?>.
		</div>
		<?php } ?>
		<?php if (get_field('enable_draw_countdown_timer') == 'Yes') { ?>
		<div class="prm_coundown coundown_block">
		<ul id="demo<?php echo get_the_ID(); ?>">
		<li><div class="circle days"></div> <span>Days</span> </li>
		<li><div class="circle hours"></div> <span>Hrs</span> </li>
		<li><div class="circle minutes"></div> <span>Mins</span> </li>
		<li><div class="circle seconds"></div> <span>Secs</span> </li>
		</ul>
		</div>
		<?php } ?>
		<?php //} ?>
		<?php if( get_field('licenses_numbers') ): ?>
		<div class="lcen_num">
		<p>Licenses: <?php the_field('licenses_numbers'); ?></p>
		</div>
		<?php endif; ?>
		<?php if( get_field('win_text') ): ?>
		<div class="lcen_num win_txt">
		<p><?php the_field('win_text'); ?></p>
		</div>
		<?php endif; ?>
		<?php if( get_field('limited_entrants_content') ): ?>
		<div class="limted_line">
		<p><?php the_field('limited_entrants_content'); ?></p>
		</div>
		<?php endif; ?>
		<?php if(get_field('terms_and_conditions')){ ?>
		<div class="tc_link" data-popup-id="537074"> <a href="javascript:void(0)">Terms &amp; Conditions</a></div>
		<?php } ?>
	</div>
</div>
</div>
</div>
<?php
/*$purchased_entries = count(get_posts(['post_type'=>'entries','numberposts'=>-1,'meta_key'=>'raffle_id','meta_value'=>get_the_ID()]));
$entries_limit = get_field('entries_limit');
$remaining_entries = $entries_limit - $purchased_entries;*/
if (strtotime(get_field('date').' '.get_field('time'))>current_time( 'timestamp' )) {
?>
<div class="prc_sec sgprmpkg_sec" id="sgprmpkg_sec">
<div class="sp_container">
<?php if (!get_field('vip_draw')) { ?>
<div id="nonvip_pkg">
<!-- <div class="plans_shape">
<img src="<?php echo get_stylesheet_directory_uri();?>/assets/img/vip-ticket-icon.png">
</div> -->
<h2 class="sec_heading">Choose your access</h2>


<?php get_template_part( 'inc/one-off-packages' ); ?>


<div class="cya_bot">
<h4>Want to be in the draw for every giveaway?</h4>
<a href="/sign-up/">Become a VIP today</a>
</div>
</div>
<?php } ?>

<?php if (get_field('vip_draw')) { ?>
<?php get_template_part( 'inc/vip-packages' ); ?>

<?php } ?>
</div>
</div>

<div class="sgprmspec_sec">
<div class="sp_container">
<div class="spec_col">
<div class="sgspec_info">
<h2>Finer Details</h2>
<div class="sgspec_block">
<?php if( have_rows('specifications') ): ?>

<?php while( have_rows('specifications') ): the_row(); 
?>
<div><?php the_sub_field('specifications_cont'); ?></div>

<?php endwhile; ?>

<?php endif; ?>
</div>
</div>
</div>
<?php if (!get_field('hide_also_includes_section')){ ?>
<div class="spec_col">
<div class="sgspec_inc"> 
<?php echo get_field('includes');?>
</div>
</div>
<?php } ?>


</div>

</div>

<div class="sprevwin_sec prizewi_sec prizewi_sec_sgup ">
<div class="sp_container">
<h2>PREVIOUS WINNERS</h2>
<?php echo do_shortcode( '[previous-winners]' ); ?>
</div>

</div>

<div class="sgprmdraw_sec">
<div class="sp_container">
<div class="spdra_col1">
<div class="spdr_img">
<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/draw_img.png"> 
</div>
</div>
<div class="spdra_col2">
<h2 class="sec_heading">THE <strong>DRAW</strong></h2>
<?php echo get_field('description');?>
<ul>
<li class="drw_date">Date: <?php echo date("d/m/Y",strtotime(get_field('winner_drawn')));?></li>
<li class="drw_time">Time: <?php echo date("h:i A",strtotime(get_field('draw_time')));?></li>
<li class="drw_loc">Location: <?php echo get_field('location');?></li>
</ul>
<!-- <a href="#sgprmpkg_sec" class="ent_button">Get Entries</a> -->
</div>
</div>
</div>

<div class="sgprmfaq_sec">
<h2 class="sec_heading">MUMBUB FAQ'S</h2>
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
</div>



<?php } ?>
<div>
<div class="sprevwin_sec">
<?php echo do_shortcode('[instagram-feed feed=2]'); ?>
</div>

<?php if (get_field('vip_draw')) { ?>

	<div id="pp_cnt">
		<?php include(PE_PLUGIN_DIR . '/inc/loyaltysignup.php'); ?>
	</div>

<?php } else { ?>

	<div id="pp_cnt">
		<?php include(PE_PLUGIN_DIR . '/inc/signup.php'); ?>
	</div>

<?php } ?>


<script type="text/javascript">
var t = 0;
var countDownDate = new Date("<?php echo date("m/d/Y",strtotime(get_field('date'))).' '.get_field('time');?>").getTime();
var x = setInterval(function() {
t++;
var now = new Date('<?php echo current_time( 'm/d/Y H:i:s' ); ?>').getTime()+(t*1000);
var distance = countDownDate - now;
var days = Math.floor(distance / (1000 * 60 * 60 * 24));
var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
var seconds = Math.floor((distance % (1000 * 60)) / 1000);
document.querySelector("#demo<?php echo get_the_ID(); ?> .days").innerHTML = days;
document.querySelector("#demo<?php echo get_the_ID(); ?> .hours").innerHTML = hours;
document.querySelector("#demo<?php echo get_the_ID(); ?> .minutes").innerHTML = minutes;
document.querySelector("#demo<?php echo get_the_ID(); ?> .seconds").innerHTML = seconds;
	if (distance < 0) {
		clearInterval(x);
		document.getElementById("demo<?php echo get_the_ID(); ?>").innerHTML = "<li class='rf_exp'>Closed</li>";
	}
}, 1000);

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
jQuery(document).ready(function(){
var tc_data = jQuery('input[name="tc_data"]').val();
jQuery('#rtc_loader').html(tc_data);
});
</script>
<?php get_footer();