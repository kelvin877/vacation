<?php
ini_set('session.gc_maxlifetime', 6 * 60 * 60);
session_start();



require_once ($_SERVER['DOCUMENT_ROOT'] . '/av-admin/includes/config.php');



//require_once ('/home/avacation/public_html/av-admin/includes/config.php');

//if(LOGIN_STATUS != LOGGED) header ('location: ' . ADMIN_LINK . 'login.php');

// reset variable
$pageName		= "home";
$pageContent	= array();


if((!isset($_SESSION['LoggedStatus']['Stat']) || $_SESSION['LoggedStatus']['Stat']!='LOGGED') && $_GET['page'] != 'forgot-password') {
	$prevPage	=	$_GET['page'];
	$_GET['page']	=	"login";
}

// determines the filename from the url 
if(isset($_GET['page']) && !empty($_GET['page']))
{
	$pageName = (is_file(CONTENT_PATH . $_GET['page'] . '.php'))? $_GET['page'] : "error-404";
}//eof IF

// defines page title from URL
$pageTitle			= ucwords(str_replace('-', ' ', $pageName));

// defines which file in "contents" folder need to be loaded intially
$contentFileName	= $pageName . ".php";
$pageContent[]		= $contentFileName;
// defines which file in folder "pages" need to be loaded
$pageFileName = (is_file(PAGE_PATH . $contentFileName))? $contentFileName : 'default.php'; 

require_once(PAGE_PATH . $pageFileName); 
?>