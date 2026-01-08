<?php
$region = $province = $destination = $tour = false;
$add = $edit = $view = $delete = $deleteConfirm = false;

if($_GET['type'] == "province") $province = true;
else if($_GET['type'] == "destination") $destination = true;
else if($_GET['type'] == "tour") $tour = true;
else $region = true;

if($region){
    $dataValues   =   $object->getRegion();

}else if($province){

}else if($tour){

}else if($destination){

}

if($add){

}else if($edit){
    
}else{
    
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Discounts";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');

?>