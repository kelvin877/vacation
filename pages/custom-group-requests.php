<?php
session_start();

$regionDestination = $object->getDestinationRegionAvailable();
$destinationList = $object->getDestinationByRegion();
$regionList = $object-> getAllRegions();
$valid = true;

if(isset($_POST['form'])){
    $customrequestform = $_POST['form'];
    $formvalidation = true;

    $required = array("name", "groupsize", "dates", "itinerary", "phone", "email", "captchacode");
    foreach($customrequestform as $key => $value){
        foreach($required as $r){
            if($r == $key){
                if($value == "") $formvalidation = false; // check if data not entered
            }
        }
    }

    $email = $customrequestform['email'];
    $pattern	= '/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,6}$/i';
	$email		= strtolower($email);
    $emailError = (!preg_match($pattern, $email))? $formvalidation = false : NULL;		// check email format
    
    if (!isset($_SESSION['security_code'])) $_SESSION['security_code'] = NULL;
	$captchacode	=	$customrequestform['captchacode'];
	if (!isset($captchacode) || $captchacode != $_SESSION['security_code']){		// check captcha
		if (isset($_SESSION['security_code'])) unset($_SESSION['security_code']);
		$captchacodeError = "Invalid";
    }
    unset($customrequestform['captchacode']);

    $region = $regionList[(int)$customrequestform['region'] - 1];

    if($formvalidation){
        $to = "mlee@adventures-abroad.com";
        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= "Sender: Contact Form <info@andersonvacations.com>\r\n";
        // $headers .= "Bcc: " . EMAIL_ADMIN ."\r\n";
        $headers .= "From: ".$email. "\r\n";
    
        $subject	= "[Anderson Vacations] - Custom Group Requests - ".$customrequestform['name'];
    
        $mailMessage = "";
        $mailMessage .= "Name: ".$customrequestform['name']."\n\n";
        $mailMessage .= "Email: ".$customrequestform['email']."\n\n";
        $mailMessage .= "Phone: ".$customrequestform['phone']."\n\n";
        $mailMessage .= "Address: ".$customrequestform['address']."\n\n";
        $mailMessage .= "Region: ".$region['RegionName']."\n\n";
        $mailMessage .= "Destination: ".$customrequestform['destination']."\n\n";
        $mailMessage .= "Group Size: ".$customrequestform['groupsize']."\n\n";
        $mailMessage .= "Dates: ".$customrequestform['dates']."\n\n";
        $mailMessage .= "Requested Itinerary: ".$customrequestform['itinerary']."\n\n";
        $mailMessage .= "Special Requests / Comments : ".$customrequestform['specialrequest']."\n\n";
        $mailMessage .= "Organisation Name: ".$customrequestform['organisation']."\n\n";
        $mailMessage .= getEmailFooter();
    
        if($valid == true){
            mail($to, $subject, $mailMessage, $headers);
            header('Location: ./custom-group-requests&success');
        }else{
            header('Location: ./custom-group-requests&error');
        }
    }else{
        header('Location: ./custom-group-requests&error');
    }
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Custom Group Requests';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>