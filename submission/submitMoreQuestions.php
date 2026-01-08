<?php
require_once ($_SERVER['DOCUMENT_ROOT'] . '/includes/config.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/class/emailFooter.php');

if(isset($_POST['form'])){
    $form = $_POST['form'];
    $formvalidation = true;

    $required = array("name", "email", "message");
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
    
	
    if($formvalidation){
		$contentArray	=	array();
        $to = EMAIL_SALES;
        $bccEmail    =   array("kliestyo@adventures-abroad.com");
		//$to = 'glam@adventures-abroad.com';
        // $to = "kliestyo@adventures-abroad.com";
        //$bccEmail    =   array('kliestyo@adventures-abroad.com');

        /*$headers  = 'MIME-Version: 1.0' . "\r\n";
        //$headers .= "Sender: Contact Form <info@andersonvacations.ca>\r\n";
        // $headers .= "Bcc: " . EMAIL_ADMIN ."\r\n";
        //$headers .= "From: ".$email. "\r\n";
		$headers 	.= "From: ".EMAIL_SALES." \r\n";
		$headers 	.= "Reply-To: $email \r\n";
		$headers 	.= "BCC: ".implode(',',$bccEmail). "\r\n";
		$headers 	.= "X-Mailer: PHP/" . phpversion(); */
        $subject	= "[Anderson Vacations] - ".$form['form'];
    
        $mailMessage = "";
        $mailMessage .= "Name: ".$form['name'] ."<br /><br />";
        $mailMessage .= "Email: ".$form['email'] ."<br /><br />";
        /*if (!empty($form['country'])) {
			$contentArray['Country']	=	$form['country'];
            $mailMessage    .=  "Country: " . $form['country'] . "<br /><br />";
        } */
        $mailMessage .= "Am I a travel agency? " . $form['travelagent'] . "<br /><br />"; $contentArray['Am I a travel agency?']	=	$form['travelagent'];
        $mailMessage .= "Subscribe to newsletter? " . $form['newsletterSubscribe'] . "<br /><br />"; $contentArray['Subscribe to newsletter?']	=	$form['newsletterSubscribe'];
        $mailMessage .= "Message: <br /><br />";
        $mailMessage .= $form['message'] ."<br /><br />"; $contentArray['Message']	=	$form['message'];
		$mailMessage .= "Current Page: ".$form['currentPage']; $contentArray['Current Page']	=	$form['currentPage'];
        $mailMessage .= $emailData	=	getEmailFooter();  $contentArray['Email Data']	=	$emailData;

        /*if(mail($to, $subject, $mailMessage, $headers)){
            echo json_encode(true);
        }else{
            echo json_encode(false);
        }*/
		
		$insertToDB	=	array(
			'Name'		=>	$form['name'],
			'Email'		=>	$form['email'],
			'Content'	=>	json_encode($contentArray),
            'GCLID'     =>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL
		);
		
		if($form['form']=='Got A Question') {
			$insertToDB['FormType']	=	'3';
		}
		if($form['form']=='Contact Us') {
			$insertToDB['FormType']	=	'1';
		}
		
		$sendArray	=	array(
			'fromAddress'	=>	'infotech@andersonvacations.ca',
			'fromName'		=>	'Anderson Vacations',
			'toAddress'		=>	$to,
			'subjectLine'	=>	$subject,
            'message'		=>	$mailMessage,
            'html'          =>  true,
            /*'bcc'         =>  array(
                'glam@adventures-abroad.com'
            )*/
            'bcc'           =>  array(
                'kliestyo@adventures-abroad.com',
            )
        );

        if ($form['newsletterSubscribe'] == 'YES') {
            $newsletterSubscribe    =   array(
                'Name'      =>  !empty($form['name']) ? trim(ucwords(strtolower($form['name']))) : NULL,
                'Email'     =>  !empty($form['email']) ? trim(strtolower($form['email'])) : NULL,
                'Country'   =>  !empty($form['country']) ? $form['country'] : NULL,
                'IsAgent'   =>  $form['travelagent'] == 'YES' ? 'Y' : 'N',
                'GCLID'     =>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL
            );
        }
/* if($form['email']=='glam@adventures-abroad.com') {
	
	
	
	 // Send data to totem using cURL
            $totemData  =   array(
                'Name'                  =>  $form['name'],
                'Email'                 =>  $form['email'],
                'Country'               =>  !empty($form['country']) ? $form['country'] : NULL,
                'TravelAgency'          =>  $form['travelagent'],
                'NewsletterSubscribe'   =>  $form['newsletterSubscribe'],
                'Message'               =>  $form['message'],
                'CurrentPage'           =>  $form['currentPage'],
                'FormType'              =>  $form['form'] == 'Got a question' ? 'Got A Question' : 'Contact Us',
				'GACID'     			=>  getClientID(),
				'Referrer'     			=>  getReferrer(),
				'IPAddress'     		=>  getClientIPAddress(),
            );
				if(getLandingPage()!=false) $totemData['LandingPage']	=	getLandingPage();
				if (!empty(getGCLID())) $totemData['GCLID']	=	getGCLID();
            $totemStuff	=	sendToTotem($totemData);
	$sendArray	=	array(
			'fromAddress'	=>	'infotech@andersonvacations.ca',
			'fromName'		=>	'Anderson Vacations',
			'toAddress'		=>	'glam@adventures-abroad.com',
			'subjectLine'	=>	'test',
            'message'		=>	implode(',',$totemStuff),
            'html'          =>  true,
        );
	SendEmail($sendArray);
	exit();
} */




        if (!empty($newsletterSubscribe)) {
            if(isset($mcpapiKey) && !empty($mcpapiKey) && isset($mcplistId) && !empty($mcplistId)  && isset($mcpdataCenter) && !empty($mcpdataCenter) ){
               mailchimpsubscribe($form['email'], $mcpapiKey, $mcplistId, $mcpdataCenter, $form['travelagent']);
            }
        }
    

        if (SendEmail($sendArray)) {
            echo json_encode(true);
			$object->insertFormSubmission($insertToDB);
            if (!empty($newsletterSubscribe)) {
                $object->newsletterSubscribe($newsletterSubscribe);
            }
            // Send data to totem using cURL
            $totemData  =   array(
                'Name'                  =>  $form['name'],
                'Email'                 =>  $form['email'],
                //'Country'               =>  !empty($form['country']) ? $form['country'] : NULL,
                'TravelAgency'          =>  $form['travelagent'],
                'NewsletterSubscribe'   =>  $form['newsletterSubscribe'],
                'Message'               =>  $form['message'],
                'CurrentPage'           =>  $form['currentPage'],
				'LandingPage'           =>  getLandingPage(),
                'FormType'              =>  $form['form'] == 'Got a question' ? 'Got A Question' : 'Contact Us',
				'GACID'     			=>  getClientID(),
				'GCLID'     			=>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL,
				'Referrer'     			=>  getReferrer(),
				'IPAddress'     		=>  getClientIPAddress(),
            );
            sendToTotem($totemData);
        }
        else {
            echo json_encode(false);
        }
		
    }else{
        echo json_encode(false);
    }
}else{
    echo json_encode("failed");
}
?>