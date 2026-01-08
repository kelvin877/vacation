<?php

$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	$errorocccured	=	false;
$valid	=	NULL;


// if(isset($_GET['edit'])) {
// 	$currencies		=	$object->getCurrency(NULL);
// 	$prices			=	$object->getDatePrices($_GET['edit']);
// 	$customPrices			=	$object->getDatePrices($_GET['edit'], 2);
	
// 	$edit 	=	true;
// } else if(isset($_POST['form'])) {
// 	$tourID	=	$object->updateDatePrices($_POST['form']);
// 	header('location: prices&edit='.$tourID.'&success');
// } else if(isset($_POST['cform'])) {
// 	$tourID	=	$object->updateDatePrices($_POST['cform'], 2);
// 	header('location: prices&edit='.$tourID.'&csuccess');
// }

if(isset($_GET['edit'])){ //edit prices
	$pricesInfo		=	$object->getDealsPrices($_GET['edit']);

	$dealsID		=	array_key_first($pricesInfo);
	$pricesInfo		=	$pricesInfo[$dealsID];

	$currencies		=	$object->getCurrency(NULL); //GET Currency data
	
	$edit			=	true;
}else if(isset($_POST['form'])){
	$dealsID		=	$_POST['form']['id']; //current edit id
	unset($_POST['form']['id']);

	$dealspricesID  =	$object->updateDealsPrices($_POST['form'], $dealsID);
	header('location: dealsprices&edit='.$dealsID.'&success');
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Deals Prices for ".$_GET['edit'];
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>