<?php
$view	=	$add	=	$edit	=	$modify	=	$delete	=	$deleteConfirm	=	false;
$valid	=	NULL;

if(isset($_GET['add'])) {
	$UPermissions	=	$users->userPermissions();
	$add	=	true;
} else if(isset($_GET['edit'])) {
	$Permissions	=	$users->permissions();
	$dataValues		=	$users->userPermissions($_GET['edit']);
	$dataValues		=	$dataValues[array_key_first($dataValues)];
	$edit 	=	true;
} else if(isset($_POST['form'])) {
	$required	=	array('UPermissionName');
	foreach($_POST['form'] as $key => $value){		// extract _POST and check if empty
		${$key . "Error"} = NULL;			// set error variables to NULL
		$$key	= $_POST['form'][$key];
		if (in_array($key, $required) && empty($$key)){		// if no entry for required field
			if(isset($_POST['form']['id']) && empty($Password) && $key=="Password") continue;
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
	
	
	
	if($valid) {
		$id	=	$users->updateUserPermission($_POST['form']);
		header("location: permissions&edit=$id&success");
	} else {
		$Permissions	=	$users->permissions();
		if(isset($_POST['form']['id'])) {
			$dataValues		=	$users->userPermissions($_POST['form']['id']);
			$dataValues		=	$dataValues[array_key_first($dataValues)];
			$edit 	=	true;
		} else {
			$add 	=	true;	
		}
		
	}
} else if(isset($_GET['delete'])) {
	$dataValues	=	$users->userPermissions($_GET['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$delete =	true;
} else if(isset($_POST['delete'])) {
	$dataValues	=	$users->userPermissions($_POST['delete']);
	$dataValues	=	$dataValues[array_key_first($dataValues)];
	$deleteUser	=	$users->deletePermissions($_POST['delete']);
	header("location: permissions&dconfirm=".$dataValues['UPermissionName']);
} else {
	$roles	=	$users->userPermissions();
	$view	=	true;
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Permissions";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>