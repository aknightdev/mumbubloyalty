<div class="promotions_container">
    <?php
    echo do_shortcode( '[flash_message]' );
    $args = array(
        'post_type' => 'promotions',
        'posts_per_page' => -1, // Get all posts
        'post_status' => 'publish', // Get only published posts
        'meta_key' => 'date',
        'orderby' => 'meta_value',
        'order' => 'desc'
    );
    $query = new WP_Query($args); 
    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();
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
        <?php if(get_field('go_live')){ ?>
            <div class="promotions_row <?php if (get_field('vip_draw') == 'Yes') { ?>vippromotions_row<?php } ?> <?php if($raffle_status != 'active'){ echo 'closed_raffle';} ?>">
                <?php if (get_field('vip_draw') == 'Yes') { ?>
                    <div class="vip_label">
                        <p>VIP only draw</p>                    
                    </div>
                <?php } ?>
                <div class="prm_lt">
                    <div class="prm_thum">
                        <!-- <?php if (get_field('enable_days_left_badge') == 'Yes') { ?>
                            <div class="dleaft <?php if($date < $now) echo 'dleaft_cl';?> nvip_dl">
                                <div class="timer_text">
                                <?php if($raffle_status == 'active'){ ?>
                                    <p>ENTER NOW<p>
                                <?php } elseif($raffle_status == 'closed'){ ?>
                                    <p>CLOSED<p>
                                <?php } else { ?>
                                     <p>UPCOMING</p>
                                <?php } ?>  
                                </div>
                            </div>
                        <?php } ?> -->
                        <img  src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'prm_thum'); ?>" alt="">
                    </div>
                </div>
                <div class="prm_rt">
                    <h3><?php the_title(); ?></h3>
                    <?php if($raffle_status == 'active'){ ?>
                        <?php if(get_field('capped_text')){ ?>
                            <h4><?php echo get_field('capped_text'); ?></h4>
                        <?php } ?>
                        <h6>Closing Date: <?php echo date("j",strtotime(get_field('date'))).'<sup>'.date("S",strtotime(get_field('date'))).'</sup> of '.date("F, Y",strtotime(get_field('date')));?></h6>
                    <?php } ?>
                        <?php if(get_field('prize_amount')){ ?>
                            <h5>Valued at $<?php echo number_format(get_field('prize_amount'),0); ?></h5>
                        <?php } ?>
                    <?php if($raffle_status == 'active'){ ?>
                        <div class="prm_desc">
                            <?php the_content(); ?>
                        </div>
                        <?php if (get_field('enable_draw_countdown_timer') == 'Yes') { ?>
                            <div class="prm_coundown coundown_block">
                                <ul id="demo<?php echo get_the_ID(); ?>">
                                  <li><div class="circle days"></div> <span>Days</span> </li>
                                  <li><div class="circle hours"></div> <span>Hours</span> </li>
                                  <li><div class="circle minutes"></div> <span>Mins</span> </li>
                                  <li><div class="circle seconds"></div> <span>Sec</span> </li>
                                </ul>
                            </div>
                        <?php } ?>
                    <?php } ?>
                    <div class="btn-outer">
                        <?php if($raffle_status == 'active'){ ?>
                            <a href="<?php echo esc_url( get_the_permalink() ); ?>" class="prm_btn <?php if(get_field('show_button') != 'Yes') echo 'disabled';?>">
                        <?php } else if(get_field('entries_closed')){ ?>
                            <a href="javascript:void(0);" class="prm_btn disabled">
                        <?php } else { ?>
                            <a href="/sign-up/" class="prm_btn <?php if(get_field('show_button') != 'Yes') echo 'disabled';?>">
                        <?php } ?>
                            <?php
                            if(get_field('entries_closed')){
                                echo 'Closed';
                            } elseif(!empty(get_field('button_text'))){
                                echo get_field('button_text');
                            } else {
                                echo 'disabled';
                            }
                            ?>
                        </a>
                    </div>
                    <?php if($raffle_status != 'active'){ ?>
                        <div class="ld_txt"><p>Live Draw: <?php echo date("h:i A",strtotime(get_field('draw_time')));?> AEST <?php echo date("d F Y",strtotime(get_field('winner_drawn')));?> <br />Location: <?php echo get_field('location');?></p></div>
                    <?php } ?>
                    <?php if ((get_field('vip_draw') != 'Yes') && ($raffle_status == 'active')) { ?>
                        <div class="bvt_txt">Want to be in the draw for every giveaway? <a href="/sign-up/">Become a VIP today</a></div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
            <?php if($raffle_status == 'active'){ ?>
                <script type="text/javascript">
                    var t<?php echo get_the_ID(); ?> = 0;
                    var countDownDate<?php echo get_the_ID(); ?> = new Date("<?php echo date("m/d/Y",strtotime(get_field('date'))).' '.get_field('time'); ?>").getTime();
                    var x<?php echo get_the_ID(); ?> = setInterval(function() {
                        t<?php echo get_the_ID(); ?>++;
                        var now<?php echo get_the_ID(); ?> = new Date('<?php echo current_time( 'm/d/Y H:i:s' ); ?>').getTime()+(t<?php echo get_the_ID(); ?>*1000);
                        var distance<?php echo get_the_ID(); ?> = countDownDate<?php echo get_the_ID(); ?> - now<?php echo get_the_ID(); ?>;
                        var days<?php echo get_the_ID(); ?> = Math.floor(distance<?php echo get_the_ID(); ?> / (1000 * 60 * 60 * 24));
                        var hours<?php echo get_the_ID(); ?> = Math.floor((distance<?php echo get_the_ID(); ?> % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        var minutes<?php echo get_the_ID(); ?> = Math.floor((distance<?php echo get_the_ID(); ?> % (1000 * 60 * 60)) / (1000 * 60));
                        var seconds<?php echo get_the_ID(); ?> = Math.floor((distance<?php echo get_the_ID(); ?> % (1000 * 60)) / 1000);
                        document.querySelector("#demo<?php echo get_the_ID(); ?> .days").innerHTML = days<?php echo get_the_ID(); ?>;
                        document.querySelector("#demo<?php echo get_the_ID(); ?> .hours").innerHTML = hours<?php echo get_the_ID(); ?>;
                        document.querySelector("#demo<?php echo get_the_ID(); ?> .minutes").innerHTML = minutes<?php echo get_the_ID(); ?>;
                        document.querySelector("#demo<?php echo get_the_ID(); ?> .seconds").innerHTML = seconds<?php echo get_the_ID(); ?>;
                        if (distance<?php echo get_the_ID(); ?> < 0) {
                            clearInterval(x<?php echo get_the_ID(); ?>);
                            document.getElementById("demo<?php echo get_the_ID(); ?>").innerHTML = "<li class='rf_exp'>Closed</li>";
                        }
                    }, 1000);
                </script>
            <?php } ?>
        <?php endwhile; ?>
    <?php } ?>
</div>