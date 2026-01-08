<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/av-admin/includes/config.php');

$payment    =   $object->getPayment(1);

$stripe     =   new \Stripe\StripeClient(STRIPE_SECRET_KEY);   

debug($stripe->charges->retrieve(
    $payment['StripeChargeID'],
    []
));
?>