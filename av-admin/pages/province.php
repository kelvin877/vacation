<?php
$add    =   $edit   =   $delete     =   $deleteConfirm    =  false;
$valid  =   NULL;

$scan_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/province/banner/';
$target_dir		=	'http://' . $_SERVER['SERVER_NAME'].'/images/province/banner/';

$scan_dir_thumb		=	$_SERVER['DOCUMENT_ROOT'].'/images/province/thumbnail/';
$target_dir_thumb	=	'http://' . $_SERVER['SERVER_NAME'].'/images/province/thumbnail/';

//Search & pagination
if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { $extraGET['searchTerm'] = $_GET['searchTerm']; }
if(isset($_GET['searchType']) && !empty($_GET['searchType'])) { $extraGET['searchType'] = $_GET['searchType']; }
if(isset($_GET['perPage'])) { $extraGET['perPage'] = $_GET['perPage']; }
if(isset($_GET['p'])) { $extraGET['p']  =   $_GET['p'];}

if(isset($_GET['add'])){
    $regions	=	$object->getRegion();
    $add	    =	true;
    $editable	=	true;
}else if(isset($_GET['edit'])){
    $regions	        =	$object->getRegion();
    $dataValues         =   $object->getProvince($_GET['edit'], array('language' => !empty($_GET['language']) ? $_GET['language'] : NULL));
    if ($dataValues !== false) {
        $dataValues         =   $dataValues[array_key_first($dataValues)];
    }
    if ($dataValues === false) {
        $originalData       =   $object->getProvince($_GET['edit']);
        if ($originalData !== false) {
            $originalData   =   $originalData[array_key_first($originalData)];
        }
    }
    $videos		        =	$object->getVideos($_GET['edit'], "province");
    $additionalInfos	=	$object->getAdditionalInfo($_GET['edit'], "province", !empty($_GET['language']) ? $_GET['language'] : NULL);
    $edit 	            =	true;
    $editable			=	isset($_GET['language']) && $_GET['language'] != 'EN' ? false : true;
}else if(isset($_POST['form'])){
    //Save form
    $required = array('ProvinceName', 'ProvinceMetaTitle');
    foreach($_POST['form'] as $key=>$value){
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
    //Image
	if(isset($_FILES['mainImage'])) {
		$_POST['form']['ProvinceImage']	=	$_FILES['mainImage'];
	}
	if(isset($_FILES['Thumbnail'])) {
		$_POST['form']['thumbnail']		=	$_FILES['Thumbnail'];
    }
    
    $videos['province']  =  array();
	if(isset($_POST['form']['Videos'])){
		$videos['province'] = $_POST['form']['Videos'];
	}
    unset($_POST['form']['Videos']);
    
    //Additional info
	$additionalInfo	 = 	array();
	if(isset($_POST['form']['additionalInfo'])){
		for($idx=0; $idx < count($_POST['form']['additionalInfo']['subject']); $idx++){
			$additionalInfo['province'][]		=	array(
				'subject'		=>	$_POST['form']['additionalInfo']['subject'][$idx],
				'description'	=>	$_POST['form']['additionalInfo']['description'][$idx]
			);
		}
	}
    unset($_POST['form']['additionalInfo']);
    
    if($valid){
        $extra	=	array(
			'language'		=>	!empty($_POST['language']) ? $_POST['language'] : NULL,
			'originalID'	=>	!empty($_POST['originalID']) ? $_POST['originalID'] : NULL
		);
        $id = $object->updateProvince($_POST['form'], $extra);
        
		if(count($videos) == 0) $videos['province'] = array();
        $object->updateVideos($id, $videos); //update videos
        if(count($additionalInfo) == 0){
			$additionalInfo['province'] = array();
		}
		$object->updateAdditionalInfo($id, $additionalInfo, isset($_POST['language']) ? $_POST['language'] : NULL); //update additional info
        
        header("location: province?edit=$id&success" . (!empty($_POST['language']) ? "&language=" . $_POST['language'] : ""));
    }
    else {
        $regions	=	$object->getRegion();
        if(isset($_POST['form']['id'])){ // if id already exists, goes to edit
            $dataValues         =   $object->getProvince($_POST['form']['id'], array('language' => !empty($_POST['language']) ? $_POST['language'] : NULL));
            if ($dataValues !== false) {
                $dataValues =   $dataValues[array_key_first($dataValues)];
            }
            $videos             =   $object->getVideos($_POST['form']['id'], "province");
            $additionalInfos    =   $object->getAdditionalInfo($_POST['form']['id'], "province", !empty($_POST['language']) ? $_POST['language'] : NULL);
            $edit               =   true;
        }
        else {
            $dataValues	=	$_POST['form'];

            foreach ($videos['province'] as $video) {
				$videos[]	=	$video;
			}
			unset($videos['province']);

            $additionalInfos	=	array();
			for ($i = 0; $i < count($additionalInfo['province']); $i++) {
				$additionalInfos[]	=	array(
					'AdditionInfoTitle'		=>	$additionalInfo['province'][$i]['subject'],
					'AdditionalInfoContent'	=>	$additionalInfo['province'][$i]['description']
				);
			}
			unset($additionalInfo);

            $add = true;
        }
        $editable	=	isset($_POST['language']) && $_POST['language'] != 'EN' ? false : true;
    }
}else if($_GET['delete']){
    $dataValues =   $object->getProvince($_GET['delete']);
    $dataValues =   $dataValues[array_key_first($dataValues)];
    $delete     =   true;
}else if($_POST['delete']){
    //delete province
    $dataValues =   $object->getProvince($_POST['delete']); //get data for deleted province
    $dataValues =   $dataValues[array_key_first($dataValues)];
    $object->deleteProvince($_POST['delete']); //delete province
    header("location: province?dconfirm=".$dataValues['ProvinceName']);
}else{
    //display form
    if(!isset($extraGET['perPage'])) $extraGET['perPage']=15;
    $data   =   $object->getProvince(NULL, $extraGET);
    $userCount	=	$object->getTotalRowCount();
    $numofPages	=	ceil($userCount/$extraGET['perPage']);
    $view	=	true;
	
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Province";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');

?>