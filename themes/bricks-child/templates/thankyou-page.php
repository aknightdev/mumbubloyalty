<?php
/*Template Name: Thankyou page Template*/
get_header('new');
$current_user = wp_get_current_user(); 
?>
<!-- <div class="page_title">
	<div class="container">
		<h1>Thank You</h1>
	</div>
</div> -->
<div class="thank_sec">
	<div class="page_wrap">
	<div>
		<?php if (isset($_SESSION['justpaid']) && (int)$_SESSION['justpaid']) { ?>
		<!-- <p>Do want to purchase the same package at half price?</p> -->
		<?php
		$raffle_id = get_post_meta($_SESSION['justpaid'],'raffle_id',true);
		$package_id = get_post_meta($_SESSION['justpaid'],'package_id',true);
		$raffle = get_post($raffle_id);
		$package = get_post($package_id);
		$drawpacks = []; $dps = get_field('packages',$raffle); if($dps) foreach($dps as $dp) $drawpacks[$dp['package']]=$dp;
		$price = isset($drawpacks[$package->ID]) && (int)$drawpacks[$package->ID]['price']>0?$drawpacks[$package->ID]['price']:get_field('price',$package);
		$price = isset($drawpacks[$package->ID]) && (int)$drawpacks[$package->ID]['discount_price']>0?$drawpacks[$package->ID]['discount_price']:$price;
		?>
		<div style="display: none;" class="spr_right"><h3><?php echo $raffle->post_title; ?></h3></div>
		<div class="page_title ga_banner">
			<div class="sp_container">
			<h1 style="text-align: center">Thank you for <strong>your support</strong></h1>
			<p>Your payment has been completed successfully</p> 
			<p>Don’t forget to check your spam or junk mailbox for your email confirmation</p>
			</div>
		</div>

		<!-- <div class="thn_content">
			<p><?php echo get_field('thank_you_message',$raffle); ?></p>
		</div> -->
		
		<div class="sp_container">

			<div class="dipa_sec">
				<div class="dispk_row">
					<?php the_field('discount_data',$raffle_id); ?>
				</div>	
			</div>

			<div class="onetime_row">
				 <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 622 246" width="622" height="246"><style>tspan{white-space:pre}.a{font-size: 72px;line-height: 52px;text-transform: uppercase;fill: #76858a;font-weight: 800;font-family: 'poppinsextrabold';}.b{font-size: 72px;line-height: 52px;text-transform: uppercase;fill: #e6bdbf;font-weight: 800;font-family: 'poppinsextrabold';}</style><text style="transform:matrix(1,0,0,1,10.5,63);paint-order:stroke fill markers;stroke:#fff;stroke-width: 20;stroke-linejoin: round;" ><tspan x="0" y="0" class="a">ONE TIME OFFER! 
</tspan></text><text style="transform:matrix(1,0,0,1,6,236.292);paint-order:stroke fill markers;stroke:#fff;stroke-width: 20;stroke-linejoin: round;" ><tspan x="0" y="0" class="a">DOUBLE CHANCE
</tspan></text><text style="transform:matrix(1,0,0,1,106.5,150);paint-order:stroke fill markers;stroke:#fff;stroke-width: 20;stroke-linejoin: round;" ><tspan x="0" y="0" class="b">HALF PRICE
</tspan></text></svg>


				<?php
					$mid_block_content = get_field('mid_block_content',$raffle);
					if (!empty($mid_block_content) && strpos($mid_block_content, '[package_name]') !== false) {
					    $mid_block_content = str_replace("[package_name]",$package->post_title,$mid_block_content);
					}
					if (!empty($mid_block_content) && strpos($mid_block_content, '[original_price]') !== false) {
					    $mid_block_content = str_replace("[original_price]","<span>WAS $".number_format($price,2)."</span>",$mid_block_content);
					}
				?>
				<?php //echo !empty($mid_block_content)?$mid_block_content:''; ?>
				<?php if (!empty($mid_block_content)) { echo $mid_block_content; } ?>

				<ul>
					<li><span class="strike">WAS: $<?php echo number_format($price,2);?></span></li>
					<li>NOW: $<?php echo number_format($price/2,2);?></li>
				</ul>

				
				 
				
				<div class="of_btn">

					<?php
						global $wpdb;
						$raffle = $raffle_id;
						$drawpacks = []; $dps = get_field('packages',$raffle->ID); if($dps) foreach($dps as $dp) $drawpacks[$dp['package']]=$dp;
						$package = get_post($package_id);
						$price = isset($drawpacks[$package->ID]) && $drawpacks[$package->ID]['price']>0?$drawpacks[$package->ID]['price']:get_field('price',$package);

						$old_price = isset($drawpacks[$package->ID]) && $drawpacks[$package->ID]['discount_price']>0?$price:'';

						$price = isset($drawpacks[$package->ID]) && $drawpacks[$package->ID]['discount_price']>0?$drawpacks[$package->ID]['discount_price']:$price;
						$actual_price = $price;
						$discount_amount = 0;


						$paid_package = get_post_meta($_SESSION['justpaid'],'package_id',true);

						if ($paid_package==$package->ID) {
							$price = round($price/2,2);
						}

						$discount_value = 0;

						$price_value = '$'.number_format($actual_price,2);
						$discount_value = number_format($price,2);

						$total_value = '';

						if ($old_price){

							$total_value .= '<span class="old_price">$'.number_format($old_price,2).'</span>';
						}

						$total_value .= '$'.number_format($price,2);
					?>

					<a onclick="loadOneOffSignupData(<?php echo $raffle_id;?>,<?php echo $package_id;?>,<?php echo $price-$discount_amount;?>,<?php echo $price-$discount_amount;?>,'<?php echo get_the_title($package->ID); ?>','<?php echo $price_value; ?>','<?php echo $discount_value; ?>','<?php echo $total_value; ?>','<?php echo $price; ?>','<?php echo round($price/2,2); ?>');" class="btn" href="javascript:void(0);<?php //echo site_url('sign-up-now/?preview=true&id='.$raffle_id.'&pid='.$package_id.'&half=1');?>">

					

						Yes, DOUBLE my chances!
						<!-- 
						<?php
							$yes_btn_txt = get_field('yes_button_text',$raffle);
							if (!empty($yes_btn_txt) && strpos($yes_btn_txt, '[package_name]') !== false) {
							    $yes_btn_txt = str_replace("[package_name]",$package->post_title,$yes_btn_txt);
							}
						?>
						<?php echo !empty($yes_btn_txt)?$yes_btn_txt:'Yes I want the '.$package->post_title.' sale'; ?> -->
					</a>
				</div>
				<div class="ofcheck_link">
					<?php
						$justpaid = $_SESSION['justpaid'];
						$_SESSION['showoffer'] = $justpaid;
						$user_id = get_post_meta($justpaid,'user_id',true);
					?>
					<a href="<?php echo site_url('/thank-you/?act=nothank'); ?>">
						<?php
							echo !empty(get_field('i_dont_want_link_text',$raffle))?get_field('i_dont_want_link_text',$raffle_id):"I don’t want this sale package – Complete Checkout";
						?>
					</a>
				</div>
			 	
			

			</div>

			 
			

			 

		</div>

		<div class="sgprmdraw_sec sgprmdraw_sec_th">
		<div class="sp_container">
			<div class="spdra_col2">
				<h2 class="sec_heading">THE <strong>DRAW</strong></h2>
				<?php echo get_field('description', $raffle); ?>
				<ul>
				<li class="drw_date">Date: <?php echo date("d/m/Y",strtotime(get_field('winner_drawn',$raffle))); ?></li>
				<li class="drw_time">Time: <?php echo date("h:i A",strtotime(get_field('draw_time',$raffle))); ?></li>
				<li class="drw_loc">Location: <?php echo get_field('location',$raffle); ?></li>
			</ul>
			</div>
			
				
				

			
		</div>
	</div>
		<a class="sgpkg_btn"></a>
		<?php } else if (isset($_SESSION['msg2']) || isset($_SESSION['msg'])) { ?>
			<div class="page_title thnk_title thank_full">
			<div class="min_container">
			<h1 style="text-align: center">Thank you for <strong>your support</strong></h1>
			<p>Your payment has been completed successfully</p>
			<?php unset($_SESSION['msg']);unset($_SESSION['msg2']);?>
			</div>
		</div>
		<?php } ?>
	</div>
</div>
</div>

<form method="post" id="nocard_register_form">
	<?php
		$justpaid = $_SESSION['justpaid'];
		$_SESSION['showoffer'] = $justpaid;
		$user_id = get_post_meta($justpaid,'user_id',true);
		$user = get_user_by('id',$user_id);
		$phone = get_user_meta( $user->ID,'phone',true);
		$state_id = get_user_meta( $user->ID,'state_id',true);
		$first_name = $user->first_name;
		$last_name = $user->last_name;
	?>
	<input type="hidden" name="email" value="<?php echo $user->user_email ?>">
	<input type="hidden" name="phone" value="<?php echo $phone ?>">
	<input type="hidden" name="first_name" value="<?php echo $first_name ?>">
	<input type="hidden" name="last_name" value="<?php echo $last_name ?>">
	<input type="hidden" name="state_id" value="<?php echo $state_id ?>">
	<input type="hidden" name="user_id" value="<?php echo $user_id ?>">
	<input type="hidden" name="btn_discountpay" value="1">
	<input type="hidden" name="raffle_id" value="<?php echo $raffle_id ?>">
	<input type="hidden" name="package_id" value="<?php echo $package_id ?>">
	<input type="hidden" name="half" value="1">
</form>

<div id="pp_cnt">
	<?php include(PE_PLUGIN_DIR . '/inc/signup.php'); ?>
</div>
<?php get_footer();?>