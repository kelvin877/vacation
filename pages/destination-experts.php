<?php 

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'destination-expert';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;

// require_once(TEMPLATE_PATH . 'destination-expert.php');


//Zinreet - Load page from theme folder instead of templates folder
//if file exists in theme folder, load it, otherwise load from templates folder 
// defines file for contents


 //check if Controller file exists with same name in Controllers directory
 $controllerFile = CONTROLLER_PATH . $pageName . '.php';
 if(file_exists($controllerFile)) {
     require_once($controllerFile);
 }

loadThemePage($pageName, $pageContent);
?>