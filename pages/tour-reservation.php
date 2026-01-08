<?php
$notFound	=	false;	

if(isset($_GET['q'])) {
	$tourData	=	array(
						'TourFriendlyUrl'	=>	$_GET['q'],
						'schedule'	=>	$_GET['s'],
					);
	$tourData	=	$object->tourReservationData($tourData, $_SESSION['DepartureCountry']);
	
	if(isset($_GET['testing'])) {
	print_r($tourData);
	}
	
	if(count($tourData)==0) {
		$notFound	=	true;
	}
	$_SESSION['bref']			= rand(0,100000001);
	
	
	
} else {
	$notFound	=	true;	
}

if($notFound) {
	Redirect_404();
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= (!$notFound)?$tourData['TourName'].' Trip Reservation':'No Tour Found';
$metaDescriptions[$pageName]	= (empty($tourMetaDescription))?$tourMetaDescription:NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>