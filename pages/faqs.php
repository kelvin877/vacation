<?php 
$start_execution_time = getExecutionTime( $start_execution_time ,' pages/faq.php FAQ Checkpoint-1');


$faq    =   $object->getFAQ(1);
$start_execution_time = getExecutionTime( $start_execution_time ,' pages/faq.php FAQ Checkpoint-2');

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'FAQs';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
$start_execution_time = getExecutionTime( $start_execution_time ,' pages/faq.php FAQ Checkpoint-3');

require_once(TEMPLATE_PATH . 'home.php');
$start_execution_time = getExecutionTime( $start_execution_time ,' pages/faq.php FAQ Checkpoint-4');
?>