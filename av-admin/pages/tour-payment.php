<?php
$confirmPayment =   $processPayment  =   $viewPayment    =   $viewPaymentHistory =   false;
$paymentSuccess =   $paymentFailed  =   false;

$paymentProcessActive		=	$object->getWebsiteDetails();
$paymentProcessActive	=	$paymentProcessActive['base']['PaymentActive'];
$months	=	array(
    '1'	    =>	'Jan',
    '2'	    =>	'Feb',
    '3'	    =>	'Mar',
    '4'	    =>	'Apr',
    '5'	    =>	'May',
    '6'	    =>	'Jun',
    '7'	    =>	'Jul',
    '8'	    =>	'Aug',
    '9'	    =>	'Sep',
    '10'	=>	'Oct',
    '11'	=>	'Nov',
    '12'	=>	'Dec'
);

$tourCodes  =   $object->getTourCodes();

if (!empty($_POST['confirm']))
    $processPayment =   true;
else 
    $confirmPayment =   true;

if (isset($_GET['paymentSuccess'])) 
    $paymentSuccess =   true;
else if (isset($_GET['paymentFailed'])) {
    $paymentFailed  =   true;
	
} else {
	unset($_SESSION['obpayment']);
}

if ($processPayment) {
    $data   =   $_POST['confirm'];
    foreach ($data as $key => $value) {
        $data[$key] =   trim($value);
    }
    $data['CCNumber']   =   str_replace(" ", "", $data['CCNumber']);

    $data['BookingRef'] =   rand(0,100000001);

    if (isset($_GET['test'])) 
        $stripe =   new \Stripe\StripeClient(STRIPE_SECRET_TEST_KEY);
    else
        $stripe =   new \Stripe\StripeClient(STRIPE_SECRET_KEY);
	
    try {
        $token  =   $stripe->tokens->create([
            'card'  =>  [
                'number'            =>  $data['CCNumber'],
                'exp_month'         =>  intval($data['ExpiryMonth']),
                'exp_year'          =>  intval('20' . $data['ExpiryYear']),
                'cvc'               =>  $data['CVN'],
                'name'              =>  $data['CCFirstName'] . " " . $data['CCLastName'],
                'address_line1'     =>  $data['Address'],
                'address_city'      =>  $data['City'],
                'address_state'     =>  $data['Province'],
                'address_zip'       =>  $data['PostalCode'],
                'address_country'   =>  $data['Country']
            ]
        ]);
    } catch(\Stripe\Exception\CardException $e) {
        $errorMessage   =   "A payment error occurred: {$e->getError()->message}";
        $ccError        =   true;
    } catch (\Stripe\Exception\InvalidRequestException $e) {
        $errorMessage   =   "An invalid request occurred: {$e->getError()->message}";
        $ccError        =   true;
    } catch (Exception $e) {
        $errorMessage   =   "Another problem occurred, maybe unrelated to Stripe.";
        $ccError        =   true;
    }

    if (!$ccError) {
        try {
            $description    =   "Booking Reference: " . $data['BookingRef'] . "\n" . $data['TourCode'];
            if (!empty($data['Description'])) {
                $description    .=   "\n\n" . $data['Description'];
            }

            $charge     =   $stripe->charges->create([
                'amount'        =>  intval($data['Price']) * 100,
                'currency'      =>  $data['Currency'],
                'source'        =>  $token->id,
                'description'   =>  $description
            ]);

            $stripeData =   array(
                // 'StripeTokenID'     =>  $token->id,
                'StripeCardID'      =>  $token->card->id,
                'StripeChargeID'    =>  $charge->id,
                'Description'       =>  $description,
                'TourCode'          =>  $data['TourCode']
            );

            if ($data['Currency'] == 'gbp') 
                $data['CurrencySymbol'] =   '&pound;';
            else if ($data['Currency'] == 'eur')
                $data['CurrencySymbol'] =   '&euro;';
            else
                $data['CurrencySymbol'] =   '$';

            $object->addPayment($stripeData);

            $to         =   $users->userData($_SESSION['LoggedStatus']['ID'])[$_SESSION['LoggedStatus']['ID']]['Email'];

            $subject    =   "[COMPLETE] Anderson Vacations Payment - " . $data['BookingRef'];

            $message    =   "<html><body><div style='font-family:Arial, Helvetica, sans-serif;'>";
            $message    .=  "<span style='color:rgb(70, 130, 180); font-size:18px;'>ANDERSON VACATIONS<br />303, 1117 1 STREET SW<br />CALGARY, AB T2R 0T9<br />1-866-814-7378</span><p>&nbsp;</p>";
            $message    .=  "<div style='text-align:center;'><span style='font-size:24px; font-weight: bold;'>YOUR PAYMENT HAS BEEN PROCESSED SUCCESSFULLY!</span></div><p>&nbsp;</p>";
            $message    .=  "You can find your payment receipt below:<p>&nbsp;</p>";

            $message    .=  "<table cellpadding='1' cellspacing='0' width='80%' style='font-size:14px'>";
            $message    .=  "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>PAYMENT INFORMATION<hr /></td></tr>";
            $message    .=  "<tr><td width='45%'>Booking Ref:</td><td width='55%'>" . $data['BookingRef'] . "</td></tr>";
            $message    .=  "<tr><td>Amount:</td><td>" . strtoupper($data['Currency']) . " " . $data['CurrencySymbol'] . number_format($data['Price'], 2, '.', ',') . "</td></tr>";
            $message    .=  "<tr><td>Card Number:</td><td>**** **** **** " . substr($data['CCNumber'], -4) . "</td></tr>";
            $message    .=  "<tr><td colspan='2'>&nbsp;<br />&nbsp;</td></tr>";

            $message    .=  "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>ADDITIONAL INFORMATION<hr /></td></tr>";
            $message    .=  "<tr><td colspan='2'>" . nl2br($data['Description']) . "</td></tr>";
            $message    .=  "<tr><td colspan='2'>&nbsp;<br />&nbsp;</td></tr>";

            $message    .=  "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>BILLING ADDRESS<hr /></td></tr>";
            $message    .=  "<tr><td>Address:</td><td>" . $data['Address'] . "</td></tr>";
            $message    .=  "<tr><td>City:</td><td>" . $data['City'] . "</td></tr>";
            $message    .=  "<tr><td>State/Province:</td><td>" . $data['Province'] . "</td></tr>";
            $message    .=  "<tr><td>Postal Code:</td><td>" . $data['PostalCode'] . "</td></tr>";
            $message    .=  "<tr><td>Country:</td><td>" . $data['Country'] . "</td></tr>";
            $message    .=  "<tr><td colspan='2'>&nbsp;</td></tr>";
            $message    .=  "<tr><td colspan='2'><hr /></td></tr>";
            $message    .=  "</table>";
            
            $message    .=  "<p>&nbsp;</p><p>Please keep this email as your transaction receipt.</p>";

            $message    .=  "<p>Stripe Charge ID: " . $charge->id . "<br>Stripe Card ID: " . $token->card->id . "</p>";
            $message    .=  "</div></body></html>";

            $sendArray  =   array(
                'fromAddress'   =>  'infotech@andersonvacations.ca',
                'fromName'      =>  'Anderson Vacations',
                'toAddress'     =>  $to,
                'subjectLine'   =>  $subject,
                'message'       =>  $message,
                'html'          =>  true
            );

            if (SendEmail($sendArray)) {
                header('location: tour-payment?paymentSuccess');
            }
            else {
                $errorMessage    =   "The payment has been processed succesfully, but there was a problem with sending the email receipt.";
            }
        } catch(\Stripe\Exception\CardException $e) {
            $errorMessage   =   "A payment error occurred: {$e->getError()->message}";
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            $errorMessage   =   "An invalid request occurred: {$e->getError()->message}";
        } catch (Exception $e) {
            $errorMessage   =   "Another problem occurred, maybe unrelated to Stripe.";
        }
		unset($_SESSION['obpayment']);
    }

    if (!empty($errorMessage)) {
        $_SESSION['obpayment']['TourCode']      =   $data['TourCode'];
		$_SESSION['obpayment']['Price']			=	$data['Price'];
		$_SESSION['obpayment']['Currency']		=	$data['Currency'];
		$_SESSION['obpayment']['Description']	=	$data['Description'];
		$_SESSION['obpayment']['Address']		=	$data['Address'];
		$_SESSION['obpayment']['City']			=	$data['City'];
		$_SESSION['obpayment']['Province']		=	$data['Province'];
		$_SESSION['obpayment']['PostalCode']	=	$data['PostalCode'];
		$_SESSION['obpayment']['Country']		=	$data['Country'];
		
        header('location: tour-payment?paymentFailed&message=' . $errorMessage);
    }
}
else if ($confirmPayment) {
    $countries  =   $object->getCountry('CountryName');
    $currencies =   $object->getCurrency();
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Process Payment";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>