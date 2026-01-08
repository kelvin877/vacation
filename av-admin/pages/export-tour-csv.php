<?php 
if(in_array('ViewTourApi', $userData['Permissions'])){
    if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
    $monetaryCollection	=	$object->getCurrency(NULL, $extraGET);
    $tourTypes          =   $object->getTourType(); 
}else{
    $pageContent[0]    =   "error-404.php";
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Export Tour CSV";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');

?>