<?php
$notFound = false;

$start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Entry');

$keywordID  =   array_key_first($keywordPages); //Current Keyword
$keyword    =   $keywordPages[$keywordID]; 

if(empty($keyword['KeywordsLocationsName'])){
    $notFound = true;
    Redirect_404();
}else{
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-1');
    
    if(file_exists(IMAGE_PATH."keywordslocations/banner/" . $keywordID . ".jpg")){
        $tourBackground     =   IMAGE_URL."keywordslocations/banner/".$keywordID.".jpg";
    }

    $searchQueries  =  array(
        "Region"         => (!empty($keyword['RegionIDs']))? $keyword['RegionIDs'] : "",
        "Destination"    => (!empty($keyword['DestinationIDs']))? $keyword['DestinationIDs'] : "",
        "Province"       => (!empty($keyword['ProvinceIDs']))? $keyword['ProvinceIDs'] : "",
        "Place"          => (!empty($keyword['PlaceIDs']))? $keyword['PlaceIDs'] : "",
        "Keyword"        => (!empty($keyword['KeywordIDs']))? $keyword['KeywordIDs'] : "",
        "TourType"       => (!empty($keyword['TourTypeIDs']))? $keyword['TourTypeIDs'] : ""
    );
    if ($keywordID != '89') {
        $keywordTours   =   [];
		$keywordTours   =   $object->getPopularTripsKeywordLocations($searchQueries, $_SESSION['DepartureCountry'], $keywordID, $keyword['ShowPopularTripsOnly'] == 'Y' ? true : false);
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php =89 Checkpoint-2');
        
        $zrkeywordTours   =   $objectZin->getPopularTripsKeywordLocationsNew($searchQueries, $_SESSION['DepartureCountry'], $keywordID, $keyword['ShowPopularTripsOnly'] == 'Y' ? true : false);
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php =89 Checkpoint-3');
    
    } else if ($keywordID == '89') {
        $newIndigenousTourList   =   array("'NAFI'", "'PWRI'", "'SATI'", "'BBWC'");
        $vocationalTourList     =   array("'CET'", "'CIT'", "'BDOT'", "'BDCT'", "'CAFT'", "'PFCC'");
        $whiteHatTourList     =   array("'SSS17'","'CPSF'","'MYOH'","'CMAM'","'1DCFT'","'HIB'");
        
        $multiDayTourList   =   array("'12BS'", "'7DRM'", "'4DBJ'", "'3DCS'", "'12RCS'");
        $twoDayTourList     =   array("'2DBL'", "'2DDH'", "'2DHE'", "'2DSA'");
        $oneDayTourList     =   array("'1DCB'", "'1DCM'", "'1DCS'", "'1DCW'", "'1DHP'", "'1DZB'", "'1DBL'");

        $multiDayTours  =   $object->getPopularTripsKeywordLocations($searchQueries, $_SESSION['DepartureCountry'], $keywordID, false, $multiDayTourList);
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-2');
        
        $twoDayTours    =   $object->getPopularTripsKeywordLocations($searchQueries, $_SESSION['DepartureCountry'], $keywordID, false, $twoDayTourList);
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-3');
        
        $oneDayTours    =   $object->getPopularTripsKeywordLocations($searchQueries, $_SESSION['DepartureCountry'], $keywordID, false, $oneDayTourList, true);
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-4');
        
         $newIndigenousTour  =   $object->getPopularTripsKeywordLocations($searchQueries, $_SESSION['DepartureCountry'], $keywordID, false, $newIndigenousTourList);
         $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-5');
         
        $vocationalTour      =   $object->getPopularTripsKeywordLocations($searchQueries, $_SESSION['DepartureCountry'], $keywordID, false, $vocationalTourList);
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-6');
        
        $whiteHatTour        =   $object->getPopularTripsKeywordLocations($searchQueries, $_SESSION['DepartureCountry'], $keywordID, false, $whiteHatTourList);
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-7');
        
        // print_r($newIndigenousTour);

        $zrmultiDayTours  =   $objectZin->getPopularTripsKeywordLocationsNew(null, $_SESSION['DepartureCountry'], 89, false, $multiDayTourList);
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-8');
        
        $zrtwoDayTours    =   $objectZin->getPopularTripsKeywordLocationsNew(null, $_SESSION['DepartureCountry'], 89, false, $twoDayTourList);
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-9');
        
        $zroneDayTours    =   $objectZin->getPopularTripsKeywordLocationsNew(null, $_SESSION['DepartureCountry'], 89, false, $oneDayTourList, true);
        $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-10');
    }
    $keywordsLocationsName                      =   stripslashes($keyword['KeywordsLocationsName']);
    $keywordsLocationsShortDescription          =   stripslashes($keyword['KeywordsLocationsShortDescription']);
    $keywordsLocationsDescription               =   stripslashes($keyword['KeywordsLocationsDescription']);
    $keywordsLocationsMetaTitle                 =   stripslashes($keyword['KeywordsLocationsMetaTitle']);
    $keywordsLocationsMetaDescription           =   stripslashes($keyword['KeywordsLocationsMetaDescription']);
	$KeywordsLocationsGoogleMap           		=   $keyword['KeywordsLocationsGoogleMap'];
	$KeywordsLocationsGoogleMapCheck           	=   $keyword['KeywordsLocationsGoogleMapCheck'];
	$KeywordsLocationsHideFromSimilarTours      =   $keyword['HideFromSimilarTours'];
	
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-11');
	
	if(isset($_GET['key'])) {
	print_r($keyword);
	}
	
	if(file_exists(IMAGE_PATH.'keywordslocations/map/'.$keywordID.'.jpg') || (!empty($KeywordsLocationsGoogleMap) && ($KeywordsLocationsGoogleMapCheck=='Y'))) {
		$showmap=true;
	} else {
		$showmap=false;	
	}
	
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-12');

	if($KeywordsLocationsHideFromSimilarTours=='N') {
		//Get other keywords
		$similarKeywordsLocations = $object->getSimilarKeywordsLocations(array("CurrentKeywordsLocations" => $_GET['page']));
	}
	
	$subtract	=	0;
	if(count($keywordTours) == 0) {
		$subtract++;
	}
	if(count($similarKeywordsLocations) ==  0) {
		$subtract++;
	}
	$numArray	=	array(
		0=>'four',
		1=>'three',
		2=>'two'
	);
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-13');
}


$bodyName	            = toCamelCase($pageName);

//Define Meta
if(!$notFound && !empty($keyword['KeywordsLocationsMetaTitle'])) $metaTitles[$pageName]  =   $keyword['KeywordsLocationsMetaTitle'];
else if(!$notFound && empty($keyword['KeywordsLocationsMetaTitle'])) $metaTitles[$pageName]  =   $keyword['KeywordsLocationsName'];
else $metaTitles[$pageName]		=	'No Region Found';

$metaDescriptions[$pageName]    =   (empty($keyword['KeywordsLocationsMetaDescription']))? $keyword['KeywordsLocationsMetaDescription'] : NULL;
$metaKeywords[$pageName]        =   NULL;

// require_once(TEMPLATE_PATH . 'home.php');

//Zinreet - Load page from theme folder instead of templates folder
//if file exists in theme folder, load it, otherwise load from templates folder 
// defines file for contents


if($keywordID == 82){
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-13.1');
	$controllerFile = CONTROLLER_PATH . $pageName . '.php';
	if(file_exists($controllerFile)) {
		require_once($controllerFile);
	}
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-13.2');
	loadThemePage($pageName, $pageContent);
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-14');
}
else{
    $start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-13.1');
	require_once(TEMPLATE_PATH . 'home.php');
	$start_execution_time = getExecutionTime( $start_execution_time ,' pages/keywords.php Checkpoint-14');
}
?>