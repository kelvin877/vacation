<?php 

// Hot Items
// if(!isset($_SESSION['hotItems'])){
    $hotItems = $object->getSearchPopularTours();
    $_SESSION['hotItems']   =   $hotItems;
// }

// SEARCHED TOUR HISTORY
if(isset($_GET['page']) && $_GET['page'] == 'tour'){ //only in tour page
	
    $searchedTour = (isset($_COOKIE['searchedTour']))? unserialize($_COOKIE['searchedTour']) : array();

	$tour = $object->getTour($_GET['q'], $_SESSION['DepartureCountry']);
	$tourID					=	$tour['TourID'];

    if(!empty($tourID) && in_array($tourID, $searchedTour) == false){
        if(count($searchedTour) > 6){ // if search history goes over 6 remove the old one
            array_shift($searchedTour);
        }
        $searchedTour[]   =   $tourID;
        
        setcookie('searchedTour', serialize($searchedTour), time() + 3600 * 24 * 365, '/');
    }else{
        if(($key = array_search($tourID, $searchedTour)) !== false){
            //if exist in array, tour id must be the last one to  be entered again
            //remove the existing tour id from array
            unset($searchedTour[$key]);
            $searchedTour[]   =   $tourID;
            setcookie('searchedTour', serialize($searchedTour), time() + 3600 * 24 * 365, '/');
        }
    }
}

//get Hot keywords
if(!isset($_SESSION['hotKeywords'])){
    $hotKeywords = $_SESSION['hotKeywords']	=	$object->getHotSearchKeyword();
} else {
	$hotKeywords = $_SESSION['hotKeywords'];
}

?>