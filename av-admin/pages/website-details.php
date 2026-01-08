<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;



if(isset($_POST['form'])) {
	
	$required	=	array('WebsiteName','MetaDescription','MetaKeywords','PrimaryEmailContact','SalesEmailContact','Phone');
	
	 if(is_allowed('EditUserGod')) {
	if(!isset($_POST['form']['base']['PaymentActive'])) {  // Added Oct 18 2022 via Rsoe
		$_POST['form']['base']['PaymentActive']='N';
	} else {
		$_POST['form']['base']['PaymentActive']='Y';
	}
	 }
	 
	 if(is_allowed('DisableOnlineBooking')) {
	if(!isset($_POST['form']['base']['DisableOnlineBooking'])) {  // Added Mar 25 2024 
		$_POST['form']['base']['DisableOnlineBooking']='N';
	} else {
		$_POST['form']['base']['DisableOnlineBooking']='Y';
	}
	 }
	
	foreach($_POST['form']['base'] as $key => $value){		// extract _POST and check if empty
		${$key . "Error"} = NULL;			// set error variables to NULL
		$$key	= $_POST['form']['base'][$key];
		if (in_array($key, $required) && empty($$key)){		// if no entry for required field
			$$key				= NULL;				// set form variable to NULL (default)
			${$key . "Error"}	= "Required";		// set error variable equal Required
		}
	}
	
	$pattern	= '/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,6}$/i';
	$PrimaryEmailContact		= strtolower($PrimaryEmailContact);
	$PrimaryEmailContactError = (!preg_match($pattern, $PrimaryEmailContact))? "Invalid" : NULL;
	$SalesEmailContact		= strtolower($SalesEmailContact);
	$SalesEmailContactError = (!preg_match($pattern, $SalesEmailContact))? "Invalid" : NULL;
	
	foreach($_POST['form']['base'] as $key => $value){		// check error variables
		if(!is_null(${$key . "Error"})){		// if all error variables NOT equal NULL
			$valid = false;
			break;
		}
		$valid = true;
	}
	if($valid) {
		$result	=	$object->updateWebsiteDetails($_POST['form']['base'],$_POST['webDetails']['Country']);
		header("location: website-details&success");
	} else {
		$view 	=	true;	
		
	}
	
	
	
}
$data			=	$object->getCurrency(NULL);
$dataValues		=	$object->getWebsiteDetails();
$colors			=	$object->getColors();
$view	=	true;



// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Website Details";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>