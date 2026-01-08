<div class="bodyWrapper">
	<?php if(!isset($_GET['preview'])) { ?>
    	<div class="fadeLargeBanner <? if($displayAwardImage) { echo 'removeMarginofLB'; } ?>" style="background:<?=$pageBackground?>">
            <div class="contentWrapper condensedWrapper">
				<p>&nbsp;</p><p>&nbsp;</p>
                <div class="whiteBox">
                    <h1 class="rbold txtNavyBlue"><?=$title?></h1>
                    <br />
                    <span class="rbold txtNavyBlue subTagLine">See the best of your destination with exclusive and unique tours no one else offers.</span>
                    <br /><br />
                    <div class="additionalTourHighlighter">
                        <div class="container">
                            <?php foreach($subCatDescription as $skey=>$svalue) { ?>
                            <div class="subCat">
                                <div>
                                    <span class="sprites <?=$svalue['icon']?>Icon icon"></span>
                                    <div class="subCatDescription">
                                        <div class="subCatTitle"><?=$skey?></div>
                                        <?=$svalue['description']?>
                                    </div>
                                </div>
                            </div>
                            
                            <?php } ?>
                            
                        </div>
                    </div>
                    <div class="clearfloat"></div>
                </div>
                
            </div>
            <? if($displayAwardImage) { ?>
               <div class="awardImage">
                   <div class="contentWrapper condensedWrapper">
                    <img src="<?=$awardImage?>" title="Favorite Tour Operator - Domestic Canada!">
                   </div>
               </div>
       		<? } ?>
			
			
			<?php if(!isset($_GET['preview'])) { ?>
    <div class="contentWrapper condensedWrapper <? if($displayAwardImage) { echo 'pushdownSearch'; }?>" id="mainSearch">
        <div class="filterSearch">
        	<div class="center">
            	<div class="txtWhite txtLeft rbold filterText <? if($displayAwardImage) { echo 'overrideBlackText'; }?>">Filter trip by:</div> 
            </div>
            <form method="get" action="<?=LINK_SEARCH?>" id="searchTours">
            <?php if(isset($_GET['searchResults'])){ ?>
                <input type="hidden" name="searchResults" value="<?=$_GET['searchResults']?>"/>
            <?php } ?>
            <?php if(isset($_GET['province'])){ ?>
                <input type="hidden" name="province" value="<?=$_GET['province']?>" />
            <?php } ?>
            <?php if (isset($_GET['region'])) { ?>
                <input type="hidden" name="region" value="<?=$_GET['region']?>">
            <?php } ?>
        	<div class="searchBox center">
            	<div class="floatleft filterWidth">
                    <select class="fullwidth" name="destination">
                    	<option value="">Destination</option>
                        <?php foreach($destinationsByRegion as $region => $destinations) { ?>
                            <optgroup label="<?=$region?>">
                                <?php foreach ($destinations as $destination) { ?>
                                <option value="<?=$destination?>"<?=!empty($_GET['destination']) && $_GET['destination'] == $destination ? ' selected' : ''?>><?=$destination?></option>
                                <?php } ?>
                            </optgroup>
                        <?php } ?>
                    </select>
            	</div>
                <div class="floatleft filterWidth">
                    <select class="fullwidth" name="tripStyle">
                        <option value="">Types of Travel</option>
                        <?php foreach ($tourTypes as $tourTypeID => $tourType) { 
                            switch ($tourType) {
                                case 'Classic':
                                    $tourTypeName   =   'Classic Tours';
                                    break;
                                case 'Distinction':
                                    $tourTypeName   =   'Distinction Tours';
                                    break;
                                case 'Independent':
                                    $tourTypeName   =   'Independent Travel';
                                    break;
                                default:
                                    $tourTypeName   =   $tourType;
                                    break;
                            }
                            ?>
                        <option value="<?=$tourType?>"<?=!empty($_GET['tripStyle']) && $_GET['tripStyle'] == $tourType ? ' selected' : ''?>><?=$tourTypeName?></option>
                        <?php } ?>
                    </select>
                </div>
            	<!-- <div class="floatleft filterWidth">
                	<select class="fullwidth" name="region">
                    	<option>Region</option>
                        <?php foreach($destinationRegionList['Regions'] as $dkey=>$dvalue) { ?>
                        	<option value="<?=$dvalue['RegionName']?>" <?php if(isset($_GET['region']) && $_GET['region']==$dvalue['RegionName']) { echo 'selected'; }?>><?=$dvalue['RegionName']?></option>
                        <?php } ?>
                    </select>
            	</div> -->
                <div class="floatleft filterWidth">
                	<select class="fullwidth" name="waysToTravel">
                    	<option value="">Ways to Travel</option>
                        <?php foreach($destinationRegionList['Keywords'] as $dkey=>$dvalue) { ?>
                        	<option value="<?=$dvalue['KeywordName']?>" <?php if(isset($_GET['waysToTravel']) && $_GET['waysToTravel']==$dvalue['KeywordName']) { echo 'selected'; }?>><?=$dvalue['KeywordName']?></option>
                        <?php } ?>
                    </select>
            	</div>
                <div class="floatleft filterWidth">
                	<select class="fullwidth" name="availability">
                        <option value="">Availability</option>
                        <!-- display tour of all years -->
                        <option value="All Year Round" <?php if(isset($_GET['availability']) && $_GET['availability']=="All Year Round"){ echo 'selected'; } ?> >All Year Round</option>
                        <!-- display months -->
                        <?php foreach($destinationRegionList['Months'] as $dkey=>$dvalue) { ?>
                        	<option value="<?=$dvalue['MonthLongName']?>" <?php if(isset($_GET['availability']) && $_GET['availability']==$dvalue['MonthLongName']) { echo 'selected'; }?>><?=$dvalue['MonthLongName']?></option>
                        <?php } ?>
                    </select>
            	</div>
                <div class="clearfloat"></div>
            </div>
			</form>
        </div>

    </div>
    <?php } else { ?>
    <div class="contentWrapper">
        <div class="filterSearch">
        	<div class="center txtNavyBlue">
            	<div class="txtNavyBlue txtLeft">Filter trip by:</div> 
            </div>
			<form method="get" action="<?=LINK_SEARCH?>">
        	<div class="searchBox center backgroundNavyBlue">
            	<div class="floatleft quarterwidth">
                	<select class="fullwidth" name="destination">
                    	<option>Destination</option>
                        <?php foreach($destinationsByRegion as $region => $destinations) { ?>
                            <optgroup label="<?=$region?>">
                                <?php foreach ($destinations as $destination) { ?>
                                <option value="<?=$destination?>"<?=!empty($_GET['destination']) && $_GET['destination'] == $destination ? ' selected' : ''?>><?=$destination?></option>
                                <?php } ?>
                            </optgroup>
                        <?php } ?>
                    </select>
            	</div>
            	<div class="floatleft quarterwidth">
                	<select class="fullwidth" name="region">
                    	<option>Region</option>
                        <?php foreach($destinationRegionList['Regions'] as $dkey=>$dvalue) { ?>
                        	<option value="<?=$dvalue['RegionName']?>" <?php if(isset($_GET['region']) && $_GET['region']==$dvalue['RegionName']) { echo 'selected'; }?>><?=$dvalue['RegionName']?></option>
                        <?php } ?>
                    </select>
            	</div>
                <div class="floatleft quarterwidth">
                	<select class="fullwidth" name="waysToTravel">
                    	<option>Ways to Travel</option>
                        <?php foreach($destinationRegionList['Keywords'] as $dkey=>$dvalue) { ?>
                        	<option value="<?=$dvalue['KeywordName']?>" <?php if(isset($_GET['waysToTravel']) && $_GET['waysToTravel']==$dvalue['KeywordName']) { echo 'selected'; }?>><?=$dvalue['KeywordName']?></option>
                        <?php } ?>
                    </select>
            	</div>
                <div class="floatleft quarterwidth">
                	<select class="fullwidth" name="availability">
                        <option>Availability</option>
                        <!-- display tour of all years -->
                        <option value="All Year Round" <?php if(isset($_GET['availability']) && $_GET['availability']=="All Year Round"){ echo 'selected'; } ?> >All Year Round</option>
                        <!-- display months -->
                        <?php foreach($destinationRegionList['Months'] as $dkey=>$dvalue) { ?>
                        	<option value="<?=$dvalue['MonthLongName']?>" <?php if(isset($_GET['availability']) && $_GET['availability']==$dvalue['MonthLongName']) { echo 'selected'; }?>><?=$dvalue['MonthLongName']?></option>
                        <?php } ?>
                    </select>
            	</div>
                <div class="clearfloat"></div>
            </div>
            <div class="txtNavyBlue">
                <input type="text" placeholder="Search" name="searchResults" <?php if(isset($_GET['searchResults'])) { echo 'value="'.$_GET['searchResults'].'"'; }?>  />
                <input type="submit" value="SEARCH">
            </div>
			</form>
        </div>

    </div>
    <?php } ?>
			
        </div>
       
    <?php } else { ?>
	<div class="shortBanner" style="background:<?=$pageBackground?>">
    	<h1 class="rbold txtWhite center"><?=$title?></h1>
    </div>
    <?php } ?>
    

    <!-- Search Results -->
    <section class="tourSearchResults">
    	<div class="contentWrapper">
        	<div class="center">
            	<?php if(count($searchedTours)>0) {?>
					<?php foreach($searchedTours as $skey=>$svalue) { ?>
                    <div class="floatleft searchResult">
                        <?php include(INC_PATH.'tourBox.php'); ?>
                    </div>
                    <?php } ?>
                	<div class="clearfloat"></div>
                <?php } else { ?>
                	<?php if( (isset($_GET['destination'])) ||
						(isset($_GET['region'])) ||
						(isset($_GET['waysToTravel'])) ||
						(isset($_GET['searchResults'])) ||
						(isset($_GET['availability']))) { ?>
                    <strong style="font-size: 1.5em;">There are 0 Trip Results</strong>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Featured Activities -->
    <?php if(isset($searchedFeaturedActivities) && count($searchedFeaturedActivities) > 0){ ?>
    <section class="nomargin featuredActivities backgroundLightGray" id="featuredActivities">
        <div class="contentWrapper">
            <br />
            <div class="txtNavyBlue sectionTitle"><span class="sprites featuredActivities"></span>FEATURED ACTIVITIES</div>
            <!-- Desktop version  -->
            <div class="featuredActivities-desktop-version">
                <div class="featuredActivities-wrapper">
                    <?php foreach($searchedFeaturedActivities as $fakey=>$favalue){ ?>
                        <div class="featuredActivitiesBox">
                            <div class="navyBlueStrip" style="background:url(<?=IMAGE_URL?>featuredActivities/thumbnail/<?=$fakey?>.jpg) no-repeat; background-size:cover;"></div>
                            <div>
                                <!-- Title -->
                                <div class="mediumtext initialTxtStyle"><a class="txtNavyBlue" title="<?=$favalue['FaName']?>" href="featured-activities/<?=$favalue['FaFriendlyUrl']?>"><?=limitText($favalue['FaName'],0,35,NULL,'...')?></a></div>
                                <!-- Description -->
                                <div class="txtBlack contentTxtSize initialTxtStyle"><?=limitText($favalue['FaDescription'], 0, 200, NULL, '...')?></div>
                                <a class="underline txtNavyBlue smallmediumtext readmore initialTxtStyle"  title="<?=$favalue['FaName']?>" href="featured-activities/<?=$favalue['FaFriendlyUrl']?>">Read More &gt;</a>
                            </div>
                        </div>
                    <?php }?>
                </div>
                <div class="show-all-btn initialTxtStyle open-tours-btn"></div>
            </div>
            <!-- Mobile version -->
            <div class="featuredActivities-mobile-version">
                <div class="featuredActivities-slider">
                    <?php foreach($searchedFeaturedActivities as $fakey=>$favalue){ ?>
                        <div class="featuredActivitiesBox">
                            <div class="navyBlueStrip" style="background:url(<?=IMAGE_URL?>featuredActivities/thumbnail/<?=$fakey?>.jpg) no-repeat; background-size:cover;"></div>
                            <div>
                                <!-- Title -->
                                <div class="mediumtext initialTxtStyle"><a class="txtNavyBlue" title="<?=$favalue['FaName']?>" href="featured-activities/<?=$favalue['FaFriendlyUrl']?>"><?=limitText($favalue['FaName'],0,35,NULL,'...')?></a></div>
                                <!-- Description -->
                                <div class="txtBlack contentTxtSize initialTxtStyle"><?=limitText($favalue['FaDescription'], 0, 200, NULL, '...')?></div>
                                <a class="underline txtNavyBlue smallmediumtext readmore initialTxtStyle"  title="<?=$favalue['FaName']?>" href="featured-activities/<?=$favalue['FaFriendlyUrl']?>">Read More &gt;</a>
                            </div>
                        </div>
                    <?php }?>
                </div>
            </div>
        </div>
    </section>
    <?php } ?>


    <section class="backgroundLightGray notmargin addPadding initialTxtStyle">
    	<div class="contentWrapper cantfindDatesorTours-wrapper">
        	<?php include(INC_PATH.'cantfindDatesorTours.php'); ?>
    	</div>
    </section>
    
    <section>
    	<div class="condensedWrapper  additionalTourHighlighter-wrapper initialTxtStyle">
            <div class="additionalTourHighlighter">
                <div class="container">
                    <?php foreach($subCatDescription as $skey=>$svalue) { ?>
                    <div class="subCat">
                        <div>
                            <span class="sprites <?=$svalue['icon']?>Icon icon"></span>
                            <div class="subCatDescription">
                                <div class="subCatTitle"><?=$skey?></div>
                                <?=$svalue['description']?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="clearfloat"></div>
        </div>
    </section>
 
    <!-- How we Travel -->
    <section>
        <div class="contentWrapper initialTxtStyle">
        	<p class="center rcbold txtNavyBlue mainHeaderTextSize">HOW WE <span class="sprites howWeTravel"></span>?</p>
        </div>
    </section>
    
    <!-- How we Travel #2 -->
    <section class="howWeTravel2 initialTxtStyle">
        <div class="contentWrapper">
        	<?php include(INC_PATH.'howWeTravel.php'); ?>
        </div>
    </section>
    
    <section class="right-before-footer initialTxtStyle">
    	<?php include(INC_PATH.'securityMembers.php'); ?>
    </section>
</div>



<?php if(!isset($_GET['preview'])) { ?>
	<script>
		$('#searchTours select').change(
		function(){
			 $(this).closest('form').trigger('submit');
			 /* or:
			 $('#formElementId').trigger('submit');
				or:
			 $('#formElementId').submit();
			 */
		});
	</script>
<?php } ?>

<script>

let featuredActivitiesHeight = $('.featuredActivities-desktop-version').find('.featuredActivities-wrapper').height(); //If too many contents, hide contents apart from the firs trow

if(featuredActivitiesHeight > 540) $('.featuredActivities-desktop-version').find('.featuredActivities-wrapper').addClass('openFeaturedActivities');
else $('.show-all-btn').css('display', 'none');

$('.show-all-btn').on('click', function(){
    if($(this).hasClass('open-tours-btn')) {
        $(this).removeClass('open-tours-btn');
        $(this).addClass('close-tours-btn');
        $('.featuredActivities-wrapper').removeClass('openFeaturedActivities');
    }else{
        $(this).addClass('open-tours-btn');
        $(this).removeClass('close-tours-btn');
        $('.featuredActivities-wrapper').addClass('openFeaturedActivities');
    } 
});

$('.featuredActivities-mobile-version').find('.featuredActivities-slider').slick({ //Mobile version featured activities slide
        dots: false,
        lazyLoad: 'ondemand',
        infinite: true,
        speed: 400,
        useCSS:true,
        easing: true,
        slidesToShow: 5,
        slidesToScroll: 1,
        responsive: [
        {
            breakpoint: 1650,
            settings: {
            slidesToShow: 4,
            slidesToScroll: 1,
            infinite: true,
            dots: false
            }
        },
        {
            breakpoint: 1200,
            settings: {
            slidesToShow: 3,
            slidesToScroll: 1,
            infinite: true,
            dots: false
            }
        },
        {
            breakpoint: 900,
            settings: {
            slidesToShow: 2,
            slidesToScroll: 1,
            infinite: true,
            dots: false
            }
        },
        {
            breakpoint: 800,
            settings: {
            slidesToShow: 1,
            slidesToScroll: 1,
            infinite: true,
            dots: false
            }
        }
    ]
});

</script>

<script>
//add sticky filter btn to document
document.querySelector("body").insertAdjacentHTML("beforeend", `
<div class="sticky-cta-filter" style="display:none;">
	<a class="button btnBackgroundColor txtWhite" href="javascript:;"><svg width="20px" height="15px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M15 10.5A3.502 3.502 0 0 0 18.355 8H21a1 1 0 1 0 0-2h-2.645a3.502 3.502 0 0 0-6.71 0H3a1 1 0 0 0 0 2h8.645A3.502 3.502 0 0 0 15 10.5zM3 16a1 1 0 1 0 0 2h2.145a3.502 3.502 0 0 0 6.71 0H21a1 1 0 1 0 0-2h-9.145a3.502 3.502 0 0 0-6.71 0H3z" fill="#fff"></path></svg> Filter Trips</a>
</div>
<div id="filterTrips" style="display:none;"><a class="closeFilter">X</a>` + document.querySelector(".filterSearch").outerHTML + `</div>
`);
</script>
<script>
if (istest === true) {
    fbq('track', 'Search');
}
</script>