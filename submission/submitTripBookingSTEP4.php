<?php
require_once ($_SERVER['DOCUMENT_ROOT'] . '/includes/config.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/class/emailFooter.php');
//require_once(CLASS_PATH . 'gwapi.php'); 
//require_once(CLASS_PATH . 'mpgClasses.php'); 
$values	=	$_POST['form'];
if ((isset($values['firstName']) && !empty(trim($values['firstName']))) && 
    (isset($values['email']) && !empty(trim($values['email'])))  && 
    (isset($values['phone']) && !empty(trim($values['phone'])))) {
    $clientIP	=	$_SERVER['REMOTE_ADDR'];
	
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
	
	$stripe =   new \Stripe\StripeClient(STRIPE_SECRET_KEY);
	$product = $stripe->products->create([
		//'name' => $values['tourID'].': '.$values['tourName'],
		'name' => $values['tourID'].': '.$values['tourName'],
		//'description' => $values['tourID'].': '.$values['tourName'].'.Date: '.$values['schedule'],
		'description' =>	$description
	]);

	$price = $stripe->prices->create([
		'unit_amount' => ($values['deposit'] * 100),
		'currency' => strtolower($values['currencyCode']),
		'product' => $product->id
	]);
	
	/*$charge=   $stripe->charges->create([
			'amount'        =>  intval($values['deposit']) * 100,
			'currency' 		=> strtolower($values['currencyCode']),
			'source'        =>  $product->id,
			'description'   =>  $description
		]); */

	$paymentStripeData = $stripe->paymentLinks->create([
		'line_items' => [
		  [
			'price' =>$price->id,
			'quantity' => 1,
		  ],
		],
		'metadata' => ["tour_number" => $values['tourName']],
		'billing_address_collection'  => 'required',
		'after_completion'              =>  [
			  'type'                  =>  'redirect',
			  'redirect'   =>  [
				  'url'    =>  "https://www.andersonvacation.com/redirecting-post-payment"
			  ],
		],
		
		'payment_method_types' => [
			'card'
		],
		'consent_collection' => [
			'terms_of_service' => 'required'
		  ],
	  ]); 
	$paymentLink	=	$paymentStripeData->url;
	
	
		
		
	

    $order_id	=	strtoupper($values['lastName'].'-'.substr($values['firstName'],0,1).':'.$values['tourID'].date('Md',strtotime($values['schedule']))).'-'.time();
    $amount		=	number_format($values['deposit'], 2, '.', '');
    
    $toHost			=	EMAIL_SALES;
	//$toHost			=	EMAIL_ADMIN;
    
    $subjectHost    = "[INCOMPLETE] Anderson Vacations Booking - ".$values['firstName'].' '.$values['lastName'];
    $headersHost    = 'MIME-Version: 1.0' . "\r\n";
    $headersHost 	.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
    $headersHost 	.= "From: no-reply@andersonvacations.ca". "\r\n";
    $headersHost 	.= "BCC: ".implode(',',$bccEmail). "\r\n";
    
    $subjectClient = "[INCOMPLETE] Anderson Vacations Booking - ".$values['bookingRef'].' - '.$values['firstName'].' '.$values['lastName'];
    $headersClient  = 'MIME-Version: 1.0' . "\r\n";
    $headersClient 	.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
    $headersClient 	.= "From: Anderson Vacations <sales@andersonvacations.ca>". "\r\n";
    $headersClient 	.= "Reply-To: Anderson Vacations <sales@andersonvacations.ca>". "\r\n";
    //$headersClient 	.= "Bcc: glam@adventures-abroad.com, rsoegiharto@adventures-abroad.com";
    
    //email to client
    $mail_messageClient = 	"<html><body><div style='font-family:Arial, Helvetica, sans-serif;'>";
    $mail_messageClient	.=	"<span style='color:rgb(70, 130, 180); font-size:18px;'>ANDERSON VACATIONS<br />303, 1117 1 STREET SW<br />CALGARY, AB T2R 0T9<br />1-866-814-7378</span><p>&nbsp;</p>";
    $mail_messageClient .= "<div style='text-align:center;'><span style='font-size:24px; font-weight: bold;'>[INCOMPLETE] ANDERSON VACATIONS BOOKING DETAILS FOR ".$values['bookingRef']." </span></div><p>&nbsp;</p>";
    $mail_messageClient .= "<table cellpadding='1' cellspacing='0' width='80%' style='font-size:14px'>";
    $mail_messageClient .= "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>ORDER INFORMATION<hr /></td></tr>";
    $mail_messageClient .= "<tr><td width='45%'>Booking Ref:</td><td width='55%'>".$values['bookingRef']."</td></tr>";
    $mail_messageClient .= "<tr><td>Main Traveller name:</td><td>".$values['firstName'].' '.$values['lastName']."</td></tr>";
    $mail_messageClient .= "<tr><td>Tour Code:</td><td>".$values['tourID']."</td></tr>";
    $mail_messageClient .= "<tr><td>Tour Name:</td><td>".$values['tourName']."</td></tr>";
    $mail_messageClient .= "<tr><td>Departure Date:</td><td>".$values['schedule']."</td></tr>";
    
    $mail_messageClient .= "<tr><td>Do you need Travel Insurance?</td><td>".$values['travelInsurance']."</td></tr>";
    $mail_messageClient .= "<tr><td>Do you need help with Booking Flights?</td><td>".$values['flight']."</td></tr>";
    
    $mail_messageClient .= "<tr><td>Number of Travellers:</td><td>".$values['howManyTravellers']."</td></tr>";

    $mail_messageClient .= "<tr><td>Initial Tour Price per Traveller:</td><td>".$values['currencyCode'].' '.$values['currencySymbol'].number_format($values['initialCost'])."</td></tr>";
    $mail_messageClient .= "<tr><td>Total Cost:</td><td>".$values['currencyCode'].' '.$values['currencySymbol'].number_format($values['finalPayment'])."</td></tr>";
    $mail_messageClient .= "<tr><td>Deposit:</td><td>".$values['currencyCode'].' '.$values['currencySymbol'].number_format($values['deposit'])."</td></tr>";
    $mail_messageClient .= "<tr><td colspan='2'>&nbsp;<br />&nbsp;</td></tr>";
    
    if(isset($values['singlesupplement']) && !empty($values['singlesupplement'])) {
    $mail_messageClient .= "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>ADDITIONAL<hr /></td></tr>";
    $mail_messageClient .= "<tr><td>Single Supplement:</td><td>".$values['currencyCode'].' '.$values['currencySymbol'].number_format($values['singlesupplement'])." - please contact us for more information.</td></tr>";
    $mail_messageClient .= "<tr><td colspan='2'>&nbsp;<br />&nbsp;</td></tr>";
    }
    
    $mail_messageClient .= "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>BILLING ADDRESS<hr /></td></tr>";
    $mail_messageClient .= "<tr><td>Phone:</td><td>".$values['phone']."</td></tr>";
    $mail_messageClient .= "<tr><td>Email Address:</td><td>".$values['email']."</td></tr>";
    $mail_messageClient .= "<tr><td colspan='2'>&nbsp;</td></tr>";
    $mail_messageClient .= "<tr><td colspan='2'><hr /></td></tr>";
    $mail_messageClient .= "</table>";
    $mail_messageClient .= "<p>&nbsp;</p><p>Please keep this email as your transaction receipt.</p>
                            <p>This receipt has been sent from an unmonitored email account.<br />
                            Do not reply to this email.</p>";

    $mail_messageHost .= $mail_messageClient;

    $mail_messageHost .= "\n\n";
	
    $mail_messageHost .= str_replace('\n','<p />',getEmailFooter());
    $mail_messageClient .=	"</div></body></html>";

    // $toHost =   'kliestyo@adventures-abroad.com';
	

    if (!fakeSendEmail($toHost)) {
        $sendArray  =   array(
            'fromAddress'   =>  'infotech@andersonvacations.ca',
            'fromName'      =>  'Anderson Vacations',
            'toAddress'     =>  $toHost,
            'subjectLine'   =>  $subjectHost,
            'message'       =>  $mail_messageHost,
            'html'          =>  true,
			'bcc'			=>	array(
								'glam@adventures-abroad.com'
								),
        );

        if (SendEmail($sendArray)) {
			$values['GCLID']		=	getGCLID();
			$values['GACID']		=	getClientID();
			$values['IPAddress']	=	getClientIPAddress();
			$values['PaymentLinkID']	=	$paymentStripeData->id;
			$object->insertBooking($values);
			setcookie('trip_booking_stats', serialize($values), time() + (86400 * 30), "/"); // 86400 = 1 day
            echo $status	=	$paymentLink;
        }
    } else {
        echo $status = "failed";
    }
} else {
	echo $status	= "failed";	
}
?>