<?php
require_once ($_SERVER['DOCUMENT_ROOT'] . '/av-admin/includes/config.php');

$csvArray   =   array();

$agentList  =   $object->getAgentList($_GET['type']);

foreach ($agentList as $agent) {
    $csvArray[$agent['AgentID']]    =   array(
        "Name"              =>  !empty($agent['AgentName']) ? $agent['AgentName'] : '',
        "Agency"            =>  !empty($agent['Agency']) ? $agent['Agency'] : '',
        "Agent/Customer"    =>  "Agent",
        "City"              =>  !empty($agent['City']) ? $agent['City'] : '',
        "Province"          =>  !empty($agent['Province']) ? $agent['Province'] : '',
        "Country"           =>  !empty($agent['Country']) ? $agent['Country'] : '',
        "Consortia"         =>  !empty($agent['Consortia']) ? $agent['Consortia'] : '',
        "Email"             =>  !empty($agent['Email']) ? $agent['Email'] : '',
        "Subscribed"        =>  $agent['Newsletter'] == 'Y' ? 'Yes' : 'No'
    );
}

download_send_headers("agentList.csv");
echo array2csv($csvArray);
die();

function download_send_headers($fileName) {
    // disable caching
    $now    =   gmdate("D, d M Y H:i:s");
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
// Creates CSV from Array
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