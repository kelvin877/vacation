<?php
$escortedGroupTourIDs   =   ['YABV', 'ILRA', 'NFLD', 'BRED', 'MMNF', 'MMES', 'ONES', 'NFUD', 'BRWB', 'HAGW', 'CAPN', 'QCGP', 'CPBA1', 'AKRL', 'QUES', 'BRWB', 'BRRM'];
$selfDriveTourIDs       =   ['6VID', '6DON', '94SLD', '6END', '14CP', '14TS', '14YCV', 'MQGP', '13BC', '12AW', '10AM', '10SKR', '9DOQ', '6WAVW', '9FMC', '9RLSD', '8CPE', '8FWQ', '8REB', '7CPSD', '5DDO'];
$railTripTourIDs        =   ['18WTE', '10OQ', '10OQT', '7DEE', 'CGOQ'];
$cityStaysTourIDs       =   ['BCCS', '5FMQ', '3VACS', '4TCS', '3ECS', '4EQC', '3CCS', '3VICS', '3SCS', '3OCS', '3MCS'];

$escortedGroupTours     =   $object->getTourBoxes($escortedGroupTourIDs);
$selfDriveTours         =   $object->getTourBoxes($selfDriveTourIDs);
$railTripTours          =   $object->getTourBoxes($railTripTourIDs);
$cityStaysTours         =   $object->getTourBoxes($cityStaysTourIDs);

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Black Friday Week';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>