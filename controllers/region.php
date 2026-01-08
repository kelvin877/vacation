<?php 
    $setting['metaTitle'] = $metaTitles[$pageName];
    $setting['metaDescription'] = $metaDescriptions[$pageName];
    $setting['metaKeyword'] = $metaKeywords[$pageName];
    $setting['carousel'] = true;

    $testimonials	    =	$object->getTestimonials();
        
    $allblogs = $objectZin->getTopBlogs($regionID);
    $faq    =   $object->getFAQ(1);
    $searchQueries		=	array(
        'region'=>$region['RegionName']
    );

    $regionTours    =   $objectZin->getPopularTripsNew($searchQueries, '', $regionID, $language);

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
		'destinations' => $destinations, // Global Defined
		'destinationRegionList' =>  $destinationRegionList, // Global Defined
		'menuRegionList' => $menuRegionList, // Global Defined
		'region' => $region,  // Global Defined
		'RegionDescription' => $region['RegionDescription'], // Global Defined

        'hotKeywords' => $hotKeywords,
        'sh' => $_COOKIE['sh'],
        'searchedTour' => $searchedTour,

		'testimonials' => $testimonials,  	// Controller Defined
		'blogs' => $allblogs,				// Controller Defined
		'regionTours' => $regionTours,  	// Controller Defined
		'faq' => $faq,
		'setting' => $setting,
	];
    
?>