<?php 
$metaTitleDefault = $webDetails['base']['WebsiteName'];
$metaTitle = (isset($metaTitles[$pageName]) && !empty($metaTitles[$pageName]))? $metaTitles[$pageName]: $metaTitleDefault;
				
$metaDescriptionDefault = $webDetails['base']['MetaDescription'];
$metaDescription = (isset($metaDescriptions[$pageName]) && !empty($metaDescriptions[$pageName]))? $metaDescriptions[$pageName] : $metaDescriptionDefault;
						
$metaKeywordDefault = $webDetails['base']['MetaDescription'];
$metaKeyword = (isset($metaKeywords[$pageName]) && !empty($metaKeywords[$pageName]))? $metaKeywords[$pageName] : $metaKeywordDefault;
?>