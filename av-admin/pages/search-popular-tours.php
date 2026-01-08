<?php
$edit = false;

if (isset($_POST['form'])) {
    $newSearchPopularTours   =   $_POST['form']['searchPopularTours'];
    $saved        =   $object->updateSearchPopularTours($newSearchPopularTours);
}

$searchPopularTours  =   $object->getSearchPopularTours();

if (isset($_GET['edit'])) {
    $edit = true;
    
    //Zinreet  commented this line to adapt new return from getTours
	// $toursRaw   =   $object->getTours(NULL, array('noArchive' => ""));

	$toursResult		=	$object->getTours(NULL, array('noArchive' => ""));
	$toursRaw		=	$toursResult['data'];
    
    $allTours   =   array_diff_key($toursRaw, $searchPopularTours);
}

// defines meta
$bodyName	= "search-popular-tours";

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "On Serach Popular Tours";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>