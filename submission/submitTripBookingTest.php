<?php
require_once ($_SERVER['DOCUMENT_ROOT'] . '/includes/config.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/class/emailFooter.php');
require_once(CLASS_PATH . 'mpgClasses.php'); 
//require_once(CLASS_PATH . 'gwapi.php'); 
$values	=	$_POST['form'];
// if((isset($values['firstName']) && !empty($values['firstName'])) && (isset($values['email']) && !empty($values['email']))  && (isset($values['phone']) && !empty($values['phone']))) {
		$clientIP	=	$_SERVER['REMOTE_ADDR'];
		

echo $status=	'test';
exit();


		/* Gwapi */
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

		/* Moneris */
		/*if($values['currencyCode']=='CAD') {
			$store_id	=	'gwca006873';
			$api_token	=	'G5hdkHYeUMN8c2FIvswH';
		} else {
			$store_id	=	'gwca006872';
			$api_token	=	'TTcxvDDPqG3R6XkVhY2M';
		} */
	
		$store_id	=	'gwca006873';
			$api_token	=	'G5hdkHYeUMN8c2FIvswH';

		$type		=	'purchase';
		$order_id	=	strtoupper($values['lastName'].'-'.substr($values['firstName'],0,1).':'.$values['tourID'].date('Md',strtotime($values['schedule']))).'-'.time();
		/*if($values['currencyCode']=='CAD') {
			$cust_id	=	'AV-CAD-'.time().'-'.$clientIP;
		} else {
			$cust_id	=	'AV-USD-'.time().'-'.$clientIP;
		} */


		$cust_id	=	'AV-CAD-'.time().'-'.$clientIP;

		$amount		=	number_format($values['deposit'], 2, '.', '');
		$amount	=	'10.00';
		//$cardFName	=	$values['ccFirstName'];
		//$cardLName	=	$values['cclastName'];
		$pan		=	$values['pan'];  //fake visa
		$expiry_date=	$values['CVNmonth'].$values['CVNyear'];
		$CVN		=	$values['CVN'];
		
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


		// CVD INFO
		$cvdTemplate = array(
			'cvd_indicator' => $cvd_indicator,
			'cvd_value' => $cvd_value
		);


		$mpgCvdInfo = new mpgCvdInfo ($cvdTemplate);


		// (AVS) ADDRESS INFO
		/* $avsTemplate = array(
			'avs_street_number'=>$avs_street_number,
			'avs_street_name' =>$avs_street_name,
			'avs_zipcode' => $avs_zipcode,
		); */

		//print_r($avsTemplate);
		//exit();

		//$mpgAvsInfo  = new mpgAvsInfo  ($avsTemplate);

		$mpgTxn = new mpgTransaction($txnArray);
		$mpgTxn->setCvdInfo($mpgCvdInfo);
		//$mpgTxn->setAvsInfo($mpgAvsInfo);
	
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
		//$AVSresponse	=	$mpgResponse->getAvsResultCode();

		if (strpos($responseMSG, "APPROVED") === false) {
			$approved	=	false;
		} else {
			$approved	=	true;
		}


		
		/* Send Booking and Cost Data to Payment Merchant*/
		// $gw = new gwapi;
		// $gw->setLogin($msusername, $mspassword);
		// $gw->setBilling($cardFName,$cardLName,"",$values['streetaddress'],"", $values['city'],
		// 		$values['province'],$values['postalcode'],$values['country'],$values['phone'],$values['phone'],$values['email']);
		// $gw->setOrder($bref,$cust_id,0, 0, "",$clientIP);
		
		// $r = $gw->doSale($amount,$pan,$expiry_date, $CVN);
		// $response	=	$gw->responses['responsetext'];
		
		// $response	=	explode('&',$response);

		// if($response[0]=="AP") {
		// 	$approved	=	true;
		// 	$responseMSG = "APPROVED";
		// } else {
		// 	$responseMSG = "DECLINED";
		// }
		
		//$to = 'info@magicyachtcharters.com';
		//$to  	=	"rsoegiharto@adventures-abroad.com";
		// $to=	"mlee@adventures-abroad.com";
		// $toHost			=	EMAIL_SALES;
		$toHost	=	"glam@adventures-abroad.com";
		
		$subjectHost = "[COMPLETE] Anderson Vacations Booking - ".$values['bookingRef']." - ".$values['firstName'].' '.$values['lastName'];
		$headersHost  = 'MIME-Version: 1.0' . "\r\n";
		$headersHost 	.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		$headersHost 	.= "From: ".EMAIL_SALES." \r\n";
		// $headersClient 	.= "BCC: ".implode(',',$bccEmail). "\r\n";
		$headersClient 	.= "X-Mailer: PHP/" . phpversion();
		
		
		$subjectClient	= "Thank you for booking with Anderson Vacations!";
		$headersClient  = 'MIME-Version: 1.0' . "\r\n";
		$headersClient 	.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		$headersClient 	.= "From: Anderson Vacations <".EMAIL_SALES.">". "\r\n";
		$headersClient 	.= "Reply-To: Anderson Vacations <booking@andersonvacations.ca>". "\r\n";
		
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

					// Deals if exists
					if(isset($values['deals']['DealsName']) && !empty($values['deals']['DealsName'])){
						$mail_messageClient .= "<tr><td>Deals:</td><td>".$values['deals']['DealsName']."</td></tr>";
						$currenciesDetails	=	$object->getCurrency($values['currencyCode']); //get currency data by currency symbol currently being used
						$departureCountry 	= $currenciesDetails['DepartureCountry'];

						//Display deals price info
						if(isset($values['deals']['Prices'][$departureCountry]) && !empty($values['deals']['Prices'][$departureCountry])){
							$mail_messageClient .= "<tr><td>Deals price:</td><td>" .$values['currencyCode']. ' ' . $values['currencySymbol'] . number_format($values['deals']['Prices'][$departureCountry])."</td></tr>"; 
						}
					}
					
					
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
					
					$mail_messageHost 	= $mail_messageClient."<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>BILLING ADDRESS<hr /></td></tr>";
					$mail_messageHost .= "<tr><td>Address:</td><td>".$values['streetaddress']."</td></tr>";
					$mail_messageHost .= "<tr><td>City:</td><td>".$values['city']."</td></tr>";
					$mail_messageHost .= "<tr><td>State/Province:</td><td>".$values['province']."</td></tr>";
					$mail_messageHost .= "<tr><td>Postal Code:</td><td>".$values['postalcode']."</td></tr>";
					$mail_messageHost .= "<tr><td>Country:</td><td>".$values['country']."</td></tr>";
					$mail_messageHost .= "<tr><td>Phone:</td><td>".$values['phone']."</td></tr>";
					$mail_messageHost .= "<tr><td>Email Address:</td><td>".$values['email']."</td></tr>";
					$mail_messageHost .= "<tr><td colspan='2'>&nbsp;</td></tr>";
					$mail_messageHost .= "<tr><td colspan='2'><hr /></td></tr>";
				$mail_messageClient .= $mail_messageHost.=	"</table>";
				$mail_messageClient .= $mail_messageHost.=	"<p>&nbsp;</p><p>Please keep this email as your transaction receipt.</p>
							<p>This receipt has been sent from an unmonitored email account.<br />
								Do not reply to this email.</p>";
				
				
				
				$mail_messageHost .= "\n\n";
				$mail_messageHost .= str_replace('\n','<p />',getEmailFooter());
				$mail_messageClient .=	"</div></body></html>";
		
		
		
		//$responseMSG = "TEST";
		/* if($approved) {
			mail($toClient, $subjectClient, $mail_messageClient, $headersClient);
			mail($toHost, $subjectHost, $mail_messageHost, $headersHost);
			echo $status = "sent";
		} else {
			mail($toHost, $subjectHost, $mail_messageHost, $headersHost);
			echo "hello";
			echo $toHost;
		} */




?>