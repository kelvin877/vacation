<?php
/*
    ADD OR EDIT POPULAR TOURS FOR REGION AND DESTINATION
    Mijeong Lee 07/11/2019
*/

$nothingSelected;
$currentType = array();

if(isset($_GET['region'])){ //get tours based on region
    $region		=	$object->getRegionByName($_GET['region'], 'rPage'); //get region
    foreach($region AS $rkey => $rvalue){
        $searchQueries		=	array(
            'region'=>$region[$rkey]['RegionName']
        );
        $currentType['region']     =   $region[$rkey]['RegionID'];
    }
}else if(isset($_GET['destination'])){ //get tours based on destination
    $destination    =   $object->getDestinationByName($_GET['destination']);

    $currentType['destination']	=	array_key_first($destination);
    foreach($destination AS $dkey => $dvalue){
        $searchQueries		=	array(
            'destination' => $destination[$dkey]['DestinationName']
        );
    }
}else if(isset($_GET['province'])){ //get tours based on province
    $province   =   $object->getProvinceByName($_GET['province']);

    $currentType['province']  = array_key_first($province);
    foreach($province AS $pkey => $pvalue){
        $searchQueries      =   array(
            'province'  => $province[$pkey]['ProvinceName']
        );
    }
}else if(isset($_GET['place'])){
    $place  =   $object->getPlaceByName($_GET['place']);

    $currentType['place']   =   array_key_first($place);
    foreach($place as $pkey => $pvalue){
        $searchQueries  =   array(
            'place' =>  $place[$pkey]['PlaceName']
        );
    }
}
else if(isset($_GET['keywordlocations'])){
    $keywordlocations  =   $object->getKeywordLocByName($_GET['keywordlocations']);
    $currentType['keywordlocations']   =   array_key_first($keywordlocations);
    foreach($keywordlocations as $kkey => $kvalue){
        $searchQueries  =   array(
            'keywordlocations' =>  $keywordlocations[$kkey]['KeywordsLocationsName'],
			"Region"         => (!empty($keywordlocations[$kkey]['RegionIDs']))? $keywordlocations[$kkey]['RegionIDs'] : "",
            "Destination"    => (!empty($keywordlocations[$kkey]['DestinationIDs']))? $keywordlocations[$kkey]['DestinationIDs'] : "",
            "Province"       => (!empty($keywordlocations[$kkey]['ProvinceIDs']))? $keywordlocations[$kkey]['ProvinceIDs'] : "",
            "Place"          => (!empty($keywordlocations[$kkey]['PlaceIDs']))? $keywordlocations[$kkey]['PlaceIDs'] : "",
            "Keyword"        => (!empty($keywordlocations[$kkey]['KeywordIDs']))? $keywordlocations[$kkey]['KeywordIDs'] : "",
			"TourType"       => (!empty($keywordlocations[$kkey]['TourTypeIDs']))? $keywordlocations[$kkey]['TourTypeIDs'] : ""
        );
		$keywordID	=	$kkey;
    }
}

//SAVE POPULAR TOURS
if(isset($_POST['form'])){
    $form = $_POST['form'];
    $getPopularTours = $form['populartours'];

    $result = $object->updatePopularTrips($getPopularTours, $currentType); //save popular trip
    $successfullySaved = (count($result) == 1)? true : false;
}

if(isset($_GET['region']) || isset($_GET['destination']) || isset($_GET['province']) || isset($_GET['place'])){
    //GET ALL TOURS & POPULAR TOURS
    $toursRAW	=	$object->searchTours($searchQueries);
    $popularTours   =   $object->getPopularTrips($currentType);

    $allTours = array();
    foreach($toursRAW as $tkey => $tvalue){
        if(!preg_match('/"'.preg_quote($tkey, '/').'"/i' , json_encode($popularTours))){ //Check if value is in multidimentional array
            $allTours[$tkey]    =   $tvalue;
        }
    }
}

if(isset($_GET['keywordlocations'])){
    //GET ALL TOURS & POPULAR TOURS
    $toursRAW	=	$object->searchToursForKeyword($searchQueries, $keywordID);
	// print_r($tourRAW);
    $popularTours   =   $object->getPopularTrips($currentType);

    $allTours = array();
    foreach($toursRAW as $tkey => $tvalue){
        if(!preg_match('/"'.preg_quote($tkey, '/').'"/i' , json_encode($popularTours))){ //Check if value is in multidimentional array
            $allTours[$tkey]    =   $tvalue;
        }
    }
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Popular Trip";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');

?>
