<div class="bodyWrapper testimonials">
    <div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rcbold"><span>TESTIMONIALS</span></div>
        </div>
    </div>
    <section>
        <div class="contentWrapper">
            <div>
                <?php
                $even = false;
                $idx = 0;
                foreach($testimonials as $tvalue){
                    ?>
                    <div class="testimonial-each">
                        <?php
                            if($idx == 0){?>
                                <span class="quotes"></span>
                        <?php } ?>
                        <div class="context">
                            <p class="txtNavyBlue contentTxtSize"><?php echo $tvalue['Content']; ?></p>
                            <span class="bubble <?php if($even) echo "reverse"; ?>"></span>
                        </div>
                        <?php
                        if(!$even){
                            ?><div class="name textLeft txtNavyBlue"><span></span><strong><?php echo '- '.$tvalue['Name']; ?></strong></div><?php
                        }else{
                            ?><div class="name textRight txtNavyBlue"><strong><?php echo '- '.$tvalue['Name']; ?></strong></div><?php
                        }
                        $even = !$even;
                        ?>
                    </div>
                    <?php
                    $idx++;
                }
                ?>
            </div>
        </div>
    </section>
</div>