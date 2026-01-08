<?php

if(isset($_GET['q'])){
    $province   =   $object->getProvince($_GET['q']);
    
    if(count($province) == 0 || empty($province)){
        Redirect_404();
    }

    $provinceID =   array_key_first($province);
    $province   =   $province[$provinceID];


    //Get Banner image
    if(file_exists(IMAGE_PATH."province/banner/".$provinceID.".jpg")){
        // $tourBackground     =   "url(".IMAGE_URL."province/banner/".$provinceID.".jpg) no-repeat center; background-size: cover; ";
        $tourBackground     =   IMAGE_URL."province/banner/".$provinceID.".jpg";
    }
    
    //Get related tours
    $searchQueries  =   array('province' => $province['ProvinceName']);
    $provinceTours  =   $object->getPopularTripsByProvince($searchQueries, $_SESSION['DepartureCountry'], $provinceID);
    if(count($provinceTours) == 0) $provinceTours = $object->searchToursForProvince($searchQueries, $_SESSION['DepartureCountry'], "province");

    
    //Keyword Tags
    $keywordTags    =   $object->getKBasedOnProvince($provinceID);
    $keywordTags    =   $keywordTags['Keywords'];
    ksort($keywordTags);


    $regionID	                =	array_key_first($province['Regions']);
    $provinceName               =   $province['ProvinceName'];
    $provinceSecondaryName      =   $province['ProvinceSecondaryName'];
    $provinceShortDescription   =   $province['ProvinceShortDescription'];
    $provinceDescription        =   $province['ProvinceDescription'];
    
    //BreadCrumb
    $breadCrumb     =   array();
    $breadCrumb[]			=	'<a href="'.WEBSITE_URL.'" title="Home">Home</a>';
    if(count($province['Regions'])>0)	{
        $breadCrumbInsertPath	=	$province['Regions'][array_key_first($province['Regions'])];
        $breadCrumb[]			=	'<a href="'.REGION_URL.$breadCrumbInsertPath['RegionFriendlyUrl'].'" title="'.$breadCrumbInsertPath['RegionName'].'">'.$breadCrumbInsertPath['RegionName'].'</a>';
    }
	$breadCrumb[]	=	$provinceName;

    $breadCrumb	=	implode('&nbsp; &gt; &nbsp;',$breadCrumb);

    //Video
    $videos		=	$object->getVideos($provinceID, "province");

    //Additioanl info
    $additionalInfo		=	$object->getAdditionalInfo($provinceID, "province");
    // Related blog posts
    $blogPosts          =   $object->getProvinceRelatedBlogPosts($provinceID);
}else{
    $notFound = true;
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
if(!$notFound && !empty($province['ProvinceMetaTitle'])){
	$metaTitles[$pageName]		=	$province['ProvinceMetaTitle'];
}else if(!$notFound && empty($province['ProvinceMetaTitle'])){
	$metaTitles[$pageName]		=	ucwords($province['ProvinceName']);
}else{
	$metaTitles[$pageName]		=	'No Province Found';
}

$metaDescriptions[$pageName]	= (!empty($province['ProvinceMetaDescription']))?$province['ProvinceMetaDescription']:NULL;
$metaKeywords[$pageName]		= NULL;

if($provinceID == "63"){
$controllerFile = CONTROLLER_PATH . $pageName . '.php';

 if(file_exists($controllerFile)) {
     require_once($controllerFile);
 }

loadThemePage($pageName, $pageContent);
}

else{
    require_once(TEMPLATE_PATH . 'home.php');
}

?>