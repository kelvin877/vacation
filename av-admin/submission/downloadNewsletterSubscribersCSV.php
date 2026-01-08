<?php
require_once ($_SERVER['DOCUMENT_ROOT'] . '/av-admin/includes/config.php');

$searchArray    =   array(
    'searchType'    =>  !empty($_POST['searchType']) ? $_POST['searchType'] : NULL,
    'searchTerm'    =>  !empty($_POST['searchTerm']) ? $_POST['searchTerm'] : NULL
);

$csvArray   =   array();

$subscribers    =   $object->getSubscribers($searchArray);

foreach ($subscribers as $subscriber) {
    $csvArray[$subscriber['SubscriberID']]  =   array(
        'Name'              =>  (!empty($subscriber['Title']) ? $subscriber['Title'] . ". " : "") . $subscriber['Name'],
        'Email'             =>  $subscriber['Email'],
        'Phone Number'      =>  !empty($subscriber['PhoneNumber']) ? $subscriber['PhoneNumber'] : "",
        'Country'           =>  $subscriber['Country'],
        'IsAgent'           =>  $subscriber['IsAgent'] == 'Y' ? "YES" : "NO",
        'Consortia'         =>  !empty($subscriber['Consortia']) ? $subscriber['Consortia'] : "",
        'Company'           =>  !empty($subscriber['Company']) ? $subscriber['Company'] : "",
        'IATA'              =>  !empty($subscriber['IATA']) ? $subscriber['IATA'] : "",
        'Subscribe Date'    =>  date('d M Y g:i A', strtotime($subscriber['Timestamp']))
    );
}

download_send_headers("AV_Newsletter_Subscribers.csv");
echo array2csv($csvArray);
die();

function download_send_headers($fileName) {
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
    header("Content-Disposition: attachment;filename={$fileName}");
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