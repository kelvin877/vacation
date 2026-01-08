<script>

	var keywordListPerDestination	=	<?=json_encode($destinationRegionList['Search'])?>;

	$(document).ready(function(){

		$('select#destinationSelect').val($("select#destinationSelect option:first").val());

		$('select#waysToTravelSelect').val($("select#waysToTravelSelect option:first").val());

		$('select#destinationSelect').on('change',function() {

			$('select#waysToTravelSelect').find('option').remove();

			$('select#waysToTravelSelect').append(`<option value="Ways to Travel">What do you want to experience?</option>`);

			$('select#waysToTravelSelect').append(`<option value="Ways to Travel">Show all trip types</option>`);

			$.each(keywordListPerDestination[$(this).val()], function(key, value) {

			  $('select#waysToTravelSelect').append(`<option value="${value['KeywordName']}">${value['KeywordName']}</option>`);

			});

		});



        setTimeout(function(){

            document.querySelector(".slide-navs").remove();

        }, 300);

	});

</script>

<div class="bodyWrapper">

	<div class="homepageBanner">

        <?php

        // Text Overlay displaying - Web status

        include_once(INC_PATH.'textOverlay.php');

        ?>

        <!-- <div class="slide-prev"></div> -->

        <div id="slider">

            <?php for($bannerImage=1; $bannerImage<=7; $bannerImage++) { ?>

            <div class="slide bgimg-<?=$bannerImage?>">

                <div class="slideIMG" style="background:url(<?=IMAGE_URL?>website_images/homepage/banners/<?=$bannerImage?>.jpg?v=1) no-repeat center; background-size:cover;"></div>

            </div>

            <?php } ?>

        </div>

        <!-- <div class="slide-next"></div> -->

        <div id="bannerSearch">

          	<!-- <div class="rbold hidden">SMALL GROUP TOURS &amp; CUSTOM TRIPS</div>

            <div class="rmedium hidden">See the best of your destination with exclusive and unique tours no one else offers.</div>

            <div class="rbold">

                See Our Brand New 2023/2024 Brochure<br />

                <a href="https://issuu.com/andersonvacationscanada/docs/canada-2023" target="_blank" rel="nofollow" class="button btnBackgroundColor txtWhite" style="text-shadow: none; font-family: 'rbold'; font-size: 28px;">Click Here</a>

            </div> -->

            <h1>See the best of <span class="destination">Canada / Alaska</span> with exclusive and unique tours no one else offers.</h1>

            <div class="parent">

                <div class="child">

                    <svg width="40px" height="40px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

                        <path d="M14.2647 15.9377L12.5473 14.2346C11.758 13.4519 11.3633 13.0605 10.9089 12.9137C10.5092 12.7845 10.079 12.7845 9.67922 12.9137C9.22485 13.0605 8.83017 13.4519 8.04082 14.2346L4.04193 18.2622M14.2647 15.9377L14.606 15.5991C15.412 14.7999 15.8149 14.4003 16.2773 14.2545C16.6839 14.1262 17.1208 14.1312 17.5244 14.2688C17.9832 14.4253 18.3769 14.834 19.1642 15.6515L20 16.5001M14.2647 15.9377L18.22 19.9628M11 4H7.2C6.07989 4 5.51984 4 5.09202 4.21799C4.7157 4.40973 4.40973 4.71569 4.21799 5.09202C4 5.51984 4 6.0799 4 7.2V16.8C4 17.4466 4 17.9066 4.04193 18.2622M4.04193 18.2622C4.07264 18.5226 4.12583 18.7271 4.21799 18.908C4.40973 19.2843 4.7157 19.5903 5.09202 19.782C5.51984 20 6.07989 20 7.2 20H16.8C17.9201 20 18.4802 20 18.908 19.782C19.2843 19.5903 19.5903 19.2843 19.782 18.908C20 18.4802 20 17.9201 20 16.8V13M15 5.28571L16.8 7L21 3" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>

                    </svg><br />

                    <strong>All Inclusive:</strong><br /> No hidden expenses along the way. Competitors offer activities as an extra - we don't.

                </div>

                <div class="child">

                    <svg fill="#fff" width="40px" height="40px" viewBox="0 0 56 56" xmlns="http://www.w3.org/2000/svg">

                        <path d="M 13.1615 50.9014 C 14.1949 50.9014 14.8969 50.5505 16.1448 49.4585 L 22.6963 43.6090 C 24.0807 45.1494 26.2255 45.9683 28.9358 45.9683 L 35.6433 45.9683 L 42.1752 51.5449 C 43.3452 52.5588 43.9885 53.0853 44.9441 53.0853 C 46.2895 53.0853 47.0306 52.1299 47.0306 50.6479 L 47.0306 45.9683 L 47.8493 45.9683 C 52.7435 45.9683 56.0000 43.0240 56.0000 37.9154 L 56.0000 26.3917 C 56.0000 21.2831 52.7435 18.3388 47.8493 18.3388 L 44.7880 18.3388 L 44.7880 16.8570 C 44.7880 11.5533 41.6489 8.4921 36.3454 8.4921 L 8.4624 8.4921 C 3.3537 8.4921 0 11.5533 0 16.8570 L 0 34.8151 C 0 40.1187 3.3537 43.1800 8.4624 43.1800 L 11.0362 43.1800 L 11.0362 48.5031 C 11.0362 50.0045 11.7771 50.9014 13.1615 50.9014 Z M 13.9804 41.8736 C 13.9804 40.7622 13.2980 40.2357 12.4595 40.2357 L 8.6378 40.2357 C 5.1866 40.2357 3.1393 38.3639 3.1393 34.7177 L 3.1393 16.9544 C 3.1393 13.3277 5.1866 11.4169 8.6378 11.4169 L 36.1505 11.4169 C 39.6015 11.4169 41.6489 13.3277 41.6489 16.9544 L 41.6489 18.3388 L 28.9358 18.3388 C 23.8272 18.3388 20.7855 21.2831 20.7855 26.3917 L 20.7855 37.9154 C 20.7855 38.9683 20.9024 39.9238 21.1559 40.8012 L 13.9804 47.4307 Z M 44.1055 49.5561 L 37.8468 43.9405 C 37.0666 43.2580 36.5989 43.0435 35.5263 43.0435 L 29.1113 43.0435 C 25.8551 43.0435 23.9247 41.2692 23.9247 37.8179 L 23.9247 26.4893 C 23.9247 23.0575 25.8551 21.2637 29.1113 21.2637 L 47.6740 21.2637 C 50.9301 21.2637 52.8605 23.0575 52.8605 26.4893 L 52.8605 37.8179 C 52.8605 41.2692 50.9105 43.0435 47.6740 43.0435 L 45.6266 43.0435 C 44.7880 43.0435 44.1055 43.5310 44.1055 44.6424 Z"></path>

                    </svg><br />

                    <strong>Advice From Experts:</strong><br /> Make the most of your time with advice from our travel experts.

                </div>

                <div class="child">

                    <svg width="40px" height="40px" viewBox="0 0 24 24" id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg">

                        <defs>

                            <style>.cls-1{fill:none;stroke:#fff;stroke-miterlimit:10;stroke-width:1.91px;}</style>

                        </defs>

                        <path class="cls-1" d="M12,22.5h0A11.87,11.87,0,0,1,2.45,10.86V3.41L12,1.5l9.55,1.91v7.45A11.87,11.87,0,0,1,12,22.5Z"></path>

                        <polyline class="cls-1" points="7.23 10.93 10.81 14.51 16.77 8.54"></polyline>

                    </svg><br />

                    <strong>Everything Arranged:</strong><br /> Feel in control with all the details of your trip organized and booked for you.

                </div>

            </div>

            <?php if(isset($_GET['preview'])){ ?>

            	<a href="javascript:;" onclick="openRegionDestinationPopUp();" class="button backgroundGrayBlue buttonArrow txtWhite selectDestination">Select your destination</a>

            

            <?php } else { ?>

            <div class="homeSearch">

            	<form method="get" action="<?=LINK_SEARCH?>">

                    <select name="destination" id="destinationSelect">

                        <option value="Destination" selected>Where do you want to go?</option>

                        <?php foreach($destinations as $dkey=>$dvalue) { ?>

                        	<option value="<?=$dvalue['DestinationName']?>" <?php if(isset($_GET['destination']) && $_GET['destination']==$dvalue['DestinationName']) { echo 'selected'; }?>><?=$dvalue['DestinationName']?></option>

                        <?php } ?>

                    </select>

                    <select name="waysToTravel" id="waysToTravelSelect">

                        <option value="Ways to Travel">What do you want to experience?</option>

                        <option value="Ways to Travel">Show all trip types</option>

                        <?php foreach($destinationRegionList['Keywords'] as $dkey=>$dvalue) { ?>

                        	<option value="<?=$dvalue['KeywordName']?>" <?php if(isset($_GET['waysToTravel']) && $_GET['waysToTravel']==$dvalue['KeywordName']) { echo 'selected'; }?>><?=$dvalue['KeywordName']?></option>

                        <?php } ?>

                    </select>

                    <input type="submit" value="Find Trips" class="find_trip-homeButton">

                </form>

          	</div>

            <?php } ?>

        </div>

    </div>

    

    <!-- Testimonials -->

    <section class="backgroundNavyBlue notmargin">

        <div class="contentWrapper">

        	<div class="homepageTestimonials txtWhite" >

            <?php foreach($testimonials as $tvalue) { ?>

            	<div>

                	<div class="homeTestimonialStyle center">

                        <div class="testimonials-content-wrapper">

                            <div id="content"><?=$tvalue['Content']?></div><br /><span id="name"><?=$tvalue['Name']?></span>

                        </div>

                    </div>

                </div>

            <?php } ?>

            </div>

        </div>

    </section>

    

    

     <? if($displayAwardImage) { ?>

     <div class="awardImage">

     	<div class="contentWrapper">

        	<img src="<?=$awardImage?>" title="Favorite Tour Operator - Domestic Canada!">

       	</div>

     </div>

     <? } ?>

    

    <!-- Featured Tours -->

    <?php

    if (count($featuredTours) > 0) {

    ?>

    <section class="extraMargin featuredTours">

        <div class="contentWrapper">

            <p class="lineUnderText center mainHeaderTextSize"><span class="rcbold">FEATURED TOURS</span></p>

            <div class="tourSlider">

                <?php

                foreach ($featuredTours as $skey => $svalue) {

                ?>

                <div class="floatleft searchResult">

                    <?php include(INC_PATH . 'tourBox.php'); ?>

                </div>

                <?php

                }

                ?>

            </div>

        </div>

    </section>

    <?php

    }

    ?>

    <!-- Destination -->

    <section class="extraMargin destination">

        <div class="contentWrapper">

        	<p class="lineUnderText center mainHeaderTextSize"><span class="rcbold">OUR DESTINATIONS</span></p>

            <div class="subtitle txtNavyBlue contentTxtSize"> <strong>Choose <i>your</i> adventure, on <i>your</i> terms. </strong>

                Since 1993 Anderson Vacations has taken pride in surpassing the expectations of travellers with top-value group tours, 

                custom groups, self-drive trips, and independent travel options to hundreds of destinations across Canada and beyond.

                We travel from Sea to Sea to Sea in Canada - from the Atlantic to the Pacific to the Arctic coasts - and across the world, 

                Anderson Vacations sets the standard for flexible, immersive, experiential travel.</div>

        	<div class="ourDestinations">

            	<?php foreach($destinations as $dkey=>$dvalue) {

					$dImageLoc	=	(file_exists(IMAGE_PATH.'destination/thumbnail/'.$dvalue['DestinationID'].'.jpg'))?'thumbnail':'banner';	

				?>

            	<a class="destinationBox" href="<?=DESTINATION_URL?><?=$dvalue['DestinationFriendlyUrl']?>">

                	<?php if(isset($_GET['slideAdmin'])) { ?><div style="background:url(<?=IMAGE_URL?>destination/<?=$dImageLoc?>/<?=$dvalue['DestinationID']?>.jpg) no-repeat left bottom; background-size:cover;"></div>

                    <?php } else { ?>

                    <img data-lazy="<?=IMAGE_URL?>destination/<?=$dImageLoc?>/<?=$dvalue['DestinationID']?>.jpg" />

                    <?php } ?>

                	<div class="txtNavyBlue"><?=limitText($dvalue['DestinationName'],0,24,NULL,'...')?></div>

                    <div class="btnBackgroundColor txtWhite rmedium">VIEW ALL TRIPS &nbsp; &gt;</div>

                </a>

                <?php } ?>

            </div>

            <p>&nbsp;</p>

			<p>&nbsp;</p>

			<p class="lineUnderText center mainHeaderTextSize"><span class="rcbold">KEEPING YOU SAFE</span></p>

			<p>&nbsp;</p>

			<div class="hp_keepyousafeSection">

					<div class="floatleft">

            <?php include(INC_PATH.'securityMembers.php'); ?>

					</div>

					<div class="floatright wwtc_hpsection">

					<div class="wwtc-travel__logo floatleft"></div>

						<div class="floatright wwtc-hpblub">Anderson Vacations has implemented new safety measures and has received the World Travel and Tourism Council's Safe Travels stamp, which provides travellers with the assurance that we have adopted health and hygiene global standardised protocols – so you can experience 'Safe Travels'.</div>

					</div>

				<div class="clearfloat"></div>

			</div>

        </div>

    </section>

    

    <!-- How we Travel -->

    <section class="backgroundLightGray howWeTravel-wrapper">

        <div class="contentWrapper">

        	<h3 class="center rcbold txtNavyBlue mainHeaderTextSize">HOW DO YOU LIKE TO <span class="travelGradient">TRAVEL</span><!--<span class="sprites howWeTravel"></span>-->?</h3>

        </div>

    </section>

    

    <!-- How we Travel #2 -->

    <section class="howWeTravel2">

        <div class="contentWrapper">

        	<?php include(INC_PATH.'howWeTravel.php'); ?>

        </div>

    </section>

    

    <!-- our brochures -->

    <section class="extraSectionTopMargin">

        <div class="contentWrapper brochures">

        	<?php include(INC_PATH.'brochures.php'); ?>

        </div>

    </section>



    <!-- Featured Partners -->

    <!-- <section class="extraSectionTopMargin">

        <div class="contentWrapper featuredPartner">

        	<p class="largeHeadContentTitle center mainHeaderTextSize"><span class="rcbold">FEATURED PARTNERS</span></p>

        	<div class="homepagePartners txtWhite" >

            <?php //foreach($images as $ivalue) { ?>

                <div>

                    <div style="width:110px; height:110px; display:block; background:url(../images/website_images/partners/<?php //echo $ivalue?>); margin: 0 auto;"></div>

                </div>

            <?php //} ?>

            </div>

        </div>

    </section> -->



    <!-- Featured Partners -->

    <section class="extraSectionTopMargin">

        <div class="contentWrapper featuredPartner">

            <p class="largeHeadContentTitle center mainHeaderTextSize"><span class="rcbold">FEATURED PARTNERS</span></p>

            <div class="homepagePartners txtWhite" >

            <?php foreach($featuredPartners as $fvalue) { ?>

                <div>

                    <?php if($fvalue['FeaturedPartnerLink']){

                        ?>

                        <a href="<?php echo $fvalue['FeaturedPartnerLink']; ?>" target="_blank" rel="nofollow">

                        <?php

                    }?>

                    <center><img data-lazy="<?=IMAGE_URL?>featured_partner/thumbnail/<?php echo $fvalue['ThumbnailUrl']?>" title="<?php echo $fvalue['FeaturedPartnerTitle']; ?>" style="width:110px; height:110px; display:block; border:none;" /></center>

                    <!--<div title="<?php echo $fvalue['FeaturedPartnerTitle']; ?>" style="width:110px; height:110px; display:block; background:url(<?=IMAGE_URL?>featured_partner/thumbnail/<?php echo $fvalue['ThumbnailUrl']?>); margin: 0 auto;"></div> -->

                    <?php if($fvalue['FeaturedPartnerLink'] !== ""){

                        ?>

                        </a>

                        <?php

                    }?>

                </div>

            <?php } ?>

            </div>

        </div>

    </section>



    <!-- Social Media -->

    <section class="extraSectionTopMargin">

        <div class="contentWrapper">

        	<!--<p class="lineUnderText center mainHeaderTextSize"><span class="rcbold">FOLLOW US</span> AND SHARE OUR STORY</p> -->

        	<div class="socialMedia" >

            	<div class="floatleft thirdwidth">

                	<div class="facebook backgroundLightGray">

                    	<a href="https://www.facebook.com/AndersonVacationsCA" target="_blank" rel="nofollow" class="slogo"><span class="sprites facebookIcon"></span>Facebook</a>

                        <div class="followUs txtNavyBlue">FOLLOW US:<a href="https://www.facebook.com/AndersonVacationsCA" target="_blank" rel="nofollow" class="rmedium">AndersonVacationsCA</a></div>

                        <div class="subCat contentTxtInfoColor">Check out our events &amp; photos!</div>

                    </div>

                </div>

                <div class="floatleft thirdwidth">

                	<div class="pinterest backgroundLightGray">

                    	<a href="https://www.pinterest.ca/andersonvacationscanada/" target="_blank" rel="nofollow" class="slogo"><span class="sprites pinterestIcon"></span>Pinterest</a>

                        <div class="followUs txtNavyBlue">FOLLOW US:<a href="https://www.pinterest.ca/andersonvacationscanada/" target="_blank" rel="nofollow" class="rmedium">@andersonvacationscanada</a></div>

                        <div class="subCat contentTxtInfoColor">Check out our latest news!</div>

                    </div>

                </div>

                <div class="floatleft thirdwidth">

                	<div class="instagram backgroundLightGray">

                    	<a href="https://www.instagram.com/andersonvacations/" target="_blank" rel="nofollow" class="slogo"><span class="sprites instagramIcon"></span>Instagram</a>

                        <div class="followUs txtNavyBlue">FOLLOW US:<a href="https://www.instagram.com/andersonvacations/" target="_blank" rel="nofollow" class="rmedium">@andersonvacations</a></div>

                        <div class="subCat contentTxtInfoColor">Check out lots of interesting travel photos</div>

                    </div>

                </div>

                <div class="clearfloat"></div>

            </div>

        </div>

    </section>

    

    

    <?php include(INC_PATH.'region-destination_popup.php'); ?>

    

</div>