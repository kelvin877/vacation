<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/includes/config.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/class/emailFooter.php');


if(isset($_POST['form'])){
    $form = $_POST['form'];
    $formvalidation = true;

    //Check if mandatory field has been entered
    $required = array('fname', 'lname', 'email', 'phone', 'address', 'city', 'province', 'zipcode');
    foreach($form as $key => $value){
        foreach($required as $r){
            if($r == $key){
                if($value == "") $formvalidation = false; // check if data not entered
            }
        }
    }

    $email = $form['email'];
    $pattern	= '/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,6}$/i';
	$email		= strtolower($email);
    $emailError = (!preg_match($pattern, $email))? $formvalidation = false : NULL;		// check email format
    
    if($formvalidation){ //send email
        $name = $form['fname'] . " " . $form['lname'];

        $to = EMAIL_SALES;
        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers 	.= "From: ".EMAIL_SALES." \r\n";
		$headers 	.= "Reply-To: $email \r\n";
		$headers 	.= "BCC: ".implode(',',$bccEmail). "\r\n";
		$headers 	.= "X-Mailer: PHP/" . phpversion();
        $subject = "[Anderson Vacations] - Travel Agent Brochure Request";
        // $headers .= "Sender: Contact Form <info@andersonvacations.com>\r\n";
        // $headers .= "From: ".$email. "\r\n";

   
        
        $mailMessage .= "";
        $mailMessage .= "Name: ".$form['fname'] . " " . $form['lname']. " " . $form['title'] . "\n\n";
        $mailMessage .= "Email: ". $form['email']."\n\n";
        $mailMessage .= "Phone number: ". $form['phone'] . "\n\n\n";
        $mailMessage .= "Address: " . $form['address'] . "\n\n";
        $mailMessage .= "City: " . $form['city'] . "\n\n";
        $mailMessage .= "State/Province: " . $form['province'] . "\n\n";
        $mailMessage .= "Zipcode: " . $form['zipcode'] . "\n\n\n";
        $mailMessage .= "Special Offer (Keep up to date on specials offers): " . $form['specialoffer'] . "\n\n";
        $mailMessage .= "Additional Comments: " . $form['additionalnote'] . "\n\n";
        if($form['travelagent'] == "yes"){
            $mailMessage .= "Traven Agent: \n\n";
            $mailMessage .= "\t Are you a travel agent?: " .$form['travelagent'] . "\n\n";
            $mailMessage .= "\t IATA#: " . $form['iata'] . "\n\n";
            $mailMessage .= "\t Agency Name: " . $form['agencyname'] . "\n\n";
            $mailMessage .= "\t Consortia: " . $form['consortia'] . "\n\n";
        }
        $mailMessage .= "Requested brochures: \n\n";
        $idx = 1;
        foreach($form['brochures'] as $item){
            $mailMessage .= "\t" . $idx . ". " . $item[0] . ": "; 
            $mailMessage .= "Quantity: " . $item[1];
            $mailMessage .= "\n\n";
            $idx++;
        }

        $mailMessage .= getEmailFooter();

        if(mail($to, $subject, $mailMessage, $headers)){
            echo json_encode(true);
        }else{
            echo json_encode(false);
        }
    }else{
        echo json_encode(false);
    }
}
?>