<?php

if (!empty($_GET['language']) && $_GET['language'] != $_COOKIE['language']) {
    setcookie("language", $_GET['language'], time() + 86400, "/");
}
header('location: /');

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Select Language';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>