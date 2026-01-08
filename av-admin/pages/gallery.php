<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();

$searchArray	=	array();
if(isset($_GET['tour'])) {
	$searchArray['tour']	=	$_GET['tour'];
}
if(isset($_GET['place'])) {
	$searchArray['place']	=	$_GET['place'];
}
if(isset($_GET['faID'])) {
	$searchArray['faID']	=	$_GET['faID'];
}
if(isset($_GET['edit'])) {
	$searchArray['edit']	=	$_GET['edit'];
}

$currentLoc			=	array_key_first($searchArray);
$currentSelection	=	$searchArray[$currentLoc];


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
	$data	=	$object->getGallery($searchArray, $extraGET);
	$add	=	true;
} else if(isset($_GET['edit'])) {
	$data		=	$object->getGallery($searchArray, $extraGET);
	$dataValues	=	$object->getGallery(array('edit'=>$_GET['edit']));
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$edit 	=	true;
} else if(isset($_POST['form'])) {
	$required	=	array('VideoName', 'VideoUrl');
	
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
	
	if($valid) {
		if(isset($_FILES['form'])) { //add the image
			$id	=	$object->uploadGallery($_POST['form'], $_FILES['form']);
		} else { //edit the image
			$object->updateGallery($_POST['form']);
			if(isset($_POST['form']['place'])) {
				$id	=	'&edit='.$_POST['form']['id']."&place=".$_POST['form']['place'];
			} else if(isset($_POST['form']['place'])) {
				$id	=	'&edit='.$_POST['form']['id']."&tour=".$_POST['form']['tour'];
			} else {
				$id	=	'&edit='.$_POST['form']['id']."&faID=".$_POST['form']['faID'];
			}
		}
		header("location: gallery$id&success");
	} else {
		if(isset($_POST['form']['id'])) {
			$dataValues	=	$object->getGallery($_POST['form']['id']);
			$dataValues	=	$dataValues[array_key_first($dataValues)];
			$edit 	=	true;
		} else {
			$add 	=	true;	
		}
		
	}
} else if(isset($_GET['delete'])) {
	$data		=	$object->getGallery($searchArray, $extraGET);
	$dataValues	=	$object->getGallery(array('edit'=>$_GET['delete']));
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$data		=	$object->getGallery($searchArray, $extraGET);
	$dataValues	=	$object->getGallery(array('edit'=>$_POST['delete']));
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deleteGallery($_POST['delete']);
	
	$original_LINK	=	explode('.',$dataValues['Link']);
	
	if(isset($_GET['tour'])) {
		header("location: gallery&dconfirm=".$original_LINK[0]."&tour=".$_GET['tour']);
	}
	if(isset($_GET['place'])) {
		header("location: gallery&dconfirm=".$original_LINK[0]."&place=".$_GET['place']);
	}
	if(isset($_GET['faID'])) {
		header("location: gallery&dconfirm=".$original_LINK[0]."&faID=".$_GET['faID']);
	}
	
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	
	$data	=	$object->getGallery($searchArray, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
	
}
// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Gallery";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>