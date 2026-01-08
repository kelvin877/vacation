<?php 
$start_execution_time = getExecutionTime( $start_execution_time ,' ip_detection.php Entry Point');

if(!isset($_GET['ip']))	$clientIP = (isset($_SERVER['REMOTE_ADDR']))? $_SERVER['REMOTE_ADDR'] : NULL;
else $clientIP 		= $_GET['ip'];

$start_execution_time = getExecutionTime( $start_execution_time ,' ip_detection.php Checkpoint-0.1');

// $clientHost			= (!empty($clientIP))? gethostbyaddr($clientIP) : NULL;
// $start_execution_time = getExecutionTime( $start_execution_time ,' ip_detection.php Checkpoint-0.2');

// $clientAgent		= (isset($_SERVER['HTTP_USER_AGENT']))? $_SERVER['HTTP_USER_AGENT'] : NULL;
// $start_execution_time = getExecutionTime( $start_execution_time ,' ip_detection.php Checkpoint-0.3');


if(isset($_GET['snippet'])) {
	print_r($_COOKIE);
}

$start_execution_time = getExecutionTime( $start_execution_time ,' ip_detection.php Checkpoint-1');
	
if((!isset($_SESSION['CurrencyCode']) || isset($_GET['ipAdmin']) || !isset($_COOKIE['CurrencyCode']))){

	$apiKey	=	'26157136dd2812f2687008e5fceaf00a84f451d22e1b8b357085f8c4';
	$ch = curl_init();
	
	curl_setopt($ch, CURLOPT_URL, "https://api.ipdata.co/$clientIP?api-key=$apiKey");
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
	curl_setopt($ch, CURLOPT_HEADER, FALSE);
	
	curl_setopt($ch, CURLOPT_HTTPHEADER, array(
	  "Accept: application/json"
	));
	
	$ipdata = curl_exec($ch);
	$ipdata = json_decode($ipdata,true); 
	curl_close($ch);
	
	if(isset($_GET['ipAdmin'])) {
		echo 'First<br />';
		print_r($ipdata);
	}
	
	$start_execution_time = getExecutionTime( $start_execution_time ,' ip_detection.php Checkpoint-2');
	
	
	if(!isset($ipdata['currency']['code'])) {
		//$apiKey	=	'39e9c7u6fk9ce4';
		//$apiKey	=	'fm2vape9081fwq';
		//$apiKey	=	'0urzjt63kmue7q';
		//$apiKey	=	'31af0rne4lqp7h';
		//$apiKey		=	'yyum2xlojuf7bv26';  // with Jai's email
		
		$apiKey		=	'esef4no9rp232yiy';  // with Andres account from June 17 2024
		
		$ch = curl_init();
		
		curl_setopt($ch, CURLOPT_URL, "https://api.ipregistry.co/$clientIP?key=$apiKey");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_HEADER, FALSE);
		
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
		  "Accept: application/json"
		));
		
		$ipdata = curl_exec($ch);
		$ipdata = json_decode($ipdata,true); 
		curl_close($ch);
		
		if(isset($_GET['ipAdmin'])) {
			echo '2nd<br />';
			print_r($ipdata);
		}
		
		$_SESSION['CurrentCountry']			=	$ipdata['location']['country']['name'];
		setcookie('CurrentCountry', $_SESSION['CurrentCountry'], time() + (86400 * 30), "/");
		
		$_SESSION['CurrentRegion']			=	$ipdata['location']['region']['name'];
		setcookie('CurrentRegion', $_SESSION['CurrentRegion'], time() + (86400 * 30), "/");	
		
		$_SESSION['CurrentCity']			=	$ipdata['location']['city'];
		setcookie('CurrentCity', $_SESSION['CurrentCity'], time() + (86400 * 30), "/");	
		
		$start_execution_time = getExecutionTime( $start_execution_time ,' ip_detection.php Checkpoint-2.1');
		
	} else {
		
		$_SESSION['CurrentCountry']			=	$ipdata['country_name'];
		setcookie('CurrentCountry', $_SESSION['country_name'], time() + (86400 * 30), "/");
		
		$_SESSION['CurrentRegion']			=	$ipdata['region'];
		setcookie('CurrentRegion', $_SESSION['CurrentRegion'], time() + (86400 * 30), "/");	
		
		$_SESSION['CurrentCity']			=	$ipdata['city'];
		setcookie('CurrentCity', $_SESSION['CurrentCity'], time() + (86400 * 30), "/");	
		
		
	}
	
	$start_execution_time = getExecutionTime( $start_execution_time ,' ip_detection.php Checkpoint-3');

	$currenciesDetails	=	$object->getCurrency($ipdata['currency']['code']);
	
	$start_execution_time = getExecutionTime( $start_execution_time ,' ip_detection.php Checkpoint-4');
	
	if(empty($currenciesDetails['CurrencyName'])) {
		$_SESSION['CurrencyCode']	=	'CAD';
		setcookie('CurrencyCode', 'CAD', time() + (86400 * 30), "/");
	} else {
		$_SESSION['CurrencyCode']	=	$ipdata['currency']['code'];
		setcookie('CurrencyCode', $ipdata['currency']['code'], time() + (86400 * 30), "/");
	}
	if(empty($currenciesDetails['CurrencyName'])) {
		$currenciesDetails	=	$object->getCurrency($_SESSION['CurrencyCode']);
	}
	
	$_SESSION['ExchangeRate']			=	$currenciesDetails['ExchangeRate'];
	$_SESSION['ExchangeRateArchive']	=	($currenciesDetails['ExchangeRateArchive']=='Y')?true:false;	
	$_SESSION['BookingOnlineAvailable']	=	($currenciesDetails['BookingOnlineAvailable']=='Y')?true:false;	
	
	$_SESSION['DepartureCountry']		=	$currenciesDetails['DepartureCountry'];	
	$_SESSION['CurrencyName']			=	$currenciesDetails['CurrencyName'];	
	$_SESSION['CurrencySymbol']			=	$currenciesDetails['CurrencySymbol'];	
	
	$start_execution_time = getExecutionTime( $start_execution_time ,' ip_detection.php Checkpoint-5');
	
	if(isset($_GET['ipAdmin'])) {
		print_r($_SESSION);
	}
	
}

define('CLIENT_IP', $clientIP);
?>