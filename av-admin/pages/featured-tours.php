<?php
$edit = false;

if (isset($_POST['form'])) {
    $newFeaturedTours   =   $_POST['form']['featuredTours'];
    $saved        =   $object->updateFeaturedTours($newFeaturedTours);
}

$featuredTours  =   $object->getFeaturedTours();

if (isset($_GET['edit'])) {
    $edit = true;
    
    //Zinreet  commented this line to adapt new return from getTours
	// $toursRaw   =   $object->getTours(NULL, array('noArchive' => ""));

	$toursResult		=	$object->getTours(NULL, array('noArchive' => ""));
	$toursRaw		=	$toursResult['data'];

    $allTours   =   array_diff_key($toursRaw, $featuredTours);
}

// defines meta
$bodyName	= "featured-tours";

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Featured Tours";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>