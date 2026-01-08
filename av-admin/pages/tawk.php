<?php
if (!empty($_GET['delete'])) {
    $object->deleteTawkData($_GET['delete']);
    $deleteSuccess  =   true;
}

if (!empty($_GET['searchTerm']) && !empty($_GET['searchType'])) {
    $tawk   =   $object->getTawk($_GET['searchTerm'], $_GET['searchType']);
}
else {
    $tawk   =   $object->getTawk();
}
// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Tawk";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>