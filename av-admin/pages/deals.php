<?php
$delete	=	$deleteConfirm	=	$add = $edit =	$view	=	 false;

$scan_dir_thumb		=	$_SERVER['DOCUMENT_ROOT'].'/images/deals/thumbnail/';
$target_dir_thumb	=	'http://' . $_SERVER['SERVER_NAME'].'/images/deals/thumbnail/';


if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { 	$extraGET['searchTerm']	=	$_GET['searchTerm']; }
if(isset($_GET['searchType']) && !empty($_GET['searchType'])) { 	$extraGET['searchType']	=	$_GET['searchType']; }
if(isset($_GET['perPage'])) { 		$extraGET['perPage']	=	$_GET['perPage']; }
if(isset($_GET['p'])) { 			$extraGET['p']			=	$_GET['p']; }

if(isset($_GET['add'])){//add
    $add    =   true;
} else if(isset($_GET['edit'])){ //edit
    $edit   =   true;
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getDeals($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getDeals($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deleteDeals($_POST['delete']);
	header("location: deals&dconfirm=".$dataValues['DealsID'].'+-+'.$dataValues['DealsName']);
} else {
	$view	=	true;
}
if(isset($_POST['form'])){
    $required   =   array('DealsName', 'ExpiryDate');
    foreach($_POST['form'] as $key => $value){		// extract _POST and check if empty
		${$key . "Error"} = NULL;			// set error variables to NULL
		$$key	= $_POST['form'][$key];
		if (in_array($key, $required) && empty($$key)){		// if no entry for required field
			$$key				= NULL;				// set form variable to NULL (default)
			${$key . "Error"}	= "Required";		// set error variable equal Required
		}
    }
    foreach($_POST['form'] as $key => $value){		// check error variables
		if(!is_null(${$key . "Error"})){		// if all error variables NOT equal NULL
			$valid = false;
			break;
		}
		$valid = true;
    }
    
    if(isset($_FILES['Thumbnail']) && $_FILES['Thumbnail']['error'] !== 4){
        $_POST['form']['thumbnail']     =   $_FILES['Thumbnail'];
    }

	//unset value which means nothing
	if(isset($_POST['form']['RegionID']) && $_POST['form']['RegionID'] == '-'){ 
		unset($_POST['form']['RegionID']);
    }
    if(isset($_POST['form']['DestinationID']) && $_POST['form']['DestinationID'] == '-'){ 
		unset($_POST['form']['DestinationID']);
    }
    if(isset($_POST['form']['PlaceID']) && $_POST['form']['PlaceID'] == '-'){ 
		unset($_POST['form']['PlaceID']);
    }
    if(isset($_POST['form']['ProvinceID']) && $_POST['form']['ProvinceID'] == '-'){ 
		unset($_POST['form']['ProvinceID']);
    }
    if(isset($_POST['form']['CountryID']) && $_POST['form']['CountryID'] == '-'){ 
		unset($_POST['form']['CountryID']);
    }
    if(isset($_POST['form']['KeywordID']) && $_POST['form']['KeywordID'] == '-'){ 
		unset($_POST['form']['KeywordID']);
	}

    if($valid){
        $id     =   $object->updateDeals($_POST['form']);
        header("location: deals&edit=$id&success");
    }else{ //if form is not valid
        if(isset($_POST['form']['id'])){ //get id
            $id     =   $_POST['form']['id'];
            $edit   =   true;
        }else{
            $add    =   true;
        }
    }
}

if($add || $edit){ //update form
    $regions		=	$object->getRegion();
	$destinations	=	$object->getDestination();
	$places			=	$object->getPlace();
    $provinces		=	$object->getProvince();
    $keywords		=	$object->getKeywords();
    $countries      =   $object->getCountry();

    $destinationsTemp = array(); //destination
    foreach($destinations as $dkey => $dvalue){
        $destinationsTemp[$dkey]['DestinationName']             =   $dvalue['DestinationName'];
        $destinationsTemp[$dkey]['DestinationSecondaryName']    =   $dvalue['DestinationSecondaryName'];
        $destinationsTemp[$dkey]['RegionIDs']                   =   join(",", $dvalue['RegionIDs']);
    }
    $destinations   =   $destinationsTemp;

    $provincesTemp  =   array(); //province
    foreach($provinces as $pkey => $pvalue){
        $provincesTemp[$pkey]['ProvinceName']                   =   $pvalue['ProvinceName'];
        $provincesTemp[$pkey]['ProvinceSecondaryName']          =   $pvalue['ProvinceSecondaryName'];
        $provincesTemp[$pkey]['RegionID']                       =   $pvalue['RegionID'];
    }
    $provinces       =   $provincesTemp;

    $placesTemp     =   array(); //place
    foreach($places as $pkey => $pvalue){
        $placesTemp[$pkey]['PlaceName']                         =   $pvalue['PlaceName'];
        $placesTemp[$pkey]['DestinationIDs']                    =   join(',', $pvalue['DestinationIDs']);
    }
    $places     =   $placesTemp;
}

if($edit){ //get data
    $id         =   (isset($id))? $id : $_GET['edit'];
    $dataValues =   $object->getDeals($id);
    $dataValues =   $dataValues[$id];
    //print_r($dataValues);
}
if($view) {
	$dealData =   $object->getDeals(NULL, $extraGET);
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Deals";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');

?>