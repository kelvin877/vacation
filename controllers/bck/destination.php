<?php 
    $allblogs = $objectZin->getTopBlogs($regionID);
    $faq    =   $object->getFAQ(1);
    $testimonials	    =	$object->getTestimonials();

    $staticTourList =   array("'DCS'", "'KEAR'", "'NGEF'", "'KALE'", "'LNP'", "'KAS'");
    $zrstaticTours  =   $objectZin->zrToursbyId($staticTourList, $_SESSION['DepartureCountry'], false, 8);

    $setting['metaTitle'] = $metaTitles[$pageName];
    $setting['metaDescription'] = $metaDescriptions[$pageName];
    $setting['metaKeyword'] = $metaKeywords[$pageName];
    $setting['carousel'] = true;

    $setting['zrstaticTours'] = $zrstaticTours;

    $pageContent=[
        'menuRegionList' => $menuRegionList, // Global Defined


        'testimonials' => $testimonials,  // Already Defined
        'blogs' => $allblogs,				// Controller Defined
        'faq' => $faq,
        'setting' => $setting,
	];
    
?>