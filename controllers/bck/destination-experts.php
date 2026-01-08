<?php
$staffList          =   $object->getStaff();

$setting['metaTitle'] = $metaTitles[$pageName];
$setting['metaDescription'] = $metaDescriptions[$pageName];
$setting['metaKeyword'] = $metaKeywords[$pageName];

// Crousel Setting
$setting['carousel'] = true;


$pageContent = [
    'menuRegionList' => $menuRegionList, // Global Defined

    'staffList' => $staffList,   // Controller Defined
    'setting' => $setting,
];	// add sub-content
?>