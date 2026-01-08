<?php 
$notFound	=	false;	

if(isset($_GET['q'])) {
	$hotelData	=	$object->getHotelandConnections($_GET['q']);
	if(count($hotelData['hotel'])==0 || empty($hotelData['hotel'])) {
		$notFound	=	true;	
		Redirect_404();
	} else {
		
		$hotel					=	$hotelData['hotel'];
		$hotelTours				=	$hotelData['tours'];
		
		$hotelID				=	$hotel['HotelID'];
		$hotelName				=	$hotel['HotelName'];
		
		$hotelLink				=	$hotel['HotelLink'];
		$hotelDescription		=	$hotel['HotelDescription'];
		$hotelMetaDescription	=	$hotel['HotelMetaDescription'];
		$hotelRating			=	$hotel['HotelRating'];
		
		if(file_exists(IMAGE_PATH."hotel/banner/".$hotelID.".jpg")) {
		$tourBackground	=	"url(".IMAGE_URL."hotel/banner/".$hotelID.".jpg) no-repeat center; background-size:cover;";
		} else {
			$tourBackground	=	"#fff";	
		}
		
		$keywordTags		=	$object->getKBasedOnDestination($destinationID);
		$keywordTags		=	$keywordTags['Keywords'];
		
		ksort($keywordTags);
		
		$breadCrumb				=	array();
		usort($hotel['Regions']);
		
		$breadCrumb[]			=	'<a href="'.WEBSITE_URL.'">Home</a>';
		if(count($hotel['Regions'])>0)	{
			$breadCrumbInsertPath	=	$hotel['Regions'][array_key_first($hotel['Regions'])];
			$breadCrumb[]			=	'<a href="'.REGION_URL.$breadCrumbInsertPath['RegionFriendlyUrl'].'">'.$breadCrumbInsertPath['RegionName'].'</a>';
			$regionName	=	$breadCrumbInsertPath['RegionName'];
		}
		if(count($hotel['Destinations'])>0)	{
			$breadCrumbInsertPath	=	$hotel['Destinations'][array_key_first($hotel['Destinations'])];
			$breadCrumb[]			=	'<a href="'.DESTINATION_URL.$breadCrumbInsertPath['DestinationFriendlyUrl'].'">'.$breadCrumbInsertPath['DestinationName'].'</a>';
			$destinationName	=	$breadCrumbInsertPath['DestinationName'];
		}
		$breadCrumb	=	implode('&nbsp; &gt; &nbsp;',$breadCrumb);
		
	}
	
	
	
	
} else {
	$notFound	=	true;	
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= (!$notFound)?$hotelName:'No Hotel Found';
$metaDescriptions[$pageName]	= (!empty($hotelMetaDescription))?$hotelMetaDescription:NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>