<?php 
if ($_SESSION['LoggedStatus']['Stat'] === true) {
	header('location: home');
}
if(isset($_POST['login']['username'])) {
	$loginSuccess	=	$users->login($_POST['login']);
	if($loginSuccess) {
		header('location: '.$_POST['login']['prevPage']);
	} else {
		$error=true;
	}
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Log In";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>