<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();

$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/keyword/';
$target_dir		=	'https://' . $_SERVER['SERVER_NAME'].'/images/keyword/';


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
	$add		=	true;
	$editable	=	true;
} else if(isset($_GET['edit'])) {
	$regions	=	$object->getRegion();
	$dataValues	=	$object->getKeywords($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : $_POST['language']));
	if ($dataValues !== false) {
		$dataValues	=	$dataValues[array_key_first($dataValues)];
	}
	if ($dataValues === false && isset($_GET['language']) && $_GET['language'] != 'EN') {
		$originalData	=	$object->getKeywords($_GET['edit']);
		if ($originalData !== false) {
			$originalData	=	$originalData[array_key_first($originalData)];
		}
	}
	$edit 		=	true;
	$editable	=	isset($_GET['language']) && $_GET['language'] != 'EN' ? false : true;
} else if(isset($_POST['form'])) {
	$required	=	array('KeywordName');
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
	
	if(isset($_FILES['tourImage'])) {
		$_POST['form']['image1']	=	$_FILES['tourImage'];
	}
	if(isset($_FILES['tourMap'])) {
		$_POST['form']['image2']	=	$_FILES['tourMap'];
	}
	if(isset($_FILES['mainImage'])) {
		$_POST['form']['image3']	=	$_FILES['mainImage'];
	}
	if(isset($_FILES['thumbnail'])) {
		$_POST['form']['image4']	=	$_FILES['thumbnail'];
	}
	if(isset($_FILES['thumbnailtwo'])) {
		$_POST['form']['image5']	=	$_FILES['thumbnailtwo'];
	}
	
	if($valid) {
		$extra	=	array(
			'language'		=>	!empty($_POST['language']) ? $_POST['language'] : NULL,
			'originalID'	=>	!empty($_POST['originalID']) ? $_POST['originalID'] : NULL
		);
		$id	=	$object->updateKeyword($_POST['form'], $extra);
		header("location: keywords?edit=$id&success" . (!empty($_POST['language']) ? "&language=" . $_POST['language'] : ""));
	} else {
		$regions	=	$object->getRegion();
		if(isset($_POST['form']['id'])) {
			$dataValues	=	$object->getKeywords($_POST['form']['id']);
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
	$dataValues	=	$object->getKeywords($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getKeywords($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deleteKeyword($_POST['delete']);
	header("location: keywords?dconfirm=".$dataValues['KeywordName']);
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$data	=	$object->getKeywords(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
	
}
// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Keywords";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>