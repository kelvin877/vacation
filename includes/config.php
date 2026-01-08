<?php 

$language = $language ?? 'en/';

$lang	=	$language == 'FR' ? 'fr/' : 'en/';

if(isset($_SERVER["HTTP_USER_AGENT"])){		// prevent image bot from crawling

	$user_agents = array("picscout", "getty". "pixray", "psbot");

	//$user_agents[] = "mozilla";

	foreach($user_agents as $user_string){

		if(preg_match("/".$user_string."/i",$_SERVER["HTTP_USER_AGENT"])) {

			die;

		}

	}

}else{

	die;

}



if(!isset($_GET['showErrors'])) {

error_reporting(0);		// 0 = none || -1 = all

} else {

		error_reporting(-1);	

}

ini_set('display_errors', '1');



header('Cache-Control: max-age=900');



if(isset($_GET['admindb'])){

	header('Content-Type: text/html; charset=utf-8');

}





$scriptRefresh	=	'2024-04-23-76'; //todays date



// $start_execution_time = getExecutionTime( $start_execution_time ,'Config step 1');





/**** TIME ****/

date_default_timezone_set('America/Vancouver');

define('TODAY', date("d M Y", time()));

define('TODAY_LONG', date("D, d M Y", time()));

define('TODAY_US', date("M d, Y", time()));

define('TODAY_US_LONG', date("D, F jS, Y", time()));



/**** DB SETTINGS ****/

define('DB_SERVER', '127.0.0.1');

define('DB_PORT', '3306');

define('DB_NAME', 'anders96_ndb');

// define('DB_USERNAME', 'anders96_nsca');

// define('DB_PASSWORD', '$rqC{ty%FQo_');

define('DB_USERNAME', 'root');

define('DB_PASSWORD', 'localhost');





/**** FILE PATH SETTINGS ****/

define('WORKING_FOLDER', '/');		// root is '/' or else '/name/'

define('WEBSITE_PATH', $_SERVER['DOCUMENT_ROOT'] . WORKING_FOLDER);





define('CLASS_PATH', WEBSITE_PATH . 'class/');

define('AJAX_PATH', WEBSITE_PATH . 'ajax/');

define('CSS_PATH_DETECT', WEBSITE_PATH . 'css/');

define('CSS_PATH', WORKING_FOLDER . 'css/');

define('JS_PATH', WORKING_FOLDER . 'js/');

define('JS_PATH_DETECT', WEBSITE_PATH . 'js/');

define('META_PATH', WEBSITE_PATH . 'metas/');

define('CONTENT_PATH', WEBSITE_PATH . 'contents/');

define('PAGE_PATH', WEBSITE_PATH . 'pages/');

define('FONT_PATH', WORKING_FOLDER . 'fonts/');

define('CURRENT_FOLDER', basename(getcwd()) . '/');

define('IMAGE_PATH', WEBSITE_PATH . 'images/');

define('TOUR_IMAGE_PATH', IMAGE_PATH . 'tourImage/');

define('TOUR_MAP_PATH', IMAGE_PATH . 'tourMap/');

define('PAGE_IMAGE_PATH', IMAGE_PATH . 'pages/');



define('GALLERY_PATH', IMAGE_PATH . 'gallery/');

define('ROOT_PATH', $_SERVER['DOCUMENT_ROOT'] . '/');

define('INC_PATH', WEBSITE_PATH . 'includes/');

define('TEMPLATE_PATH', WEBSITE_PATH . 'templates/');

define('XML_PATH', ROOT_PATH . 'xml/');



define('STRIPE_PATH', WEBSITE_PATH . 'stripe-php-master/');



/**** FILE LINK SETTINGS ****/

/*if(isset($_SERVER['HTTPS'])) {

	define('DOMAIN_NAME', 'http://' . $_SERVER['SERVER_NAME']);

} else {

	define('DOMAIN_NAME', 'http://' . $_SERVER['SERVER_NAME']);

} */



if (strpos($_SERVER['SERVER_NAME'], 'localhost') !== false) {
    define('DOMAIN_NAME', 'http://localhost');
} else {
    define('DOMAIN_NAME', 'https://' . $_SERVER['SERVER_NAME']);
}

define('SECONDARY_DOMAIN_NAME', 'https://www.' . 'andersonvacation.com');





//Zinreet - added new configuration file to avoid conflicts

//moved DOMAIN_NAME and SECONDARY_DOMAIN_NAME to configExtra.php



if (!file_exists(INC_PATH . 'configExtra.php')) {

    die('Config file configExtra.php is missing');

} else {

    include(INC_PATH . 'configExtra.php');

}



if (!file_exists(INC_PATH . 'functionsExtra.php')) {

    die('Function file functionsExtra.php is missing');

} else {

    include(INC_PATH . 'functionsExtra.php');

}





$start_execution_time = getExecutionTime( $start_execution_time ,' New Request', true);

$start_execution_time = getExecutionTime( $start_execution_time ,' Config.php Checkpoint-2');





////////////////////////////////////////////////////////////////





/**** ALL PAGES INCLUDE ****/

require INC_PATH.'phpMailer/PHPMailer.php';

require INC_PATH.'phpMailer/SMTP.php';

require_once(CLASS_PATH . 'emailFooter.php');

require_once(CLASS_PATH . 'DB.php');

if(isset($_GET['admintest'])){

	require_once(CLASS_PATH . 'andersondbtest.php');

}else{

	require_once(CLASS_PATH . 'andersondb.php');

}



require_once(INC_PATH . 'functions.php');

require_once(CLASS_PATH . 'zinDb.php');

$objectZin = checkClass("zinDb");

$start_execution_time = getExecutionTime( $start_execution_time ,' Config.php Checkpoint-3');



$object		= checkClass("andersondb");

$start_execution_time = getExecutionTime( $start_execution_time ,' Config.php Checkpoint-4');







require_once(INC_PATH . 'ip_detection.php');

$start_execution_time = getExecutionTime( $start_execution_time ,' Config.php Checkpoint-5');





$stripeTest	=	false;  // use stripe test mode

if(!$stripeTest) {



} else {



}

if(isset($_GET['stripUpdate'])) {

	

}



require_once(STRIPE_PATH . 'init.php');



$start_execution_time = getExecutionTime( $start_execution_time ,' Config.php Checkpoint-6');



/**** LIVE CHAT ON(true)/OFF(false) CONFIG ****/





//For SSL expirey date

$extraURI    =    (isset($_SERVER['REQUEST_URI']) && !empty($_SERVER['REQUEST_URI']))?$_SERVER['REQUEST_URI']:'';



/*if(!IsSecured()) {

	header('location: '.DOMAIN_NAME.$extraURI, true, 301);

}*/



/*if(strtotime("now")<strtotime("02 October 2021")) {

    if(!IsSecured()) {

        header('location: '.DOMAIN_NAME.$extraURI, true, 301);

    }

	if(DOMAIN_NAME!=SECONDARY_DOMAIN_NAME) {

		header('location: '.SECONDARY_DOMAIN_NAME.$extraURI, true, 301);

	}

} else {

	if(DOMAIN_NAME!=SECONDARY_DOMAIN_NAME) {

		header('location: '.SECONDARY_DOMAIN_NAME.$extraURI, true, 301);

	}

	if(IsSecured()) {

    	header('location: '.SECONDARY_DOMAIN_NAME.$extraURI, true, 301);

	}

	

} */



define('DOMAIN', '');

define('WEBSITE_URL', DOMAIN_NAME . WORKING_FOLDER);

define('WEBSITE_URL_LANGUAGE', WEBSITE_URL. $lang);

define('PDF_URL', WEBSITE_URL . 'pdf/');

define('PHP_SELF', '.' . str_replace(".php", "", $_SERVER['PHP_SELF']));

define('IMAGE_URL', WEBSITE_URL . 'images/');

define('TOUR_IMAGE_URL', IMAGE_URL . 'tourImage/');

define('TOUR_MAP_URL', IMAGE_URL . 'tourMap/');

define('PAGE_IMAGE_URL', IMAGE_URL . 'pages/');

define('KEYWORD_IMAGE_URL', IMAGE_URL . 'keyword/');

define('SECURITY_IMAGE_URL', WEBSITE_URL . 'images/website_images/security/');

define('KEYWORD_LOCATION_IMAGE_URL', IMAGE_URL . 'keywordslocations/');

define('DESTINATION_URL', WEBSITE_URL . 'destination/');

define('PROVINCE_URL', WEBSITE_URL . 'province/');

define('REGION_URL', WEBSITE_URL . 'region/');

define('PLACE_URL', WEBSITE_URL . 'place/');

define('TOUR_URL', WEBSITE_URL . 'trip/');

define('HOTEL_URL', WEBSITE_URL . 'hotel/');

define('BLOG_URL', WEBSITE_URL . 'blog/');

define('RESERVATION_URL', WEBSITE_URL . 'trip-reservation/');

define('PDF_ITIN_URL', WEBSITE_URL . 'pdf/itinerary/');



define('CURRENT_PAGE', WEBSITE_URL . $_SERVER['REQUEST_URI']);





/**** STATIC INTERNAL LINK CONFIG ****/

define('LINK_ERROR_404', WEBSITE_URL . 'error-404');

define('LINK_HOW_WE_TRAVEL', WEBSITE_URL . 'how-we-travel');

define('LINK_CONTACT_US', WEBSITE_URL . 'contact');

define('LINK_WHY_ANDERSON', WEBSITE_URL . 'why-anderson');

define('LINK_T_AND_C', WEBSITE_URL . 'terms-conditions');

define('LINK_INSURANCE', WEBSITE_URL . 'insurance');

define('LINK_DISCLAIMER', WEBSITE_URL . 'disclaimer');

define('LINK_ABOUT_US', WEBSITE_URL . 'about-us');

define('LINK_FAQ', WEBSITE_URL . 'faqs');

define('LINK_TESTIMONIAL', WEBSITE_URL . 'testimonials');

define('LINK_CUSTOM_GROUPS', WEBSITE_URL . 'custom-groups');

define('LINK_SPECIALS', WEBSITE_URL . 'specials');

define('LINK_TRAVEL_AGENT_PORTAL', WEBSITE_URL . 'travel-agent-portal');

define('LINK_SEARCH', WEBSITE_URL . 'search');

define('LINK_PREFERRED_PARTNERS', LINK_ABOUT_US . '?preferred-partners');

define('LINK_ACCREDITATIONS', LINK_ABOUT_US . '?accrediations-membership');

define('LINK_CUSTOM_GROUP_REQUESTS', WEBSITE_URL . 'custom-group-requests');

define('LINK_TOURS_CLASSIC_DISTINCTION', LINK_SEARCH . '?tripStyle=Distinction,Classic');

/*

define('REGION_URL', WEBSITE_URL_LANGUAGE . 'region/');

define('LINK_HOW_WE_TRAVEL', WEBSITE_URL_LANGUAGE . 'how-we-travel');

define('LINK_DISCLAIMER', WEBSITE_URL_LANGUAGE . 'disclaimer');

define('LINK_ABOUT_US', WEBSITE_URL_LANGUAGE . 'about-us');

define('LINK_INSURANCE', WEBSITE_URL_LANGUAGE . 'insurance');

define('LINK_T_AND_C', WEBSITE_URL_LANGUAGE . 'terms-conditions');

define('LINK_FAQ', WEBSITE_URL_LANGUAGE . 'faqs');

define('LINK_TESTIMONIAL', WEBSITE_URL_LANGUAGE . 'testimonials');

*/





/**** PRESET PAGE CONFIG ****/

$template	= "default.php";





$defaultDeposit		=	$object->getDefaultDeposit();

$showPrice		=	true;



/**** ETC ****/

define('HIGHLIGHTS_TO_SHOW', 8);

define('DEFAULT_CURRENCY', 1);  // 1 = CAD

define('ALT_CURRENCY', 2);  // 2 = USD

define('DEPOSIT', $defaultDeposit['DefaultDepositValue']);

define('YEARS', 25);

define('PHONE_NUMBER_LOCAL', "403.245.6200");  // 2 = USD



define('EMAIL_ADMIN','glam@adventures-abroad.com');

/* if override default Deposit */

if($defaultDeposit['OverrideEscorted']=='Y') {

	define('SALE_DEPOSIT', $defaultDeposit['SaleDepositValue']);

}



$start_execution_time = getExecutionTime( $start_execution_time ,' Config.php Checkpoint-7');



$tempPage='home';

if(isset($_GET['page']) && !empty($_GET['page']))

{

	$tempPage = (is_file(CONTENT_PATH . $_GET['page'] . '.php'))? $_GET['page'] : "error-404";

}





$skip_if_else = false;



if (array_key_exists($tempPage, $zr_env_config['available_pages_on_new_theme'])) {

	

	if($_GET['page'] == '') {

		$skip_if_else = false;

	}

	else{

		$query_string = $_SERVER['QUERY_STRING'];

		parse_str($query_string, $query_params);



		// print_r($query_params);



		// Check if the query parameters match the required parameters

		$required_params = [];

		parse_str($zr_env_config['available_pages_on_new_theme'][$tempPage], $required_params);





		// print_r($required_params);





		$match = true;

		foreach ($required_params as $key => $value) {

			if (!isset($query_params[$key]) || $query_params[$key] !== $value) {



				$match = false;

				break;

			}

		}



		if ($match) {

			$skip_if_else = true;

		}

	}

    

}



/*

if ($skip_if_else==false) {

    if($tempPage=='region' || $tempPage=='destination' || $tempPage=='home') {

    	if(isset($_SESSION['drList'])) {

    		$destinationRegionList	=	$_SESSION['drList'];

    	} else {

    		$destinationRegionList		=	$object->getDestinationRegionAvailable(true, NULL, $language);

    		$_SESSION['drList']			=	$destinationRegionList;

    // 		$start_execution_time = getExecutionTime( $start_execution_time ,'Config step 3.6.1');

    	}

    } else if($tempPage=='search') {

    	$destinationRegionList		=	$object->getDestinationRegionAvailable(true, true, $language);

    // 	$start_execution_time = getExecutionTime( $start_execution_time ,'Config step 3.6.2');

    } else {

    	if(isset($_SESSION['drList'])) {

    		$destinationRegionList	=	$_SESSION['drList'];

    	} else {

    		$destinationRegionList		=	$object->getDestinationRegionAvailable(true, NULL, $language);

    		$_SESSION['drList']			=	$destinationRegionList;

    // 		$start_execution_time = getExecutionTime( $start_execution_time ,'Config step 3.6.3');

    	}

    }

    

//     ksort($destinationRegionList['Keywords']);

// 	$destinations				=	$destinationRegionList['Destinations'];

// 	$regions					=	$destinationRegionList['Regions'];



// 	ksort($destinations);

// 	ksort($regions);

    

}

*/



$start_execution_time = getExecutionTime( $start_execution_time ,' Config.php Checkpoint-8');



$menuRegionList		=	$object->getMenuRegions();



include(INC_PATH.'howWeTravelDetails.php');



// ksort($destinationRegionList['Keywords']);

// $destinations				=	$destinationRegionList['Destinations'];

// $regions					=	$destinationRegionList['Regions'];



// ksort($destinations);

// ksort($regions);

//$regions	=	$object->getRegion();



/** Search History */

require_once(INC_PATH . 'search-history.php');



if(isset($_SERVER['HTTP_REFERER']) || !isset($_COOKIE['landing_page'])) {

	if(parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST)	!=	'www.andersonvacation.com') {

		setcookie("url_referer", $_SERVER['HTTP_REFERER'], time() + 2 * 60 * 60);

	}

	if(!isset($_COOKIE['landing_page'])) {

		setcookie("landing_page", 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], time() + 2 * 60 * 60);

	}

}



if (isset($_GET['gclid']) && !empty($_GET['gclid'])) {

	setcookie("gclid", $_GET['gclid'], time() + 2 * 60 * 60);

}





$redirectsOnOff	=	true;







/* Redirecting Script */

if($redirectsOnOff) {

	$redirects	=	$object->getRedirect();

	if(array_key_exists($_SERVER['REQUEST_URI'],$redirects)) {

		header("Location: ".DOMAIN_NAME.$redirects[$_SERVER['REQUEST_URI']], true, 301);

	}

}



$webDetails	=	$object->getWebsiteDetails($_SESSION['CurrencyCode']);

define('PHONE_NUMBER', $webDetails['base']['Phone']);

define('EMAIL_SALES', $webDetails['base']['SalesEmailContact']);

// Disable Booking

define('DISABLE_BOOKING', ($webDetails['base']['DisableOnlineBooking']=='Y')?true:false);







$awardImage			=	IMAGE_URL.'Award_DomesticCanada.png';

$displayAwardImage	=	false;





$bccEmail	=	array(

					//'webmaster@andersongrouptours.com'

					'glam@adventures-abroad.com'

					// 'aboycott@andersonvacations.ca'		

				);





				

define('TAWK_WEBHOOK_SECRET_KEY', "842d2591362ba03ef15e50db7146e9448dd23d5ea1d2004f880333f36b6ecf221cea32c56e047179194b58e6e959e8c6");

define('BLACK_FRIDAY', false);







$start_execution_time = getExecutionTime( $start_execution_time ,' Config.php Checkpoint-9');



?>