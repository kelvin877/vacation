<?php 
require_once(CLASS_PATH.'/emailFooter.php');

if(file_exists(PAGE_IMAGE_PATH.$pageName.".jpg")) {
	$pageBackground	=	"url(".PAGE_IMAGE_URL.$pageName.".jpg?v=1) no-repeat center; background-size:cover;";
} else {
	$pageBackground	=	"url(".PAGE_IMAGE_URL."404_page.jpg) no-repeat center; background-size:cover;";	
}


if(isset($_GET['confirmation'])) {
	$sqlSearch	=	"Select * FROM `agents` WHERE `Hash`='".$_GET['confirmation']."'";
	$selectSql 	= 	$object->run($sqlSearch);
	
	if(count($selectSql)>0) {
		$agentName	=	$selectSql[0]['AgentName'];
		$sqlSearch	=	"UPDATE `agents` SET `Archive`='N' WHERE `Hash`='".$_GET['confirmation']."'";
		$selectSql 	= 	$object->run($sqlSearch);
		$activate	=	true;
	} else {
		$activate	=	false;	
	}
}

if(isset($_GET['forgot'])) {
	$forgot	=	true;
}

if(isset($_POST['forgot'])) {
	$sqlSearch	=	"Select * FROM `agents` WHERE `Email`='".$_POST['forgot']['email']."'";					
	$selectSql 	= 	$object->run($sqlSearch);
	if(isset($selectSql[0]['Hash']) && !empty($selectSql[0]['Hash'])) {
		
		$hash		=	$selectSql[0]['Hash'];
						
		$toTA			= $_POST['forgot']['email'];
		$subjectTA 		= "[Anderson Vacations] Custom Trip Form-Agent";
		$headersTA  	= 'MIME-Version: 1.0' . "\r\n";
		$headersTA 		.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		$headersTA 		.= "From: ".EMAIL_SALES. "\r\n";
		$headersTA 		.= "BCC: ".implode(',',$bccEmail). "\r\n";
		
		$mail_messageTA = 	"<html><body><div style='font-family:Arial, Helvetica, sans-serif; color:rgb(102, 102, 102)'>";
		$mail_messageTA	.=	"<strong>Dear ".$selectSql[0]['AgentName'].",</strong><br /><br />";
		$mail_messageTA .=	"Please click the below link to change your Anderson Vacations Travel Agent Portal account password.<br /><br /><strong><a href='".LINK_TRAVEL_AGENT_PORTAL."&resetPassword=$hash'>".LINK_TRAVEL_AGENT_PORTAL."&resetPassword=$hash.</a></strong><br /><br />";
		$mail_messageTA .=	"Best,<br /><br />";
		$mail_messageTA .=	"The Anderson Vacations Team</body></html>";
		
		//mail($toTA, $subjectTA, $mail_messageTA, $headersTA);
		
		
		$sendArray	=	array(
				'fromAddress'	=>	'infotech@andersonvacations.ca',
				'fromName'		=>	'Anderson Vacations',
				'toAddress'		=>	$toTA,
				'subjectLine'	=>	$subjectTA,
				'message'		=>	$mail_messageTA,
				'html'          =>  true,
				'bcc'         =>  array(
					'glam@adventures-abroad.com'
				)
			);

		if (SendEmail($sendArray)) {
			echo json_encode(true);
		}
		else {
			echo json_encode(false);
		}
		
		
		header('location: '.LINK_TRAVEL_AGENT_PORTAL.'?waitreset');
	} else {
		$invalidFEmail	=	true;	
		$forgot			=	true;
	}					
}

if(isset($_GET['resetPassword'])) {
	$sqlSearch	=	"Select * FROM `agents` WHERE `Hash`='".$_GET['resetPassword']."'";					
	$selectSql 	= 	$object->run($sqlSearch);
	
	if(isset($selectSql[0]['Username'])) {
		$resetPassword	=	true;
	} else {
		$resetPassword	=	false;	
	}
}

if(isset($_POST['resetpass'])) {
	$sqlSearch	=	"Select * FROM `agents` WHERE `Hash`='".$_POST['resetpass']['hash']."'";					
	$selectSql 	= 	$object->run($sqlSearch);
	
	echo 'test';
	
	if($_POST['resetpass']['password']!=$_POST['resetpass']['repassword']) {
		$resetPassword	=	false;
	} else {
		if(isset($selectSql[0]['Username'])) {
			$resetPassword	=	true;
			$object->AgentRePassword($_POST['resetpass']['password'], $_POST['resetpass']['hash']);
			header('location: '.LINK_TRAVEL_AGENT_PORTAL.'?passwordchanged');
		} else {
			$resetPassword	=	false;	
		}
	}
}

if(isset($_GET['passwordchanged'])) {
	$passwordchanged	=	true;
}


if(isset($_GET['testadmin'])){
	$_SESSION['travelAgent']['ID'] = 1;
}

if(isset($_SESSION['travelAgent'])) {
	$logged_in=true;
	$agentDetails	    =	$object->getAgent($_SESSION['travelAgent']['ID']);
	$agentDetails	    =	$agentDetails[$_SESSION['travelAgent']['ID']];
	$webinar		    =	$object->getWebinarRecordings();
    $trainingResource   =   $object->getTrainingResources();
    // if (isset($_GET['testadmin'])) debug($trainingResource);
	if(isset($_GET['logout'])) {
		$object->AgentLogout();
		header('location: '.LINK_TRAVEL_AGENT_PORTAL.'&LogoutSuccess');
	}
} else {
	// Sign up
	if(isset($_GET['signup'])) {
		$countryList	=	$object->getCountry();
		$signup	=	true;
	} else if(isset($_POST['signup'])) {
		$countryList	=	$object->getCountry();
		$valid=true;
		
		if(empty($_POST['signup']['AgreeTnC'])) $valid=false; // agree to terms and conditions

		$required	=	array('AgentName','Agency','Username','Password','Email','Phone','CountryID');
		foreach($_POST['form'] as $key => $value){		// extract _POST and check if empty
			${$key . "Error"} = NULL;			// set error variables to NULL
			$$key	= $_POST['form'][$key];
			if (in_array($key, $required) && empty($$key)){		// if no entry for required field
				if(isset($_POST['form']['id']) && empty($Password) && $key=="Password") continue;
				$$key				= NULL;				// set form variable to NULL (default)
				${$key . "Error"}	= "Required";		// set error variable equal Required
			}
		}
		$pattern	= '/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,6}$/i';
		$Email		= strtolower($Email);
		$EmailError = (!preg_match($pattern, $Email))? "Invalid" : NULL;
		foreach($_POST['form'] as $key => $value){		// check error variables
			if(!is_null(${$key . "Error"})){		// if all error variables NOT equal NULL
				$valid = false;
				break;
			}
			$valid = true;
		}
		
		//tc value
		$_POST['signup']['AgreeTnC'] = (empty($_POST['signup']['AgreeTnC'] ))? 'N' : 'Y';
		$_POST['signup']['Newsletter']	= (empty($_POST['signup']['Newsletter']))? 'N' : 'Y';

		if($valid) {
			$signupWorks	=	$object->AgentSignup($_POST['signup']); //database

			if($signupWorks) {	//email
			
				$countryName	=	$object->getCountry(array("CountryID"=>$_POST['signup']['CountryID']));
				$countryName	=	$countryName[0]['CountryName1'];
				if(strtolower($_POST['signup']['Email'])=="mlee@adventures-abroad.com") {
					$toHost			=	'mlee@adventures-abroad.com';
				} else {
					$toHost			=	EMAIL_SALES;
				}
				$subjectHost 	= "Anderson Vacations Travel Agent Signup - ".$_POST['signup']['AgentName'].' OF '.$_POST['signup']['Agency'];
				$headersHost  	= 'MIME-Version: 1.0' . "\r\n";
				$headersHost 	.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headersHost 	.= "From: ".EMAIL_SALES. "\r\n";
				$headersHost 	.= "BCC: ".implode(',',$bccEmail). "\r\n";

				$tnC = "Yes";
				$newsletterSubscription = ($_POST['signup']['Newsletter'] == 'Y')? 'Yes' : 'No';

				$mail_messageClient = 	"<html><body><div style='font-family:Arial, Helvetica, sans-serif;'>";
				$mail_messageClient	.=	"<span style='color:rgb(70, 130, 180); font-size:18px;'>ANDERSON VACATIONS<br />303, 1117 1 STREET SW<br />CALGARY, AB T2R 0T9<br />1-866-814-7378</span><p>&nbsp;</p>";
				$mail_messageClient .= "<div style='text-align:center;'><span style='font-size:24px; font-weight: bold;'>ANDERSON VACATIONS TRAVEL AGENT SIGNUP FOR ".$_POST['signup']['AgentName'].' OF '.$_POST['signup']['Agency']." </span></div><p>&nbsp;</p>";
				$mail_messageClient .= "<table cellpadding='1' cellspacing='0' width='80%' style='font-size:14px'>";
				$mail_messageClient .= "<tr><td colspan='2' style='font-size:16px; font-weight: bold;'>DETAILS<hr /></td></tr>";
				$mail_messageClient .= "<tr><td width='45%'>Name:</td><td width='55%'>".$_POST['signup']['AgentName']."</td></tr>";
				$mail_messageClient .= "<tr><td>Agency:</td><td>".$_POST['signup']['Agency']."</td></tr>";
				$mail_messageClient .= "<tr><td>Phone:</td><td>".$_POST['signup']['Phone']."</td></tr>";
				$mail_messageClient .= "<tr><td>Email:</td><td>".$_POST['signup']['Email']."</td></tr>";
				$mail_messageClient .= "<tr><td>Username:</td><td>".$_POST['signup']['Username']."</td></tr>";
				$mail_messageClient .= "<tr><td>Country:</td><td>".$countryName."</td></tr>";
				$mail_messageClient .= "<tr><td>City:</td><td>".$_POST['signup']['City']."</td></tr>";
				$mail_messageClient .= "<tr><td>Consortia:</td><td>".$_POST['signup']['Consortia']."</td></tr>";
                $mail_messageClient .= "<tr><td>Where did you hear about us?</td><td>".$_POST['signup']['Reference']."</td></tr>";
			
				$mail_messageClient .= "<tr><td style='font-weight: bold'> Agree to subscribe newsletter: </td><td>". $newsletterSubscription ."</td></tr>";
				$mail_messageClient .= "<tr><td>Agree to Terms & Conditions:</td><td>".$tnC."</td></tr>";
				$mail_messageClient .= "</table>";
				//$mail_messageClient .= "<p>&nbsp;</p><p>Application waiting to be reviewed by Staff and if approved, select 'Active on Website? Yes' on Anderson Vacations Admin Center.</p>";
				
				$mail_messageClient .= "<p>&nbsp;</p><p>Please keep this email as your transaction receipt.</p>
							<p>This receipt has been sent from an unmonitored email account.<br />
								Do not reply to this email.</p>";
				
				
				$mail_messageHost .= $mail_messageClient;
				
				$mail_messageHost .= "\n\n";
				$mail_messageHost .= str_replace('\n','<p />',getEmailFooter());
				$mail_messageClient .=	"</div></body></html>";
				
				$sendArray	=	array(
								'fromAddress'	=>	'infotech@andersonvacations.ca',
								'fromName'		=>	'Anderson Vacations',
								'toAddress'		=>	$toHost,
								'subjectLine'	=>	$subjectHost,
								'message'		=>	$mail_messageHost,
								'html'          =>  true,
								/* 'bcc'         =>  array(
									'glam@adventures-abroad.com'
								) */
								'bcc'           =>  array(
									'kliestyo@adventures-abroad.com'
								)
							);

                if ($_POST['signup']['Newsletter'] == 'Y') {
                    $newsletterSubscribe    =   array(
                        'Name'          =>  !empty($_POST['signup']['AgentName']) ? trim(ucwords(strtolower($_POST['signup']['AgentName']))) : NULL,
                        'Company'       =>  !empty($_POST['signup']['Agency']) ? trim($_POST['signup']['Agency']) : NULL,
                        'PhoneNumber'   =>  !empty($_POST['signup']['Phone']) ? trim($_POST['signup']['Phone']) : NULL,
                        'Email'         =>  !empty($_POST['signup']['Email']) ? trim(strtolower($_POST['signup']['Email'])) : NULL,
                        'Country'       =>  !empty($countryName) ? $countryName : NULL,
                        'Consortia'     =>  !empty($_POST['signup']['Consortia']) ? $_POST['signup']['Consortia'] : NULL,
						'IsAgent'		=>	'Y',
						'GCLID'     	=>  !empty($_COOKIE['gclid']) ? $_COOKIE['gclid'] : NULL
                    );
                }

				if (SendEmail($sendArray)) {
					if (!empty($newsletterSubscribe)) {
						$object->newsletterSubscribe($newsletterSubscribe);
					}
				//if(mail($toHost, $subjectHost, $mail_messageHost, $headersHost)) {
					$tryAgain	=	false;
					
					//if(strtolower($_POST['signup']['Email'])=="glam@adventures-abroad.com") {
						
					if(false){ //Not activated - No one wanted to have confirmation email :(
						$sqlSearch	=	"Select * FROM `agents` WHERE `Username`='".$_POST['signup']['Username']."'";
						
						$selectSql 	= 	$object->run($sqlSearch);
						$hash		=	$selectSql[0]['Hash'];
						
						$toTA			= $_POST['signup']['Email'];
						$subjectTA 	= "Anderson Vacations Travel Agent Signup";
						$headersTA  	= 'MIME-Version: 1.0' . "\r\n";
						$headersTA 	.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
						$headersTA 	.= "From: ".EMAIL_SALES. "\r\n";
						$headersTA 	.= "BCC: ".implode(',',$bccEmail). "\r\n";
						
						$mail_messageTA = 	"<html><body><div style='font-family:Arial, Helvetica, sans-serif; color:rgb(102, 102, 102)'>";
						$mail_messageTA	.=	"<strong>Dear ".$_POST['signup']['AgentName'].",</strong><br /><br />";
						$mail_messageTA .=	"Thank you so much for your kind and considered support.<br />";
						$mail_messageTA .=	"Please click the below link to confirm your email address and to begin using your Anderson Vacations Travel Agent Portal account.<br /><br /><strong><a href='".LINK_TRAVEL_AGENT_PORTAL."&confirmation=$hash'>".LINK_TRAVEL_AGENT_PORTAL."&confirmation=$hash</a></strong><br /><br />";
						$mail_messageTA .=	"Best,<br /><br />";
						$mail_messageTA .=	"The Anderson Vacations Team</body></html>";
						
						//mail($toTA, $subjectTA, $mail_messageTA, $headersTA);
						$sendArray	=	array(
								'fromAddress'	=>	'infotech@andersonvacations.ca',
								'fromName'		=>	'Anderson Vacations',
								'toAddress'		=>	$toTA,
								'subjectLine'	=>	$subjectTA,
								'message'		=>	$mail_messageTA,
								'html'          =>  true,
								'bcc'         =>  array(
									'glam@adventures-abroad.com'
								)
							);

						if (SendEmail($sendArray)) {
							echo json_encode(true);
						}
						else {
							echo json_encode(false);
						}
					}
					//}
					
				}
				
				
				// header("location: ".LINK_TRAVEL_AGENT_PORTAL."&SignupSuccess");
				header("location: ".LINK_TRAVEL_AGENT_PORTAL."&successfullySignedup");
			} else {
				$tryAgain	=	true;
			}
		} else {
			$tryAgain	=	true;
		}
		
		
		
		
	} else if(isset($_GET['SignupSuccess'])) {
		$SignupSuccess	=	true;
	} else {
		if(isset($_GET['successfullySignedup'])){
			$suggessfullySignedup = true;
		}

		$logged_in=false;
		$prevPage	=	LINK_TRAVEL_AGENT_PORTAL;
		if(isset($_POST['login']['email'])) {
			$loginSuccess	=	$object->AgentLogin($_POST['login']);
			if($loginSuccess) {
				header('location: '.$_POST['login']['prevPage']);
			} else {
				$error=true;
			}
		}
	}
}

if($logged_in) {
$faqData	=	$object->getFAQ(1);
$faqData	=	$faqData[1];

$localContacts	=	$object->getLocalContacts($agentDetails['LocationID']);



$loyaltyPoints	=	array(
					'10'	=>	'$1000.00 to $2999.99',
					'25'	=>	'$2500.00 to $4999.99',
					'50'	=>	'$5000.00 to $9999.99',
					'125'	=>	'$10 000.00 to $24 999.99',
					'300'	=>	'$25 000.00 to $49 999.99',
					'700'	=>	'$50 000.00 +',
				);
				
			
$redeem			=	array(
					'Anderson Vacation Agent Travel Voucher'		=>	array(
							'$25.00'	=>	'50',
							'$50.00'	=>	'95',
							'$100.00'	=>	'180',
							'$200.00'	=>	'350',
							'$300.00'	=>	'500',
							'$500.00'	=>	'800',
							'$1000.00'	=>	'1500'
						),
					'Amazon Gift Card'		=>	array(
							'$25.00'	=>	'50',
							'$50.00'	=>	'150',
							'$100.00'	=>	'225',
							'$200.00'	=>	'400',
						),
					'Donation to Charity'	=>	array(
							'$25.00'	=>	'50',
							'$50.00'	=>	'100',
							'$75.00'	=>	'150',
							'$100.00'	=>	'200',
						)
				);

	//AGEMT VIDEO
	$agentVideos	=	$object->getAgentVideo(); 	//Get Agent Video based on the region and destination
	if(isset($_GET['test'])) print_r($agentVideos);

	//GALLERY IMAGE 
	$galleryImage	=	$object->getAgentGallery();
	if(isset($_GET['test'])) print_r($galleryImage);
	$galleryImageFirstKey	=	array_key_first($galleryImage);
	
}


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Travel Agent Portal";
$metaDescriptions[$pageName]	= (empty($tourMetaDescription))?$tourMetaDescription:NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>