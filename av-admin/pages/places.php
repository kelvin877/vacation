<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();

$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/place/banner/';
$target_dir		=	'http://' . $_SERVER['SERVER_NAME'].'/images/place/banner/';

$scan_dir_thumb		=	$_SERVER['DOCUMENT_ROOT'].'/images/place/thumbnail/';
$target_dir_thumb	=	'http://' . $_SERVER['SERVER_NAME'].'/images/place/thumbnail/';

$scan_dir_map		=	$_SERVER['DOCUMENT_ROOT'].'/images/place/map/';
$target_dir_map		=	'http://'.$_SERVER['SERVER_NAME'].'/images/place/map/';

if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { 	$extraGET['searchTerm']	=	$_GET['searchTerm']; }
if(isset($_GET['searchType']) && !empty($_GET['searchType'])) { 	$extraGET['searchType']	=	$_GET['searchType']; }
if(isset($_GET['perPage'])) { 		$extraGET['perPage']	=	$_GET['perPage']; }
if(isset($_GET['p'])) { 			$extraGET['p']			=	$_GET['p']; }

/* pagination */
$queriesP	=	array();
foreach($extraGET as $ekey=>$evalue) {
	if($ekey=="p") continue;
	$queriesP[]	=	"$ekey=$evalue";
}

if(isset($_GET['add'])) {
	$DR				=	$object->getDestinationByRegion();
	$PR 			=	$object->getProvinceByRegion();
	$regions		=	$object->getRegion();
	$province		=	$object->getProvince();
	$place			=	$object->getPlace();
	$PLR			=	$object->getPlaceByProvince();
	$destinations	=	$object->getDestination();
	$add			=	true;
	$editable		=	true;
} else if(isset($_GET['edit'])) {
	$DR				=	$object->getDestinationByRegion();
	$PR 			=	$object->getProvinceByRegion();
	$regions		=	$object->getRegion();
	$PLR			=	$object->getPlaceByProvince();
	
	$destinations	=	$object->getDestination();
	$province		=	$object->getProvince();
	$place			=	$object->getPlace();

	$dataValues	=	$object->getPlace($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : $_POST['language']));
	if ($dataValues !== false) {
		$dataValues	=	$dataValues[array_key_first($dataValues)];
	}
	if ($dataValues === false && isset($_GET['language']) && $_GET['language'] != 'EN') {
		$originalData	=	$object->getPlace($_GET['edit']);
		if ($originalData !== false) {
			$originalData	=	$originalData[array_key_first($originalData)];
		}
	}

	foreach($DR as $key=>$val){ //Get region of selected destination
		foreach($val['Destinations'] as $dvalue){
			if($dvalue == $dataValues['DestinationName'] || $dvalue == $originalData['DestinationName']){
				$region		=	$val['RegionName'];
			}
		}
	}

	if (isset($_GET['admin'])) {
		$debugArray	=	array(
			'DestinationName'	=>	$dataValues['DestinationName'],
			'Region'			=>	$region
		);
		debug($debugArray);
	}

	$videos				=	$object->getVideos($_GET['edit'], "place");
	$additionalInfos	=	$object->getAdditionalInfo($_GET['edit'], "place", !empty($_GET['language']) ? $_GET['language'] : $_POST['language']);
	$edit 				=	true;
	$editable			=	isset($_GET['language']) && $_GET['language'] != 'EN' ? false : true;
} else if(isset($_POST['form'])) {
	$required	=	array('PlaceName','PlaceDescription','DestinationID');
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

	if(isset($_POST['form']['ProvinceID']) && $_POST['form']['ProvinceID'] == "-"){
		unset($_POST['form']['ProvinceID']);
	}
	
	if(isset($_FILES['mainImage'])) {
		$_POST['form']['placeImage']	=	$_FILES['mainImage'];
	}
	if(isset($_FILES['Thumbnail'])) {
		$_POST['form']['thumbnail']		=	$_FILES['Thumbnail'];
	}
	if(isset($_FILES['MapImage'])) {
		$_POST['form']['mapImage']		=	$_FILES['MapImage'];
	}
	
	$videos =	array();
	if(isset($_POST['form']['Videos'])){
		$videos['place'] = $_POST['form']['Videos'];
	}
	unset($_POST['form']['Videos']);

	$additionalInfo	 = 	array();
	if(isset($_POST['form']['additionalInfo'])){
		for($idx=0; $idx < count($_POST['form']['additionalInfo']['subject']); $idx++){
			$additionalInfo['place'][]		=	array(
				'subject'		=>	$_POST['form']['additionalInfo']['subject'][$idx],
				'description'	=>	$_POST['form']['additionalInfo']['description'][$idx]
			);
		}
	}
	unset($_POST['form']['additionalInfo']);

	if(isset($_POST['form']['destinations'])){ //Get Destinations
		$destinations = $_POST['form']['destinations'];
	};
	unset($_POST['form']['destinations']);
	$_POST['form']['DestinationIDs']	=	implode(',', $destinations);

	if($valid) {
		$extra	=	array(
			'language'		=>	!empty($_POST['language']) ? $_POST['language'] : NULL,
			'originalID'	=>	!empty($_POST['originalID']) ? $_POST['originalID'] : NULL
		);
		$id	=	$object->updatePlace($_POST['form'], $extra);

		if(count($videos) == 0) $videos['place'] = array();
		$object->updateVideos($id, $videos); //update videos

		if(count($additionalInfo) == 0) $additionalInfo['place'] = array();
		$object->updateAdditionalInfo($id, $additionalInfo, isset($_POST['language']) ? $_POST['language'] : NULL); //update additional info

		header("location: places?edit=$id&success" . (!empty($_POST['language']) ? "&language=" . $_POST['language'] : ""));
	} else {
		$DR				=	$object->getDestinationByRegion();
		$PR 			=	$object->getProvinceByRegion();
		$regions		=	$object->getRegion();
		$PLR			=	$object->getPlaceByProvince();
		
		$destinations	=	$object->getDestination();
		$province		=	$object->getProvince();
		$place			=	$object->getPlace();

		if(isset($_POST['form']['id'])) {
			$dataValues	=	$object->getPlace($_POST['form']['id'], array('language' => !empty($_GET['language']) ? $_GET['language'] : $_POST['language']));
			if ($dataValues !== false) {
				$dataValues	=	$dataValues[array_key_first($dataValues)];
			}

			$videos				=	$object->getVideos($_POST['form']['id'], "place");
			$additionalInfos	=	$object->getAdditionalInfo($_POST['form']['id'], "place", !empty($_GET['language']) ? $_GET['language'] : $_POST['language']);

			$edit 	=	true;
		} else {
			$dataValues						=	$_POST['form'];
			$dataValues['DestinationIDs']	=	explode(",", $dataValues['DestinationIDs']);
			
			foreach ($videos['place'] as $video) {
				$videos[]	=	$video;
			}
			unset($videos['place']);

			$additionalInfos	=	array();
			for ($i = 0; $i < count($additionalInfo['place']); $i++) {
				$additionalInfos[]	=	array(
					'AdditionInfoTitle'		=>	$additionalInfo['place'][$i]['subject'],
					'AdditionalInfoContent'	=>	$additionalInfo['place'][$i]['description']
				);
			}
			unset($additionalInfo);

			$add 	=	true;	
		}
		foreach($DR as $key=>$val){ //Get region of selected destination
			foreach($val['Destinations'] as $dvalue){
				if($dvalue == $dataValues['DestinationName']){
					$region		=	$val['RegionName'];
				}
			}
		}
		$editable			=	isset($_POST['language']) && $_POST['language'] != 'EN' ? false : true;
	}
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getPlace($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getPlace($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deletePlace($_POST['delete']);
	header("location: places?dconfirm=".$dataValues['PlaceName']);
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$data	=	$object->getPlace(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
}
// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Place";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');

?>