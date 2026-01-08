<?php
if(isset($_GET['q'])){
    $place       =    $object->getPlace($_GET['q']);

    if(count($place) == 0 || empty($place)){
        Redirect_404();
    }

    
    if(isset($_GET['sqltest'])){
        echo 'test';
        print_r($place);
        echo 'test';
    }


    $placeID  =   array_key_first($place);
    $place    =   $place[$placeID];

	
	$placeName          =   $place['PlaceName'];
    $placeDescription   =   $place['PlaceDescription'];

    //Get Banner Image
    if(file_exists(IMAGE_PATH."place/banner/".$placeID.".jpg")){
        $tourBackground     =   "url(".IMAGE_URL."place/banner/".$placeID.".jpg) no-repeat center; background-size: cover; ";
    }else{
        $tourBackground     =   "#fff";
    }


    //Get related tours
    $searchQueries  =   array('place' => $place['PlaceName']);

    $placeTours     =   $object->getPopularTrips($searchQueries, $_SESSION['DepartureCountry'], $placeID);
    
    if(count($placeTours) == 0) $placeTours     =   $object->searchTours($searchQueries, $_SESSION['DepartureCountry']);

    //Keyword tags
    $keywordTags    =   $object->getKBasedOnPlace($placeID);
    $keywordTags    =   $keywordTags['Keywords'];
    ksort($keywordTags);

    //BreadCrumb
    $breadCrumb[]			=	'<a href="'.WEBSITE_URL.'">Home</a>';
    if(count($place['Regions']) > 0){
        $breadCrumbInsertPath   =   $place['Regions'][array_key_first($place['Regions'])];
        $breadCrumb[]           =   '<a href="'.REGION_URL.$breadCrumbInsertPath['RegionFriendlyUrl'].'">'.$breadCrumbInsertPath['RegionName'].'</a>';
        $breadCrumb[]           =   '<a href="'.DESTINATION_URL.$breadCrumbInsertPath['DestinationFriendlyUrl'].'">'.$breadCrumbInsertPath['DestinationName'].'</a>';
    }
	$breadCrumb[]			=	$placeName;

    $breadCrumb	=	implode('&nbsp; &gt; &nbsp;' , $breadCrumb);
    $regionID	=	array_key_first($place['Regions']);
    
    

    //Additional Info
    $additionalInfo     =   $object->getAdditionalInfo($placeID, "place");

    //Videos
    $videos             =   $object->getVideos($placeID, "place");

    //Gallery
    $gallery            =   $object->getGallery(array("place"=>$placeID));
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= $place['PlaceName'];

$metaDescriptions[$pageName]	= (empty($place['PlaceMetaDescription']))?$tourMetaDescription:$place['PlaceMetaDescription'];
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>