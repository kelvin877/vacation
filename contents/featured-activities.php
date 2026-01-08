<div class="bodyWrapper">
	<div class="largeBackground" style="background:<?=$tourBackground?>">
    	<div class="contentWrapper">
        	<div>
                <div class="tourBreadCrumb">
                    <?=$breadCrumb?>
                </div>
                <h1><?php echo strtoupper($FATitle); ?></h1>
            </div>
        </div>
    </div>
    <div class="tourDetails">
        <!-- Page SubMenu -->
        <div class="add-bottom destinationSubMenu navbar-four-content" id="destinationSubMenu">
            <div class="contentWrapper">
                <div class="navBar" id="myTopnav">
                <a href="javascript:;" onclick="smoothScroll('About')" class="active" title="Overview Region">Overview</a>
                <a href="javascript:;" onclick="smoothScroll('PopularTrips')" title="Popular Trips">Popular Trips</a>
                <a href="javascript:;" onclick="smoothScroll('TourStyles')" title="What To See And Do">What To See And Do</a>
                <a href="javascript:;" onclick="smoothScroll('CustomQuote')" title="Custom Trip">Custom Trip</a>
                <a href="javascript:void(0);" class="icon" onclick="clickMenu()">
                    <i class="fa fa-bars"></i>
                </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Activity Description -->
    <section class="notmargin addPadding secondaryTourDetails description">
    	<a id="About" class="anchor"></a>
        <div class="contentWrapper">
        	<div>
                <div class="rregular txtNavyBlue center contentTxtSize">
                    <?=nl2br(html_entity_decode(utf8_decode($FADescription)))?>
                </div>
            </div>
        </div>
    </section>

    	
    <!-- Tours -->
    <?php if(count($relatedTours) !== 0)  //display popular tours only when it exists
    {?>
    <section class="notmargin addPadding backgroundLightGray">
    	<a id="PopularTrips" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth">
        	<p class="lineUnderText center mainHeaderTextSize rcregular"><span class="rcbold block">MOST POPULAR TRIPS</span> WITH <?=strtoupper($FATitle)?></p>
        	<div class="tourSlider">
            	<?php foreach($relatedTours as $skey=>$svalue) { ?>
            	<div class="floatleft searchResult">
        			<?php include(INC_PATH.'tourBox.php'); ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php } ?>
    
    <!-- Photo Gallery -->
    <p>&nbsp;</p>
    <?php if(isset($gallery[0]['LargeLink'])) {?>    
    <section class="gallery notmargin padding80">
        <a id="Gallery" class="anchor"></a>
        <div class="contentWrapper">
            <br />
            <div class="txtNavyBlue mainHeaderTextSize center"><span class="sprites galleryIcon"></span>PHOTO GALLERY</div>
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
                <img src="<?=IMAGE_URL.'gallery/'.$gvalue['LargeLink']?>" style="width:100%;" alt="<?=$gvalue['Caption']?>">
            </div>
         <?php } ?>  
    <?php } ?>  
    <!-- End Of Photogallery -->

    <!-- What to see and go -->
    <?php
    include_once(INC_PATH . 'whatToSeeAndGo.php');
    ?>

    <!-- Cant find Dates or tours -->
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
    <?php //include_once(INC_PATH . 'featuredActivitiesSideNav.php'); ?>
    
</div>

<script>
// Navbar
window.onscroll = function() {destinationScrollFunctions()};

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