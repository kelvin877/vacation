<?php 

// go to redirecting-post-payment.php  script for the final step of the booking process inside the stripe pop up window
if(isset($_COOKIE['trip_booking_stats']) || isset($_GET['overrideViewThankYou'])) {
	unset($_COOKIE['trip_booking_stats']);
	setcookie('trip_booking_stats', '', -1, '/'); 
} else {
	header('location: '.WEBSITE_URL);
}	

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Thank you for booking with Anderson Vacations';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>