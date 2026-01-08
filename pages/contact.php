<?php 
session_start();
if(isset($_POST['form'])){
    $form = $_POST['form'];
    $formvalidation = true;

    $contactname = (isset($_POST['form']['fname']) && isset($_POST['form']['lname']))?$_POST['form']['fname'].' '.$_POST['form']['lname']:'';
    $email		 = (isset($_POST['form']['email']))?$_POST['form']['email']:'';
    $message     = (isset($_POST['form']['message']))? $_POST['form']['message']:'';

    $badMessageArray	=	array('http','www');  //not allowed in message
	foreach($badMessageArray as $a) {
        if (stripos($message,$a) !== false) { $formvalidation = false; $urlbad=true; };
    }

    $required	= array('fname', 'lname', 'email', 'message', 'captchacode');
    foreach($form as $key => $value){
        foreach($required as $r){
            if($r == $key){
                if($value == "") $formvalidation = false; // check if data not entered
            }
        }
    }

	$pattern	= '/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,6}$/i';
	$email		= strtolower($email);
    $emailError = (!preg_match($pattern, $email))? $formvalidation = false : NULL;		// check email format
    
    if($formvalidation){
        // $to = "mlee@adventures-abroad.com";

        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= "Sender: Contact Form <info@andersonvacations.com>\r\n";
        // $headers .= "Bcc: " . EMAIL_ADMIN ."\r\n";
        $headers .= "From: ".$email. "\r\n";

        $subject = "[Anderson Vacations] Contact us -".$contactname;

        $mailMessage = "Contact Name: $contactname \r\n";
        $mailMessage .= "Email: $email \r\n";
        $mailMessage .= "Message: $message";

        $mailMessage .= getEmailFooter();
		
		if(fakeSendEmail($email)) {
			header('Location: ./contact&success');
		} else {
			if(mail($to, $subject, $mailMessage, $headers)){
				header('Location: ./contact&success');
			}else{
				header('Location: ./contact&error');
			}
		}
    }else{
        header('Location: ./contact&error');
    }
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Contact';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
// require_once(TEMPLATE_PATH . 'home.php');

//Zinreet - Load page from theme folder instead of templates folder
//if file exists in theme folder, load it, otherwise load from templates folder 
// defines file for contents


 //check if Controller file exists with same name in Controllers directory
 $controllerFile = CONTROLLER_PATH . $pageName . '.php';
 if(file_exists($controllerFile)) {
     require_once($controllerFile);
 }

loadThemePage($pageName, $pageContent);

?>