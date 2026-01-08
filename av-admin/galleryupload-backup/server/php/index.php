<?php
/*
 * jQuery File Upload Plugin PHP Example 5.14
 * https://github.com/blueimp/jQuery-File-Upload
 *
 * Copyright 2010, Sebastian Tschan
 * https://blueimp.net
 *
 * Licensed under the MIT license:
 * http://www.opensource.org/licenses/MIT
 */
require ($_SERVER['DOCUMENT_ROOT'].'/av-admin/class/DB.php');
require ($_SERVER['DOCUMENT_ROOT'].'/av-admin/includes/config.php');

ini_set('display_errors', '0');     # don't show any errors...
error_reporting(E_ALL | E_STRICT); 
require('UploadHandler.php');
$folder='';
if(isset($_GET['tourID']))$folder=$_GET['tourID'];
if(isset($_GET['place']))$folder=$_GET['place'];

$folder='ABSK';

$upload_handler = new UploadHandler(NULL, true, NULL, $folder);
?>
