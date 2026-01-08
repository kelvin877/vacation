<?php
require_once ($_SERVER['DOCUMENT_ROOT'] . '/av-admin/includes/config.php');

function outputCsv($fileName, $assocDataArray)
{
    ob_clean();
    header('Pragma: public');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Cache-Control: private', false);
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=' . $fileName);    
    /* if(isset($assocDataArray['0'])){
        $fp = fopen('php://output', 'w');
        fputcsv($fp, array_keys($assocDataArray['0']));
        foreach($assocDataArray AS $values){
            fputcsv($fp, $values);
        }
        fclose($fp);
    } */
    if (!empty($assocDataArray)) {
        $fp =   fopen('php://output', 'w');
        foreach ($assocDataArray as $fields) {
            fputcsv($fp, $fields);
        }
        fclose($fp);
    }
    ob_flush();
}

if(empty($_GET['type'])) {
	$query		=	"SELECT * FROM `agents` INNER JOIN `country` C USING (CountryID) ORDER BY `DateAdded` ASC";
	$agentList	=	$object->run($query);
} else {
	$date		=	date('Y-m-d',strtotime($_GET['type']));
	$query		=	"SELECT * FROM `agents` INNER JOIN `country` C USING (CountryID) WHERE `DateAdded` >= \"$date\" ORDER BY `DateAdded` ASC";
	$agentList	=	$object->run($query);
}


$agentArray	=	$agentFinal	=	array();
$xcounter=0;
foreach($agentList as $akey=>$value) {
	
	
	$agentName	=	explode(' ',$value['AgentName']);
	$counterFName	=	count($agentName);
	$lastName	=	$agentName[$counterFName-1];
	$firstName	=	'';
	for($xc=0; $xc<($counterFName-1); $xc++) {
		$firstName.=$agentName[$xc].' ';
	}
	
	$agentArray[$xcounter]['First']				=	$firstName;
	$agentArray[$xcounter]['Last']				=	$lastName;
	$agentArray[$xcounter]['Agency']			=	$value['Agency'];
	$agentArray[$xcounter]['Agent/Consumer']	=	'Agent';
	$agentArray[$xcounter]['City']				=	$value['City'];
	$agentArray[$xcounter]['Province']			=	'';
	$agentArray[$xcounter]['Country']			=	$value['CountryName1'];
	$agentArray[$xcounter]['Consortia']			=	$value['Consortia'];
	$agentArray[$xcounter]['Email']				=	$value['Email'];
	$agentArray[$xcounter]['Newsletter Signup']	=	($value['Newsletter']=='Y')?'Yes':'No';
	$xcounter++;
}

outputCsv('agentList.csv', $agentArray);





?>