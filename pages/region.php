<?php 
$notFound	=	false;	




if(isset($_GET['q'])) {
	$region		=	$object->getRegion($_GET['q'], 'rPage', $language);
	
	if(!$region) {
		Redirect_404();
	} else {
		$regionID	=	array_key_first($region);
		$region		=	$region[$regionID];
	}
	
	if(count($region)==0 || empty($region['RegionName']) || $region['Hidden']=='Y') {
		$notFound	=	true;
		Redirect_404();
	} else {
		
		if(file_exists(IMAGE_PATH."region/banner/".$regionID.".jpg")) {
			// $tourBackground	=	"url(".IMAGE_URL."region/banner/".$regionID.".jpg) no-repeat center; background-size:cover;";
			$tourBackground = IMAGE_URL."region/banner/".$regionID.".jpg";
			$ogImage	=	IMAGE_URL."region/thumbnail/".$regionID.".jpg";
		} else {
			$ogImage	=	$tourBackground	=	"#fff";	
		}

		//get popular tours if not exists, display all tours
		$searchQueries		=	array(
									'region'=>$region['RegionName']
								);
								
		$regionTours	=	$object->getPopularTrips($searchQueries, $_SESSION['DepartureCountry'], $regionID, $language);
		if(count($regionTours) == 0) $regionTours	=	$object->searchTours($searchQueries, $_SESSION['DepartureCountry'], "region");
		
		
		$destinationKeywordTags		=	$object->getDandKBasedOnRegion($regionID);
		if(isset($_GET['test'])){
			print_r($destinationKeywordTags);
		}
		$keywordTags				=	$destinationKeywordTags['Keywords'];
		
		ksort($keywordTags);
		                 
		$destinations			=	$destinationKeywordTags['Destinations'];
		
		ksort($destinations);
		
		$regionName				=	$region['RegionName'];
		$regionSecondaryName	=	$region['RegionSecondaryName'];
		$regionShortDescription	=	$region['RegionShortDescription'];
		$regionDescription		=	$region['RegionDescription'];
		
		$breadCrumb				=	array();
		$breadCrumb[]			=	'<a href="'.WEBSITE_URL.'" title="' . ($language == 'FR' ? 'Accueil' : 'Home') . '">' . ($language == 'FR' ? 'Accueil' : 'Home') . '</a>';
		$breadCrumb[]			=	$regionName;
		$breadCrumb				=	implode('&nbsp; &gt; &nbsp;',$breadCrumb);
		
		
		
		$gallery	=	$object->getGallery(array("region"=>$region['RegionName']));

		//Video
		$videos		=	$object->getVideos($regionID, "region");

		//Additioanl info
		$additionalInfo		=	$object->getAdditionalInfo($regionID, "region", $language);
	}
	
	
	
	
	
	
	
	
	
	
if($regionID==3) {
	$dt 		=	 new DateTime("now", new DateTimeZone('Australia/Sydney')); 
	$altTime	=	 $dt->format('h:i A');
}
$regionBoxes	=	array(
	'3'	=>	array(
		'Learn about Australia'	=> array(
			'url'			=>	'',
			'description'	=>	'Weather, places to visit, things to see, time difference, flight times, etc.'
		),
		'Choose Your Vacation Type'	=> array(
			'url'			=>	'',
			'description'	=>	'Wildlife, food & wine, soft adventure, or train travel.'
		),
		'Browse All Australia Trips'	=> array(
			'url'			=>	'',
			'description'	=>	'Browse and filter all our trips by month, places to see, and more.'
		),
	)
);

$regionHomeDetails	=	array(
	'3'	=>	array(
		'intro'	=> array(
			'description'	=>	"G'day! Imagine a land where the sun kisses the ocean, where the outback sings the ancient songs of the earth, and where cities buzz with a vibrant culture that's both familiar and thrillingly different. That's Australia for you, and at Anderson Vacations, we're thrilled to curate your ultimate Australian adventure.<br /><br />Let's make this dream a reality. With Anderson Vacations, your Australian journey will not just be a trip; it'll be a collection of stories you'll tell for years to come. Ready to explore the land Down Under with us? Let's start planning today!"
		),
		'Places To Visit'	=> array(
				'Tasmania'		=>	array(
									'image'			=> '',
									'description'	=>	"Tasmania's capital, Hobart, offers a mix of history, culture, and art. For those who enjoy nature but might not be up for intense hiking, there are gentle walks around Dove Lake or the possibility of taking a scenic drive."
								),
				'Adelaide and Barossa Valley'		=>	array(
									'image'			=> '',
									'description'	=>	"Known for its festivals, food, and wine, with cultural attractions like the Art Gallery of South Australia, South Australian Museum, and the Botanic Garden. Barossa Valley is one of Australia's premier wine regions."
								),
				'The Blue Mountains, New South Wales'		=>	array(
									'image'			=> '',
									'description'	=>	"Enjoy the natural beauty of the Blue Mountains via the Scenic Railway which offer breathtaking views of the Jamison Valley, the Three Sisters, and Katoomba Falls."
								),
		),
		'Things To See'	=> array(
				'Great Barrier Reef'		=>	array(
									'image'			=> '',
									'description'	=>	"Glass-bottom boat tours, helicopter or seaplane tours for aerial views, and staying at island resorts like Hamilton or Heron Island provide comfortable access to this natural wonder."
								),
				'Sydney Opera House and Harbour'		=>	array(
									'image'			=> '',
									'description'	=>	"Sydney offers a blend of cultural and scenic attractions. A guided tour here could be both informative and visually spectacular."
								),
				'The Yarra Valley'		=>	array(
									'image'			=> '',
									'description'	=>	"For wine tasting tours, which can be enjoyed at a leisurely pace with beautiful scenery."
								),
		),
		'Flight Times'	=> array(
			'description'	=>	"The current time in Sydney is $altTime.
								Here are approximate direct flight durations:

									 From the West Coast of the USA:
								Los Angeles (LAX) to Sydney (SYD): 
									Approximately 14 to 15 hours direct.
								San Francisco (SFO) to Sydney (SYD):
									Around 14 to 15 hours direct.
								Los Angeles (LAX) to Melbourne (MEL):
									About 15 to 16 hours direct.
								Los Angeles (LAX) to Brisbane (BNE):
									Roughly 13 to 14 hours direct.

									 From the East Coast of the USA:
								New York (JFK) to Sydney (SYD):
									There are no direct flights; flights typically have one 	or more stops, making the total travel time around 	20 to 24 hours or more, depending on the layover.
								Dallas/Fort Worth (DFW) to Sydney (SYD):
									Direct flights take about 17 hours. This is one of the 	longest non-stop flights available.
								"
								
		),
	)
);
	
	
	
	
	
	
	
	
	
	
	
	
} else {
	$notFound	=	true;
	Redirect_404();
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= (!$notFound)?$region['RegionName']:'No Region Found';

if(!$notFound && !empty($region['RegionMetaTitle'])){ 
	$metaTitles[$pageName]		=	$region['RegionMetaTitle'];
}else if(!$notFound && empty($region['RegionMetaTitle'])){
	$metaTitles[$pageName]		=	$region['RegionName'];
}else{
	$metaTitles[$pageName]		=	'No Region Found';
}

$metaDescriptions[$pageName]	= (empty($region['RegionMetaDescription']))? $tourMetaDescription : $region['RegionMetaDescription'];
$metaKeywords[$pageName]		= NULL;

if(!empty($region['RegionMetaKeywords'])){
	$metaKeywords[$pageName] = $region['RegionMetaKeywords'];
}

// require_once(TEMPLATE_PATH . 'home.php');

//Zinreet - Load page from theme folder instead of templates folder
//if file exists in theme folder, load it, otherwise load from templates folder 
// defines file for contents


if($region['RegionName'] == "Australia"){

	$controllerFile = CONTROLLER_PATH . $pageName . '.php';
	if(file_exists($controllerFile)) {
		require_once($controllerFile);
	}

	loadThemePage($pageName, $pageContent);

}
else{
	require_once(TEMPLATE_PATH . 'home.php');

}
?>