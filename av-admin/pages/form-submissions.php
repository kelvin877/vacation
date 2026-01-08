<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

$extraGET	=	$extraQuery1	=	$extraQuery2	=	array();


if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { 	$extraGET['searchTerm']	=	$_GET['searchTerm']; }
if(isset($_GET['searchType']) && !empty($_GET['searchType'])) { 	$extraGET['searchType']	=	$_GET['searchType']; }
if(isset($_GET['formType']) && !empty($_GET['formType'])) { 	$extraGET['formType']	=	$_GET['formType']; }
if(isset($_GET['perPage'])) { 		$extraGET['perPage']	=	$_GET['perPage']; }
if(isset($_GET['p'])) { 			$extraGET['p']			=	$_GET['p']; }

/* pagination */
$queriesP	=	array();
foreach($extraGET as $ekey=>$evalue) {
	if($ekey=="p") continue;
	$queriesP[]	=	"$ekey=$evalue";
}

if(isset($_GET['viewData'])) {
	$viewData	=	true;
	$dataValues	=	$object->getFormSubmission($_GET['viewData']);
	$dataValues	=	$dataValues[$_GET['viewData']];
} else if(isset($_GET['delete'])) {
	$dataValues	=	$object->getFormSubmission($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete		=	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$object->getFormSubmission($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$object->deleteFormSubmission($_POST['delete']);
	header("location: form-submissions&dconfirm=".$dataValues['Name']);
} else if(isset($_GET['deleteAll'])) {
	$deleteall		=	true;
} else if(isset($_POST['deleteAll'])) {
	$deleteUser	=	$object->deleteFormSubmission('all');
	header("location: form-submissions");
	$deleteall		=	true;
} else if(isset($_POST['deleteposts'])) {
	$_SESSION['deletethoseposts']	=	$_POST['deleteposts'];
	//$deleteUser	=	$object->deleteFormSubmission('all');
	//header("location: form-submissions");
	$deleteposts		=	true;
} else if(isset($_SESSION['deletethoseposts'])) {
	$deleteUser	=	$object->deleteFormSubmission($_SESSION['deletethoseposts']);
	unset($_SESSION['deletethoseposts']);
	header("location: form-submissions");
} else {
	if(!isset($extraGET['perPage'])) $extraGET['perPage']=DEFAULT_TABLE_AMOUNT;
	$data	=	$object->getFormSubmission(NULL, $extraGET);
	$userCount	=	$object->getTotalRowCount();
	$numofPages	=	ceil($userCount/$extraGET['perPage']);
	$view	=	true;
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Form Submissions";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>