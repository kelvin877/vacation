<?php
if(isset($_GET['admin'])){
    print_r($_SESSION['DepartureCountry']);
    print_r($searchQueries);
}
?>




<? 

if(isset($_GET['newVersion'])){ ?>

<style>
	h1 {
		text-align: center !important;
		text-transform: none !important;
		font-family: rbold;
		position: absolute;
		margin: auto;
		left: 0;
		right: 0;
		top: 32%;
		-ms-transform: translateY(-32%);
		transform: translateY(-32%);
	}
	.largeBackground > div > div {
		bottom:500px;
		position: relative;
	}
	.largeBackground .regionBannerBoxes {
		position: absolute;
		margin: auto;
		left: 0;
		right: 0;
		top: 50%;
		-ms-transform: translateY(-32%);
		transform: translateY(-32%);	
	}
	.largeBackground .regionBannerBoxes .floatleft {
		position: relative;
		text-align: center;
		color:#fff;
	}
	.largeBackground .regionBannerBoxes .floatleft a {
		font-size: 1.4em;
		color:#60b2d8;
		text-decoration: underline;
	}
	.largeBackground .regionBannerBoxes .floatleft span {
		display: block;
		margin-top:5px;
	}
	.largeBackground .regionBannerBoxes .floatleft > div {
		width:90%;
		height:200px;
		max-width: 450px;
		margin:0 auto;
		background: rgba(0,0,0,0.82);
		border-radius: 8px;
		backdrop-filter:blur(2px);
		position: relative;
	}
	.largeBackground .regionBannerBoxes .floatleft > div > div {
		position: absolute;
		margin: auto;
		left: 0;
		right: 0;
		top: 50%;
		-ms-transform: translateY(-50%);
		transform: translateY(-50%);
		padding: 0 10%;
	}
	.largeBackground {
		height:40vw !important;
		background-position: center;
    	background-size: cover;
	}
	.weatherbox {
		border: 1px solid #111;
		padding: 15px 15px 25px;
		width: 90%;
		float: right;
		margin-top: 20px;
	}
	.weatherbox .readmore {
		border: 1px solid #111;
		padding: 6px 10px;
	}
	.ptv > div {
		width:95%;	
	}
	.ptv img {
		width:100%;
	}
	.ptv > div:nth-child(2) {
		margin:0 auto;
	}
	.ptv > div:nth-child(3) {
		float:right;
	}
	.ptv strong {
		font-size: 1.1em;
		font-weight: bold;
		color: rgba(2,55,95,1);
	}
	@media only screen and (max-width: 1164px){
		.largeBackground {
			height:55vw !important;
		}
		.largeBackground .regionBannerBoxes .floatleft {
			transform:scale(0.8);
			font-size: 0.8em;
		}
		.largeBackground .regionBannerBoxes .floatleft > div {
			height:170px;
		}
		
		
		
		
		
		
	}
</style>
<script>
	function openpage(pageName) {
		
		if($(window).width() > 1164){ $('html, body').animate({
        scrollTop: $('#'+pageName).offset().top
    }, 1000);} else {
		$('.moblContent').empty();
		
		$el	=	$(document).find('#'+pageName).clone();
		$('.moblContent').append($el);
		
		$('.moblContent').show('slide', { direction: 'down', easing: 'easeOut' }, 800);
		}
	}
</script>

<div class="bodyWrapper">
<?php if(!$notFound) { ?>
<div class="largeBackground" <?php if(isset($tourBackground)){?>style="background-image:url(<?=$tourBackground?>)"<?php } ?>>
        <?php /* if(isset($tourBackground)){?>
            <img src="<?=$tourBackground?>" alt="<?=$region['RegionBannerImgAlt']?>"  />
        <?php } */ ?>
    	<div class="contentWrapper" title="<?=$region['RegionBannerImgAlt']?>">
                <? /* <div class="tourBreadCrumb">
                <?=$breadCrumb?>
                </div> */ ?>
                <h1>See the best of <?=$language == 'FR' ? ucfirst($regionName) : ucfirst($regionName) ?> with unique tours no one else offers.</h1>
				<div class="regionBannerBoxes">
					
					<? foreach($regionBoxes[$regionID] as $rkey=>$rvalue) { ?>
						<div class="floatleft" style="width: calc(100%/<?=count($regionBoxes[$regionID])?>);">
							<div>
								<div>
									<a href="<?=$rvalue['url']?>"><?=$rkey?></a>
									<span><?=$rvalue['description']?></span>
								</div>
							</div>
						</div>
					
					<? } ?>
				</div>
        </div>
    </div>
	
	<section>
		<div class="contentWrapper regionContent">
			<div class="col menu">
				<ul>
					<a onclick="return openpage('AboutRegion');"><li>About <?=$language == 'FR' ? ucfirst($regionName) : ucfirst($regionName) ?></li></a>
					<a onclick="return openpage('Weather');"><li>Weather</li></a>
					<a onclick="return openpage('PlaceToVisit');"><li>Places to visit</li></a>
					<a onclick="return openpage('ThingsToSee');"><li>Things to see</li></a>
					<a onclick="return openpage('Flighttimes');"><li>Time difference</li></a>
					<a onclick="return openpage('Flighttimes');"><li>Flight times</li></a>
				</ul>
			</div>
			<div class="col moblContent"></div>
			<div class="col content">
				<div id="AboutRegion">
					<h2><?=$language == 'FR' ? ucfirst($regionName) : ucfirst($regionName) ?> Vacations with Anderson</h2>
					<br />
					<div class="table fullwidth">
						<div class="row">
							<div class="cell third2width verticalTop">
								<?=nl2br($regionHomeDetails[$regionID]['intro']['description'])?>
							</div>
							<div class="cell thirdwidth verticalTop">
								<div class="weatherbox">
									<h2>Weather</h2>
									<br />
									An overview of average temperatures in Celsius for <?=$language == 'FR' ? ucfirst($regionName) : ucfirst($regionName) ?> by season.
									<br /><br />
									<a onclick="return openpage('Weather');" class="readmore">Read More</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<p>&nbsp;</p>
				<hr />
				<p>&nbsp;</p>
				<div id="PlaceToVisit">
					<h2>Places to Visit</h2>
					<br />
					<div class="table fullwidth">
						<div class="row">

							<? foreach($regionHomeDetails[$regionID]['Places To Visit'] as $pkey=>$pvalue) { ?>
							<div class="cell thirdwidth verticalTop ptv">
								<div>
									<img src="<?=$pvalue['image']?>">
									<br />
									<strong><?=$pkey?></strong>
									<br /><br />
									<?=$pvalue['description']?>
								</div>
							</div>
							<? } ?>
						</div>
					</div>
				</div>
				<p>&nbsp;</p>
				<hr />
				<p>&nbsp;</p>
				<div id="ThingsToSee">
					<h2>Things To See</h2>
					<br />
					<div class="table fullwidth">
						<div class="row">

							<? foreach($regionHomeDetails[$regionID]['Things To See'] as $pkey=>$pvalue) { ?>
							<div class="cell thirdwidth verticalTop ptv">
								<div>
									<img src="<?=$pvalue['image']?>">
									<br />
									<strong><?=$pkey?></strong>
									<br /><br />
									<?=$pvalue['description']?>
								</div>
							</div>
							<? } ?>
						</div>
					</div>
				</div>
				<p>&nbsp;</p>
				<hr />
				<p>&nbsp;</p>
				<div id="ThingsToSee">
					<h2>Flight Times &amp; Time Difference</h2>
					<br />
					<?=nl2br($regionHomeDetails[$regionID]['Flight Times']['description'])?>
				</div>
			
			
			
			
			
		</div>
		<div class="clearfloat"></div>
		
	</section>
	<div class="clearfloat"></div>
	
	
	
	


<?php } else { ?>
    <div class="contentWrapper">
    	nothing found
    </div>
<?php } ?>
</div>
<? } else { ?>

<div class="bodyWrapper">
<?php if(!$notFound) { ?>
	<div class="largeBackground">
        <?php if(isset($tourBackground)){?>
            <img src="<?=$tourBackground?>" alt="<?=$region['RegionBannerImgAlt']?>"  width="1980" height="600" />
        <?php } ?>
    	<div class="contentWrapper" title="<?=$region['RegionBannerImgAlt']?>">
        	<div>
                <? /* <div class="tourBreadCrumb">
                <?=$breadCrumb?>
                </div> */ ?>
                <h1><?=$language == 'FR' ? 'VACANCES ' . strtoupper($regionName) : strtoupper($regionName) . ' VACATIONS'?></h1>
            </div>
        </div>
    </div>
    <? /* <div class="tourDetails">
        <!-- Page SubMenu -->
        <div class="add-bottom destinationSubMenu <?php echo (isset($additionalInfo) && count($additionalInfo) > 0)? " navbar-six-content" : ""?> TopBar" id="destinationSubMenu">
            <div class="contentWrapper">
                <div class="navBar" id="myTopnav">
                <span class="hidden"></span>
                <a href="javascript:;" onclick="smoothScroll('About')" class="active" title="<?=$language == 'FR' ? 'Aperçu Région' : 'Overview'?>"><?=$language == 'FR' ? 'Aperçu' : 'Overview'?></a>
                <a href="javascript:;" onclick="smoothScroll('PopularTrips')" title="<?=$language == 'FR' ? 'Voyages populaires' : 'Popular Trips'?>"><?=$language == 'FR' ? 'Voyages populaires' : 'Popular Trips'?></a>
                <a href="javascript:;" onclick="smoothScroll('Destinations')" title="<?=$language == 'FR' ? 'Où aller' : 'Where To Go'?>"><?=$language == 'FR' ? 'Où aller' : 'Where To Go'?></a>
                <a href="javascript:;" onclick="smoothScroll('TourStyles')" title="<?=$language == 'FR' ? 'Que voir et faire' : 'What To See And Do'?>"><?=$language == 'FR' ? 'Que voir et faire' : 'What To See And Do'?></a>
                <a href="javascript:;" onclick="smoothScroll('CustomQuote')" title="<?=$language == 'FR' ? 'Voyage personnalisé' : 'Custom Trip'?>"><?=$language == 'FR' ? 'Voyage personnalisé' : 'Custom Trip'?></a>
                <?php if(isset($additionalInfo)  && count($additionalInfo) > 0 ){ ?>
                    <a href="javascript:;" onclick="smoothScroll('AdditionalInfo')" title="Additional Info">Additional Info</a>
                <?php } ?>
                <a href="javascript:void(0);" class="icon" onclick="clickMenu()">
                    <i class="fa fa-bars"></i>
                </a>
                </div>
            </div>
        </div>
    </div> */ ?>
    
	<section class="backgroundBabyBlue notmargin addPadding">
		<div class="wheretogolists">
			<?php foreach($destinations as $dkey=>$dvalue) { ?>
			<a class="wheretogo" href="<?=DESTINATION_URL?><?=$dvalue['DestinationFriendlyUrl']?>"><?=$dvalue['DestinationName']?></a>
			<? } ?>
		</div>
	</section>
	
	 <!-- Where to see and go  -->
    <?php
    include_once(INC_PATH . 'whatToSeeAndGo.php');
    ?>
    
    <?php if(isset($gallery[0]['LargeLink'])) { ?>    
        <section class="gallery addPadding">
        	<a id="Gallery" class="anchor"></a>
            <div class="contentWrapper">
                <br />
                <div class="larger rcbold txtNavyBlue center"><? /* <span class="sprites galleryIcon"></span> */ ?>PHOTO GALLERY</div>
                <br />
                <div id="gallerySlider">
                <?php foreach($gallery as $gkey=>$gvalue) { ?>
                    <div class="galleryBox">
                        <a rel="modal:open" target="_self" href="#galleryZoom<?=$gkey?>" data-rel="popup" data-position-to="window" data-transition="fade" class="imageZooming gallery" title="<?=$gvalue['Caption']?>" data-sub-html="<?=$gvalue['Caption']?>"><div style="background:url(<?=IMAGE_URL.'gallery/'.$gvalue['ThumbnailLink']?>) center center no-repeat; background-size:cover; display: block; width: 227px; height: 200px;"></div></a>
                    </div>
                    
                <?php } ?>
                </div>
            </div>
        </section>
    <?php } ?>
    
    <?php if(isset($gallery[0]['LargeLink'])) { ?>
    	 <?php foreach($gallery as $gkey=>$gvalue) { ?>
			<div class="modal galleryPhotos" id="galleryZoom<?=$gkey?>">
                <img src="<?=IMAGE_URL.'gallery/'.$gvalue['LargeLink']?>" style="width:100%;" alt="<?=$gvalue['Caption']?>">
            </div>
         <?php } ?>  
    <?php } ?>  
    
	
    <!-- Tours -->
    <?php if(count($regionTours)>0) {?>
    <section class="notmargin addPadding backgroundBabyBlue"  id="MostPopularTrips">
    	<a id="PopularTrips" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth">
        	<p class="lineUnderText center mainHeaderTextSize allcaps rcregular"><span class="rcbold"><?=$language == 'FR' ? 'VOYAGES LES PLUS POPULAIRES' : 'MOST POPULAR TRIPS'?></span> <?=$language == 'EN' ? 'FOR' : ''?> <?php if(!empty($regionSecondaryName)) { echo strtoupper($regionSecondaryName); } else { echo strtoupper($regionName); }?></p>
        	<div class="tourSlider">
            	<?php foreach($regionTours as $skey=>$svalue) { ?>
            	<div class="floatleft searchResult">
        			<?php include(INC_PATH.'tourBox.php'); ?>
                </div>
                <?php } ?>
            </div>
            <br />
            <a href="<?=LINK_SEARCH?>?region=<?=$regionName?>" class="button buttonArrow standardButton txtWhite btnBackgroundColor center viewAll"><?=$language == 'FR' ? 'VOIR TOUT' : 'VIEW ALL ' . strtoupper($regionName) . ' TRIPS'?></a>
        </div>
    </section>
    <?php } ?>

    <!-- Where do you want to go? -->
    <?php /*
    include_once(INC_PATH . 'whereDoYouWantToGo.php');
    */ ?>

   
	
	<section class="backgroundBabyBlue notmargin addPadding secondaryTourDetails">
    	<a id="About" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth">
        	<div class="floatleft halfwidth contentTxtSize txtNavyBlue">
            	<div class="larger rcbold txtNavyBlue allcaps "><?=$language == 'EN' ? 'ABOUT' : ''?> <?php if(!empty($regionSecondaryName)) { echo strtoupper($regionSecondaryName); } else { echo strtoupper($regionName); }?></div>
                <br />
                <?=nl2br($regionShortDescription)?>
                <?php if(!empty($regionDescription) && count($additionalInfo) == 0 && count($videos) == 0) { ?><br />
                    <a class="viewItin button buttonArrow btnBackgroundColor txtWhite standardButton  allcaps" href="#description" rel="modal:open"><?=$language == 'FR' ? 'PLUS D\'INFO SUR' : 'MORE INFO ON'?> <?php if(!empty($regionSecondaryName)) { echo strtoupper($regionSecondaryName); } else { echo strtoupper($regionName); }?></a>
                <?php }else if(count($additionalInfo) > 0){ ?> <br />
                    <a class="viewItin button buttonArrow btnBackgroundColor txtWhite standardButton allcaps" onclick="smoothScroll('AdditionalInfo')"><?=$language == 'FR' ? 'PLUS D\'INFO SUR' : 'MORE INFO ON'?> <?php if(!empty($regionSecondaryName)) { echo strtoupper($regionSecondaryName); } else { echo strtoupper($regionName); }?></a>
                <?php }else if(count($videos) > 0){?>
                    <a class="viewItin button buttonArrow btnBackgroundColor txtWhite standardButton allcaps" onclick="smoothScroll('Videos')"><?=$language == 'FR' ? 'PLUS D\'INFO SUR' : 'MORE INFO ON'?> <?php if(!empty($regionSecondaryName)) { echo strtoupper($regionSecondaryName); } else { echo strtoupper($regionName); }?></a>
                <?php } ?>
            </div>
            <div class="floatleft halfwidth">
            	<?php if(file_exists(IMAGE_PATH.'region/map/'.$regionID.'.jpg')) { ?>
                    	<div id="mapDisplay"><a href="<?=IMAGE_URL.'region/map/'.$regionID?>.jpg" title="<?=$regionName?> Map" data-sub-html="<?=$regionName?> Map" class="imageZooming"><div style="background:url(<?=IMAGE_URL.'region/map/'.$regionID?>.jpg) center center no-repeat; background-size:contain;" class="floatright" /></div></a></div>
                <?php } else { ?>
                	<img src="<?=IMAGE_URL?>404_map.jpg" class="floatright" />
                <?php } ?>
            </div>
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

	<!-- Additional Info -->
    <?php
        include_once(INC_PATH . 'additionalInfo.php');
    ?>

    
    <section class="backgroundLightGray notmargin addPadding right-before-footer">
    	<div class="contentWrapper cantfindDatesorTours-wrapper">
        	<a id="CustomQuote" class="anchor"></a>
        	<?php include(INC_PATH.'cantfindDatesorTours.php'); ?>
    	</div>
    </section> 

    
    
    <?php
    // Videos
    //include_once(INC_PATH . 'videoIncludes.php');
    ?>

    <div id="description" class="modal">
    	<div class="descriptionContent">
        	<?=nl2br($regionDescription)?>
        </div>
    </div>
   
    <?php //include(INC_PATH.'regionSideNav.php');?>
    <?php include(INC_PATH.'galleryIncludes.php');?>
    
<?php } else { ?>
    <div class="contentWrapper">
    	nothing found
    </div>
<?php } ?>
</div>

<script>
// Navbar
window.onscroll = function() {destinationScrollFunctions()};


var navBar =	document.getElementById("destinationSubMenu");
var sticky = $("#destinationSubMenu").offset();


function destinationScrollFunctions() {
	if ($(window).width() < 960) {
		 /*if (window.pageYOffset >= (sticky-62)) {
			$("#destinationSubMenu").css({
				"top":window.scrollY,
				"z-index":9999,
				"position":'fixed',
				"width":'100%'
			});
		 } */
	} else {
		$("#destinationSubMenu").css({
            "top":'',
            "z-index":'',
            "position":'',
            "width":''
        });
	  if (window.pageYOffset >= (sticky.top-159)) {
		navBar.classList.add("sticky");
	  } else {
		navBar.classList.remove("sticky");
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

</script>

<? } ?>