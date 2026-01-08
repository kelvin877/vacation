<?php 
$setting['metaTitle'] = $metaTitles[$pageName];
$setting['metaDescription'] = $metaDescriptions[$pageName];
$setting['metaKeyword'] = $metaKeywords[$pageName];

$setting['carousel'] = false;

$pageContent = [
    'menuRegionList' => $menuRegionList, // Global Defined
    'setting' => $setting,
];	// add sub-content
?>