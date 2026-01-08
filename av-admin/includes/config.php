<?php 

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





error_reporting(0);		// 0 = none || -1 = all

ini_set('display_errors', '1');



header('Cache-Control: max-age=900');



/**** TIME ****/

date_default_timezone_set('America/Vancouver');

define('TODAY', date("d M Y", time()));

define('TODAY_LONG', date("D, d M Y", time()));

define('TODAY_US', date("M d, Y", time()));

define('TODAY_US_LONG', date("D, F jS, Y", time()));



/**** DB SETTINGS ****/

define('DB_SERVER', 'localhost');

define('DB_PORT', '');

define('DB_NAME', 'anders96_ndb');

define('DB_USERNAME', 'anders96_nsca');

define('DB_PASSWORD', '$rqC{ty%FQo_');



/**** FILE PATH SETTINGS ****/

define('WORKING_FOLDER', '/av-admin/');		// root is '/' or else '/name/'

define('WEBSITE_PATH', $_SERVER['DOCUMENT_ROOT'] . WORKING_FOLDER);

define('WEBSITE_ORIGIN_PATH', $_SERVER['DOCUMENT_ROOT'] . '/');

//define('WEBSITE_PATH','/home/avacation/public_html/av-admin/');

define('CLASS_PATH', WEBSITE_PATH . 'class/');

define('AJAX_PATH', WEBSITE_PATH . 'ajax/');

define('CSS_PATH', WORKING_FOLDER . 'css/');

define('JS_PATH', WORKING_FOLDER . 'js/');

define('GALLERY_JS_PATH', WORKING_FOLDER . 'galleryupload/js/');

define('GALLERY_CSS_PATH', WORKING_FOLDER . 'galleryupload/css/');

define('FONT_PATH', WEBSITE_PATH . 'fonts/');

define('META_PATH', WEBSITE_PATH . 'metas/');

define('CONTENT_PATH', WEBSITE_PATH . 'contents/');

define('PAGE_PATH', WEBSITE_PATH . 'pages/');

define('CURRENT_FOLDER', basename(getcwd()) . '/');

define('IMAGE_PATH', WEBSITE_PATH . 'images/');

define('GALLERY_PATH', IMAGE_PATH . 'gallery/');

define('ROOT_PATH', $_SERVER['DOCUMENT_ROOT'] . '/');

define('ROOT_IMAGE_PATH', ROOT_PATH . 'images/');

define('INC_PATH', WEBSITE_PATH . 'includes/');

define('TEMPLATE_PATH', WEBSITE_PATH . 'templates/');

define('XML_PATH', ROOT_PATH . 'xml/');





define('BLOG_BANNER_IMAGE_PATH', WEBSITE_ORIGIN_PATH . 'images/blogs/banner/');

define('BLOG_BANNER_IMAGE_DRAFT_PATH', WEBSITE_ORIGIN_PATH . 'images/blogs/bannerDraft/');

define('BLOG_THUMBNAIL_IMAGE_PATH', WEBSITE_ORIGIN_PATH . 'images/blogs/thumbnail/');

define('BLOG_THUMBNAIL_IMAGE_DRAFT_PATH', WEBSITE_ORIGIN_PATH . 'images/blogs/thumbnailDraft/');



define('PROMOTION_IMAGE_PATH', WEBSITE_ORIGIN_PATH . 'images/promo/');



/**** FILE LINK SETTINGS ****/

if(isset($_SERVER['HTTPS'])) {

	define('DOMAIN_NAME', 'https://' . $_SERVER['SERVER_NAME'].'/av-admin/');

} else {

	define('DOMAIN_NAME', 'http://' . $_SERVER['SERVER_NAME'].'/av-admin/');

}



define('DOMAIN', '');

define('WEBSITE_URL', DOMAIN_NAME);

define('ORIGIN_WEBSITE_URL', 'https://' . $_SERVER['SERVER_NAME'].'/');

//define('WEBSITE_URL', DOMAIN_NAME);

define('PDF_URL', WEBSITE_URL . 'pdf/');

define('PHP_SELF', '.' . str_replace(".php", "", $_SERVER['PHP_SELF']));

define('IMAGE_URL', WEBSITE_URL . 'images/');

define('GALLERY_URL', WEBSITE_URL . 'galleryupload/index.php');



define('TOUR_IMAGE_URL', ORIGIN_WEBSITE_URL . 'images/tours/');



define('GALLERY_DOWNLOAD_URL', WEBSITE_URL . 'submission/downloadGalleryImage.php');

define('CLONE_GALLERY_MAPS',true);





/**** STATIC INTERNAL LINK CONFIG ****/

define('LINK_ERROR_404', WEBSITE_URL . 'error-404');

define('LINK_LOGIN', WEBSITE_URL . 'login');



/**** ALL PAGES INCLUDE ****/

require INC_PATH.'phpMailer/PHPMailer.php';

require INC_PATH.'phpMailer/SMTP.php';

require_once(CLASS_PATH . 'DB.php');

require_once(CLASS_PATH . 'andersondb.php'); 

require_once(CLASS_PATH . 'zindb.php'); // Zinreet Extra DB functions

require_once(CLASS_PATH . 'users.php');







require_once(INC_PATH . 'ip_detection.php');

require_once(INC_PATH . 'functions.php'); 



/**** LIVE CHAT ON(true)/OFF(false) CONFIG ****/





/**** PRESET PAGE CONFIG ****/

$template	= "default.php";

$users		= checkClass("users");

$object	= checkClass("andersondb");

$zinDbObj	= checkClass("zindb");



$object->run("SET NAMES 'UTF8'");











/**** ETC ****/

define('DEFAULT_TABLE_AMOUNT', '30');

define('BANNER_IMAGE_QUALITY', '100');

define('AGENT_DEALS_IMAGE_QUALITY', '90');

define('THUMNBAIL_QUALITY', '65');





define('EMAIL_ADMIN','glam@adventures-abroad.com');





if(isset($_SESSION['LoggedStatus']['ID'])) {

	$userData				=	$users->userData($_SESSION['LoggedStatus']['ID']);

	$userData				=	$userData[array_key_first($userData)];

	$GLOBALS['Permissions']	=	$userData['Permissions'];

}



?>