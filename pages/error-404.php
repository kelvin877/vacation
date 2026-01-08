<?php

//header('HTTP/1.1 404 Not Found');
//http_response_code(404);

if(file_exists(PAGE_IMAGE_PATH.$pageName.".jpg")) {
	$pageBackground	=	"url(".PAGE_IMAGE_URL.$pageName.".jpg) no-repeat center; background-size:cover;";
} else {
	$pageBackground	=	"url(".PAGE_IMAGE_URL."404_page.jpg) no-repeat center; background-size:cover;";	
}


if(!isset($pageName) || empty($pageName)) {
	$object	=	new andersondb();
	if($tempPage=='region' || $tempPage=='destination' || $tempPage=='home') {
		$destinationRegionList		=	$object->getDestinationRegionAvailable(true);
	} else if($tempPage=='search') {
		$destinationRegionList		=	$object->getDestinationRegionAvailable(true,true);
	} else {
		$destinationRegionList		=	$object->getDestinationRegionAvailable();
	}
	ksort($destinationRegionList['Keywords']);
	$destinations				=	$destinationRegionList['Destinations'];
	$regions					=	$destinationRegionList['Regions'];
	
	ksort($destinations);
	ksort($regions);
	
	$metaTitles[$pageName]			= 'Page Not Found | Anderson Vacations';
} else {
	$metaTitles[$pageName]			= 'Page Not Found ';	
}


// defines meta
$pageName = 'error-404';
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[0] = 'error-404.php';
$pageContent[]	= NULL;		// add sub-content

// loads template

$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php'); 
?>