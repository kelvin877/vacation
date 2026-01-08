<?php 
$breadCrumbnew				=	array();
usort($tour['Regions']);
usort($tour['Destinations']);
usort($tour['Places']);

$breadCrumbnew[]			=	'<li class="breadcrumb-item"><a href="'.WEBSITE_URL.'" title="Home">Home</a></li>';
if(count($tour['Regions'])>0)	{
    $breadCrumbInsertPathnew	=	$tour['Regions'][array_key_first($tour['Regions'])];
    $breadCrumbnew[]			=	'<li class="breadcrumb-item"><a href="'.REGION_URL.$breadCrumbInsertPathnew['RegionFriendlyUrl'].'" title="'.$breadCrumbInsertPathnew['RegionName'].'">'.$breadCrumbInsertPathnew['RegionName'].'</a></li>';
}
if(count($tour['Destinations'])>0)	{
    $breadCrumbInsertPathnew	=	$tour['Destinations'][array_key_first($tour['Destinations'])];
    $breadCrumbnew[]			=	'<li class="breadcrumb-item"><a href="'.DESTINATION_URL.$breadCrumbInsertPathnew['DestinationFriendlyUrl'].'" title="'.$breadCrumbInsertPathnew['DestinationName'].'">'.$breadCrumbInsertPathnew['DestinationName'].'</a></li>';
}
$breadCrumbnew[]			=	'<li class="breadcrumb-item active" aria-current="page">'.$tourName.'</li>';
$breadCrumbnew	=	implode('&nbsp; &nbsp;',$breadCrumbnew);


$zrcheck = false;
if (!empty($datePrices)) {
    foreach ($datePrices as $dkey => $dvalue) {
        $dvalue = $dvalue[$departureCountry];
        
        if ($priceType == 1) {
            $startDate = date('D, d M Y', strtotime($dkey));
            $departure = new DateTime($startDate);
            $today = new DateTime();
            $daysOut = $today->diff($departure)->format("%r%a");
            $sixtyDaysOut = $daysOut <= 60;
            $aug19 =   new DateTime('2024-08-19');
            // Skip if booking online is unavailable or sold out
            if (
                $BookingOnlineAvailable == "N" || 
                ($BookingOnlineAvailable == "Y" && $dvalue['Availability'] == 'Sold Out')
            ) {
                continue;
            }

            // Check booking exceptions
            if (
                !DISABLE_BOOKING && 
                (!$sixtyDaysOut || 
                (in_array($tourID, $sixtyDaysOutException) && $today->diff($aug19)->format("%r%a") >= 0))
            ) {
                $zrcheck = true;
                break; // No need to continue, button logic determined
            }
        }
    }
}


    $setting['zrcheck'] = $zrcheck;
    $setting['metaTitle'] = $metaTitles[$pageName];
    $setting['metaDescription'] = $metaDescriptions[$pageName];
    $setting['metaKeyword'] = $metaKeywords[$pageName];
    $setting['carousel'] = true;

    $setting['tourBackground'] = $tourBackground;
    $setting['sixtyDaysOutException'] = $sixtyDaysOutException;
    $setting['tour'] = $tour;
    $setting['ogImage'] = $ogImage;
    $setting['tourID'] = $tourID;
    $setting['tourName'] = $tourName;
    $setting['tourTypeID'] = $tourTypeID;
    $setting['tourMetaDescription'] = $tourMetaDescription;
    $setting['tourDescription'] = $tourDescription;
    $setting['SeoH1Title'] = $SeoH1Title;
    $setting['tourFriendlyUrl'] = $tourFriendlyUrl;
    $setting['tourDuration'] = $tourDuration;
    $setting['tourTypeName'] = $tourTypeName;
    $setting['highlights'] = $highlights;
    $setting['months'] = $months;
    $setting['tourBannerImgAlt'] = $tourBannerImgAlt;
    $setting['removedPricingText'] = $removedPricingText;
    $setting['tourTypeBodyClass'] = $tourTypeBodyClass;
    $setting['deposit'] = $deposit;
    $setting['pricingFootnote'] = $pricingFootnote;
    $setting['depositFootnote'] = $depositFootnote;
    $setting['googleMap'] = $googleMap;
    $setting['inclusions'] = $inclusions;
    $setting['exclusions'] = $exclusions;
    $setting['itinerary'] = $itinerary;
    $setting['faqs'] = $faqs;
    $setting['hotels'] = $hotels;
    $setting['startPlace'] = $startPlace;
    $setting['endPlace'] = $endPlace; 
    $setting['hotels'] = $hotels;
    $setting['searchQueries'] = $searchQueries;
    $setting['multiDayTourList'] = $multiDayTourList;
    $setting['twoDayTourList'] = $twoDayTourList;
    $setting['oneDayTourList'] = $oneDayTourList;
    $setting['multiDayTours'] = $multiDayTours;
    $setting['twoDayTours'] = $twoDayTours;
    $setting['oneDayTours'] = $oneDayTours;
    
    $setting['zrmultiDayTours'] = $zrmultiDayTours;
    $setting['zrtwoDayTours'] = $zrtwoDayTours;
    $setting['zroneDayTours'] = $zroneDayTours;
    
    $setting['relatedTours'] = $relatedTours;
    $setting['relatedTourszin'] = $relatedTourszin;
    $setting['breadCrumb'] = $breadCrumbnew;
    $setting['places'] = $places;
    $setting['priceType'] = $priceType;
    $setting['datePrices'] = $datePrices;
    $setting['startingFrom'] = $startingFrom;
    $setting['currencyCode'] = $currencyCode;
    $setting['departureCountry'] = $departureCountry;
    $setting['currencySymbol'] = $currencySymbol;
    $setting['currencyName'] = $currencyName;
    $setting['discount'] = $discount;
    $setting['discountedStartingFrom'] = $discountedStartingFrom;
    $setting['schFaq'] = $schFaq;
    $setting['similarTours'] = $similarTours;
    $setting['gallery'] = $gallery;
    $setting['featuredActivities'] = $featuredActivities;
    $setting['BookingOnlineAvailable'] = $BookingOnlineAvailable;


    $testimonials	    =	$object->getTestimonials();
    
    $faq    =   $object->getFAQ(1);
?>