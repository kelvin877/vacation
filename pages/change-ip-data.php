<?php 
if(isset($_POST['form'])){
    $newCurrency = $_POST['form']['currency'];

    $currenciesDetails	=	$object->getCurrency($newCurrency); //get currency data from database
	$_SESSION['ExchangeRate']			=	$currenciesDetails['ExchangeRate'];
	$_SESSION['ExchangeRateArchive']	=	($currenciesDetails['ExchangeRateArchive']=='Y')?true:false;	
	$_SESSION['BookingOnlineAvailable']	=	($currenciesDetails['BookingOnlineAvailable']=='Y')?true:false;	
	$_SESSION['DepartureCountry']		=	$currenciesDetails['DepartureCountry'];	
	$_SESSION['CurrencyName']			=	$currenciesDetails['CurrencyName'];	
    $_SESSION['CurrencySymbol']			=	$currenciesDetails['CurrencySymbol'];	
    
    $_SESSION['CurrencyCode']	=	$newCurrency; //set currency
    setcookie('CurrencyCode', $newCurrency, time() + (86400 * 30), "/");

    if($newCurrency == "CAD"){ //Set new country
        $_SESSION['CurrentCountry']	   =    "Canada"; //Canada
        setcookie('CurrentCountry', "Canada", time() + (86400 * 30), "/");	
    }else if($newCurrency == "USD"){
        $_SESSION['CurrentCountry']	   =    "United States"; //United States
        setcookie('CurrentCountry', "United States", time() + (86400 * 30), "/");	
    }
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Change Currency';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>