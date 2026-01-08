<?php

function getClientID(){
    $ga = explode(".", $_COOKIE['_ga']);
    $clientID = $ga[count($ga)-1];
    return $clientID;
}

function getGCLID() {
	if (!empty($_COOKIE['gclid']))
		return $_COOKIE['gclid'];
	return NULL;
}

function getClientIPAddress(){
    return $_SERVER['REMOTE_ADDR'];
}

function getReferrer(){
    return $_COOKIE['calltrk_referrer'];
}

function getUrlReferrer(){   // non-AV landing page
	if(isset($_COOKIE['url_referer'])) return $_COOKIE['url_referer']; else return false;
}
function getLandingPage(){   // initial AV landing page
	if(isset($_COOKIE['landing_page'])) return $_COOKIE['landing_page']; else return false;
}

function getIPCountry(){
	if(isset($_COOKIE['CurrentCountry'])) {
		return "Client Country: ".$_COOKIE['CurrentCountry'];
	}
    return;
}
function getIPRegion(){
	if(isset($_COOKIE['CurrentRegion'])) {
		return "Client Region: ".$_COOKIE['CurrentRegion'];
	}
    return;
}
function getIPCity(){
	if(isset($_COOKIE['CurrentCity'])) {
		return "Client City: ".$_COOKIE['CurrentCity'];
	}
    return;
}

function getSource(){
    $trafficSource = explode('|', $_COOKIE['initialTrafficSource']);
	$stringBuilder = "<br />";

	foreach($trafficSource as $svalue){
		$source = explode('=', $svalue);
		if($source[0] == "utmcsr") $stringBuilder .= "Campaign source: ".$source[1]."<br />";
		if($source[0] == "utmcmd") $stringBuilder .= "Campaign medium: ".$source[1]."<br />";
		if($source[0] == "utmccn") $stringBuilder .= "Campaign name: ".$source[1]."<br />";
		if($source[0] == "utmcct") $stringBuilder .= "Campaign content: ".$source[1]."<br />";
		if($source[0] == "utmctr") $stringBuilder .= "Campaign term: ".$source[1]."<br />";
	}

    return $stringBuilder;
}


function getEmailFooter(){
    $output = "<br /><br /><br /><br />";
    $output .= "---------------<br />";
    $output .= "FOR I.T. & MARKETING USE <br /><br />";
    $output .= "IP ADDRESS: " . getClientIPAddress() . "<br />";
    $output .= "GA CID: " . getClientID() . "<br />";
	if (!empty(getGCLID())) {
		$output .= "GCLID: " . getGCLID() . "<br />";
	}
	$output .= "REFERRER: " . getReferrer() . "<br /><br />";
	if(getUrlReferrer()!=false) $output .= "URL REFERRER: " . getUrlReferrer() . "<br />";
	if(getLandingPage()!=false) $output .= "INITIAL LANDING PAGE: " . getLandingPage() . "<br />";
	$output .= getSource() . "<br />";
	$output .= getIPCountry() . "<br />";
	$output .= getIPRegion() . "<br />";
	$output .= getIPCity();
    return $output;
}
?>