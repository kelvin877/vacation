
<div class="bodyWrapper">
    <!-- Header -->
    <section class="bodyHeader-tour">
        <div class="tourBackground">
            <?php if(isset($tourBackground)){?>
                <img src="<?=$tourBackground?>" alt="<?=$tour['TourBannerImgAlt']?>" width="1980" height="600" />
            <?php } ?>
            <div class="contentWrapper" title="<?=$tour['TourBannerImgAlt']?>" >
                <div>
                    <div class="tourBreadCrumb"><?=$breadCrumb?></div>
                    <h2 class="tour__name"><?=strtoupper($tourName)?></h2>
                </div>
            </div>
        </div>
        <!-- Tour Details -->
        <div class="tourDetails">
            <!-- Page SubMenu -->
            <div class="add-bottom destinationSubMenu TopBar" id="destinationSubMenu">
                <div class="contentWrapper">
                    <div class="navBar" id="myTopnav">
                    <span class="hidden"></span>
                    <a href="javascript:;" onclick="smoothScroll('TripDescription')" class="active" title="Overview Tour">Tour Overview</a>
                    <!-- <a href="#itinerary" rel="modal:open" title="Itinerary">Itinerary</a> -->
                    <a href="javascript:;" onclick="smoothScroll('Itinerary')" title="Itinerary"><?=$tourTypeID == '3' || $tourTypeID == '6' ? 'Sample Itinerary' : 'Itinerary'?></a>
                    <a href="javascript:;" onclick="smoothScroll('DatesAndPrices')" title="Dates & Prices">Dates & Prices</a>
                    <a href="javascript:;" onclick="smoothScroll('InclusionExclusion')" title="What's included">What's Included</a>
                    <a href="javascript:;" onclick="smoothScroll('FAQ')" title="Frequently Asked Questions">FAQ</a>
                    <a href="javascript:void(0);" class="icon" onclick="clickMenu()">
                        <i class="fa fa-bars"></i>
                    </a>
                    </div>
                </div>
            </div>
            
            <!-- Tour Details -->
            <div class="contentWrapper row tourDetailsWrapper">
                <div class="col">
                    <a href="#<?=$tourTypeID == '6' ? 'custom' : str_replace(array(' escorted',' independant'),'',strtolower($tourTypeName))?>DetailsPopup" rel="modal:open" data-tooltip-content="#<?=$tourTypeID == '6' ? 'custom' : str_replace(array(' escorted',' independant'),'',strtolower($tourTypeName))?>Details" class="tooltip">
                        <div class="sprites <?=$tourTypeID == '6' ? 'custom' : str_replace(array(' escorted',' independant'),'',strtolower($tourTypeName))?>SmallIcon"></div>
                    </a>
                </div>
                <div class="col">
                    <div class="slightlysmallmediumtext txtAqua">CODE</div>
                    <div class="slightlymediumlargetext txtWhite maintourcode"><?=$tourID?></div>
                </div>
                <!-- Price -->
                <?php if($startingFrom > 0) { ?>
                    <div class="col">
                        <div class="slightlysmallmediumtext txtAqua">STARTING FROM</div>
                        <?php if($startingFrom !== $discountedStartingFrom){?>
                            <div class="slightlymediumlargetext txtWhite starting-from-price">
                                <?=$currencySymbol.$discountedStartingFrom.' '.$currencyCode?>
                                <span><?=$currencySymbol . $startingFrom.' '.$currencyCode?></span>
                            </div>
                        <?php }else{ ?>
                            <div class="slightlymediumlargetext txtWhite"><?=$currencySymbol.$discountedStartingFrom.' '.$currencyCode?></div>
                        <?php } ?>
                    </div>
                <?php }else{ ?>
                    <div class="col emptyColumn"><div class="slightlysmallmediumtext txtAqua"></div><div class="slightlymediumlargetext txtWhite"></div></div>
                <?php } ?>

                <!-- Places Visited -->
                <?php if(isset($places) && !empty($places)){ ?>
                <div class="col">
                    <div class="slightlysmallmediumtext txtAqua">PLACES VISITED</div>
                    <div class="slightlymediumlargetext txtWhite tour__place--visited"><?=$places?></div>
                </div>
                <?php }else{
                    ?>
                    <div class="col emptyColumn"><div class="slightlysmallmediumtext txtAqua"></div><div class="slightlymediumlargetext txtWhite"></div></div>
                    <?php
                } ?>

                <div class="col">
                    <?php if($priceType == 2 || $BookingOnlineAvailable == "N"){?>
                        <a href="javascript:;" onclick="smoothScroll('DatesAndPrices')" title="INQUIRE ABOUT THIS TRIP"><div class="btn reserveBtn buttonArrow">INQUIRE ABOUT THIS TRIP</div></a>
                    <?php }else{ ?> 
						<?php if(!DISABLE_BOOKING) { ?>
                        	<a href="javascript:;" onclick="smoothScroll('DatesAndPrices')" title="RESERVE YOUR SPOT"><div class="btn reserveBtn buttonArrow">RESERVE YOUR SPOT</div></a>
						<?php } else { ?>
							<a href="#emailus-popup" rel="modal:open" title="Email Us"><div class="btn reserveBtn">CONTACT US TO RESERVE SPOT</div></a>
						<?php } ?>
                    <?php } ?>
                    
                </div>
            </div>
        </div>
    </section>
    
    <!-- Tour Description -->
    <section class="backgroundLightGray notmargin secondaryTourDetails">
        <a id="TripDescription" class="anchor"></a>
        <div class="contentWrapper row tripDescriptionWrapper">
            <div class="floatleft halfwidth">
                <!-- Tour Description -->
                <div class="tripDescription readMore">
                    <?php if(isset($tourDescription) && !empty($tourDescription)){ ?>
                        <div class="tourDescriptionContainer">
                            <div class="txtNavyBlue sectionTitle"><span class="sprites tripDescriptionIcon lightBlueIcon"></span><?=strtoupper($SeoH1Title)?></div>
                            <div class="content txtNavyBlue">
                                <?php echo nl2br($tourDescription); ?>
                            </div>
                            <div class="hidden readMoreExpand">READ MORE ></div>
                            <div class="strLogAndEndLog txtNavyBlue">
                                <?php if(!empty($startPlace)){ ?>
                                    <span>Start Location: <strong><?=$startPlace?></strong></span>
                                <?php } ?>
                                <?php if(!empty($endPlace)){ ?>
                                    <span>End Location: <strong><?=$endPlace?></strong></span>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if(isset($highlights) && count($highlights) > 0){?>
                        <div class="tourHighlightContainer">
                            <div class="txtNavyBlue sectionTitle"><span class="sprites topHighlightsIcon lightBlueIcon"></span><span>TOP HIGHLIGHTS</span></div>
                            <a id="TopHighlights" class="anchor"></a>
                            <ul class="txtNavyBlue mediumtext more">
                                <?php
								 	$highlightCounter = 0;
									ksort($highlights);
									if(isset($_GET['adminaa'])) { print_r($highlights); }
									foreach($highlights as $hvalue) { 
										$highlightCounter += 1;
										if($highlightCounter == 13) {
											echo '<div class="hidden highlights_readmoreSection">';
										}
									?>
                                    <li><?=$hvalue?></li>
                                <?php }
								if($highlightCounter >= 13) {
									echo '</div>';
								} ?>
                            </ul>
                            <?php
                            	if($highlightCounter >= 13) {
									echo '<div class="highlights_readmoreButton">READ MORE ></div>';
								}
							?>
                        </div>
                    <?php } ?>
                    <a href="#itinerary" rel="modal:open"><div class="btn viewItineraryBtn buttonArrow">DOWNLOAD BROCHURE</div></a>
                </div>
            </div>
            <div class="floatleft halfwidth">
                <!-- Maps -->
                <div class="maps">
                <?php if(!empty($googleMap) || file_exists(TOUR_MAP_PATH.$tourID.'.jpg')) { ?>
                    <?php if(empty($googleMap)){
                        if(file_exists(TOUR_MAP_PATH.$tourID.'.jpg')) { ?>
                            <div id="mapDisplay"><a href="<?=TOUR_MAP_URL.$tourID?>.jpg" title="<?=$tourName?> Map" data-sub-html="<?=$tourName?> Map" class="imageZooming"><div style="background:url(<?=TOUR_MAP_URL.$tourID?>.jpg) center center no-repeat; background-size:contain;" class="floatright mapContents" ></div></a></div>
                        <?php }
                    }else{ ?>
						<div id="overlayMap">
                        <iframe src="<?=$googleMap?>" class="floatright iframeMap mapContents"></iframe>
						</div>
                    <?php } 
                }else{ ?>
                    <img src="<?=IMAGE_URL?>404_map.jpg" class="floatright" />
                <?php } ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Photo Gallery -->
    <?php if(isset($gallery[0]['LargeLink'])) { ?>    
    <section class="gallery backgroundLightGray notmargin padding80">
        <a id="Gallery" class="anchor"></a>
        <div class="contentWrapper">
            <br />
            <div class="txtNavyBlue sectionTitle"><span class="sprites galleryIcon"></span>PHOTO GALLERY</div>
            <br />
            <div id="gallerySlider">
            <?php foreach($gallery as $gkey=>$gvalue) { ?>
                <div class="galleryBox">
                    <a rel="modal:open" target="_self" href="#galleryZoom<?=$gkey?>" data-rel="popup" data-position-to="window" data-transition="fade" class="imageZooming gallery" title="<?=$gvalue['Caption']?>" data-sub-html="<?=$gvalue['Caption']?>"><div style="background:url(<?=IMAGE_URL.'gallery/'.$gvalue['ThumbnailLink']?>) center center no-repeat; background-size:cover; display: block; height: 200px; width: 100%;"></div></a>
                </div>
                
            <?php } ?>
            </div>
        </div>
    </section>
    <?php } ?>
    <?php if(isset($gallery[0]['LargeLink'])) { ?>
    	 <?php foreach($gallery as $gkey=>$gvalue) { ?>
			<div class="modal galleryPhotos" id="galleryZoom<?=$gkey?>">
                <?php if (isset($_GET['admin'])) { 
                    if ($gkey > 0) { ?>
                <button class="slick-prev slick-arrow gallery-prev" type="button" style="display: block;">Previous</button>
                    <?php } ?>
                <img src="<?=IMAGE_URL.'gallery/'.$gvalue['LargeLink']?>" style="width:100%;" alt="<?=$gvalue['Caption']?>">
                    <?php if ($gkey < count($gallery) - 1) { ?>
                <button class="slick-next slick-arrow gallery-next" type="button" style="display: block;">Next</button>
                    <?php } ?>
                <?php } else { ?>
                <img src="<?=IMAGE_URL.'gallery/'.$gvalue['LargeLink']?>" style="width:100%;" alt="<?=$gvalue['Caption']?>">
                <?php } ?>
            </div>
         <?php } ?>  
    <?php } ?>  
    <!-- End Of Photogallery -->

    <!-- Testimonials -->
    <?php if(isset($testimonials) && !empty($testimonials) && count($testimonials)>0) { ?>
    <section class="notmargin addPadding tourTestimonials">
        <div class="contentWrapper">
            	<div class="txtNavyBlue sectionTitle">TESTIMONIALS</div>
                <div class="homepageTestimonials">
                <?php foreach($testimonials as $tvalue) { ?>
                    <div>
                        <div class="homeTestimonialStyle center">
                            <?=$tvalue['Content']?><br /><br /><?=$tvalue['Name']?>
                        </div>
                    </div>
                <?php } ?>
                </div>
        </div>
    </section>
    <?php } ?>
    <!-- End of Testimonials -->
    <!-- Itinerary -->
    <section class="itinerary backgroundLightGray notmargin">
        <a id="Itinerary" class="anchor"></a>
        <div class="contentWrapper">
            <div class="itineraryContainer">
                <div class="txtNavyBlue sectionTitle">
                    <span class="sprites privateandcustomizable lightBlueIcon"></span>
                    <?=$tourTypeID == '3' || $tourTypeID == '6' ? 'SAMPLE ITINERARY (CUSTOMIZABLE)' : 'ITINERARY'?>
                </div>
                <div class="itineraryDaysContainer">
                <?php
                foreach ($itinerary as $ikey => $ivalue) {
                    $meals	=	array();
                    if ($ivalue['Breakfast'] == 1) {
                        $meals[]	=	'Breakfast'; 
                    }
                    if ($ivalue['Lunch'] == 1) {	
                        $meals[]	=	'Lunch'; 
                    }
                    if ($ivalue['Dinner'] == 1) { 	
                        $meals[]	=	'Dinner'; 
                    }
                ?>
                    <div class="itinDay">
                        <div class="dayHeader"><?=stripslashes($ivalue['DayHeader'])?></div>
                        <hr />
                        <div class="dayDescription"><?=stripslashes($ivalue['DayDescription'])?></div>
                        <?php if(!empty($ivalue['PlaceName'])) {?><div class="overnight smallmediumtext">Overnight: <?=$ivalue['PlaceName']?></div><?php } ?>
                        <?php if(count($meals)>0) {?><div class="meals smallmediumtext">Meals: <?=implode(', ',$meals)?></div><?php } ?>
                    </div>
                <?php 
                } 
                ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End of Itinerary -->
    <!-- Dates and Price -->
    <section class="backgroundLightGray notmargin datesAndPrices">
        <a id="DatesAndPrices" class="anchor"></a>
        <div class="contentWrapper row">
            <div class="floatleft halfwidth">
            	<div class="txtNavyBlue sectionTitle"><span class="sprites datesPriceIcon lightBlueIcon"></span>DATES & PRICES</div>
            </div>
            <div class="floatleft halfwidth">
                <?php if($priceType == 2){ ?>
                    <div class="monthBubbleSection customBubble">
                        <!-- Availability -->
                        <div class="floatleft">Availability: &nbsp; </div>
                        <?php $months	=	$customQuoteMonths  =   explode(',',$months);
                            if(count($months)<12) {
                                foreach($months as $mvalue) { ?>
                                    <div class="monthBubble"><?=$mvalue?></div>
                            <?php } ?> 
                        <?php } else { ?>
                        <div class="monthBubble">AVAILABLE ALL YEAR</div>
                        <?php } ?>
                        
                        <div class="clearfloat"></div>
                    </div>
                <?php }else{ ?>
                    <div class="floatright creditcard-wrapper">We accept  <img src="<?=IMAGE_URL?>creditcards.png" class="creditcard" /></div>
                <?php } ?>
            </div>
        </div>
        <div class="contentWrapper">
            <?php if(count($datePrices) > 0){ ?>
                <!-- Prices -->
                <div class="table fullwidth center  <?php if($priceType == 2) echo "priceTypeOne"; else echo "priceTypeTwo"; ?>">
                    <!-- Header -->
                    <div class="row txtWhite backgroundNavyBlue">
                        <?php if ($priceType == 1) { ?>
                        <div class="cell">AVAILABILITY</div>
                        <?php } ?>
                        <?php if($priceType==2) { ?>
                            <div class="cell">ACCOMMODATION</div>
                            <div class="cell">START PLACE</div>
                            <div class="cell">END PLACE</div>
                            <div class="cell">PRICE FROM</div>
                            <div class="cell"></div>
                        <?php } else { ?>
                            <div class="cell">START DATE</div>
                            <div class="cell">END DATE</div>
                            <div class="cell">PRICE</div>
                            <div class="cell">SINGLE SUPPLEMENT</div>
                            <? if($tourTypeID=='1' || $tourTypeID=='2') { ?><div class="cell">DEPOSIT</div> <? } ?>
                            <div class="cell">BOOK</div>
                        <?php } ?>
                    </div>
                    <!-- Body -->
                    <?php foreach($datePrices as $dkey => $dvalue){ 
                        $discountedPrice	=	NULL;
                        $dvalue				=	$dvalue[$departureCountry];
                        if($priceType==1) {
							$startDate 			=	date('D, d M Y', strtotime($dkey));
							$endDate			=	date('D, d M Y', strtotime($startDate. ' + '.($tourDuration-1).' days'));
                            // 60 days out must disable online booking - from Tiara on May 28, 2024
                            $sixtyDaysOut       =   false;
                            $departure          =   new DateTime($startDate);
                            $today              =   new DateTime();
                            $aug19              =   new DateTime('2024-08-19');
                            $daysOut            =   $today->diff($departure)->format("%r%a");
                            if ($daysOut <= 60) {
                                $sixtyDaysOut   =   true;
                            }
						} else {
                            $temp       		=	explode(" ", stripslashes($dkey)); //remove 'accommodation' from string
                            if(strtolower($temp[count($temp) - 1]) == "accommodation"){
                                $accomodation       =   $temp[0];
                            }else{
                                $accomodation = stripslashes($dkey);
                            }
                        }
                        $price				=	$currencySymbol.number_format($dvalue['LandCost']).' '.$currencyCode;
                        if(!empty($dvalue['Discount'])) {
							$discountedPrice	=	$currencySymbol.number_format($dvalue['LandCost']-$dvalue['Discount']).' '.$currencyCode;
                        }
                        $singleSup			=	(!empty($dvalue['SingleSup']))?$currencySymbol.number_format($dvalue['SingleSup']).' '.$currencyCode:'N/A';
						$depositPrice		=	$currencySymbol.number_format($deposit).' '.$currencyCode;
						if(isset($originalDeposit) && !empty($originalDeposit)) { $originalDepositPrice		=	$currencySymbol.number_format($originalDeposit).' '.$currencyCode; }
                        $finalPrice			=	(isset($discountedPrice))?$dvalue['LandCost']-$dvalue['Discount']:$dvalue['LandCost'];
						$secondaryStartPlace	=	(isset($dvalue['StartPlace']) && !empty($dvalue['StartPlace']))?$dvalue['StartPlace']:$startPlace;
						$secondaryEndPlace	=	(isset($dvalue['EndPlace']) && !empty($dvalue['EndPlace']))?$dvalue['EndPlace']:$endPlace;
                        if (isset($_GET['admin'])) $dvalue['Availability'] = 'Sold Out';
                    ?>
                        <div class="row txtNavyBlue body"<?=$dvalue['Availability'] == 'Sold Out' ? ' style="color: #01a9bd;"' : ''?>>
                            <?php if ($priceType == 1) { ?>
                                <div class="cell"><?=strtoupper($dvalue['Availability'])?></div>
                            <?php } ?>
                            <?php if($priceType == 2){ ?>
                                <div class="cell"><?=$accomodation?></div>
                                <div class="cell"><?=$secondaryStartPlace?></div>
                                <div class="cell"><?=$secondaryEndPlace?></div>
                                <div class="cell"><div class="priceList <?php if(!empty($discountedPrice)) echo 'strikeOut';?>"><?
                                        if(!empty($discountedPrice)) { echo '<span>'; }
                                        echo $price;
                                        if(!empty($discountedPrice)) { echo '</span>'; }
                                        if(!empty($discountedPrice)) { echo '<span class="txtRed">'.$discountedPrice.'</span>'; }
                                    ?></div>
                                </div>
                                <div class="cell"><a class="button buttonArrow backgroundNavyBlue txtWhite inquireBtn<?=$dvalue['Availability'] == 'Sold Out' ? ' disabled' : ''?>" href="<?=$dvalue['Availability'] == 'Sold Out' ? '#' : '#customquote-popup'?>" rel="modal:open" data-accommodation="<?=$accomodation?>"><?=$dvalue['Availability'] == 'Sold Out' ? 'SOLD OUT' : 'INQUIRE'?></a></div>
                            <?php }else{ ?>
                                <div class="cell"><?=$startDate?></div>
                                <div class="cell"><?=$endDate?></div>
                                <div class="cell"><div class="priceList <?php if(!empty($discountedPrice)) echo 'strikeOut';?>"><?
                                            if(!empty($discountedPrice)) { echo '<span>'; }
                                            echo $price;
                                            if(!empty($discountedPrice)) { echo '</span>'; }
                                            if(!empty($discountedPrice)) { echo '<span class="txtRed">'.$discountedPrice.'</span>'; }
                                            
                                ?></div></div>
                                <div class="cell 2"><?=$singleSup?></div>
                               	<? if($tourTypeID=='1' || $tourTypeID=='2') { ?> <div class="cell s3"><?php if(isset($originalDeposit) && !empty($originalDeposit)) {  ?><div class="txtRed strikeOut"><span><?=$originalDepositPrice?></span></div><?php } ?> <?=$depositPrice?></div><? } ?>
                                <div class="cell 3">
                                <?php if($BookingOnlineAvailable=="N" || ($BookingOnlineAvailable == "Y" && $dvalue['Availability'] == 'Sold Out')) { ?>
                                    <a class="button buttonArrow backgroundNavyBlue txtWhite inquireBtn<?=$dvalue['Availability'] == 'Sold Out' ? ' disabled' : ''?>" href="<?=$dvalue['Availability'] == 'Sold Out' ? '#' : '#customquote-popup'?>" rel="modal:open" ><?=$dvalue['Availability'] == 'Sold Out' ? 'SOLD OUT' : 'INQUIRE'?></a>
                                <?php } else { ?>
									<?php if(!DISABLE_BOOKING && ($sixtyDaysOut === false || (in_array($tourID, $sixtyDaysOutException) && $today->diff($aug19)->format("%r%a") >= 0))) { ?>
										<a class="button buttonArrow backgroundNavyBlue txtWhite bookNowBtn" href="<?=RESERVATION_URL.$_GET['q'].'/'.date('d-M-Y', strtotime($dkey))?>" target="_blank">BOOK NOW</a>
									<?php } else { ?>
										<a href="#emailus-popup" rel="modal:open" title="Email Us"><div class="button backgroundNavyBlue txtWhite inquireBtn">CONTACT US TO RESERVE SPOT</div></a>
									<?php } ?>
                                    
                                <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div> 
                <!-- End of Table -->
                <!-- As per Adrienne 23 Nov 2022 — Make pricing footnote appear for all tour types -->
                <div class="txtNavyBlue pricingFootnote">
                    <?php if ($priceType == 2) {
                        echo 'All prices are per person based on double occupancy and subject to local taxes - GST, PST or HST. <br /><br />';
                    }
                    if (!empty($pricingFootnote)) {
                        echo nl2br(stripslashes($pricingFootnote));
                    } ?>
                </div>
            <?php } else { ?>
                <!-- Empty table -->
                <div class="table fullwidth center">
                    <div class="row txtWhite backgroundNavyBlue">
                        <div class="cell long"></div>
                        <div class="cell short"></div>
                    </div>
                    <div class="row txtBlack body">
                        <div class="cell long txtNavyBlue"><?=!empty($removedPricingText) ? $removedPricingText : 'Interested in this trip? Contact Us for ' . (date('Y') + 1) . ' dates and prices'?></div>
                        <div class="cell short"><a class="button buttonArrow backgroundNavyBlue txtWhite inquireBtn" href="#customquote-popup" rel="modal:open" >INQUIRE</a></div>
                    </div>
                </div>
            <?php } ?>
            <br>
            <span class="txtRed">Applicable taxes vary depending on travel destination and are not included. Please ask your sales agent what extra taxes will be payable for your tour.</span>
        </div>
    </section>
        <!-- Inclusion And Exclusion -->
    <a id="InclusionExclusion" class="anchor"></a>
    <section class="backgroundLightGray notmargin" id="InclusionExclusion">
		
		<div class="contentWrapper inclusions-wrapper whychooseAV">
			<div class="larger txtNavyBlue sectionTitle">WHY CHOOSE ANDERSON VACATIONS?</div><br />
			<div class="table fullwidth center">
				
				<div class="row txtWhite backgroundNavyBlue">
					<div class="cell halfwidth"></div>
					<div class="cell quarterwidth">Anderson Vacations</div>
					<div class="cell quarterwidth">Other Companies</div>
				</div>
				<?php if($priceType == 2){ ?>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Independent Travel</h3>See what you want, where you want, how you want. Solo, with a friend, or with a group of friends.</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
				</div>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Canadian Travel Experts</h3>With at least 30 years of experience.</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"></div>
				</div>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Min. 95% Satisfaction Rate</h3>From past guests.</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"></div>
				</div>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Accreditation and Consumer Protection</h3>Feel confident booking because of a membership in all the following organizations:
						<br />
						<img src="../images/logos/accrediations/agents_logo11.jpg">
						<img src="../images/logos/accrediations/agents_logo12.jpg">
						<img src="../images/logos/accrediations/agents_logo13.jpg"></div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"></div>
				</div>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Sustainability</h3>Planting one tree for every passenger that travels with us.</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"></div>
				</div>
				<? } else { ?>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Small Group Tours</h3>Travel with a limited number of participants for a personalized journey with a tour leader.</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
				</div>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Experienced Tour Leaders</h3>Who have gone through intensive vetting and training.</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span><br />
    					<small>(But most contract their tour leaders from Anderson Vacations.)</small></div>
				</div>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Canadian Travel Experts</h3>With at least 30 years of experience.</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"></div>
				</div>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Min. 95% Satisfaction Rate</h3>From past guests.</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"></div>
				</div>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Travel to unique places, visit more attractions each day.</h3>Without the distractions of tipping.</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"></div>
				</div>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Activities and excursions included as part of the tour.</h3>(Not as add-ons.)</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"></div>
				</div>
				<div class="row txtNavyBlue body">
					<div class="cell halfwidth"><h3>Sustainability</h3>Planting one tree for every passenger that travels with us.</div>
					<div class="cell quarterwidth"><span class="sprites inclusionsIcon inexIcon"></span></div>
					<div class="cell quarterwidth"></div>
				</div>
				<? } ?>
			</div>
		</div>
		<p>&nbsp;</p>
		<br />
		
		
    	<div class="contentWrapper inclusions-wrapper">
        	<div class="floatleft halfwidth">
            	<?php if(count($inclusions)>0) { ?>
           		<div class="larger txtNavyBlue sectionTitle"><span class="sprites inclusionsIcon inexIcon"></span> WHAT'S INCLUDED</div>
                <ul class="inclusions txtSmaller includedList txtNavyBlue">
                	<?php foreach($inclusions as $ivalue) { ?>
                    <li><?=$ivalue?></li>
                    <?php } ?>
                </ul>
                <?php } ?>
            </div>
            <div class="floatleft halfwidth">
            	<?php if(count($exclusions)>0) { ?>
            	<div class="larger txtNavyBlue sectionTitle"><span class="sprites exclusionsIcon inexIcon"></span> EXCLUSIONS</div>
                <ul class="exclusions txtSmaller excludedList txtNavyBlue">
                	<?php foreach($exclusions as $evalue) { ?>
                    <li><?=$evalue?></li>
                    <?php } ?>
                </ul>
                <?php } ?>
            </div>
            <div class="clearfloat"></div>
    	</div>
		<p>&nbsp;</p>
		<br />
    </section>
    <!-- End of Inclusion & Exclusion -->
	
	<!-- Insurance Banner -->
	<a id="Insurance" class="anchor"></a>
	<section class="backgroundLightGray notmargin" id="Insurance">
		<div class="contentWrapper insurance-tourpage-wrapper">
			<a target="_blank" href="<?=LINK_INSURANCE?>" title="Insurance"></a>
		</div>
	</section>
	<!-- End of Insurance Banner -->
	
	<?php if($tourTypeID !==4) { ?>
		<?php if($tourTypeID !==3){ ?>
		<!-- Why Anderson Tour -->
		<section class="backgroundLightGray notmargin extraSectionPaddingBoth" id="whyAnderson">
			<div class="contentWrapper">
				<div class="whyAnderson boxWrapper">
					<h3 class="txtNavyBlue">Why Take An Anderson Tour?</h3>
					<div class="row">
						<div class="floatleft thirdWidth">
							<span class="sprites seasonedGuidesSmallIcon icon"></span>
							<div class="floatleft desc">
								<span>Seasoned Tour Guides</span>
								<span>Get a deeper understanding with storytelling tailored to your interests.</span>
							</div>
						</div>
						<div class="floatleft thirdWidth">
							<span class="sprites moreSpaceSmallIcon icon"></span>
							<div class="floatleft desc">
								<span>Space To Breathe</span>
								<span>We never max out buses even if we use the same size bus as the competition.</span>
							</div>
						</div>
						<div class="floatleft thirdWidth">
							<span class="sprites allInclusiveSmallIcon icon"></span>
							<div class="floatleft desc">
								<span>All Inclusive</span>
								<span>No hidden expenses along the way. Competitors offer activities as an extra - we don't</span>
							</div>
						</div>
					</div>
					<hr />
					<div class="row acta">
						<div class="floatleft"><img src="<?=IMAGE_URL?>website_images/security/security_acta.jpg" alt="ACTA" class="acta-img"/></div>
						<div class="floatleft txtSmaller"> Our guide training manual is accredited by ACTA/CITC Canadian Educational Standard Inc. Now used as the standard in educational college programs.</div>
					</div>
				</div>
			</div>
		</section>
		<!-- End of Why Anderson Tour -->
		<?php }else{ ?>
		<!-- Why Custom Tour -->
		<section class="backgroundLightGray notmargin extraSectionPaddingBoth" id="whyCustom">
			<div class="contentWrapper">
				<div class="whyCustom boxWrapper">
					<h3 class="txtNavyBlue">Why Take A Custom Tour?</h3>
					<div class="row">
						<div class="floatleft thirdWidth">
							<span class="sprites privateandcustomizable icon"></span>
							<div class="floatleft desc">
								<span>Private & Customizable</span>
								<span>You can see what you want, when you want, how you want. A trip that's perfectly timed and well organized.</span>
							</div>
						</div>
						<div class="floatleft thirdWidth">
							<span class="sprites uniqueexperience icon"></span>
							<div class="floatleft desc">
								<span>Unique Experience</span>
								<span>Experiences that help you take in the region in a different way. Can combine your trip with our group tours. Advice to help you get the most out of your trip.</span>
							</div>
						</div>
						<div class="floatleft thirdWidth">
							<span class="sprites freedomtoexplore icon"></span>
							<div class="floatleft desc">
								<span>Freedom to Explore</span>
								<span>Time to enjoy and take in each place. Add days in places you want to explore. Do only the activities you want to do.</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- End of Why Custom Tour -->
		<?php } ?>
    <?php } ?>
    <!-- Featured Activites -->
    <?php if($featuredActivities !== false){ ?>
    <section class="nomargin featuredActivities" id="featuredActivities">
        <div class="contentWrapper">
            <br />
            <div class="txtNavyBlue sectionTitle"><span class="sprites featuredActivities"></span>FEATURED ACTIVITIES</div>
            <div class="featuredActivitiesSlider">
                <?php foreach($featuredActivities as $fakey=>$favalue){ ?>
                    <div class="featuredActivitiesBox">
                        <div style="background:url(<?=IMAGE_URL?>featuredActivities/thumbnail/<?=$fakey?>.jpg) no-repeat; background-size:cover;"></div>
                        <div>
                            <!-- Title -->
                            <div class="mediumtext"><a class="txtNavyBlue" title="<?=$favalue['FaName']?>" href="featured-activities/<?=$favalue['FaFriendlyUrl']?>"><?=limitText($favalue['FaName'],0,40,NULL,'...')?></a></div>
                            <!-- Description -->
                            <div class="txtBlack smallmediumtext"><?=limitText($favalue['FaDescription'], 0, 200, NULL, '...')?></div>
                            <a class="underline txtNavyBlue smallmediumtext"  title="<?=$favalue['FaName']?>" href="featured-activities/<?=$favalue['FaFriendlyUrl']?>">Read More &gt;</a>
                        </div>
                    </div>
                <?php }?>
            </div>
        </div>
    </section>
    <?php } ?>
    <!-- End of Featured Activities -->

    <!-- Cant find tour -->
    <section class="backgroundLightGray notmargin paddingBottom80" id="cantFindTour">
        <div class="contentWrapper">
            <!-- Cant find Tour? -->
            <div class="cantFindTour boxWrapper row">
                <div class="floatleft">
                    <span class="txtLarger">Can't find what you're looking for? </span>
                    <span>Our specialists can take away the stress and create a custom trip tailored to your exact interests and budget.</span>
                </div>
                <div class="floatleft">
                    <a href="#customquote-popup" rel="modal:open"><div class="btn customQuoteBtn">Get A Custom Quote</div></a>
                    <span class="txtNavyBlue">OR CALL 
                        <span>
                            <span><span class="sprites phoneIcon"></span><?=PHONE_NUMBER?></span>
                        </span>
                    </span>
                </div>
            </div>
            <div class="row boxWrapper noBGColor">
                <div class="floatleft thirdWidth">
                    <span class="sprites privateandcustomizable"></span>
                    <div class="floatleft">
                        <span>Custom Trip Plans</span>
                        <span class="txtSmaller">You can see what you want, when you want, how you want.</span>
                    </div>
                </div>
                <div class="floatleft thirdWidth">
                    <span class="sprites uniqueexperience"></span>
                    <div class="floatleft">
                        <span>Unique Experiences</span>
                        <span class="txtSmaller">Experiences that help you take in the region in a different way.</span>
                    </div>
                </div>
                <div class="floatleft thirdWidth">
                    <span class="sprites freedomtoexplore"></span>
                    <div class="floatleft">
                        <span>Freedom To Explore</span>
                        <span class="txtSmaller">Time to take in each place with only the tours you want to do.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of Cant find tour -->

    <!-- Hotel -->
    <?php if($tourTypeID==3 && isset($_GET['admin'])) {?>
		<?php if(count($hotels)>0) { ?>
        <section class="nomargin  accommodations">
        	<a id="Accommodations" class="anchor"></a>
            <div class="contentWrapper">
                <br />
                <div class="larger rcbold txtNavyBlue center"><span class="sprites accommodationIcon"></span>ACCOMMODATIONS</div>
                <br />
                <div class="center quarter3width slightlysmallmediumtext">The following is a list of sample hotels at some locations included on this tour. The hotels shown here are meant to provide a general sense of the standard of hotel we usually aim for; they are not necessarily confirmed for your chosen departure.</div>
                <br />
                <div class="hotelSlider">
                <?php foreach($hotels as $hkey=>$hvalue) { ?>
                    <div class="hotelBox">
                        <div style="background:url(<?=IMAGE_URL?>hotel/thumbnail/<?=$hkey?>.jpg) no-repeat; background-size:cover;"></div>
                        <div>
                        	<div class="mediumtext">
                                <a class="txtNavyBlue" title="<?=$hvalue['HotelName']?>" href="<?=$hvalue['HotelLink']?>" rel="nofollow" target="_blank">
                                    <?=limitText($hvalue['HotelName'],0,40,NULL,'...')?>
                                </a>
                                <span>
                                    <?php for($x=0; $x<$hvalue['HotelRating']; $x++) { ?>
                                    <img src="<?=IMAGE_URL?>staraccommodation.png" class="stars" alt="<?=$hvalue['HotelRating']?> Hotel Rating"><?php } ?>
                                </span>
                        </div>
                            <?php /* <div class="mediumtext"><a class="txtNavyBlue" title="<?=$hvalue['HotelName']?>" href="hotel/<?=$hvalue['HotelFriendlyUrl']?>"><?=limitText($hvalue['HotelName'],0,40,NULL,'...')?></a><span><?php for($x=0; $x<=$hvalue['HotelRating']; $x++) { ?><img src="<?=IMAGE_URL?>staraccommodation.png" class="stars" alt="<?=$hvalue['HotelRating']?>Hotel Rating"><?php } ?></span></div> */ ?>
                            <?php if(isset($_GET['admin'])){
                                ?><div class="txtBlack smallmediumtext"><?=$hvalue['HotelDescription']?></div><?php
                            }else{
                                ?><div class="txtBlack smallmediumtext"><?=limitText($hvalue['HotelDescription'], 0,220,NULL,'...')?></div><?php
                            }?>
                            <a class="underline txtNavyBlue smallmediumtext"  title="<?=$hvalue['HotelName']?>" href="hotel/<?=$hvalue['HotelFriendlyUrl']?>">Read More &gt;</a>
                            <a class="txtNavyBlue rbold" href="<?=$hvalue['HotelLink']?>" rel="nofollow" title="<?=$hvalue['HotelName']?> Website" target="_blank">Click here to visit hotel website  &gt;</a>
                        </div>
                    </div>
                <?php } ?>
                </div>
                
                <!-- <br />
                <div class="center"><a <a href="javascript:;" onclick="document.location.hash='DatesAndPrices';" class="button buttonArrow backgroundNavyBlue txtWhite rmedium standardButton center">VIEW DATES &amp; PRICES</a></div> -->
            </div>
        </section>
    <?php } }?>


    <!-- FAQ -->
    <?php if(count($schFaq) > 0){ ?>
    <section class="notmargin padding80" id="faq">
        <a id="FAQ" class="anchor"></a>
        <div class="contentWrapper relative fullWidth paddingBottom20">
            <div class="txtNavyBlue sectionTitle"><span class="sprites faqIcon"></span>FREQUENTLY ASKED QUESTIONS</div>
            <a href="#gotaquestion-popup" rel="modal:open"><div class="btn askQuestionBtn buttonArrow">Ask A Question</div></a>
        </div>
        <?php foreach($schFaq as $fkeyName=>$fschvalue) { ?>
            <div class="contentWrapper">
                <div class="FAQTitle">
                    <?php if($fkeyName==1) { echo 'Tour Questions'; } else { echo 'Booking & Flight Questions'; }?>
                </div>
            </div>
            <div class="contentWrapper faq">
                <?php foreach($fschvalue as $fvalue) {?>
                    <h3><?=$fvalue['FaqQuestion']?></h3>
                    <div class="faq__res">
                        <div class="faq__res--content"><?=$fvalue['FaqContent'];?></div>
                    </div>
                <?php }?>
            </div>
        <?php }?>
    </section>
    <?php  } ?>
    <!-- End of FAQ -->
    <!-- Tours You May Also Like -->
    <?php if (in_array('37', $tour['KeywordTags'])) { ?>
    <section class="notmargin addPadding backgroundLightGray">
        <div class="contentWrapper extraSectionPaddingBoth">
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">MULTI DAY TOURS</span>
            </p>
            <div class="tourSlider">
                <?php foreach ($multiDayTours as $skey => $svalue) { ?>
                <div class="floatleft searchResult">
                    <?php include(INC_PATH . 'tourBox.php'); ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <section class="notmargin addPadding backgroundLightGray">
        <div class="contentWrapper extraSectionPaddingBoth">
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">TWO DAY TOURS</span>
            </p>
            <div class="tourSlider">
                <?php foreach ($twoDayTours as $skey => $svalue) { ?>
                <div class="floatleft searchResult">
                    <?php include(INC_PATH . 'tourBox.php'); ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <section class="notmargin addPadding backgroundLightGray">
        <div class="contentWrapper extraSectionPaddingBoth">
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">ONE DAY TOURS</span>
            </p>
            <div class="tourSlider">
                <?php foreach ($oneDayTours as $skey => $svalue) { ?>
                <div class="floatleft searchResult">
                    <?php include(INC_PATH . 'tourBox.php'); ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php } else { ?>
    <section class="notmargin addPadding backgroundLightGray">
        <div class="contentWrapper extraSectionPaddingBoth">
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">TOURS YOU MAY ALSO LIKE</span>
            </p>
            <div class="tourSlider">
                <?php foreach ($relatedTours as $skey => $svalue) { ?>
                <div class="floatleft searchResult">
                    <?php include(INC_PATH . 'tourBox.php'); ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php } ?>
    <!-- End of Tours You May Also Like -->
    <!-- Have More Questions -->
    <section class="backgroundLightGray notmargin padding80" id="moreQuestions">
        <div class="contentWrapper">
            <!-- Cant find Tour? -->
            <div class="moreQuestions boxWrapper row">
                <div class="floatleft">
                    <span class="txtLarger">Ready? Have More Questions? </span>
                    <span>Over 25 years offering custom trips and small group tours.</span>
                </div>
                <div class="floatleft">
                    <a  href="#gotaquestion-popup" rel="modal:open"><div class="btn moreQuestionBtn">INQUIRE ABOUT THIS TRIP</div></a>
                    <span class="txtNavyBlue">OR CALL 
                        <span>
                            <span><span class="sprites phoneIcon"></span><?=PHONE_NUMBER?></span>
                        </span>
                    </span>
                </div>
            </div>
			<?php if($tourTypeID !==4) { //why anderson for partners hide ?>
            <div class="row boxWrapper noBGColor">
                <div class="floatleft thirdWidth">
                    <span class="sprites seasonedGuidesSmallIcon"></span>
                    <div class="floatleft">
                        <span>Seasoned Tour Guides</span>
                        <span class="txtSmaller">Get a deeper understanding with storytelling tailored to your interests.</span>
                    </div>
                </div>
                <div class="floatleft thirdWidth">
                    <span class="sprites moreSpaceSmallIcon"></span>
                    <div class="floatleft">
                        <span>Space To Breathe</span>
                        <span class="txtSmaller">We never max out buses even if we use the same size bus as the competition.</span>
                    </div>
                </div>
                <div class="floatleft thirdWidth">
                    <span class="sprites allInclusiveSmallIcon"></span>
                    <div class="floatleft">
                        <span>All Inclusive</span>
                        <span class="txtSmaller">No hidden expenses along the way. Competitors offer activities as an extra - we don't</span>
                    </div>
                </div>
            </div>
			<?php } ?>
        </div>
    </section>
    <!-- End of have more questions -->

    <!-- Itinerary Popup -->
    <div id="itinerary" class="modal">
        <a class="backgroundNavyBlue smallButton txtWhite printItin" href="<?php echo PDF_ITIN_URL . $tourFriendlyUrl; ?>"><span class="sprites printIcon"></span>DOWNLOAD</a>
    	<div class="itineraryContent" id="printContent">
        <div class="floatleft eightywidth">
        	<div class="smalltext">Tour Code</div>
            <div class="mediumlargetext"><?=$tourID?></div>
        </div>
        <div class="floatleft twentywidth">
        	<div class="floatright">
            	<span class="sprites smallLogo"></span>
            </div>
        </div>
        <div class="clearfloat"></div>
        <br />
        <div class="fullwidth backgroundNavyBlue txtWhite itinTourHeader"><?=$tourName?></div>
         <div class="floatleft eightywidth">
            <div class="smallmediumtext rmedium txtNavyBlue"><?=$tourDuration?> days</div>
        </div>
        <div class="floatleft twentywidth">
        	<div class="floatright smalltext txtNavyBlue">
            	Created On: <?php echo date('d M Y');?>
            </div>
        </div>
        <br><br>
        <div class="fullwidth">
            <img class="fullwidth" src="<?=$tourBackground?>" alt="<?=$tour['TourBannerImgAlt']?>">
        </div>
        <br>
        <?php
        if (!empty($highlights)) {
        ?>
        <div class="itinTourSubheader fullwidth">Highlights</div>
        <ul class="itinList">
            <?php
            foreach ($highlights as $value) {
                echo "<li>$value</li>";
            }
            ?>
        </ul>
        <br>
        <?php
        }
        if (!empty($inclusions)) {
        ?>
        <div class="itinTourSubheader fullwidth">Inclusions</div>
        <ul class="itinList">
            <?php 
            foreach ($inclusions as $value) {
                echo "<li>$value</li>";
            }
            ?>
        </ul>
        <br>
        <?php
        }
        if (!empty($exclusions)) {
        ?>
        <div class="itinTourSubheader fullwidth">Exclusions</div>
        <ul class="itinList">
            <?php 
            foreach ($exclusions as $value) {
                echo "<li>$value</li>";
            }
            ?>
        </ul>
        <br>
        <?php
        }
        if (count($datePrices) > 0) {
        ?>
        <div class="itinTourSubheader fullwidth">Dates & Prices</div>
        <div class="table fullwidth center popupDatesAndPrices <?php if($priceType == 2) echo "priceTypeOne"; else echo "priceTypeTwo"; ?>">
            <div class="row txtWhite backgroundNavyBlue">
            <?php if ($priceType == 1) { ?>
                <div class="cell">AVAILABILITY</div>
            <?php } ?>
            <?php
            if ($priceType == 2) {
            ?>
                <div class="cell">ACCOMODATION</div>
                <div class="cell">START PLACE</div>
                <div class="cell">END PLACE</div>
                <div class="cell">PRICE FROM</div>
            <?php
            }
            else {
                ?>
                <div class="cell">START DATE</div>
                <div class="cell">END DATE</div>
                <div class="cell">PRICE</div>
                <div class="cell">SINGLE SUPPLEMENT</div>
                <div class="cell">DEPOSIT</div>
            <?php
            }
            ?>
            </div>
            <?php
            foreach ($datePrices as $dkey => $dvalue) {
                $discountedPrice    =   NULL;
                $dvalue             =   $dvalue[$departureCountry];
                if ($priceType == 1) {
                    $startDate  =   date('D, d M Y', strtotime($dkey));
                    $endDate    =   date('D, d M Y', strtotime($startDate . ' + ' . ($tourDuration - 1). ' days'));
                }
                else {
                    $temp       =   explode(" ", stripslashes($dkey));
                    if (strtolower($temp[count($temp) - 1]) == "accommodation") {
                        $accomodation   =   $temp[0];
                    }
                    else {
                        $accomodation   =   stripslashes($dkey);
                    }
                }
                $price  =   $currencySymbol . number_format($dvalue['LandCost']) . ' ' . $currencyCode;
                if (!empty($dvalue['Discount'])) {
                    $discountedPrice    =   $currencySymbol . number_format($dvalue['LandCost'] - $dvalue['Discount']) . ' ' . $currencyCode;
                }
                $singleSup      =   !empty($dvalue['SingleSup']) ? $currencySymbol . number_format($dvalue['SingleSup']) . ' ' . $currencyCode : 'N/A';
                $depositPrice   =   $currencySymbol . number_format($deposit) . ' ' . $currencyCode;
                if (isset($originalDeposit) && !empty($originalDeposit)) {
                    $originalDepositPrice   =   $currencySymbol . number_format($originalDeposit) . ' ' . $currencyCode;
                }
                $finalPrice             =   isset($discountedPrice) ? $dvalue['LandCost'] - $dvalue['Discount'] : $dvalue['LandCost'];
                $secondaryStartPlace    =   isset($dvalue['StartPlace']) && !empty($dvalue['StartPlace']) ? $dvalue['StartPlace'] : $startPlace;
                $secondaryEndPlace      =   isset($dvalue['EndPlace']) && !empty($dvalue['EndPlace']) ? $dvalue['EndPlace'] : $endPlace;
                if (isset($_GET['admin'])) $dvalue['Availability'] = 'Sold Out';
                ?>
            <div class="row txtNavyBlue body"<?=$dvalue['Availability'] == 'Sold Out' ? ' style="color: #01a9bd;"' : ''?>>
                <?php if ($priceType == 1) { ?>
                <div class="cell"><?=strtoupper($dvalue['Availability'])?></div>
                <?php } ?>
                <?php
                if ($priceType == 2) {
                ?>
                <div class="cell"><?= $accomodation ?></div>
                <div class="cell"><?= $secondaryStartPlace ?></div>
                <div class="cell"><?= $secondaryEndPlace ?></div>
                <div class="cell">
                    <div class="priceList <?php if (!empty($discountedPrice)) echo 'strikeOut'; ?>">
                    <?php
                    if (!empty($discountedPrice)) {
                        echo '<span>$' . $price . '</span><span class="txtRed">' . $discountedPrice . '</span>';
                    }
                    else {
                        echo $price;
                    }
                    ?>
                    </div>
                </div>
                <?php
                }
                else {
                ?>
                <div class="cell"><?= $startDate ?></div>
                <div class="cell"><?= $endDate ?></div>
                <div class="cell">
                    <div class="priceList <?php if (!empty($discountedPrice)) echo 'strikeOut'; ?>">
                    <?php
                    if (!empty($discountedPrice)) {
                        echo '<span>$' . $price . '</span><span class="txtRed">' . $discountedPrice . '</span>';
                    }
                    else {
                        echo $price;
                    }
                    ?>
                    </div>
                </div>
                <div class="cell"><?= $singleSup ?></div>
                    <?php
                    if ($tourTypeID == '1' || $tourTypeID == '2') {
                    ?>
                <div class="cell">
                        <?php
                        if (isset($originalDeposit) && !empty($originalDeposit)) {
                        ?>
                    <div class="txtRed strikeOut">
                        <span><?= $originalDepositPrice ?></span>
                    </div>
                        <?php
                        }
                        echo $depositPrice;
                        ?>
                </div>
                <?php
                    }
                }
                ?>
            </div>
            <?php
            }
            ?>
        </div>
        <?php
        if ($priceType == 2 || $tourTypeID == '4') {
        ?>
        <div class="txtNavyBlue pricingFootnote">
            All prices are per person based on double occupancy and subject to local taxes - GST, PST or HST.<br><br>
            <?php
            if (!empty($pricingFootnote)) {
                echo '* ' . nl2br(stripslashes($pricingFootnote));
            }
            ?>
        </div>
        <?php
        }
        ?>
        <br>
        <?php
        }
        ?>
        <div class="itinTourSubheader fullwidth">Itinerary</div>
        <br />
    	<?php 
        foreach($itinerary as $ikey=>$ivalue) { 
			$meals	=	array();
			if($ivalue['Breakfast']==1) { 	$meals[]	=	'Breakfast'; }
			if($ivalue['Lunch']==1) { 		$meals[]	=	'Lunch'; }
			if($ivalue['Dinner']==1) {	 	$meals[]	=	'Dinner'; }
		?>
        	<div class="itinDay">
                <div class="dayHeader"><?=$ivalue['DayHeader']?></div>
                <hr />
                <div class="dayDescription"><?=stripslashes($ivalue['DayDescription'])?></div>
                <?php if(!empty($ivalue['PlaceName'])) {?><div class="overnight smallmediumtext">Overnight: <?=$ivalue['PlaceName']?></div><?php } ?>
                <?php if(count($meals)>0) {?><div class="meals smallmediumtext">Meals: <?=implode(', ',$meals)?></div><?php } ?>
            </div>
      	<?php } ?>
        </div>
    </div>
    <!-- End of Itinerary Popup -->
</div>
<?php if($priceType == 2 || $BookingOnlineAvailable == "N"){?>
	<a href="javascript:;" onclick="smoothScroll('DatesAndPrices')" title="INQUIRE ABOUT THIS TRIP"><div class="reserveYourBookingFixed btn backgroundNavyBlue txtWhite hidden">INQUIRE ABOUT THIS TRIP</div></a>
<?php }else{ ?> 
	<?php if(!DISABLE_BOOKING) { ?>
		<a href="javascript:;" onclick="smoothScroll('DatesAndPrices')" title="RESERVE YOUR SPOT"><div class="reserveYourBookingFixed btn backgroundNavyBlue txtWhite hidden">RESERVE YOUR SPOT</div></a>
	<?php } else { ?>
		<a href="#emailus-popup" rel="modal:open" title="Email Us"><div class="btn reserveBtn reserveBtnFixed">CONTACT US TO RESERVE SPOT</div></a>
	<?php } ?>
<?php } ?>

<script>

//FAQ
$(function(){
    $('.faq').on('click', 'h3', function(){ //FAQ Accordion
        $(this).next().addClass('current'); // to exclude current item from other faq content

        $('.faq').find('.faq__res').each(function(){ //close all opened questions
            if(!$(this).hasClass('current')) $(this).removeClass('open');
        });

        if($(this).next().hasClass('open')){ //if response opened, close
            $(this).next().removeClass('open');
        }else $(this).next().addClass('open'); //if response closed, open

        $(this).next().removeClass('current');
    })
});
	
window.onscroll = function() {destinationScrollFunctions()};

var navBar =	document.getElementById("destinationSubMenu");
var sticky = $("#destinationSubMenu").offset();

function destinationScrollFunctions() {
	if($(window).width() < 1024) {
	}else {
		$("#destinationSubMenu").css({
				"top":'',
				"z-index":'',
				"position":'',
				"width":''
		});
	  if(window.pageYOffset >= (sticky.top-159)) {
		navBar.classList.add("sticky");
        $('.travelAgentLogin').css('visibility', 'hidden');
	  }else{
		navBar.classList.remove("sticky");
        $('.travelAgentLogin').css('visibility', 'visible');
	  }
	}
}

function clickMenu() {
	var x = document.getElementById("myTopnav");
	if (x.className === "navBar") {
    	x.className += " responsive";
  	} else {
    	x.className = "navBar";
  	}	
}

//Readmore
let tourDescContentHeight = $('.readMore').find('.tourDescriptionContainer').children('.content').css('height');
tourDescContentHeight = parseInt(tourDescContentHeight.replace("px", ""));
if(tourDescContentHeight > 98){
    //ReadMore
    $('.readMore').find('.tourDescriptionContainer').children('.content').addClass('readMoreContent');
    $('.readMoreExpand').removeClass('hidden');
}

$('.readMoreExpand').on('click', function(){
    if($('.readMore').find('.tourDescriptionContainer').children('.content').hasClass('readMoreContent')){ // Close
        $('.readMore').find('.tourDescriptionContainer').children('.content').removeClass('readMoreContent');
        $('.readMoreExpand').text('READ LESS');
    }else{ // Expand
        $('.readMore').find('.tourDescriptionContainer').children('.content').addClass('readMoreContent');
        $('.readMoreExpand').text('READ MORE >');
    }
})


$('.highlights_readmoreButton').on('click', function(){
    if($('.highlights_readmoreSection').hasClass('hidden')){ // Close
        $('.highlights_readmoreSection').removeClass('hidden');
        $('.highlights_readmoreButton').text('READ LESS');
    }else{ // Expand
        $('.highlights_readmoreSection').addClass('hidden');
        $('.highlights_readmoreButton').text('READ MORE >');
    }
});

$(document).ready(function(){
    $('.gallery-prev').on('click', function(){
        const imageID   =   parseInt($(this).parent('.galleryPhotos').attr('id').replace('galleryZoom', ''));
        $.modal.close();
        $('#galleryZoom' + (imageID - 1)).modal();
    });
    $('.gallery-next').on('click', function(){
        const imageID   =   parseInt($(this).parent('.galleryPhotos').attr('id').replace('galleryZoom', ''));
        $.modal.close();
        $('#galleryZoom' + (imageID + 1)).modal();
    });
});
</script>