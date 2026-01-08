<?php 
$notFound	=	false;	
$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/hotel/thumbnail/';

$sixtyDaysOutException	=	array('3DQW', '2DMT', '2DQD');

if(isset($_GET['q'])) {
    
    if($_GET['q'] == '7-day-canadian-rockies-circle-rail-enthusiast'){
 
    header('Location:'.DOMAIN_NAME.'/trip/7-day-canadian-rockies-circle-rail-enthusiast-on-luxury-rail-and-via-rail');
}
    
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-1');
    
	$tour	=	$object->getTour($_GET['q'], $_SESSION['DepartureCountry']);
	
	if(isset($_GET['testing'])){
		print_r($tour);
	}
	
	if(isset($_GET['checkprice'])){
		echo 'testing'.$_SESSION['DepartureCountry'];
	}
	
	
	if(count($tour)==0 || empty($tour['TourTypeName'])) {
		$notFound	=	true;	
		Redirect_404();

	} else {
		if(file_exists(TOUR_IMAGE_PATH."banner/".$tour['TourID'].".jpg") || file_exists(TOUR_IMAGE_PATH."thumbnail/".$tour['TourID'].".jpg")) {
			if(file_exists(TOUR_IMAGE_PATH."banner/".$tour['TourID'].".jpg")) {
				// $tourBackground		=	"url(".TOUR_IMAGE_URL."banner/".$tour['TourID'].".jpg) no-repeat center bottom; background-size:cover;";
				$tourBackground		=	TOUR_IMAGE_URL."banner/".$tour['TourID'].".jpg";
				$ogImage	=	TOUR_IMAGE_URL."thumbnail/".$tour['TourID'].".jpg";	
			} else {
				$ogImage	=	$tourBackground	=	"url(".TOUR_IMAGE_URL."thumbnail/".$tour['TourID'].".jpg) no-repeat center bottom; background-size:cover;";	
			}
		} else {
			$ogImage	=	$tourBackground	=	IMAGE_URL."tourBannerplaceholder.jpg";	
		}

		$tourID					=	$tour['TourID'];
		$tourName				=	$tour['TourName'];
		$tourTypeID				=	$tour['TourTypeID'];
		$tourMetaDescription	=	(empty($tour['TourMetaDescription']))?$tour['TourMetaDescription']:$tour['TourDescription'];
		$tourDescription		=	$tour['TourDescription'];
		$SeoH1Title				=	(!empty($tour['SeoH1Title']))?$tour['SeoH1Title']:'TRIP DESCRIPTION';
		$tourFriendlyUrl		=	$tour['TourFriendlyUrl'];
		$tourDuration			=	$tour['Duration'];
		$tourTypeName			=	$tour['TourTypeName'];
		$highlights				=	$tour['Highlights'];
		$months					=	$tour['Months'];
		$tourBannerImgAlt		=	$tour['TourBannerImgAlt'];
		$removedPricingText		=	$tour['RemovedPricingText'];

        switch ($tourTypeID) {
            case 1:
                $tourTypeBodyClass  =   "tour-style__classic";
                break;
            case 2:
                $tourTypeBodyClass  =   "tour-style__distinction";
                break;
            case 3:
                $tourTypeBodyClass  =   "tour-style__independent";
                break;
            default:
                $tourTypeBodyClass  =   NULL;
                break;
        }
		
	    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-2');
		
		$object->setHotTour(array('TourID'=>$tourID));
		
		$start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-3');

		if($defaultDeposit['OverrideEscorted']=='Y') {
			$deposit						=	SALE_DEPOSIT;
			$originalDeposit				=	(!empty($tour['Deposit']))?$tour['Deposit']:DEPOSIT;
		} else {
			$deposit						=	(!empty($tour['Deposit']))?$tour['Deposit']:DEPOSIT;
		}
		
		$pricingFootnote		=	$tour['PricingFootnote'];
		
		if($defaultDeposit['OverrideCustom']=='Y') {
			$customPricingFootenote	=	"<strong class='txtRed' style='font-size:1.3em'>".$defaultDeposit['CustomAddonPricenote']."</strong>";
			if(!empty($pricingFootnote)) {
				$pricingFootnote.="<br /><span style='margin-top:10px; display:block'; >".$customPricingFootenote."</span>";
			} else {
				$pricingFootnote=$customPricingFootenote;
			}
		}
		$depositFootnote		=	$tour['DepositFootnote'];
		$googleMap				=	$tour['GoogleMap'];
		
		$inclusions				=	$tour['Inclusions'];
		$exclusions				=	$tour['Exclusions'];
		$itinerary				=	$tour['Itinerary'];
		$faqs					=	$tour['Faqs'];
		$hotels					=	$tour['Hotels'];
		
		$BookingOnlineAvailable	=	$tour['BookingOnlineAvailable'];
		
		$start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-4');
		
		ksort($itinerary);
		ksort($inclusions, 1); //sort inclusion and exclusions based on the order in backend
		ksort($exclusions, 1);

		$startPlace	=	$tour['StartLoc'];
		$endPlace	=	$tour['EndLoc'];
		
		
		if(count($hotels)==0) {
			if(count($tour['Places'])>0)	{
				$davalue	=	array();
				foreach($tour['Places'] as $dtvalue) {
					$davalue[]	=	$dtvalue['PlaceFriendlyUrl'];
				}
				$hotels	=	$object->getHotelBasedOnPlace($davalue);
			}
		}
		if(isset($tour['Regions']) && is_array($tour['Regions']) && count($tour['Regions']) > 0 ){
		    $regionID = array_key_first($tour['Regions']);
    		$firstRegion = reset($tour['Regions']);
    		$searchArray['region']	= $firstRegion['RegionName'];
		}
		$relatedTourszin =  null;

    		

		$searchQueries	=	array('destinations', $tour['Destinations']);
        if (in_array('37', $tour['KeywordTags'])) {
            $multiDayTourList   =   array("'12BS'", "'7DRM'", "'4DBJ'", "'3DCS'");
            $twoDayTourList     =   array("'2DBL'", "'2DDH'", "'2DHE'", "'2DSA'");
            $oneDayTourList     =   array("'1DCB'", "'1DCM'", "'1DCS'", "'1DCW'", "'1DHP'", "'1DZB'", "'1DBL'");

            $multiDayTours  =   $object->getPopularTripsKeywordLocations(null, $_SESSION['DepartureCountry'], 89, false, $multiDayTourList);
            $twoDayTours    =   $object->getPopularTripsKeywordLocations(null, $_SESSION['DepartureCountry'], 89, false, $twoDayTourList);
            $oneDayTours    =   $object->getPopularTripsKeywordLocations(null, $_SESSION['DepartureCountry'], 89, false, $oneDayTourList, true);

            $zrmultiDayTours  =   $objectZin->getPopularTripsKeywordLocationsNew(null, $_SESSION['DepartureCountry'], 89, false, $multiDayTourList);
            $zrtwoDayTours    =   $objectZin->getPopularTripsKeywordLocationsNew(null, $_SESSION['DepartureCountry'], 89, false, $twoDayTourList);
            $zroneDayTours    =   $objectZin->getPopularTripsKeywordLocationsNew(null, $_SESSION['DepartureCountry'], 89, false, $oneDayTourList, true);

			if(isset($tour['Regions']) && is_array($tour['Regions']) && count($tour['Regions']) > 0 ){
                $relatedTourszin	=	$objectZin->getPopularTripsNew($searchArray, '', $regionID, $language, 8)	;
        	}
        }
		else if (in_array('39', $tour['KeywordTags'])) {
			$relatedTours   =   $object->getPopularTripsKeywordLocations(array('Keyword' => 39, 'TourType' => 4), $_SESSION['DepartureCountry'], 92, false);
			if(isset($tour['Regions']) && is_array($tour['Regions']) && count($tour['Regions']) > 0 ){
                $relatedTourszin	=	$objectZin->getPopularTripsNew($searchArray, '', $regionID, $language, 8);
        	}
        } else {
		    $relatedTours	=	$object->getPopularTrips($searchQueries, $_SESSION['DepartureCountry'], array_keys($tour['Destinations']));
			
			//Zinreet Releated Tours function call 
			if(isset($tour['Regions']) && is_array($tour['Regions']) && count($tour['Regions']) > 0 ){
                $relatedTourszin	=	$objectZin->getPopularTripsNew($searchArray, '', $regionID, $language, 8);
        	}
        }
		
		$start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-5');
		
		// BreadCrumbs
		$breadCrumb				=	array();
		usort($tour['Regions']);
		usort($tour['Destinations']);
		usort($tour['Places']);
		
		$breadCrumb[]			=	'<a href="'.WEBSITE_URL.'" title="Home">Home</a>';
		if(count($tour['Regions'])>0)	{
			$breadCrumbInsertPath	=	$tour['Regions'][array_key_first($tour['Regions'])];
			$breadCrumb[]			=	'<a href="'.REGION_URL.$breadCrumbInsertPath['RegionFriendlyUrl'].'" title="'.$breadCrumbInsertPath['RegionName'].'">'.$breadCrumbInsertPath['RegionName'].'</a>';
		}
		if(count($tour['Destinations'])>0)	{
			$breadCrumbInsertPath	=	$tour['Destinations'][array_key_first($tour['Destinations'])];
			$breadCrumb[]			=	'<a href="'.DESTINATION_URL.$breadCrumbInsertPath['DestinationFriendlyUrl'].'" title="'.$breadCrumbInsertPath['DestinationName'].'">'.$breadCrumbInsertPath['DestinationName'].'</a>';
		}
		$breadCrumb[]			=	$tourName;
		$breadCrumb	=	implode('&nbsp; &gt; &nbsp;',$breadCrumb);
		
		$placesTravelled	=	array_column($tour['Places'],'PlaceName');
		if(!empty($startPlace)) array_unshift($placesTravelled, $startPlace);
		if(!empty($endPlace)) array_push($placesTravelled, $endPlace);
		$placesTravelled	=	array_unique($placesTravelled);
		sort($placesTravelled);

		// Temporarily replace spaces in multi-word places with underscores
		$tempPlaces = array_map(function($place) {
			return str_replace(" ", "_", $place);
		}, $placesTravelled);

		// Create a comma-separated string and limit words
		$limitedPlaces = limit_words(implode(", ", $tempPlaces), 6);

		// Restore spaces in multi-word places
		$places = str_replace("_", " ", $limitedPlaces);

		// Remove any trailing comma and space **after truncation**
		$places = preg_replace('/,?\s*\.\.\.$/', '...', $places);

	    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-6');
		
		$priceType		=	($tourTypeID==3 || $tourTypeID==5 || $tourTypeID==6)?2:1;
		$datePrices		=	$object->getDatePrices($tourID, $_SESSION['DepartureCountry'], $priceType);
        // if (isset($_GET['admin'])) debug($datePrices);
		if (!empty($_GET['TestCountry'])) {
			$datePrices		=	$object->getDatePrices($tourID, $_GET['TestCountry'], $priceType);
			/*if($tourID=='MMNF') {
				print_r($datePrices);
				exit();
			} */
		}
		
		$startingFrom	=	array();
		$currencyCode	=	'';
		foreach($datePrices as $dvalue) {
			$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
			$departureCountry	=	min(array_column($dvalue,'DepartureCountry'));
			$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
			$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
			$currencyName		=	min(array_column($dvalue,'CurrencyName'));
			$discount[]			=	min(array_column($dvalue,'Discount'));
		}
		//Get the lowest discounted price
		for($idx = 0; $idx < count($discount); $idx++){
			$discountedStartingFrom[] = $startingFrom[$idx] - $discount[$idx];
		}

		$startingFrom	=	number_format(min($startingFrom));
		$discountedStartingFrom  = number_format(min($discountedStartingFrom)); //discounted starting from variable - if no discount, display the original price

		$testimonials	=	$object->getTestimonials($tourID);
		
		if($tourTypeID==3) {
			$schFaq			=	$object->getFAQ(2);
			$schFaq			=	$schFaq[2];
		} else {
			$schFaq			=	$object->getFAQ(1);
			$schFaq			=	$schFaq[1];
		}
		
		
		$similarTours	=	$object->similarTours($tour['Destinations'], $_SESSION['DepartureCountry'], $tourTypeID, $tourID);
		$gallery	=	$object->getGallery(array("tour"=>$tourID));
		// print_r($gallery);

		//Featured Activities 
		$featuredActivities = $object->getFeaturedActivities($tourID);
		
		$start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-7');

		if(isset($_GET['admintest'])) print_r($tour);
	}
} else {
	$notFound	=	true;	
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content


// loads template
if(!$notFound && !empty($tour['TourMetaTitle'])){
	$metaTitles[$pageName]			= $tour['TourMetaTitle'];
}else if(!$notFound && empty($tour['TourMetaTitle'])){
	$metaTitles[$pageName]			= $tour['TourName'];
}else{
	$metaTitles[$pageName]			= 'No Tour Found';
}

$metaDescriptions[$pageName]	= (empty($tour['TourMetaDescription']))?$tourMetaDescription: $tour['TourMetaDescription'];
$metaKeywords[$pageName]		= NULL;

if(!empty($tour['TourMetaKeywords'])){
	$metaKeywords[$pageName] = $tour['TourMetaKeywords'];
}

$start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-8');

//  require_once(TEMPLATE_PATH . 'home.php');

//Zinreet - Load page from theme folder instead of templates folder
//if file exists in theme folder, load it, otherwise load from templates folder 
// defines file for contents

	$controllerFile = CONTROLLER_PATH . $pageName . '.php';
	if(file_exists($controllerFile)) {
		require_once($controllerFile);
	}
	
	// search functionality
$searchedTour	=	array();

$start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-8.1');

// if(isset($_COOKIE['searchedTour']) && !empty($_COOKIE['searchedTour'])){
//     $st =   unserialize($_COOKIE['searchedTour']);
//     if(is_array($st) && count($st) > 0){
//         $st = array_reverse($st);
//         foreach($st as $svalue){
//             $searchParam = array();
//             $searchParam['search'] = $svalue;
//             $searchParam['TourID'] = true;
//             $currentTour = $object->searchTours($searchParam, $_SESSION['DepartureCountry']);
            


//             if(isset($currentTour) && count($currentTour)==1){
//                 $searchedTour[] = [
//                     'searchTerm' => $svalue,
//                     'TourFriendlyUrl' => $currentTour[$svalue]['TourFriendlyUrl']
//                 ];
//             }
//         }
//     }
// }

$start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-8.2');

// die("Andersonvacation.com is under maintenance at the moment. Please check back later..");	
	$pageContent=[
		'menuRegionList' => $menuRegionList, // Global Defined
		'hotKeywords' => $hotKeywords,
		'sh' => $_COOKIE['sh'],
		'searchedTour' => $searchedTour,
		'testimonials' => $testimonials,
		'faq' => $faq,
		'setting' => $setting,
	];

    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-9');
	
	loadThemePage($pageName, $pageContent);
	
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/tour.php Checkpoint-10');
?>