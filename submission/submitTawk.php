<?php
require_once ($_SERVER['DOCUMENT_ROOT'] . '/includes/config.php');
if (!empty($_POST)) {
    $tawkData   =   array(
        'FirstName' =>  trim($_POST['firstname']),
        'LastName'  =>  trim($_POST['lastname']),
        'Email'     =>  trim($_POST['email']),
        'Phone'     =>  trim($_POST['phone']),
        'Online'    =>  $_POST['online'] == 'Y' ? 'Y' : 'N',
        'GCLID'     =>  !empty($_POST['gclid']) ? $_POST['gclid'] : NULL,
        'GACID'     =>  !empty($_POST['gacid']) ? $_POST['gacid'] : NULL
    );
    $object->updateTawkData($tawkData);
    echo json_encode(true);
}
?>