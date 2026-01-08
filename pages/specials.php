<?php 

// $specialEscorted = $object->getSpecials(2);
// $specialIndependent = $object->getSpecials(1);
// $specialBoth   = $object->getSpecials(3);
$specialsList   =   $object->getSpecials();

if(count($specialsList) == 0){ // 404 error 
    $notFound	=	true;
    // Redirect_404();
}

if (isset($_GET['admin'])) $specialsList    =   NULL;

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Specials';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>