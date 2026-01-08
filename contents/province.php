<div class="bodyWrapper">
    <div class="largeBackground">
        <?php if(isset($tourBackground)){?>
            <img src="<?=$tourBackground?>" alt="<?=$province['ProvinceBannerImgAlt']?>"  width="1980" height="600" />
        <?php } ?>
    	<div class="contentWrapper" title="<?=$province['ProvinceBannerImgAlt']?>" >
        	<div>
                <? /* <div class="tourBreadCrumb">
                <?=$breadCrumb?>
                </div> */ ?>
                <h1><?=strtoupper($provinceName)?> VACATIONS</h1>
            </div>
        </div>
    </div>
    <? /* <div class="tourDetails">
        <!-- Page SubMenu -->
        <div class="add-bottom destinationSubMenu <?php echo (isset($additionalInfo) && count($additionalInfo) > 0)? " navbar-five-content" : ""?>  TopBar" id="destinationSubMenu">
            <div class="contentWrapper">
                <div class="navBar" id="myTopnav">
				<span class="hidden"></span>
                <a href="javascript:;" onclick="smoothScroll('About')" class="active" title="Overview Province">Overview</a>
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
	
   

    <!-- Tours -->
    <?php if(count($provinceTours)>0) {?>
    <!-- <section class="extraMargin addPadding backgroundLightGray"> -->
    <section class="notmargin addPadding backgroundBabyBlue tour" id="MostPopularTrips">
    	<a id="PopularTrips" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth">
        	<p class="lineUnderText center mainHeaderTextSize allcaps rcregular"><span class="rcbold">MOST POPULAR TRIPS</span> FOR  <?php if(!empty($provinceSecondaryName)) { echo strtoupper($provinceSecondaryName); } else { echo strtoupper($provinceName); }?></p>
        	<div class="tourSlider">
            	<?php foreach($provinceTours as $skey=>$svalue) { ?>
            	<div class="floatleft searchResult">
        			<?php include(INC_PATH.'tourBox.php'); ?>
                </div>
                <?php } ?>
            </div>
            <br />
            <a href="<?=LINK_SEARCH?>?province=<?=$provinceName?>" class="button buttonArrow standardButton txtWhite btnBackgroundColor center viewAll">VIEW ALL <?=limitText(strtoupper($provinceName),0,24,NULL,'...')?> TRIPS</a>
        </div>
    </section>
    <?php } ?>
		
     <!-- Content -->
    <section class="backgroundBabyBlue notmargin  secondaryTourDetails">
    	<a id="About" class="anchor"></a>
        <div class="contentWrapper extraSectionPaddingBoth">
        	<div class="floatleft halfwidth txtNavyBlue contentTxtSize">
            	<div class="larger rcmedium txtNavyBlue allcaps tourTitle rcbold">ABOUT <?php if(!empty($provinceSecondaryName)) { echo strtoupper($provinceSecondaryName); } else { echo strtoupper($provinceName); }?></div>
                <br />
                <?=nl2br($provinceShortDescription)?>

                <?php if(!empty($provinceDescription) && count($additionalInfo) == 0 && count($videos) == 0) { ?><br />
                    <a class="viewItin button buttonArrow backgroundNavyBlue txtWhite standardButton allcaps" href="#description" rel="modal:open">MORE INFO ON  <?php if(!empty($provinceSecondaryName)) { echo strtoupper($provinceSecondaryName); } else { echo strtoupper($provinceName); }?></a>
                <?php }else if(count($additionalInfo) > 0){ ?><br />
                    <a class="viewItin button buttonArrow backgroundNavyBlue txtWhite standardButton allcaps" onclick="smoothScroll('AdditionalInfo')">MORE INFO ON  <?php if(!empty($provinceSecondaryName)) { echo strtoupper($provinceSecondaryName); } else { echo strtoupper($provinceName); }?></a>
                <?php }else if(count($videos) > 0){ ?> <br />
                    <a class="viewItin button buttonArrow backgroundNavyBlue txtWhite standardButton allcaps" onclick="smoothScroll('Videos')">MORE INFO ON  <?php if(!empty($provinceSecondaryName)) { echo strtoupper($provinceSecondaryName); } else { echo strtoupper($provinceName); }?></a>
                <?php } ?>
                <?php if (count($blogPosts) > 0) { ?>
                <div class="rcmedium txtNavyBlue allcaps rcbold topMargin mediumlargetext">RELATED BLOG POSTS</div>
                    <?php foreach ($blogPosts as $blog) { ?>
                    <a href="<?=BLOG_URL . $blog['PostFriendlyUrl']?>" target="_blank" title="<?=$blog['PostName']?>"><?=$blog['PostName']?></a>
                    <?php } ?>
                <?php } ?>
            </div>
            <div class="floatleft halfwidth">
            	<?php if(file_exists(IMAGE_PATH.'province/map/'.$provinceID.'.jpg')) { ?>
                    	<div id="mapDisplay"><a href="<?=IMAGE_URL.'province/map/'.$provinceID?>.jpg" title="<?=$provinceName?> Map" data-sub-html="<?=$provinceName?> Map" class="imageZooming"><div style="background:url(<?=IMAGE_URL.'province/map/'.$provinceID?>.jpg) center center no-repeat; background-size:contain;" class="floatright" ></div></a></div>
                <?php } else { ?>
                	<img src="<?=IMAGE_URL?>404_map.jpg" class="floatright" width="100%"/>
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

	<?php
    include_once(INC_PATH . 'additionalInfo.php');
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
    // Videos
    //include_once(INC_PATH . 'videoIncludes.php');
    ?>

    <!-- Modal for more info -->
    <div id="description" class="modal">
    	<div class="descriptionContent">
        	<?=nl2br($provinceDescription)?>
        </div>
    </div>

    <?php
    // include_once(INC_PATH . 'provinceSideNav.php');
    ?>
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