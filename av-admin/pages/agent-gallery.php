<?php

$add	=	$edit	=	$delete	=	false;
$valid	=	null;


$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();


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

if(isset($_POST['form'])){
	$form = $_POST['form'];
	//validation
	$required = array();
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

	//check image size
	if(!isset($_FILES['form']) && isset($_GET['add'])){
		$valid = false;
		$FileUploadError = true; //file should be uploaded
	}else if($_FILES['form']['size']['image'][0] > 2000000 && isset($_GET['add'])){
		$FileUploadError = true;
		$valid = false;
	}

	if($valid){
		$data = array();

		$data['Caption']		=	$form['Caption'];
		$data['ImageCredit']	=	$form['ImageCredit'];
		$data['Archive']		=	$form['Archive'];
		$data['AgentGalleryOnly']	=	'Y';

		if(isset($form['RegionID']) && $form['RegionID'] !== '-'){
			$data['RegionID']	=	$form['RegionID'];
		}else if(isset($form['DestinationID']) && $form['DestinationID'] !== '-'){
			$data['DestinationID']	=	$form['DestinationID'];
		}else if(isset($form['PlaceID']) && $form['PlaceID'] !== "-"){
			$data['place']	=	$form['PlaceID'];
		}else if(isset($form['TourID']) && !empty($form['TourID'])){
			$data['tour']	=	$form['TourID'];
		}

		if(isset($_FILES['form'])){ //add the image
			// $id	=	$object->uploadGallery
			$id	=	$object->uploadGallery($data, $_FILES['form']);
		}else{ //edit the image
			$data['id']	=	$form['id']; //set id
			$data['Link']	=	$form['Link'];

			$object->updateGallery($data);
		}

		//head to main page
		header("location: agent-gallery&success");
	}else{
		//get current data into format
	}
}


if(isset($_GET['add'])){
	$add = true;
	$regions	=	$object->getRegion();
	$destinations=	$object->getDestination();
	$places = $object->getPlace(NULL, NULL, 1);

}else if(isset($_GET['edit'])){
	$edit = true;
	$regions	=	$object->getRegion();
	$destinations=	$object->getDestination();
	$places = $object->getPlace(NULL, NULL, 1);
	$galleryList	=	$object->getGallery(array('edit' => $_GET['edit']));

	$imageID = array_key_first($galleryList);
	$dataValues = $galleryList[$imageID];

}else if(isset($_GET['delete'])){
	$galleryList	=	$object->getGallery(array('edit' => $_GET['delete']));
	$imageID = array_key_first($galleryList);
	$dataValues = $galleryList[$imageID];
	$delete = true;
}else if(isset($_POST['delete'])){ //current item delete
	
	$deleteUser	=	$object->deleteGallery($_POST['delete']);
	$galleryList	=	$object->getGallery(array('agentGallery' => true), $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);

}else{
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;

	//get all gallery data
	$galleryList	=	$object->getGallery(array('agentGallery' => true), $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	// print_r($galleryList);
}

// print_r($galleryList);

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Agent Gallery";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');

?>