<?php 
$destinationsByRegion   =   $object->getDestinationsByRegion();
$tourTypes              =   $object->getTourTypes();

if(file_exists(PAGE_IMAGE_PATH.$pageName.".jpg")) {
	$pageBackground	=	"url(".PAGE_IMAGE_URL.$pageName.".jpg) no-repeat center; background-size:cover;";
	if(isset($_GET['preview'])) {
		$pageBackground	=	"url(".PAGE_IMAGE_URL.$pageName."2.jpg) no-repeat top center; background-size:cover;";
	}
} else {
	$pageBackground	=	"url(".PAGE_IMAGE_URL."404_page.jpg) no-repeat center; background-size:cover;";	
}

$subCatDescription	=	array(
	'Experienced Local Guides'	=>	array(
									'icon'	=>		'seasonedGuidesSmall',
									'description'	=>	'Get a deeper understanding with storytelling tailored to your interests.',
								),
	'Space To Breathe'	=>	array(
									'icon'	=>		'moreSpaceSmall',
									'description'	=>	'We never max out buses even if we use the same size bus as the competition',
								),
	'All Inclusive'		=>	array(
									'icon'	=>		'allInclusiveSmall',
									'description'	=>	'No hidden expenses along the way. Competitors offer activities as an extra - we don\'t.',
								),
);

//unset searchResults when destination or region clicked
if((isset($_GET['searchResults'])) && ((isset($_GET['destination']) && $_GET['destination'] !== 'Destination') || (isset($_GET['region']) && $_GET['region'] !== 'Region'))){
	unset($_GET['searchResults']);
}
//unset province when destination is clicked
if((isset($_GET['province'])) && ((isset($_GET['destination']) && $_GET['destination'] !== 'Destination') || (isset($_GET['region']) && $_GET['region'] !== 'Region'))){
	unset($_GET['province']);
}
// Redirect user to landing page if search queries match with existing landing page terms
// Requested by Andrew on 2021-09-08 - Kieffer
if (isset($_GET['searchResults']) && !empty($_GET['searchResults'])) {
	$searchResult	=	trim(strtolower($_GET['searchResults']));

	// Zinreet Get The Tour by its TOURID == START
	$stour = $objectZin->getTourByID($searchResult, '');
	if ($stour['TourFriendlyUrl']){
		header('location: trip/' . $stour['TourFriendlyUrl']);
	}
// Zinreet Get The Tour by its TOURID == END

	// Get list of "regions" landing pages
	$regions	=	$object->getRegion();
	$regionList	=	array();
	foreach ($regions as $region) {
		if (!empty($region['RegionSecondaryName'])) {
			$regionList[$region['RegionFriendlyUrl']]	=	array(
				strtolower($region['RegionName']),
				strtolower($region['RegionSecondaryName'])
			);
		}
		else {
			$regionList[$region['RegionFriendlyUrl']]	=	strtolower($region['RegionName']);
		}
	}
	foreach ($regionList as $key => $value) {
		if ((is_array($value) && in_array($searchResult, $value)) || $searchResult == $value) {
			$object->setHotSearchKeyword(array('sk'=>str_replace('+',' ',str_replace('-',' ',$key))));
			header('location: region/' . $key);
			
            exit();
		}
	}
	// Get list of "destinations" landing pages
	$destinations		=	$object->getDestination();
	$destinationList	=	array();
	foreach ($destinations as $destination) {
		if (!empty($destination['DestinationSecondaryName'])) {
			$destinationList[$destination['DestinationFriendlyUrl']]	=	array(
				strtolower($destination['DestinationName']),
				strtolower($destination['DestinationSecondaryName'])
			);
		}
		else {
			$destinationList[$destination['DestinationFriendlyUrl']]	=	strtolower($destination['DestinationName']);
		}
	}
	foreach ($destinationList as $key => $value) {
		if ((is_array($value) && in_array($searchResult, $value)) || $searchResult == $value) {
			$object->setHotSearchKeyword(array('sk'=>str_replace('+',' ',str_replace('-',' ',$key))));
			header('location: destination/' . $key);
			
            exit();
		}
	}
	// Get list of "provinces" landing pages
	$provinces		=	$object->getProvince();
	$provinceList	=	array();
	foreach ($provinces as $province) {
		if (!empty($province['ProvinceSecondaryName'])) {
			$provinceList[$province['ProvinceFriendlyUrl']]	=	array(
				strtolower($province['ProvinceName']),
				strtolower($province['ProvinceSecondaryName'])
			);
		}
		else {
			$provinceList[$province['ProvinceFriendlyUrl']]	=	strtolower($province['ProvinceName']);
		}
	}
	foreach ($provinceList as $key => $value) {
		if ((is_array($value) && in_array($searchResult, $value)) || $searchResult == $value) {
			$object->setHotSearchKeyword(array('sk'=>str_replace('+',' ',str_replace('-',' ',$key))));
			header('location: province/' . $key);
			
            exit();
		}
	}
	// Get list of "places" landing pages
	$places		=	$object->getPlace();
	$placeList	=	array();
	foreach ($places as $place) {
		$placeList[$place['PlaceFriendlyUrl']]	=	strtolower($place['PlaceName']);
	}
	foreach ($placeList as $key => $value) {
		if ($searchResult == $value) {
			$object->setHotSearchKeyword(array('sk'=>str_replace('+',' ',str_replace('-',' ',$key))));
			header('location: place/' . $key);
			
            exit();
		}
	}
	// Get list of "keywords"
	$keywords	=	$object->getKeywords();
	foreach ($keywords as $keyword) {
		if ($searchResult == $keyword) {
			header('location: search&waysToTravel=' . $keyword);
			
            exit();
		}
	}


	
	// Get list of "custom keywords locations"
	$keywordsLocations	=	$object->getKeywordsLocations(array('HideFromSearch'=>'N'));
	foreach ($keywordsLocations as $key => $value) {
		if ($searchResult == $value) {
			header('location: ' . $key);
			
            exit();
		}
		// Separate search terms into array of words
		$searchTerms	=	explode(" ", $searchResult);
		$keywordTerms	=	explode(" ", $value);
		// Remove some unnecessary words
		if (($keyFound = array_search('tours', $keywordTerms)) !== false) {
			unset($keywordTerms[$keyFound]);
		}
		if (($keyFound = array_search('of', $keywordTerms)) !== false) {
			unset($keywordTerms[$keyFound]);
		}
		if (($keyFound = array_search('for', $keywordTerms)) !== false) {
			unset($keywordTerms[$keyFound]);
		}
		if (($keyFound = array_search('in', $keywordTerms)) !== false) {
			unset($keywordTerms[$keyFound]);
		}
		if (($keyFound = array_search('and', $keywordTerms)) !== false) {
			unset($keywordTerms[$keyFound]);
		}

		sort($searchTerms);
		sort($keywordTerms);
		if ($searchTerms == $keywordTerms) {
			header('location: ' . $key);
            exit();
		}
	}
}

if( (isset($_GET['destination'])) ||
	(isset($_GET['region'])) ||
	(isset($_GET['waysToTravel'])) ||
	(isset($_GET['searchResults'])) ||
	(isset($_GET['tripStyle'])) ||
	(isset($_GET['availability'])) ||
	(isset($_GET['province'])) ||
	(isset($_GET['place'])) ||
	(isset($_GET['keywordsLocations']))) {
	$searchArray					=	array();
	
	$titleArray		=	array();
	
	//Destination
	if(isset($_GET['destination']) && $_GET['destination']!='Destination') {
		$searchArray['destination']	=	$_GET['destination'];
		$titleArray[]		=	$_GET['destination'];
	}

	//Province
	if(isset($_GET['province'])){
		$searchArray['province']	=	$_GET['province'];
		$titleArray[]	=	$_GET['province'];
	}

	//Region
	if(isset($_GET['region']) && $_GET['region']!='Region') {
		$searchArray['region']	=	$_GET['region'];
		if(count($titleArray)==0 && !empty($_GET['region'])) {
			$titleArray[]		=	$_GET['region'];
		}
	}

	//Place
	if(isset($_GET['place'])){
		//Get placename
		$searchArray['place']		=	$_GET['place'];
		if(count($titleArray) == 0 && !empty($_GET['place'])) {
			$titleArray[]	=	$_GET['place'];
		}
	}

	//KeywordsLocations
	if(isset($_GET['keywordsLocations'])){
		$searchArray['keywordsLocations']		=	$_GET['keywordsLocations'];
		if(count($titleArray) == 0 && !empty($_GET['keywordsLocations'])){
			$titleArray[]	=	$_GET['keywordsLocations'];
		}
	}

	//Destination & Province
	if(isset($_GET['destination']) && $_GET['destination']!='Destination' && isset($_GET['region']) && $_GET['region']!='Region') {
		$titleArray		=	array();
	}
	
	//Way to travel
	if(isset($_GET['waysToTravel']) && $_GET['waysToTravel']!='Ways to Travel') {
		$searchArray['waysToTravel']	=	$_GET['waysToTravel'];
		if(!empty($_GET['waysToTravel'])) {
			$titleArray[]		=	$_GET['waysToTravel'];
		}
	}

	//Availability
	if(isset($_GET['availability']) && $_GET['availability']!=='Availability') { //if availability is set
		if($_GET['availability']!=='All Year Round') {
			$searchArray['availability']	=	$_GET['availability'];
		}
		if(count($titleArray)>0 && !empty($_GET['availability'])) {
			$titleArray[]		=	$_GET['availability'];
		}
		if(count($titleArray)==0) {
			$titleArray[]		=	$_GET['availability'];
		}
	}

	if(isset($_GET['searchResults'])) {
		$searchArray['search']	=	trim($_GET['searchResults']);
		if(!empty($_GET['searchResults'])) {
			$titleArray		=	array();
			$titleArray[]	=	"Search Results for '<strong>".trim($_GET['searchResults'])."</strong>'";
		}
	}
	
	//Trip style
	if(isset($_GET['tripStyle']) && !empty($_GET['tripStyle']) && $_GET['tripStyle']!='Types of Travel') {
		$searchArray['tripStyle']	=	$_GET['tripStyle'];
		if(!empty($_GET['tripStyle'])) {
			$titleArray		=	array();

			$tempTripStyle = explode(',', $_GET['tripStyle']);
			$searchArray['tripStyle']	=	$tempTripStyle;
			if($_GET['tripStyle']=='Bubble escorted') {
				$titleArray[]		=	'Escorted Bubble';
			} else if($_GET['tripStyle']=='Bubble custom') {
				$titleArray[]		=	'Self-drive / Independent Bubble';
			} else {
				$titleArray[]		=	implode(', ',$searchArray['tripStyle']);
			}
			
		}
	}

	//Check availability or ways to travel in a given search result
	if(isset($_GET['searchResults']) 
		&& ((isset($_GET['availability']) && $_GET['availability']!=='Availability') 
		|| (isset($_GET['waysToTravel']) && $_GET['waysToTravel']!='Ways to Travel'))){
			$titleArray		=	array();
			$titleArray		=	array();
			$titleArray[]	=	trim($_GET['searchResults']);
			if(isset($_GET['waysToTravel'])) $titleArray[] = $_GET['waysToTravel'];
			if(isset($_GET['availability'])) $titleArray[] = $_GET['availability'];
	}
	
	if(isset($_GET['province'])){
		$searchedTours	= 	$object->searchToursForProvince($searchArray, $_SESSION['DepartureCountry'], true);
	}else if(isset($_GET['keywordsLocations'])){

		//Get ID
		$keywordPages = $object->searchKeywordPages(array('KeywordsLocationsFriendlyUrl' => $_GET['keywordsLocations']));
		$keywordID  =   array_key_first($keywordPages); //Current Keyword
		$keyword    =   $keywordPages[$keywordID]; 

		$searchQueries  =  array(
			"Region"         => (!empty($keyword['RegionIDs']))? $keyword['RegionIDs'] : "",
			"Destination"    => (!empty($keyword['DestinationIDs']))? $keyword['DestinationIDs'] : "",
			"Province"       => (!empty($keyword['ProvinceIDs']))? $keyword['ProvinceIDs'] : "",
			"Place"          => (!empty($keyword['PlaceIDs']))? $keyword['PlaceIDs'] : "",
			"Keyword"        => (!empty($keyword['KeywordIDs']))? $keyword['KeywordIDs'] : ""
		);

		$searchedTours       =   $object->searchToursForKeyword($searchQueries, $_SESSION['DepartureCountry'], $keywordID);
		
	}else{
		$searchedTours	=	$object->searchTours($searchArray, $_SESSION['DepartureCountry'], true);
	}

	if(count($searchedTours) > 0){
			if($searchResult){
				$searchHistoryCookie = unserialize($_COOKIE['sh']);
				$sh =   (is_array($searchHistoryCookie))? $searchHistoryCookie : array();
				if(in_array($searchResult, $sh) == false){
					if(count($sh) > 6){ //if search history goes over 6 remove the old one
						array_shift($sh);
					};
					$sh[]   =   $searchResult;
					setcookie('sh', serialize($sh), time() + 3600 * 24 * 365, '/');
				}
				//store in database for hot search key
				//$object->setHotSearchKeyword(array('sk' => $searchResult));
			}
	}
	
	if(isset($searchArray['search']) || isset($searchArray['place'])){ 	//Get Featured Activites
		$searchQueriesFA = (isset($searchArray['search']))? $searchArray['search'] : $searchArray['place'];
		$ifplace = (isset($searchArray['search']))? null : true;
		$searchedFeaturedActivities = $object->searchFeaturedActivities($searchQueriesFA, $ifplace);
	}
	
	
	if(isset($_GET['adminss'])){
		print_r($searchedTours);
	}
	
	if(isset($_GET['admin'])){
		print_r($titleArray);
	}
	if(count($titleArray)==0) {
		$title		=	'Find your Perfect Trip';
	} else {
		$title	=	implode(' ',$titleArray);

		if(count($titleArray)>0 && empty($_GET['searchResults'])) {
			$title.=' Trips';
		}
	}
	
} else {
	$title		=	'Find your Perfect Trip';
}

if ($title == 'Custom Trips') $title = 'Independent Trips';

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= ucfirst(strip_tags($title));
$metaDescriptions[$pageName]	= (empty($tourMetaDescription))?$tourMetaDescription:NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>