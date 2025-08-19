<div id="vip_pakg">

<!-- <div class="plans_shape">
<img src="<?php echo get_stylesheet_directory_uri();?>/assets/img/vip-ticket-icon.png">
</div> -->

<h2 class="sec_heading">Become A <strong>VIP</strong></h2>

<section class="entries-sec">
<div class="virow">

<div class="vicol1">
<div class="entry-1">
<div class="elementor-widget-wrap elementor-element-populated">
<h4><?php echo get_option( 'subscription_name_1' ); ?></h4>
<h2>$<?php echo number_format(get_option( 'subscription_amount_1' ),2); ?></h2>
<p>
per month<br />
No setup fee, cancel anytime
</p>
<div class="enter-month">
What you’ll get :
<h3><?php echo get_option( 'subscription_entries_1' ); ?> entry / month</h3>
into every single draw!
</div>
<ul class="elementor-icon-list-items">
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Accumulate FREE entries</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Access exclusive discounts</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Enter VIP only draws</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Save 5% on Merch <span>(Coming Soon)</span></span>
</li>
</ul>

<?php
$lid = 1;

    $sub_amount = get_option('subscription_amount_'.$lid);

    $current_plan_id = $lid;

    $paypal_plan_id = get_option('paypal_plan_'.$lid);

    $amount = get_option('subscription_amount_'.$lid);

    if(isset($_REQUEST['freetrail'])){
        $freetrail = $_REQUEST['freetrail'];
    }

    $stripe_trial_period = $freetrail?30:get_option('stripe_trial_period');

    if ($stripe_trial_period){

        $item_value = '<span class="old">$'.number_format($sub_amount,2).'</span> $0.00';

    } else {

        $price = get_option('subscription_amount_'.$lid);

        if (isset($_SESSION['reactivate'])) {

            $price = floor(($price/2)*100)/100;

        }

        $item_value = '$'.number_format($price,2);

    }

    $subtotal = $stripe_trial_period?'$0.00':'$'.number_format($price,2);


    // return '<button class="signup-btn" onclick="loadSignupData('.$package_id.',\''.$package_type.'\','.$promotion_id.');">Select</button>';

    // return '<div class="vc_btn3-container vc_btn3-center"><button class="signup-btn vc_general vc_btn3 vc_btn3-size-md vc_btn3-shape-rounded vc_btn3-style-modern vc_btn3-block vc_btn3-color-grey" onclick="loadSignupData('.$package_id.',\'loyalty\',\''.$paypal_plan_id.'\',\''.$amount.'\',\''.$item_value.'\',\''.$subtotal.'\');">'.$button_text.'</button></div>';
?>
<div class="entry-button">
<!-- <button class="signup-btn" onclick="loadSignupData(1,'loyalty',0);">Select</button> -->
<button class="signup-btn" onclick="loadSignupData(1,'loyalty','<?php echo $paypal_plan_id ?>','<?php echo $amount ?>','<?php echo $item_value ?>','<?php echo $subtotal ?>');">Select</button>
</div>

</div>
</div>

</div>
<div class="vicol1">
<div class="entry-2">
<div class="elementor-widget-wrap elementor-element-populated">
<h4><?php echo get_option( 'subscription_name_2' ); ?></h4>
<h2>$<?php echo number_format(get_option( 'subscription_amount_2' ),2); ?></h2>
<p>
per month<br />
No setup fee, cancel anytime
</p>
<div class="enter-month">
What you’ll get :
<h3><?php echo get_option( 'subscription_entries_2' ); ?> entries / month</h3>
into every single draw!
</div>
<ul class="elementor-icon-list-items">
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Accumulate FREE entries</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Access exclusive discounts</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Enter VIP only draws</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Save 10% on Merch <span>(Coming Soon)</span></span>
</li>
</ul>
<?php
$lid = 2;

    $sub_amount = get_option('subscription_amount_'.$lid);

    $current_plan_id = $lid;

    $paypal_plan_id = get_option('paypal_plan_'.$lid);

    $amount = get_option('subscription_amount_'.$lid);

    if(isset($_REQUEST['freetrail'])){
        $freetrail = $_REQUEST['freetrail'];
    }

    $stripe_trial_period = $freetrail?30:get_option('stripe_trial_period');

    if ($stripe_trial_period){

        $item_value = '<span class="old">$'.number_format($sub_amount,2).'</span> $0.00';

    } else {

        $price = get_option('subscription_amount_'.$lid);

        if (isset($_SESSION['reactivate'])) {

            $price = floor(($price/2)*100)/100;

        }

        $item_value = '$'.number_format($price,2);

    }

    $subtotal = $stripe_trial_period?'$0.00':'$'.number_format($price,2);


    // return '<button class="signup-btn" onclick="loadSignupData('.$package_id.',\''.$package_type.'\','.$promotion_id.');">Select</button>';

    // return '<div class="vc_btn3-container vc_btn3-center"><button class="signup-btn vc_general vc_btn3 vc_btn3-size-md vc_btn3-shape-rounded vc_btn3-style-modern vc_btn3-block vc_btn3-color-grey" onclick="loadSignupData('.$package_id.',\'loyalty\',\''.$paypal_plan_id.'\',\''.$amount.'\',\''.$item_value.'\',\''.$subtotal.'\');">'.$button_text.'</button></div>';
?>
<div class="entry-button">
<!-- <button class="signup-btn" onclick="loadSignupData(1,'loyalty',0);">Select</button> -->
<button class="signup-btn" onclick="loadSignupData(2,'loyalty','<?php echo $paypal_plan_id ?>','<?php echo $amount ?>','<?php echo $item_value ?>','<?php echo $subtotal ?>');">Select</button>
</div>

</div>
</div>
</div>
<div class="vicol1">
<div class="entry-3">
<div class="elementor-widget-wrap elementor-element-populated">
<h4><?php echo get_option( 'subscription_name_3' ); ?></h4>
<h2>$<?php echo number_format(get_option( 'subscription_amount_3' ),2); ?></h2>
<p>
per month<br />
No setup fee, cancel anytime
</p>
<div class="enter-month">
What you’ll get :
<h3><?php echo get_option( 'subscription_entries_3' ); ?> entries / month</h3>
into every single draw!
</div>
<ul class="elementor-icon-list-items">
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Accumulate FREE entries</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Access exclusive discounts</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Enter VIP only draws</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Save 20% on Merch <span>(Coming Soon)</span></span>
</li>
</ul>
<?php
$lid = 3;

    $sub_amount = get_option('subscription_amount_'.$lid);

    $current_plan_id = $lid;

    $paypal_plan_id = get_option('paypal_plan_'.$lid);

    $amount = get_option('subscription_amount_'.$lid);

    if(isset($_REQUEST['freetrail'])){
        $freetrail = $_REQUEST['freetrail'];
    }

    $stripe_trial_period = $freetrail?30:get_option('stripe_trial_period');

    if ($stripe_trial_period){

        $item_value = '<span class="old">$'.number_format($sub_amount,2).'</span> $0.00';

    } else {

        $price = get_option('subscription_amount_'.$lid);

        if (isset($_SESSION['reactivate'])) {

            $price = floor(($price/2)*100)/100;

        }

        $item_value = '$'.number_format($price,2);

    }

    $subtotal = $stripe_trial_period?'$0.00':'$'.number_format($price,2);


    // return '<button class="signup-btn" onclick="loadSignupData('.$package_id.',\''.$package_type.'\','.$promotion_id.');">Select</button>';

    // return '<div class="vc_btn3-container vc_btn3-center"><button class="signup-btn vc_general vc_btn3 vc_btn3-size-md vc_btn3-shape-rounded vc_btn3-style-modern vc_btn3-block vc_btn3-color-grey" onclick="loadSignupData('.$package_id.',\'loyalty\',\''.$paypal_plan_id.'\',\''.$amount.'\',\''.$item_value.'\',\''.$subtotal.'\');">'.$button_text.'</button></div>';
?>
<div class="entry-button">
<!-- <button class="signup-btn" onclick="loadSignupData(1,'loyalty',0);">Select</button> -->
<button class="signup-btn" onclick="loadSignupData(3,'loyalty','<?php echo $paypal_plan_id ?>','<?php echo $amount ?>','<?php echo $item_value ?>','<?php echo $subtotal ?>');">Select</button>
</div>

</div>
</div>
</div>
<div class="vicol1">
<div class="entry-4">
<div class="elementor-widget-wrap elementor-element-populated">
<h4><?php echo get_option( 'subscription_name_4' ); ?></h4>
<h2>$<?php echo number_format(get_option( 'subscription_amount_4' ),2); ?></h2>
<p>
per month<br />
No setup fee, cancel anytime
</p>
<div class="enter-month">
What you’ll get :
<h3><?php echo get_option( 'subscription_entries_4' ); ?> entries / month</h3>
into every single draw!
</div>
<ul class="elementor-icon-list-items">
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Accumulate FREE entries</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Access exclusive discounts</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Enter VIP only draws</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Save 30% on Merch <span>(Coming Soon)</span></span>
</li>
</ul>
<?php
$lid = 4;

    $sub_amount = get_option('subscription_amount_'.$lid);

    $current_plan_id = $lid;

    $paypal_plan_id = get_option('paypal_plan_'.$lid);

    $amount = get_option('subscription_amount_'.$lid);

    if(isset($_REQUEST['freetrail'])){
        $freetrail = $_REQUEST['freetrail'];
    }

    $stripe_trial_period = $freetrail?30:get_option('stripe_trial_period');

    if ($stripe_trial_period){

        $item_value = '<span class="old">$'.number_format($sub_amount,2).'</span> $0.00';

    } else {

        $price = get_option('subscription_amount_'.$lid);

        if (isset($_SESSION['reactivate'])) {

            $price = floor(($price/2)*100)/100;

        }

        $item_value = '$'.number_format($price,2);

    }

    $subtotal = $stripe_trial_period?'$0.00':'$'.number_format($price,2);


    // return '<button class="signup-btn" onclick="loadSignupData('.$package_id.',\''.$package_type.'\','.$promotion_id.');">Select</button>';

    // return '<div class="vc_btn3-container vc_btn3-center"><button class="signup-btn vc_general vc_btn3 vc_btn3-size-md vc_btn3-shape-rounded vc_btn3-style-modern vc_btn3-block vc_btn3-color-grey" onclick="loadSignupData('.$package_id.',\'loyalty\',\''.$paypal_plan_id.'\',\''.$amount.'\',\''.$item_value.'\',\''.$subtotal.'\');">'.$button_text.'</button></div>';
?>
<div class="entry-button">
<!-- <button class="signup-btn" onclick="loadSignupData(1,'loyalty',0);">Select</button> -->
<button class="signup-btn" onclick="loadSignupData(4,'loyalty','<?php echo $paypal_plan_id ?>','<?php echo $amount ?>','<?php echo $item_value ?>','<?php echo $subtotal ?>');">Select</button>
</div>

</div>
</div>
</div>

<div class="vicol1">
<div class="entry-5">
<div class="elementor-widget-wrap elementor-element-populated">
<h4><?php echo get_option( 'subscription_name_5' ); ?></h4>
<h2>$<?php echo number_format(get_option( 'subscription_amount_5' ),2); ?></h2>
<p>
per month<br />
No setup fee, cancel anytime
</p>
<div class="enter-month">
What you’ll get :
<h3><?php echo get_option( 'subscription_entries_5' ); ?> entries / month</h3>
into every single draw!
</div>
<ul class="elementor-icon-list-items">
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Accumulate FREE entries</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Access exclusive discounts</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Enter VIP only draws</span>
</li>
<li class="elementor-icon-list-item">

<span class="elementor-icon-list-text">Save 40% on Merch <span>(Coming Soon)</span></span>
</li>
</ul>
<?php
$lid = 5;

    $sub_amount = get_option('subscription_amount_'.$lid);

    $current_plan_id = $lid;

    $paypal_plan_id = get_option('paypal_plan_'.$lid);

    $amount = get_option('subscription_amount_'.$lid);

    if(isset($_REQUEST['freetrail'])){
        $freetrail = $_REQUEST['freetrail'];
    }

    $stripe_trial_period = $freetrail?30:get_option('stripe_trial_period');

    if ($stripe_trial_period){

        $item_value = '<span class="old">$'.number_format($sub_amount,2).'</span> $0.00';

    } else {

        $price = get_option('subscription_amount_'.$lid);

        if (isset($_SESSION['reactivate'])) {

            $price = floor(($price/2)*100)/100;

        }

        $item_value = '$'.number_format($price,2);

    }

    $subtotal = $stripe_trial_period?'$0.00':'$'.number_format($price,2);


    // return '<button class="signup-btn" onclick="loadSignupData('.$package_id.',\''.$package_type.'\','.$promotion_id.');">Select</button>';

    // return '<div class="vc_btn3-container vc_btn3-center"><button class="signup-btn vc_general vc_btn3 vc_btn3-size-md vc_btn3-shape-rounded vc_btn3-style-modern vc_btn3-block vc_btn3-color-grey" onclick="loadSignupData('.$package_id.',\'loyalty\',\''.$paypal_plan_id.'\',\''.$amount.'\',\''.$item_value.'\',\''.$subtotal.'\');">'.$button_text.'</button></div>';
?>
<div class="entry-button">
<!-- <button class="signup-btn" onclick="loadSignupData(1,'loyalty',0);">Select</button> -->
<button class="signup-btn" onclick="loadSignupData(5,'loyalty','<?php echo $paypal_plan_id ?>','<?php echo $amount ?>','<?php echo $item_value ?>','<?php echo $subtotal ?>');">Select</button>
</div>

</div>
</div>
</div>

</div>

</section>


</div>