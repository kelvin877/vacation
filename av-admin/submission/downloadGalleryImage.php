<?php
// Require some files
require_once($_SERVER['DOCUMENT_ROOT'] . '/av-admin/includes/config.php');
// Check for the appropriate GET data and set them to variables
$imageType  =   !empty($_GET['imageType']) ? $_GET['imageType'] : NULL;
$id         =   !empty($_GET['id']) ? $_GET['id'] : NULL;
$imageName  =   !empty($_GET['imageName']) ? $_GET['imageName'] : NULL;
// Set up the file path using these variables
if (!empty($imageType) && !empty($id) && !empty($imageName)) {
    $filePath   =   $_SERVER['DOCUMENT_ROOT'] . '/images/gallery/' . $imageType . '/' . $id . '/' . $imageName;
}
// Check if the file path is set
if (!empty($filePath)) {
    // Check if the file actually exists
    if (file_exists($filePath) && is_readable($filePath)) {
        // Get the width and height of the source file
        list($width, $height)   =   getimagesize($filePath);
        // Generate a blank slate for the new file with the original width and height
        $image  =   imagecreatetruecolor($width, $height);
        // Create the image from the source file
        $source =   imagecreatefromjpeg($filePath);
        // Get the image credit from the DB
        $query  =   "SELECT ImageCredit FROM gallery_image WHERE ";
        if ($imageType == 'region') {
            $query  .=  "RegionID";
        }
        else if ($imageType == 'destination') {
            $query  .=  "DestinationID";
        }
        else if ($imageType == 'places') {
            $query  .=  "PlaceID";
        }
        else if ($imageType == 'tours') {
            $query  .=  "TourID";
        }
        else if ($imageType == 'featured-activities') {
            $query  .=  "FaID";
        }
        $query          .=  " = '$id' AND Link = '$imageName'";
        $imageCredit    =   "Photo by " . $object->run($query)[0]['ImageCredit'];
        // Put the image in the blank slate
        imagecopy($image, $source, 0, 0, 0, 0, $width, $height);
        // Draw text on the image for the credit
        if (!empty($imageCredit)) {
            // Set the height for the text on the image
            $textWidth  =   ceil(imagesx($image) / 50);
            $textHeight =   ceil(imagesy($image) * 0.95);
            $textSize   =   ceil(imagesx($image) / 128);
            // Create white color for writing text
            $white  =   imagecolorallocate($image, 255, 255, 255);
            // Grab the font
            $font   =   FONT_PATH . 'Roboto-Medium.ttf';
            // Add the text
            imagettftext($image, $textSize, 0, $textWidth, $textHeight, $white, $font, $imageCredit);
        }
        // Set up headers
        header('Content-Type: image/jpeg');
        header('Content-Disposition: attachment; filename=' . $imageName);
        // Output the image
        imagejpeg($image);
        // Free up memory
        imagedestroy($image);
        imagedestroy($source);
    }
}
?>