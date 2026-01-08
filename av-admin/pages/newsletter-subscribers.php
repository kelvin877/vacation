<?php
$view   =   $viewData   =   $delete =   false;
$deleteSuccess  =   false;

if (!empty($_GET['delete']))        $delete     =   true;
else if (!empty($_GET['viewData'])) $viewData   =   true;
else                                $view       =   true;

if (isset($_GET['deleteSuccess']))  $deleteSuccess  =   true;

if ($delete) {
    $object->deleteSubscriber($_GET['delete']);
    header('location: newsletter-subscribers?deleteSuccess');
}
else if ($viewData) {
    $subscriber =   $object->getSubscriber($_GET['viewData']);
}
else if ($view) {
    $searchArray                =   array();
    $searchArray['p']           =   !empty($_GET['p']) ? $_GET['p'] : 1;
    $searchArray['perPage']     =   !empty($_GET['perPage']) ? $_GET['perPage'] : 15;
    if (!empty($_GET['searchType']) && !empty($_GET['searchTerm'])) {
        $searchArray['searchType']  =   $_GET['searchType'];
        $searchArray['searchTerm']  =   $_GET['searchTerm'];
    }
    $subscribers        =   $object->getSubscribers($searchArray);
    $subscriberCount    =   !empty($_GET['searchType']) && !empty($_GET['searchTerm']) ? count($object->getSubscribers(array('searchType' => $_GET['searchType'], 'searchTerm' => $_GET['searchTerm']))) : $object->getTotalSubscriberCount();
    $numOfPages         =   ceil($subscriberCount/$searchArray['perPage']);

    $countries          =   $object->getSubscriberCountries();

    $queriesP           =   array();
    foreach ($searchArray as $key => $value) {
        if ($key == 'searchTerm' || $key == 'searchType' || $key == 'perPage') {
            if (is_array($value)) {
                $queriesP[] =   "$key%5BStart%5D=" . $value['Start'];
                $queriesP[] =   "$key%5BEnd%5D=" . $value['End'];
            } else {
                $queriesP[] =   "$key=$value";
            }
        }
    }
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			=   "Newsletter Subscribers";
$metaDescriptions[$pageName]	=   NULL;
$metaKeywords[$pageName]		=   NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>