<?php
 // defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Ways To Travel';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;

$controllerFile = CONTROLLER_PATH . $pageName . '.php';
if(file_exists($controllerFile)) {
    require_once($controllerFile);
}


loadThemePage($pageName, $pageContent);
?>