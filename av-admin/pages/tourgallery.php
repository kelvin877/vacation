<?php


//$testing	=	$object->flipTourID();


$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	$errorocccured	=	false;
$valid	=	NULL;





// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Gallery edit for ".$_GET['edit'];
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>