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

        

		
    if ($form['form'] != "Contact Us Page") {
        $subject	= "[Anderson Vacations] - Support Request";
        $contentArray['Am I a travel agency?']	=	$form['travelagent'];
        $contentArray['Subscribe to newsletter?']	=	$form['newsletterSubscribe'];

    }
    else{
        $subject	= "[Anderson Vacations] - Contact Page inquiry";
        $contentArray['Am I a travel agency?']	=	"NO";
        $contentArray['Subscribe to newsletter?']	=	"NO";
    }    
        $contentArray['Message']	=	$form['message'];
		$contentArray['Current Page']	=	$form['currentPage'];

        $emailData	=	getEmailFooter();  
        
        $contentArray['Email Data']	=	$emailData;

		$insertToDB	=	array(
			'Name'		=>	$form['name'],
			'Email'		=>	$form['email'],
			'Content'	=>	json_encode($contentArray),
            'GCLID'     =>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL
		);


        $mailMessage = "
            <body style='margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f9f9f9; color: #333;'>
                <table width='100%' cellpadding='0' cellspacing='0' style='max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);'>
                    <!-- Header -->
                    <tr>
                        <td style='background: linear-gradient(90deg, #017abb, #00466b); color: #ffffff; padding: 30px 20px; text-align: center; font-size: 28px; font-weight: bold;'>
                        <img src='https://www.andersonvacation.com/images/anderson_logo.png?v=1' style='
                                display: block;
                                text-align: center;
                                margin: 0 auto 16px;
                            '>";
         if ($form['form'] != "Contact Us Page") {
            $mailMessage .= "Support Request";
         }
         else{
            $mailMessage .= "Contact Page inquiry";
         }
            
        $mailMessage .= "</td>
                    </tr>
                    <!-- Content -->
                    <tr>
                        <td style='padding: 20px 30px; color: #555; line-height: 1.6;'>
                            <div style='margin-top: 20px;'>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; width:40%;'>Name:</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>{$form['name']}</span>
                                </div>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Email Address:</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>{$form['email']}</span>
                                </div>";

        if ($form['form'] != "Contact Us Page") {
        $mailMessage .= "<div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Are You a Travel Agency?</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>{$form['travelagent']}</span>
                                </div>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Subscribe to Newsletter?</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>{$form['newsletterSubscribe']}</span>
                                </div>";
        }         

        $mailMessage .= "<div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Message:</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>". (!empty($form['message']) ? $form['message'] : 'N/A') ."</span>
                                </div>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Current Page Link:</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>{$form['currentPage']}</span>
                                </div>
                                 <div style='margin-top: 15px;'>
                                    {$emailData}
                                    <br />
                                    <strong>Form Type:</strong>";
                            if ($form['form'] != "Contact Us Page") {
                                $mailMessage .= "Support Request";
                                }
                                else{
                                $mailMessage .= "Contact Page inquiry";
                                }
                                        
         $mailMessage .= "      </div>
                            </div>
                        </td>
                    </tr>
                </table>
            </body>";


		
		$insertToDB['FormType']	=	'1';
		
		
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
        if ($form['form'] != "Contact Us Page") {
            if ($form['newsletterSubscribe'] == 'YES') {
                $newsletterSubscribe    =   array(
                    'Name'      =>  !empty($form['name']) ? trim(ucwords(strtolower($form['name']))) : NULL,
                    'Email'     =>  !empty($form['email']) ? trim(strtolower($form['email'])) : NULL,
                    'Country'   =>  !empty($form['country']) ? $form['country'] : NULL,
                    'IsAgent'   =>  $form['travelagent'] == 'YES' ? 'Y' : 'N',
                    'GCLID'     =>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL
                );
            }
        }
        
        if (!empty($newsletterSubscribe) && isset($form['form']) && $form['form'] != "Contact Us Page") {
            if(isset($mcpapiKey) && !empty($mcpapiKey) && isset($mcplistId) && !empty($mcplistId)  && isset($mcpdataCenter) && !empty($mcpdataCenter) ){
               mailchimpsubscribe($form['email'], $mcpapiKey, $mcplistId, $mcpdataCenter, $form['travelagent']);
            }
        }


        if (SendEmail($sendArray)) {
            echo json_encode(true);
			$object->insertFormSubmission($insertToDB);
            if (!empty($newsletterSubscribe) && isset($form['form']) && $form['form'] != "Contact Us Page") {
                $object->newsletterSubscribe($newsletterSubscribe);
            }
            // Send data to totem using cURL
            if ($form['form'] != "Contact Us Page") {
            $totemData  =   array(
                'Name'                  =>  $form['name'],
                'Email'                 =>  $form['email'],
                //'Country'               =>  !empty($form['country']) ? $form['country'] : NULL,
                'TravelAgency'          =>  $form['travelagent'],
                'NewsletterSubscribe'   =>  $form['newsletterSubscribe'],
                'Message'               =>  $form['message'],
                'CurrentPage'           =>  $form['currentPage'],
				'LandingPage'           =>  getLandingPage(),
                'FormType'              =>  'Support Request',
				'GACID'     			=>  getClientID(),
				'GCLID'     			=>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL,
				'Referrer'     			=>  getReferrer(),
				'IPAddress'     		=>  getClientIPAddress(),
            );
            }
            else{
                $totemData  =   array(
                    'Name'                  =>  $form['name'],
                    'Email'                 =>  $form['email'],
                    //'Country'               =>  !empty($form['country']) ? $form['country'] : NULL,
                    'TravelAgency'          =>  "NO",
                    'NewsletterSubscribe'   =>  "NO",
                    'Message'               =>  $form['message'],
                    'CurrentPage'           =>  $form['currentPage'],
                    'LandingPage'           =>  getLandingPage(),
                    'FormType'              =>  'Contact Page inquiry',
                    'GACID'     			=>  getClientID(),
                    'GCLID'     			=>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL,
                    'Referrer'     			=>  getReferrer(),
                    'IPAddress'     		=>  getClientIPAddress(),
                );

            }


            sendToTotem($totemData);
        }
        else {
            echo json_encode(false);
        }
		
    }else{
        echo json_encode(false);
    }
}else{
    echo json_encode(false);
}
?>