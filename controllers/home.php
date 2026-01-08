<?php 

$keywordPages          =   $objectZin->zrsearchKeywordPagebyId(82);

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-1');



$staffList          =   $object->getStaff();

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-2');



$searchArray	=	array();







$searchArray['waysToTravel'] = "Independent Travel";



$searchArray['region']	= 'Canada and Alaska';

$regionTours['Canada']	=	$objectZin->searchToursNew($searchArray, '', false, 8);

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-3');



$searchArray['region']	= 'United States';

$regionTours['United States']	=	$objectZin->searchToursNew($searchArray, '', false, 8);

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-4');



$searchArray['region']	= 'Australia';

$regionTours['Australia']	=	$objectZin->searchToursNew($searchArray, '', false, 8);

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-5');



$searchArray['region']	= 'New Zealand';

$regionTours['New Zealand']	=	$objectZin->searchToursNew($searchArray, '', false, 8);

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-6');



$searchArray['region']	= 'South Pacific Islands';

$regionTours['South Pacific Islands']	=	$objectZin->searchToursNew($searchArray, '', false, 8);

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-7');







$featuredTours	    =   $objectZin->getFeaturedToursNew($_SESSION['DepartureCountry']);

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-8');





$getRegionCoordinates	=	$objectZin->getRegionCoordinates(); 

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-9');



$allblogs = $objectZin->getTopBlogs();

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-10');





$setting['metaTitle'] = $metaTitles[$pageName];

$setting['metaDescription'] = $metaDescriptions[$pageName];

$setting['metaKeyword'] = $metaKeywords[$pageName];





$getDestinationRegionAvailableNew = $destinationRegionList=  $objectZin->getDestinationRegionAvailableNew(true, true, $language);

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-11');



$_SESSION['drList']			=	$destinationRegionList;

ksort($destinationRegionList['Keywords']);

$destinations				=	$destinationRegionList['Destinations'];

$regions					=	$destinationRegionList['Regions'];



ksort($destinations);

ksort($regions);

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-12');



// Crousel Setting

$setting['carousel'] = true;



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



$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-13');





$pageContent = [

    'destinations' => $destinations, // Global Defined

    'destinationRegionList' =>  $destinationRegionList,  // Global Defined

    'menuRegionList' => $menuRegionList,  // Global Defined

    

    'hotKeywords' => $hotKeywords,

    'sh' => $_COOKIE['sh'],

    'searchedTour' => $searchedTour,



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

$start_execution_time = getExecutionTime( $start_execution_time ,' controllers/home.php Checkpoint-14');



?>