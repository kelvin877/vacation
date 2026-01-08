<div class="bodyWrapper">
	<div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">PROMOTIONS</div>
        </div>
    </div>
    <section>
        <div class="contentWrapper">
            <div class="center txtNavyBlue larger rcbold">PROMOTIONS</div>
            <br>
            <p class="center contentTxtSize">
            Let Anderson Vacations help you inspire your clients to visit some amazing destinations. Have a look at some of our Travel Agent Promotions below to see what we have on offer.
                <br>
                Login into our <a href="./travel-agent-portal" target="_self" title="Travel Agent Portal">Travel Agent Portal</a> for more information and resources.
            </p>
            <br>
            <?php if (!empty($promotions)) {
            foreach ($promotions as $promotion) { ?>
            <div class="fullwidth promotion-box">
                <div class="halfwidth floatleft promotion-image" style="background: url(../images/promo/<?=$promotion['PromotionImage']?>?v=1) no-repeat center; background-size: cover; background-position: top;"></div>
                <div class="floatleft promotion-content">
                    <div class="txtNavyBlue larger rcbold center promotion-title"><?=$promotion['PromotionTitle']?></div>
                    <div class="contentTxtSize center promotion-text"><?=$promotion['PromotionContent']?></div>
                    <div class="center promotion-button">
                        <a href="travel-agent-portal" target="_self" title="Travel Agent Portal" class="button btnBackgroundColor buttonArrow">Login to our Travel Agent Portal</a>
                    </div>
                </div>
                <div class="clearfloat"></div>
            </div>
            <?php }
            } else { ?>
            <!-- No Promotions -->
            <div class="fullwidth promotion-box">
                <div class="halfwidth floatleft promotion-image" style="background: url(../images/promo/error-404.jpg) no-repeat center; background-size: cover; background-position: top;"></div>
                <div class="floatleft promotion-content">
                    <div class="txtNavyBlue larger rcbold center promotion-title">NO PROMOTIONS</div>
                    <div class="contentTxtSize center promotion-text">
                        We do not have any promotions at the moment. Please come back and check as we regularly post new offers here.
                        <br><br>
                        But if you are interested, please sign up to our newsletter below. SUBSCRIBE TO OUR NEWSLETTER, and select I'm a Travel Agent to receive the latest promotions and news to your inbox.
                    </div>
                    <div class="center promotion-button">
                        <a href="./travel-agent-portal" target="_self" title="Travel Agent Portal" class="button btnBackgroundColor buttonArrow">LOGIN TO TRAVEL AGENT PORTAL</a>
                    </div>
                </div>
                <div class="clearfloat"></div>
            </div>
            <?php } ?>
        </div>
    </section>
</div>