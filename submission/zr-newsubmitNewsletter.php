<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/includes/config.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/class/emailFooter.php');

// Check if the request method is POST

if(isset($_POST['form'])){
    $form = $_POST['form'];
    $formvalidation = true;

    //PHP validation
    $required = array("name", "email");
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



            $newsletterSubscribe    =   array(
                  'Name'          =>  !empty($form['name']) ? trim(ucwords($form['name'])) : NULL,
                  'Email'         =>  !empty($form['email']) ? trim(strtolower($form['email'])) : NULL,
                  'IsAgent'      =>  'N'
              );
            
            $objectZin->newsletterSubscribeNew($newsletterSubscribe);
            
            if(isset($mcpapiKey) && !empty($mcpapiKey) && isset($mcplistId) && !empty($mcplistId)  && isset($mcpdataCenter) && !empty($mcpdataCenter) ){
               mailchimpsubscribe($form['email'], $mcpapiKey, $mcplistId, $mcpdataCenter, 'NO');
            }
               

            echo json_encode(['success' => true, 'message' => 'Subscription successful.']);

        } else {
            echo json_encode(['success' => false, 'message' => 'Validation failed.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid form data.']);
    }

?>