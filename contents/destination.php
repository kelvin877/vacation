<div class="bodyWrapper">
<?php if(!$notFound) { ?>
	<div class="largeBackground">
        <?php if(isset($tourBackground)){?>
            <img src="<?=$tourBackground?>" alt="<?=$destination['DestinationBannerImgAlt']?>" width="1980" height="600" />
        <?php } ?>
    	<div class="contentWrapper"  title="<?=$destination['DestinationBannerImgAlt']?>">
        	<div>
                <? /* <div class="tourBreadCrumb">
                <?=$breadCrumb?>
                </div> */ ?>
                <h1><?=strtoupper($destinationName)?> VACATIONS</h1>
            </div>
        </div>
    </div>
    <? /* <div class="tourDetails">
        <!-- Page SubMenu -->
        <div class="add-bottom destinationSubMenu <?php echo (isset($additionalInfo) && count($additionalInfo) > 0)? " navbar-five-content" : ""?> TopBar" id="destinationSubMenu">
            <div class="contentWrapper">
                <div class="navBar" id="myTopnav">
                <span class="hidden"></span>
                <a href="javascript:;" onclick="smoothScroll('About')" class="active" title="Overview">Overview</a>
                <a href="javascript:;" onclick="smoothScroll('PopularTrips')" title="Popular Trips">Popular Trips</a>
                <a href="javascript:;" onclick="smoothScroll('TourStyles')" title="What To See And Do">What To See And Do</a>
                <a href="javascript:;" onclick="smoothScroll('CustomQuote')" title="Custom Trip">Custom Trip</a>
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
    <?php if(count($destinationTours)>0) {?>
    <!-- <section class="extraMargin addPadding backgroundLightGray"> -->
    <section class="notmargin addPadding backgroundBabyBlue tour" id="MostPopularTrips">
    	<a id="PopularTrips" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth">
        	<p class="lineUnderText center mainHeaderTextSize allcaps rcregular"><span class="rcbold">MOST POPULAR TRIPS</span> FOR  <?php if(!empty($destinationSecondaryName)) { echo strtoupper($destinationSecondaryName); } else { echo strtoupper($destinationName); }?></p>
        	<div class="tourSlider">
            	<?php foreach($destinationTours as $skey=>$svalue) { ?>
            	<div class="floatleft searchResult">
        			<?php include(INC_PATH.'tourBox.php'); ?>
                </div>
                <?php } ?>
            </div>
            <br />
            <a href="<?=LINK_SEARCH?>?destination=<?=$destinationName?>" class="button buttonArrow btnBackgroundColor standardButton txtWhite backgroundNavyBlue center viewAll">VIEW ALL <?=limitText(strtoupper($destinationName),0,24,NULL,'...')?> TRIPS</a>
        </div>
    </section>
    <?php } ?>
   

    

	
	<section class="backgroundBabyBlue notmargin addPadding secondaryTourDetails">
    	<a id="About" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth">
        	<div class="floatleft halfwidth txtNavyBlue contentTxtSize">
            	<div class="larger rcbold txtNavyBlue allcaps tourTitle">ABOUT <?php if(!empty($destinationSecondaryName)) { echo strtoupper($destinationSecondaryName); } else { echo strtoupper($destinationName); }?></div>
                <br />
                <?=nl2br($destinationShortDescription)?>
                <?php if(!empty($destinationDescription) && count($additionalInfo) == 0 && count($videos) == 0) { ?><br />
                    <a class="viewItin button btnBackgroundColor buttonArrow backgroundNavyBlue txtWhite standardButton allcaps" href="#description" rel="modal:open">MORE INFO ON  <?php if(!empty($destinationSecondaryName)) { echo strtoupper($destinationSecondaryName); } else { echo strtoupper($destinationName); }?></a>
                <?php }else if(count($additionalInfo) > 0){ ?> <br />
                    <a class="viewItin button btnBackgroundColor buttonArrow backgroundNavyBlue txtWhite standardButton allcaps" onclick="smoothScroll('AdditionalInfo')">MORE INFO ON  <?php if(!empty($destinationSecondaryName)) { echo strtoupper($destinationSecondaryName); } else { echo strtoupper($destinationName); }?></a>
                <?php }else if(count($videos) > 0){ ?> <br />
                    <a class="viewItin button btnBackgroundColor buttonArrow backgroundNavyBlue txtWhite standardButton allcaps" onclick="smoothScroll('Videos')">MORE INFO ON  <?php if(!empty($destinationSecondaryName)) { echo strtoupper($destinationSecondaryName); } else { echo strtoupper($destinationName); }?></a>
                <?php } ?>
            </div>
            <div class="floatleft halfwidth">
            	<?php if(file_exists(IMAGE_PATH.'destination/map/'.$destinationID.'.jpg')) { ?>
                    	<div id="mapDisplay"><a href="<?=IMAGE_URL.'destination/map/'.$destinationID?>.jpg" title="<?=$destinationName?> Map" data-sub-html="<?=$destinationName?> Map" class="imageZooming"><div style="background:url(<?=IMAGE_URL.'destination/map/'.$destinationID?>.jpg) center center no-repeat; background-size:contain;" class="floatright" /></div></a></div>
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
       
    <?php
    // Videos
    //include_once(INC_PATH . 'videoIncludes.php');
    ?>
	<section class="backgroundLightGray notmargin addPadding right-before-footer">
    	<div class="contentWrapper cantfindDatesorTours-wrapper">
        	<a id="CustomQuote" class="anchor"></a>
        	<?php include(INC_PATH.'cantfindDatesorTours.php'); ?>
    	</div>
    </section> 
    
    
    <div id="description" class="modal">
    	<div class="descriptionContent">
        	<?=nl2br($destinationDescription)?>
        </div>
    </div>
   
    <?php //include(INC_PATH.'destinationSideNav.php');?>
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
	if ($(window).width() < 1024) {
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