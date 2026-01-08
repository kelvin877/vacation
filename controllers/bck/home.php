<?php 
$keywordPages          =   $objectZin->zrsearchKeywordPagebyId(82);

$staffList          =   $object->getStaff();

$searchArray	=	array();



$searchArray['waysToTravel'] = "Independent Travel";

$searchArray['region']	= 'Canada and Alaska';
$regionTours['Canada']	=	$objectZin->searchToursNew($searchArray, '', false, 8);

$searchArray['region']	= 'United States';
$regionTours['United States']	=	$objectZin->searchToursNew($searchArray, '', false, 8);

$searchArray['region']	= 'Australia';
$regionTours['Australia']	=	$objectZin->searchToursNew($searchArray, '', false, 8);

$searchArray['region']	= 'New Zealand';
$regionTours['New Zealand']	=	$objectZin->searchToursNew($searchArray, '', false, 8);

$searchArray['region']	= 'South Pacific Islands';
$regionTours['South Pacific Islands']	=	$objectZin->searchToursNew($searchArray, '', false, 8);



$featuredTours	    =   $objectZin->getFeaturedToursNew($_SESSION['DepartureCountry']);


$getRegionCoordinates	=	$objectZin->getRegionCoordinates(); 

$allblogs = $objectZin->getTopBlogs();


$setting['metaTitle'] = $metaTitles[$pageName];
$setting['metaDescription'] = $metaDescriptions[$pageName];
$setting['metaKeyword'] = $metaKeywords[$pageName];


$getDestinationRegionAvailableNew = $destinationRegionList=  $objectZin->getDestinationRegionAvailableNew(true, true, $language);
$_SESSION['drList']			=	$destinationRegionList;
ksort($destinationRegionList['Keywords']);
$destinations				=	$destinationRegionList['Destinations'];
$regions					=	$destinationRegionList['Regions'];

ksort($destinations);
ksort($regions);


// Crousel Setting
$setting['carousel'] = true;

$pageContent = [
    'destinations' => $destinations, // Global Defined
    'destinationRegionList' =>  $destinationRegionList,  // Global Defined
    'menuRegionList' => $menuRegionList,  // Global Defined
    

    'testimonials' => $testimonials,  // Already Defined
    'featuredPartners' => $featuredPartners,   // Already Defined


    'getDestinationRegionAvailableNew' =>$getDestinationRegionAvailableNew,   // Controller Defined
    'staffList' => $staffList,  // Controller Defined
    'regionTours' => $regionTours,   // Controller Defined
    'featuredTours' => $featuredTours,    // Controller Defined
    'getRegionCoordinates' => $getRegionCoordinates,   // Controller Defined
    'blogs' => $allblogs,   // Controller Defined
    'keywordPageurl' => $keywordPages[82]['KeywordsLocationsFriendlyUrl'],
    'setting' => $setting,

];	// add sub-content

?>