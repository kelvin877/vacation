<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/includes/config.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/class/emailFooter.php');

$rotaryTourIDs  =   array('7DRM', '4DBJ', '3DCS', '12BS', '2DBL', '2DDH', '2DHE', '2DSA', '1DCB', '1DCS', '1DCW', '1DHP', '1DBL');

if(isset($_POST['form'])){
    $formvalidation = true;
    $form = $_POST['form'];

    $required = array('name', 'email');
    foreach($form as $key => $value){
        foreach($required as $r){
            if($r == $key){
                if($value == "") $formvalidation = false; // check if data not entered
            }
        }
    }

    $email      = $form['email'];
    $pattern	= '/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,6}$/i';
	$email		= strtolower($email);
    $emailError = (!preg_match($pattern, $email))? $formvalidation = false : NULL;		// check email format

    if($formvalidation){
		$contentArray	=	array();
        $to         =   EMAIL_SALES;
        if (in_array($form['tourinfo'][1], $rotaryTourIDs))
            $to =   "seacrett@andersonvacations.ca";
		//$to	=	'glam@adventures-abroad.com';
        $bccEmail   =   array('glam@adventures-abroad.com', 'kliestyo@adventures-abroad.com');
			
        $headers    =  'MIME-Version: 1.0' . "\r\n";
        $headers	.= 'Content-type: text/html; charset=UTF-8' . "\r\n";
        $headers 	.= "From: ".EMAIL_SALES." \r\n";
        $headers 	.= "Reply-To: $email \r\n";
        $headers 	.= "BCC: ".implode(',',$bccEmail). "\r\n";
		$headers 	.= "X-Mailer: PHP/" . phpversion();
        $subject	= "[Anderson Vacations] - Custom Trip Form";
    
        $mailMessage = "";
        if(!empty($form['tourinfo'])){
            $mailMessage .= "Tour Information: <br />";
            $mailMessage .= "Tour: " . $form['tourinfo'][0] . "<br />";
            $mailMessage .= "Tour Code: " . $form['tourinfo'][1] . "<br /><br /><br /><br />";
        }
        if (!empty($form['accommodation'])) {
            $mailMessage    .=  "Accommodation: " . $form['accommodation'] . "<br /><br />";
        }

        $formType = ($form['formtype'] == "2")? "customQuotePopup2" : "customQuotePopup";

        $mailMessage .= "Name: " . $form['name'] . "<br /><br />";
        $mailMessage .= "Email: " . $form['email']."<br /><br />";
        if (!empty($form['phone'])) {
            $mailMessage .= "Phone Number: " . $form['phone']."<br /><br />";
			 $contentArray['Phone Number']	=	$form['phone'];
        }
        $mailMessage .= "Am I a travel agency? " . $form['travelagent'] . "<br /><br />";  $contentArray['Am I a travel agency?']	=	$form['travelagent'];
        $mailMessage .= "Subscribe to newsletter? " . $form['newsletterSubscribe'] . "<br /><br />"; $contentArray['Subscribe to newsletter?']	=	$form['newsletterSubscribe'];
        if (!empty($form['from']) || !empty($form['to'])) {
            $mailMessage .= "Vacation Dates: " . $form['from'] . " to " . $form['to']."<br /><br />";  $contentArray['Vacation Dates']	=	$form['from'] . " to " . $form['to'];
        }
        $mailMessage .= "Number of travellers: " . $form['numadult']."<br /><br />"; $contentArray['Number of travellers']	=	$form['numadult'];
        // $mailMessage .= "Name of additional travellers: <br />";
        if (!empty($form['country'])) {
            $mailMessage .= "Country: " . $form['country'] . "<br /><br />";
			 $contentArray['Country']	=	$form['country'];
        }

        if(isset($form['deals']['DealsName']) && !empty($form['deals']['DealsName'])){ //Add deals
            $mailMessage .= "Added Deals: " . $form['deals']['DealsName'] . "<br /><br />";
			$contentArray['Added Deals']	=	$form['deals']['DealsName'];
        }

        // $mailMessage .= $form['travelernames']."<br /><br />";
        if (!empty($form['additional'])) {
            $mailMessage .= "Additional Information: " . $form['additional']."<br /><br />";
			$contentArray['Additional Information']	=	$form['additional'];
        }

        if (!empty($form['month'])) {
            $mailMessage    .=  "When would you like to go: " . $form['month'] . "<br /><br />";
            $contentArray['When would you like to go']  =   $form['month'];
        }
        if (!empty($form['year'])) {
            $mailMessage    .=  "What year: " . $form['year'] . "<br /><br />";
            $contentArray['What year']  =   $form['year'];
        }
		
		/*if (!empty($form['customQuoteLeadTag'])) {
            $mailMessage    .=  "Custom Quote Lead Tag (Will Remove after test is done): " . $form['customQuoteLeadTag'] . "<br /><br />";
        } */

        $mailMessage .= "Current Page: ".$form['currentPage']."<br /><br />";
		$contentArray['Current Page']	=	$form['currentPage'];

        $mailMessage .= $emailData	=	getEmailFooter();  $contentArray['Email Data']	=	$emailData;
        $mailMessage .= "<br /><br />Form Type: " . $formType;
        
		
		$insertToDB	=	array(
			'FormType'	=>	"2",
			'Name'		=>	$form['name'],
			'Email'		=>	$form['email'],
			'Content'	=>	json_encode($contentArray),
            'GCLID'     =>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL
		);

        if ($form['newsletterSubscribe'] == 'YES') {
            $newsletterSubscribe    =   array(
                'Name'          =>  !empty($form['name']) ? trim(ucwords(strtolower($form['name']))) : NULL,
                'Email'         =>  !empty($form['email']) ? trim(strtolower($form['email'])) : NULL,
                'PhoneNumber'   =>  !empty($form['phone']) ? trim($form['phone']) : NULL,
                'Country'       =>  !empty($form['country']) ? $form['country'] : NULL,
                'IsAgent'       =>  $form['travelagent'] == 'YES' ? 'Y' : 'N',
                'GCLID'         =>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL
            );
        }
		
		if(!fakeSendEmail($form['email'])) {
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
                'bcc'           =>  array(
                    'kliestyo@adventures-abroad.com',
					'glam@adventures-abroad.com'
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
                    'Tour'                  =>  $form['tourinfo'][0],
                    'TourCode'              =>  $form['tourinfo'][1],
                    'Name'                  =>  $form['name'],
                    'Email'                 =>  $form['email'],
                    'Phone'                 =>  !empty($form['phone']) ? $form['phone'] : NULL,
                    'TravelAgency'          =>  $form['travelagent'],
                    'NewsletterSubscribe'   =>  $form['newslettersubscribe'],
                    'FromDate'              =>  $form['from'],
                    'ToDate'                =>  $form['to'],
                    'NumAdult'              =>  $form['numadult'],
                    'Country'               =>  !empty($form['country']) ? $form['country'] : NULL,
                    'AddedDeals'            =>  !empty($form['deals']['DealsName']) ? $form['deals']['DealsName'] : NULL,
                    'AdditionalInfo'        =>  !empty($form['additional']) ? $form['additional'] : NULL,
                    'CurrentPage'           =>  $form['currentPage'],
					'LandingPage'           =>  getLandingPage(),
                    'FormType'              =>  'Custom Quote',
					'GACID'     			=>  getClientID(),
					'GCLID'     			=>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL,
					'Referrer'     			=>  getReferrer(),
					'IPAddress'     		=>  getClientIPAddress(),
                );
				if(isset($form['customQuoteLeadTag'])) {
					$totemData['customQuoteLeadTag']	=	$form['customQuoteLeadTag'];
				}
                sendToTotem($totemData);
			}
			else {
				echo json_encode(false);
			}
        }
        echo json_encode(true);
    }else{
        echo json_encode(false);
    }
}

return false;
?>