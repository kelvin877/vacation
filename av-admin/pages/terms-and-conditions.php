<?php
$view   =   $add    =   $edit   =   $update =   $delete =   false;
$addSuccess =   $editSuccess    =   $deleteSuccess  =   false;

if (isset($_GET['add']))            $add    =   true;
else if (!empty($_GET['edit']))     $edit   =   true;
else if (!empty($_GET['delete']))   $delete =   true;
else if (!empty($_POST['form']))    $update =   true;
else                                $view   =   true;

if (isset($_GET['addSuccess']))     $addSuccess     =   true;
if (isset($_GET['editSuccess']))    $editSuccess    =   true;
if (isset($_GET['deleteSuccess']))  $deleteSuccess  =   true;

if ($edit) {
    $tcCategoryID   =   $_GET['edit'];
    $tcCategory     =   $object->getTCCategory($tcCategoryID);
}
else if ($delete) {
    $object->deleteTCCategory($_GET['delete']);
    header('location: terms-and-conditions?deleteSuccess');
}
else if ($update) {
    $tcCategory     =   $_POST['form'];
    $required       =   array('TCCategory', 'TCCategoryDescription');
    $errors         =   array();
    foreach ($tcCategory as $key => $value) {
        if (in_array($key, $required) && empty($value)) {
            if ($key == 'TCCategory')                   $errors[$key]   =   "Category Name is required.";
            else if ($key == 'TCCategoryDescription')   $errors[$key]   =   "Category Description is required.";
        }
    }
    if (!empty($errors))    $valid  =   false;
    else                    $valid  =   true;

    if ($valid) {
        $tcCategoryID   =   $object->updateTCCategory($_POST['form']);
        header('location: terms-and-conditions?edit=' . $tcCategoryID . '&' . (!empty($_POST['TCCategoryID'])) ? 'editSuccess' : 'addSuccess');
    }
    else {
        if (!empty($_POST['TCCategoryID'])) {
            $edit   =   true;
            $tcCategoryID   =   $_POST['TCCategoryID'];
        }
        else    $add    =   true;
    }
}
else if ($view) {
    $searchArray                =   array();
    $searchArray['p']           =   !empty($_GET['p']) ? $_GET['p'] : 1;
    $searchArray['perPage']     =   !empty($_GET['perPage']) ? $_GET['perPage'] : 15;
    $searchArray['tcCategory']  =   !empty($_GET['tcCategory']) ? $_GET['tcCategory'] : 1;

    $tc         =   $object->getTCs($searchArray);
    $tcCount    =   count($tc);

    $tcCategories   =   $object->getTCCategories();
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Terms and Conditions";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>