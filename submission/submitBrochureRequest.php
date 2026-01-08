<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/includes/config.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/class/emailFooter.php');

if(isset($_POST['form'])){
    $form = $_POST['form'];
    $formvalidation = true;
    $required = array('name', 'email');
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
        //Store user activity in database
        $name   = $form['name'];
        $content = explode('<br />', $form['brochure']);
        $content = "Brochure - " . join("", $content);

		$clientID = getClientID();
        $clientIPAddress = getClientIPAddress();
        
        $data = array(
            'ClientName' =>  $name,
            'ClientEmail' => $email,
            'ActivityContent' => $content,
            'ClientID' => $clientID,
            'ClientIPAddress' => $clientIPAddress
        );

        $object->insert('`user_activity`',$data);

        //Send email
       
        $to = EMAIL_SALES;
        //$to         =   'glam@adventures-abroad.com';
        $bccEmail    =   array('kliestyo@adventures-abroad.com');
        $headers  = 'MIME-Version: 1.0' . "\r\n";
        // $headers .= "Sender: Contact Form <info@andersonvacations.com>\r\n";
        // $headers .= "Bcc: " . EMAIL_ADMIN ."\r\n";
        $headers 	.= "From: ".EMAIL_SALES." \r\n";
		$headers 	.= "Reply-To: $email \r\n";
		$headers 	.= "BCC: ".implode(',',$bccEmail). "\r\n";
		$headers 	.= "X-Mailer: PHP/" . phpversion();


        $subject	= "[Anderson Vacations] - Online Brochure";
        
        $mailMessage .= "";
        $mailMessage .= "Name: ". $form['name'] . "<br /><br />";
        $mailMessage .= "Email: " . $form['email']."<br /><br />";
        $mailMessage .= "Country: " . $form['country'] . "<br /><br />"; $contentArray['Country']	=	$form['country'];
        $mailMessage .= "Am I a travel agency? " . $form['travelagent'] . "<br /><br />"; $contentArray['Am I a travel agency?']	=	$form['travelagent'];
        $mailMessage .= "Subscribe to newsletter? " . $form['newsletterSubscribe'] . "<br /><br />"; $contentArray['Subscribe to newsletter?']	=	$form['newsletterSubscribe'];
        $mailMessage .= "Content: " . strip_tags($form['brochure'], '<br />')."<br /><br />"; $contentArray['Content']	=	$form['brochure'];
        $mailMessage .= $emailData	=	getEmailFooter();  $contentArray['Email Data']	=	$emailData;
		
		$insertToDB	=	array(
			'FormType'	=>	"5",
			'Name'		=>	$form['name'],
			'Email'		=>	$form['email'],
			'Content'	=>	json_encode($contentArray),
            'GCLID'     =>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL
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
		
		if(!fakeSendEmail($form['email'])) {
			/*if(mail($to, $subject, $mailMessage, $headers)){
				echo json_encode(true);
			}else{
				echo json_encode(false);
			} */
			
			$sendArray	=	array(
				'fromAddress'	=>	'infotech@andersonvacations.ca',
				'fromName'		=>	'Anderson Vacations',
				'toAddress'		=>	$to,
				'subjectLine'	=>	$subject,
				'message'		=>	$mailMessage,
				'html'          =>  true,
				/* 'bcc'         =>  array(
					'glam@adventures-abroad.com'
				) */
                'bcc'           =>  array(
                    'kliestyo@adventures-abroad.com'
                )
			);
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
                    'Country'               =>  $form['country'],
                    'TravelAgency'          =>  $form['travelagent'],
                    'NewsletterSubscribe'   =>  $form['newsletterSubscribe'],
                    'Content'               =>  $form['brochure'],
                    'FormType'              =>  'Brochure',
					'GACID'     			=>  getClientID(),
					'GCLID'     			=>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL
                );
                sendToTotem($totemData);
			}
			else {
				echo json_encode(false);
			}
			
		} else {
			echo json_encode(true);
		}
    }else{
        echo json_encode(false);
    }
}
?>