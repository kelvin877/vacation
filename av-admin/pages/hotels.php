<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();

$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/hotel/thumbnail/';
$target_dir		=	'http://' . $_SERVER['SERVER_NAME'].'/images/hotel/thumbnail/';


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
	$DR				=	$object->getDestinationByRegion();
	$PD				=	$object->getPlaceByDestination();
	$regions		=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places			=	$object->getPlace();

	$add			=	true;
	$editable		=	true;
} else if(isset($_GET['edit'])) {
	$DR				=	$object->getDestinationByRegion();
	$PD				=	$object->getPlaceByDestination();
	$regions		=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places			=	$object->getPlace();
	$dataValues		=	$object->getHotel($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : $_POST['language']));
	if ($dataValues !== false) {
		$dataValues		=	$dataValues[array_key_first($dataValues)];
	}
	if ($dataValues === false && isset($_GET['language']) && $_GET['language'] != 'EN') {
		$originalData	=	$object->getHotel($_GET['edit']);
		if ($originalData !== false) {
			$originalData	=	$originalData[array_key_first($originalData)];
		}
	}

	$edit 			=	true;
	$editable		=	isset($_GET['language']) && $_GET['language'] != 'EN' ? false : true;
} else if(isset($_POST['form'])) {
	$required	=	array('HotelName','HotelDescription', 'HotelLink');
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
		$_POST['form']['hotelImage']	=	$_FILES['mainImage'];
	}
	
	if($valid) {
		$extra	=	array(
			'language'		=>	!empty($_POST['language']) ? $_POST['language'] : NULL,
			'originalID'	=>	!empty($_POST['originalID']) ? $_POST['originalID'] : NULL
		);
		$id	=	$object->updateHotel($_POST['form'], $extra);
		header("location: hotels?edit=$id&success" . (!empty($_POST['language']) ? "&language=" . $_POST['language'] : ""));
	} else {
		$DR				=	$object->getDestinationByRegion();
		$PD				=	$object->getPlaceByDestination();
		$regions		=	$object->getRegion();
		$destinations	=	$object->getDestination();
		$places			=	$object->getPlace();

		if(isset($_POST['form']['id'])) {
			$dataValues	=	$object->getHotel($_POST['form']['id'], array('language' => !empty($_GET['language']) ? $_GET['language'] : $_POST['language']));
			if ($dataValues !== false) {
				$dataValues	=	$dataValues[array_key_first($dataValues)];
			}
			$edit 	=	true;
		} else {
			$dataValues	=	$_POST['form'];
			$add 		=	true;	
		}
		$editable	=	isset($_POST['language']) && $_POST['language'] != 'EN' ? false : true;
	}
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getHotel($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getHotel($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$object->deleteHotel($_POST['delete']);
	header("location: hotels?dconfirm=".$dataValues['HotelName']);
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$data	=	$object->getHotel(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Hotel";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>