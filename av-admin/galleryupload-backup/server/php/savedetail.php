<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


	require ($_SERVER['DOCUMENT_ROOT'].'/av-admin/class/DB.php');
	require ($_SERVER['DOCUMENT_ROOT'].'/av-admin/includes/config.php');
	/*$object = new TourSearch();
	
	
	$ImageName	=	$_POST['s'];
	$LocationID	=	$_POST['q'];
	$caption	=	trim($_POST['p']);
	$order		=	trim($_POST['o']);
	$copyright	=	trim($_POST['c']);
	$soptions	=	explode(',',$_POST['r']);
	
	$ImageData	=	$object->run("SELECT `ImageID`,`copyright`,`CountryID` FROM `gallery_image` WHERE `link`='$ImageName'");
	
	$locationIDsave	=	($LocationID!=0)?"`LocationID`='$LocationID'":"`LocationID`=NULL";
	$captionSave	=	(!empty($caption))?"`caption`='$caption'":"`caption`=NULL";
	$copyrightSave	=	(!empty($copyright))?"`copyright`='$copyright'":"`copyright`=NULL";
	$orderSave		=	(!empty($order))?"`ImageOrder`='$order'":"`ImageOrder`=NULL";
	
	$object->run("UPDATE `gallery_image` set $captionSave,$locationIDsave,$copyrightSave,$orderSave WHERE `link`='$ImageName'");

	$copyrightData	=	$ImageData[0]['copyright'];
	$ImageID		=	$ImageData[0]['ImageID'];
	$CountryID		=	$ImageData[0]['CountryID'];
	
	//if($copyrightData!=$copyright) {
		unlink($_SERVER['DOCUMENT_ROOT'] . "/images/gallery/$CountryID/large/$ImageName");
		unlink($_SERVER['DOCUMENT_ROOT'] . "/images/gallery/$CountryID/OGAlarge/$ImageName");
		$file=$_SERVER['DOCUMENT_ROOT'] . "/images/gallery/$CountryID/$ImageName";
		if(!file_exists($_SERVER['DOCUMENT_ROOT'] . "/images/gallery/$CountryID/OGAlarge/")) {
			mkdir($_SERVER['DOCUMENT_ROOT'] . "/images/gallery/$CountryID/OGAlarge/", 0777, true);
		}
		list($width, $height) = getimagesize($file);
		$ratio		=	$width/$height;
		if($ratio>=1) {
			$newwidth	=	'1024';
			$newheight	=	$newwidth/$ratio;
		} else {
			$newheight	=	'1024';
			$newwidth	=	$newheight*$ratio;
		}
		$OGAtmpimg = 	$im 	= imagecreatetruecolor($newwidth, $newheight);
		$source = @imagecreatefromjpeg($file);
		$stamp 	= @imagecreatefromjpeg($_SERVER['DOCUMENT_ROOT'].'/vita-nova/images/aa-logo.jpg');
		$OGAstamp = @imagecreatefromjpeg($_SERVER['DOCUMENT_ROOT'].'/vita-nova/images/oga-logo.jpg');
		$marge_right = 20;
		$marge_bottom = 20;
		$sx = imagesx($stamp);
		$sy = imagesy($stamp);
		// Create the image
		imagecopyresized($im, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
		imagecopyresized($OGAtmpimg, $im, 0, 0, 0, 0, $newwidth, $newheight, $widths, $heights );
		imagecopy($im, $stamp, imagesx($im) - $sx - $marge_right, imagesy($im) - $sy - $marge_bottom, 0, 0, imagesx($stamp), imagesy($stamp));
		// Create some colors
		$white = imagecolorallocate($im, 255, 255, 255);
		$grey = imagecolorallocate($im, 68, 68, 68);
		$black = imagecolorallocate($im, 0, 0, 0);
		// The text to draw
		if(!empty($copyright)) {
			$textheight	=	imagesy($im) - $sy+22;
			$text = "Photo by $copyright";
			$text	=strtoupper($text);
			// Replace path by your own font path
			$font = $_SERVER['DOCUMENT_ROOT'].'/fonts/monofont.ttf';
			// Add some shadow to the text
			imagettftext($im, 17, 0, 49, $textheight+1, $grey, $font, $text);
			imagettftext($im, 17, 0, 51, $textheight-1, $grey, $font, $text);
			// Add the text
			imagettftext($im, 17, 0, 50, $textheight, $white, $font, $text);
			
			
			imagettftext($OGAtmpimg, 17, 0, 49, $textheight+1, $grey, $font, $text);
			imagettftext($OGAtmpimg, 17, 0, 51, $textheight-1, $grey, $font, $text);
			// Add the text
			imagettftext($OGAtmpimg, 17, 0, 50, $textheight, $white, $font, $text);
		}
		imagejpeg($im,$_SERVER['DOCUMENT_ROOT'] . "/images/gallery/$CountryID/large/$ImageName",64);
		imagecopy($OGAtmpimg, $OGAstamp, imagesx($OGAtmpimg) - $sx - $marge_right, imagesy($OGAtmpimg) - $sy - $marge_bottom, 0, 0, imagesx($OGAstamp), imagesy($OGAstamp));
		imagejpeg($OGAtmpimg,$_SERVER['DOCUMENT_ROOT'] . "/images/gallery/$CountryID/OGAlarge/$ImageName",64);
		imagedestroy($im);
		imagedestroy($OGAtmpimg);
	//}
	
	$object->run("DELETE from gallery_exceptions where ImageID='$ImageID'");
	if(count($soptions)>0) {
		foreach($soptions as $values) {
			if(empty($values))continue;
			$query = "INSERT INTO `gallery_exceptions` (`id`, `TourID`, `ImageID`) VALUES (NULL, '$values', '$ImageID');";
			$object->run($query);
		}
	} */
?>