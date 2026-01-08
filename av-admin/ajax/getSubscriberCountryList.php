<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/av-admin/includes/config.php');
echo json_encode($object->getSubscriberCountries());
?>