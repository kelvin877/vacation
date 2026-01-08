<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/includes/config.php');

if(isset($_POST['form'])){
    $dealFilter = $_POST['form'];

    //Get deal
    $deals = $object->getDeals($dealFilter);
    $deals = $deals[array_key_first($deals)]; //select first elem
    echo json_encode($deals);
}

exit;
?>