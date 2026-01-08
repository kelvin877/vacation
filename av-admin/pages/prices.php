<?php
//$testing	=	$object->flipTourID();

$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	$errorocccured	=	false;
$valid	=	NULL;


if(isset($_GET['edit'])) {
	$currencies		=	$object->getCurrency(NULL);
	$prices			=	$object->getDatePrices($_GET['edit']);

	$customPrices		=	$object->getDatePrices($_GET['edit'], 2);

    $availabilities =   $object->getDatesAvailability($_GET['edit']);

    $removedPricingText =   $object->getRemovedPricingText($_GET['edit']);
	// print_r($customPrices);
	//get regions
	$regions		=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places			=	$object->getPlace();

	$edit 	=	true;

	if(isset($_POST['getDest'])){ //get dest based on places
		$regionID = $_POST['getDest'];

		$data = array();
		foreach($destinations as $dkey => $dvalue){
			if(in_array($regionID, $dvalue['RegionIDs'])){
				$data[$dkey]	=	$dvalue;
			}
		}
		echo json_encode($data);
		exit();
	}

	if(isset($_POST['getPlace'])){ //get place based on dest
		$destID	=	$_POST['getPlace'];

		$data	=	array();
		foreach($places as $pkey => $pvalue){
			if(in_array($destID, $pvalue['DestinationIDs'])){
				$data[$pkey]	=	$pvalue;
			}
		}

		echo json_encode($data);
		exit();
	}

	if(isset($_POST['getDataByPlace'])){ //get region & destination by placeID
		$startPlaceID = (isset($_POST['getDataByPlace']['startPlaceID']))? $_POST['getDataByPlace']['startPlaceID'] : '';
		$endPlaceID = (isset($_POST['getDataByPlace']['endPlaceID']))? $_POST['getDataByPlace']['endPlaceID'] : '';

		$data	=	array();
		// $data['regionList']		=	$regions;

		if(!empty($startPlaceID) && $startPlaceID !== "-"){ //get place list / dest / region
			//get region id by place
			$destID = $places[$startPlaceID]['DestinationIDs'][0];
			$regionID = $destinations[$destID]['RegionIDs'][0];

			$data['startPlace']['RegionID']			=	$regionID;
			$data['startPlace']['DestID']			=	$destID;

			//get dest list
			$destList = array();
			foreach($destinations as $dkey => $dvalue){ //get dest list from region
				if(in_array($regionID, $dvalue['RegionIDs'])){
					$destList[$dkey] = $dvalue;
				}
			}
			$data['startPlace']['DestList']		=	$destList;

			//get place list
			$placeList = array();
			foreach($places as $pkey => $pvalue){
				if(in_array($destID, $pvalue['DestinationIDs'])){
					$placeList[$pkey]	=	$pvalue;
				}
			}
			$data['startPlace']['PlaceList']	=	$placeList;
		}

		if(!empty($endPlaceID) && $endPlaceID !== "-"){ //get place list / dest / region
			//get region id 	
			$destID = $places[$endPlaceID]['DestinationIDs'][0];
			$regionID = $destinations[$destID]['RegionIDs'][0];

			$data['endPlace']['RegionID']	=	$regionID;
			$data['endPlace']['DestID']		=	$destID;

			//get dest list
			$destList = array();
			foreach($destinations as $dkey => $dvalue){ //get dest list from region
				if(in_array($regionID, $dvalue['RegionIDs'])){
					$destList[$dkey] = $dvalue;
				}
			}
			$data['endPlace']['DestList']	=	$destList;

			//get place list
			$placeList = array();
			foreach($places as $pkey => $pvalue){
				if(in_array($destID, $pvalue['DestinationIDs'])){
					$placeList[$pkey]	=	$pvalue;
				}
			}
			$data['endPlace']['PlaceList']	=	$placeList;
		}

		echo json_encode($data);
		exit();
	}

} else if(isset($_POST['form'])) {
	$tourID	=	$object->updateDatePrices($_POST['form']);
	header('location: prices&edit='.$tourID.'&success');
} else if(isset($_POST['cform'])) {
	$tourID	=	$object->updateDatePrices($_POST['cform'], 2);
	header('location: prices&edit='.$tourID.'&csuccess');
} else if (isset($_POST['aform'])) {
    $tourID =   $object->updateDatesAvailability($_POST['aform']);
    header('location: prices&edit='.$tourID.'&asuccess');
} else if(isset($_POST['pform'])) {
	$tourID	=	$object->updateRemovedPricingText($_POST['pform']);
	header('location: prices&edit=' . $tourID . '&psuccess');
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Prices for ".$_GET['edit'];
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>