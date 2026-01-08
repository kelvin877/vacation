<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	$errorocccured	=   $clone  =	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();
$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/tourImage/banner/';
$target_dir		=	'http://' . $_SERVER['SERVER_NAME'].'/images/tourImage/banner/';

$scan_dir_thumb		=	$_SERVER['DOCUMENT_ROOT'].'/images/tourImage/thumbnail/';
$target_dir_thumb	=	'http://' . $_SERVER['SERVER_NAME'].'/images/tourImage/thumbnail/';

$scan_dir_map	=	$_SERVER['DOCUMENT_ROOT'].'/images/tourMap/';
$target_dir_map		=	'http://' . $_SERVER['SERVER_NAME'].'/images/tourMap/';

if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { 	$extraGET['searchTerm']	=	$_GET['searchTerm']; }
if(isset($_GET['searchType']) && !empty($_GET['searchType'])) { 	$extraGET['searchType']	=	$_GET['searchType']; }
if(isset($_GET['keywordTags']) && !empty($_GET['keywordTags'])) {	$extraGET['keywordTags']	=	$_GET['keywordTags']; }
if(isset($_GET['perPage'])) { 		$extraGET['perPage']	=	$_GET['perPage']; }
if(isset($_GET['p'])) { 			$extraGET['p']			=	$_GET['p']; }

/* pagination */
$queriesP	=	array();
foreach($extraGET as $ekey=>$evalue) {
	if($ekey=="p") continue;
	$queriesP[]	=	"$ekey=$evalue";
}

if(isset($_GET['add'])) {
	$add		=	true;
	$tourType	=	$object->getTourType();
	
	$defaultDeposit	=	$object->getDefaultDeposit();
	
	$keywords	=	$object->getKeywords();
	$months		=	$object->getMonthsOfTravel();
	
	$DR			=	$object->getDestinationByRegion();
	$PD			=	$object->getPlaceByDestination();
	$regions	=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places		=	$object->getPlace();
	
	$editable	=	true;
} else if(isset($_GET['edit'])) {
	$tourType	=	$object->getTourType();
	$keywords	=	$object->getKeywords();
	$months		=	$object->getMonthsOfTravel();

	//Zinreet update this to accommdate total rows returned in generic function
	// $dataValues	=	$object->getTours($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : $_POST['form']['language']));
	$result	=	$object->getTours($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : $_POST['form']['language']));
	$dataValues	=	$result['data'];


	if ($dataValues !== false) {
		$dataValues	=	$dataValues[array_key_first($dataValues)];
	}

	// Get original data that are language independent
	if ($dataValues === false && isset($_GET['language']) && $_GET['language'] != 'EN') {
		
		//Zinreet  commented this line to adapt new return from getTours
		// $originalData	=	$object->getTours($_GET['edit']);
		$toursResult		=	$object->getTours($_GET['edit']);
		$originalData		=	$toursResult['data'];

		if ($originalData !== false) {
			$originalData	=	$originalData[array_key_first($originalData)];
		}
	}

	$highlights	=	$object->getHighlights($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : NULL));
	// if (isset($_GET['admin'])) debug($highlights);
	$inclusions	=	$object->getInclusions($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : NULL));
	$exclusions	=	$object->getExclusions($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : NULL));
	$faqs		=	$object->getFaqs($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : NULL));
	
	$defaultDeposit	=	$object->getDefaultDeposit();
	
	$DR				=	$object->getDestinationByRegion();
	$PD				=	$object->getPlaceByDestination();
	$regions		=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places			=	$object->getPlace();
	
	$edit 			=	true;
	$editable		=	(isset($_GET['language']) && $_GET['language'] != 'EN') || (isset($_POST['form']['language']) && $_POST['form']['language'] != 'EN') ? false : true;
} else if(isset($_POST['form'])) {
	$required	=	array('TourID','TourName','TourDescription','Duration');
	foreach($_POST['form']['base'] as $key => $value){		// extract _POST and check if empty
		${$key . "Error"} = NULL;			// set error variables to NULL
		$$key	= $_POST['form']['base'][$key];
		if (in_array($key, $required) && empty($$key)){		// if no entry for required field
			$$key				= NULL;				// set form variable to NULL (default)
			${$key . "Error"}	= "Required";		// set error variable equal Required
		}
	}
	foreach($_POST['form']['base'] as $key => $value){		// check error variables
		if(!is_null(${$key . "Error"})){		// if all error variables NOT equal NULL
			$valid = false;
			break;
		}
		$valid = true;
	}
	// Check if Tour Already Exists in DB
	if((!isset($_POST['form']['id']) && !isset($_POST['form']['originalID'])) || (isset($_POST['form']['id']) && isset($_POST['form']['base']['TourID']) && $_POST['form']['id'] != $_POST['form']['base']['TourID'])) {
		
		//Zinreet  commented this line to adapt new return from getTours
		// $TourExists	=	$object->getTours($_POST['form']['base']['TourID'], array('language' => !empty($_POST['form']['language']) ? $_POST['form']['language'] : NULL));
		$toursResult		=	$object->getTours($_POST['form']['base']['TourID'], array('language' => !empty($_POST['form']['language']) ? $_POST['form']['language'] : NULL));
		$TourExists		=	$toursResult['data'];
		
		if(isset($TourExists[$_POST['form']['base']['TourID']])) $valid=false;
	}
	
	if(isset($_FILES['TourImage'])) {
		$_POST['form']['tourImage']	=	$_FILES['TourImage'];
	}
	if(isset($_FILES['TourMap'])) {
		$_POST['form']['tourMap']	=	$_FILES['TourMap'];
	}
	if(isset($_FILES['Thumbnail'])) {
		$_POST['form']['thumbnail']	=	$_FILES['Thumbnail'];
	}
	if($valid) {
		$id	=	$object->updateTours($_POST['form']); //update tour file
		if(empty($id)) {
			$errorocccured=true;
			$tourType	=	$object->getTourType();
			$keywords	=	$object->getKeywords();
			$highlights	=	$object->getHighlights($_GET['edit']);
			$inclusions	=	$object->getInclusions($_GET['edit']);
			$exclusions	=	$object->getExclusions($_GET['edit']);
			$faqs		=	$object->getFaqs($_GET['edit']);
			$add 	=	true;	
		} else {
			// Rename Tour images and Tour Itinerary images if the Tour Code was changed
			$bannerPath		=	ROOT_IMAGE_PATH . 'tourImage/banner/';
			$thumbnailPath	=	ROOT_IMAGE_PATH . 'tourImage/thumbnail/';
			$mapPath		=	ROOT_IMAGE_PATH . 'tourMap/';
			$itineraryPath	=	ROOT_IMAGE_PATH . 'tourImage/day-to-day/';

			if ($_POST['form']['id'] != $_POST['form']['base']['TourID']) {
				if (file_exists($bannerPath . $_POST['form']['id'] . '.jpg')) {
					rename($bannerPath . $_POST['form']['id'] . '.jpg', $bannerPath . $id . '.jpg');
				}
				if (file_exists($thumbnailPath . $_POST['form']['id'] . '.jpg')) {
					rename($thumbnailPath . $_POST['form']['id'] . '.jpg', $thumbnailPath . $id . '.jpg');
				}
				if (file_exists($mapPath . $_POST['form']['id'] . '.jpg')) {
					rename($mapPath . $_POST['form']['id'] . '.jpg', $mapPath . $id . '.jpg');
				}

				if (is_dir($itineraryPath . $_POST['form']['id'])) {
					mkdir($itineraryPath . $id);
					$itineraryImageList	=	array_diff(scandir($itineraryPath . $_POST['form']['id']), array('.', '..'));
					foreach ($itineraryImageList as $imageName) {
						rename($itineraryPath . $_POST['form']['id'] . '/' . $imageName, $itineraryPath . $id . '/' . str_replace($_POST['form']['id'], $id, $imageName));
					}
					rmdir($itineraryPath . $_POST['form']['id']);
				}
			}
			header("location: tours?edit=$id&success" . (!empty($_POST['form']['language']) ? "&language=" . $_POST['form']['language'] : ""));
		}
	} else {
		$tourType		=	$object->getTourType();
		$keywords		=	$object->getKeywords();
		$months			=	$object->getMonthsOfTravel();
		$defaultDeposit	=	$object->getDefaultDeposit();
		$DR				=	$object->getDestinationByRegion();
		$PD				=	$object->getPlaceByDestination();
		$regions		=	$object->getRegion();
		$destinations	=	$object->getDestination();
		$places			=	$object->getPlace();

		if(isset($_POST['form']['id'])) {
			
			//Zinreet  commented this line to adapt new return from getTours
			// $dataValues	=	$object->getTours($_POST['form']['id'], array('language' => !empty($_POST['form']['language']) ? $_POST['form']['language'] : NULL));
			$toursResult		=	$object->getTours($_POST['form']['id'], array('language' => !empty($_POST['form']['language']) ? $_POST['form']['language'] : NULL));
			$dataValues		=	$toursResult['data'];
		

			$dataValues	=	$dataValues[array_key_first($dataValues)];
			$edit 		=	true;
		} 
		else {
			$dataValues	=	$_POST['form']['base'];
			$add 		=	true;
		}
		$highlights	=	$_POST['form']['highlights'];
		$inclusions	=	$_POST['form']['inclusions'];
		$exclusions	=	$_POST['form']['exclusions'];
		$faqs		=	$_POST['form']['faqs'];
		$editable	=	!empty($_POST['form']['language']) && $_POST['form']['language'] != 'EN' ? false : true;
	}
} else if(isset($_GET['delete'])) {
	
	//Zinreet  commented this line to adapt new return from getTours
	//  $dataValues	=	$object->getTours($_GET['delete']);
	$toursResult		=	$object->getTours($_GET['delete']);
	$dataValues		=	$toursResult['data'];

	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	
	//Zinreet  commented this line to adapt new return from getTours
	//  $dataValues	=	$object->getTours($_POST['delete']);
	$toursResult		=	$object->getTours($_POST['delete']);
	$dataValues		=	$toursResult['data'];

	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deleteTour($_POST['delete']);
	header("location: tours?dconfirm=".$dataValues['TourID'].'+-+'.$dataValues['TourName']);
} else if (isset($_GET['clone'])) {
    $tourIDs    =   $object->getTourCodes();
    $clone      =   true;
} else if (isset($_POST['clone']['clone'])) {
    $oldTourID  =   $_POST['clone']['oldTourID'];
    $newTourID  =   strtoupper($_POST['clone']['newTourID']);
    $object->cloneTour($oldTourID, $newTourID);
    header("location: tours?edit=" . $newTourID);
} else {
	$keywords		=	$object->getKeywords();

	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	
	//Zinreet; Updated this
	// $data = $object->getTours(NULL, $extraGET);
	$returnedTours	=	$object->getTours(NULL, $extraGET);
	// debug($returnedTours);

	$data = $returnedTours['data'];
	//Zinreet: Commented out the following line to avoid error
	// $pageCount	=	$object->getTotalRowCount(); 
	$pageCount	=	$returnedTours['total_rows'];

	$numofPages	=	ceil($pageCount/$extraGET['perPage']);
	$view	=	true;
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Tours";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>