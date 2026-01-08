<?php 
    $allblogs = $objectZin->getTopBlogs($regionID);
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-10.1.1');
    
    $faq    =   $object->getFAQ(1);
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-10.1.2');
    
    $testimonials	    =	$object->getTestimonials();
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-10.1.3');

    $staticTourList =   array("'DCS'", "'KEAR'", "'NGEF'", "'KALE'", "'LNP'", "'KAS'","'6DTEH'");
    $zrstaticTours  =   $objectZin->zrToursbyId($staticTourList, $_SESSION['DepartureCountry'], false, 8);
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-10.1.4');

    $setting['metaTitle'] = $metaTitles[$pageName];
    $setting['metaDescription'] = $metaDescriptions[$pageName];
    $setting['metaKeyword'] = $metaKeywords[$pageName];
    $setting['carousel'] = true;

    $setting['zrstaticTours'] = $zrstaticTours;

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

        'testimonials' => $testimonials,  // Already Defined
        'blogs' => $allblogs,				// Controller Defined
        'faq' => $faq,
        'setting' => $setting,
	];
    
?>