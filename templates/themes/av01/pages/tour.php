<?php
    $sectiondata =   loadPageData('tour');
    $footerdata = loadPageData('footer');
    loadThemePartial('head-sec', $pageContent['setting']);
    loadThemePartial('body-start');
// Navbar
    $headerdata = loadPageData('header');  
    loadThemePartial('header-sec', $pageContent, $headerdata);
// Navbar
?>
<!-- Navbar -->
<section class="hero-banner innerL-banner zr-tourTrip-banner">
    <div class="landingbanner">
        <div id="landingPagecarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="<?php echo $pageContent['setting']['tourBackground']; ?>" class="d-block w-100"
                        alt="<?php echo $pageContent['setting']['tour']['TourBannerImgAlt']; ?>">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#landingPagecarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#landingPagecarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <div class="text-center content-container zr-landinginnerPBcontent">
            <div class="zr-trip-days"><span><?php echo $pageContent['setting']['tourDuration']; ?> days</span></div>
            <div class="zr-trip-title">
                <h1><?php echo $pageContent['setting']['tourName']; ?></h1>
            </div>
            <div class="zr-trip-location-startend row m-0">
                <div class="col-6 zr-border-cust">
                    <div class="zr-trip-start">
                        <span>Start Location</span>
                        <span class="zr-location-name"><?php echo $pageContent['setting']['startPlace']; ?></span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="zr-trip-end">
                        <span>End Location</span>
                        <span class="zr-location-name"><?php echo $pageContent['setting']['endPlace']; ?></span>
                    </div>
                </div>
            </div>
            <div class="d-flex column-gap-3 justify-content-center align-items-center zr-TourDetailBannerbtn">
                <button id="gotodate" class="hero-link zr-btn-border zr-border-btn-hover zr-LPDbtn">View Dates</button>
                <?php
            // Render buttons
            if ($pageContent['setting']['zrcheck']) { ?>
                <button id="gotodate2" class="hero-link zr-btn-border zr-border-btn-hover zr-LPDbtn">Reserve Your
                    Spot</button>
                <?php } else { ?>
                <button data-bs-toggle="modal" data-bs-target="#getTouchPopup"
                    class="hero-link zr-btn-border zr-border-btn-hover zr-LPDbtn">Request a Quote</button>
                <?php }
            ?>
            <?php 
            if ($pageContent['setting']['tourName'] === 'Calgary Education Tour') {
                echo '
                <button class="btn bg-transparent text-white  border-white border zr-btn-border zr-border-btn-hover zr-LPDbtn" onclick="downloadPDF()">Download Tour Details</button>';
            }
            ?>
            </div>
            <div class="banner-breadcrumb">
                <div class="zr-banner-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mt-4 mt-sm-5">
                            <?php echo $pageContent['setting']['breadCrumb'];?>

                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Navbar -->

<!-- Below Banner Overview Landing Page starts-->
<section class="zr-overviewBlock"
    style="background-image: url('<?php echo renderThemeImage($sectiondata['overview']['back_image']); ?>');background-repeat: no-repeat;background-position: center bottom;background-size:100%;">
    <div class="container">
        <div class="row">
<?php
if ($pageContent['setting']['gallery']) {
?>
<div class="col-12">
    <div class="zr-masonryGallery">
        <?php if ($pageContent['setting']['gallery']['0']['LargeLink']) {
            $imageUrl = IMAGE_URL . 'gallery/' . $pageContent['setting']['gallery']['0']['LargeLink'];
            // Check if the image exists locally
            $localPath = $_SERVER['DOCUMENT_ROOT'] . str_replace(DOMAIN_NAME, '', IMAGE_URL) . 'gallery/' . $pageContent['setting']['gallery']['0']['LargeLink'];
            
            if (file_exists($localPath)) { ?>
                <div class="vertical zr-galleryBlock"><img src="<?php echo $imageUrl; ?>" alt=""></div>
            <?php } else {
                // Check if the image exists remotely using get_headers
                $headers = get_headers($imageUrl, 1);
                if (strpos($headers[0], "200") !== false) { ?>
                    <div class="vertical zr-galleryBlock"><img src="<?php echo $imageUrl; ?>" alt=""></div>
                <?php } else { ?>
                    <div class="vertical zr-galleryBlock"><img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt=""></div>
                <?php }
            }
        } else { ?>
            <div class="vertical zr-galleryBlock"><img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt=""></div>
        <?php }
        
        if ($pageContent['setting']['gallery']['1']['LargeLink']) {
            $imageUrl = IMAGE_URL . 'gallery/' . $pageContent['setting']['gallery']['1']['LargeLink'];
            $localPath = $_SERVER['DOCUMENT_ROOT'] . str_replace(DOMAIN_NAME, '', IMAGE_URL) . 'gallery/' . $pageContent['setting']['gallery']['1']['LargeLink'];
            
            if (file_exists($localPath)) { ?>
                <div class="zr-galleryBlock"><img src="<?php echo $imageUrl; ?>" alt=""></div>
            <?php } else {
                $headers = get_headers($imageUrl, 1);
                if (strpos($headers[0], "200") !== false) { ?>
                    <div class="zr-galleryBlock"><img src="<?php echo $imageUrl; ?>" alt=""></div>
                <?php } else { ?>
                    <div class="zr-galleryBlock"><img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt=""></div>
                <?php }
            }
        } else { ?>
            <div class="zr-galleryBlock"><img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt=""></div>
        <?php }
        ?>
            <div class="big zr-galleryBlock position-relative">
        <?php
            // For the third image
        if ($pageContent['setting']['gallery']['2']['LargeLink']) {
            $imageUrl = IMAGE_URL . 'gallery/' . $pageContent['setting']['gallery']['2']['LargeLink'];
            $localPath = $_SERVER['DOCUMENT_ROOT'] . str_replace(DOMAIN_NAME, '', IMAGE_URL) . 'gallery/' . $pageContent['setting']['gallery']['2']['LargeLink'];
            
            if (file_exists($localPath)) { ?>
             
                    <img src="<?php echo $imageUrl; ?>" alt="">
           
            <?php } else {
                $headers = get_headers($imageUrl, 1);
                if (strpos($headers[0], "200") !== false) { ?>
                 
                        <img src="<?php echo $imageUrl; ?>" alt="">
                  
                <?php } else { ?>
              
                        <img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt="">
             
                <?php }
            }
        } else { ?>
        
                <img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt="">
           
        <?php }
        ?>
                        <div class="zr-galleryButton">
                            <a id="swiperopenPopup"
                                class="align-items-center btn zr-custom-btn text-white zr-custom-btn-hover hover-slide-right text-uppercase"><span
                                    class="zr-btn-text">View Gallery</span></a>
                        </div>
        </div>
        <?php
        // For the fourth image
        if ($pageContent['setting']['gallery']['3']['LargeLink']) {
            $imageUrl = IMAGE_URL . 'gallery/' . $pageContent['setting']['gallery']['3']['LargeLink'];
            $localPath = $_SERVER['DOCUMENT_ROOT'] . str_replace(DOMAIN_NAME, '', IMAGE_URL) . 'gallery/' . $pageContent['setting']['gallery']['3']['LargeLink'];
            
            if (file_exists($localPath)) { ?>
                <div class="zr-galleryBlock position-relative">
                    <img src="<?php echo $imageUrl; ?>" alt="">
                </div>
            <?php } else {
                $headers = get_headers($imageUrl, 1);
                if (strpos($headers[0], "200") !== false) { ?>
                    <div class="zr-galleryBlock position-relative">
                        <img src="<?php echo $imageUrl; ?>" alt="">
                    </div>
                <?php } else { ?>
                    <div class="zr-galleryBlock position-relative">
                        <img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt="">
                    </div>
                <?php }
            }
        } else { ?>
            <div class="zr-galleryBlock position-relative">
                <img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt="">
            </div>
        <?php } ?>
    </div>

    <!-- Swiper Popup for Gallery -->
    <div id="swiperpopup" class="swiperpopup">
        <span class="swiperclose" id="swiperclosePopup">&times;</span>
        <img id="swipermainImage" src="" alt="Main Image">
        <div class="swiperthumbnails" id="swiperthumbnailContainer">
            <?php
            if ($pageContent['setting']['gallery']) {
                $galleryCount = count($pageContent['setting']['gallery']);
                for ($i = $galleryCount; $i < 4; $i++) { ?>
                    <img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt="">
                <?php }
                
                foreach ($pageContent['setting']['gallery'] as $gkey => $gvalue) {
                    $imageUrl = IMAGE_URL . 'gallery/' . $gvalue['LargeLink'];
                    $localPath = $_SERVER['DOCUMENT_ROOT'] . str_replace(DOMAIN_NAME, '', IMAGE_URL) . 'gallery/' . $gvalue['LargeLink'];
                    
                    if (file_exists($localPath)) { ?>
                        <img src="<?php echo $imageUrl; ?>" alt="">
                    <?php } else {
                        $headers = get_headers($imageUrl, 1);
                        if (strpos($headers[0], "200") !== false) { ?>
                            <img src="<?php echo $imageUrl; ?>" alt="">
                        <?php } else { ?>
                            <img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt="">
                        <?php }
                    }
                }
            } else { ?>
                <img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt="">
                <img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt="">
                <img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt="">
                <img src="<?php echo renderThemeImage('gallery.jpg'); ?>" alt="">
            <?php } ?>
        </div>
    </div>
</div>
<?php
}
?>

            <div class="col-12">
                <div class="zr-Topdetail-bar">
                    <div class="zr-outer-padding">
                        <div class="zr-leftTDBar zr-qInner"
                            style="background-image: url('<?php echo renderThemeImage("Trip-worldMap.svg"); ?>');background-repeat: no-repeat;background-position: center;background-size: contain;">
                            <div class="zr-leftTDBar-inner">
                            
                            <div class="zr-tripCodePricePlace">
                                <span>Code</span>
                                <div class="zr-code-name"><?php echo $pageContent['setting']['tourID']; ?></div>
                            </div>

                            <?php if($pageContent['setting']['startingFrom'] > 0) { ?>
                            <div class="zr-tripCodePricePlace">
                                <span>Starting From</span>
                                <?php if($pageContent['setting']['startingFrom'] !== $pageContent['setting']['discountedStartingFrom']){?>
                                <div class="zr-code-name cross-price">
                                    <?php echo $pageContent['setting']['currencySymbol'].$pageContent['setting']['discountedStartingFrom'].' '.$pageContent['setting']['currencyCode'] ?>
                                    <span class="zr-TripDiscountPrice"><?php echo $pageContent['setting']['currencySymbol'] . $pageContent['setting']['startingFrom'] .' '.$pageContent['setting']['currencyCode']?></span>
                                </div>
                                <?php }else{ ?>
                                <div class="zr-code-name">
                                    <?php echo $pageContent['setting']['currencySymbol'].$pageContent['setting']['discountedStartingFrom'].' '.$pageContent['setting']['currencyCode'] ?>
                                </div>
                                <?php } ?>
                            </div>
                            <?php } ?>
                            <?php if(isset($pageContent['setting']['places']) && !empty($pageContent['setting']['places'])){ ?>
                            <div class="zr-tripCodePricePlace zr-noborder">
                                <span>Places Visited</span>
                                <div class="zr-code-name zr-placeVisit">
                                    <p class="m-0"><?php echo $pageContent['setting']['places']; ?></p>
                                </div>
                            </div>
                            <?php } ?>
                            <div class="place-badge">

                                <?php if($pageContent['setting']['tourTypeName'] == "Classic"){ ?>
                                <img class="btn btn-primary" src="<?php echo renderThemeImage("Badge-Classic.svg"); ?>"
                                    alt="Classic badge" data-bs-toggle="modal"
                                    data-bs-image-url="<?php echo $pageContent['setting']['ogImage']; ?>"
                                    data-bs-target="#badgemodalClassic">
                                <?php } else if($pageContent['setting']['tourTypeName'] == "Distinction"){  ?>
                                <img class="btn btn-primary"
                                    src="<?php echo renderThemeImage("Badge-Distinction.svg"); ?>"
                                    alt="Distinction badge" data-bs-toggle="modal"
                                    data-bs-image-url="<?php echo $pageContent['setting']['ogImage']; ?>"
                                    data-bs-toggle="modal" data-bs-target="#badgemodalDistinction">
                                <?php } else if($pageContent['setting']['tourTypeName'] == "Independent"){  ?>
                                <img class="btn btn-primary"
                                    src="<?php echo renderThemeImage("Badge-Independent.svg"); ?>"
                                    alt="Independent badge" data-bs-toggle="modal"
                                    data-bs-image-url="<?php echo $pageContent['setting']['ogImage']; ?>"
                                    data-bs-toggle="modal" data-bs-target="#badgemodalIndependent">
                                <?php } else if($pageContent['setting']['tourTypeName'] == "Custom Groups"){  ?>
                                <img class="btn btn-primary"
                                    src="<?php echo renderThemeImage("Badge-Custom.svg"); ?>"
                                    alt="Custom badge" data-bs-toggle="modal"
                                    data-bs-image-url="<?php echo $pageContent['setting']['ogImage']; ?>"
                                    data-bs-toggle="modal" data-bs-target="#badgemodalCustom">
                                <?php } else{
                                    ?>
                                    
                                    <i style="display:none;"><?php echo $pageContent['setting']['tourTypeName']; ?></i>
                                    
                                    <?php
                                } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="zr-rightTDBar">
                        <?php if($sectiondata['overview']['title']){ ?>
                        <h2 class="zr-main-heading mb-2 mb-md-3"><?php echo $sectiondata['overview']['title']; ?></h2>
                        <?php
                        }
                        if($pageContent['setting']['tourDescription']){ ?>
                        <p class="zr-description"><?php echo nl2br($pageContent['setting']['tourDescription']); ?></p>
                        <?php } ?>
                        <div class="zr-startendLocation">
                            <div class="zrLocation">
                                <span>Start Location</span>
                                <span
                                    class="zr-locationName"><?php echo $pageContent['setting']['startPlace']; ?></span>
                            </div>
                            <div class="zrLocation">
                                <span>End Location</span>
                                <span class="zr-locationName"><?php echo $pageContent['setting']['endPlace']; ?></span>
                            </div>
                        </div>
                        <div class="zr-highlightscontent mt-4 mt-sm-5">
                            <h2 class="zr-main-heading mb-2 mb-md-3"><?php echo $sectiondata['overview']['title2']; ?>
                            </h2>
                            <p class="zr-description"><?php echo $sectiondata['overview']['description']; ?></p>
                            <ul class="zr-highlights-list mb-4 p-0">
                                <?php
                           foreach($pageContent['setting']['highlights'] as $hvalue) { 
                           ?>
                                <li><i class="fa-solid fa-check-double"></i><?php echo $hvalue?></li>
                                <?php
                           }
                           ?>
                            </ul>
                            <div class="d-flex gap-3 flex-wrap">
                                
                            <a href="<?php echo PDF_ITIN_URL . $pageContent['setting']['tourFriendlyUrl']; ?>"
                                target="_blank"
                                class="align-items-center btn zr-custom-btn text-white zr-custom-btn-hover hover-slide-right text-uppercase"><span
                                    class="zr-btn-text">Download Brochure</span></a>
                            <?php
                            if ($pageContent['setting']['tourName'] === 'Calgary Education Tour') {
                                echo'
                                <a href="javascript:void(0);"
                                class="align-items-center btn zr-custom-btn text-white zr-custom-btn-hover hover-slide-right text-uppercase zr-border-btn m-0"
                                onclick="downloadPDF()">
                                <span class="zr-btn-text">Download Tour Details</span>
                                </a>';
                            }
                            ?>
                            
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Below Banner Overview Landing Page ends-->


<!-- Below Banner Tabs Landing Page starts-->
<section class="zr-TabsContent">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="zr-main-heading mb-3 text-center"><?php echo $sectiondata['overview']['title3']; ?></h2>
                <p class="zr-description text-center mb-4"><?php echo $sectiondata['overview']['description2']; ?></p>
            </div>
            <div class="col-12 position-relative zrTabsScroll">
                <div class="zr-tabs js-zr-tabs sticky-header is-sticky" id="mainTabs">
                    <ul class="zr-tabs__list">
                        <li class="zr-tabs__item">
                            <a href="#" class="zr-tabs__link zr-tabs__link_active tab1" id="sectab1" data-transform="0"
                                data-target="itinerary">Itinerary</a>
                        </li>
                        <li class="zr-tabs__item">
                            <a href="#" class="zr-tabs__link tab2" id="sectab2" data-transform="100"
                                data-target="DatesPrices">Dates and Prices</a>
                        </li>
                        <li class="zr-tabs__item">
                            <a href="#" class="zr-tabs__link tab3" id="sectab3" data-transform="200"
                                data-target="InclusionsExclusions">Trip Inclusions and Exclusions</a>
                        </li>
                        <li class="zr-tabs__item">
                            <a href="#" class="zr-tabs__link tab4" id="sectab4" data-transform="300"
                                data-target="faq">FAQ</a>
                        </li>
                    </ul>
                    <div class="zr-tabs__slider">
                        <div class="zr-tabs__slider-rect"></div>
                    </div>
                </div>

                <div class="zr-content zr-content_active" id="itinerary">
                    <!-- Custom Itinerary starts-->
                    <section class="zr-custItinerary fade-in" id="sample-itinerary">
                        <div class="container">
                            <div class="timeline-inner">
                                <div class="row g-3">
                                    <div class="col-lg-6 col-sm-12 col-12">
                                        <p class="zr-top-subheading mb-0">
                                            <?php echo $sectiondata['overview']['description3']; ?></p>
                                        <h2 class="zr-main-heading mb-4 mb-md-5">
                                            <?php echo $sectiondata['overview']['title4']; ?></h2>
                                        <div class="timeline-block-outer">
                                            <div class="timeline">
                                                <ul class="mb-0">
                                                    <span class="default-line"></span>
                                                    <span class="draw-line"></span>
                                                    <?php
                                          foreach ($pageContent['setting']['itinerary'] as $ikey => $ivalue) {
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

                                                    <li>
                                                        <div class="timeline-block-inner">
                                                            <h3 class="zr-timeline-head mb-2">
                                                                <?php echo stripslashes($ivalue['DayHeader'])?></h3>
                                                            <p><?php echo stripslashes($ivalue['DayDescription'])?></p>
                                                            <?php if(!empty($ivalue['PlaceName'])) {?><h4
                                                                class="overnight-head">Overnight:
                                                                <?php echo $ivalue['PlaceName']?></h4><?php } ?><br>
                                                            <?php if(count($meals)>0) { ?><h4 class="overnight-head">
                                                                Meals: <?php echo implode(', ',$meals)?></h4><?php } ?>
                                                        </div>
                                                    </li>
                                                    <?php 
                                          } 
                                          ?>
                                                </ul>

                                            </div>
                                            <a href="<?php echo PDF_ITIN_URL . $pageContent['setting']['tourFriendlyUrl']; ?>"
                                                target="_blank"
                                                class="align-items-center btn zr-custom-btn text-white zr-custom-btn-hover hover-slide-right text-uppercase"><span
                                                    class="zr-btn-text">Download Full Itinerary</span></a>

                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 col-12">
                                        <div class="zr-queryBlock">
                                            <div class="zr-qInner cust-iternary-inner">
                                                <?php if(!empty($pageContent['setting']['googleMap']) || file_exists(TOUR_MAP_PATH.$pageContent['setting']['tourID'].'.jpg')) { ?>
                                                <?php if(empty($pageContent['setting']['googleMap'])){
                                             if(file_exists(TOUR_MAP_PATH.$pageContent['setting']['tourID'].'.jpg')) { ?>
                                                <div id="mapDisplay">
                                                    <img id="mapimg"
                                                        src="<?php echo TOUR_MAP_URL.$pageContent['setting']['tourID']; ?>.jpg"
                                                        class="zr-qInner" style="width:100%;" />
                                                </div>
                                                <?php }
                                             else{ ?>
                                                <img src="<?php echo IMAGE_URL; ?>404_map.jpg" class="zr-qInner" />
                                                <?php
                                             } 
                                       }else{ ?>

                                                <iframe src="<?php echo $pageContent['setting']['googleMap'];?>"
                                                    class="zr-qInner" width="100%" height="550" style="border:0;"
                                                    allowfullscreen="" loading="lazy"
                                                    referrerpolicy="no-referrer-when-downgrade"></iframe>

                                                <?php } 
                                    }else{ ?>
                                                <img src="<?php echo IMAGE_URL; ?>404_map.jpg" class="zr-qInner"
                                                    style="width:100%;" />
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Custom Itinerary Ends-->
                </div>
                <div class="zr-content" id="DatesPrices">
                    <!-- Reason To Choose Landing Page starts-->
                    <section class="zr-DatePrices fade-in" id="choosing-reason">
                        <div class="container-fluid">
                            <div class="row align-items-center">
                                <div class=" col-md-12">
                                    <div class="zr-detailedDcontent">
                                        <!-- <p class="zr-top-subheading mb-0 text-uppercase">Reasons to choose</p> -->
                                        <div class="zr-availability">
                                            <?php if($pageContent['setting']['priceType']== 2){ ?>
                                            <span>Availability: &nbsp; </span>

                                            <?php $months	=	$customQuoteMonths  =   explode(',',$pageContent['setting']['months']);
                                             if(count($months)<12) {
                                                foreach($months as $mvalue) { ?>
                                            <div class="monthBubble"><?php echo $mvalue?></div>
                                            <?php } ?>
                                            <?php } else { ?>
                                            <div class="monthBubble">AVAILABLE ALL YEAR</div>
                                            <?php }
                                          } ?>
                                        </div>
                                        <?php if(count($pageContent['setting']['datePrices']) > 0){ ?>

                                        <div class="zr-datePriceTable-data">
                                            <form action="" class="row ">
                                                <div class="table-responsive zr-price-table-outer">
                                                    <table class="table zr-price-table table-striped ">
                                                        <thead>
                                                            <tr>
                                                                <?php if ($pageContent['setting']['priceType'] == 1) { ?>
                                                                <th><span class="zr-md-width"><img
                                                                            src="<?php echo renderThemeImage('status-icon.svg'); ?>"
                                                                            alt="">Status</span></th>
                                                                <?php } ?>

                                                                <?php  if ($pageContent['setting']['priceType'] == 2) { ?>
                                                                <th><span class="zr-md-width"> <img
                                                                            src="<?php echo renderThemeImage('location-icon.svg'); ?>"
                                                                            alt="">Trip start</span></th>
                                                                <th><span class="zr-md-width"> <img
                                                                            src="<?php echo renderThemeImage('location-icon.svg'); ?>"
                                                                            alt="">Trip End</span></th>
                                                                <th><span class="zr-lg-width"> <img
                                                                            src="<?php echo renderThemeImage('accommodation.svg'); ?>"
                                                                            alt="">Accommodation</span></th>
                                                                <th><span class="zr-md-width"> <img
                                                                            src="<?php echo renderThemeImage('price-icon.svg'); ?>"
                                                                            alt="">Price</span></th>

                                                                <th><span class="zr-md-width"><img
                                                                            src="<?php echo renderThemeImage('inquire-icon.svg'); ?>"
                                                                            alt=""> Inquire</span></th>



                                                                <?php } else {  ?>

                                                                <th><span class="zr-md-width"> <img
                                                                            src="<?php echo renderThemeImage('location-icon.svg'); ?>"
                                                                            alt="">Trip start</span></th>
                                                                <th><span class="zr-md-width"> <img
                                                                            src="<?php echo renderThemeImage('location-icon.svg'); ?>"
                                                                            alt="">Trip End</span></th>
                                                                <th><span class="zr-md-width"> <img
                                                                            src="<?php echo renderThemeImage('price-icon.svg'); ?>"
                                                                            alt="">price</span></th>
                                                                <?php if($pageContent['setting']['tourTypeID']=='1' || $pageContent['setting']['tourTypeID']=='2') { ?>
                                                                <th><span class="zr-md-width">
                                                                        <img src="<?php echo renderThemeImage('deposit-icon.svg'); ?>"
                                                                            alt="">deposit</span></th>
                                                                <?php } ?>
                                                                <th><span class="zr-lg-width"> <img
                                                                            src="<?php echo renderThemeImage('single-icon.svg'); ?>"
                                                                            alt="">single supplement </span></th>
                                                                <th><span class="zr-xl-width"><img
                                                                            src="<?php echo renderThemeImage('book-inquire-icon.svg'); ?>"
                                                                            alt=""> Book</span></th>




                                                                <?php } ?>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php 
                                       $zrcount=1;
                                       foreach($pageContent['setting']['datePrices'] as $dkey => $dvalue){ 
                                                $zrcount++;
                                                $discountedPrice	=	NULL;
                                                $dvalue				=	$dvalue[$pageContent['setting']['departureCountry']];
                                                if($pageContent['setting']['priceType']==1) {
                                             $startDate 			=	date('D, d M Y', strtotime($dkey));
                                             $endDate			=	date('D, d M Y', strtotime($startDate. ' + '.($pageContent['setting']['tourDuration']-1).' days'));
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
                                                $price				=	$pageContent['setting']['currencySymbol'].number_format($dvalue['LandCost']).' '.$pageContent['setting']['currencyCode'];
                                                if(!empty($dvalue['Discount'])) {
                                             $discountedPrice	=	$pageContent['setting']['currencySymbol'].number_format($dvalue['LandCost']-$dvalue['Discount']).' '.$pageContent['setting']['currencyCode'];
                                                }
                                                $singleSup			=	(!empty($dvalue['SingleSup']))?$pageContent['setting']['currencySymbol'].number_format($dvalue['SingleSup']).' '.$pageContent['setting']['currencyCode']:'N/A';
                                          $depositPrice		=	$pageContent['setting']['currencySymbol'].number_format($pageContent['setting']['deposit']).' '.$pageContent['setting']['currencyCode'];
                                          if(isset($pageContent['setting']['originalDeposit']) && !empty($pageContent['setting']['originalDeposit'])) { $pageContent['setting']['originalDepositPrice']	=	$pageContent['setting']['currencySymbol'].number_format($pageContent['setting']['originalDeposit']).' '.$pageContent['setting']['currencyCode']; }
                                                $finalPrice			=	(isset($discountedPrice))?$dvalue['LandCost']-$dvalue['Discount']:$dvalue['LandCost'];
                                          $secondaryStartPlace	=	(isset($dvalue['StartPlace']) && !empty($dvalue['StartPlace']))?$dvalue['StartPlace']:$pageContent['setting']['startPlace'];
                                          $secondaryEndPlace	=	(isset($dvalue['EndPlace']) && !empty($dvalue['EndPlace']))?$dvalue['EndPlace']:$pageContent['setting']['endPlace'];
                                                if (isset($_GET['admin'])) $dvalue['Availability'] = 'Sold Out';
                                             ?>
                                                            <tr
                                                                class="<?=$dvalue['Availability'] == 'Sold Out' ? 'zr-soldout' : ''?>">
                                                                <?php if ($pageContent['setting']['priceType'] == 1) { ?>
                                                                <td>
                                                                    <div class="zr-trip-status ">
                                                                        <?=strtoupper($dvalue['Availability'])?>
                                                                    </div>
                                                                </td>
                                                                <?php } ?>
                                                                <?php if($pageContent['setting']['priceType'] == 2){ ?>

                                                                <td>
                                                                    <div class="zr-TourDate">
                                                                        <span
                                                                            class="zr-tourDate-detail"><?php echo $secondaryStartPlace; ?></span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="zr-TourDate">
                                                                        <span
                                                                            class="zr-tourDate-detail"><?php echo $secondaryEndPlace; ?></span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="zr-TourDate">
                                                                        <span
                                                                            class="zr-tourDate-detail"><?php echo $accomodation; ?></span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="zr-TourDate">
                                                                        <span
                                                                            class="zr-tourDate-detail zr-tourPrice-detail">
                                                                            <div
                                                                                class="priceList <?php if(!empty($discountedPrice)) echo 'strikeOut';?>">
                                                                                <?php if(!empty($discountedPrice)) { echo '<span class="txtRed">'; }
                                                                              echo $price;
                                                                              if(!empty($discountedPrice)) { echo '</span>'; }
                                                                              if(!empty($discountedPrice)) { echo '<span>'.$discountedPrice.'</span>'; }
                                                                              ?>
                                                                            </div>
                                                                        </span>
                                                                    </div>
                                                                </td>

                                                                <td>
                                                                    <div
                                                                        class="d-flex flex-column justify-content-between h-100">
                                                                        <div class="zr-bottom-button  ">
                                                                            <button type="button"
                                                                                class="d-inline-flex align-items-center justify-content-center gap-2 zr-more-detail zr-inquire-btn"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#getTouchPopup"
                                                                                <?php echo $dvalue['Availability'] == 'Sold Out' ? ' disabled' : '' ?>><span
                                                                                    class="zr-btn-text"><?php echo $dvalue['Availability'] == 'Sold Out' ? 'SOLD OUT' : 'INQUIRE'?></span></button>
                                                                        </div>
                                                                    </div>
                                                                </td>





                                                </div>

                                                <?php } else{ ?>

                                                <td>
                                                    <div class="zr-TourDate ">
                                                        <span
                                                            class="zr-tourDate-detail"><?php echo $startDate; ?></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="zr-TourDate ">
                                                        <span class="zr-tourDate-detail"><?php echo $endDate; ?></span>
                                                    </div>
                                                </td>


                                                <td>
                                                    <div class="zr-TourDate">
                                                        <span class="zr-tourDate-detail">
                                                            <div
                                                                class="priceList <?php if(!empty($discountedPrice)) echo 'strikeOut';?>">
                                                                <?php if(!empty($discountedPrice)) { echo '<span class="txtRed d-block">'; }
                                                                        echo $price;
                                                                        if(!empty($discountedPrice)) { echo '</span>'; }
                                                                        if(!empty($discountedPrice)) { echo '<span class="zr-tour-discountPrice">'.$discountedPrice.'</span>'; }
                                                                        ?>
                                                            </div>
                                                        </span>
                                                    </div>
                                                </td>
                                                <?php if($pageContent['setting']['tourTypeID']=='1' || $pageContent['setting']['tourTypeID']=='2') { ?>
                                                <td>
                                                    <div class="zr-TourDate ">
                                                        <span class="zr-tourDate-detail">
                                                            <?php if(isset($pageContent['setting']['originalDeposit']) && !empty($pageContent['setting']['originalDeposit'])) {  ?>
                                                            <div class="txtRed strikeOut">
                                                                <span><?php echo $pageContent['setting']['originalDepositPrice']?></span>
                                                            </div><?php } ?> <?php echo $depositPrice?>
                                                        </span>
                                                    </div>
                                                </td>
                                                <?php } ?>
                                                <td>
                                                    <div class="zr-TourDate ">
                                                        <span
                                                            class="zr-tourDate-detail"><?php echo $singleSup; ?></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="zr-bottom-button zr-center-button text-start">
                                                        <?php if($pageContent['setting']['BookingOnlineAvailable']=="N" || ($pageContent['setting']['BookingOnlineAvailable']== "Y" && $dvalue['Availability'] == 'Sold Out')) { ?>
                                                        <button type="button"
                                                            class="d-flex align-items-center justify-content-center gap-2 zr-more-detail zr-inquire-btn <?php echo $dvalue['Availability'] == 'Sold Out' ? '' : 'zr-inquire-dt-btn' ?>"
                                                            data-bs-toggle="modal" data-bs-target="#getTouchPopup"
                                                            data-start-date="<?php echo $startDate; ?>"
                                                            data-end-date="<?php echo $endDate; ?>"
                                                            <?php echo $dvalue['Availability'] == 'Sold Out' ? ' disabled' : '' ?>>
                                                            <span class="zr-btn-text"><?php echo $dvalue['Availability'] == 'Sold Out' ? 'SOLD OUT' : 'INQUIRE'?></span></button>
                                                        <?php } else { ?>
                                                        <?php if(!DISABLE_BOOKING  && $today->diff($aug19)->format("%r%a") >= 0) { ?>

                                                        <a class="d-flex align-items-center justify-content-center gap-2 zr-more-detail zr-inquire-btn"
                                                            href="<?php echo RESERVATION_URL.$_GET['q'].'/'.date('d-M-Y', strtotime($dkey))?>"
                                                            target="_blank"><span class="zr-btn-text">BOOK NOW</span></a>
                                                        <?php } else { ?>
                                                        <!--<button type="button"-->
                                                        <!--    class="d-flex align-items-center justify-content-center gap-2 zr-more-detail zr-contactSpot-btn"-->
                                                        <!--    data-bs-toggle="modal" data-bs-target="#supportPopup"><span-->
                                                        <!--        class="zr-btn-text">CONTACT US TO RESERVE SPOT</span></button>-->
                                                         <a class="d-flex align-items-center justify-content-center gap-2 zr-more-detail zr-inquire-btn"
                                                            href="<?php echo RESERVATION_URL.$_GET['q'].'/'.date('d-M-Y', strtotime($dkey))?>"
                                                            target="_blank"><span class="zr-btn-text">BOOK NOW</span></a>
                                                        <?php } ?>
                                                        <?php } ?>
                                                    </div>
                                                </td>

                                                <?php } ?>

                                                <?php } ?>

                                                </tr>
                                                </tbody>
                                                </table>
                                            </div>
                                            <div class="zr-payment-cards">
                                            <span>We accept:</span>
                                            <div class="zr-payment-cards-img">
                                                <img src="<?php echo renderThemeImage('visa-card.svg'); ?>"
                                                    alt="Visa">
                                                <img src="<?php echo renderThemeImage('master-card.svg'); ?>"
                                                    alt="Mastercard">
                                                <img src="<?php echo renderThemeImage('american-express-card.svg'); ?>"
                                                    alt="American Express">
                                            </div>
                                        </div>
                                        </form>
                                       
                                        <?php if ($pageContent['setting']['priceType'] == 2) {
                                            echo '<p class="zr-formparagraph">All prices are per person based on double occupancy and subject to local taxes - GST, PST or HST. <br /><br /></p>';
                                        }
                                        if (!empty($pageContent['setting']['pricingFootnote'])) {
                                            echo '<p class="zr-formparagraph">'.nl2br(stripslashes($pageContent['setting']['pricingFootnote']))."</p>";
                                        } ?>
                                    </div>
                                </div>
                                <?php } else { ?>

                                <div class="zr-datePriceTable-data">
                                    <h3>Title</h3>
                                    <p class="zr-formparagraph text-center mt-0 px-2 pt-2 pb-3 p-sm-4">
                                        <?php echo !empty($pageContent['setting']['removedPricingText']) ? $pageContent['setting']['removedPricingText'] : 'Interested in this trip? Contact Us for ' . (date('Y') + 1) . ' dates and prices'?>
                                    </p>

                                    <div class="zr-bottom-button zr-center-button p-2 p-sm-4">
                                        <button type="button"
                                            class="d-flex align-items-center justify-content-center gap-2 zr-more-detail"
                                            data-bs-toggle="modal" data-bs-target="#getTouchPopup"><span
                                                class="zr-btn-text">INQUIRE</span></button>
                                    </div>
                                </div>

                                <?php } ?>
                                <div class="zr-bottom-button">
                                    <p class="zr-disclaimer"><?php echo $sectiondata['overview']['description4']; ?></p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            
            <div class="zr-content" id="InclusionsExclusions">
                <!-- Transparency starts  -->
                <section class="zr-aboutus zr-transparency fade-in">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-7 col-md-12">
                                <div class="icon-container position-relative">
                                    <img src="<?php echo renderThemeImage($sectiondata['overview']['back_image3']);?>"
                                        alt="Star Icon" class="zr-about-icon">
                                    <p class="zr-top-subheading mb-0 text-uppercase">
                                        <?php echo $sectiondata['overview']['title5']; ?></p>
                                </div>
                                <h2 class="zr-main-heading mb-3"><?php echo $sectiondata['overview']['subtitle']; ?>
                                </h2>
                                <div class="zr-notesDivs">
                                    <?php if(count($pageContent['setting']['inclusions'])>0) { ?>
                                    <div class="zr-notesIncluded">
                                        <h3 class="green-head"><?php echo $sectiondata['overview']['subtitle2']; ?>
                                        </h3>
                                        <ul>
                                            <?php foreach($pageContent['setting']['inclusions'] as $ivalue) { ?>
                                            <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>"
                                                    alt=""><?php echo $ivalue ?></li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                    <?php } ?>
                                    <?php if(count($pageContent['setting']['exclusions'])>0) { ?>
                                    <div class="zr-notesNotIncluded">
                                        <h3 class="red-head"><?php echo $sectiondata['overview']['subtitle3']; ?>
                                        </h3>
                                        <ul class="zr-notInlcuded-listing">
                                            <?php foreach($pageContent['setting']['exclusions'] as $evalue) { ?>
                                            <li><img src="<?php echo renderThemeImage('notIncluded-icon.svg');?>"
                                                    alt=""><?php echo $evalue ?></li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                    <?php } ?>
                                </div>

                                <?php
                            // Render buttons
                            if ($pageContent['setting']['zrcheck']) { ?>
                                <button id="gotodate3"
                                    class="align-items-center btn zr-custom-btn  zr-custom-btn-hover  text-uppercase mt-4 inclusionsexclusionsbut">Reserve
                                    Your
                                    Spot</button>
                                <?php } else { ?>
                                <button data-bs-toggle="modal" data-bs-target="#getTouchPopup"
                                    class="align-items-center btn zr-custom-btn  zr-custom-btn-hover  text-uppercase mt-4 inclusionsexclusionsbut">GET
                                    A QUOTE</button>
                                <?php }
                            ?>
                                <!-- 
                                <a href="<?php echo PDF_ITIN_URL . $pageContent['setting']['tourFriendlyUrl']; ?>"
                                target="_blank"
                                class="align-items-center btn zr-custom-btn text-white zr-custom-btn-hover hover-slide-right text-uppercase mt-4"><span
                                class="zr-btn-text">Download Itinerary</span></a>
                                <p class="btn-under-text"><?php echo $sectiondata['overview']['description5']; ?>
                                </p> -->

                            </div>
                        </div>
                    </div>
                </section>
                <!-- Transparency ends  -->
            </div>
            <?php if(count($pageContent['setting']['schFaq']) > 0){ ?>
            <div class="zr-content" id="faq">
                <!-- FAQ starts-->
                <section class="zr-faq fade-in">
                    <div class="container">
                        <h2 class="zr-main-heading text-center mb-5"><?php echo $sectiondata['faq']['title']; ?>
                        </h2>
                        <div class="faq-inner">
                            <div class="row">
                                <div class="col-lg-8 col-md-7 col-sm-12 col-12">
                                    <?php foreach($pageContent['setting']['schFaq'] as $fkeyName=>$fschvalue) { ?>
                                    <div class="faq-block mb-4">
                                        <h3 class="zr-faq-head">
                                            <?php
                                       if($fkeyName==1) { echo 'Tour Questions'; } else { echo 'Booking & Flight Questions'; }
                                       ?>
                                        </h3>
                                        <div class="accordion accordion-flush" id="faqBlock<?php echo $fkeyName; ?>">
                                            <?php foreach($fschvalue as $qkey=>$fvalue) {	?>
                                            <div class="accordion-item">
                                                <h4 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#faq-collapse<?php echo $key;?>q<?php echo $qkey;?>"
                                                        aria-expanded="false"
                                                        aria-controls="faq-collapse<?php echo $key;?>q<?php echo $qkey;?>">
                                                        <i class="fa-solid fa-circle-check me-2"></i>
                                                        <?php echo $fvalue['FaqQuestion']?>
                                                    </button>
                                                </h4>
                                                <div id="faq-collapse<?php echo $key;?>q<?php echo $qkey;?>"
                                                    class="accordion-collapse collapse"
                                                    data-bs-parent="#faqBlock<?php echo $fkeyName;?>">
                                                    <div class="accordion-body"><?php echo $fvalue['FaqContent']; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <?php
                                 }
                                 ?>
                                </div>
                                <div class="col-lg-4 col-md-5 col-sm-12 col-12">
                                    <div class="zr-queryBlock">
                                        <div class="zr-qInner">
                                            <img src="<?php echo renderThemeImage($sectiondata['faq']['side_icon']);?>"
                                                alt="Icon of chat">
                                            <h3 class="zr-inner-heading">
                                                <?php echo $sectiondata['faq']['side_title']; ?></h3>
                                            <p><?php echo $sectiondata['faq']['side_description']; ?></p>
                                            <a href="<?php echo LINK_CONTACT_US; ?>"
                                                class="btn zr-custom-btn zr-askQ-btn zr-custom-btn-hover hover-slide-right"><span
                                                    class="zr-btn-text"><?php echo $sectiondata['faq']['button_title']; ?></span></a>
                                            <p class="mb-0">or</p>
                                            <a href="<?php echo $footerdata['contact_us']['call_link']; ?>"
                                                class="zr-callUs-link link--underline">
                                                <span
                                                    class="d-inline-block"><?php echo $sectiondata['faq']['call_up_title']; ?></span><br>
                                                <?php echo $footerdata['contact_us']['call_number']; ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- FAQ Ends-->
            </div>
            <?php } ?>
            </div>
        </div>
    </div>
</section>
<!-- Reason To Choose Landing Page Ends-->
 
<!-- Below Banner Tabs Landing Page ends-->

<!-- Mobile version Tabs Accordion Starts -->
<section class="zr-MobileTabsAccordion zr-TabsContent">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="zr-main-heading mb-3 text-center"><?php echo $sectiondata['overview']['title3']; ?></h2>
                <p class="zr-description text-center mb-4"><?php echo $sectiondata['overview']['description2']; ?></p>
            </div>
        </div>
        <div class="accordion" id="zr-tabsAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button zr-Accordiontabs"  id="tabs-Accordion-1"  type="button" data-bs-toggle="collapse"
                        data-bs-target="#tabs1Accordion" aria-expanded="true" aria-controls="tabs1Accordion">
                        Itinerary
                    </button>
                </h2>
                <div id="tabs1Accordion" class="accordion-collapse collapse show" data-bs-parent="#tabs-Accordion-1">
                    <div class="accordion-body">
                        <!-- Custom Itinerary starts-->
                        <section class="zr-custItinerary fade-in" id="sample-itinerary">
                            <div class="container">
                                <div class="timeline-inner">
                                    <div class="row g-3">
                                        <div class="col-lg-6 col-sm-12 col-12">
                                            <p class="zr-top-subheading mb-0">
                                                <?php echo $sectiondata['overview']['description3']; ?></p>
                                            <h2 class="zr-main-heading mb-4 mb-md-5">
                                                <?php echo $sectiondata['overview']['title4']; ?></h2>
                                            <div class="timeline-block-outer">
                                                <div class="timeline">
                                                    <ul class="mb-0">
                                                        <span class="default-line"></span>
                                                        <span class="draw-line"></span>
                                                        <?php
                                             foreach ($pageContent['setting']['itinerary'] as $ikey => $ivalue) {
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

                                                        <li>
                                                            <div class="timeline-block-inner">
                                                                <h3 class="zr-timeline-head mb-2">
                                                                    <?php echo stripslashes($ivalue['DayHeader'])?></h3>
                                                                <p><?php echo stripslashes($ivalue['DayDescription'])?>
                                                                </p>
                                                                <?php if(!empty($ivalue['PlaceName'])) {?><h4
                                                                    class="overnight-head">Overnight:
                                                                    <?php echo $ivalue['PlaceName']?></h4><?php } ?><br>
                                                                <?php if(count($meals)>0) { ?><h4
                                                                    class="overnight-head">Meals:
                                                                    <?php echo implode(', ',$meals)?></h4><?php } ?>
                                                            </div>
                                                        </li>
                                                        <?php 
                                             } 
                                             ?>
                                                    </ul>

                                                </div>
                                                <a href="<?php echo PDF_ITIN_URL . $pageContent['setting']['tourFriendlyUrl']; ?>"
                                                    target="_blank"
                                                    class="align-items-center btn zr-custom-btn text-white zr-custom-btn-hover hover-slide-right text-uppercase"><span
                                                        class="zr-btn-text">Download Full Itinerary</span></a>

                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 col-12">
                                            <div class="zr-queryBlock">
                                                <div class="zr-qInner cust-iternary-inner">
                                                    <?php if(!empty($pageContent['setting']['googleMap']) || file_exists(TOUR_MAP_PATH.$pageContent['setting']['tourID'].'.jpg')) { ?>
                                                    <?php if(empty($pageContent['setting']['googleMap'])){
                                                if(file_exists(TOUR_MAP_PATH.$pageContent['setting']['tourID'].'.jpg')) { ?>
                                                    <div id="mapDisplay">
                                                        <img id="mapimg"
                                                            src="<?php echo TOUR_MAP_URL.$pageContent['setting']['tourID']; ?>.jpg"
                                                            class="zr-qInner" style="width:100%;" />
                                                    </div>
                                                    <?php }
                                                else{ ?>
                                                    <img src="<?php echo IMAGE_URL; ?>404_map.jpg" class="zr-qInner" />
                                                    <?php
                                                } 
                                          }else{ ?>

                                                    <iframe src="<?php echo $pageContent['setting']['googleMap'];?>"
                                                        class="zr-qInner" width="100%" height="550" style="border:0;"
                                                        allowfullscreen="" loading="lazy"
                                                        referrerpolicy="no-referrer-when-downgrade"></iframe>

                                                    <?php } 
                                       }else{ ?>
                                                    <img src="<?php echo IMAGE_URL; ?>404_map.jpg" class="zr-qInner"
                                                        style="width:100%;" />
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Custom Itinerary Ends-->
                    </div>
                </div>
            </div>
            <div class="accordion-item" id="zr-dates-section">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed zr-Accordiontabs" id="tabs-Accordion-2" type="button"
                        data-bs-toggle="collapse" data-bs-target="#tabs2Accordion" aria-expanded="false"
                        aria-controls="tabs2Accordion">
                        Dates and Prices
                    </button>
                </h2>
                <div id="tabs2Accordion" class="accordion-collapse collapse" data-bs-parent="#tabs-Accordion-2">
                    <div class="accordion-body">
                        <!-- Reason To Choose Landing Page starts-->
                        <section class="zr-DatePrices fade-in" id="choosing-reason">
                            <div class="container-fluid">
                                <div class="row align-items-center">
                                    <div class=" col-md-12">
                                        <div class="zr-detailedDcontent">
                                            <!-- <p class="zr-top-subheading mb-0 text-uppercase">Reasons to choose</p> -->
                                            <div class="zr-availability">
                                                <?php if($pageContent['setting']['priceType']== 2){ ?>
                                                <span>Availability: &nbsp; </span>
                                                <?php $months	=	$customQuoteMonths  =   explode(',',$pageContent['setting']['months']);
                                             if(count($months)<12) {
                                                foreach($months as $mvalue) { ?>
                                                <div class="monthBubble"><?php echo $mvalue?></div>
                                                <?php } ?>
                                                <?php } else { ?>
                                                <div class="monthBubble">AVAILABLE ALL YEAR</div>
                                                <?php }
                                          } ?>
                                            </div>
                                            <?php if(count($pageContent['setting']['datePrices']) > 0){ ?>

                                            <div class="zr-datePriceTable-data">
                                                
                                                <form action="" class="row ">
                                                    <div class="table-responsive zr-price-table-outer">
                                                        <table class="table zr-price-table table-striped ">
                                                            <thead>
                                                                <tr>
                                                                    <?php if ($pageContent['setting']['priceType'] == 1) { ?>
                                                                    <th><span class="zr-md-width"><img
                                                                                src="<?php echo renderThemeImage('status-icon.svg'); ?>"
                                                                                alt="">Status</span></th>
                                                                    <?php } ?>
                                                                    <?php  if ($pageContent['setting']['priceType'] == 2) { ?>



                                                                    <th><span class="zr-md-width"> <img
                                                                                src="<?php echo renderThemeImage('location-icon.svg'); ?>"
                                                                                alt="">Trip start</span></th>
                                                                    <th><span class="zr-md-width"> <img
                                                                                src="<?php echo renderThemeImage('location-icon.svg'); ?>"
                                                                                alt="">Trip End</span></th>
                                                                    <th><span class="zr-lg-width"> <img
                                                                                src="<?php echo renderThemeImage('accommodation.svg'); ?>"
                                                                                alt="">Accommodation</span></th>
                                                                    <th><span class="zr-md-width"> <img
                                                                                src="<?php echo renderThemeImage('price-icon.svg'); ?>"
                                                                                alt="">Price</span></th>
                                                                    <th><span class="zr-md-width"><img
                                                                                src="<?php echo renderThemeImage('inquire-icon.svg'); ?>"
                                                                                alt=""> Inquire</span></th>



                                                                    <?php } else {  ?>

                                                                    <th><span class="zr-md-width"> <img
                                                                                src="<?php echo renderThemeImage('location-icon.svg'); ?>"
                                                                                alt="">Trip start</span></th>
                                                                    <th><span class="zr-md-width"> <img
                                                                                src="<?php echo renderThemeImage('location-icon.svg'); ?>"
                                                                                alt="">Trip End</span></th>
                                                                    <th><span class="zr-md-width"> <img
                                                                                src="<?php echo renderThemeImage('price-icon.svg'); ?>"
                                                                                alt="">price</span></th>
                                                                    <?php if($pageContent['setting']['tourTypeID']=='1' || $pageContent['setting']['tourTypeID']=='2') { ?>
                                                                    <th><span class="zr-md-width">
                                                                            <img src="<?php echo renderThemeImage('deposit-icon.svg'); ?>"
                                                                                alt="">deposit</span></th>
                                                                    <?php } ?>
                                                                    <th><span class="zr-lg-width"> <img
                                                                                src="<?php echo renderThemeImage('single-icon.svg'); ?>"
                                                                                alt="">single supplement </span></th>
                                                                    <th><span class="zr-xl-width"><img
                                                                                src="<?php echo renderThemeImage('book-inquire-icon.svg'); ?>"
                                                                                alt=""> Book</span></th>




                                                                    <?php } ?>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php 
                                       $zrcount=1;
                                       foreach($pageContent['setting']['datePrices'] as $dkey => $dvalue){ 
                                                $zrcount++;
                                                $discountedPrice	=	NULL;
                                                $dvalue				=	$dvalue[$pageContent['setting']['departureCountry']];
                                                if($pageContent['setting']['priceType']==1) {
                                             $startDate 			=	date('D, d M Y', strtotime($dkey));
                                             $endDate			=	date('D, d M Y', strtotime($startDate. ' + '.($pageContent['setting']['tourDuration']-1).' days'));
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
                                                $price				=	$pageContent['setting']['currencySymbol'].number_format($dvalue['LandCost']).' '.$pageContent['setting']['currencyCode'];
                                                if(!empty($dvalue['Discount'])) {
                                             $discountedPrice	=	$pageContent['setting']['currencySymbol'].number_format($dvalue['LandCost']-$dvalue['Discount']).' '.$pageContent['setting']['currencyCode'];
                                                }
                                                $singleSup			=	(!empty($dvalue['SingleSup']))?$pageContent['setting']['currencySymbol'].number_format($dvalue['SingleSup']).' '.$pageContent['setting']['currencyCode']:'N/A';
                                          $depositPrice		=	$pageContent['setting']['currencySymbol'].number_format($pageContent['setting']['deposit']).' '.$pageContent['setting']['currencyCode'];
                                          if(isset($pageContent['setting']['originalDeposit']) && !empty($pageContent['setting']['originalDeposit'])) { $pageContent['setting']['originalDepositPrice']	=	$pageContent['setting']['currencySymbol'].number_format($pageContent['setting']['originalDeposit']).' '.$pageContent['setting']['currencyCode']; }
                                                $finalPrice			=	(isset($discountedPrice))?$dvalue['LandCost']-$dvalue['Discount']:$dvalue['LandCost'];
                                          $secondaryStartPlace	=	(isset($dvalue['StartPlace']) && !empty($dvalue['StartPlace']))?$dvalue['StartPlace']:$pageContent['setting']['startPlace'];
                                          $secondaryEndPlace	=	(isset($dvalue['EndPlace']) && !empty($dvalue['EndPlace']))?$dvalue['EndPlace']:$pageContent['setting']['endPlace'];
                                                if (isset($_GET['admin'])) $dvalue['Availability'] = 'Sold Out';
                                             ?>
                                                                <tr
                                                                    class="<?=$dvalue['Availability'] == 'Sold Out' ? 'zr-soldout' : ''?>">
                                                                    <?php if ($pageContent['setting']['priceType'] == 1) { ?>
                                                                    <td>
                                                                        <div class="zr-trip-status ">
                                                                            <?=strtoupper($dvalue['Availability'])?>
                                                                        </div>
                                                                    </td>
                                                                    <?php } ?>
                                                                    <?php if($pageContent['setting']['priceType'] == 2){ ?>

                                                                    <td>
                                                                        <div class="zr-TourDate">
                                                                            <span
                                                                                class="zr-tourDate-detail"><?php echo $secondaryStartPlace; ?></span>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="zr-TourDate">
                                                                            <span
                                                                                class="zr-tourDate-detail"><?php echo $secondaryEndPlace; ?></span>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="zr-TourDate">
                                                                            <span
                                                                                class="zr-tourDate-detail"><?php echo $accomodation; ?></span>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="zr-TourDate">
                                                                            <span
                                                                                class="zr-tourDate-detail zr-tourPrice-detail">
                                                                                <div
                                                                                    class="priceList <?php if(!empty($discountedPrice)) echo 'strikeOut';?>">
                                                                                    <?php if(!empty($discountedPrice)) { echo '<span class="txtRed">'; }
                                                                              echo $price;
                                                                              if(!empty($discountedPrice)) { echo '</span>'; }
                                                                              if(!empty($discountedPrice)) { echo '<span>'.$discountedPrice.'</span>'; }
                                                                              ?>
                                                                                </div>
                                                                            </span>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div
                                                                            class="d-flex flex-column justify-content-between h-100">
                                                                            <div class="zr-bottom-button  ">
                                                                                <button type="button"
                                                                                    class="  d-inline-flex align-items-center justify-content-center gap-2 zr-more-detail zr-inquire-btn"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#getTouchPopup"
                                                                                    <?php echo $dvalue['Availability'] == 'Sold Out' ? ' disabled' : '' ?>><span
                                                                                        class="zr-btn-text"><?php echo $dvalue['Availability'] == 'Sold Out' ? 'SOLD OUT' : 'INQUIRE'?></span></button>
                                                                            </div>
                                                                        </div>
                                                                    </td>





                                                    </div>

                                                    <?php } elseif($pageContent['setting']['priceType'] == 1){ ?>

                                                    <td>
                                                        <div class="zr-TourDate ">
                                                            <span
                                                                class="zr-tourDate-detail"><?php echo $startDate; ?></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="zr-TourDate ">
                                                            <span
                                                                class="zr-tourDate-detail"><?php echo $endDate; ?></span>
                                                        </div>
                                                    </td>


                                                    <td>
                                                        <div class="zr-TourDate">
                                                            <span class="zr-tourDate-detail">
                                                                <div
                                                                    class="priceList <?php if(!empty($discountedPrice)) echo 'strikeOut';?>">
                                                                    <?php if(!empty($discountedPrice)) { echo '<span class="txtRed d-block">'; }
                                                                        echo $price;
                                                                        if(!empty($discountedPrice)) { echo '</span>'; }
                                                                        if(!empty($discountedPrice)) { echo '<span class="zr-tour-discountPrice">'.$discountedPrice.'</span>'; }
                                                                        ?>
                                                                </div>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <?php if($pageContent['setting']['tourTypeID']=='1' || $pageContent['setting']['tourTypeID']=='2') { ?>
                                                    <td>
                                                        <div class="zr-TourDate ">
                                                            <span class="zr-tourDate-detail">
                                                                <?php if(isset($pageContent['setting']['originalDeposit']) && !empty($pageContent['setting']['originalDeposit'])) {  ?>
                                                                <div class="txtRed strikeOut">
                                                                    <span><?php echo $pageContent['setting']['originalDepositPrice']?></span>
                                                                </div><?php } ?> <?php echo $depositPrice?>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <?php } ?>
                                                    <td>
                                                        <div class="zr-TourDate ">
                                                            <span
                                                                class="zr-tourDate-detail"><?php echo $singleSup; ?></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="zr-bottom-button zr-center-button text-start">
                                                            <?php if($pageContent['setting']['BookingOnlineAvailable']=="N" || ($pageContent['setting']['BookingOnlineAvailable']== "Y" && $dvalue['Availability'] == 'Sold Out')) { ?>
                                                            <button type="button"
                                                                class="d-flex align-items-center justify-content-center gap-2 zr-more-detail zr-inquire-btn <?php echo $dvalue['Availability'] == 'Sold Out' ? '' : 'zr-inquire-dt-btn' ?>"
                                                            data-bs-toggle="modal" data-bs-target="#getTouchPopup"
                                                            data-start-date="<?php echo $startDate; ?>"
                                                            data-end-date="<?php echo $endDate; ?>"
                                                                <?php echo $dvalue['Availability'] == 'Sold Out' ? ' disabled' : '' ?>><span
                                                                    class="zr-btn-text"><?php echo $dvalue['Availability'] == 'Sold Out' ? 'SOLD OUT' : 'INQUIRE'?></span></button>
                                                            <?php } else { ?>
                                                            <?php if(!DISABLE_BOOKING && ($sixtyDaysOut === false || (in_array($pageContent['setting']['tourID'], $pageContent['setting']['sixtyDaysOutException']) && $today->diff($aug19)->format("%r%a") >= 0))) { ?>

                                                            <a class="d-flex align-items-center justify-content-center gap-2 zr-more-detail zr-inquire-btn"
                                                                href="<?php echo RESERVATION_URL.$_GET['q'].'/'.date('d-M-Y', strtotime($dkey))?>"
                                                                target="_blank"><span class="zr-btn-text">BOOK
                                                                    NOW</span></a>
                                                            <?php } else { ?>
                                                            <button type="button"
                                                                class="d-flex align-items-center justify-content-center gap-2 zr-more-detail zr-contactSpot-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#supportPopup"><span
                                                                    class="zr-btn-text">CONTACT US TO RESERVE
                                                                    SPOT</span></button>
                                                            <?php } ?>
                                                            <?php } ?>
                                                        </div>
                                                    </td>

                                                    <?php } else { ?>
                                                    <td>
                                                    </td>

                                                    <?php } ?>

                                                    <?php } ?>

                                                    </tr>
                                                    </tbody>
                                                    </table>
                                                </div>
                                                <div class="zr-payment-cards">
                                                <span>We accept:</span>
                                                <div class="zr-payment-cards-img">
                                                    <img src="<?php echo renderThemeImage('visa-card.svg'); ?>"
                                                        alt="Visa">
                                                    <img src="<?php echo renderThemeImage('master-card.svg'); ?>"
                                                        alt="Mastercard">
                                                    <img src="<?php echo renderThemeImage('american-express-card.svg'); ?>"
                                                        alt="American Express">
                                                </div>
                                            </div>
                                            </form>
                                           
                                            <?php if ($pageContent['setting']['priceType'] == 2) {
                                            echo '<p class="zr-formparagraph">All prices are per person based on double occupancy and subject to local taxes - GST, PST or HST. <br /><br /></p>';
                                        }
                                        if (!empty($pageContent['setting']['pricingFootnote'])) {
                                            echo '<p class="zr-formparagraph">'.nl2br(stripslashes($pageContent['setting']['pricingFootnote']))."</p>";
                                        } ?>
                                        </div>
                                    </div>
                                    <?php } else { ?>

                                    <div class="zr-datePriceTable-data">
                                        <h3>Title</h3>
                                        <p class="zr-formparagraph text-center mt-0 px-2 pt-2 pb-3 p-sm-4">
                                            <?php echo !empty($pageContent['setting']['removedPricingText']) ? $pageContent['setting']['removedPricingText'] : 'Interested in this trip? Contact Us for ' . (date('Y') + 1) . ' dates and prices'?>
                                        </p>

                                        <div class="zr-bottom-button zr-center-button p-2 p-sm-4">
                                            <button type="button"
                                                class="d-flex align-items-center justify-content-center gap-2 zr-more-detail"
                                                data-bs-toggle="modal" data-bs-target="#getTouchPopup"><span
                                                    class="zr-btn-text">INQUIRE</span></button>
                                        </div>
                                    </div>

                                    <?php } ?>
                                    <div class="zr-bottom-button">
                                        <p class="zr-disclaimer"><?php echo $sectiondata['overview']['description4']; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Reason To Choose Landing Page Ends-->
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed  zr-Accordiontabs" id="tabs-Accordion-3" type="button" data-bs-toggle="collapse"
                        data-bs-target="#tabs3Accordion" aria-expanded="false" aria-controls="tabs3Accordion">
                        Trip Inclusions & Exclusions
                    </button>
                </h2>
                <div id="tabs3Accordion" class="accordion-collapse collapse" data-bs-parent="#tabs-Accordion-3">
                    <div class="accordion-body">
                        <!-- Transparency starts  -->
                        <section class="zr-aboutus zr-transparency fade-in">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-7 col-md-8">
                                        <div class="icon-container position-relative">
                                            <img src="<?php echo renderThemeImage($sectiondata['overview']['back_image3']);?>"
                                                alt="Star Icon" class="zr-about-icon">
                                            <p class="zr-top-subheading mb-0 text-uppercase">
                                                <?php echo $sectiondata['overview']['title5']; ?></p>
                                        </div>
                                        <h2 class="zr-main-heading mb-3">
                                            <?php echo $sectiondata['overview']['subtitle']; ?></h2>
                                        <div class="zr-notesDivs">
                                            <?php if(count($pageContent['setting']['inclusions'])>0) { ?>
                                            <div class="zr-notesIncluded">
                                                <h3 class="green-head">
                                                    <?php echo $sectiondata['overview']['subtitle2']; ?></h3>
                                                <ul>
                                                    <?php foreach($pageContent['setting']['inclusions'] as $ivalue) { ?>
                                                    <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>"
                                                            alt=""><?php echo $ivalue ?></li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                            <?php } ?>
                                            <?php if(count($pageContent['setting']['exclusions'])>0) { ?>
                                            <div class="zr-notesNotIncluded">
                                                <h3 class="red-head">
                                                    <?php echo $sectiondata['overview']['subtitle3']; ?></h3>
                                                <ul class="zr-notInlcuded-listing">
                                                    <?php foreach($pageContent['setting']['exclusions'] as $evalue) { ?>
                                                    <li><img src="<?php echo renderThemeImage('notIncluded-icon.svg');?>"
                                                            alt=""><?php echo $evalue ?></li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                            <?php } ?>
                                        </div>
                                        <a href="<?php echo PDF_ITIN_URL . $pageContent['setting']['tourFriendlyUrl']; ?>"
                                            target="_blank"
                                            class="align-items-center btn zr-custom-btn text-white zr-custom-btn-hover hover-slide-right text-uppercase mt-4"><span
                                                class="zr-btn-text">Download Itinerary</span></a>
                                        <p class="btn-under-text">
                                            <?php echo $sectiondata['overview']['description5']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Transparency ends  -->
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed  zr-Accordiontabs" id="tabs-Accordion-4" type="button" data-bs-toggle="collapse"
                        data-bs-target="#tabs4Accordion" aria-expanded="false" aria-controls="tabs4Accordion">
                        FAQ
                    </button>
                </h2>
                <div id="tabs4Accordion" class="accordion-collapse collapse" data-bs-parent="#tabs-Accordion-4">
                    <div class="accordion-body">
                        <?php if(count($pageContent['setting']['schFaq']) > 0){ ?>
                        <!-- FAQ starts-->
                        <section class="zr-faq fade-in">
                            <div class="container">
                                <h2 class="zr-main-heading text-center mb-5"><?php echo $sectiondata['faq']['title']; ?>
                                </h2>
                                <div class="faq-inner">
                                    <div class="row">
                                        <div class="col-lg-8 col-md-7 col-sm-12 col-12">
                                            <?php foreach($pageContent['setting']['schFaq'] as $fkeyName=>$fschvalue) { ?>
                                            <div class="faq-block mb-4">
                                                <h3 class="zr-faq-head">
                                                    <?php
                                          if($fkeyName==1) { echo 'Tour Questions'; } else { echo 'Booking & Flight Questions'; }
                                          ?>
                                                </h3>
                                                <div class="accordion accordion-flush"
                                                    id="faqBlock<?php echo $fkeyName; ?>">
                                                    <?php foreach($fschvalue as $qkey=>$fvalue) {	?>
                                                    <div class="accordion-item">
                                                        <h4 class="accordion-header">
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#faq-collapse<?php echo $key;?>q<?php echo $qkey;?>"
                                                                aria-expanded="false"
                                                                aria-controls="faq-collapse<?php echo $key;?>q<?php echo $qkey;?>">
                                                                <i class="fa-solid fa-circle-check me-2"></i>
                                                                <?php echo $fvalue['FaqQuestion']?>
                                                            </button>
                                                        </h4>
                                                        <div id="faq-collapse<?php echo $key;?>q<?php echo $qkey;?>"
                                                            class="accordion-collapse collapse"
                                                            data-bs-parent="#faqBlock<?php echo $fkeyName;?>">
                                                            <div class="accordion-body">
                                                                <?php echo $fvalue['FaqContent']; ?></div>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <?php
                                    }
                                    ?>
                                        </div>
                                        <div class="col-lg-4 col-md-5 col-sm-12 col-12">
                                            <div class="zr-queryBlock">
                                                <div class="zr-qInner">
                                                    <img src="<?php echo renderThemeImage($sectiondata['faq']['side_icon']);?>"
                                                        alt="Icon of chat">
                                                    <h3 class="zr-inner-heading">
                                                        <?php echo $sectiondata['faq']['side_title']; ?></h3>
                                                    <p><?php echo $sectiondata['faq']['side_description']; ?></p>
                                                    <a href="<?php echo LINK_CONTACT_US; ?>"
                                                        class="btn zr-custom-btn zr-askQ-btn zr-custom-btn-hover hover-slide-right"><span
                                                            class="zr-btn-text"><?php echo $sectiondata['faq']['button_title']; ?></span></a>
                                                    <p class="mb-0">or</p>
                                                    <a href="<?php echo $footerdata['contact_us']['call_link']; ?>"
                                                        class="zr-callUs-link link--underline">
                                                        <span
                                                            class="d-inline-block"><?php echo $sectiondata['faq']['call_up_title']; ?></span><br>
                                                        <?php echo $footerdata['contact_us']['call_number']; ?>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- FAQ Ends-->
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Mobile version Tabs Accordion Ends -->



<!--  -->
<?php if (in_array('37', $pageContent['setting']['tour']['KeywordTags'])) { ?>
<section class="zr-trending fade-in zr-region-trending ">
    <div class="container">
        <h2 class="zr-main-heading text-center pb-3 pb-sm-4 mb-0">MULTI DAY TOURS</h2>
        <div class="row mx-0 g-3 zr-justify-content-center">
            <?php
            foreach ($pageContent['setting']['zrmultiDayTours'] as $skey => $svalue) {
         ?>
            <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0">
                <?php  
                  loadTourBox('tourBox', $skey, $svalue, $footerdata);    
               ?>
            </div>
            <?php
            }
         ?>
        </div>

    </div>
</section>

<section class=" zr-featured fade-in zr-cal-cstm" style="background-image:url('<?php echo renderThemeImage("featured-bg.webp"); ?>')">
   <!-- <div class="zr-featured-bg">
      <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo renderThemeImage("featured-bg.webp"); ?>" alt="TWO DAY TOURS">
   </div> -->
   <div class="container">
      <h2 class="zr-main-heading text-white text-center">TWO DAY TOURS</h2>
      
      <div class="tab-content" id="zr-featuredTabsContent">
         <div class="tab-pane fade show active" id="tab-01" role="tabpanel" aria-labelledby="tab-01-tab">
            <div class="row g-3 zr-justify-content-center">
            <?php
            foreach ($pageContent['setting']['zrtwoDayTours'] as $skey => $svalue) {
            ?>
               <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0">
                  <?php loadTourBox('tourBox', $skey, $svalue, $footerdata);?>
               </div>
            <?php
                
                }
            ?>
            </div>          
         </div>
      </div>
   </div>
</section>


<section class="zr-trending fade-in zr-region-trending zr-1d-cstm">
    <div class="container">
        <h2 class="zr-main-heading text-center pb-3 pb-sm-4 mb-0">ONE DAY TOURS</h2>
        <div class="row mx-0 g-3 zr-justify-content-center owl-carousel owl-theme zr-owl-carousel zr-trending-owl-carousel">
            <?php
            foreach ($pageContent['setting']['zroneDayTours'] as $skey => $svalue) {
            ?>
            <div class="item">
                <?php  
                  loadTourBox('tourBox', $skey, $svalue, $footerdata);    
               ?>
            </div>
            <?php
            }
         ?>
        </div>

    </div>
</section>

<?php
}
else{
     if ($pageContent['setting']['relatedTourszin']!=null && count($pageContent['setting']['relatedTourszin']) > 0) {
   ?>
<section class="zr-trending fade-in zr-region-trending ">
    <div class="container">
        <h2 class="zr-main-heading text-center pb-3 pb-sm-4 mb-0">TOURS YOU MAY ALSO LIKE</h2>
        <div class="row mx-0 g-3 zr-justify-content-center">
            <?php
            foreach ($pageContent['setting']['relatedTourszin'] as $skey => $svalue) {
         ?>
            <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0">
                <?php  
                  loadTourBox('tourBox', $skey, $svalue, $footerdata);    
               ?>
            </div>
            <?php
            }
         ?>
        </div>

    </div>
</section>
<?php
      }
    }
   ?>


<!-- Get In Touch Starts -->
<section class="zr-contact-local-travel zr-tourDetail-contact p-0 fade-in">
    <div class="container  ">
        <div class="zr-contact-local-content lazy-background"
            style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');"
            data-bg="<?php echo renderThemeImage($sectiondata['feature_trips']['back_image']); ?>">
            <div class="zr-contact-local-block">
                <div class="row">
                    <div class="col-lg-12 ">
                        <p class="zr-description text-uppercase m-0">
                            <?php echo $sectiondata['feature_trips']['title']; ?></p>
                        <h2><?php echo $sectiondata['feature_trips']['subtitle']; ?></h2>
                        <h3><?php echo $sectiondata['feature_trips']['description']; ?></h3>
                        <ul>
                            <?php foreach($sectiondata['feature_trips']['points'] as $fvalue) { ?>
                            <li><?php echo $fvalue['description']; ?></li>
                            <?php } ?>
                        </ul>
                        <button type="button" class="mb-3" data-bs-toggle="modal" data-bs-target="#getTouchPopup"><span
                                class="zr-btn-text mt-0">Get in touch <i
                                    class="fa-solid fa-arrow-right-long"></i></span></button>
                        <a href="<?php echo $footerdata['contact_us']['call_link']; ?>"
                            class="zr-callUs-link link--underline">
                            <span
                                class="d-inline-block"><?php echo $sectiondata['faq']['call_up_title']; ?></span><br><?php echo $footerdata['contact_us']['call_number']; ?>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Get In Touch ends -->


<!-- Planting CTA Starts-->
<section class="zr-planting fade-in">
    <div class="zr-planting-content">
    <div class="container">
            <div class="zr-planting-block">
                <div class="row zr-planting-row align-items-center">
                    <div class="col-lg-6 col-md-6">
                        <h2>Make this trip matter and reduce your carbon print.</h2>
                        <p>As a responsible tour operator, we believe in creating experiences that not only enrich your
                            life but also contribute to the well-being of our planet and its communities. That’s why we
                            will be planting one tree for every passenger that travels with us. </p>
                        <!-- <a class="" href="">Get In Touch <i class="fa-solid fa-arrow-right-long"></i></a> -->
                        <div class="zr-planting-btn">
                            <a class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right"
                                href="<?php echo WEBSITE_URL;?>sustainability"><span class="zr-btn-text">Learn more
                                </span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="zr-planting-img">
                            <img src="<?php echo renderThemeImage('planting-tree.webp'); ?>"
                                alt="A person standing in a serene forest surrounded by tall trees">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Planting CTA Ends-->




<div id="swiperpopup2" class="swiperpopup">
    <span id="swiperclosePopup2" class="swiperclose">&times;</span>
    <?php
      if($pageContent['setting']['tourID']){
      ?>
    <img id="swipermainImage2" src="<?php echo TOUR_MAP_URL.$pageContent['setting']['tourID']; ?>.jpg" alt="Main Image">
    <?php
      } else{
      ?>
    <img src="<?php echo renderThemeImage('gallery.jpg');?>" alt="">
    <?php
      }
      ?>
</div>

<?php loadThemePartial("modal-group"); ?>
</div>
<?php
   $footcontent = [
   'menuRegionList' => $pageContent['menuRegionList'],
   'setting' => $pageContent['setting'],
   ];
   loadThemePartial("footer-sec", $footcontent, $footerdata); ?>


<script>
window.onscroll = function() {
    destinationScrollFunctions();
};

var navBar = document.getElementById("mainTabs");
var sticky = $("#mainTabs").offset();
var zrTabsScrollSection = document.querySelector(".zrTabsScroll");
var stickyBar = document.querySelector(".js-zr-tabs");

function destinationScrollFunctions() {
    if ($(window).width() < 575) {
        return; // No sticky behavior for small screens
    }

    $("#mainTabs").css({
        "top": '',
        "z-index": '',
        "position": '',
        "width": ''
    });
    // var zrTabsScrollRect = zrTabsScrollSection.getBoundingClientRect();
    // var iszrTabsScrollVisible = zrTabsScrollRect.bottom >= 0;


    // if (window.pageYOffset >= (sticky.top - 145) && iszrTabsScrollVisible) {
    //     navBar.classList.add("sticky");
    // } else {
    //     navBar.classList.remove("sticky");
    // }

    // Check if the "zrTabsScroll" section is visible



}
</script>


<?php if (in_array('37', $pageContent['setting']['tour']['KeywordTags'])) { ?>
<script>
    $(document).ready(function () {
        // Trending Places
$('.zr-trending-owl-carousel').owlCarousel({
   loop: true,
   margin: 30,
   nav: true,
   autoplay: false,
   autoplayTimeout: 3000,
   autoplayHoverPause: false,
   dots: false,
   responsive: {
      0: {
         items: 1
      },
      600: {
         items: 2
      },
      992: {
         items: 3
      },
      1420: {
         items: 4
      }
   }
})
    });
</script>
<?php } ?>



<script>
// Feedback Quotes
$('.zr-feedback-owl-carousel').owlCarousel({
    loop: true,
    margin: 16,
    autoplay: true,
    autoplayTimeout: 3000,
    autoplayHoverPause: false,
    dots: false,
    nav: false,
    responsive: {
        0: {
            items: 1
        },
        1000: {
            items: 1
        }
    }
})
</script>

<script>
$(document).ready(function() {
    var $element = $('.zr-qInner');
    var stickyOffset = 155; // distance from top

    $(window).scroll(function() {
        if ($(window).scrollTop() > stickyOffset) {
            $element.css({
                'position': 'sticky',
                'top': stickyOffset + 'px',
                'z-index': '1' // Ensure it's above other elements
            });
        } else {
            $element.css({
                'position': 'static'
            });
        }
    });
});
</script>
<script>
var items = $(".timeline li"),
    timelineHeight = $(".timeline ul").height(),
    greyLine = $('.default-line'),
    lineToDraw = $('.draw-line');

if (lineToDraw.length) {
    $(window).on('scroll', function() {
        var redLineHeight = lineToDraw.height(),
            greyLineHeight = greyLine.height(),
            windowDistance = $(window).scrollTop(),
            windowHeight = $(window).height() / 2,
            timelineDistance = $(".timeline").offset().top;

        if (windowDistance >= timelineDistance - windowHeight) {
            line = windowDistance - timelineDistance + windowHeight;

            if (line <= greyLineHeight) {
                lineToDraw.css({
                    'height': line + 20 + 'px'
                });
            }
        }

        var bottom = lineToDraw.offset().top + lineToDraw.outerHeight(true);
        items.each(function(index) {
            var circlePosition = $(this).offset();

            if (bottom > circlePosition.top) {
                $(this).addClass('in-view');
            } else {
                $(this).removeClass('in-view');
            }
        });
    });
}
</script>
<script>
function gotodate() {
    if ($(window).width() < 575) {
        document.getElementById('tabs-Accordion-2').click();
        const target = document.getElementById('zr-tabsAccordion');
        const offset = -150; // Adjust this value to scroll slightly above the section

        const targetPosition = target.getBoundingClientRect().top + window.scrollY + offset;

        window.scrollTo({
            top: targetPosition,
            behavior: 'smooth' // Enables smooth scrolling
        });
    } else {
        document.getElementById('sectab2').click();
        const target = document.getElementById('DatesPrices');
        const offset = -150; // Adjust this value to scroll slightly above the section

        const targetPosition = target.getBoundingClientRect().top + window.scrollY + offset;

        window.scrollTo({
            top: targetPosition,
            behavior: 'smooth' // Enables smooth scrolling
        });
    }
}
if (document.getElementById('gotodate2')) {

    document.getElementById('gotodate2').addEventListener('click', function() {
        gotodate();
    });
}
if (document.getElementById('gotodate3')) {

    document.getElementById('gotodate3').addEventListener('click', function() {
        gotodate();
    });
}




document.getElementById('gotodate').addEventListener('click', () => {
    gotodate();
});
const zrTabs = () => {
    const tabs = document.querySelector(".js-zr-tabs");
    const tabsLinks = tabs.querySelectorAll(".zr-tabs__link");
    const slideRect = tabs.querySelector(".zr-tabs__slider-rect");
    const contents = document.querySelectorAll(".zr-content");

    tabs.addEventListener("click", (evt) => {
        if (!evt.target.classList.contains("zr-tabs__link")) {
            return;
        }
        evt.preventDefault();

        tabsLinks.forEach((item) => {
            item.classList.remove("zr-tabs__link_active");
        });

        contents.forEach((content) => {
            content.classList.remove("zr-content_active");
        });

        evt.target.classList.add("zr-tabs__link_active");

        const targetId = evt.target.dataset.target;
        document.getElementById(targetId).classList.add("zr-content_active");

        slideRect.style.transform = `translateX(${evt.target.dataset.transform}%)`;

        const target = document.getElementById(evt.target.dataset.target);
        const offset = -150; // Adjust this value to scroll slightly above the section

        const targetPosition = target.getBoundingClientRect().top + window.scrollY + offset;

        window.scrollTo({
            top: targetPosition,
            behavior: 'smooth' // Enables smooth scrolling
        });
    });
};

zrTabs();
</script>
<script>
const openPopupBtn = document.getElementById('swiperopenPopup');
const openPopupBtn2 = document.getElementById('mapDisplay');

const popup = document.getElementById('swiperpopup');
const popup2 = document.getElementById('swiperpopup2');
const closePopupBtn = document.getElementById('swiperclosePopup');
const closePopupBtn2 = document.getElementById('swiperclosePopup2');
const mainImage = document.getElementById('swipermainImage');
const mainImage2 = document.getElementById('swipermainImage2');
const thumbnails = document.querySelectorAll('#swiperthumbnailContainer img');
const galleryImages = document.querySelectorAll('.zr-masonryGallery img');
const galleryImage2 = document.getElementById('mapimg');

if (openPopupBtn) {
    openPopupBtn.addEventListener('click', () => {
        popup.classList.add('active');
        mainImage.src = thumbnails[0].src;
        mainImage.style.transform = "scale(0.8)";
        setTimeout(() => {
            mainImage.style.transform = "scale(1)";
        }, 300);
    });
}

if (openPopupBtn2) {
    openPopupBtn2.addEventListener('click', () => {
        popup2.classList.add('active');
        mainImage2.style.transform = "scale(0.8)";
        setTimeout(() => {
            mainImage2.style.transform = "scale(1)";
        }, 300);
    });
}
if (closePopupBtn) {
    closePopupBtn.addEventListener('click', () => {
        popup.classList.remove('active');
    });
}
if (closePopupBtn2) {
    closePopupBtn2.addEventListener('click', () => {
        popup2.classList.remove('active');
    });
}
thumbnails.forEach(thumb => {
    thumb.addEventListener('click', () => {
        mainImage.src = thumb.src;
        mainImage.style.transform = "scale(1.2)";
        setTimeout(() => mainImage.style.transform = "scale(1)", 300);
    });
});
galleryImages.forEach(img => {
    img.addEventListener('click', () => {
        mainImage.src = img.src;
        popup.classList.add('active');
    });
});

galleryImage2.addEventListener('click', () => {
    mainImage2.src = galleryImage2.src;
    popup2.classList.add('active');
});
function downloadPDF() {
    const link = document.createElement('a');
    link.href = 'pdf/CED Education Tour Day Trip.pdf';
    link.download = 'CED Education Tour Day Trip.pdf'; 
    document.body.appendChild(link); 
    link.click();
    document.body.removeChild(link); 
  }
</script>

<?php loadThemePartial("footer-last", '', ''); ?>