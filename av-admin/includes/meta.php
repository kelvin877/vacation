<?php 
$metaTitleDefault = 'Anderson Vacations';
$metaTitle = (isset($metaTitles[$pageName]) && !empty($metaTitles[$pageName]))? $metaTitles[$pageName].' | '.$metaTitleDefault : $metaTitleDefault;
				
$metaDescriptionDefault = 'Anderson Vacations';
$metaDescription = (isset($metaDescriptions[$pageName]) && !empty($metaDescriptions[$pageName]))? $metaDescriptions[$pageName] : $metaDescriptionDefault;
						
$metaKeywordDefault = 'Anderson Vacations';
$metaKeyword = (isset($metaKeywords[$pageName]) && !empty($metaKeywords[$pageName]))? $metaKeywords[$pageName] : $metaKeywordDefault;
?>