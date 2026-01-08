<?php
$staffList          =   $object->getStaff();

$setting['metaTitle'] = $metaTitles[$pageName];
$setting['metaDescription'] = $metaDescriptions[$pageName];
$setting['metaKeyword'] = $metaKeywords[$pageName];

// Crousel Setting
$setting['carousel'] = true;

// search functionality
$searchedTour	=	array();

// if(isset($_COOKIE['searchedTour']) && !empty($_COOKIE['searchedTour'])){
//     $st =   unserialize($_COOKIE['searchedTour']);
//     if(is_array($st) && count($st) > 0){
//         $st = array_reverse($st);
//         foreach($st as $svalue){
//             $searchParam = array();
//             $searchParam['search'] = $svalue;
//             $searchParam['TourID'] = true;
//             $currentTour = $object->searchTours($searchParam, $_SESSION['DepartureCountry']);
            


//             if(isset($currentTour) && count($currentTour)==1){
//                 $searchedTour[] = [
//                     'searchTerm' => $svalue,
//                     'TourFriendlyUrl' => $currentTour[$svalue]['TourFriendlyUrl']
//                 ];
//             }
//         }
//     }
// }

$pageContent = [
    'menuRegionList' => $menuRegionList, // Global Defined

    'hotKeywords' => $hotKeywords,
    'sh' => $_COOKIE['sh'],
    'searchedTour' => $searchedTour,

    'staffList' => $staffList,   // Controller Defined
    'setting' => $setting,
];	// add sub-content
?>