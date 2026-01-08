<?php
$success    =   $emailSent      =   $emailNotSent   =   $emailConfirmation  =   false;
$error      =   $formatError    =   $hashError      =   $passwordError      =   false;

if (!empty($_POST['form']['email'])) {
    $emailList  =   $users->getUserEmailList();

    $email      =   trim(strtolower($_POST['form']['email']));
    $hash       =   substr(md5($email . 'anderson1993'), 0, 30);

    if (checkEmail($email)) {
        if (!in_array($email, $emailList))  
            $error      =   true;
        else               
            $success    =   true;
    }
    else
        $formatError    =   true;
}
else if (!empty($_GET['hash'])) {
    $emailList  =   $users->getUserEmailList();
    $hash       =   $_GET['hash'];
    foreach ($emailList as $email) {
        if ($hash == substr(md5($email . 'anderson1993'), 0, 30)) {
            $user   =   $users->getUserByEmail($email);
            $userID =   $user['UserID'];
            break;
        }
    }
    if (!empty($userID))
        $emailConfirmation  =   true;
    else
        $hashError          =   true;
}
else if (!empty($_POST['form']['password']) && !empty($_POST['form']['confirmPassword']) && !empty($_POST['form']['userID'])) {
    $userID             =   $_POST['form']['userID'];
    $password           =   trim($_POST['form']['password']);
    $confirmPassword    =   trim($_POST['form']['confirmPassword']);

    if ($password == $confirmPassword) {
        $users->passwordReset($userID, $password);
        $reset  =   true;
    }
    else {
        $passwordError      =   true;
        $emailConfirmation  =   true;
    }
}

if ($success) {
    $to =   $email;

    $headers    =   "MIME-Version: 1.0" . "\r\n";
    $headers    .=  "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers    .=  "X-Mailer: PHP/" . phpversion();

    $subject    =   "Anderson Vacations Admin Center - Password Reset";

    $mailMessage    =   "<p>To reset your AV Admin account's password, please click the link below to be redirected to the password reset page:</p>";
    $mailMessage    .=  '<p><a href="https://www.andersonvacation.com/av-admin/forgot-password&hash=' . $hash . '" target="_blank" title="AV Admin Password Reset">Reset your AV Admin password</a></p>';

    $sendArray  =   array(
        'fromAddress'   =>  'infotech@andersonvacations.ca',
        'fromName'      =>  'Anderson Vacation - Admin Center',
        'toAddress'     =>  $to,
        'subjectLine'   =>  $subject,
        'message'       =>  $mailMessage,
        'html'          =>  true,
        'bcc'           =>  array(
            'kliestyo@adventures-abroad.com'
        )
    );

    if (SendEmail($sendArray)) {
        $users->passwordResetActive($email);
        $emailSent  =   true;
    }
    else 
        $emailNotSent   =   true;
}
// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Forgot Password";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>