<?php
require_once ($_SERVER['DOCUMENT_ROOT'] . '/includes/config.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/class/emailFooter.php');
// require_once(CLASS_PATH . 'gwapi.php'); 
// require_once(CLASS_PATH . 'mpgClasses.php');

$values	=	$_POST['form'];
if ((isset($values['firstName']) && !empty($values['firstName'])) && 
    (isset($values['lastName']) && !empty($values['lastName'])) &&
    (isset($values['email']) && !empty($values['email'])) && 
    (isset($values['phone']) && !empty($values['phone']))) {
		/*
		if($values['currencyCode']=='CAD') {
			$msusername	=	'ander296';
			$mspassword	=	'downunder2017';
		} else {
			$msusername	=	'ander4222';
			$mspassword	=	'downunder2017usd';
		}
		$type		=	'purchase';
		$order_id	=	strtoupper($values['lastName'].'-'.substr($values['firstName'],0,1).':'.$values['tourID'].date('Md',strtotime($values['schedule']))).'-'.time();
		if($values['currencyCode']=='CAD') {
			$cust_id	=	'AV-CAD-'.time().'-'.$clientIP;
		} else {
			$cust_id	=	'AV-USD-'.time().'-'.$clientIP;
		}
		$amount		=	number_format($values['deposit'], 2, '.', '');
		
		$cardFName	=	$values['ccFirstName'];
		$cardLName	=	$values['cclastName'];
		$pan		=	$values['pan'];  //fake visa
		$expiry_date=	$values['CVNmonth'].$values['CVNyear'];
		$CVN		=	$values['CVN'];
		
		$crypt='7';
		$dynamic_descriptor=$values['lastName'].'/'.$values['firstName'].' for tour '.strtoupper($_POST['tourID']).' on '.$values['schedule'];
		$bref=$values['bookingRef'];
		*/
		
		
		/* Send Booking and Cost Data to Payment Merchant*/
		/*$gw = new gwapi;
		$gw->setLogin($msusername, $mspassword);
		$gw->setBilling($cardFName,$cardLName,"",$values['streetaddress'],"", $values['city'],
				$values['province'],$values['postalcode'],$values['country'],$values['phone'],$values['phone'],$values['email']);
		$gw->setOrder($bref,$cust_id,0, 0, "",$clientIP);
		
		$r = $gw->doSale($amount,$pan,$expiry_date, $CVN);
		$response	=	$gw->responses['responsetext'];
		
		$response	=	explode('&',$response);

		if($response[0]=="AP") {
			$approved	=	true;
			$responseMSG = "APPROVED";
		} else {
			$responseMSG = "DECLINED";
		} */
	
		/* Moneris */
		/* if($values['currencyCode']=='CAD') {
			$store_id	=	'gwca006873';
			$api_token	=	'G5hdkHYeUMN8c2FIvswH';
		} else {
			$store_id	=	'gwca006872';
			$api_token	=	'TTcxvDDPqG3R6XkVhY2M';
		}
		$type		=	'purchase';
		$order_id	=	strtoupper($values['lastName'].'-'.substr($values['firstName'],0,1).':'.$values['tourID'].date('Md',strtotime($values['schedule']))).'-'.time();
		if($values['currencyCode']=='CAD') {
			$cust_id	=	'AV-CAD-'.time().'-'.$clientIP;
		} else {
			$cust_id	=	'AV-USD-'.time().'-'.$clientIP;
		}

		$amount		=	number_format($values['deposit'], 2, '.', '');
		//$amount	=	'10.00';
		$pan		=	$values['pan'];  //fake visa
		$expiry_date=	$values['CVNmonth'].$values['CVNyear'];
		$CVN		=	$values['cvv'];
		
		$crypt='7';
		$dynamic_descriptor=$values['lastName'].'/'.$values['firstName'].' for tour '.strtoupper($_POST['tourID']).' on '.$values['schedule'];
		$bref=$values['bookingRef'];

		// Main Credit Card Info
		$txnArray=array(
			'type'=>$type,
			'cust_id'=>$cust_id,
			'order_id'=>$order_id,
			'amount'=>$amount,
			'pan'=>$pan,
			'expdate'=>$expiry_date,
			'crypt_type'=>$crypt,
			'dynamic_descriptor'=>$dynamic_descriptor
		 );

		 $txnArrayCHECK=array(
			'type'=>'preauth',
			'cust_id'=>$cust_id,
			'order_id'=>$order_id,
			'amount'=>$amount,
			'pan'=>$pan,
			'expdate'=>$expiry_date,
			'crypt_type'=>$crypt,
			'dynamic_descriptor'=>$dynamic_descriptor
		 );

		$cvd_indicator = '1';
		$cvd_value = $CVN;


		// (AVS) ADDRESS INFO
		$avsTemplate = array(
			'avs_street_name' =>$values['streetaddress'],
			'avs_zipcode' => $values['postalcode'],
		);
	
		// CVD INFO
		$cvdTemplate = array(
			'cvd_indicator' => $cvd_indicator,
			'cvd_value' => $cvd_value
		);

		$mpgCvdInfo = new mpgCvdInfo ($cvdTemplate);

		$mpgTxn = new mpgTransaction($txnArray);
		$mpgTxn->setCvdInfo($mpgCvdInfo);
		$mpgTxn->setAvsInfo($mpgAvsInfo);
	
		$mpgRequest = new mpgRequest($mpgTxn);
		$mpgRequest->setProcCountryCode("CA");
		$mpgRequest->setTestMode(false);

		$mpgHttpPost  =new mpgHttpsPost($store_id,$api_token,$mpgRequest);

		$mpgResponse=$mpgHttpPost->getMpgResponse();

		$cardType		=	$mpgResponse->getCardType();
		$responseCode	=	$mpgResponse->getResponseCode();
		$responseMSG	=	$mpgResponse->getMessage();
		$CCType			=	$mpgResponse->getCardType();
		$authCode		=	$mpgResponse->getAuthCode();
		//$AVSresponseCHECK	=	$mpgResponseCHECK->getAvsResultCode()
	
		if (strpos($responseCode, "027") === false) {
			$approved	=	false;
		} else {
			$approved	=	true;
		} */
	
        /* Stripe */
        $stripe =   new \Stripe\StripeClient(STRIPE_SECRET_KEY);
        
        try {
            $token  =   $stripe->tokens->create([
                'card'  =>  [
                    'number'            =>  $values['pan'],
                    'exp_month'         =>  intval($values['CVNmonth']),
                    'exp_year'          =>  intval('20' . $values['CVNyear']),
                    'cvc'               =>  $values['cvv'],
                    'name'              =>  trim($values['ccFirstName']) . " " . trim($values['ccLastName']),
                    'address_line1'     =>  trim($values['streetaddress']),
                    'address_city'      =>  trim($values['city']),
                    'address_state'     =>  trim($values['province']),
                    'address_zip'       =>  trim($values['postalcode']),
                    'address_country'   =>  trim($values['country'])
                ]
            ]);
        } catch(\Stripe\Exception\CardException $e) {
            echo "A payment error occurred: {$e->getError()->message}";
            $ccError    =   true;
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            echo "An invalid request occurred: {$e->getError()->message}";
            $ccError    =   true;
        } catch (Exception $e) {
            echo "Another problem occurred, maybe unrelated to Stripe.";
            $ccError    =   true;
        }

        if (!$ccError) {
            $description    =   "Booking Reference: " . $values['bookingRef'] . "\n\n";

            $description    .=  "Tour: " . $values['tourName'] . " [" . $values['tourID'] . "]\n";
            $description    .=  "Price: " . $values['currencyCode'] . " " . $values['currencySymbol'] . number_format($values['finalPayment'], 2, '.', ',') . "\n";
            $description    .=  "Single Supplement: " . $values['currencyCode'] . " " . $values['currencySymbol'] . number_format($values['singlesupplement'], 2, '.', ',') . "\n";
            $description    .=  "Deposit: " . $values['currencyCode'] . " " . $values['currencySymbol'] .  number_format($values['deposit'], 2, '.', ',') . "\n";
            $description    .=  "Schedule: " . $values['schedule'] . "\n\n";

            $description    .=  "First Name: " . trim($values['firstName']) . "\n";
            $description    .=  "Last Name: " . trim($values['lastName']) . "\n";
            $description    .=  "Email: " . trim(strtolower($values['email'])) . "\n";
            $description    .=  "Phone Number: " . trim($values['phone']) . "\n\n";

            $description    .=  "Number of Travellers: " . trim($values['howManyTravellers']) . "\n";
            $description    .=  "Travel Insurance Quote: " . $values['travelInsurance'] . "\n";
            $description    .=  "Flight Quote: " . $values['flight'];
			
			
			
            try {
                $charge =   $stripe->charges->create([
                    'amount'        =>  intval($values['deposit']) * 100,
                    'currency'      =>  strtolower($values['currencyCode']),
                    'source'        =>  $token->id,
                    'description'   =>  $description
                ]);

                $stripeData =   array(
                    'StripeChargeID'    =>  $charge->id,
                    'StripeCardID'      =>  $token->card->id,
                    'TourCode'          =>  $values['tourID']
                );

                $object->addPayment($stripeData);

                $to             =	EMAIL_ADMIN;
                $toHost			=	EMAIL_SALES;
                $toClient	    =	$values['email'];
                // Host Email
                $headersHost    =   'MIME-Version: 1.0' . "\r\n";
                // $headersHost 	.=  'Content-type: text/html; charset=iso-8859-1' . "\r\n";
                $headersHost 	.=  "From: ".EMAIL_SALES." \r\n";
                $headersHost    .=  "X-Mailer: PHP/" . phpversion();

                $subjectHost    =   "[COMPLETE] Anderson Vacations Booking - ".$values['bookingRef']." - ".$values['firstName'].' '.$values['lastName'];

                $headersClient  =   'MIME-Version: 1.0' . "\r\n";
                $headersClient 	.=  "From: Anderson Vacations <".EMAIL_SALES.">". "\r\n";
                $headersClient 	.=  "Reply-To: Anderson Vacations <booking@andersonvacations.ca>". "\r\n";
                // $headersClient 	.=  "BCC: ".implode(',',$bccEmail). "\r\n";
                $headersClient 	.=  "X-Mailer: PHP/" . phpversion();
                // $headersClient 	.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

                $subjectClient	= "Thank you for booking with Anderson Vacations!";
                
                //email to client
                $mail_messageClient = 	"<html><body><div style='font-family:Arial, Helvetica, sans-serif;'>";
                $mail_messageClient	.=	"<span style='color:rgb(70, 130, 180); font-size:18px;'>ANDERSON VACATIONS<br />303, 1117 1 STREET SW<br />CALGARY, AB T2R 0T9<br />1-866-814-7378</span><p>&nbsp;</p>";
                $mail_messageClient .= "<div style='text-align:center;'><span style='font-size:24px; font-weight: bold;'>THANK YOU FOR BOOKING WITH ANDERSON VACATIONS!</span></div><p>&nbsp;</p>";
                
                $mail_messageClient .= "Below is your receipt for payment - THIS IS NOT A BOOKING CONFIRMATION. Your request will be reviewed by our staff and once we confirm space availablilty for your party, we will be in touch by email with your CONFIRMATION PACKAGE. If you are booking during our regular office hours, we will advise within the hour; if you are booking after hours or over the weekend, we will contact you the next business day. DO NOT BOOK FLIGHTS BEFORE YOU RECEIVE 100% CONFIRMATION. If for whatever reason we are unable to confim you request your payment below is 100% refundable.<p>&nbsp;</p>";
                        
                $mail_messageClient .= "<table cellpadding='1' cellspacing='0' width='80%' style='font-size:14px'>";
                $mail_messageClient .= "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>ORDER INFORMATION<hr /></td></tr>";
                $mail_messageClient .= "<tr><td width='45%'>Order ID:</td><td width='55%'>".$order_id."</td></tr>";
                $mail_messageClient .= "<tr><td width='45%'>Booking Ref:</td><td width='55%'>".$values['bookingRef']."</td></tr>";
                $mail_messageClient .= "<tr><td>Main Traveller name:</td><td>".$values['firstName'].' '.$values['lastName']."</td></tr>";
                $mail_messageClient .= "<tr><td>Tour Code:</td><td>".$values['tourID']."</td></tr>";
                $mail_messageClient .= "<tr><td>Tour Name:</td><td>".$values['tourName']."</td></tr>";
                $mail_messageClient .= "<tr><td>Departure Date:</td><td>".$values['schedule']."</td></tr>";
                
                $mail_messageClient .= "<tr><td>Do you need Travel Insurance?</td><td>".$values['travelInsurance']."</td></tr>";
                $mail_messageClient .= "<tr><td>Do you need help with Booking Flights?</td><td>".$values['flight']."</td></tr>";
                
                $mail_messageClient .= "<tr><td>Number of Travellers:</td><td>".$values['howManyTravellers']."</td></tr>";
                $mail_messageClient .= "<tr><td>Card Number:</td><td>".substr($pan, 0,4).'****'.substr($pan, -4)."</td></tr>";
        
                $mail_messageClient .= "<tr><td>Initial Tour Price per Traveller:</td><td>".$values['currencyCode'].' '.$values['currencySymbol'].number_format($values['initialCost'])."</td></tr>";
                $mail_messageClient .= "<tr><td>Total Cost:</td><td>".$values['currencyCode'].' '.$values['currencySymbol'].number_format($values['finalPayment'])."</td></tr>";
                $mail_messageClient .= "<tr><td>Deposit Paid:</td><td>".$values['currencyCode'].' '.$values['currencySymbol'].number_format($values['deposit'])."</td></tr>";
                $mail_messageClient .= "<tr><td>Balance:</td><td>".$values['currencyCode'].' '.$values['currencySymbol'].number_format($values['finalPayment']-$values['deposit'])."</td></tr>";
        
                $mail_messageClient .= "<tr><td colspan='2'>&nbsp;<br /><b style='color:#f00;'>IMPORTANT NOTE:</b> The Remaining Balance shown to you now only reflects the balance of the actual tour price payable. Applicable Canadian federal tax ( GST/HST ) as determined will be added to your final invoice. This varies from 5% to 14% depending upon the tour destination.;</td></tr>";
                
                $mail_messageClient .= "<tr><td colspan='2'>&nbsp;<br />&nbsp;</td></tr>";
                
                if(isset($values['singlesupplement']) && !empty($values['singlesupplement'])) {
                    $mail_messageClient .= "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>ADDITIONAL<hr /></td></tr>";
                    $mail_messageClient .= "<tr><td>Single Supplement:</td><td>".$values['currencyCode'].' '.$values['currencySymbol'].number_format($values['singlesupplement'])." - please contact us for more information.</td></tr>";
                    $mail_messageClient .= "<tr><td colspan='2'>&nbsp;<br />&nbsp;</td></tr>";
                }
                
                $mail_messageHost   =   $mail_messageClient . "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>BILLING ADDRESS<hr /></td></tr>";
                $mail_messageHost   .=  "<tr><td>Address:</td><td>".$values['streetaddress']."</td></tr>";
                $mail_messageHost   .=  "<tr><td>City:</td><td>".$values['city']."</td></tr>";
                $mail_messageHost   .=  "<tr><td>State/Province:</td><td>".$values['province']."</td></tr>";
                $mail_messageHost   .=  "<tr><td>Postal Code:</td><td>".$values['postalcode']."</td></tr>";
                $mail_messageHost   .=  "<tr><td>Country:</td><td>".$values['country']."</td></tr>";
                $mail_messageHost   .=  "<tr><td>Phone:</td><td>".$values['phone']."</td></tr>";
                $mail_messageHost   .=  "<tr><td>Email Address:</td><td>".$values['email']."</td></tr>";
                $mail_messageHost   .=  "<tr><td colspan='2'>&nbsp;</td></tr>";
                $mail_messageHost   .=  "<tr><td colspan='2'><hr /></td></tr>";
                $mail_messageHost   .=  "</table>";
                $mail_messageHost   .=  "<p>&nbsp;</p><p>Please keep this email as your transaction receipt.</p>
                                        <p>This receipt has been sent from an unmonitored email account.<br />
                                        Do not reply to this email.</p>";
                $mail_messageHost   .=  "<p>Stripe Charge ID: " . $charge->id . "<br>Stripe Card ID: " . $token->card->id . "</p>";

                $mail_messageClient .=  "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>BILLING ADDRESS<hr /></td></tr>";
                $mail_messageClient .=  "<tr><td>Address:</td><td>".$values['streetaddress']."</td></tr>";
                $mail_messageClient .=  "<tr><td>City:</td><td>".$values['city']."</td></tr>";
                $mail_messageClient .=  "<tr><td>State/Province:</td><td>".$values['province']."</td></tr>";
                $mail_messageClient .=  "<tr><td>Postal Code:</td><td>".$values['postalcode']."</td></tr>";
                $mail_messageClient .=  "<tr><td>Country:</td><td>".$values['country']."</td></tr>";
                $mail_messageClient .=  "<tr><td>Phone:</td><td>".$values['phone']."</td></tr>";
                $mail_messageClient .=  "<tr><td>Email Address:</td><td>".$values['email']."</td></tr>";
                $mail_messageClient .=  "<tr><td colspan='2'>&nbsp;</td></tr>";
                $mail_messageClient .=  "<tr><td colspan='2'><hr /></td></tr>";
                $mail_messageClient .=  "</table>";
                $mail_messageClient .=  "<p>&nbsp;</p><p>Please keep this email as your transaction receipt.</p>
                                        <p>This receipt has been sent from an unmonitored email account.<br />
                                        Do not reply to this email.</p>";
                        
                $mail_messageHost   .=  "\n\n";
                $mail_messageHost   .=  str_replace('\n','<p />',getEmailFooter());
                $mail_messageClient .=  "</div></body></html>";

                // $toHost =   $toClient   =   'kliestyo@adventures-abroad.com';

                if (!fakeSendEmail($toHost) && !fakeSendEmail($toClient)) {
                    $hostSendArray      =   array(
                        'fromAddress'   =>  'infotech@andersonvacations.ca',
                        'fromName'      =>  'Anderson Vacations',
                        'toAddress'     =>  $toHost,
                        'subjectLine'   =>  $subjectHost,
                        'message'       =>  $mail_messageHost,
                        'html'          =>  true
                    );

                    $clientSendArray    =   array(
                        'fromAddress'   =>  'infotech@andersonvacations.ca',
                        'fromName'      =>  'Anderson Vacations',
                        'toAddress'     =>  $toClient,
                        'subjectLine'   =>  $subjectClient,
                        'message'       =>  $mail_messageClient,
                        'html'          =>  true
                    );

                    if (SendEmail($hostSendArray) && SendEmail($clientSendArray)) {
                        echo 'success';
                    }
                }
            } catch(\Stripe\Exception\CardException $e) {
                echo "A payment error occurred: {$e->getError()->message}";
                // echo 'failed';
            } catch (\Stripe\Exception\InvalidRequestException $e) {
                echo "An invalid request occurred: {$e->getError()->message}";
                // echo 'failed';
            } catch (Exception $e) {
                echo "Another problem occurred, maybe unrelated to Stripe.";
                // echo 'failed';
            }
        }
        else {
            echo 'failed';
        }
} else {
    echo 'failed';
}
?>