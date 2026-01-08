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

if(isset($_GET['view'])) {
	$dataValues	=	$object->getBookings($_GET['view']);
	$dataValues	=	$dataValues[$_GET['view']];
	$mainTraveller	=	array(
		'First Name'		=>	$dataValues['FirstName'],
		'Last Name'			=>	$dataValues['LastName'],
		'Phone'				=>	$dataValues['Phone'],
		'Email'				=>	$dataValues['Email'],
		'Travel Insurance'	=>	$dataValues['TravelInsurance'],
		'Flight'			=>	$dataValues['Flight'],
		'IP Address'		=>	$dataValues['IPAddress'],
		'GACID'				=>	$dataValues['GACID'],
		'GCLID'				=>	$dataValues['GCLID'],
	);
	
	
	$view =	true;
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$allUserData	=	$object->getBookings(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Online Bookings";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>