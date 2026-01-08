<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;


$dataValues		=	$object->getDefaultDeposit();
$view	=	true;

if(isset($_POST['form'])) {
	
	$required	=	array('DefaultDepositValue');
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
	
	if(!isset($_POST['form']['OverrideEscorted'])) { $_POST['form']['OverrideEscorted']='N'; }
	if(!isset($_POST['form']['OverrideCustom'])) { $_POST['form']['OverrideCustom']='N'; }
	
	if($valid) {
		$result	=	$object->updateDefaultDeposit($_POST['form']);
		header("location: deposits&success");
	} else {
		$view 	=	true;	
		
	}
	
	
	
}



// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Deposits";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>