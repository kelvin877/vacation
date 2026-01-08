<?php
require_once ($_SERVER['DOCUMENT_ROOT'] . '/includes/config.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/class/emailFooter.php');

if(isset($_POST['form'])){
    $form = $_POST['form'];
    $formvalidation = true;

    //PHP validation
    $required = array("fname", "lname", "email", "country");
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
		
        $to         =   EMAIL_SALES;
        $bccEmail    =   array("kliestyo@adventures-abroad.com");
        //$to = 'glam@adventures-abroad.com';
		
		/*if($form['email']=='glam@adventures-abroad.com') {
			$to         =   'glam@adventures-abroad.com';
        	$bccEmail    =   array();
		} */
		
        $headers    = 'MIME-Version: 1.0' . "\r\n";
        $headers	.= 'Content-type: text/html; charset=UTF-8' . "\r\n";
        // $headers .= "Sender: Contact Form <info@andersonvacations.com>\r\n";
        // $headers .= "Bcc: " . EMAIL_ADMIN ."\r\n";
        // $headers .= "From: ".$email. "\r\n";
		$headers 	.= "From: ".EMAIL_SALES." \r\n";
		$headers 	.= "Reply-To: $email \r\n";
		$headers 	.= "BCC: ".implode(',',$bccEmail). "\r\n";
		$headers 	.= "X-Mailer: PHP/" . phpversion();
        $subject	= "[Anderson Vacations] - Newsletter Signup";
    
        $mailMessage = "";
        //$mailMessage .= "Name: " . ucwords($form['title']) . ". " . $form['name'] . "<br /><br />";
		$mailMessage .= "Name: " . $form['name'] . "<br /><br />";
        $mailMessage .= "Email: ".$form['email']."<br /><br />";
        //$mailMessage .= "Country: ".$form['country']."<br /><br />"; $contentArray['Country']	=	$form['country'];
        $mailMessage .= "Am I a travel agency? " . $form['travelagent'] . "<br /><br />";  $contentArray['Am I a travel agency?']	=	$form['travelagent'];
        if($form['consortia'] !== '') { $mailMessage .= "Consortia: ".$form['consortia']."<br /><br />";  $contentArray['Consortia?']	=	$form['consortia'];}
        if($form['company'] !== '') { $mailMessage .= "Company: ".$form['company']."<br /><br />";  $contentArray['Company']	=	$form['company'];}
        if($form['IATA'] !== '') { $mailMessage .= "IATA# (agents only): ".$form['IATA']."<br /><br />";  $contentArray['IATA# (agents only)']	=	$form['IATA'];}

        $mailMessage .= $emailData	=	getEmailFooter();  $contentArray['Email Data']	=	$emailData;
		
		
		/* $insertToDB	=	array(
			'FormType'	=>	"6",
			'Name'		=>	ucwords($form['title']) . ". " . $form['name'],
			'Email'		=>	$form['email'],
			'Content'	=>	json_encode($contentArray)
		); */

        $newsletterSubscribe    =   array(
            'Title'         =>  !empty($form['title']) ? ucwords($form['title']) : NULL,
            'Name'          =>  !empty($form['name']) ? trim(ucwords($form['name'])) : NULL,
            'Email'         =>  !empty($form['email']) ? trim(strtolower($form['email'])) : NULL,
            'Country'       =>  !empty($form['country']) ? $form['country'] : NULL,
            'IsAgent'       =>  $form['travelagent'] == 'YES' ? 'Y' : 'N',
            'Consortia'     =>  !empty($form['consortia']) ? trim($form['consortia']) : NULL,
            'Company'       =>  !empty($form['company']) ? trim($form['company']) : NULL,
            'IATA'          =>  !empty($form['IATA']) ? trim($form['IATA']) : NULL,
            'GCLID'         =>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL
        );
		
		if(!fakeSendEmail($form['email'])) {
			/* if(mail($to, $subject, $mailMessage, $headers)){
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
				/*'bcc'         =>  array(
					'glam@adventures-abroad.com'
				) */
                'bcc'           =>  $bccEmail,
			);

            if(isset($mcpapiKey) && !empty($mcpapiKey) && isset($mcplistId) && !empty($mcplistId)  && isset($mcpdataCenter) && !empty($mcpdataCenter) ){
                 mailchimpsubscribe($form['email'], $mcpapiKey, $mcplistId, $mcpdataCenter, $form['travelagent']);
            }

			if (SendEmail($sendArray)) {
				echo json_encode(true);
				// $object->insertFormSubmission($insertToDB);
                $object->newsletterSubscribe($newsletterSubscribe);
                // Send data to totem using cURL
                $totemData  =   array(
                    'Name'          =>  $form['title'] . ". " . $form['name'],
                    'Email'         =>  $form['email'],
                    'Country'       =>  $form['country'],
                    'TravelAgency'  =>  $form['travelagent'],
                    'Consortia'     =>  !empty($form['consortia']) ? $form['consortia'] : NULL,
                    'Company'       =>  !empty($form['company']) ? $form['company'] : NULL,
                    'IATA'          =>  !empty($form['IATA']) ? $form['IATA'] : NULL,
                    'FormType'      =>  'Newsletter',
					'GACID'     			=>  getClientID(),
					'LandingPage'           =>  getLandingPage(),
					'GCLID'     	=>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL,
					'Referrer'     			=>  getReferrer(),
					'IPAddress'     		=>  getClientIPAddress(),
                );
                sendToTotem($totemData);
			}
			else {
				echo json_encode(false);
			}
			
        }
		else {
			echo json_encode(true);
		}
    }else{
        echo json_encode(false);
    }
}
?>