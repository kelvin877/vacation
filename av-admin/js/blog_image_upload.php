<?php
// Set the upload folder's path
$imageFolder    =   'images/blogs/content/';
$uploadPath     =   '/home/anders96/public_html/';

// Don't attempt to process the upload on an OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    return;
}

reset($_FILES);
$temp   =   current($_FILES);
if (is_uploaded_file($temp['tmp_name'])) {
    // Sanitize Input
    if (preg_match("/([^\w\s\d\-_~,;:\[\]\(\).])|([\.]{2,})/", $temp['name'])) {
        header("HTTP/1.1 400 Invalid file name.");
        return;
    }
    // Verify file extension
    if (!in_array(strtolower(pathinfo($temp['name'], PATHINFO_EXTENSION)), array("jpg", "png", "jpeg"))) {
        header("HTTP/1.1 400 Invalid extension.");
        return;
    }
    // Accept upload if there was no origin
    $filetowrite    =   $imageFolder . $temp['name'];
    move_uploaded_file($temp['tmp_name'], $uploadPath . $filetowrite);
    // Determine the base URL
    $baseurl        =   "https://www.andersonvacation.com/";
    // Respond to the successful upload with JSON
    echo json_encode(array('location' => $baseurl . $filetowrite));
}
else {
    // Notify editor that the upload failed
    header("HTTP/1.1 500 Server Error");
}
?>