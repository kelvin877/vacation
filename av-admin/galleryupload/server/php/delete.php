<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


if(isset($_GET['refresh']) && $_GET['refresh']==1) {
	require ($_SERVER['DOCUMENT_ROOT'].'/av-admin/class/DB.php');
	require ($_SERVER['DOCUMENT_ROOT'].'/av-admin/includes/config.php');

	$CountryID=$_GET['q'];
	$ImageName=$_GET['p'];
	unlink($_SERVER['DOCUMENT_ROOT'].'/images/gallery/'.$CountryID.'/large/'.$ImageName);
	unlink($_SERVER['DOCUMENT_ROOT'].'/images/gallery/'.$CountryID.'/thumbnail/'.$ImageName);
	unlink($_SERVER['DOCUMENT_ROOT'].'/images/gallery/'.$CountryID.'/print_response/'.$ImageName);
	unlink($_SERVER['DOCUMENT_ROOT'].'/images/gallery/'.$CountryID.'/'.$ImageName);
	
	$deleteimages = $object->run("DELETE from `gallery_image` WHERE `link`='$ImageName'");
	
	echo "<a href='../../?country=$CountryID'>Deleted Image, Click here to go back</a>";
} else {
	header('location: delete.php?q='.$_GET['q'].'&p='.$_GET['p'].'&refresh=1');	
}

?>