<?php

if(isset($_COOKIE['trip_booking_stats'])) {
	$values	=	unserialize($_COOKIE['trip_booking_stats']);
	$updateValues['bookingRef']	=	$values['bookingRef'];
	$updateValues['Result']		=	'Y';
	
	$stripe =   new \Stripe\StripeClient(STRIPE_SECRET_KEY);
	$checkoutSessions   =   $stripe->checkout->sessions->all(['payment_link' => $values['PaymentLinkID']]);
	$paymentIntentID	=	$checkoutSessions->data[0]->payment_intent;
	
	$updateValues['PaymentIntentID']		=	$values['PaymentIntentID']	=	$paymentIntentID;
	
	try {
		$object->insertBooking($updateValues);
	} catch(Exception $e) {
		//	
	}
	
	sendToTotem($values, 'onlineBooking');  // sent to Totem
	
	$to             =	$values['email'];
	$toHost			=	EMAIL_SALES;
	//$toHost			=	EMAIL_ADMIN;
	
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
	$mail_messageClient .= "<tr><td width='45%'>Order ID:</td><td width='55%'>".$paymentIntentID."</td></tr>";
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
	/*$mail_messageHost   .=  "<tr><td>Address:</td><td>".$values['streetaddress']."</td></tr>";
	$mail_messageHost   .=  "<tr><td>City:</td><td>".$values['city']."</td></tr>";
	$mail_messageHost   .=  "<tr><td>State/Province:</td><td>".$values['province']."</td></tr>";
	$mail_messageHost   .=  "<tr><td>Postal Code:</td><td>".$values['postalcode']."</td></tr>";
	$mail_messageHost   .=  "<tr><td>Country:</td><td>".$values['country']."</td></tr>"; */
	$mail_messageHost   .=  "<tr><td>Phone:</td><td>".$values['phone']."</td></tr>";
	$mail_messageHost   .=  "<tr><td>Email Address:</td><td>".$values['email']."</td></tr>";
	$mail_messageHost   .=  "<tr><td colspan='2'>&nbsp;</td></tr>";
	$mail_messageHost   .=  "<tr><td colspan='2'><hr /></td></tr>";
	$mail_messageHost   .=  "</table>";
	$mail_messageHost   .=  "<p>&nbsp;</p><p>Please keep this email as your transaction receipt.</p>
							<p>This receipt has been sent from an unmonitored email account.<br />
							Do not reply to this email.</p>";

	$mail_messageClient .=  "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>BILLING ADDRESS<hr /></td></tr>";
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
			'html'          =>  true,
			'bcc'			=>	array(
								'glam@adventures-abroad.com'
								),
		);

		if (SendEmail($hostSendArray) && SendEmail($clientSendArray)) {
			echo 'success';
			unset($_COOKIE['trip_booking_stats']['bookingRef']);
			unset($_COOKIE['trip_booking_stats']);
			setcookie('trip_booking_stats', '', -1, '/'); 
		}
	}
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Thank you for booking with Anderson Vacations';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>