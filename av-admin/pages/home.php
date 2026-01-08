<?php 
$userData	=	$users->userData($_SESSION['LoggedStatus']['ID']);
$userData	=	$userData[array_key_first($userData)];


if(isset($_GET['gadmin'])) {
	$sendDetails	=	array(
							'apitype'	=>	'searchTourForAV',
						);
	$southAmerica	=	curlExec($sendDetails);
	//print_r($southAmerica);
	echo 'count America: '.count($southAmerica).'<br />';
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= NULL;
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>