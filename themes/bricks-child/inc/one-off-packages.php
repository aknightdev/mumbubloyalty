<div class="sgpkg_row plan_row">
	<?php
	$drawpacks = [];
	$is_dethere=false;
	$sel_packs = [];

	$dps = get_field('packages');



	if($dps){
		foreach($dps as $dp){
			$drawpacks[$dp['package']]=$dp;
			$sel_packs[] = $dp['package'];
		} 
	}

	$packages = get_posts(['post_type'=>'packages','numberposts'=>-1, 'orderby'=> 'ID', 'order'=>'ASC', 'post__in'=>$sel_packs]);

	$half_price = isset($_REQUEST['half']) && $_REQUEST['half']==1?'&half=1':'';

	if (isset($_SESSION['justpaid']) && (int)$_SESSION['justpaid'] && isset($_REQUEST['half'])) {
		$paid_package = get_post_meta($_SESSION['justpaid'],'package_id',true);
	}

	foreach ($packages as $package) {
		$entries = isset($drawpacks[$package->ID]) && (int)$drawpacks[$package->ID]['entries']>0?$drawpacks[$package->ID]['entries']:get_field('entries',$package); 
		$price = isset($drawpacks[$package->ID]) && (int)$drawpacks[$package->ID]['price']>0?$drawpacks[$package->ID]['price']:get_field('price',$package);
		$discount_price = isset($drawpacks[$package->ID]) && (int)$drawpacks[$package->ID]['discount_price']>0?$drawpacks[$package->ID]['discount_price']:0;
		$popular = isset($drawpacks[$package->ID])?$drawpacks[$package->ID]['popular']:get_field('popular',$package);
		$double_entry = isset($drawpacks[$package->ID])?$drawpacks[$package->ID]['double_entry']:get_field('double_entry',$package);
		$weeks = isset($drawpacks[$package->ID]) && !empty($drawpacks[$package->ID]['weeks'])?$drawpacks[$package->ID]['weeks']:get_field('weeks',$package);
		$best_value = isset($drawpacks[$package->ID]) && !empty($drawpacks[$package->ID]['best_value'])?$drawpacks[$package->ID]['best_value']:get_field('best_value',$package);
		// $entries_text = $double_entry?$entries.'+'.$entries:$entries;
		$entries_text = $double_entry?$entries.' x 2':$entries;
		if($double_entry) $is_dethere=true;
		?>
		<div class="sgpkg_col<?php if($best_value){echo ' bv_badge';} ?>">	
			<div class="sgpkg_grid">
				<?php /*if($best_value){ ?>
				<div class="shine_div">&nbsp;</div>
				<?php }*/ ?> 

				<div class="pl_price">
					<div class="pkg_label"><h2><?php echo $package->post_title;?></h2></div>

					<?php if($popular){ ?>
					<div class="sgpkg_badge mostvalue">Most Popular</div>
					<?php } if($best_value){ ?>
					<div class="sgpkg_badge bestvalue">Best Value</div>
					<?php } ?> 

					<h3 <?php if($double_entry) echo 'style="text-decoration: line-through;"'; ?>> <?php echo '<strong>'.$entries.' X </strong>'; echo $entries>1?' Entries':' Entry';?> </h3>
					<?php if($double_entry){ ?>
					<h3> <?php echo '<strong>'.($entries*2).'</strong> X '; echo ($entries*2)>1?' Entries':' Entry';?> </h3>
					<?php } ?>
					<h4> <?php
					if ($discount_price) {
					echo '<span class="old_price">$'.number_format($price,2).'</span> <span class="price">$'.number_format($discount_price,2).'</span>';
					}
					else echo '$'.number_format($price,2);
					?>
					</h4>
					<?php if($package->post_content){ ?>
					<p><?php echo strip_tags($package->post_content);?></p>
					<?php } ?>
				</div>
				<div class="pl_des"> 
					<?php echo str_replace('{ENTRIES}',$entries_text,get_field('inclusions',$package->ID)); ?>

					<?php
						if ($double_entry) {
							$button_text = 'Get Double Entries';
						} else {
							if(isset($drawpacks[$package->ID]) && !empty($drawpacks[$package->ID]['button_text'])){
								$button_text = $drawpacks[$package->ID]['button_text'];
							} else {
								$button_text = 'Get Entries';
							}
						}
					?>
				</div>
				<?php if(isset($drawpacks[$package->ID]) && $drawpacks[$package->ID]['enable']  && !get_field('entries_closed')){ ?>

					<?php
						global $wpdb;
						$raffle = get_the_ID();
						$drawpacks = []; $dps = get_field('packages',$raffle->ID); if($dps) foreach($dps as $dp) $drawpacks[$dp['package']]=$dp;
						$package = get_post($package->ID);
						$price = isset($drawpacks[$package->ID]) && $drawpacks[$package->ID]['price']>0?$drawpacks[$package->ID]['price']:get_field('price',$package);

						$old_price = isset($drawpacks[$package->ID]) && $drawpacks[$package->ID]['discount_price']>0?$price:'';

						$price = isset($drawpacks[$package->ID]) && $drawpacks[$package->ID]['discount_price']>0?$drawpacks[$package->ID]['discount_price']:$price;
						$actual_price = $price;
						$discount_amount = 0;

						if (isset($_SESSION['justpaid']) && (int)$_SESSION['justpaid'] && isset($_REQUEST['half'])) {
							$paid_package = get_post_meta($_SESSION['justpaid'],'package_id',true);

							if ($paid_package==$package->ID) {
								$price = round($price/2,2);
							}
						}

						$discount_value = 0;

						if (isset($_SESSION['justpaid']) && (int)$_SESSION['justpaid'] && isset($_REQUEST['half'])) {

							$price_value = '$'.number_format($actual_price,2);
							$discount_value = number_format($price,2);

						} else {

							$price_value = '';

							if ($old_price){

								$price_value .= '<span class="old_price">$'.number_format($old_price,2).'</span>';
								
							}

							$price_value .= '$'.number_format($price,2);

						}

						$total_value = '';

						if ($old_price){

							$total_value .= '<span class="old_price">$'.number_format($old_price,2).'</span>';
						}

						$total_value .= '$'.number_format($price,2);
					?>


					<!-- <a href="javascript:void(0);" onclick="loadSignupData(<?php echo $package->ID;?>,'one-off-payment',<?php echo get_the_ID();?>);" class="sgpkgbtns">
						<?php echo $button_text; ?>
					</a> -->

					<a href="javascript:void(0);" onclick="loadOneOffSignupData(<?php echo get_the_ID();?>,<?php echo $package->ID;?>,<?php echo $price-$discount_amount;?>,<?php echo $price-$discount_amount;?>,'<?php echo get_the_title($package->ID); ?>','<?php echo $price_value; ?>','<?php echo $discount_value; ?>','<?php echo $total_value; ?>','<?php echo $price; ?>',0);" class="sgpkgbtns">
						<?php echo $button_text; ?>
					</a>

					<?php /*} else {*/ ?>
					<!-- <a class="sgpkg_btn2"><?php echo $button_text; ?></a> -->
				<?php } ?>
			</div>
		</div>
		<?php //}
	}
	?>
</div>