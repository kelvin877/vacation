<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();

$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/destination/banner/';
$target_dir		=	'http://' . $_SERVER['SERVER_NAME'].'/images/destination/banner/';

$scan_dir_thumb		=	$_SERVER['DOCUMENT_ROOT'].'/images/destination/thumbnail/';
$target_dir_thumb	=	'http://' . $_SERVER['SERVER_NAME'].'/images/destination/thumbnail/';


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
	$regions	=	$object->getRegion();
	$add		=	true;
	$editable	=	true;
} else if(isset($_GET['edit'])) {
	$regions	=	$object->getRegion();
	$dataValues	=	$object->getDestination($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : $_POST['language']));
	if ($dataValues != false) {
		$dataValues	=	$dataValues[array_key_first($dataValues)];
	}
	if ($dataValues === false && isset($_GET['language']) && $_GET['language'] != 'EN') {
		$originalData	=	$object->getDestination($_GET['edit']);
		if ($originalData !== false) {
			$originalData	=	$originalData[array_key_first($originalData)];
		}
	}
	$videos				=	$object->getVideos($_GET['edit'], "destination");
	$additionalInfos	=	$object->getAdditionalInfo($_GET['edit'], "destination", !empty($_GET['language']) ? $_GET['language'] : $_POST['language']);
	$edit 				=	true;
	$editable			=	isset($_GET['language']) && $_GET['language'] != 'EN' ? false : true;
} else if(isset($_POST['form'])) { //SUBMIT THE FORM
	$required	=	array('DestinationName','DestinationShortDescription','DestinationMetaDescription', 'DestinationMetaKeywords', 'DestinationMetaTitle');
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
	
	if(isset($_FILES['mainImage'])) {
		$_POST['form']['destinationImage']	=	$_FILES['mainImage'];
	}
	if(isset($_FILES['Thumbnail'])) {
		$_POST['form']['thumbnail']			=	$_FILES['Thumbnail'];
	}

	$videos = array();
	if(isset($_POST['form']['Videos'])){
		$videos['destination'] = $_POST['form']['Videos'];
	}
    unset($_POST['form']['Videos']);
    
	//Additional Info
	$additionalInfo = array();
	if(isset($_POST['form']['additionalInfo'])){
		for($idx=0; $idx < count($_POST['form']['additionalInfo']['subject']); $idx++){
			$additionalInfo['destination'][] = array(
				'subject'		=>	 $_POST['form']['additionalInfo']['subject'][$idx],
				'description' 	=> 	 nl2br($_POST['form']['additionalInfo']['description'][$idx])
			);
		}
	}
	unset($_POST['form']['additionalInfo']);

	if($valid) {
		$extra	=	array(
			'language'		=>	!empty($_POST['language']) ? $_POST['language'] : NULL,
			'originalID'	=>	!empty($_POST['originalID']) ? $_POST['originalID'] : NULL
		);
		$id		=	$object->updateDestination($_POST['form'], $extra);
		
		if(count($videos) == 0) $videos['destination'] = array();
		$object->updateVideos($id, $videos); //update videos

		if(count($additionalInfo) == 0){
			$additionalInfo['destination'] = array();
		}
		$object->updateAdditionalInfo($id, $additionalInfo, isset($_POST['language']) ? $_POST['language'] : NULL); //update additional info

		header("location: destinations?edit=$id&success" . (!empty($_POST['language']) ? "&language=" . $_POST['language'] : ""));
	} else {
		$regions	=	$object->getRegion();
		if(isset($_POST['form']['id'])) {
			$dataValues	=	$object->getDestination($_POST['form']['id'], array('language' => !empty($_GET['language']) ? $_GET['language'] : $_POST['language']));
			if ($dataValues !== false) {
				$dataValues	=	$dataValues[array_key_first($dataValues)];
			}
			$videos				=	$object->getVideos($_POST['form']['id'], "destination");
			$additionalInfos	=	$object->getAdditionalInfo($_POST['form']['id'], "destination", !empty($_GET['language']) ? $_GET['language'] : $_POST['language']);
			$edit 				=	true;
		} else {
			$dataValues					=	$_POST['form'];
			$dataValues['RegionIDs']	=	$_POST['form']['regions'];
			unset($dataValues['regions']);

			foreach ($videos['destination'] as $video) {
				$videos[]	=	$video;
			}
			unset($videos['destination']);

			$additionalInfos	=	array();
			for ($i = 0; $i < count($additionalInfo['destination']); $i++) {
				$additionalInfos[]	=	array(
					'AdditionInfoTitle'		=>	$additionalInfo['destination'][$i]['subject'],
					'AdditionalInfoContent'	=>	$additionalInfo['destination'][$i]['description']
				);
			}
			unset($additionalInfo);

			$add 		=	true;	
		}
		$editable			=	isset($_POST['language']) && $_POST['language'] != 'EN' ? false : true;
	}
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getDestination($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getDestination($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$object->deleteDestination($_POST['delete']);
	header("location: destinations?dconfirm=".$dataValues['DestinationName']);
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$data	=	$object->getDestination(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
	
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Destination";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>