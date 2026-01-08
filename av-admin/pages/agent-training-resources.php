<?php
$view   =   $add    =   $edit   =   $delete =   false;
$valid  =   false;

$extraGet   =   array();

if (!empty($_GET['searchTerm']) && !empty($_GET['searchType'])) {
    $extraGET['searchTerm'] =   $_GET['searchTerm'];
    $extraGET['searchType'] =   $_GET['searchType'];
}
if (isset($_GET['perPage'])) {
    $extraGET['perPage']    =   $_GET['perPage'];
}
if (isset($_GET['p'])) {
    $extraGET['p']  =   $_GET['p'];
}
// Pagination
$queriesP   =   array();
foreach ($extraGET as $ekey => $evalue) {
    if ($ekey != "p") {
        $queriesP[] =   "$ekey=$evalue";
    }
}

if (isset($_GET['add'])) {
    $add    =   true;
}
else if (!empty($_GET['edit'])) {
    $dataValues =   $object->getTrainingResources($_GET['edit']);
    
    $dataValues =   $dataValues[array_key_first($dataValues)];
    $edit       =   true;
}
else if (!empty($_POST['form'])) {
    $required   =   array('Title', 'URL', 'Archive');
    foreach ($_POST['form'] as $key => $value) {
        ${$key . "Error"}   =   NULL;
        $$key               =   $_POST['form'][$key];
        if (in_array($key, $required) && empty($$key)) {
            $$key               =   NULL;
            ${$key . "Error"}   =   "Required";
        }
    }
    $errorArray =   array();
    if (!empty($TitleError))    $errorArray[]   =   "Title cannot be left blank.";
    if (!empty($URLError))      $errorArray[]   =   "URL cannot be left blank";

    if (!empty($errorArray)) {
        $valid  =   false;
    }
    else {
        $valid  =   true;
    }

    if ($valid) {
        $trainingID  =   $object->updateTrainingResources($_POST['form']);
        header('location: agent-training-resources&edit=' . $trainingID . '&success');
    }
    else {
        if (!empty($_POST['form']['TrainingID'])) {
            $dataValues =   $object->getTrainingResources($_POST['form']['TrainingID']);
            $dataValues =   $dataValues[array_key_first($dataValues)];
            $edit       =   true;
        }
        else {
            $dataValues =   $_POST['form'];
            $add        =   true;
        }
    }
}
else if (!empty($_GET['delete'])) {
    $dataValues =   $object->getTrainingResources($_GET['delete']);
    $dataValues =   $dataValues[array_key_first($dataValues)];
    $delete     =   true;
}
else if (!empty($_POST['delete'])) {
    $dataValues =   $object->getTrainingResources($_POST['delete']);
    $dataValues =   $dataValues[array_key_first($dataValues)];
    $object->deleteTrainingResources($_POST['delete']);
    header('location: agent-training-resources&deleteConfirm=' . $dataValues['Title']);
}
else {
    if (!isset($extraGET['perPage'])) {
        $extraGET['perPage']    =   DEFAULT_TABLE_AMOUNT;
    }
    $data       =   $object->getTrainingResources(NULL, $extraGET);
    $userCount  =   $object->getTotalRowCount();
    $numOfPages =   ceil($userCount / $extraGET['perPage']);
    $view       =   true;
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Agent Training Resources";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>