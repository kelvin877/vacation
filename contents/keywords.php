<?php if ($keywordID == '89') { ?>
<style>
.navbar-two-content .navBar a {
    width: unset !important;
    font-size: 17px;
    outline: 0;
    font-weight: 600;
    padding: 15px;
}

.zr-comingSoonTour {
	text-align: center;
	font-size: 50px;
	color: #62b9e1;
	font-weight: 600;
	padding-top: 4%;
}

.bodyWrapper.zr-bodyWrapper {
	padding-bottom: 0;
}

.zr-territoryLandAcknowledgements {
	background-color: #02375f;
	text-align: center;
	margin-top: 0 !important;
}

.zr-territoryLandAcknowledgements h2 {
	font-size: 40px;
	font-family: 'rmedium';
	color: #fff;
}

.zr-territoryLandAcknowledgements p {
	font-size: 16px;
	line-height: 26px;
	color: #fff;
	padding: 0 10%;
	font-family: 'rregular';
}

.zr-bodyWrapper .tourSlider.slick-initialized.slick-slider .slick-list.draggable .slick-track {
	margin: auto;
}

.sticky {
	top: 120px !important;
    position: fixed !important;
}

.destinationSubMenu {
	position: static;
}
 
.destinationSubMenu .navBar {
    margin-top: -27px !important;
    display: flex;
    justify-content: space-between;
}

.right-before-footer {
	margin-bottom: 0px;
}

body.transparentHeader  .bodyWrapper {
    padding-top: 90px !important;
}
body.transparentHeader header.header-navbar .topBar {
    background: rgba(2,55,95,1) !important;
}
header .anderson-logo { 
      height: unset;  
}
.header-navbar .nav-search { 
    padding-top: 54px;
}
#keywords .bodyWrapper .largeBackground img {
    object-fit: cover;
    object-position: top left;
}
.zr-calgaryRotary-para {
    text-align: center;
    font-size: 17px;
    padding: 0 8%;
    color: #555;
    margin: 0;
    margin-bottom: 40px;
    line-height: 24px;
}
.lineUnderText { 
    margin-bottom: 40px;
}
.zr-tourBreadCrumb-div {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.zr-feature-breadCrumb span {
    padding: 7px 12px;
    background-color: #fac734;
    color:rgb(255, 255, 255);
    text-shadow: none;
    font-weight: 600;
    font-size: 16px;
    display: inline-block;
    position: absolute;
    top: 10%;
    left: 0;
    font-style: italic;
    font-family: poppins;
}
.zr-feature-breadCrumb .zr-tag-bg {
	background: linear-gradient(-45deg, #56caf5, #194c89, #fac734, #fac734);
	background-size: 400% 400%;
	animation: gradient 10s ease infinite;
}

@keyframes gradient {
	0% {
		background-position: 0% 50%;
	}
	50% {
		background-position: 100% 50%;
	}
	100% {
		background-position: 0% 50%;
	}
}

.zr-tour-days {
    margin-top: 10% !important;
    padding-top: 15px;
}
.zr-t-tour-name{
    
    padding-bottom: 10px;
}

.zr-feature-breadCrumb p {
    margin: 8px 0 3px 0;
    color: #fff;
    font-size: 1.8em; 
    text-shadow:none;
    line-height: 30px;
}
.zr-feature-breadCrumb a {
    text-shadow: none;
    font-size: 14px;
    margin: 10px 0 0 0;
}
 .zr-tourBreadCrumb-inner {
    position: relative;
    padding: 35px 25px;
    background: #02375fdb;
    border-radius: 6px;
    text-align: left;
    display: inline-block;
    
}
.zr-feature-breadCrumb {
    text-align: right;
}
@media only screen and (max-width: 1500px) {
	.zr-bodyWrapper .contentTxtSize {
		padding-top: 50px;
	}
	.extraSectionPaddingBoth {
        padding: 20px 10px;
    }
}

@media only screen and (max-width: 1400px) {
    .bodyWrapper {
        padding-top: 157px !important;
    }
    .zr-calgaryRotary-para { 
        padding: 0 2%; 
    }
	.destinationSubMenu .navBar {
		max-width: 1400px;
		overflow-x: scroll;
		display: flex !important;
	}
	.destinationSubMenu .navBar::-webkit-scrollbar {
		height: 4px;
	}
	.destinationSubMenu .navBar::-webkit-scrollbar-track {
		box-shadow: inset 0 0 5px #ddd;
		border-radius: 10px;
	}
	.destinationSubMenu .navBar::-webkit-scrollbar-thumb {
		background: #62b9e1;
	}

	.destinationSubMenu .navBar::-webkit-scrollbar-thumb:hover {
		background: #62b9e1;
	}
	.navbar-two-content .navBar a {
        width: 100% !important;
        max-width: 90px;
        min-width: 260px;
    }
    .navbar-two-content .navBar a {
        width: 100% !important;
        max-width: 90px;
        min-width: 260px;
    }
	.zr-bodyWrapper .txtNavyBlue.contentTxtSize {
		margin-top: 50px;
	}
	.destinationSubMenu .navBar a:hover,
	.destinationSubMenu .navBar a.active {
		box-shadow: none;
	}
	.zr-bodyWrapper .contentTxtSize {
		padding-top: 0%;
	}
}

@media only screen and (max-width: 1300px) {
	.destinationSubMenu .navBar {
		margin-top: -13px;
	}
	.zr-bodyWrapper .txtNavyBlue.contentTxtSize {
		margin-top: 40px;
	}
}

@media only screen and (max-width: 1123px) {
	.sticky {
		top: 163px !important;
	}
    .header-navbar .nav-search {
     display: none;
    }
    body.transparentHeader  .bodyWrapper {
    padding-top: 135px !important;
    }
}
 
@media only screen and (max-width: 1100px) {
	.zr-bodyWrapper .txtNavyBlue.contentTxtSize {
		margin-top: 20px;
	}
	.destinationSubMenu .navBar {
		max-height: inherit;
	}
    
    .largeBackground {
        height: 45vw !important; 
    }
  
.zr-feature-breadCrumb p { 
    font-size: 1.4em; 
}
}
@media only screen and (max-width: 900px) {
    .zr-feature-breadCrumb {
    width: 94%;
    margin: 8px auto 0 auto;
}
      .largeBackground {
        height: 54vw !important; 
    }
    .largeBackground > div > div {
    bottom: 16%;
} 
.zr-feature-breadCrumb {
    text-align: left;
}
 .zr-tourBreadCrumb-div {
        flex-direction:column;
        align-items : flex-start;
    }
    .lineUnderText {
     margin-top: 40px;
}
    }
@media only screen and (max-width: 800px) {
 
	.zr-comingSoonTour {
		font-size: 30px;
	}
	.zr-territoryLandAcknowledgements p {
		padding-left: 0;
		padding-right: 0;
	}
    .zr-calgaryRotary-para {
      padding: 0 0%; 
        margin-bottom: 40px;
    }
    .zr-feature-breadCrumb p{
        font-size: 1.3em;
    }
    .largeBackground > div > div {
        bottom: 4% !important;
}
 
}

@media only screen and (max-width: 600px) {
    .zr-feature-breadCrumb { 
        gap: 0px;
        flex-direction: column;
        align-items: flex-start;
    }
 .largeBackground {
        height: 85vw !important; 
    }
    .zr-feature-breadCrumb a {
    margin: 6px 0 0 0;
}
}
@media screen and (max-width: 475px) {
	.navbar-two-content .navBar a {
		font-size: .85em;
	}

	.zr-territoryLandAcknowledgements h2 {
		font-size: 34px;
	}
    .largeBackground {
    height: 85vw !important;
    }
    .zr-feature-breadCrumb a { 
        margin: 6px 0 0 0;
    }
  .zr-feature-breadCrumb p {
    margin: 6px 0 5px 0;
}
}
</style>
<?php } ?>
<div class="bodyWrapper zr-bodyWrapper">
<?php if(!$notFound){?>
    <div class="largeBackground">
        <?php if(isset($tourBackground)){?>
            <img src="<?=$tourBackground?>" alt="<?=$region['RegionBannerImgAlt']?>"  width="1980" height="600" />
        <?php } ?>
        <div class="contentWrapper">
            <div class="zr-tourBreadCrumb-div">
                <div class="tourBreadCrumb">
                    <h1><?=strtoupper($keywordsLocationsName)?></h1>
                </div>
                <?php if ($keywordID == '89') { ?>
					<div class="zr-feature-breadCrumb">
						<div class="zr-tourBreadCrumb-inner">
										<span class="zr-tag-bg">Featured Tour</span>
										<p class="zr-tour-days ">2-DAY</P>
										 <p class="zr-t-tour-name">Southern Rockies </p>
                                         <a href="<?php echo DOMAIN_NAME; ?>/trip/two-day-worlds-first-international-peace-park-inspired-by-rotarians-indigenous-culture-and-ranching" class="button buttonArrow standardButton txtWhite btnBackgroundColor center">EXPLORE TOUR</a>
						</div>
						 
						 
					</div>
				<?php } ?>
			</div>
        </div>
     </div>

    <div class="tourDetails">
        <!-- Page SubMenu -->
        <div class="add-bottom destinationSubMenu navbar-<?=$numArray[$subtract]?>-content" id="destinationSubMenu">
            <div class="contentWrapper">
                <div class="navBar" id="myTopnav">
                <a href="javascript:;" id="About-link"  onclick="smoothScroll('About')" class="gotolinks active" data-goto="About-sec" title="Overview">Overview</a>
                <?php if(count($keywordTours) > 0) {?><a href="javascript:;" class="gotolinks" id="PopularTrips-link" data-goto="MostPopularTrips" onclick="smoothScroll('PopularTrips')" title="Popular Trips">Popular Trips</a><? } ?>
                <?php if(count($similarKeywordsLocations) > 0){ ?><a href="javascript:;" class="gotolinks" id="SimilarTours-link" data-goto="SimilarTours-sec" onclick="smoothScroll('SimilarTours')" title="Similar Tours">Similar Tours</a><? } ?>
                <?php if ($keywordID == '89') { ?>
                <a href="javascript:;" class="gotolinks" id="WhiteHatExcursions-link" data-goto="WhiteHatExcursions-sec" onclick="smoothScroll('WhiteHatExcursions')" title="June 21 – 24 Afternoon Tours">June 21 – 24 Afternoon Tours</a>
                <a href="javascript:;" class="gotolinks" id="oneDayTours-link" data-goto="oneDayTours-sec"  onclick="smoothScroll('oneDayTours')" title="One-day Tours">One-day Tours</a>
                <a href="javascript:;" class="gotolinks" id="indigenousTours-link" data-goto="indigenousTours-sec" onclick="smoothScroll('indigenousTours')" title="Indigenous Tours">Indigenous Tours</a>
                <!-- <a href="javascript:;" class="gotolinks" id="vocationalTours-link" data-goto="vocationalTours-sec" onclick="smoothScroll('vocationalTours')" title="Vocational Tours">Vocational Tours</a> -->
                <a href="javascript:;" class="gotolinks" id="multiDayTours-link" data-goto="multiDayTours-sec" onclick="smoothScroll('multiDayTours')" title="Multiday Tours">Multiday Tours</a>
                <a href="javascript:;" class="gotolinks" id="twoDayTours-link" data-goto="twoDayTours-sec" onclick="smoothScroll('twoDayTours')" title="Two-day Tours">Two-day Tours</a>
               
                <?php } ?>
                <a href="javascript:;" class="gotolinks" id="CustomQuote-link" data-goto="CustomQuote-sec" onclick="smoothScroll('CustomQuote')" title="Custom Trip">Custom Trip</a>
                <?php if (!$keywordID == '89') { ?>
                <a href="javascript:void(0);" class="icon" onclick="clickMenu()">
                    <i class="fa fa-bars"></i>
                </a>
                <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <section class="backgroundBabyBlue notmargin addPadding secondaryTourDetails">
        <a id="About" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth contentsec" id="About-sec">
            <div class="<?php if($showmap) { ?>floatleft halfwidth<?php } ?> txtNavyBlue contentTxtSize">
                <div class="larger rcbold txtNavyBlue allcaps">ABOUT <?=$keywordsLocationsName?></div>
                <br />
                <?=nl2br($keywordsLocationsShortDescription)?>
            </div>
			<?php if($showmap) { ?>
			<div class="floatleft halfwidth">
                <?php if(file_exists(IMAGE_PATH.'keywordslocations/map/'.$keywordID.'.jpg') && ($KeywordsLocationsGoogleMapCheck=='N' || empty($KeywordsLocationsGoogleMapCheck))){ ?>
                    <div id="mapDisplay">
                        <a href="<?=IMAGE_URL.'keywordslocations/map/'.$keywordID.'.jpg'?>" title="<?=$keywordsLocationsName?> Map" data-sub-html="<?=$keywordsLocationsName?> Map" class="imageZooming">
                            <div style="background:url(<?=IMAGE_URL.'keywordslocations/map/'.$keywordID?>.jpg) center center no-repeat; background-size:contain;" class="floatright" ></div>
                        </a>
                    </div>
                <?php }else{ ?>
					<?php if(!empty($KeywordsLocationsGoogleMap) && ($KeywordsLocationsGoogleMapCheck=='Y')) { ?>
						<iframe class="iframeMap floatright" src="https://www.google.com/maps/embed/v1/place?key=AIzaSyDwt95eWMdFZmDaMJIokPoc5-4ZDMTeptg&q=<?=$KeywordsLocationsGoogleMap?>" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
					<?php } else { ?>
						<?php /* <img src="<?=IMAGE_URL?>404_map.jpg" class="floatright" width="100%"/> */ ?>
					<?php } ?>
                <?php } ?>
            </div>
			<?php } ?>
			<div class="clearfloat"></div>
        </div>
        <? if($displayAwardImage) { ?>
         <div class="awardImage">
            <div class="contentWrapper">
                <img src="<?=$awardImage?>" title="Favorite Tour Operator - Domestic Canada!">
            </div>
         </div>
         <? } ?>
    </section>

    <!-- Tours -->
    <?php if ($keywordID != '89') {
    if(count($keywordTours) > 0) { ?>
    <section class="notmargin addPadding backgroundLightGray contentsec" id="MostPopularTrips">
         <a id="PopularTrips" class="anchor"></a> 
        <div class="contentWrapper extraSectionPaddingBoth">
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular"><span class="rcbold"><?=$keywordID == '92' ? 'TOURS' : 'MOST POPULAR TRIPS'?></span> FOR <?=$keywordsLocationsName?></p>
            <div class="tourSlider">
                <?php foreach($keywordTours as $skey=>$svalue){?>
                    <div class="floatLeft searchResult">
                        <?php include(INC_PATH.'tourBox.php'); ?>
                    </div>
                <?php } ?>
            </div>
            <?php if ($keyword['ShowPopularTripsOnly'] == 'N' && $keywordID != '92') { ?>
            <br />
            <a href="<?=LINK_SEARCH . '?keywordsLocations=' . $_GET['page']?>" class="button buttonArrow standardButton txtWhite btnBackgroundColor center viewAll">VIEW ALL <?=strtoupper($keywordsLocationsName)?></a>
            <?php } ?>
        </div>
    </section>
    <?php }
    } else { ?>
     <section class="notmargin addPadding backgroundLightGray">
        <!-- <a id="PopularTrips" class="anchor"></a> -->
      
         <!-- June 21 – 24 Afternoon Tours -->
         <div class="contentWrapper extraSectionPaddingBoth contentsec" id="WhiteHatExcursions-sec">
            <a id="WhiteHatExcursions" class="anchor"></a>
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">June 21 – 24 Afternoon Tours</span>
            </p>
            <p class="zr-calgaryRotary-para">And last, newly added are our White Hat Hospitality Excursions offered during the afternoons of June 21, 23 and 24.  These afternoon tours follow the morning general sessions and have you back to enjoy the Calgary Host Signature Events.  Short but impactful visits and tours such as making your own 3X wool Smithbilt Cowboy Hat, Exploring 17th Avenue including the Honky Tonk Cowboy Market, Spruce Meadows and a Cavalry Soccer game, an Inglewood Pedal Pub tour, a Foodie tour down Stephen Avenue and a visit to the Leighton Art Centre and Eau Claire Distillery in Millarville and Diamond Valley.</p>
            <?php
            if (!empty($whiteHatTour)) { ?>
            <div class="tourSlider">
                <?php foreach ($whiteHatTour as $skey => $svalue) { ?>
                    <div class="floatLeft searchResult">
                        <?php include(INC_PATH.'tourBox.php'); ?>
                    </div>
                <?php } ?>
            </div>
            <?php } else {?>
                <p class="zr-comingSoonTour">Coming Soon...</p>
            <?php } ?>    
        </div>

         <!-- One Day Tours -->
         <div class="contentWrapper extraSectionPaddingBoth contentsec" id="oneDayTours-sec">
            <a id="oneDayTours" class="anchor"></a>
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">ONE DAY TOURS</span> FOR <?=$keywordsLocationsName?>
            </p>
            <p class="zr-calgaryRotary-para">Visit Banff and Lake Louise for the day, or spend your time in Calgary at Heritage Park, the Calgary Zoo, TELUS Spark Science Centre, Studio Bell National Music Centre and brewery tour, or a walking tour of the highlights of downtown Calgary.</p>
            <div class="tourSlider">
                <?php foreach ($oneDayTours as $skey => $svalue) { ?>
                    <div class="floatLeft searchResult">
                        <?php include(INC_PATH.'tourBox.php'); ?>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- Indigenous Tours -->
          <div class="contentWrapper extraSectionPaddingBoth contentsec" id="indigenousTours-sec">
             <a id="indigenousTours" class="anchor"></a>
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">NEW INDIGENOUS TOURS</span>
            </p>
            <p class="zr-calgaryRotary-para"> JUST ADDED! Authentic Indigenous tours hosted by our Indigenous operators. Choose a single day on the Tsuut’ina Nation including a tour to the Buffalo Paddock. Or to Painted Warriors Ranch with a forest walk and archery lesson. Three days will take you north to Painted Warriors Ranch, Edmonton’s River Valley and sacred lands, and Metis Crossing. Learn about the culture, hear the stories, and enjoy the warm welcome by our Indigenous people</p>
            <?php
            if (!empty($newIndigenousTour)) { ?>
            <div class="tourSlider">
                    <?php
                $counter = 0; // Initialize counter
                foreach ($newIndigenousTour as $skey => $svalue) { 
            
                ?>
                    <div class="floatLeft searchResult">
                        <?php include(INC_PATH.'tourBox.php'); ?>
                    </div>
                <?php 
            
                } 
                ?>

            </div>
            <?php } else {?>
                <p class="zr-comingSoonTour">Coming Soon...</p>
            <?php } ?>  
        </div>

        <!-- Multiday Tours -->
        <div class="contentWrapper extraSectionPaddingBoth contentsec" id="multiDayTours-sec">
             <a id="multiDayTours" class="anchor"></a>
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">MULTI DAY TOURS</span> FOR <?=$keywordsLocationsName?>
            </p>
            <p class="zr-calgaryRotary-para">Explore the Canadian Rockies and into British Columbia with 4-day, 7-day or 12-day trips – even one that includes a return trip from Vancouver on the famous Rocky Mountaineer.  Spend 3 days at The Greatest Outdoor Show on Earth – the Calgary Stampede, or 4-days through beautiful central Alberta.</p>
            <div class="tourSlider">
                <?php foreach ($multiDayTours as $skey => $svalue) { ?>
                    <div class="floatLeft searchResult">
                        <?php include(INC_PATH.'tourBox.php'); ?>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- Vocational Tours -->
        <!-- <div class="contentWrapper extraSectionPaddingBoth contentsec" id="vocationalTours-sec" >
            <a id="vocationalTours" class="anchor"></a>
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">Rotary Vocational and Fellowship Tours</span>
            </p>
            <p class="zr-calgaryRotary-para"> JUST ADDED! Tours built to showcase our proud cowboy country, farming, Hutterite colonies, industries, educational institutes and programming, agriculture, and more. From one day experiences in Calgary to multiple days heading south to farm visits, and north to central Alberta. Fellowship, guest speakers, and educational topics we’d love to share.</p>
                -->
            <?php
           // if (!empty($vocationalTour)) { ?>
            <!-- <div class="tourSlider"> -->
                <?php // foreach ($vocationalTour as $skey => $svalue) { ?>
                    <!--<div class="floatLeft searchResult"> -->
                        <?php // include(INC_PATH.'tourBox.php'); ?>
                    <!-- </div> -->
                <?php //} ?>
           <!-- </div> -->
            <?php //} else {?>
                <!-- <p class="zr-comingSoonTour">Coming Soon...</p> -->
            <?php //} ?>  
        <!-- </div> -->
 
        <!-- Two Day Tours -->
        <div class="contentWrapper extraSectionPaddingBoth contentsec" id="twoDayTours-sec">
            <a id="twoDayTours" class="anchor"></a>
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">TWO DAY TOURS</span> FOR <?=$keywordsLocationsName?>
            </p>
             <p class="zr-calgaryRotary-para">Visit Waterton and the International Peace Park, inspired by Rotarians, east to the Hoodoos and Dinosaur Park, west to Banff and Lake Louise, and south to Brooks and Newell Region.</p>
            <div class="tourSlider">
                <?php foreach ($twoDayTours as $skey => $svalue) { ?>
                    <div class="floatLeft searchResult">
                        <?php include(INC_PATH.'tourBox.php'); ?>
                    </div>
                <?php } ?>
            </div>
        </div>

       
    </section>
    
    
    <?php } ?>
    <!-- Other Keywords -->
    <?php if(count($similarKeywordsLocations) > 0){ ?>
        <section class="extraMargin contentsec" id="SimilarTours-sec">
            <a id="SimilarTours" class="anchor"></a>
            <div class="contentWrapper tourstyles">
                <p class="txtNavyBlue center mainHeaderTextSize rcregular"><span class="sprites similarKeywordsIcon"></span><span class="rcbold">SIMILAR </span>TOURS</p>
                <br />
                <div class="tourBoxSlider-no-slider tourBoxSlider">
                    <?php
                    $counter = 1;
                    foreach($similarKeywordsLocations as $skey => $svalue){ ?>
                        <a class="destinationBox" id="<?php echo "box-" . $counter; ?>" href="<?php echo WEBSITE_URL . strtolower($svalue['KeywordsLocationsFriendlyUrl']); ?>"  title="<?=$svalue['KeywordsLocationsName']?>">
                        <div style="background:url(<?=KEYWORD_LOCATION_IMAGE_URL.'thumbnail/'.$skey?>.jpg) no-repeat center bottom; background-size:cover;"></div>
                        <div class="txtNavyBlue"><?=limitText($svalue['KeywordsLocationsName'], 0, 24, NULL, '...')?></div>
                        <div class="btnBackgroundColor txtWhite rmedium">VIEW ALL TRIPS &nbsp; ></div>
                        </a>
                    <?php $counter++; } ?>
                </div>
                <div class="btn show-all-btn open-tours-btn"></div>
                <div class="tourBoxSlider-slider tourBoxSlider">
                    <?php
                    $counter = 1;
                    foreach($similarKeywordsLocations as $skey => $svalue){ ?>
                        <a class="destinationBox" id="<?php echo "box-" . $counter; ?>" href="<?php echo WEBSITE_URL . strtolower($svalue['KeywordsLocationsFriendlyUrl']); ?>"  title="<?=$svalue['KeywordsLocationsName']?>">
                        <div style="background:url(<?=KEYWORD_LOCATION_IMAGE_URL.'thumbnail/'.$skey?>.jpg) no-repeat center bottom; background-size:cover;"></div>
                        <div class="txtNavyBlue"><?=limitText($svalue['KeywordsLocationsName'], 0, 24, NULL, '...')?></div>
                        <div class="btnBackgroundColor txtWhite rmedium">VIEW ALL TRIPS &nbsp; ></div>
                        </a>
                    <?php $counter++; } ?>
                </div>
            </div>
        </section>
    <?php } ?>

    <!-- Custom Quote -->
    <section class="backgroundLightGray notmargin addPadding right-before-footer contentsec" id="CustomQuote-sec">
    	<div class="contentWrapper cantfindDatesorTours-wrapper">
        	<a id="CustomQuote" class="anchor"></a>
        	<?php include(INC_PATH.'cantfindDatesorTours.php'); ?>
    	</div>
    </section> 
    <?php if ($keywordID == '89') { ?>
<!-- Treaty 7 Territory Land Acknowledgements -->
 <section class="zr-territoryLandAcknowledgements">
    <div class="contentWrapper extraSectionPaddingBoth">
        <h2>Treaty 7 Territory Land Acknowledgements</h2>
        <p> In the spirit of respect, reciprocity and truth, we honour and acknowledge Moh’kinsstis, and the traditional Treaty 7 territory and oral practices of the Blackfoot confederacy: Siksika, Kainai, Piikani, Stoney Nakoda Nations: Chiniki, Bearspaw, Goodstoney and Tsuut’ina Nation. We acknowledge that this territory is home to the Otipemisiwak Métis Government of the Métis Nation within Alberta Districts 5 and 6. Finally, we recognize all Nations – Indigenous and non – who live, work and play on this land and who honour and celebrate this territory. 
      <br>
      <br>
            This sacred gathering place allows us to engage in and demonstrate leadership on reconciliation.</p>    
    </div> 
</section>

<?php
}
}
?>

</div>

<script>
//NAV BAR
window.onscroll = function() {destinationScrollFunctions()};
// Get the About section element
const aboutSection = document.getElementById("About");
const navBar2 = document.getElementById("destinationSubMenu"); // Or your specific navBar selector

// Listen for scroll events
window.addEventListener("scroll", function() {
    // Get the position of the About section relative to the viewport
    const rect = aboutSection.getBoundingClientRect();
// console.log(rect.top);
    // Check if the top of the About section is out of view (above the top of the viewport)
    if (rect.top <= 0) {
        navBar2.classList.add("sticky");
    } else {
        navBar2.classList.remove("sticky");
    }
});



var navBar =	document.getElementById("destinationSubMenu");
var sticky = $("#destinationSubMenu").offset();


function destinationScrollFunctions() {
 

	if ($(window).width() < 960) {
	} else {
		$("#destinationSubMenu").css({
            "top":'',
            "z-index":'',
            "position":'',
            "width":''
        });
	  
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

//Tourbox only shows as slide in mobile
$('.tourBoxSlider-slider').slick({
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
            breakpoint: 550,
            settings: {
            slidesToShow: 1,
            slidesToScroll: 1,
            infinite: true,
            dots: false
            }
        }
        ]
});

let tourSliderHeight = $('.tourBoxSlider-no-slider').height(); //If too many contents, hide the contents apart from the first row
if($('.tourBoxSlider-no-slider').height() > 430) $('.tourBoxSlider-no-slider').addClass('openTours');
else  $('.show-all-btn').css('display', 'none');

$('.show-all-btn').on('click', function(){
    if($(this).hasClass('open-tours-btn')) {
        $(this).removeClass('open-tours-btn');
        $(this).addClass('close-tours-btn');
        $('.tourBoxSlider-no-slider').removeClass('openTours');
    }else{
        $(this).addClass('open-tours-btn');
        $(this).removeClass('close-tours-btn');
        $('.tourBoxSlider-no-slider').addClass('openTours');
    }
});

</script>

<?php if ($keywordID == '89') { ?>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const sections = document.querySelectorAll(".contentsec");
    const navLinks = document.querySelectorAll(".gotolinks");

    function changeActiveLink() {
        let fromTop = window.scrollY;

        sections.forEach((section) => {
            const sectionTop = section.offsetTop - 150; // Offset for better detection
            const sectionBottom = sectionTop + section.offsetHeight;

            if (fromTop >= sectionTop && fromTop < sectionBottom) {
                let activeLink = document.querySelector(`.gotolinks[data-goto="${section.id}"]`);
                if (activeLink) {
                    navLinks.forEach((link) => link.classList.remove("active"));
                    activeLink.classList.add("active");
                }
            }
        });
    }

    // Smooth Scroll Function
    function smoothScroll(targetID) {
        const targetElement = document.getElementById(targetID);
        if (targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop + 100,
                behavior: "smooth"
            });
        }
    }

    // Add event listener to each link
    navLinks.forEach((link) => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            smoothScroll(this.getAttribute("data-goto"));
        });
    });

    // Listen for scroll events
    window.addEventListener("scroll", changeActiveLink);
});
</script>
<?php } ?>