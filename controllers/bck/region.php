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

    $pageContent=[
		'destinations' => $destinations, // Global Defined
		'destinationRegionList' =>  $destinationRegionList, // Global Defined
		'menuRegionList' => $menuRegionList, // Global Defined
		'region' => $region,  // Global Defined
		'RegionDescription' => $region['RegionDescription'], // Global Defined

		'testimonials' => $testimonials,  	// Controller Defined
		'blogs' => $allblogs,				// Controller Defined
		'regionTours' => $regionTours,  	// Controller Defined
		'faq' => $faq,
		'setting' => $setting,
	];
    
?>