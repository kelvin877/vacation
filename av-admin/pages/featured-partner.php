<?php
$add = $edit = $delete = $deleteConfirm = false;
$valid = NULL;

$scan_dir   =   $_SERVER['DOCUMENT_ROOT'].'/images/featured_partner/thumbnail/';
$target_dir =   'https://' . $_SERVER['SERVER_NAME'].'/images/featured_partner/thumbnail/';

if(isset($_GET['add']) && is_allowed('AddFeaturedPartner')){
     $add = true;

}else if(isset($_GET['edit']) && is_allowed('UpdateFeaturedPartner')){
    $dataValues =   $object->getFeaturedPartner($_GET['edit']);
    $dataKey    =   array_key_first($dataValues);
    $dataValues	=	$dataValues[array_key_first($dataValues)];
    $edit = true;

}else if(isset($_GET['delete']) && is_allowed('DeleteFeaturedPartner')){ //confirm delete page

    $dataValues =   $object->getFeaturedPartner($_GET['delete']);
    $dataKey    =   array_key_first($dataValues);
    $dataValues	=	$dataValues[array_key_first($dataValues)];
    $delete = true;
    
}else if(isset($_POST['form'])){ //send form
    $required   =   array('FeaturedPartnerTitle');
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

    if(isset($_FILES['Thumbnail']) && $_FILES['Thumbnail']['error'] == 0) { // image
        $_POST['form']['thumbsImage']	=	$_FILES['Thumbnail'];
    }

    if($valid){
        $id =   $object->updateFeaturedPartner($_POST['form']);     //send form to database
        header("location: featured-partner&edit=$id&success");
    }else{
        if(isset($_POST['form']['id'])){
            $edit   =   true;
        }else{
            $add    =   true;
        }
    }
}else if(isset($_POST['delete'])){ //DELETE FEATURED PARTNER
    $dataValues =   $object->getFeaturedPartner($_POST['delete']);
    $dataKey    =   array_key_first($dataValues);
    $deletePartner = $object->deleteFeaturedPartner($_POST['delete']);
    header("location: featured-partner&dconfirm=".$_POST['delete']);
}else if(isset($_POST['changeorder'])){ //CHANGE ORDER OF FEATURED PARTNER
    $order = explode(",", $_POST['changeorder']);
    $result = $object->changeFeaturedPartnerOrder($order);
    $data   =   $object->getFeaturedPartner();
}else{
    //Get featured partner
    $data   =   $object->getFeaturedPartner();
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Featured Partner";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');

?>