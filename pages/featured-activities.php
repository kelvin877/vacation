<?php 

if(isset($_GET['q'])){ //get featured activities
    $featuredActivities = $object->getFeaturedActivity($_GET['q']);
    if($featuredActivities){

        $featuredActivities = $featuredActivities[0]; //get featured activities
        $FAID = $featuredActivities['FaID'];
        $FATitle  =   $featuredActivities['FaName'];
        $FADescription    =   $featuredActivities['FaDescription'];
        $FARating    =    $featuredActivities['FaRating'];

        $relatedTours = $object->getFeaturedActivityTours($FAID); //get tour list
        if(file_exists(IMAGE_PATH."featuredActivities/banner/".$FAID.".jpg")){
            $tourBackground	=	"url(".IMAGE_URL."featuredActivities/banner/".$FAID.".jpg) no-repeat center; background-size:cover;";
        }else{
            $tourBackground	=	"#fff";	
        }

        //keywords
        $keywordTags   =    $object->getKBasedOnFeaturedActivities($FAID);
        $keywordTags   =    $keywordTags['Keywords'];
        ksort($keywordTags);

        //BreadCrumb
        $regionAndDestination = $object->getRegionAndDestinationBasedOnFeaturedActivity($FAID);
        $breadCrumb     =	array();
        $breadCrumb[]			=	'<a href="'.WEBSITE_URL.'">Home</a>';

        if($regionAndDestination['RegionName'] !== NULL){
            $breadCrumb[]	=	'<a href="'.REGION_URL.$regionAndDestination['RegionFriendlyUrl'].'">'.$regionAndDestination['RegionName'].'</a>';
            $regionName	    =	$regionAndDestination['RegionName'];
            $regionID       =   $regionAndDestination['RegionID'];
        }
        if($regionAndDestination['DestinationName'] !== NULL){
            $breadCrumb[]		=	'<a href="'.DESTINATION_URL.$regionAndDestination['DestinationFriendlyUrl'].'">'.$regionAndDestination['DestinationName'].'</a>';
            $destinationName    =	$regionAndDestination['DestinationName'];
        }
        $breadCrumb	=	implode('&nbsp; &gt; &nbsp;',$breadCrumb);

		// gallery
		//if(isset($_GET['adminCC'])) {
			$gallery	=	$object->getGallery(array("faID"=>$FAID));
			//print_r($gallery);
		//}
        
    }else{
        Redirect_404();
    }

}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= 'Featured Activities';
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'home.php');
?>