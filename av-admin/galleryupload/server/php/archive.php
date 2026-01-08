<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


	require ($_SERVER['DOCUMENT_ROOT'].'/av-admin/class/DB.php');
	require ($_SERVER['DOCUMENT_ROOT'].'/av-admin/includes/config.php');
	/*$object = new TourSearch();
	$ImageID	=	$_GET['q'];
	$status		=	$object->run("SELECT `archive` FROM `gallery_image` WHERE `ImageID`='$ImageID'");
	$status		=	$status[0];
	$archivestatus	=	($status['archive']=='N')?'Y':'N';
	
	$object->run("UPDATE `gallery_image` set `archive`='$archivestatus' WHERE `ImageID`='$ImageID'");
	
	echo '<a href="../../?country=36">Deleted Image, Click here to go back</a>'; */
?>