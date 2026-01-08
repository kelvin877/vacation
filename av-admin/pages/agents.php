<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;
$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();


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
	$country	=	$object->getCountry();
	$add	=	true;
} else if(isset($_GET['edit'])) {
	$location	=	$object->getContactLocation();
	$country	=	$object->getCountry();
	
	$dataValues	=	$object->getAgent($_GET['edit']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$edit 	=	true;
} else if(isset($_POST['form'])) {
	$required	=	array('AgentName','Username','Password','Email','PermissionID');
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
	if($valid) {
		$id	=	$object->updateAgent($_POST['form']);
		header("location: agents&edit=$id&success");
	} else {
		if(isset($_POST['form']['id'])) {
			$dataValues	=	$object->getAgent($_POST['form']['id']);
			$dataValues	=	$dataValues[array_key_first($dataValues)];
			$edit 	=	true;
		} else {
			$add 	=	true;	
		}
		
	}
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getAgent($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete =	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getAgent($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deleteAgent($_POST['delete']);
	header("location: agents&dconfirm=".$dataValues['AgentName']);
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$allUserData	=	$object->getAgent(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Agent";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>