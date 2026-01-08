<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();

$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/special/banner/';
$target_dir		=	'http://' . $_SERVER['SERVER_NAME'].'/images/special/banner/';

$scan_dir_thumb		=	$_SERVER['DOCUMENT_ROOT'].'/images/special/thumbnail/';
$target_dir_thumb	=	'http://' . $_SERVER['SERVER_NAME'].'/images/special/thumbnail/';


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
	$specialsTypes	=	$object->getSpecialsType();
	$add	=	true;
} else if(isset($_GET['edit'])) {
	$specialsTypes	=	$object->getSpecialsType();
	$dataValues	=	$object->getSpecials($_GET['edit']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$edit 	=	true;
} else if(isset($_POST['form'])) {
	$required	=	array('SpecialName','SpecialDescription','SpecialsTC');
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
	
	if(isset($_POST['form']['SpecialsTypeID']) && $_POST['form']['SpecialsTypeID'] == 'others'){
		unset($_POST['form']['SpecialsTypeID']);
	}

	if(isset($_FILES['mainImage'])) {
		$_POST['form']['specialsImage']	=	$_FILES['mainImage'];
	}
	
	if($valid) {
		$id	=	$object->updateSpecials($_POST['form']);
		header("location: specials&edit=$id&success");
	} else {
		if(isset($_POST['form']['id'])) {
			$specialsTypes	=	$object->getSpecialsType();
			$dataValues	=	$object->getSpecials($_POST['form']['id']);
			$dataValues	=	$dataValues[array_key_first($dataValues)];
			$edit 	=	true;
		} else {
			$add 	=	true;	
		}
		
	}
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getSpecials($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getSpecials($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deleteSpecials($_POST['delete']);
	header("location: specials&dconfirm=".$dataValues['SpecialsName']);
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$data	=	$object->getSpecials(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
	
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Specials";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>