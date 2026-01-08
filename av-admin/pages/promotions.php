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
    $dataValues =   $object->getPromotions($_GET['edit']);
    
    $dataValues =   $dataValues[array_key_first($dataValues)];
    $edit       =   true;
}
else if (!empty($_POST['form'])) {
    $required   =   array('PromotionTitle', 'PromotionContent', 'Archive');
    foreach ($_POST['form'] as $key => $value) {
        ${$key . "Error"}   =   NULL;
        $$key               =   $_POST['form'][$key];
        if (in_array($key, $required) && empty($$key)) {
            $$key               =   NULL;
            ${$key . "Error"}   =   "Required";
        }
    }
    $errorArray =   array();
    if (!empty($PromotionTitleError))   $errorArray[]   =   "Promotion Title cannot be left blank.";
    if (!empty($PromotionContentError)) $errorArray[]   =   "Promotion Content cannot be left blank.";


    if (!empty($errorArray)) {
        $valid  =   false;
    }
    else {
        $valid  =   true;
    }

    if ($valid) {
        $data   =   array(
            'PromotionTitle'    =>  $_POST['form']['PromotionTitle'],
            'PromotionContent'  =>  $_POST['form']['PromotionContent'],
            'Archive'           =>  $_POST['form']['Archive']
        );
        if (!empty($_POST['form']['PromotionID'])) {
            $data['PromotionID']    =   $_POST['form']['PromotionID'];
        }
        if (!empty($_FILES['PromotionImage'])) {
            $data['PromotionImage'] =   $_FILES['PromotionImage'];
        }
        $promotionID  =   $object->updatePromotion($data);
        header('location: promotions&edit=' . $promotionID . '&success');
    }
    else {
        if (!empty($_POST['form']['PromotionID'])) {
            $dataValues =   $object->getPromotions($_POST['form']['PromotionID']);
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
    $dataValues =   $object->getPromotions($_GET['delete']);
    $dataValues =   $dataValues[array_key_first($dataValues)];
    $delete     =   true;
}
else if (!empty($_POST['delete'])) {
    $object->deletePromotion($_POST['delete']);
    header('location: promotions&deleteConfirm');
}
else {
    if (!isset($extraGET['perPage'])) {
        $extraGET['perPage']    =   DEFAULT_TABLE_AMOUNT;
    }
    $data       =   $object->getPromotions(NULL, $extraGET);
    $userCount  =   $object->getTotalRowCount();
    $numOfPages =   ceil($userCount / $extraGET['perPage']);
    $view       =   true;
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Promotions";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>