<div class="bodyWrapper">
    <div class="largeBackground" style="background:<?=$tourBackground?>">
    	<div class="contentWrapper">
        	<div>
                <div class="tourBreadCrumb">
                <?=$breadCrumb?>
                </div>
                <h1><?=strtoupper($placeName)?> VACATIONS</h1>
            </div>
        </div>
    </div>
    <div class="tourDetails">
        <!-- Page SubMenu -->
        <div class="add-bottom destinationSubMenu <?php echo (isset($additionalInfo) && count($additionalInfo) > 0)? " navbar-five-content" : ""?>" id="destinationSubMenu">
            <div class="contentWrapper">
                <div class="navBar" id="myTopnav">
				<span class="hidden"></span>
                <a href="javascript:;" onclick="smoothScroll('About')" class="active" title="Overview Place">Overview</a>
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
    </div>
    <!-- Content -->
    <section class="backgroundBabyBlue notmargin addPadding secondaryTourDetails">
        <a id="About" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth">
            <div class="floatleft halfwidth txtNavyBlue contentTxtSize">
                <div class="larger rcbold txtNavyBlue allcaps tourTitle">ABOUT <?=strtoupper($placeName)?></div>
                <br />
                <?=nl2br($placeDescription)?>
                <?php if(count($additionalInfo) > 0){ ?>
                    <br />
                    <a class="viewItin button buttonArrow  btnBackgroundColor txtWhite standardButton allcaps" onclick="smoothScroll('AdditionalInfo')">MORE INFO ON <?=strtoupper($placeName)?></a>
                <?php }else if(count($videos) > 0){ ?>
                    <br />
                    <a class="viewItin button buttonArrow  btnBackgroundColor txtWhite standardButton allcaps" onclick="smoothScroll('Videos')">MORE INFO ON <?=strtoupper($placeName)?></a>
                <?php }?>
            </div>
            <div class="floatleft halfwidth">
                <?php if(file_exists(IMAGE_PATH.'place/map/'.$placeID.'.jpg')){ ?>
                    <div id="mapDisplay">
                        <a href="<?=IMAGE_URL.'place/map/'.$placeID.'.jpg'?>" title="<?=$placeName?> Map" data-sub-html="<?=$placeName?> Map" class="imageZooming">
                            <div style="background:url(<?=IMAGE_URL.'place/map/'.$placeID?>.jpg) center center no-repeat; background-size:contain;" class="floatright" ></div>
                        </a>
                    </div>
                <?php }else{ ?>
                	<iframe class="iframeMap floatright" src="https://www.google.com/maps/embed/v1/place?key=AIzaSyDwt95eWMdFZmDaMJIokPoc5-4ZDMTeptg&q=<?=$placeName?>" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
                    <?php /* <img src="<?=IMAGE_URL?>404_map.jpg" class="floatright" width="100%"/> */ ?>
                <?php } ?>
            </div>
        </div>
        <? if($displayAwardImage) { ?>
         <div class="awardImage">
            <div class="contentWrapper">
                <img src="<?=$awardImage?>" title="Favorite Tour Operator - Domestic Canada!">
            </div>
         </div>
         <? } ?>
    </section>

    <!-- Photo gallery -->
    <?php if(isset($gallery[0]['LargeLink'])) { ?>    
        <section class="gallery addPadding">
        	<a id="Gallery" class="anchor"></a>
            <div class="contentWrapper">
                <br />
                <div class="larger rcbold txtNavyBlue center"><span class="sprites galleryIcon"></span>PHOTO GALLERY</div>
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
    <?php if(count($placeTours) > 0) {?>
    <section class="notmargin addPadding backgroundLightGray tour" id="MostPopularTrips">
    	<a id="PopularTrips" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth">
        	<p class="lineUnderText center mainHeaderTextSize allcaps rcregular"><span class="rcbold">MOST POPULAR TRIPS</span> FOR  <?=strtoupper($placeName)?></p>
        	<div class="tourSlider">
            	<?php foreach ($placeTours as $skey => $svalue) { ?>
            	<div class="floatleft searchResult">
        			<?php include(INC_PATH.'tourBox.php'); ?>
                </div>
                <?php } ?>
            </div>
            <br />
            <a href="<?=LINK_SEARCH?>?place=<?=$placeName?>" class="button buttonArrow standardButton txtWhite btnBackgroundColor center viewAll">VIEW ALL <?=limitText(strtoupper($placeName),0,24,NULL,'...')?> TRIPS</a>
        </div>
    </section>
    <?php } ?>
    <!-- Where to see and go  -->
    <?php
    include_once(INC_PATH . 'whatToSeeAndGo.php');
    ?>
    <!-- Cant find dates or tours -->
    <section class="backgroundLightGray notmargin addPadding right-before-footer">
        <div class="contentWrapper cantfindDatesorTours-wrapper">
            <a id="CustomQuote" class="anchor"></a>
            <?php include(INC_PATH.'cantfindDatesorTours.php'); ?>
        </div>
    </section> 
    <!-- Additional Info -->
    <?php
        include_once(INC_PATH . 'additionalInfo.php');
    ?>
    <!-- Videos -->
    <?php
        include_once(INC_PATH . 'videoIncludes.php');
    ?>
    <!-- Navbar -->
    <?php
        //include_once(INC_PATH . 'placeSideNav.php');
    ?>
    <!-- Gallery -->
    <?php include(INC_PATH.'galleryIncludes.php');?>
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