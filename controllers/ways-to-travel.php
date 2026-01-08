<?php
if(isset($_GET['q']) && isset($_GET['t']) && !empty($_GET['t'])) {
    $region		=	$object->getRegion($_GET['q'], 'rPage', $language);


if(!$region) {
    Redirect_404();
} else {
    $regionID	=	array_key_first($region);
    $region		=	$region[$regionID];

	$searchArray	=	array();
	$titleArray     =	array();

    $titleArray[]		=	$_GET['t'];

	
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



}


if(!$regionID == 3){
    Redirect_404();  
}

}
else{
    Redirect_404(); 

}



$featuredPartners   =   $object->getFeaturedPartner();
$staffList          =   $object->getStaff();
$allblogs = $objectZin->getTopBlogs(3);

$setting['metaTitle'] = $metaTitles[$pageName];
$setting['metaDescription'] = $metaDescriptions[$pageName];
$setting['metaKeyword'] = $metaKeywords[$pageName];

//$searchArray['region']	= $region['RegionName'];

$waysToTravel = implode('-', array_map('ucfirst', explode('-', $_GET['t'])));
$sectiondata =   loadPageData('ways-to-travel');

$searchArray['waysToTravel'] = $sectiondata['waytotravelsec'][$waysToTravel]['keyword-url'];



$wttTours	=	$objectZin->searchToursNew($searchArray, '', false);



// Crousel Setting
$setting['carousel'] = true;

$setting['waystotravel'] = implode('-', array_map('ucfirst', explode('-', $_GET['t'])));


// search functionality
$searchedTour	=	array();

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


$pageContent=[
    'menuRegionList' => $menuRegionList, // Global Defined

	'hotKeywords' => $hotKeywords,
    'sh' => $_COOKIE['sh'],
    'searchedTour' => $searchedTour,

	'region' => $region,
	'wttTours' => $wttTours, 
    'featuredPartners' => $featuredPartners,   // Already Defined
    'staffList' => $staffList,  // Controller Defined
    'blogs' => $allblogs,   // Controller Defined
    'setting' => $setting,
];
?>