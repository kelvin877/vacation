<?php
$tourList   =   array("'BRED'", "'BRWB'", "'ILRA'", "'MMES'", "'HAGW'", "'13MC'", "'9RPG'", "'10OQT'", "'10RWE'");
$tours      =   $object->getSpecificTourWidget($_SESSION['DepartureCountry'], $tourList);

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Spring Sale Terms & Conditions';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>