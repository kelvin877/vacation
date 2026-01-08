<?php 
    $setting['metaTitle'] = $metaTitles[$pageName];
    $setting['metaDescription'] = $metaDescriptions[$pageName];
    $setting['metaKeyword'] = $metaKeywords[$pageName];
    $setting['carousel'] = true;

    $testimonials	    =	$object->getTestimonials();

    $allblogs = $objectZin->getTopBlogs($regionID);
    $featuredTours	    =   $objectZin->getFeaturedToursNew($_SESSION['DepartureCountry']);
    $pageContent=[
		'destinations' => $destinations, // Global Defined
		'destinationRegionList' =>  $destinationRegionList, // Global Defined
		'menuRegionList' => $menuRegionList, // Global Defined
		'region' => $region,  // Global Defined
		'RegionDescription' => $region['RegionDescription'], // Global Defined
        'zrkeywordTours' => $zrkeywordTours,
		'testimonials' => $testimonials,  	// Controller Defined
		'blogs' => $allblogs,				// Controller Defined
		'setting' => $setting,
	];
    
?>