<?php


//$testing	=	$object->flipTourID();


$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	$errorocccured	=	false;
$valid	=	NULL;

if(isset($_GET['edit'])) {
	$places			=	$object->getPlace(NULL, array('orderPlaceName'=>true));
	ksort($places);
	$hotels			=	$object->getHotel(NULL);
	$itineraries	=	$object->getItineraries($_GET['edit'], !empty($_GET['language']) ? $_GET['language'] : $_POST['form']['language']);
	if (empty($itineraries)) {
		$originalItineraries	=	$object->getItineraries($_GET['edit']);
	}
	$imagesPath		=	$_SERVER['DOCUMENT_ROOT'] . '/images/tourImage/day-to-day/' . $_GET['edit'] . '/' . $_GET['edit'] . 'Day';
	$imagesUrl		=	'https://www.andersonvacation.com//images/tourImage/day-to-day/' . $_GET['edit'] . '/' . $_GET['edit'] . 'Day';

	$edit 			=	true;
	$editable		=	(isset($_GET['language']) && $_GET['language'] != 'EN') || (isset($_POST['form']['language']) && $_POST['form']['language'] != 'EN') ? false : true;
} else if(isset($_POST['form'])) {
	if (isset($_FILES['images'])) {
		$images	=	array();
		foreach ($_FILES['images']['name'] as $key => $value) {
			$images[$key]['name']		=	$value;
			$images[$key]['type']		=	$_FILES['images']['type'][$key];
			$images[$key]['tmp_name']	=	$_FILES['images']['tmp_name'][$key];
			$images[$key]['error']		=	$_FILES['images']['error'][$key];
			$images[$key]['size']		=	$_FILES['images']['size'][$key];
		}
		foreach ($images as $key => $value) {
			$_POST['form']['itinerary'][$key]['Image']	=	$value;
		}
	}
	$extra	=	array(
		'language'		=>	$_POST['form']['language'],
		'originalID'	=>	$_POST['form']['originalID']
	);
	$tourID	=	$object->updateItineraries($_POST['form'], $extra);
	header('location: itineraries?edit='.$tourID.'&success' . (!empty($_POST['form']['language']) ? "&language=" . $_POST['form']['language'] : ""));
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Itineraries for ".$_GET['edit'];
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>