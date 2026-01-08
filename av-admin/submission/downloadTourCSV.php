<?php


require_once ($_SERVER['DOCUMENT_ROOT'] . '/av-admin/includes/config.php');

$currencyValue	=	$_POST['currency'];
$tourTypeID    =  $_POST['tourType'];
$tourTypeName  =  !empty($tourTypeID) ? "_" . $object->run("SELECT TourTypeName FROM tourType WHERE TourTypeID = '$tourTypeID'")[0]['TourTypeName'] : '';


// array to contain data for CSV
$largeTourArray	=	array();

// time to grab the tours AVAILABLE to book
$tours	=	$object->getToursWithPrice(NULL, array('Archive'=>'N', 'DepartureCountry' => $currencyValue, 'TourTypeID' => $tourTypeID));

// follow this template
foreach($tours as $tvalue) {
	
	// also need to grab price
   // insert function here	
   $currencyCode  =  (isset($tvalue['CurrencyCode']) && !empty($tvalue['CurrencyCode']))? $tvalue['CurrencyCode'] : ''; //get currency code
   
   $price   =  (isset($tvalue['LandCost']) && !empty($tvalue['LandCost']))? $tvalue['LandCost'] . ' ' . $currencyCode : ''; //original price

   if(isset($tvalue['Discount']) && !empty($tvalue['Discount'])){ //discount price
      $discountedPrice  =  $tvalue['Discount'] . ' ' . $currencyCode;
   }else{
      $discountedPrice  =  (isset($tvalue['LandCost']) && !empty($tvalue['LandCost']))? $tvalue['LandCost'] . ' ' . $currencyCode : '';
   }

	$largeTourArray[$tvalue['TourID']]['Destination ID']		=	$tvalue['TourID'];
	$largeTourArray[$tvalue['TourID']]['Origin ID']				=	'';
	$largeTourArray[$tvalue['TourID']]['Title']					=	ucwords(strtolower($tvalue['Tour'])).' Tour';
	$largeTourArray[$tvalue['TourID']]['Final Url']				=	'https://www.andersonvacation.com/trip/'.StrToUrl($tvalue['TourName']);
	$largeTourArray[$tvalue['TourID']]['Image Url']				=	'https://www.andersonvacation.com/images/tourImage/banner/'.$tvalue['TourID'].'.jpg';
	$largeTourArray[$tvalue['TourID']]['Origin Name']			=	'';
	$largeTourArray[$tvalue['TourID']]['Price']					=	$price;
	$largeTourArray[$tvalue['TourID']]['Sale Price']			=	$discountedPrice;
	$largeTourArray[$tvalue['TourID']]['Category']				=	$tvalue['TourTypeName'];
	$largeTourArray[$tvalue['TourID']]['Contextual keywords']	=	'';
	$largeTourArray[$tvalue['TourID']]['Destination address']	=	'';
	$largeTourArray[$tvalue['TourID']]['Tracking template']		=	'';
	$largeTourArray[$tvalue['TourID']]['Custom parameter']		=	'';
	$largeTourArray[$tvalue['TourID']]['Final mobile URL']		=	'';
	$largeTourArray[$tvalue['TourID']]['Android app link']		=	'';
	$largeTourArray[$tvalue['TourID']]['iOS app link']			=	'';
	$largeTourArray[$tvalue['TourID']]['iOS app store ID']		=	'';
}

download_send_headers("tourExport_" . $currencyCode . $tourTypeName . "_" . date("Y-m-d") . ".csv");
echo array2csv($largeTourArray);
die();



// change browser headers to auto download CSV
function download_send_headers($filename) {
    // disable caching
    $now = gmdate("D, d M Y H:i:s");
    header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
    header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
    header("Last-Modified: {$now} GMT");

    // force download  
    header("Content-Type: application/force-download");
    header("Content-Type: application/octet-stream");
    header("Content-Type: application/download");

    // disposition / encoding on response body
    header("Content-Disposition: attachment;filename={$filename}");
    header("Content-Transfer-Encoding: binary");
}

// creates CSV from Array
function array2csv(array &$array)
{
   if (count($array) == 0) {
     return null;
   }
   ob_start();
   $df = fopen("php://output", 'w');
   fputcsv($df, array_keys(reset($array)));
   foreach ($array as $row) {
      fputcsv($df, $row);
   }
   fclose($df);
   return ob_get_clean();
}


?>