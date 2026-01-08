<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();

$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/resource/pdf/';
$target_dir		=	'https://' . $_SERVER['SERVER_NAME'].'/images/resource/pdf/';

$scan_dir_thumb			=	$_SERVER['DOCUMENT_ROOT'].'/images/resource/thumbnail/';
$target_dir_thumb		=	'https://' . $_SERVER['SERVER_NAME'].'/images/resource/thumbnail/';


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
	$regions	=	$object->getRegion();
	$add	=	true;
} else if(isset($_GET['edit'])) {
	$regions	=	$object->getRegion();
	$dataValues	=	$object->getAgentFlyers($_GET['edit']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$edit 	=	true;
} else if(isset($_POST['form'])) {
	$required	=	array('MaterialTitle');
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

	// check if files for pdf and thumbnail are set
	if($_FILES['mainImage']['size'] == 0 && !(isset($_POST['form']['id']))){
		$valid = false;
		$mainImageError	= true;
	}
	if($_FILES['Thumbnail']['size'] == 0 && !(isset($_POST['form']['id']))){
		$valid = false;
		$ThumbnailError	= true;
	}
	
	if(isset($_FILES['mainImage'])) {
		$_POST['form']['flyerImage']	=	$_FILES['mainImage'];
	}
	
	if(isset($_FILES['Thumbnail'])) {
		$_POST['form']['thumbsImage']	=	$_FILES['Thumbnail'];
	}

	if($valid) {
		$id	=	$object->updateAgentFlyers($_POST['form']);
		header("location: agent-flyer-materials&edit=$id&success");
	} else {
		if(isset($_POST['form']['id'])) {
			$regions	=	$object->getRegion();
			$dataValues	=	$object->getAgentFlyers($_POST['form']['id']);
			$dataValues	=	$dataValues[array_key_first($dataValues)];
			$edit 	=	true;
		} else {
			$add 	=	true;	
		}
		
	}
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getAgentFlyers($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getAgentFlyers($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deleteAgentFlyers($_POST['delete']);
	header("location: agent-flyer-materials&dconfirm=".$dataValues['MaterialTitle']);
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$data	=	$object->getAgentFlyers(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
	
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Agent Flyer Materials";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>