<?php 
session_start();
$valid = true;

$countryList = $object->getCountry();
$canadaProvince = $object->getStateList(38);    //get canada provinces
$usState = $object->getStateList(224);  //get usa states

if(isset($_POST['form'])){
    $insuranceForm = $_POST['form'];
    $formvalidation = true;

    $required	= array('fname', 'lname', 'email', 'tourname', 'tourdate', 'cost', 'captchacode');
    foreach($formvalidation[0] as $key => $value){
        foreach($required as $r){
            if($r == $key){
                if($value == "") $formvalidation = false; // check if data not entered
            }
        }
    }

    $email = $insuranceForm[0]['email'];
	$pattern	= '/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,6}$/i';
	$email		= strtolower($email);
    $emailError = (!preg_match($pattern, $email))? $formvalidation = false : NULL;		// check email format
    
    if (!isset($_SESSION['security_code'])) $_SESSION['security_code'] = NULL;
	$captchacode	=	$insuranceForm['captchacode'];
	if (!isset($captchacode) || $captchacode != $_SESSION['security_code']){		// check captcha
		if (isset($_SESSION['security_code'])) unset($_SESSION['security_code']);
		$captchacodeError = "Invalid";
    }
    unset($insuranceForm['captchacode']);
    
    if($formvalidation){
        $to = "mlee@adventures-abroad.com";
        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= "Sender: Contact Form <info@andersonvacations.com>\r\n";
        // $headers .= "Bcc: " . EMAIL_ADMIN ."\r\n";
        $headers .= "From: ".$email. "\r\n";
    
        $subject	= "[Anderson Vacations] - Insurance";
    
        $mailMessage = "";
    
        $x = 1;
        foreach($insuranceForm as $fvalue){
            $mailMessage .= "Traveller ".$x."\n\n";
            $mailMessage .= "Name: ".$fvalue['fname']." ".$fvalue['lname']."\n\n";
            $mailMessage .= "Email: ".$fvalue['email']."\n\n";
            $mailMessage .= "Phone: ".$fvalue['phone']."\n\n";
            $mailMessage .= "Country: ".$fvalue['country']."\n\n";
            $mailMessage .= "State/Province: ".$fvalue['state']."\n\n";
            $mailMessage .= "Tour Name: ".$fvalue['tourname']."\n\n";
            $mailMessage .= "Tour Dates: ".$fvalue['tourdate']."\n\n";
            $mailMessage .= "Tour Cost: $".$fvalue['cost']."\n\n\n\n\n";
            $x++;
        }
        $mailMessage .= getEmailFooter();

        if($valid == true){
            mail($to, $subject, $mailMessage, $headers);
            header('Location: ./insurance&success');
        }else{
            header('Location: ./insurance&error');
        }
    }else{
        header('Location: ./insurance&error');
    }
    
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Insurance';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>