<?php 
if(!isset($_GET['ip']))	$clientIP = (isset($_SERVER['REMOTE_ADDR']))? $_SERVER['REMOTE_ADDR'] : NULL;
else $clientIP 		= $_GET['ip'];
?>