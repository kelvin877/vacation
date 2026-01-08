<?php 
    $postIds = ['44', '39' ,'68' , '70' ,'71'];
    
    $allblogs = $objectZin->getTopBlogsProvisions($postIds);
   
    $testimonials	    =	$object->getTestimonials();

    $searchArray					=	array();
    $searchArray['province']	=	$provinceName;
    $searchedTours	= 	$object->searchToursForProvince($searchArray, $_SESSION['DepartureCountry'], true);

    $setting['metaTitle'] = $metaTitles[$pageName];
    $setting['metaDescription'] = $metaDescriptions[$pageName];
    $setting['metaKeyword'] = $metaKeywords[$pageName];
    $setting['carousel'] = true;

    $pageContent=[
        'menuRegionList' => $menuRegionList,// Global Defined

        'searchedTours' => $searchedTours,

        'testimonials' => $testimonials,  // Already Defined
        'blogs' => $allblogs,				// Controller Defined
       	
        'setting' => $setting,
	];
    
    
?>