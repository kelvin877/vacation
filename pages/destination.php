<?php 
$notFound	=	false;	

if(isset($_GET['q'])) {
	
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Entry');

	
	if(isset($_GET['emailer'])) {
	$to			=	'glam@adventures-abroad.com';	
	$subject	=	"subject test";
	$msg		=	"message test";
		
	$sendArray	=	array(
			'fromAddress'	=>	'no-reply@andersongrouptours.com',
			'fromName'		=>	'Anderson Vacations',
			'toAddress'		=>	$to,
			'subjectLine'	=>	$subject,
			'message'		=>	$msg,
			'bcc'			=>	array(
									'gabrielwklam@gmail.com',
								),

		);
		if (SendEmail($sendArray)) {
			echo 'test';	
		}
	}
	
	
	$destination	=	$object->getDestination($_GET['q']);
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-1');

	
	if(!$destination) {
		Redirect_404();
	} else {
		$destinationID	=	array_key_first($destination);
		$destination	=	$destination[$destinationID];
	}
	
	
	if(count($destination)==0 || empty($destination)) {
		$notFound	=	true;	
		Redirect_404();
	} else {
	    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-2');    
		if(file_exists(IMAGE_PATH."destination/banner/".$destinationID.".jpg")) {
			// $tourBackground	=	"url(".IMAGE_URL."destination/banner/".$destinationID.".jpg) no-repeat center; background-size:cover;";
			$tourBackground = IMAGE_URL."destination/banner/".$destinationID.".jpg";
			$ogImage	=	IMAGE_URL."destination/thumbnail/".$destinationID.".jpg";

		} else {
			$ogImage	=	$tourBackground	=	"#fff";	
		}
		
		$searchQueries		=	array(
									'destination'=>$destination['DestinationName']
								);

		$destinationTours 	=	$object->getPopularTrips($searchQueries, $_SESSION['DepartureCountry'], $destinationID);
		if(count($destinationTours) == 0) $destinationTours		=	$object->searchTours($searchQueries, $_SESSION['DepartureCountry'], "destination");
        
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-3');
		
		
		$keywordTags		=	$object->getKBasedOnDestination($destinationID);
		$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-4');
		
		$keywordTags		=	$keywordTags['Keywords'];
		
		ksort($keywordTags);
		
		$destinationName				=	$destination['DestinationName'];
		$destinationSecondaryName		=	$destination['DestinationSecondaryName'];
		$destinationShortDescription	=	$destination['DestinationShortDescription'];
		$destinationDescription			=	$destination['DestinationDescription'];
		
		$breadCrumb				=	array();
		usort($destination['Regions']);
		$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-5');
		
		$breadCrumb[]			=	'<a href="'.WEBSITE_URL.'" title="Home">Home</a>';
		if(count($destination['Regions'])>0)	{
			$breadCrumbInsertPath	=	$destination['Regions'][array_key_first($destination['Regions'])];
			$breadCrumb[]			=	'<a href="'.REGION_URL.$breadCrumbInsertPath['RegionFriendlyUrl'].'" title="'.$breadCrumbInsertPath['RegionName'].'">'.$breadCrumbInsertPath['RegionName'].'</a>';
		}
		$breadCrumb[]			=	$destinationName;
		$breadCrumb	=	implode('&nbsp; &gt; &nbsp;',$breadCrumb);
		$regionID	=	array_key_first($destination['Regions']);
		$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-6');
		
		$gallery	=	$object->getGallery(array("destination"=>$region['DestinationName']));
		$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-7');

		//Video
		$videos		=	$object->getVideos($destinationID, "destination");
		$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-8');

		//Additioanl info
		$additionalInfo		=	$object->getAdditionalInfo($destinationID, "destination");
		$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-9');
	}
	
	
} else {
	$notFound	=	true;
	Redirect_404();
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
if(!$notFound && !empty($destination['DestinationMetaTitle'])){
	$metaTitles[$pageName]		=	$destination['DestinationMetaTitle'];
}else if(!$notFound && empty($destination['DestinationMetaTitle'])){
	$metaTitles[$pageName]		=	$destination['DestinationName'];
}else{
	$metaTitles[$pageName]		=	'No Destination Found';
}

$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-10');

$metaDescriptions[$pageName]	= (empty($destination['DestinationMetaDescription']))?$tourMetaDescription:$destination['DestinationMetaDescription'];
$metaKeywords[$pageName]		= NULL;

if(!empty($destination['DestinationMetaKeywords'])){
	$metaKeywords[$pageName] = $destination['DestinationMetaKeywords'];
}
//require_once(TEMPLATE_PATH . 'home.php');

if($destinationID == "13"){
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-10.1');
	$controllerFile = CONTROLLER_PATH . $pageName . '.php';
	if(file_exists($controllerFile)) {
		require_once($controllerFile);
	}
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-10.2');
	loadThemePage($pageName, $pageContent);
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-11');

}
else{
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-10.1');
	require_once(TEMPLATE_PATH . 'home.php');
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/destination.php Checkpoint-11');

}
?>