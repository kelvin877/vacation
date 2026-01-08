<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();

$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/featuredActivities/thumbnail/';
$target_dir		=	'http://' . $_SERVER['SERVER_NAME'].'/images/featuredActivities/thumbnail/';


if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { 	$extraGET['searchTerm']	=	$_GET['searchTerm']; }
if(isset($_GET['searchType']) && !empty($_GET['searchType'])) { 	$extraGET['searchType']	=	$_GET['searchType']; }
if(isset($_GET['perPage'])) { 		$extraGET['perPage']	=	$_GET['perPage']; }
if(isset($_GET['p'])) { 			$extraGET['p']			=	$_GET['p']; }

/* pagination */
$queriesP	=	array();
foreach($extraGET as $ekey=>$evalue) {
	if($ekey=="p") continue;
	$queriesP[]	=	"$ekey=$evalue";
}

if(isset($_GET['add'])) {
	$add	=	true;
	//$allTours	=	$object->getTours();
	$TR			=	$object->getTourByPlace();
	$DR			=	$object->getDestinationByRegion();
	$PD			=	$object->getPlaceByDestination();
	$regions	=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places		=	$object->getPlace();
	//Zinreet  commented this line to adapt new return from getTours
	// $tours		=	$object->getTours();
	$toursResult		=	$object->getTours();
	$tours		=	$toursResult['data'];

} else if(isset($_GET['edit'])) {
	//$allTours	=	$object->getTours();
	
	$TR			=	$object->getTourByPlace();
	$DR			=	$object->getDestinationByRegion();
	$PD			=	$object->getPlaceByDestination();
	$regions	=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places		=	$object->getPlace();
	//Zinreet  commented this line to adapt new return from getTours
	// $tours		=	$object->getTours();
	$toursResult		=	$object->getTours();
	$tours		=	$toursResult['data'];

	$dataValues	=	$object->getFeaturedActivities($_GET['edit']);
	$tfa		=	$object->getTourPerFA($_GET['edit']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$edit 	=	true;
} else if(isset($_POST['form'])) {
	$required	=	array('FaName','FaDescription');
	foreach($_POST['form'] as $key => $value){		// extract _POST and check if empty
		${$key . "Error"} = NULL;			// set error variables to NULL
		$$key	= $_POST['form'][$key];
		if (in_array($key, $required) && empty($$key)){		// if no entry for required field
			$$key				= NULL;				// set form variable to NULL (default)
			${$key . "Error"}	= "Required";		// set error variable equal Required
		}
	}
	foreach($_POST['form'] as $key => $value){		// check error variables
		if(!is_null(${$key . "Error"})){		// if all error variables NOT equal NULL
			$valid = false;
			break;
		}
		$valid = true;
	}
	
	if(isset($_FILES['mainImage'])) {
		$_POST['form']['faImage']	=	$_FILES['mainImage'];
	}
	
	if($valid) {
		$id	=	$object->updateFeaturedActivities($_POST['form']);
		header("location: featured-activities&edit=$id&success");
	} else {
		if(isset($_POST['form']['id'])) {
			$dataValues	=	$object->getFeaturedActivities($_POST['form']['id']);
			$dataValues	=	$dataValues[array_key_first($dataValues)];
			$edit 	=	true;
		} else {
			$add 	=	true;	
		}
		
	}
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getFeaturedActivities($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getFeaturedActivities($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deleteFeaturedActivities($_POST['delete']);
	header("location: hotels&dconfirm=".$dataValues['HotelName']);
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$data	=	$object->getFeaturedActivities(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
	
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Featured Activities";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>