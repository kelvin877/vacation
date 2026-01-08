<div class="bodyWrapper">
<?php if(!$notFound) { ?>
	<div class="largeBackground" style="background:<?=$tourBackground?>">
    	<div class="contentWrapper">
        	<div>
                <div class="tourBreadCrumb">
                <?=$breadCrumb?>
                </div>
                <h1><?=strtoupper($hotelName)?></h1>
                <br />
                <span><?php for($x=0; $x<=($hotelRating-1); $x++) { ?><img src="<?=IMAGE_URL?>staraccommodation.png" class="stars" alt="<?=$hotelRating?> Hotel Rating">&nbsp;<?php } ?></span>
            </div>
        </div>
    </div>
    
    <section class="notmargin addPadding secondaryTourDetails description">
    	<a id="About" class="anchor"></a>
        <div class="contentWrapper">
        	<div>
            	<div class="mediumtext rregular txtNavyBlue center">
                <?=nl2br(html_entity_decode(utf8_decode($hotelDescription)))?>
                <br />
                <a class="txtNavyBlue rbold" href="<?=$hotelLink?>" rel="nofollow" title="<?=$hotelName?> Website" target="_blank">Click here to visit hotel website  &gt;</a>
                </div>
            </div>
        </div>
    </section>
    
	
    <!-- Tours -->
    <?php if(count($hotelTours)>0) {?>
    <section class="notmargin addPadding backgroundLightGray">
    	<a id="PopularTrips" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth">
        	<p class="lineUnderText center mainHeaderTextSize"><span class="rcbold">MOST POPULAR TRIPS</span> WITH <?=strtoupper($hotelName)?></p>
        	<div class="tourSlider">
            	<?php foreach($hotelTours as $skey=>$svalue) { ?>
            	<div class="floatleft searchResult">
        			<?php include(INC_PATH.'tourBox.php'); ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php } ?>
    
    <!-- What to see and do -->
    <?php include_once(INC_PATH . 'whatToSeeAndGo.php'); ?>
    
    
    <section class="addPadding backgroundLightGray">
    	<div class="contentWrapper cantfindDatesorTours-wrapper">
        	<a id="CustomQuote" class="anchor"></a>
        	<?php include(INC_PATH.'cantfindDatesorTours.php'); ?>
    	</div>
    </section> 
    
    <!-- How we Travel -->
    <section class="howWeTravel-wrapper">
        <div class="contentWrapper">
        	<p class="center rcbold txtNavyBlue mainHeaderTextSize">HOW WE <span class="sprites howWeTravel"></span>?</p>
        </div>
    </section>
    
    <!-- How we Travel #2 -->
    <section class="howWeTravel2">
        <div class="contentWrapper">
        	<?php include(INC_PATH.'howWeTravel.php'); ?>
        </div>
    </section>
    
    <section class="securityMembers right-before-footer addPadding">
        <div class="contentWrapper">
            <p>&nbsp;</p>
            <?php include(INC_PATH.'securityMembers.php'); ?>
        </div>
    </section>

   	<p>&nbsp;</p>
    <?php include(INC_PATH.'hotelSideNav.php');?>
    <?php include(INC_PATH.'galleryIncludes.php');?>
    
    
<?php } else { ?>
    <div class="contentWrapper">
    	nothing found
    </div>
<?php } ?>
</div>