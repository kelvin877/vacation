<?php
$sid	=	$_GET['sid'];
if (isset($sid) && !empty($sid)) {
?>
	<!-- PAGE BLANK USED FOR GOOGLE URL WORKING -->	
    <?php //include($_SERVER['DOCUMENT_ROOT'].'/includes/googleremartingad.php'); ?>
<?
} else {
	// Redirect to error page if not coming from session
	header('location: https://www.andersonvacations.ca/error-404');
}
?>

