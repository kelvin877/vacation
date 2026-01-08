<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/av-admin/includes/config.php');

if (!empty($_POST['TourID'])) {
    $tourID =   $_POST['TourID'];
    $prices =   array();
    $prices['Scheduled']            =   $object->getDatePrices($tourID, 1);
    $prices['Accommodations']       =   $object->getDatePrices($tourID, 2);
    foreach ($prices['Scheduled'] as $date => $value) {
        $prices['Scheduled'][$date]['FormattedDate']    =   date("D, d M Y", strtotime($date));
    }
    echo json_encode($prices);
}
else {
    echo json_encode(false);
}
?>