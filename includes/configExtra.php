<?php 


//Production
// define('DOMAIN_NAME', 'https://' . $_SERVER['SERVER_NAME']);
// define('SECONDARY_DOMAIN_NAME', 'https://www.' . 'andersonvacation.com');

// Test Server
// define('DOMAIN_NAME', 'https://' . $_SERVER['SERVER_NAME']);
// define('SECONDARY_DOMAIN_NAME', 'https://' . $_SERVER['SERVER_NAME']);

// // Lcoalhost
// define('DOMAIN_NAME', 'http://av.local' );
// define('SECONDARY_DOMAIN_NAME', 'http://av.local');

// /**** DB SETTINGS ****/
// define('DB_SERVER', 'localhost');
// define('DB_PORT', '');
// define('DB_NAME', 'anders96_ndb');
// define('DB_USERNAME', 'anders96_nsca');
// define('DB_PASSWORD', '$rqC{ty%FQo_');



define('WEBSITE_URL', DOMAIN_NAME . WORKING_FOLDER);
define('WORKING_FOLDER', '/');		// root is '/' or else '/name/'
define('WEBSITE_PATH', $_SERVER['DOCUMENT_ROOT'] . WORKING_FOLDER);
define('LINK_ABOUT_US', WEBSITE_URL . 'about-us');

/**** NEW DEFINED CONFIG ****/
define('CONTROLLER_PATH', WEBSITE_PATH.'/controllers/');
define('LINK_COVID_SAFETY', WEBSITE_URL . 'covid-safety');
define('LINK_ONLINE_BROCHURE', 'https://issuu.com/andersonvacationscanada/docs/canada-2023');
define('LINK_COMPANY_INFO', LINK_ABOUT_US . '?about-anderson-vacations');
define('LINK_STAFF_INFO', LINK_ABOUT_US . '?current-staff');
define('LINK_SUSTAINABILITY', WEBSITE_URL . 'sustainability');
define('LINK_ITDF', WEBSITE_URL . 'itdf');
define('LINK_DESTINATION_EXPERTS', WEBSITE_URL . 'destination-experts');
define('LINK_SEARCH_PLACE', WEBSITE_URL . 'search?place=');
define('LINK_THEME_PAGE_SEARCH_RESULTS', WEBSITE_URL . 'search?searchResults=');
define('LINK_SEARCH_REGION', WEBSITE_URL . 'search?region=');



// Zinreet
$zr_config = [
    "is_testmode" => 0, // 1 means test mode, 0 means production mode
	"activeTheme" => "av01",
	"test_config" => [
		"enable_pixels" => 0,
		"smtp_email" => [
			"host" => "sandbox.smtp.mailtrap.io",
			"port" => 587,
			"username" => "cc0a7a153995d4",
			"password" => "3cf485e3d7459b"
		]
	],
	"prod_config" => [
		"enable_pixels" => 1,
		"smtp_email" => [
			"host" => "smtp.office365.com",
			"port" => 587,
			"username" => "infotech@andersonvacations.ca",
			"password" => "HaworthiaDust@2022"
		],
		"available_pages_on_new_theme" => [
			"home" => "page=home", //page = home
			"region" => "page=region&q=australia", //page=region&q=australia
			"tour" => "page=tour", //page=tour&q=8-day-anchorage-seward-denali-explorer
			"contact"=> "page=contact"
		]
	],

];


$zr_env_config = $zr_config['is_testmode'] == 1 ? $zr_config['test_config'] : $zr_config['prod_config'];


?>