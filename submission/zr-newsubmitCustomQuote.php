<?php
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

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
        $emailData = getEmailFooter();

        if (!empty($form['phone'])) {
			 $contentArray['Phone Number']	=	$form['phone'];
        }

        $contentArray['Am I a travel agency?']	=	$form['travelagent'];
  
        $contentArray['Subscribe to newsletter?']	=	$form['newsletterSubscribe'];
        $fromdate = "";
        $todate = "";
        if (!empty($form['customtype'])) {

            if ($form['customtype'] == "true") {
                            $startDate = DateTime::createFromFormat('D, d M Y', $form['startvacationdates']);
                            $endDate = DateTime::createFromFormat('D, d M Y', $form['endvacationdates']);
                        
                            // Format the dates
                            $fromdate = $startDate->format('m/d/Y');
                            $todate = $endDate->format('m/d/Y');
                            $contentArray['Vacation Dates']	=	$fromdate . " to " . $todate;
            } else {
                if (!empty($form['vacation_dates'])) {
                            // Extract the year and month from the given date string
                            $monthYear = DateTime::createFromFormat('F Y', $form['vacation_dates']);
                    
                            // Check if the parsing was successful
                            if ($monthYear) {
                            // Get the current date
                            $currentDate = new DateTime();
                    
                            // Check if the given month is the current month
                            if ($monthYear->format('Y-m') === $currentDate->format('Y-m')) {
                                // Use current date as start date
                                $startDate = $currentDate;
                            } else {
                                // Use the 1st day of the given month as start date
                                $startDate = new DateTime($monthYear->format('Y-m-01'));
                            }
                    
                            // Get the last day of the month for the given date
                            $endDate = new DateTime($monthYear->format('Y-m-t'));
                            $fromdate = $startDate->format('m/d/Y');
                            $todate = $endDate->format('m/d/Y');
                    
                            $contentArray['Vacation Dates']	=	$fromdate . " to " . $todate;
                            
                    } 
                }
            }


        }


        if ($form['customtype'] == false) {
            // Check if vacation_dates is not empty and display the date range or 'N/A'
            $vacationDates = !empty($form['vacation_dates']) ? $fromdate . " to " . $todate : 'N/A';
        } else {
            // If customtype is true, show the date range
            $vacationDates = !empty($form['customtype']) ? $fromdate . " to " . $todate : 'N/A';
        }



        $contentArray['Number of travellers']	=	$form['numadult'];                                                      
        if (!empty($form['country'])) {
			 $contentArray['Country']	=	$form['country'];
        }

        if(isset($form['deals']['DealsName']) && !empty($form['deals']['DealsName'])){ //Add deals
			$contentArray['Added Deals']	=	$form['deals']['DealsName'];
        }

        // $mailMessage .= $form['travelernames']."<br /><br />";
        if (!empty($form['additional'])) {
			$contentArray['Additional Information']	=	$form['additional'];
        }

        if (!empty($form['month'])) {
            $contentArray['When would you like to go']  =   $form['month'];
        }
        if (!empty($form['year'])) {
            $contentArray['What year']  =   $form['year'];
        }
        
		$contentArray['Current Page']	=	$form['currentPage'];
        
    
        $contentArray['Email Data'] = $emailData;
        $formType = ($form['formtype'] == "2")? "customQuotePopup2" : "customQuotePopup";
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
                            '>
                            Tour Submission Form
                        </td>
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
                                </div>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Phone Number:</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>". (!empty($form['phone']) ? $form['phone'] : 'N/A') ."</span>
                                </div>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Are You a Travel Agency?</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>{$form['travelagent']}</span>
                                </div>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Subscribe to Newsletter?</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>{$form['newsletterSubscribe']}</span>
                                </div>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Vacation Dates:</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>{$vacationDates}</span>
                                </div>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Number of Travelers:</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>{$form['numadult']}</span>
                                </div>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Additional Information:</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>". (!empty($form['additional']) ? $form['additional'] : 'N/A') ."</span>
                                </div>
                                <div style='margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;'>
                                    <label style='display: block; font-weight: bold; margin-bottom: 5px; font-size: 16px;  width:40%;'>Current Page Link:</label>
                                    <span style='display: inline-block; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 14px; width: 100%; box-sizing: border-box;'>{$form['currentPage']}</span>
                                </div>
                                 <div style='margin-top: 15px;'>
                                    {$emailData}
                                    <br />
                                    <strong>Form Type:</strong> " . htmlspecialchars($formType) . "
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
            </body>";

		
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

           
            if(isset($mcpapiKey) && !empty($mcpapiKey) && isset($mcplistId) && !empty($mcplistId)  && isset($mcpdataCenter) && !empty($mcpdataCenter) ){
                mailchimpsubscribe($form['email'], $mcpapiKey, $mcplistId, $mcpdataCenter, $form['travelagent']);
            }


            $sendemail = SendEmail($sendArray);
			if ($sendemail) {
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
                    'FromDate'              =>  $fromdate,
                    'ToDate'                =>  $todate,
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
        return true;
    }else{
        echo json_encode(false);
    }
}

return false;
?>