<?php $args = array();
$args['post_type'] = 'previous_winners';
$args['posts_per_page'] = -1;
$my_query = new WP_Query($args);
if($my_query->have_posts()){
?>  
<div class="owl-carousel owl-theme" id="prize-slider">
	<?php while ($my_query->have_posts()) : $my_query->the_post(); ?>
		<?php
			$raffle = get_field('raffle',get_the_ID());
			$user = get_field('participant');
			$user_info = $user?get_user_meta($user['ID']):[];
		?>
		 <div class="item">
			<div class="wn_user_user">
				<div class="wn_user_thumb">
					<?php
						if ( has_post_thumbnail() ) {
		                    echo '<div class="prevwin_img">'.get_the_post_thumbnail( get_the_ID(), 'medium' ).'</div>';
		                } else {
		                    echo '<img src="'.get_template_directory_uri().'/images/home-default.jpg" alt="" />';
		                }
					?>
				</div>				 
			</div>
		</div>
	<?php
	endwhile;
	wp_reset_query();
	?> 
</div>
<?php } 