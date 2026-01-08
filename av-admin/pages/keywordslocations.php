<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();

$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/keywordslocations/banner/';
$target_dir		=	'http://' . $_SERVER['SERVER_NAME'].'/images/keywordslocations/banner/';

$scan_dir_map	=	$_SERVER['DOCUMENT_ROOT'].'/images/keywordslocations/map/';
$target_dir_map	=	'http://' . $_SERVER['SERVER_NAME'].'/images/keywordslocations/map/';

$scan_dir_thumb		=	$_SERVER['DOCUMENT_ROOT'].'/images/keywordslocations/thumbnail/';
$target_dir_thumb	=	'http://' . $_SERVER['SERVER_NAME'].'/images/keywordslocations/thumbnail/';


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
	$regions		=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places			=	$object->getPlace();
	$keywords		=	$object->getKeywords();
	$provinces		=	$object->getProvince();
	$tourtypes		=	$object->getTourType();

	$add			=	true;
	$editable		=	true;
} else if(isset($_GET['edit'])) {
	$regions		=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places			=	$object->getPlace();
	$keywords		=	$object->getKeywords();
	$provinces		=	$object->getProvince();
	$tourtypes		=	$object->getTourType();

	$dataValues		=	$object->getKeywordLocations($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : $_POST['language']));
	if ($dataValues !== false) {
		$dataValues		=	$dataValues[array_key_first($dataValues)];
	}
	if ($dataValues === false && isset($_GET['language']) && $_GET['language'] != 'EN') {
		$originalData	=	$object->getKeywordLocations($_GET['edit']);
		if ($originalData !== false) {
			$originalData	=	$originalData[array_key_first($originalData)];
		}
	}

	$edit 			=	true;
	$editable		=	isset($_GET['language']) && $_GET['language'] != 'EN' ? false : true;
} else if(isset($_POST['form'])) { //SUBMIT THE FORM
	$required	=	array('KeywordsLocationsName','KeywordsLocationsFriendlyUrl', 'KeywordsLocationsShortDescription');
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
	
	if($object->compareStaticPage($KeywordsLocationsFriendlyUrl)) {
		$KeywordsLocationsFriendlyUrlError		=	"Required";
		$valid = false;
	}
	
	if(isset($_FILES['mainImage'])) {
		$_POST['form']['KeywordLocationsImage']	=	$_FILES['mainImage'];
	}
	if(isset($_FILES['Thumbnail'])) {
		$_POST['form']['thumbnail']			=	$_FILES['Thumbnail'];
	}
	if(isset($_FILES['MapImage'])) {
		$_POST['form']['mapImage']		=	$_FILES['MapImage'];
	}

	if($valid) {
		$extra	=	array(
			'language'		=>	!empty($_POST['language']) ? $_POST['language'] : NULL,
			'originalID'	=>	!empty($_POST['originalID']) ? $_POST['originalID'] : NULL
		);
		$id	=	$object->updateKeywordLocations($_POST['form'], $extra);
		header("location: keywordslocations?edit=$id&success" . (!empty($_POST['language']) ? "&language=" . $_POST['language'] : ""));
	} else {
		$regions		=	$object->getRegion();
		$destinations	=	$object->getDestination();
		$places			=	$object->getPlace();
		$keywords		=	$object->getKeywords();
		$provinces		=	$object->getProvince();
		$tourtypes		=	$object->getTourType();

		if(isset($_POST['form']['id'])) {
			$dataValues	=	$object->getKeywordLocations($_POST['form']['id']);
			if ($dataValues !== false) {
				$dataValues	=	$dataValues[array_key_first($dataValues)];
			}
			$edit 	=	true;
		} else {
			$dataValues						=	$_POST['form'];
			$dataValues['RegionIDs']		=	$_POST['form']['regions'];
			$dataValues['DestinationIDs']	=	$_POST['form']['destinations'];
			$dataValues['ProvinceIDs']		=	$_POST['form']['provinces'];
			$dataValues['PlaceIDs']			=	$_POST['form']['places'];
			$dataValues['KeywordIDs']		=	$_POST['form']['keywords'];
			$dataValues['TourTypeIDs']		=	$_POST['form']['tourtypes'];
			unset($dataValues['regions']);
			unset($dataValues['destinations']);
			unset($dataValues['provinces']);
			unset($dataValues['places']);
			unset($dataValues['keywords']);
			unset($dataValues['tourtypes']);

			$add 		=	true;	
		}
		$editable	=	isset($_POST['language']) && $_POST['language'] != 'EN' ? false : true;
	}
	/* 
	$regions		=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places			=	$object->getPlace();
	$keywords		=	$object->getKeywords();
	$provinces		=	$object->getProvince();
	$tourtypes		=	$object->getTourType();
	if(isset($_GET['edit'])) {
		$dataValues	=	$object->getKeywordLocations($_GET['edit']);
		$dataValues	=	$dataValues[array_key_first($dataValues)];
		$edit 	=	true;
	}
	 */
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getKeywordLocations($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getKeywordLocations($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$object->deleteKeywordLocations($_POST['delete']);
	header("location: keywordslocations?dconfirm=".$dataValues['KeywordsLocationsName']);
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$data	=	$object->getKeywordLocations(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Custom Keyword Landing Pages";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>