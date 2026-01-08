<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;
$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();


$teamIDArray 	=	array(
									'1'	=>	'Executive_Team',
									'2'	=>	'Sales_and_marketing_team',
									'3'	=>	'Management_team_member',
									'4'	=>	'Operation_and_reservation_staff',
									'5'	=>	'Tour_directors_and_drive_guides',
								);

$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/';
$target_dir		=	'http://' . $_SERVER['SERVER_NAME'].'/images/';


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
	$location	=	$object->getContactLocation();
	$team	=	$object->getTeam();
	$add	=	true;
} else if(isset($_GET['edit'])) {
	$location	=	$object->getContactLocation();
	$team	=	$object->getTeam();
	$dataValues	=	$object->getLocalContact($_GET['edit']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$edit 	=	true;
} else if(isset($_POST['form'])) {
	$required	=	array('LcName','LcPosition','Email');
	foreach($_POST['form'] as $key => $value){		// extract _POST and check if empty
		${$key . "Error"} = NULL;			// set error variables to NULL
		$$key	= $_POST['form'][$key];
		if (in_array($key, $required) && empty($$key)){		// if no entry for required field
			if(isset($_POST['form']['id']) && empty($Password) && $key=="Password") continue;
			$$key				= NULL;				// set form variable to NULL (default)
			${$key . "Error"}	= "Required";		// set error variable equal Required
		}
	}
	$pattern	= '/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,6}$/i';
	$Email		= strtolower($Email);
	$EmailError = (!preg_match($pattern, $Email))? "Invalid" : NULL;
	foreach($_POST['form'] as $key => $value){		// check error variables
		if(!is_null(${$key . "Error"})){		// if all error variables NOT equal NULL
			$valid = false;
			break;
		}
		$valid = true;
	}
	
	if(isset($_FILES['mainImage'])) {
		$_POST['form']['lcImage']	=	$_FILES['mainImage'];
	}
	
	if($valid) {
		$id	=	$object->updateLocalContact($_POST['form']);
		header("location: local-contacts&edit=$id&success");
	} else {
		if(isset($_POST['form']['id'])) {
			$dataValues	=	$object->getLocalContact($_POST['form']['id']);
			$dataValues	=	$dataValues[array_key_first($dataValues)];
			$edit 	=	true;
		} else {
			$add 	=	true;	
		}
		
	}
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getLocalContact($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete =	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getLocalContact($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deleteLocalContact($_POST['delete']);
	header("location: local-contacts&dconfirm=".$dataValues['Name']);
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$allUserData	=	$object->getLocalContact(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Local Contacts";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>