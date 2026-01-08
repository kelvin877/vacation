<?php

define('DB_SERVER', 'localhost');
define('DB_PORT', '');
define('DB_NAME', 'anders96_ndb');
define('DB_USERNAME', 'anders96_nsca');
define('DB_PASSWORD', '$rqC{ty%FQo_');




define('WORKING_FOLDER', '/');		// root is '/' or else '/name/'
define('WEBSITE_PATH', $_SERVER['DOCUMENT_ROOT'] . WORKING_FOLDER);


define('CLASS_PATH', WEBSITE_PATH . 'class/');
define('AJAX_PATH', WEBSITE_PATH . 'ajax/');
define('CSS_PATH_DETECT', WEBSITE_PATH . 'css/');
define('CSS_PATH', WORKING_FOLDER . 'css/');
define('JS_PATH', WORKING_FOLDER . 'js/');
define('JS_PATH_DETECT', WORKING_FOLDER . 'js/');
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


require_once(CLASS_PATH . 'DB.php');
require_once(CLASS_PATH . 'andersondb.php');

require_once(INC_PATH . 'functions.php');

$object		= checkClass("andersondb");

?>