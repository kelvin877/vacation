<?php
/** Generates info, itinerary, schedule and prices of a vacation tour**/
class andersondb extends DB
{
	protected $table1	=	"`testimonials`";
	protected $table2	=	"`currencies`";
	protected $table3	=	"`base_website_details`";
	protected $table4	=	"`website_details`";
	protected $table5	=	"`colors`";
	protected $table6	=	"`tours`";
	protected $table7	=	"`tourType`";
	protected $table8	=	"`highlights`";
	protected $table9	=	"`inclusions`";
	protected $table10	=	"`exclusions`";
	protected $table11	=	"`keyword_tags`";
	protected $table12	=	"`master_dates`";
	protected $table13	=	"`region`";
	protected $table14	=	"`destination`";
	protected $table15	=	"`place`";
	protected $table16	=	"`hotels`";
	protected $table17	=	"`itineraries`";
	protected $table18	=	"`day_description`";
	protected $table19	=	"`land_prices`";
	protected $table20	=	"`discount_price`";
	protected $table21	=	"`faq`";
	protected $table22	=	"`tourMonthsOfTravel`";
	protected $table23	=	"`disclaimer`";
	protected $table24	=	"`terms_conditions`";
	protected $table25	=	"`redirects`";
	protected $table26	=	"`staff`";
	protected $table27	=	"`faq_Per_Tour`";
	protected $table28	=	"`featured_activities`";
	protected $table29	=	"`tour_per_fa`";
	protected $table30	=	"`specials`";
	protected $table31	=	"`agents`";
	protected $table32 	=	"`user_activity`";
	protected $table33 	=	"`local_contacts`";
	protected $table34 	=	"`contact_location`";
	protected $table35 	=	"`staff_position`";
	protected $table36 	=	"`country`";
	protected $table37	=	"`flyers_materials`";
	protected $table38 	=	"`specials_type`";
	protected $table39 	=	"`agent_events`";
	protected $table41	=	"`specials`";
	protected $table42 	=	"`agent_video`";
	protected $table43 	=	"`gallery_image`";
	protected $table44	=	"`popular_trip`";
	protected $table45	=	"`featured_partner`";
	protected $table46 	=	"`province`";
	protected $table47	=	"`videos`";
	protected $table48	=	"`additionalInfo`";
	protected $table49	=	"`keywords_locations`";
	protected $table50	=	"`static_pages`";

	
	public function __construct()
	{
		parent::DB();
		$select	=	$from	=	$where	=	$order	=	$insert	=	$values	=	$limit	=	$groupby	=	array();
	}
	
	
	public function getCurrency($id=NULL) {
		$select[]	=	"*";
		$from[]		=	"$this->table2";
		if(isset($id)) {
			$where[]	=	"`CurrencyCode`='$id'";
		} else {
			$where[]	=	"1";
		}
		
		$where[]	=	"`Archive`='N'";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				$data['DepartureCountry']		=	$value['DepartureCountry'];
				$data['CurrencyCode']			=	$value['CurrencyCode'];
				$data['CurrencyName']			=	$value['CurrencyName'];
				$data['CurrencySymbol']			=	$value['CurrencySymbol'];
				$data['ExchangeRate']			=	$value['ExchangeRate'];
				$data['ExchangeRateArchive']	=	$value['ExchangeRateArchive'];
				$data['Archive']				=	$value['Archive'];
				$data['BookingOnlineAvailable']	=	$value['BookingOnlineAvailable'];
			}
			return $data;
		} else {
			return false;
		}
	}
	
	public function getWebsiteDetails($ip=NULL) {
		
		$outputData	=	array();
		
		$select[]	=	"*";
		$from[]		=	$this->table3;
		$where[]	=	"1";
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$order		=	(isset($order) && count($order)>0)?implode(', ',$order):'';
		$limit		=	(isset($limit) && count($limit)>0)?implode(', ',$limit):'';
		$groupby	=	(isset($groupby) && count($groupby)>0)?implode(', ',$groupby):'';
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$outputData['base']['WebsiteName']			=	$value['WebsiteName'];
				$outputData['base']['MetaDescription']		=	$value['MetaDescription'];
				$outputData['base']['PrimaryEmailContact']	=	$value['PrimaryEmailContact'];
				$outputData['base']['SalesEmailContact']	=	$value['SalesEmailContact'];
				$outputData['base']['Phone']				=	$value['Phone'];
			}
		}
		
		$from		=	$select	=	$where	=		array();
		
		$select[]	=	"T.`DepartureCountry`";
		$select[]	=	"C.`CurrencyCode`";
		$select[]	=	"T.`PhoneDown`";
		$select[]	=	"T.`PowerOutage`";
		$select[]	=	"T.`InternetDown`";
		$select[]	=	"T.`CustomMsg`";
		$select[]	=	"T.`PopupMsg`";
		$select[]	=	"T.`BannerMsgColor`";
		$select[]	=	"T.`PopupColor`";
		$select[]	=	"T.`PhoneDownActive`";
		$select[]	=	"T.`PowerOutageActive`";
		$select[]	=	"T.`InternetDownActive`";
		$select[]	=	"T.`CustomMsgActive`";
		$select[]	=	"T.`PopupActive`";
		$select[]	=	"CB.`ColorHex` as `BannerColorHex`";
		$select[]	=	"CP.`ColorHex` as `PopupColorHex`";
		$select[]	=	"CB.`FontColor` as `BannerFont`";
		$select[]	=	"CP.`FontColor` as `PopupFont`";
		
		$where[]	=	"C.`CurrencyCode`='$ip'";

		
		$from[]		=	"$this->table4 T INNER JOIN $this->table2 C USING (DepartureCountry) LEFT JOIN $this->table5 CB ON CB.`ColorID` = T.`BannerMsgColor` LEFT JOIN $this->table5 CP ON CP.`ColorID` = T.`PopUpColor`";
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$outputData['Country']['CurrencyCode']			=	$value['CurrencyCode'];
				$outputData['Country']['PhoneDown']				=	$value['PhoneDown'];
				$outputData['Country']['PowerOutage']			=	$value['PowerOutage'];
				$outputData['Country']['InternetDown']			=	$value['InternetDown'];
				$outputData['Country']['CustomMsg']				=	$value['CustomMsg'];
				$outputData['Country']['PopupMsg']				=	$value['PopupMsg'];
				$outputData['Country']['BannerColorHex']		=	$value['BannerColorHex'];
				$outputData['Country']['PopupColorHex']			=	$value['PopupColorHex'];
				$outputData['Country']['BannerFont']			=	$value['BannerFont'];
				$outputData['Country']['PopupFont']				=	$value['PopupFont'];
				$outputData['Country']['BannerMsgColor']		=	$value['BannerMsgColor'];
				$outputData['Country']['PopupColor']			=	$value['PopupColor'];
				$outputData['Country']['PhoneDownActive']		=	$value['PhoneDownActive'];
				$outputData['Country']['PowerOutageActive']		=	$value['PowerOutageActive'];
				$outputData['Country']['InternetDownActive']	=	$value['InternetDownActive'];
				$outputData['Country']['CustomMsgActive']		=	$value['CustomMsgActive'];
				$outputData['Country']['PopupActive']			=	$value['PopupActive'];
			}
		}
		return $outputData;
	}
	
	public function getTestimonials($id=NULL) {
		$select[]	=	"*";
		$from[]		=	"$this->table1";
		if(isset($id)) {
			$where[]	=	"`TourID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`TestimonialID` ASC";
		
		$where[]	=	"`Archive`='N'";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$order		=	implode(', ',$order);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					ORDER BY $order
					";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				$data[$value['TestimonialID']]['TourID']				=	$value['TourID'];
				$data[$value['TestimonialID']]['Archive']				=	$value['Archive'];
				$data[$value['TestimonialID']]['Name']					=	$value['Name'];
				$data[$value['TestimonialID']]['Content']				=	$value['Content'];
				$data[$value['TestimonialID']]['ClientCity']			=	$value['ClientCity'];
				$data[$value['TestimonialID']]['ClientCountry']			=	$value['ClientCountry'];
				$data[$value['TestimonialID']]['TourDate']				=	$value['TourDate'];
			}
			return $data;
		} else {
			return false;
		}
	}
	
	public function getFAQ($id=NULL) {
		$select[]	=	"*";
		$from[]		=	"$this->table21";
		if(isset($id)) {
			$where[]	=	"`FaqType`='$id'";
		} else {
			$where[]	=	"1";
		}
		$where[]		=	"Archive='N'";
		$order[]		=	"`FaqID` ASC";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$order		=	implode(', ',$order);
		$limit		=	implode(', ',$limit);
		$groupby	=	implode(', ',$groupby);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					$groupby
					ORDER BY $order
					$limit
					";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$data	=	array();
			if($id=='1') {
				foreach($this->result as $value) {
					$data[$value['FaqType']][$value['FaqSecondaryType']][$value['FaqOrder']]['FaqQuestion']				=	$value['FaqQuestion'];
					$data[$value['FaqType']][$value['FaqSecondaryType']][$value['FaqOrder']]['FaqContent']				=	$value['FaqContent'];
				}
			} else {
				foreach($this->result as $value) {
					$data[$value['FaqType']][$value['FaqSecondaryType']][$value['FaqOrder']]['FaqQuestion']				=	$value['FaqQuestion'];
					$data[$value['FaqType']][$value['FaqSecondaryType']][$value['FaqOrder']]['FaqContent']				=	$value['FaqContent'];
				}
			}
			return $data;
		} else {
			return false;
		}
	}
	
	
	
	public function getRegion($id=NULL, $extra=NULL) {
		$select[]	=	"*";
		$from[]		=	"$this->table13";
		if(isset($id)) {
			if(isset($extra) && $extra=='rPage') {
				$where[]	=	"`RegionFriendlyUrl`='$id'";
			} else {
				$where[]	=	"`RegionID`='$id'";
			}
		} else {
			$where[]	=	"1";
		}
		$where[]	=	"`Archive`='N'";
		
		$order[]		=	"`RegionID` ASC";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$order		=	(isset($order) && count($order)>0)?implode(', ',$order):'';
		$limit		=	(isset($limit) && count($limit)>0)?implode(', ',$limit):'';
		$groupby	=	(isset($groupby) && count($groupby)>0)?implode(', ',$groupby):'';
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					$groupby
					ORDER BY $order
					$limit
					";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				$data[$value['RegionID']]['RegionFriendlyUrl']		=	$value['RegionFriendlyUrl'];
				$data[$value['RegionID']]['RegionName']				=	$value['RegionName'];
				$data[$value['RegionID']]['RegionSecondaryName']	=	$value['RegionSecondaryName'];
				$data[$value['RegionID']]['RegionDescription']		=	$value['RegionDescription'];
				$data[$value['RegionID']]['RegionShortDescription']	=	$value['RegionShortDescription'];
				$data[$value['RegionID']]['RegionMetaDescription']	=	$value['RegionMetaDescription'];
				$data[$value['RegionID']]['RegionMetaTitle']		=	$value['RegionMetaTitle'];
				$data[$value['RegionID']]['RegionBannerImgAlt']		=	$value['RegionBannerImgAlt'];
				$data[$value['RegionID']]['Archive']				=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	
	
	
	public function getDestination($id=NULL, $extra=NULL) {
		$select[]	=	"*";
		$from[]		=	"$this->table14 D LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)";
		if(isset($id)) {
			$where[]	=	"D.`DestinationFriendlyUrl`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"D.`DestinationID` ASC";
		
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$order		=	(isset($order) && count($order)>0)?implode(', ',$order):'';
		$limit		=	(isset($limit) && count($limit)>0)?implode(', ',$limit):'';
		$groupby	=	(isset($groupby) && count($groupby)>0)?implode(', ',$groupby):'';
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					$groupby
					ORDER BY $order
					$limit
					";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				$data[$value['DestinationID']]['DestinationFriendlyUrl']		=	$value['DestinationFriendlyUrl'];
				$data[$value['DestinationID']]['DestinationName']				=	$value['DestinationName'];
				$data[$value['DestinationID']]['DestinationSecondaryName']		=	$value['DestinationSecondaryName'];
				$data[$value['DestinationID']]['DestinationDescription']		=	$value['DestinationDescription'];
				$data[$value['DestinationID']]['DestinationShortDescription']	=	$value['DestinationShortDescription'];
				$data[$value['DestinationID']]['DestinationMetaDescription']	=	$value['DestinationMetaDescription'];
				$data[$value['DestinationID']]['DestinationMetaTitle']			=	$value['DestinationMetaTitle'];
				$data[$value['DestinationID']]['DestinationBannerImgAlt']		=	$value['DestinationBannerImgAlt'];
				$data[$value['DestinationID']]['RegionIDs']						=	explode(',',$value['RegionIDs']);
				
				if(isset($value['RegionID'])) {
					$data[$value['DestinationID']]['Regions'][$value['RegionID']]['RegionFriendlyUrl']			=	$value['RegionFriendlyUrl'];
					$data[$value['DestinationID']]['Regions'][$value['RegionID']]['RegionName']					=	$value['RegionName'];
				}

				$data[$value['DestinationID']]['Archive']						=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	
	
	public function getTour($data=NULL, $currency=NULL) {
		$select[]	=	"*";
		
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT `PlaceName` FROM $this->table15 WHERE `PlaceID`=T.`StartLoc`) as `StartLocation`";
		$select[]	=	"(SELECT `PlaceName` FROM $this->table15 WHERE `PlaceID`=T.`EndLoc`) as `EndLocation`";
		$select[]	=	"(SELECT `TourTypeName` FROM $this->table7 WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`";
		$from[]		=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)
							LEFT JOIN $this->table16 HT USING (HotelID)
							 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)
		 ";
		$id=$data;
		
		$where[]	=	"T.`TourFriendlyUrl`='$id'";
		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		$where[]	=	"(HT.`Archive`='N' OR HT.`Archive` IS NULL)";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		
		$select	=	$from	=	$where	=	array();
		$select[]	=	"*";
		$from[]		=	"$this->table6 T
							LEFT JOIN $this->table9 I USING (TourID)
							LEFT JOIN $this->table10 E USING (TourID)
							LEFT JOIN $this->table8 H USING (TourID)
							LEFT JOIN $this->table27 FA USING (TourID)
		 ";
		$where[]	=	"T.`TourFriendlyUrl`='$id'";
		$where[]	=	"T.`Archive`='N'";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result2 = parent::run($sql);
		
		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				$data['TourID']							=	$value['TourID'];
				$data['TourFriendlyUrl']				=	$value['TourFriendlyUrl'];
				$data['TourName']						=	stripslashes($value['TourName']);
				$data['TourDescription']				=	stripslashes($value['TourDescription']);
				$data['TourMetaDescription']			=	stripslashes($value['TourMetaDescription']);
				$data['SeoH1Title']						=	stripslashes($value['SeoH1Title']);
				$data['TourTypeID']						=	$value['TourTypeID'];
				$data['TourTypeName']					=	stripslashes($value['TourTypeName']);
				$data['Duration']						=	$value['Duration'];
				$data['Deposit']						=	$value['Deposit'];
				$data['GoogleMap']						=	$value['GoogleMap'];
				$data['PricingFootnote']				=	stripslashes($value['PricingFootnote']);
				$data['DepositFootnote']				=	stripslashes($value['DepositFootnote']);
				$data['BookingOnlineAvailable']			=	$value['BookingOnlineAvailable'];
				$data['Months']							=	$value['Months'];
				$data['StartLoc']						=	$value['StartLocation'];
				$data['EndLoc']							=	$value['EndLocation'];
				$data['KeywordTags']					=	explode(',',$value['KeywordTags']);
				$data['TourBannerImgAlt']				=	$value['TourBannerImgAlt'];
				$data['TourMetaTitle']					=	$value['TourMetaTitle'];
				
				if(isset($value['DestinationID'])) {
					$data['Destinations'][$value['DestinationID']]['DestinationFriendlyUrl']	=	$value['DestinationFriendlyUrl'];
					$data['Destinations'][$value['DestinationID']]['DestinationName']			=	stripslashes($value['DestinationName']);
				}
				
				if(isset($value['RegionID'])) {
					$data['Regions'][$value['RegionID']]['RegionFriendlyUrl']		=	$value['RegionFriendlyUrl'];
					$data['Regions'][$value['RegionID']]['RegionName']				=	stripslashes($value['RegionName']);
				}
				
				if(isset($value['PlaceID'])) {
					$data['Places'][$value['PlaceID']]['PlaceFriendlyUrl']			=	$value['PlaceFriendlyUrl'];
					$data['Places'][$value['PlaceID']]['PlaceName']					=	stripslashes($value['PlaceName']);
				}
				
				if(isset($value['HotelID'])) {
					$data['Hotels'][$value['HotelID']]['HotelFriendlyUrl']			=	$value['HotelFriendlyUrl'];
					$data['Hotels'][$value['HotelID']]['HotelName']					=	stripslashes($value['HotelName']);
					$data['Hotels'][$value['HotelID']]['HotelDescription']			=	stripslashes($value['HotelDescription']);
					$data['Hotels'][$value['HotelID']]['HotelLink']					=	$value['HotelLink'];
					$data['Hotels'][$value['HotelID']]['HotelRating']				=	$value['HotelRating'];
				}
				
				$data['Itinerary'][$value['Day']]['Breakfast']						=	$value['Breakfast'];
				$data['Itinerary'][$value['Day']]['Lunch']							=	$value['Lunch'];
				$data['Itinerary'][$value['Day']]['Dinner']							=	$value['Dinner'];
				$data['Itinerary'][$value['Day']]['DayHeader']						=	$value['DayHeader'];
				$data['Itinerary'][$value['Day']]['DayDescription']					=	stripslashes($value['DayDescription']);
				$data['Itinerary'][$value['Day']]['PlaceName']						=	stripslashes($value['PlaceName']);
			}
			foreach($this->result2 as $value) {
				if(isset($value['InclusionsID'])) {
					$data['Inclusions'][$value['InclusionsID']]						=	stripslashes($value['InclusionsDescription']);
				}
				if(isset($value['ExclusionsID'])) {
					$data['Exclusions'][$value['ExclusionsID']]						=	stripslashes($value['ExclusionsDescription']);
				}
				if(isset($value['HighlightsID'])) {
					$data['Highlights'][$value['HighlightsID']]						=	stripslashes($value['HighlightsDescription']);
				}
				if(isset($value['FaqsID'])) {
					$data['Faqs'][$value['FaqsID']]['FaqQuestion']					=	stripslashes($value['FaqsQuestion']);
					$data['Faqs'][$value['FaqsID']]['FaqContent']					=	stripslashes($value['FaqsContent']);
				}
			}
			
			if(count($data['Hotels'])==0 && $data['TourTypeID']=="3") {
				
			}
			
			return $data;
		} else {
			return false;
		}
		
		
		return;
	}
	
	public function getDatePrices($tourID, $departureCountry, $priceType=NULL) {
		
		$depart='';
		if(!isset($priceType)) {
			$priceType	=	'1';
		}
		if($priceType==1) {
			$depart='AND M.`Depart`>NOW()';
		}
		

		
		$datepricesArray	=	array();
		if(isset($limit)) { $limit	=	"LIMIT $limit"; } else { $limit=''; }
		$sql	=	"SELECT * from $this->table12 M INNER JOIN $this->table19 L USING (DepID) INNER JOIN $this->table2 C USING (DepartureCountry) WHERE M.`TourID`='$tourID' $depart AND L.`DepartureCountry`='$departureCountry' AND M.`PriceType`='".$priceType."' ORDER by M.`DepID` ASC $limit";
		$results	=	parent::run($sql);
		
		if(empty(min(array_column($results,'LandCost')))) {
			if($departureCountry!=DEFAULT_CURRENCY) $departureCountry=DEFAULT_CURRENCY; else $departureCountry=ALT_CURRENCY;
			$sql	=	"SELECT * from $this->table12 M INNER JOIN $this->table19 L USING (DepID) INNER JOIN $this->table2 C USING (DepartureCountry) WHERE M.`TourID`='$tourID' $depart AND L.`DepartureCountry`='$departureCountry' AND M.`PriceType`='".$priceType."' ORDER by M.`DepID` ASC $limit";
			$results	=	parent::run($sql);
		}
		
		if($priceType=='1') {
			if(count($results)>0) {
				foreach($results as $rvalue) {
					$queryq	=	"SELECT `Discount` from $this->table20 WHERE `DepID`='".$rvalue['DepID']."' AND `DepartureCountry`='".$rvalue['DepartureCountry']."'";
					$resultsq	=	parent::run($queryq);
					if(count($resultsq)>0) {
						$datepricesArray[$rvalue['Depart']][$rvalue['DepartureCountry']]['Discount']	=	$resultsq[0]['Discount'];
					}
					$datepricesArray[$rvalue['Depart']][$rvalue['DepartureCountry']]['DepartureCountry']=	$rvalue['DepartureCountry'];
					$datepricesArray[$rvalue['Depart']][$rvalue['DepartureCountry']]['CurrencyCode']	=	$rvalue['CurrencyCode'];
					$datepricesArray[$rvalue['Depart']][$rvalue['DepartureCountry']]['CurrencyName']	=	$rvalue['CurrencyName'];
					$datepricesArray[$rvalue['Depart']][$rvalue['DepartureCountry']]['CurrencySymbol']	=	$rvalue['CurrencySymbol'];
					$datepricesArray[$rvalue['Depart']][$rvalue['DepartureCountry']]['LandCost']		=	$rvalue['LandCost'];
					$datepricesArray[$rvalue['Depart']][$rvalue['DepartureCountry']]['SingleSup']		=	$rvalue['SingleSup'];
					$datepricesArray[$rvalue['Depart']]['Guaranteed']									=	$rvalue['Guaranteed'];
				}
			}
		}
		if($priceType=='2') {
			if(count($results)>0) {
				foreach($results as $rvalue) {
					$queryq	=	"SELECT `Discount` from $this->table20 WHERE `DepID`='".$rvalue['DepID']."' AND `DepartureCountry`='".$rvalue['DepartureCountry']."'";
					$resultsq	=	parent::run($queryq);
					if(count($resultsq)>0) {
						$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['Discount']	=	$resultsq[0]['Discount'];
					}
					$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['DepartureCountry']	=	$rvalue['DepartureCountry'];
					$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['CurrencyCode']		=	$rvalue['CurrencyCode'];
					$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['CurrencyName']		=	$rvalue['CurrencyName'];
					$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['CurrencySymbol']	=	$rvalue['CurrencySymbol'];
					$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['LandCost']			=	$rvalue['LandCost'];
				}
			}
		}
		
		
		return $datepricesArray;
	}
	
	public function similarTours($data=NULL, $departureCountryOrigin, $tourTypeID, $notTour=NULL) {

		$select[]	=	"T.`TourID`";
		$select[]	=	"T.`TourName`";
		$select[]	=	"T.`TourFriendlyUrl`";
		$select[]	=	"T.`TourTypeID`";
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		$select[]	=	"(SELECT `TourTypeName` FROM $this->table7 WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`";
		
		/* LEFT JOIN $this->table8 H USING (TourID) */
		
		$from[]		=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)
	
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)
		 ";
		
		if($tourTypeID==2 || $tourTypeID==1) {
			$where[]	=	"(T.`TourTypeID`='1' OR T.`TourTypeID`='2')";
		} else {
			$where[]	=	"T.`TourTypeID`='3'";
		}
		
		if(isset($notTour) && !empty($notTour)) {
			$where[]	=	"(T.`TourID`!='$notTour')";
		}
		
		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		
		
		/* searchEngine */
		
		if(isset($data) && count($data)>0) {
			$searchWhere	=	array();
			foreach($data as $dvalue) {
				$searchWhere[]	=	"D.`DestinationName` = '".$dvalue['DestinationName']."'";
			}
			$where[]	=	'('.implode(' || ',$searchWhere).')';
		}
		
		$groupby[]	=	"T.`TourID`";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					GROUP BY $groupby
					ORDER BY T.`Duration` DESC
					";
		
		$this->result = parent::run($sql);
		$tourSearch	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				
				$priceType		=	($rvalue['TourTypeID']==3)?2:1;
				
				$datePrices	=	$this->getDatePrices($rvalue['TourID'], $departureCountryOrigin, $priceType);
				$startingFrom	=	array();
				$currencyCode	=	'';
				foreach($datePrices as $dvalue) {
					$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
					$departureCountry	=	min(array_column($dvalue,'DepartureCountry'));
					$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
					$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
					$currencyName		=	min(array_column($dvalue,'CurrencyName'));
				}
				$startingFrom	=	number_format(min($startingFrom));
				
				
				if($startingFrom==0 && $priceType==1) {
					continue;	
				}
				$tourSearch[$rvalue['TourID']]['TourName']			=	$rvalue['TourName'];
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
				
				
				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
			}
		}
		return $tourSearch;
	}
	
	public function searchTours($data=NULL, $departureCountryOrigin, $landingPage=NULL) {
		$select[]	=	"T.`TourID`";
		$select[]	=	"T.`TourName`";
		$select[]	=	"T.`TourFriendlyUrl`";
		$select[]	=	"T.`TourTypeID`";
		if(((isset($data['tripStyle']) && !empty($data['tripStyle'])))) {
			$select[]	=	"TT.`TourTypeName`";
		} else {
			$select[]	=	"(SELECT `TourTypeName` FROM $this->table7 WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`";
		}
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		/* LEFT JOIN $this->table8 H USING (TourID) */
		
		$TourTypeInclude	=	((isset($data['tripStyle']) && !empty($data['tripStyle'])))?"INNER JOIN $this->table7 TT USING (TourTypeID)":'';
		$keywordInclude		=	((isset($data['waysToTravel']) && !empty($data['waysToTravel'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)":'';
		$monthInclude		=	((isset($data['availability']) && !empty($data['availability'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table22 MT ON FIND_IN_SET(MT.`MonthID`,T.`MonthsOfTravel`)":'';
		
		$from[]		=	"$this->table6 T
							$TourTypeInclude
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)

							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)		
							$keywordInclude
							$monthInclude
		";

		

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		
		$search = explode(",","ç,æ,œ,á,é,í,ó,ú,à,è,ì,ò,ù,ä,ë,ï,ö,ü,ÿ,â,ê,î,ô,û,å,ø,Ø,Å,Á,À,Â,Ä,È,É,Ê,Ë,Í,Î,Ï,Ì,Ò,Ó,Ô,Ö,Ú,Ù,Û,Ü,Ÿ,Ç,Æ,Œ");
		$replace = explode(",","c,ae,oe,a,e,i,o,u,a,e,i,o,u,a,e,i,o,u,y,a,e,i,o,u,a,o,O,A,A,A,A,A,E,E,E,E,I,I,I,I,O,O,O,O,U,U,U,U,Y,C,AE,OE");

		$data['search']	=	str_replace($search, $replace, mb_strtolower($data['search']));
		
		/* searchEngine */
		if(isset($data['destination']) && !empty($data['destination'])) {
			$where[]	=	"D.`DestinationName`='".$data['destination']."'";
		}
		if(isset($data['region']) && !empty($data['region'])) {
			$where[]	=	"R.`RegionName`='".$data['region']."'";
		}
		if(isset($data['waysToTravel']) && !empty($data['waysToTravel'])) {
			$where[]	=	"K.`KeywordName`='".$data['waysToTravel']."'";
		}
		if(isset($data['availability']) && !empty($data['availability'])) {
			$where[]	=	"MT.`MonthLongName`='".$data['availability']."'";
		}
		if(isset($data['tripStyle']) && !empty($data['tripStyle'])) {
			$where[]	=	"TT.`TourTypeName`='".$data['tripStyle']."'";
		}
		if(isset($data['search']) && !empty($data['search'])) {
			$where[]	=	"(
							(lower(MT.`Month`) LIKE '%".$data['search']."%') OR
							(lower(MT.`MonthLongName`) LIKE '%".$data['search']."%') OR 
							(REPLACE(lower(K.`KeywordName`),'ã©','e') LIKE '%".$data['search']."%') OR 
							(REPLACE(lower(P.`PlaceName`),'ã©','e') LIKE '%".$data['search']."%') OR 
							(REPLACE(lower(D.`DestinationName`),'ã©','e') LIKE '%".$data['search']."%') OR 
							(REPLACE(lower(R.`RegionName`),'ã©','e') LIKE '%".$data['search']."%') OR 
							(REPLACE(lower(R.`RegionName`),'ã©','e') LIKE '%".$data['search']."%') OR 
							(REPLACE(lower(DD.`DayDescription`),'ã©','e') LIKE '%".$data['search']."%') OR 
							(REPLACE(lower(DD.`DayHeader`),'ã©','e') LIKE '%".$data['search']."%') OR 
							(REPLACE(lower(T.`TourName`),'ã©','e') LIKE '%".$data['search']."%') OR 
							(lower(T.`TourID`) LIKE '%".$data['search']."%')
							)";
		}
		
		/* (DD.`DayDescription` LIKE '%".$data['search']."%') OR 
							(DD.`DayHeader` LIKE '%".$data['search']."%') OR  */

		if(isset($data['place']) && !empty($data['place'])){
			$where[]	=	"P.`PlaceName` = '".$data['place']."'";
		}

		$groupby[]	=	"T.`TourID`";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		$orderby    =   (isset($landingPage) && $landingPage !== NULL)? "T.`Duration` DESC" : "T.`Duration` ASC";
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					GROUP BY $groupby
					ORDER BY $orderby
					";

		if(isset($_GET['searchadmin'])) echo $sql;
		if(isset($data['search']) && !empty($data['search'])) {
			parent::run("SET NAMES utf8");
		}
		$this->result = parent::run($sql);
		if(isset($_GET['searchadmin'])) print_r($this->result);
		$tourSearch	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				
				$priceType		=	($rvalue['TourTypeID']==3)?2:1;
				
				$datePrices	=	$this->getDatePrices($rvalue['TourID'], $departureCountryOrigin, $priceType);
				$startingFrom	=	array();
				$priceDiscount  =   array();
				$currencyCode	=	'';
				foreach($datePrices as $dvalue) {
					$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
					$priceDiscount[]	=	min(array_column($dvalue,'Discount'));
					$departureCountry	=	min(array_column($dvalue,'DepartureCountry'));
					$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
					$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
					$currencyName		=	min(array_column($dvalue,'CurrencyName'));
					
				}
				$discountedStartingFrom = array();
				for($idx=0; $idx < count($priceDiscount); $idx++){
					$discountedStartingFrom[] =	$startingFrom[$idx] - $priceDiscount[$idx];
				}
			
				$startingFrom	=	number_format(min($startingFrom));
				$discountedStartingFrom  = number_format(min($discountedStartingFrom));
	

				/*if($startingFrom==0 && $priceType==1) {
					continue;	
				} */
				$tourSearch[$rvalue['TourID']]['TourName']			=	isset($data['search']) && !empty($data['search'])?mb_convert_encoding ($rvalue['TourName'],'ISO-8859-1', 'UTF-8'):$rvalue['TourName'];
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	isset($data['search']) && !empty($data['search'])?mb_convert_encoding ($rvalue['Places'],'ISO-8859-1', 'UTF-8'):$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
				
				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
				$tourSearch[$rvalue['TourID']]['discountPrice']		=	$discountedStartingFrom;

			}
		}
		return $tourSearch;
	}
	
	
	public function getHotelandConnections($hotelFriendlyUrl) {
		$select[]	=	"*";
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		$from[]		=	"$this->table16 H
							INNER JOIN $this->table18 DD USING (HotelID)
							INNER JOIN $this->table17 IT USING (DayCode)
							INNER JOIN $this->table6 T USING (TourID)
							INNER JOIN $this->table7 TT USING (TourTypeID)
							
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)
						";

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"H.`Archive`='N'";
		$where[]	=	"H.`HotelFriendlyUrl` ='".$hotelFriendlyUrl."'";
		
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
	
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		
		if(isset($_GET['sqltest'])) echo $sql;

		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				
				$hotelInfo	=	array();
				
				$hotelInfo['HotelID']				=	$rvalue['HotelID'];
				$hotelInfo['HotelFriendlyUrl']		=	$rvalue['HotelFriendlyUrl'];
				$hotelInfo['HotelName']				=	$rvalue['HotelName'];
				$hotelInfo['HotelLink']				=	$rvalue['HotelLink'];
				$hotelInfo['HotelDescription']		=	$rvalue['HotelDescription'];
				$hotelInfo['HotelMetaDescription']	=	$rvalue['HotelMetaDescription'];
				$hotelInfo['HotelRating']			=	$rvalue['HotelRating'];
				
				
				if(isset($rvalue['DestinationID'])) {
					$hotelInfo['Destinations'][$rvalue['DestinationID']]['DestinationFriendlyUrl']	=	$rvalue['DestinationFriendlyUrl'];
					$hotelInfo['Destinations'][$rvalue['DestinationID']]['DestinationName']			=	stripslashes($rvalue['DestinationName']);
				}
				
				if(isset($rvalue['RegionID'])) {
					$hotelInfo['Regions'][$rvalue['RegionID']]['RegionFriendlyUrl']		=	$rvalue['RegionFriendlyUrl'];
					$hotelInfo['Regions'][$rvalue['RegionID']]['RegionName']				=	stripslashes($rvalue['RegionName']);
				}
				
				
				$datePrices	=	$this->getDatePrices($rvalue['TourID'], $departureCountryOrigin, $priceType);
				$startingFrom	=	array();
				$currencyCode	=	'';
				foreach($datePrices as $dvalue) {
					$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
					$departureCountry	=	min(array_column($dvalue,'DepartureCountry'));
					$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
					$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
					$currencyName		=	min(array_column($dvalue,'CurrencyName'));
				}
				$startingFrom	=	number_format(min($startingFrom));
				
				
				if($startingFrom==0 && $priceType==1) {
					continue;	
				}
				$tourSearch[$rvalue['TourID']]['TourName']			=	$rvalue['TourName'];
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
				
				
				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
			}
		}
		$output['hotel']	=	$hotelInfo;
		$output['tours']	=	$tourSearch;
		return $output;
	}
	
	
	// Show destinations regions that actually has active Tours
	public function getDestinationRegionAvailable($showKeyword=NULL,$showMonth=NULL) {
		
		if($showKeyword==NULL) $showKeyword=false;
		if($showMonth==NULL) $showMonth=false; 
		
		$select[]	=	"R.`RegionName`";
		$select[]	=	"R.`RegionID`";
		$select[]	=	"R.`RegionFriendlyUrl`";
		$select[]	=	"D.`DestinationName`";
		$select[]	=	"D.`DestinationID`";
		$select[]	=	"D.`DestinationOrder`";
		$select[]	=	"D.`DestinationFriendlyUrl`";
		
		if($showKeyword) {
			$select[]	=	"K.`KeywordID`";
			$select[]	=	"K.`KeywordOrder`";
			$select[]	=	"K.`KeywordName`";
			$select[]	=	"K.`KeywordFriendlyUrl`";
		}
		if($showMonth) {
			$select[]	=	"MT.`Month`";
			$select[]	=	"MT.`MonthID`";
			$select[]	=	"MT.`MonthLongName`";
		}
		
		$showKeywordJoin	=	($showKeyword)?"LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)":'';
		$showMonthJoin		=	($showMonth)?"LEFT JOIN $this->table22 MT ON FIND_IN_SET(MT.`MonthID`,T.`MonthsOfTravel`)":'';
		
		//INNER JOIN (SELECT P.`DestinationID` as `DestinationID`, IT.`TourID` as `TourID` FROM $this->table17 IT INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID` WHERE `TourID`=IT.`TourID` AND (P.`Archive`='N' OR P.`Archive` IS NULL)) as PC ON PC.`TourID`=T.`TourID`
		
		/*
		INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)				 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
		*/
		
		$from[]		=	"$this->table6 T
							
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)				 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)				
							$showKeywordJoin
							$showMonthJoin
		 ";

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"D.`Hidden`='N'";
		$where[]	=	"R.`Hidden`='N'";
		$where[]	=	"(D.`Archive`='N')";
		$where[]	=	"(R.`Archive`='N')";
		$where[]	=	"(P.`Archive`='N')";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		$dRSearch	=	array();
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				if(!empty($rvalue['RegionID'])) {
					$dRSearch['Regions'][$rvalue['RegionID']]['RegionName']							=	$rvalue['RegionName'];
					$dRSearch['Regions'][$rvalue['RegionID']]['Hidden']								=	$rvalue['Hidden'];
					$dRSearch['Regions'][$rvalue['RegionID']]['RegionFriendlyUrl']					=	$rvalue['RegionFriendlyUrl'];
				}
				if(!empty($rvalue['DestinationID'])) {
					$dRSearch['Destinations'][$rvalue['DestinationOrder']]['DestinationName']			=	$rvalue['DestinationName'];
					$dRSearch['Destinations'][$rvalue['DestinationOrder']]['DestinationID']				=	$rvalue['DestinationID'];
					$dRSearch['Destinations'][$rvalue['DestinationOrder']]['Hidden']					=	$rvalue['Hidden'];
					$dRSearch['Destinations'][$rvalue['DestinationOrder']]['DestinationFriendlyUrl']	=	$rvalue['DestinationFriendlyUrl'];
				}
				if($showKeyword) {
					if(!empty($rvalue['KeywordID'])) {
						$dRSearch['Keywords'][$rvalue['KeywordOrder']]['KeywordName']						=	$rvalue['KeywordName'];
						$dRSearch['Keywords'][$rvalue['KeywordOrder']]['KeywordFriendlyUrl']				=	$rvalue['KeywordFriendlyUrl'];
					}
				}
				if($showMonth) {
					if(!empty($rvalue['MonthID'])) {
						$dRSearch['Months'][$rvalue['MonthID']]['Month']								=	$rvalue['Month'];
						$dRSearch['Months'][$rvalue['MonthID']]['MonthLongName']						=	$rvalue['MonthLongName'];
					}
				}
			}
		}
		return $dRSearch;
	}
	
	
	
	public function tourReservationData($data=NULL, $departureCountry) {
		$tourFriendlyUrl	=	$data['TourFriendlyUrl'];
		$schedule			=	date('Y-m-d',strtotime($data['schedule']));
		
		$select[]	=	"T.`TourName`";
		$select[]	=	"T.`TourID`";
		$select[]	=	"T.`TourTypeID`";
		$select[]	=	"T.`Duration`";
		$select[]	=	"T.`Deposit`";
		$select[]	=	"MD.`DepID`";
		$select[]	=	"(SELECT `PlaceName` FROM $this->table15 WHERE `PlaceID`=T.`StartLoc`) as `StartLocation`";
		$select[]	=	"(SELECT `PlaceName` FROM $this->table15 WHERE `PlaceID`=T.`EndLoc`) as `EndLocation`";
		
		$from[]		=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)
							INNER JOIN $this->table12 MD USING (TourID)
							
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)
		 ";
			
		if(isset($tourFriendlyUrl)) {
			$where[]	=	"T.`TourFriendlyUrl`='$tourFriendlyUrl'";
		} else {
			$where[]	=	"1";
		}
		if(isset($schedule)) {
			$where[]	=	"MD.`Depart`='$schedule'";
		} else {
			$where[]	=	"1";
		}

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";		
		$this->result = parent::run($sql);
		$output	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$output['TourName']				=	$rvalue['TourName'];
				$output['TourID']	=	$tourID	=	$rvalue['TourID'];
				$output['Deposit']				=	(!empty($rvalue['Deposit']) || $rvalue['Deposit']!=0)?$rvalue['Deposit']:DEPOSIT;
				$output['StartDate']			=	date('D, d M Y', strtotime($data['schedule']));
				$output['EndDate']				=	date('D, d M Y', strtotime($output['StartDate']. ' + '.($rvalue['Duration']-1).' days'));
				$output['TourTypeID']			=	$rvalue['TourTypeID'];
				$output['StartLoc']				=	$rvalue['StartLocation'];
				$output['EndLoc']				=	$rvalue['EndLocation'];
			}
		}
		
		$priceType		=	($output['TourTypeID']==3)?2:1;
				
		$datepricesArray	=	array();
		if(isset($limit)) { $limit	=	"LIMIT $limit"; } else { $limit=''; }
		$sql	=	"SELECT * from $this->table12 M INNER JOIN $this->table19 L USING (DepID) INNER JOIN $this->table2 C USING (DepartureCountry) WHERE M.`Depart`='$schedule' AND  M.`TourID`='$tourID' $depart AND L.`DepartureCountry`='$departureCountry' AND M.`PriceType`='".$priceType."' ORDER by M.`DepID` ASC $limit";
		$results	=	parent::run($sql);
		
		if(empty(min(array_column($results,'LandCost')))) {
			if($departureCountry!=DEFAULT_CURRENCY) $departureCountry=DEFAULT_CURRENCY; else $departureCountry=ALT_CURRENCY;
			$sql	=	"SELECT * from $this->table12 M INNER JOIN $this->table19 L USING (DepID) INNER JOIN $this->table2 C USING (DepartureCountry) WHERE M.`Depart`='$schedule' AND M.`TourID`='$tourID' AND L.`DepartureCountry`='$departureCountry' AND M.`PriceType`='".$priceType."' ORDER by M.`DepID` ASC $limit";
			$results	=	parent::run($sql);
		}
		if(!empty(min(array_column($results,'LandCost')))) {
			$results	=	$results[0];
			$output['LandCost']			=	$results['LandCost'];
			$output['SingleSup']		=	$results['SingleSup'];
			$output['CurrencyName']		=	$results['CurrencyName'];
			$output['CurrencySymbol']	=	$results['CurrencySymbol'];
			$output['CurrencyCode']		=	$results['CurrencyCode'];
		}
		return $output;
	}
	
	
	public function getDandKBasedOnRegion($id=NULL) {
		$select[]	=	"D.`DestinationName`";
		$select[]	=	"D.`DestinationID`";
		$select[]	=	"D.`DestinationOrder`";
		$select[]	=	"D.`DestinationFriendlyUrl`";
		$select[]	=	"D.`DestinationShortDescription`";
		$select[]	=	"K.`KeywordID`";
		$select[]	=	"K.`KeywordName`";
		$select[]	=	"K.`KeywordFriendlyUrl`";
		$select[]	=	"K.`KeywordOrder`";
		
		$from[]		=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)				 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)				
							LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)
		 ";
			
		if(isset($id)) {
			$where[]	=	"R.`RegionID`='$id'";
		} else {
			$where[]	=	"1";
		}

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		$output	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$output['Destinations'][$rvalue['DestinationOrder']]['DestinationName']				=	$rvalue['DestinationName'];
				$output['Destinations'][$rvalue['DestinationOrder']]['DestinationID']				=	$rvalue['DestinationID'];
				$output['Destinations'][$rvalue['DestinationOrder']]['DestinationFriendlyUrl']		=	$rvalue['DestinationFriendlyUrl'];
				$output['Destinations'][$rvalue['DestinationOrder']]['DestinationShortDescription']	=	$rvalue['DestinationShortDescription'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordName']					=	$rvalue['KeywordName'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordID']					=	$rvalue['KeywordID'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordFriendlyUrl']			=	$rvalue['KeywordFriendlyUrl'];
			}
		}
		return $output;
	}
	
	public function getKBasedOnDestination($id=NULL) {
		$select[]	=	"K.`KeywordID`";
		$select[]	=	"K.`KeywordName`";
		$select[]	=	"K.`KeywordFriendlyUrl`";
		$select[]	=	"K.`KeywordOrder`";
		
		$from[]		=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)				 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)	
							LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)
		 ";
			
		if(isset($id)) {
			$where[]	=	"D.`DestinationID`='$id'";
		} else {
			$where[]	=	"1";
		}

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		$output	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordName']					=	$rvalue['KeywordName'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordID']					=	$rvalue['KeywordID'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordFriendlyUrl']			=	$rvalue['KeywordFriendlyUrl'];
			}
		}
		return $output;
	}
	
	
	
	public function getHotelBasedOnPlace($dArray=NULL) {
		
		$select[]	=	"H.`HotelID`";
		$select[]	=	"H.`HotelName`";
		$select[]	=	"H.`HotelFriendlyUrl`";
		$select[]	=	"H.`HotelLink`";
		$select[]	=	"H.`HotelDescription`";
		$select[]	=	"H.`HotelRating`";
		
		$from[]		=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)				 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)
							LEFT JOIN $this->table16 H USING (PlaceID)
		 ";
		
		 
		if(isset($dArray) && count($dArray)>0) {
			foreach($dArray as $dvalue) {
				$dWhere[]	=	"P.`PlaceFriendlyUrl`='$dvalue'";
			}
			$where[]		=	'('.implode(' OR ',$dWhere).')';
		} else {
			$where[]	=	"1";
		}

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"H.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		$hotelInfo	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$hotelInfo[$rvalue['HotelID']]['HotelID']				=	$rvalue['HotelID'];
				$hotelInfo[$rvalue['HotelID']]['HotelFriendlyUrl']		=	$rvalue['HotelFriendlyUrl'];
				$hotelInfo[$rvalue['HotelID']]['HotelName']				=	$rvalue['HotelName'];
				$hotelInfo[$rvalue['HotelID']]['HotelLink']				=	$rvalue['HotelLink'];
				$hotelInfo[$rvalue['HotelID']]['HotelDescription']		=	$rvalue['HotelDescription'];
				$hotelInfo[$rvalue['HotelID']]['HotelMetaDescription']	=	$rvalue['HotelMetaDescription'];
				$hotelInfo[$rvalue['HotelID']]['HotelRating']			=	$rvalue['HotelRating'];
			}
		}
		return $hotelInfo;
	}
	
	
	
	public function getRedirect() {
		$sql	=	"SELECT * FROM $this->table25 WHERE `Archive`='N'";
		$this->result = parent::run($sql);
		$redirectList	=	array();
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$redirectList[$rvalue['OldWebsite']]	=	$rvalue['NewWebsite'];
			}
		}
		return $redirectList;
	}

	public function getCountry($params = NULL)
	{

		$where	=	(isset($params['CountryID']))?" WHERE `CountryID`='".$params['CountryID']."'":'';

		
		$query	= "
			SELECT * 
			FROM country
			$where
			ORDER BY CountryName1 ASC";
		$results = parent::run($query);
		if(count($results) > 0) {
			$data = array();
			foreach($results as $item){
				array_push($data, $item);
			}

			return $data;

		} else {
			return false;
		}
	}

	public function getStateList($CountryID) {
		$query	= "
			SELECT * 
			FROM 
				states
			WHERE
				CountryID = '$CountryID'
			ORDER BY
				StateID ASC
		";
		$results = parent::run($query);
		if(count($results) > 0) {
			$data = array();
			foreach($results as $item){
				array_push($data, $item);
			}

			return $data;

		} else {
			return false;
		}
	}

	public function getStaff($param = NULL){
		$query = "
			SELECT *
			FROM $this->table26 S
			INNER JOIN $this->table35 SP USING (TeamID)
			WHERE `Archive`='N'
			ORDER BY Team ASC
		";

		$results = parent::run($query);
		if(count($results) > 0) {
			$data = array();
			foreach($results as $item){
				array_push($data, $item);
			}

			return $data;

		} else {
			return false;
		}
	}

	public function getDisclaimer($param = NULL){
		$query = "SELECT * 
			FROM $this->table23 AS d
			ORDER BY DCOrder ASC
		";
		$results = parent::run($query);
		if(count($results) > 0) {
			$data = array();
			foreach($results as $item){
				array_push($data, $item);
			}

			return $data;

		} else {
			return false;
		}
	}

	public function getTermsandconditions($param = NULL){
		$query = "SELECT * 
			FROM $this->table24 AS t
			ORDER BY TCOrder ASC
		";

		$results = parent::run($query);
		if(count($results) > 0) {
			$data = array();
			foreach($results as $item){
				array_push($data, $item);
			}

			return $data;

		} else {
			return false;
		}
	}

	public function getDestinationByRegion($region = NULL){
		//GET REGION ID FIRST
		$where = "";
		if($region !== NULL) {
			$where = " WHERE FIND_IN_SET(".$region.", RegionIDs)";
		}
		$query = "SELECT RegionIDs, DestinationName FROM $this->table14".$where;

		$results = parent::run($query);
		if(count($results) > 0) {
			$data = array();
			foreach($results as $item){
				array_push($data, $item);
			}
			return $data;
		} else {
			return false;
		}
	}

	public function getAllRegions($param = NULL){
		$query = "SELECT RegionID, RegionName FROM $this->table13";
		$results = parent::run($query);
		if(count($results) > 0) {
			$data = array();
			foreach($results as $item){
				array_push($data, $item);
			}
			return $data;

		} else {
			return false;
		}
	}
	
	
	public function getLocalContacts($id) {
		
		$countryArray	=	array(1,2);
		if(!in_array($id, $countryArray)) {
			$id='1';
		}
		
		$select[]	=	"S.`StaffID` as 'StaffID'";
		$select[]	=	"S.`Name` as 'StaffName'";
		$select[]	=	"S.`Email` as 'Email'";
		$select[]	=	"S.`Phone` as 'Phone'";
		$select[]	=	"S.`ImageUrl` as 'ImageUrl'";
		$select[]	=	"S.`Email` as 'Email'";
		$select[]	=	"S.`Position` as 'Position'";
		$select[]	=	"S.`Skype` as 'Skype'";
		$select[]	=	"SP.`Team` as 'Team'";
		
		
		$from[]		=	"$this->table26 S		 
							LEFT JOIN $this->table34 LID USING (LocationID)
							LEFT JOIN $this->table35 SP USING (TeamID)
		 ";
			
		if(isset($id)) {
			$where[]	=	"LID.`LocationID`='$id'";
		} else {
			$where[]	=	"1";
		}

		$where[]	=	"S.`Archive`='N'";
		$where[]	=	"S.`IsLocalContact`='Y'";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		$output	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$output[$rvalue['StaffID']]['StaffName']		=	$rvalue['StaffName'];
				$output[$rvalue['StaffID']]['Email']			=	$rvalue['Email'];
				$output[$rvalue['StaffID']]['Phone']			=	$rvalue['Phone'];
				$output[$rvalue['StaffID']]['ImageUrl']			=	$rvalue['ImageUrl'];
				$output[$rvalue['StaffID']]['Email']			=	$rvalue['Email'];
				$output[$rvalue['StaffID']]['Position']			=	$rvalue['Position'];
				$output[$rvalue['StaffID']]['Skype']			=	$rvalue['Skype'];
				$output[$rvalue['StaffID']]['Team']				=	$rvalue['Team'];
			}
		}
		return $output;
	}
		
	
	public function AgentLogin($data) {
		$username	=	$data['username'];
		$password	=	$data['password'];
		
		$select[]	=	"`AgentID`";
		$select[]	=	"`AgentName`";
		
		$from[]		=	$this->table31;
		
		$where[]	=	"`Username`='$username'";
		$where[]	=	"`Password`='".substr(md5($password.$salt),0,30)."'";
		$where[]	=	"`Archive`='N'";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		
		$sqlLogin	=	"SELECT $select
						FROM $from
						WHERE $where
						";
		$this->result = parent::run($sqlLogin);
		
		if(count($this->result)>0) {
			$_SESSION['travelAgent']['Stat']	=	true;
			$_SESSION['travelAgent']['AgentName']		=	$this->result[0]['AgentName'];
			$_SESSION['travelAgent']['ID']		=	$this->result[0]['AgentID'];
			return true;
		} else {
			return false;
		}
	}
	
	public function AgentLogout() {
		
		unset($_SESSION['travelAgent']['ID']);
		unset($_SESSION['travelAgent']['AgentName']);
		unset($_SESSION['travelAgent']['Stat']);
		$_SESSION['travelAgent']	=	array();
		unset($_SESSION['travelAgent']);
		return true;
	}
	
	public function AgentSignup($data) {
		
		$sqlSearch	=	"Select * FROM $this->table31 WHERE (`Username`='".$data['Username']."' OR `Email`='".$data['Email']."')";
		$selectCount = parent::run($sqlSearch);
		
		unset($data['repassword']);
		unset($data['Newsletter']);
		
		if(count($selectCount)>0) {
			return false;
		} else {
			//$salt		=	"anderson1993";
			foreach($data as $dkey=>$dvalue) {
					
					$dvalue	=	trim(addslashes($dvalue));
					
					if($dkey=="Password") {
						if(empty(trim($dvalue)))
							continue;
						else
							$dvalue	=	substr(md5($dvalue.$salt),0,30);
					}
					
					if($dkey=="Username") {
						$insert[]	=	"`hash`";
						$values[]	=	"'".substr(md5($dvalue.$salt),0,30)."'";
					}
					
	
					$insert[]	=	"`$dkey`";
					if(empty(trim($dvalue))&& $dkey!="Password") {
						$values[]	=	"NULL";
					} else {
						$values[]	=	"'".trim(addslashes($dvalue))."'";
					}	
				}
				
				$insert[]	=	"`Archive`";
				$values[]	=	"'Y'";
				
				$insert		=	implode(', ',$insert);
				$values		=	implode(', ',$values);
				$sql		=	"INSERT INTO $this->table31 ($insert) VALUES ($values)";
				$this->result = parent::run($sql);
				if(!isset($id)) $id	=	parent::getLastInsertId();
				if(isset($id) && !empty($id))  { return true; } else { return false; };
		}
	}
	
	public function AgentRePassword($pass, $hash) {
		echo $pass;
		echo $hash;
		//$salt		=	"anderson1993";
		
		$newpassword	=	substr(md5($pass.$salt),0,30);
		$sqlSearch		=	"UPDATE `agents` SET `Password`='$newpassword'  WHERE `Hash`='".$hash."'";	
		return parent::run($sqlSearch);

	}
	
	
	
	
	public function getAgent($id) {
		$select[]	=	"*";
		$from[]		=	"$this->table31 A		 
							LEFT JOIN $this->table34 LID USING (CountryID)
							LEFT JOIN $this->table36 C USING (CountryID)
		 ";
			
		if(isset($id)) {
			$where[]	=	"A.`AgentID`='$id'";
		} else {
			$where[]	=	"1";
		}

		$where[]	=	"A.`Archive`='N'";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		$output	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$output[$rvalue['AgentID']]['AgentName']		=	$rvalue['AgentName'];
				$output[$rvalue['AgentID']]['Agency']			=	$rvalue['Agency'];
				$output[$rvalue['AgentID']]['Email']			=	$rvalue['Email'];
				$output[$rvalue['AgentID']]['Phone']			=	$rvalue['Phone'];
				$output[$rvalue['AgentID']]['LocationName']		=	$rvalue['LocationName'];
				$output[$rvalue['AgentID']]['CountryID']		=	$rvalue['CountryID'];
				$output[$rvalue['AgentID']]['City']				=	$rvalue['City'];
				$output[$rvalue['AgentID']]['CountryName1']		=	$rvalue['CountryName1'];
				$output[$rvalue['AgentID']]['LocationID']		=	$rvalue['LocationID'];
				$output[$rvalue['AgentID']]['Consortia']		=	$rvalue['Consortia'];
			}
		}
		return $output;
	}
	
	public function getFlyerList($param = NULL){
		$where = " WHERE `Archive`='n'";
		if($param !== NULL){
			$where .= "AND `RegionID` = '" . $param."'";
		}

		$query = "SELECT `MaterialTitle`, `ThumbnailUrl`, `PdfUrl`
			FROM $this->table37". $where . " ORDER BY `MaterialOrder` DESC";

		$this->result = parent::run($query);

		if(count($this->result) > 0){
			$resultData = array();
			foreach($this->result as $item){
				array_push($resultData, $item);
			}
			return $resultData;
		}
		return false;
	}

	public function getAgentEvents($param = NULL){
		$query = "SELECT AgentEventID, AgentEventName, ImageCredit 
			FROM $this->table39 
			WHERE Archive = 'N'";

		$this->result = parent::run($query);

		if(count($this->result) > 0){
			$resultData = array();
			foreach($this->result as $item){
				array_push($resultData, $item);
			}
			return $resultData;
		}
		return false;
	}

	public function getSpecials($param = NULL){
		$where = "";
		if($param !== NULL){
			$where = " AND s.SpecialsTypeID = " . $param;
		}

		$query = "SELECT s.SpecialsID, t.SpecialsTypeID, t.SpecialsTypeName, s.SpecialsName, s.SpecialsDescription, s.SpecialsSubTitle, s.SpecialsTC, s.SpecialsOUrl, s.SpecialsOUrlName
			FROM $this->table41 AS s
			INNER JOIN $this->table38 AS t
			ON s.SpecialsTypeID = t.SpecialsTypeID
			WHERE s.Archive = 'N' AND s.StartDate <= CURDATE() AND s.EndDate >= CURDATE() $where 
			ORDER BY t.SpecialsTypeID ASC";

		$this->result = parent::run($query);

		if(isset($_GET['sqltest'])) echo $query;
		$resultData = array();
		if(count($this->result) > 0){
			foreach($this->result as $item){
				array_push($resultData, $item);
			}
		}
		
		return $resultData;

	}

	public function getFeaturedActivity($param = NULL){
		$where = "";
		if($param !== NULL)	$where = " AND fa.FaFriendlyUrl = '" . $param . "'";

		$query = "SELECT fa.FaID, fa.PlaceID, fa.FaFriendlyUrl, fa.FaName, fa.FaDescription, fa.FaRating
					FROM $this->table28 AS fa
					WHERE fa.Archive = 'N' $where";

		$this->result = parent::run($query);
		if(count($this->result) > 0){
			$resultData = array();
			foreach($this->result as $item){
				array_push($resultData, $item);
			}
			return $resultData;
		}
		return false;
	}

	public function getFeaturedActivityTours($param){ // Get tours in featured activity page
		$select[]	=	"*";
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		$from[]		=	"$this->table29 AS TFA
						INNER JOIN $this->table6 AS T ON TFA.TourID = T.TourID
						INNER JOIN $this->table7 AS TT ON T.TourTypeID = TT.TourTypeID
						INNER JOIN $this->table28 AS FA ON FA.FaID = TFA.FaID
						
						LEFT JOIN $this->table15 P ON FA.`PlaceID` = P.`PlaceID`
						LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
						LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)";
		
		$where[]	=	"(T.`Archive`='N')";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		$where[]	= 	"TFA.FaID = $param";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ', $where);

		$query	=	"SELECT $select
						FROM $from
						WHERE $where ;";

		$this->result = parent::run($query);

		$tourSearch = array();
		if(count($this->result) > 0){	

			foreach($this->result as $rkey => $rvalue){

				$priceType		=	($rvalue['TourTypeID']==3)?2:1;
				$datePrices	=	$this->getDatePrices($rvalue['TourID'], $departureCountryOrigin, $priceType);
				$startingFrom	=	array();
				$currencyCode	=	'';
				foreach($datePrices as $dvalue) {
					$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
					$departureCountry	=	min(array_column($dvalue,'DepartureCountry'));
					$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
					$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
					$currencyName		=	min(array_column($dvalue,'CurrencyName'));
				}
				$startingFrom	=	number_format(min($startingFrom));
				
				$tourSearch[$rvalue['TourID']]['TourName']			=	$rvalue['TourName'];
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];

				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
			}
		}
		return $tourSearch;
	}

	public function getKBasedOnFeaturedActivities($id = NULL){ // Featured Activity page
		$select[]	=	"K.`KeywordID`";
		$select[]	=	"K.`KeywordName`";
		$select[]	=	"K.`KeywordFriendlyUrl`";
		$select[]	=	"K.`KeywordOrder`";
		
		$from[]		=	"$this->table29 AS FA
							INNER JOIN $this->table29 TFA ON FA.`FaID` = TFA.`FaID`
							INNER JOIN $this->table6 AS T ON TFA.`TourID` = T.`TourID`
							INNER JOIN $this->table17 AS IT ON IT.`TourID` = T.`TourID`
							INNER JOIN $this->table18 AS DD USING (DayCode)

							LEFT JOIN $this->table15 P ON DD.`Overnight`=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)
							LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)
		";

		//only active tour displayed
		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		$where[]	=	"FA.`FaID` = '" . $id . "'";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ', $where);
		
		$query = "SELECT DISTINCT $select
					FROM $from
					WHERE $where
				";

		if(isset($_GET['testadmin'])){
			echo $query;
		}

		$this->result = parent::run($query);
		$output	=	array();

		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordName']					=	$rvalue['KeywordName'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordID']					=	$rvalue['KeywordID'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordFriendlyUrl']			=	$rvalue['KeywordFriendlyUrl'];
			}
			return $output;
		}
		
		return false;
	}

	public function getRegionAndDestinationBasedOnFeaturedActivity($param = NULL){
		$select[]	=	"FA.PlaceID, D.DestinationFriendlyUrl, D.DestinationName, R.RegionID, R.RegionFriendlyUrl, R.RegionName";

		$from[]		=	"$this->table28 AS FA
							INNER JOIN $this->table15 AS P ON FA.`PlaceID` = P.`PlaceID`
							INNER JOIN $this->table14 AS D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`)
							INNER JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)";

		$where[]	=	"FA.`FaID` = " . $param;

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ', $where);

		

		$query = "SELECT DISTINCT $select
					FROM $from
					WHERE $where
				";
				
		$this->result = parent::run($query);
		$output	=	array();
		if(count($this->result)>0) {
			foreach($this->result as $svalue) {
				$output['DestinationName']			=	$svalue['DestinationName'];
				$output['RegionName']				=	$svalue['RegionName'];
				$output['DestinationFriendlyUrl']	=	$svalue['DestinationFriendlyUrl'];
				$output['RegionFriendlyUrl']		=	$svalue['RegionFriendlyUrl'];
				$output['RegionID']					=	$svalue['RegionID'];
			}

			return $output;
		}

		return false;
	}
	
	
	public function getGallery($data) {
		if(isset($data['region']) || isset($data['destination']) || isset($data['tour']) || isset($data['place'])) {
			$select[]	=	"P.`PlaceID`";
			
			$from[]		=	"$this->table6 T
								INNER JOIN $this->table17 IT USING (TourID)
								INNER JOIN $this->table18 DD USING (DayCode)				 
								LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
								LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
								LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)				
								LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)
			 ";
			if(isset($data['region'])) {
				$where[]	=	"`RegionName`='".$data['region']."'";
			}
			if(isset($data['destination'])) {
				$where[]	=	"`DestinationName`='".$data['destination']."'";
			}
			if(isset($data['tour'])) {
				$where[]	=	"`TourID`='".$data['tour']."'";
			}
			if(isset($data['place'])) {
				$where[]	=	"`PlaceID`='".$data['place']."'";
			}
	
			$where[]	=	"T.`Archive`='N'";
			$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
			$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
			$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
			
			$select		=	implode(', ',$select);
			$from		=	implode(', ',$from);
			$where		=	implode(' AND ',$where);
			
			$sql	=	"SELECT $select
						FROM $from
						WHERE $where
						GROUP BY P.`PlaceID`
						";
			
			$this->result = parent::run($sql);


			if(isset($_GET['sqltestadmin'])) {
				echo $sql;
				echo "hi";
			}
 			$countResults	=	count($this->result);
			$counter		=	1;
			$output			=	'';
			if(count($this->result)>0) {
				foreach($this->result as $rkey=>$rvalue) {
					$output				.=	$rvalue['PlaceID'];
					if($counter<$countResults) { $output.=','; $counter++;}
				}
			}
		}
		
		$select	=	$from	=	$where	=	$order	=	array();
		
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table43";
		
		$where[]	=	"FIND_IN_SET(`PlaceID`,'$output')";
		
		
		if(isset($data['tour'])) {
			$where[]	=	"`TourID`='".$data['tour']."'";
		}
		
		$order[]	=	"`TourID` DESC, `ImageOrder` ASC, `ImageID` ASC";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' OR ',$where);
		$order		=	(isset($order) && count($order)>0)?implode(', ',$order):'';
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE ($where) AND `Archive`='N'
					GROUP BY `ImageID`
					ORDER BY $order
					";

		if(isset($_GET['gallery'])) {
			echo $sql;
		}
		
		$this->result = parent::run($sql);
		$counter=0;
		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				if(!empty($value['PlaceID']))  {
					$data[$counter]['LargeLink']		=	'places/'.$value['PlaceID'].'/large/'.stripslashes($value['Link']);
					$data[$counter]['ThumbnailLink']	=	'places/'.$value['PlaceID'].'/thumbnail/'.stripslashes($value['Link']);
				}
				if(!empty($value['TourID']))  {
					$data[$counter]['LargeLink']		=	'tours/'.$value['TourID'].'/large/'.stripslashes($value['Link']);
					$data[$counter]['ThumbnailLink']	=	'tours/'.$value['TourID'].'/thumbnail/'.stripslashes($value['Link']);
				}
				$data[$counter]['Caption']		=	stripslashes($value['Caption']);
				$data[$counter]['PlaceID']		=	stripslashes($value['PlaceID']);
				$data[$counter]['PlaceName']	=	stripslashes($value['PlaceName']);
				$data[$counter]['TourID']		=	stripslashes($value['TourID']);
				$data[$counter]['TourName']		=	stripslashes($value['TourName']);
				$counter++;
			}
			return $data;
		} else {
			return false;
		}	
	}
	
	
	public function getPopularTrips($data = NULL, $departureCountryOrigin, $type= NULL){
		$select[]	=	"PT.`RegionID`, PT.`DestinationID`, PT.`TourID`, PT.`TourOrder`, T.`TourName`, T.`TourFriendlyUrl`, T.`TourTypeID`";
		if(((isset($data['tripStyle']) && !empty($data['tripStyle'])))) {
			$select[]	=	"TT.`TourTypeName`";
		} else {
			$select[]	=	"(SELECT `TourTypeName` FROM $this->table7 WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`";
		}
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		$TourTypeInclude	=	((isset($data['tripStyle']) && !empty($data['tripStyle'])))?"INNER JOIN $this->table7 TT USING (TourTypeID)":'';
		$keywordInclude		=	((isset($data['waysToTravel']) && !empty($data['waysToTravel'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)":'';
		$monthInclude		=	((isset($data['availability']) && !empty($data['availability'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table22 MT ON FIND_IN_SET(MT.`MonthID`,T.`MonthsOfTravel`)":'';
		
		$from[]	=	"$this->table44 AS PT
					$TourTypeInclude
					INNER JOIN $this->table6 AS T USING (TourID)
					INNER JOIN $this->table17 AS IT USING (TourID)
					INNER JOIN $this->table18 AS DD USING (DayCode)

					LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
					LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
					LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)		
					$keywordInclude
					$monthInclude
		";

		if(isset($data['region']) && !empty($data['region'])){ //Get region or destination ID
			if($type !== null){
				$currentType 	=	"PT.`regionID`";
				$currentTypeID	=	$type;
				$where[]	=	$currentType . " = " . $currentTypeID;
			}
			
			$where[]	=	"R.`RegionName`='".$data['region']."'";
		}else if(isset($data['destination']) && !empty($data['destination'])){
			if($type !== null){
				$currentType	=	"PT.`destinationID`";
				$currentTypeID	=	$type;
				$where[]	=	$currentType . " = " . $currentTypeID;
			}

			$where[]	=	"D.`DestinationName`='".$data['destination']."'";
		}else if(isset($data['place']) && !empty($data['place'])){
			if($type !== null){
				$currentType 	=	"P.`PlaceID`";
				$currentTypeID	=	$type;
				$where[]	=	$currentType . " = " . $currentTypeID;
			}
		}
		
		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";

		$groupby[]	=	"T.`TourID`";
		$order 	=	"PT.`TourOrder` ASC";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);

		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					GROUP BY $groupby
					ORDER BY $order
		";

		if(isset($_GET['searchadmin'])) echo $sql;
		$this->result = parent::run($sql);
		$tourSearch	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				
				$priceType		=	($rvalue['TourTypeID']==3)?2:1;
				
				$datePrices	=	$this->getDatePrices($rvalue['TourID'], $departureCountryOrigin, $priceType);
				$startingFrom	=	array();
				$currencyCode	=	'';
				foreach($datePrices as $dvalue) {
					$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
					$departureCountry	=	min(array_column($dvalue,'DepartureCountry'));
					$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
					$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
					$currencyName		=	min(array_column($dvalue,'CurrencyName'));
				}
				$startingFrom	=	number_format(min($startingFrom));
				
				
				/*if($startingFrom==0 && $priceType==1) {
					continue;	
				} */
				$tourSearch[$rvalue['TourID']]['TourName']			=	$rvalue['TourName'];
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
				
				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
			}
		}
		return $tourSearch;
	}

	public function getPopularTripsByProvince($data = NULL, $departureCountryOrigin, $type= NULL){
		$select[]	=	"PT.`RegionID`, PT.`DestinationID`, PT.`TourID`, PT.`TourOrder`, T.`TourName`, T.`TourFriendlyUrl`, T.`TourTypeID`";
		if(((isset($data['tripStyle']) && !empty($data['tripStyle'])))) {
			$select[]	=	"TT.`TourTypeName`";
		} else {
			$select[]	=	"(SELECT `TourTypeName` FROM $this->table7 WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`";
		}
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		$TourTypeInclude	=	((isset($data['tripStyle']) && !empty($data['tripStyle'])))?"INNER JOIN $this->table7 TT USING (TourTypeID)":'';
		$keywordInclude		=	((isset($data['waysToTravel']) && !empty($data['waysToTravel'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)":'';
		$monthInclude		=	((isset($data['availability']) && !empty($data['availability'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table22 MT ON FIND_IN_SET(MT.`MonthID`,T.`MonthsOfTravel`)":'';
		
		$from[]	=	"$this->table44 AS PT
					$TourTypeInclude
					INNER JOIN $this->table6 AS T USING (TourID)
					INNER JOIN $this->table17 AS IT USING (TourID)
					INNER JOIN $this->table18 AS DD USING (DayCode)

					LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
					LEFT JOIN $this->table46 PV ON PV.`ProvinceID` = P.`ProvinceID`
					LEFT JOIN $this->table13 R ON R.`RegionID` = PV.`RegionID`	
					$keywordInclude
					$monthInclude
		";

		if(isset($data['region']) && !empty($data['region'])){ //Get region or destination ID
			if($type !== null){
				$currentType 	=	"PT.`regionID`";
				$currentTypeID	=	$type;
				$where[]	=	$currentType . " = " . $currentTypeID;
			}
			
			$where[]	=	"R.`RegionName`='".$data['region']."'";
			
		}else if(isset($data['province']) && !empty($data['province'])){
			if($type !== null){
				$currentType	=	"PT.`ProvinceID`";
				$currentTypeID	=	$type;
				$where[]	=	$currentType . " = " . $currentTypeID;
			}
		}
		
		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(PV.`Archive`='N' OR PV.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";

		$groupby[]	=	"T.`TourID`";
		$order 	=	"PT.`TourOrder` ASC";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);

		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					GROUP BY $groupby
					ORDER BY $order
		";

		if(isset($_GET['searchadmin'])) echo $sql;
		$this->result = parent::run($sql);
		$tourSearch	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				
				$priceType		=	($rvalue['TourTypeID']==3)?2:1;
				
				$datePrices	=	$this->getDatePrices($rvalue['TourID'], $departureCountryOrigin, $priceType);
				$startingFrom	=	array();
				$currencyCode	=	'';
				foreach($datePrices as $dvalue) {
					$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
					$departureCountry	=	min(array_column($dvalue,'DepartureCountry'));
					$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
					$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
					$currencyName		=	min(array_column($dvalue,'CurrencyName'));
				}
				$startingFrom	=	number_format(min($startingFrom));
				
				$tourSearch[$rvalue['TourID']]['TourName']			=	$rvalue['TourName'];
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
				
				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
			}
		}
		return $tourSearch;
	}

	public function getFeaturedPartner(){
		$select[]	=	"*";
		$from[]		=	"$this->table45 AS FP";
		
		$where[]	=	"FP.`Archive`='n'";
		$order[]	=	"FP.`FeaturedPartnerOrder` ASC, FP.`FeaturedPartnerID` ASC";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	(isset($where) && count($where)>0)?implode(' AND ',$where):'';
		$order		=	(isset($order) && count($order)>0)?implode(', ',$order):'';

		$sql	=	"SELECT $select
						FROM $from
						WHERE $where
						ORDER BY $order
					";

		$this->result = parent::run($sql);
		if(count($this->result) > 0){
			$data	=	array();
			foreach($this->result as $value){
				$data[$value['FeaturedPartnerID']]['FeaturedPartnerTitle']		=		$value['FeaturedPartnerTitle'];
				$data[$value['FeaturedPartnerID']]['ThumbnailUrl']				=		$value['ThumbnailUrl'];
				$data[$value['FeaturedPartnerID']]['FeaturedPartnerLink']		=		$value['FeaturedPartnerLink'];
			}
			return $data;
		}

		return false;
	}

	public function getFeaturedActivities($tourID = NULL){
		$select[]	=	"FA.`FaID`, FA.`FaFriendlyUrl`, FA.`FaName`, FA.`FaDescription`";

		$from[]		=	"$this->table6 AS T
							INNER JOIN $this->table29 AS TPF ON TPF.`TourID` = T.`TourID`
							INNER JOIN $this->table28 AS FA ON FA.`FaID` = TPF.`FaID`
							
							LEFT JOIN $this->table15 AS P ON P.`PlaceID` = FA.`PlaceID`
							LEFT JOIN $this->table14 AS D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`)
							LEFT JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`, D.`RegionIDs`)
						";

		$where[]	=	"FA.`Archive` = 'N'";
		$where[]	=	"P.`Archive` = 'N'";
		$where[]	=	"R.`Archive` = 'N'";
		$where[]	=	"D.`Archive` = 'N'";
		$where[]	=	"T.`TourID` = '$tourID'";

		$groupby[]	=	"FA.`FaID`";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);

		$sql = "SELECT $select 
				FROM $from 
				WHERE $where
				GROUP BY $groupby";
	
		if(isset($_GET['sqltest'])) echo $sql;

		$this->result = parent::run($sql);
		if(count($this->result) > 0){
			$data = array();
			foreach($this->result as $value){
				$data[$value['FaID']]['FaFriendlyUrl']		=	$value['FaFriendlyUrl'];
				$data[$value['FaID']]['FaName']				=	$value['FaName'];
				$data[$value['FaID']]['FaDescription']		=	$value['FaDescription'];
			}

			return $data;
		}

		return false;
	}

	public function getProvince($id=NULL, $extra=NULL){
		$select[] =	"*";
		$from[]	=	"$this->table46 AS P
						LEFT JOIN $this->table13 AS R ON R.`RegionID` = P.`RegionID`";
		if(isset($id)){
			$where[]	=	"P.`ProvinceFriendlyUrl`='$id'";
		}

		$where[]	=	"P.`Archive`='N'";
		$where[]	=	"P.`Hidden`='N'";

		// $order	=	"R.`ProvinceID` ASC";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		// $order		=	(isset($order) && count($order)>0)?implode(', ',$order):'';

		$sql	=	"SELECT $select 
						FROM $from
						WHERE $where
					";

		if(isset($_GET['sqltest'])) echo $sql;

		$this->result = parent::run($sql);
		$data	=	array();
		if(count($this->result)>0) {

			foreach($this->result as $value){
				$data[$value['ProvinceID']]['ProvinceFriendlyUrl']		=	$value['ProvinceFriendlyUrl'];
				$data[$value['ProvinceID']]['ProvinceName']				=	$value['ProvinceName'];
				$data[$value['ProvinceID']]['ProvinceSecondaryName']	=	$value['ProvinceSecondaryName'];
				$data[$value['ProvinceID']]['ProvinceDescription']		=	$value['ProvinceDescription'];
				$data[$value['ProvinceID']]['ProvinceShortDescription']	=	$value['ProvinceShortDescription'];
				$data[$value['ProvinceID']]['ProvinceMetaTitle']		=	$value['ProvinceMetaTitle'];
				$data[$value['ProvinceID']]['ProvinceMetaDescription']	=	$value['ProvinceMetaDescription'];
				$data[$value['ProvinceID']]['RegionID']					=	$value['RegionID'];
				$data[$value['ProvinceID']]['ProvinceBannerImgAlt']		=	$value['ProvinceBannerImgAlt'];

				
				if(isset($value['RegionID'])) {
					$data[$value['ProvinceID']]['Regions'][$value['RegionID']]['RegionFriendlyUrl']			=	$value['RegionFriendlyUrl'];
					$data[$value['ProvinceID']]['Regions'][$value['RegionID']]['RegionName']				=	$value['RegionName'];
				}

				$data[$value['ProvinceID']]['Archive']					=	$value['Archive'];
			}	
		}
		return $data;
	}

	
	public function searchToursForProvince($data=NULL, $departureCountryOrigin, $landingPage = NULL) {
		$select[]	=	"T.`TourID`";
		$select[]	=	"T.`TourName`";
		$select[]	=	"T.`TourFriendlyUrl`";
		$select[]	=	"T.`TourTypeID`";
		if(((isset($data['tripStyle']) && !empty($data['tripStyle'])))) {
			$select[]	=	"TT.`TourTypeName`";
		} else {
			$select[]	=	"(SELECT `TourTypeName` FROM $this->table7 WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`";
		}
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		/* LEFT JOIN $this->table8 H USING (TourID) */
		
		$TourTypeInclude	=	((isset($data['tripStyle']) && !empty($data['tripStyle'])))?"INNER JOIN $this->table7 TT USING (TourTypeID)":'';
		$keywordInclude		=	((isset($data['waysToTravel']) && !empty($data['waysToTravel'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)":'';
		$monthInclude		=	((isset($data['availability']) && !empty($data['availability'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table22 MT ON FIND_IN_SET(MT.`MonthID`,T.`MonthsOfTravel`)":'';
		
		$from[]		=	"$this->table6 T
							$TourTypeInclude
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)

							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)
							LEFT JOIN $this->table46 PV ON P.`ProvinceID` = PV.`ProvinceID`		
							$keywordInclude
							$monthInclude
		 ";

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		$where[]	=	"(PV.`Archive`='N' OR PV.`Archive` IS NULL)";
		
		/* searchEngine */
		if(isset($data['destination']) && !empty($data['destination'])) {
			$where[]	=	"D.`DestinationName`='".$data['destination']."'";
		}
		if(isset($data['province']) && !empty($data['province'])) {
			$where[]	=	"PV.`ProvinceName`='".$data['province']."'";
		}
		if(isset($data['region']) && !empty($data['region'])) {
			$where[]	=	"R.`RegionName`='".$data['region']."'";
		}
		if(isset($data['waysToTravel']) && !empty($data['waysToTravel'])) {
			$where[]	=	"K.`KeywordName`='".$data['waysToTravel']."'";
		}
		if(isset($data['availability']) && !empty($data['availability'])) {
			$where[]	=	"MT.`MonthLongName`='".$data['availability']."'";
		}
		if(isset($data['tripStyle']) && !empty($data['tripStyle'])) {
			$where[]	=	"TT.`TourTypeName`='".$data['tripStyle']."'";
		}

		if(isset($data['search']) && !empty($data['search'])) {
			$where[]	=	"(
							(MT.`Month` LIKE '%".$data['search']."%') OR
							(MT.`MonthLongName` LIKE '%".$data['search']."%') OR 
							(K.`KeywordName` LIKE '%".$data['search']."%') OR 
							(P.`PlaceName` LIKE '%".$data['search']."%') OR 
							(D.`DestinationName` LIKE '%".$data['search']."%' ) OR 
							(R.`RegionName` LIKE '%".$data['search']."%') OR 
							(R.`RegionName` LIKE '%".$data['search']."%') OR 
							(DD.`DayDescription` LIKE '%".$data['search']."%') OR 
							(DD.`DayHeader` LIKE '%".$data['search']."%') OR 
							(T.`TourName` LIKE '%".$data['search']."%') OR 
							(T.`TourID` LIKE '%".$data['search']."%')
							)";
		}
		
		$groupby[]	=	"T.`TourID`";
		$orderby    =   (isset($landingPage) && $landingPage !== NULL)? "T.`Duration` DESC" : "T.`Duration` ASC";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					GROUP BY $groupby
					ORDER BY $orderby
					";

		
		if(isset($_GET['searchadmin'])) echo $sql;
		$this->result = parent::run($sql);
		$tourSearch	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				
				$priceType		=	($rvalue['TourTypeID']==3)?2:1;
				
				$datePrices	=	$this->getDatePrices($rvalue['TourID'], $departureCountryOrigin, $priceType);
				$startingFrom	=	array();
				$currencyCode	=	'';
				foreach($datePrices as $dvalue) {
					$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
					$departureCountry	=	min(array_column($dvalue,'DepartureCountry'));
					$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
					$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
					$currencyName		=	min(array_column($dvalue,'CurrencyName'));
				}
				$startingFrom	=	number_format(min($startingFrom));
				
				
				/*if($startingFrom==0 && $priceType==1) {
					continue;	
				} */
				$tourSearch[$rvalue['TourID']]['TourName']			=	$rvalue['TourName'];
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
				
				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
			}
		}
		return $tourSearch;
	}
	

	public function getKBasedOnProvince($id=NULL) {
		$select[]	=	"K.`KeywordID`";
		$select[]	=	"K.`KeywordName`";
		$select[]	=	"K.`KeywordFriendlyUrl`";
		$select[]	=	"K.`KeywordOrder`";
		
		$from[]		=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)				 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table46 PV USING (ProvinceID)
							LEFT JOIN $this->table13 R ON R.`RegionID` = PV.`RegionID`
							LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)
		 ";
			
		if(isset($id)) {
			$where[]	=	"PV.`ProvinceID`='$id'";
		} else {
			$where[]	=	"1";
		}

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(PV.`Archive`='N' OR PV.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";

		if(isset($_GET['sqltest'])) echo $sql;
		$this->result = parent::run($sql);
		$output	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordName']					=	$rvalue['KeywordName'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordID']					=	$rvalue['KeywordID'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordFriendlyUrl']			=	$rvalue['KeywordFriendlyUrl'];
			}
		}
		return $output;
	}
	
	public function getAgentVideo($id = NULL){
		//Get all agent videos - mijeong 19/11/2019
		$select[]	=	"D.`DestinationName`, R.`RegionName`, AV.`VideoName`, AV.`VideoUrl`";
		$from[]		=	"$this->table42 AS AV 
						LEFT JOIN $this->table14 AS D ON AV.`DestinationID` = D.`DestinationID`
						LEFT JOIN $this->table13 AS R ON AV.`RegionID` = R.`RegionID`";
		
		$where[]	=	"AV.`Archive`='N'";
	
		if(isset($id)) {
			$where[]	=	"AV.`AgentVideoID`='$id'";
		} else {
			$where[]	=	"1";
		}

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
	
		$output		=	array();

		$this->result = parent::run($sql);
		if(count($this->result)>0){
			foreach($this->result as $rkey=>$rvalue){
				//If destination is empty, set region instead
				$destinationName	=	(!empty($rvalue['DestinationName']))? $rvalue['DestinationName'] : $rvalue['RegionName']; 

				$output[$rvalue['RegionName']][$destinationName][$rkey]['VideoName']	=		$rvalue['VideoName'];
				$output[$rvalue['RegionName']][$destinationName][$rkey]['VideoUrl']		=		$rvalue['VideoUrl'];
			}
		}
		return $output;
	}

	public function getAgentGallery($id = NULL){
		//Get all Images based on the place and display
		$select[]	=	"P.`PlaceID`,R.`RegionID`, R.`RegionName`, D.`DestinationName`, G.`ImageID`, G.`ImageOrder`, G.`Link`, G.`Caption`, G.`ImageCredit`";

		$from[]		=	"$this->table43 AS G
						LEFT JOIN $this->table15 AS P ON P.`PlaceID` = G.`PlaceID`
						LEFT JOIN $this->table14 AS D ON D.`DestinationID` = P.`DestinationID`
						LEFT JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)
					";

		if(!isset($_GET['admin'])){
			$where[]	=	"G.`Archive` = 'N'";
		}
		$where[]	=	"G.`PlaceID` IS NOT NULL";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";

		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);

		$sql	=	"SELECT $select
		FROM $from
		WHERE $where
		ORDER BY G.`ImageOrder`
		";

		if(isset($_GET['sqltest'])) echo $sql;
		$this->result = parent::run($sql);
		$output = array();
		if(count($this->result)>0){
			foreach($this->result as $rkey=>$rvalue){
				$output[$rvalue['RegionName']][$rkey]['DestinationName']	=	$rvalue['DestinationName'];
				$output[$rvalue['RegionName']][$rkey]['ImageID']			=	$rvalue['ImageID'];
				$output[$rvalue['RegionName']][$rkey]['Link']				=	$rvalue['Link'];
				$output[$rvalue['RegionName']][$rkey]['Caption']			=	$rvalue['Caption'];
				$output[$rvalue['RegionName']][$rkey]['ImageCredit']		=	$rvalue['ImageCredit'];
				$output[$rvalue['RegionName']][$rkey]['RegionID']			=	$rvalue['RegionID'];
				$output[$rvalue['RegionName']][$rkey]['PlaceID']			=	$rvalue['PlaceID'];
			}
		}

		return $output;
	}

	public function getVideos($id, $currentPage){

		if($currentPage == "province")	$attrName 	= 	"`ProvinceID`";
		else if($currentPage == "destination") 	$attrName	= 	"`DestinationID`";
		else if($currentPage == "region")	$attrName 	= 	"`RegionID`";
		else if($currentPage == "place") 	$attrName	=	"`PlaceID`";


		$sql	=	"SELECT * FROM $this->table47 WHERE $attrName = '$id'";
		if(isset($_GET['sqltest'])) echo $sql;
		$this->result = parent::run($sql);
		$output = array();

		if(count($this->result)>0){
			foreach($this->result as $value){
				$output[]	=	$value['VideoUrl'];
			}
		}
		return $output;
	}

	public function getAdditionalInfo($id, $currentPage){

		if($currentPage == "province")	$attrName 	= 	"`ProvinceID`";
		else if($currentPage == "destination") 	$attrName	= 	"`DestinationID`";
		else if($currentPage == "region")	$attrName 	= 	"`RegionID`";
		else if($currentPage == "place") $attrName	=	"`PlaceID`";

		$sql	=	"SELECT * FROM $this->table48 WHERE $attrName = '$id' ORDER BY `AdditionalInfoID` ASC";
		if(isset($_GET['sqltest'])) echo $sql;

		$this->result = parent::run($sql);
		$output = array();
		if(count($this->result)>0){
			foreach($this->result as $value){
				$output[$value['AdditionalInfoID']]['title']		=	$value['AdditionInfoTitle'];
				$output[$value['AdditionalInfoID']]['content']		=	$value['AdditionalInfoContent'];
			}
		}
		return $output;
	}

	public function getPlace($id = NULL, $extra = NULL){
		$select[]	=	"*";
		$from[]		=	"$this->table15 AS P
							LEFT JOIN $this->table14 AS D ON P.`DestinationID` = D.`DestinationID`
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)";
		
		if(isset($id))	$where[]	=	"P.`PlaceFriendlyUrl` = '$id'";
		$where[]	=	"P.`Archive`='N'";
		$where[]	=	"P.`Hidden`='N'";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);

		$sql	=	"SELECT $select 
						FROM $from
						WHERE $where
					";

		if(isset($_GET['sqltest'])) echo $sql;

	
		$this->result = parent::run($sql);
		$data	=	array();
		if(count($this->result)>0) {
			foreach($this->result as $value){
				$data[$value['PlaceID']]['PlaceFriendlyUrl']		=	$value['PlaceFriendlyUrl'];
				$data[$value['PlaceID']]['PlaceName']				=	$value['PlaceName'];
				$data[$value['PlaceID']]['PlaceDescription']		=	$value['PlaceDescription'];
				$data[$value['PlaceID']]['PlaceMetaDescription']	=	$value['PlaceMetaDescription'];
				$data[$value['PlaceID']]['PlaceID']					=	$value['PlaceID'];
				$data[$value['PlaceID']]['RegionIDs']				=	explode(',', $value['RegionIDs']);
				if(isset($value['RegionID'])){
					$data[$value['PlaceID']]['Regions'][$value['RegionID']]['RegionFriendlyUrl']			=	$value['RegionFriendlyUrl'];
					$data[$value['PlaceID']]['Regions'][$value['RegionID']]['RegionName']					=	$value['RegionName'];
					$data[$value['PlaceID']]['Regions'][$value['RegionID']]['DestinationName']				=	$value['DestinationName'];
					$data[$value['PlaceID']]['Regions'][$value['RegionID']]['DestinationFriendlyUrl']		=	$value['DestinationFriendlyUrl'];
				}
			}
		}

		return $data;
	}

	public function getKBasedOnPlace($id=NULL){
		$select[]	=	"K.`KeywordID`";
		$select[]	=	"K.`KeywordName`";
		$select[]	=	"K.`KeywordFriendlyUrl`";
		$select[]	=	"K.`KeywordOrder`";

		$from[]		=	"$this->table6 T
						INNER JOIN $this->table17 IT USING (TourID)
						INNER JOIN $this->table18 DD USING (DayCode)				 
						LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
						LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`)  
						LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)	
						LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)";

		if(isset($id)) $where[]		=	"P.`PlaceID`='$id'";
		else $where[]				=	"1";

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		$output	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordName']					=	$rvalue['KeywordName'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordID']					=	$rvalue['KeywordID'];
				$output['Keywords'][$rvalue['KeywordOrder']]['KeywordFriendlyUrl']			=	$rvalue['KeywordFriendlyUrl'];
			}
		}
		return $output;

	}

	public function getProvinceAvailable(){
		$select[]	=	"PV.`ProvinceName`";
		$select[]	=	"PV.`ProvinceID`";
		$select[]	=	"PV.`ProvinceFriendlyUrl`";

		$from[]		=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)				 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table46 PV USING (ProvinceID)
							LEFT JOIN $this->table13 R ON R.`RegionID` = PV.`RegionID`";
			
		$where[]	=	"T.`Archive` = 'N'";
		$where[]	=	"PV.`Hidden` = 'N'";
		$where[]	=	"R.`Hidden`='N'";
		$where[]	=	"(PV.`Archive`='N')";
		$where[]	=	"(R.`Archive`='N')";
		$where[]	=	"(P.`Archive`='N')";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);

		$sql	=	"SELECT $select
					FROM $from
					WHERE $where ";

		$this->result = parent::run($sql);

		$data = array();
		foreach($this->result as $rvalue){
			$data[$rvalue['ProvinceID']]['ProvinceName']	=	$rvalue['ProvinceName'];
			$data[$rvalue['ProvinceID']]['ProvinceFriendlyUrl']	=	$rvalue['ProvinceFriendlyUrl'];
		}

		return $data;
	}

	public function getStaticPages(){
		$query = "SELECT `StaticID`, `PageName` FROM `static_pages`";

		$this->result = parent::run($query);
		$data = array();
		foreach($this->result as $rvalue){
			$data[]	=	$rvalue['PageName'];
		}

		return $data;
	}

	public function searchKeywordPages($param = NULL){

		$where[] = (isset($param['KeywordsLocationsFriendlyUrl']))? "KL.`KeywordsLocationsFriendlyUrl` = '" .$param['KeywordsLocationsFriendlyUrl']. "'" : ''; 
		$where[] = "KL.`Archive` = 'N'";

		$where		=	implode(' AND ',$where);

		$query = "SELECT * FROM `keywords_locations` AS KL WHERE $where";
		$this->result = parent::run($query);
		$data = array();

		foreach($this->result as $rvalue){
			$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsFriendlyUrl']		=	$rvalue['KeywordsLocationsFriendlyUrl'];
			$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsName']				=	$rvalue['KeywordsLocationsName'];
			$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsShortDescription']	=	$rvalue['KeywordsLocationsShortDescription'];
			$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsDescription']		=	$rvalue['KeywordsLocationsDescription'];
			$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsMetaTitle']			=	$rvalue['KeywordsLocationsMetaTitle'];
			$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsMetaDescription']	=	$rvalue['KeywordsLocationsMetaDescription'];
			$data[$rvalue['KeywordsLocationsID']]['ImageCredit']						=	$rvalue['ImageCredit'];
			$data[$rvalue['KeywordsLocationsID']]['ImageCredit2']						=	$rvalue['ImageCredit2'];
			$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsBannerImgAlt']		=	$rvalue['KeywordsLocationsBannerImgAlt'];
			$data[$rvalue['KeywordsLocationsID']]['RegionIDs']							=	$rvalue['RegionIDs'];
			$data[$rvalue['KeywordsLocationsID']]['DestinationIDs']						=	$rvalue['DestinationIDs'];
			$data[$rvalue['KeywordsLocationsID']]['PlaceIDs']							=	$rvalue['PlaceIDs'];
			$data[$rvalue['KeywordsLocationsID']]['KeywordIDs']							=	$rvalue['KeywordIDs'];
			$data[$rvalue['KeywordsLocationsID']]['ProvinceIDs']						=	$rvalue['ProvinceIDs'];
		}

		return $data;
	}

	public function searchToursForKeyword($data=NULL, $departureCountryOrigin, $keywordID){
	
		$select[]	=	"T.`TourID`";
		$select[]	=	"T.`TourName`";
		$select[]	=	"T.`TourFriendlyUrl`";
		$select[]	=	"T.`TourTypeID`";
		$select[]	=	"(SELECT `TourTypeName` FROM $this->table7 WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`";
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		$from[]			=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)

							LEFT JOIN $this->table15 P ON DD.`Overnight` = P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`, D.`RegionIDs`)
							LEFT JOIN $this->table46 PV ON P.`ProvinceID` = PV.`ProvinceID`
							LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`, T.`KeywordTags`)
						";
		
		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		$where[]	=	"(PV.`Archive`='N' OR PV.`Archive` IS NULL)";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(K.`Archive`='N' OR K.`Archive` IS NULL)";

		if(isset($data['Keyword']) && !empty($data['Keyword'])){
			$where[] = "FIND_IN_SET(K.`KeywordID`, '".$data['Keyword']."')";
		}else{
			$where[] = 'NULL';
		}
		
		if(isset($data['Region']) && !empty($data['Region'])){
			$option[] = "R.`RegionID` IN (SELECT R.`RegionID` FROM $this->table49 AS KL INNER JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`, KL.`RegionIDs`) WHERE KL.`KeywordsLocationsID` = ".$keywordID." AND KL.`Archive` = 'N')";
		} 	
		if(isset($data['Country']) && !empty($data['Destination'])){
			$option[] = "D.`DestinationID` IN (SELECT D.`DestinationID` FROM $this->table49 AS KL INNER JOIN $this->table14 AS D ON FIND_IN_SET(D.`DestinationID`, KL.`DestinationIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
		} 	
		if(isset($data['Province']) && !empty($data['Province'])){
			$option[] = "PV.`ProvinceID` IN (SELECT PV.`ProvinceID` FROM $this->table49 AS KL INNER JOIN $this->table46 AS PV ON FIND_IN_SET(PV.`ProvinceID`, KL.`ProvinceIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
		}	
		if(isset($data['Place']) && !empty($data['Place'])){
			$option[] = "P.`PlaceID` IN (SELECT P.`PlaceID` FROM $this->table49 AS KL INNER JOIN $this->table15 AS P ON FIND_IN_SET(P.`PlaceID`, KL.`PlaceIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
		}				
		
		$groupby[]	=	"T.`TourID`";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$option		=	implode(' OR ', $option);
		$groupby	=	implode(', ',$groupby);

		$sql		=	"SELECT $select FROM $from WHERE $where AND ($option) GROUP BY $groupby";

		$this->result = parent::run($sql);

		$tourSearch = array();
		foreach($this->result as $rkey=>$rvalue){
			$priceType		=	($rvalue['TourTypeID']==3)?2:1;
				
			$datePrices	=	$this->getDatePrices($rvalue['TourID'], $departureCountryOrigin, $priceType);
			$startingFrom	=	array();
			$priceDiscount  =   array();
			$currencyCode	=	'';
			foreach($datePrices as $dvalue) {
				$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
				$priceDiscount[]	=	min(array_column($dvalue,'Discount'));
				$departureCountry	=	min(array_column($dvalue,'DepartureCountry'));
				$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
				$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
				$currencyName		=	min(array_column($dvalue,'CurrencyName'));
				
			}
			$discountedStartingFrom = array();
			for($idx=0; $idx < count($priceDiscount); $idx++){
				$discountedStartingFrom[] =	$startingFrom[$idx] - $priceDiscount[$idx];
			}
		
			$startingFrom	=	number_format(min($startingFrom));
			$discountedStartingFrom  = number_format(min($discountedStartingFrom));

			$tourSearch[$rvalue['TourID']]['TourName']			=	$rvalue['TourName'];
			$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
			$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
			$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
			$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
			
			$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
			$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
			$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
			$tourSearch[$rvalue['TourID']]['discountPrice']		=	$discountedStartingFrom;
		}

		return $tourSearch;
	}

	public function getSimilarKeywordsLocations($param){
		$select[] 	= 	"*";
		$from[]		=	"$this->table49 AS KL";
		$where[]	=	"KL.`Archive` = 'N'";
		if(isset($param['CurrentKeywordsLocations'])){
			$where[]	=	" NOT KL.`KeywordsLocationsFriendlyUrl` = '".$param['CurrentKeywordsLocations']."'";
		}

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);

		$sql		=	"SELECT $select FROM $from WHERE $where";
		$this->result = parent::run($sql);

		$data 		=  array();
		foreach($this->result as $rvalue){
			$thumbnailURL = IMAGE_PATH.'keywordslocations/thumbnail/' .$rvalue['KeywordsLocationsID']. '.jpg';
			if(file_exists($thumbnailURL)){
				$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsFriendlyUrl']		=	$rvalue['KeywordsLocationsFriendlyUrl'];
				$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsName']				=	$rvalue['KeywordsLocationsName'];
				
			}
		}

		return $data;
	}

	public function searchFeaturedActivities($data = NULL){
		$select[]	=	"FA.`FaName`";
		$select[]	=	"FA.`FaFriendlyUrl`";
		$select[]	=	"FA.`FaDescription`";
		$select[]	=	"FA.`FaLink`";
		$select[]	=	"FA.`FaID`";

		$from[]		=	"featured_activities AS FA
							LEFT JOIN place AS P USING (PlaceID)
							LEFT JOIN destination AS D ON FIND_IN_SET (D.`DestinationID`, P.`DestinationIDs`)
							LEFT JOIN region AS R ON FIND_IN_SET (R.`RegionID`, D.`RegionIDs`)";

		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		$where[]	=	"FA.`Archive` = 'N'";

		$search 	= explode(",","ç,æ,œ,á,é,í,ó,ú,à,è,ì,ò,ù,ä,ë,ï,ö,ü,ÿ,â,ê,î,ô,û,å,ø,Ø,Å,Á,À,Â,Ä,È,É,Ê,Ë,Í,Î,Ï,Ì,Ò,Ó,Ô,Ö,Ú,Ù,Û,Ü,Ÿ,Ç,Æ,Œ"); // Replace the characters listed with the characters listed below
		$replace 	= explode(",","c,ae,oe,a,e,i,o,u,a,e,i,o,u,a,e,i,o,u,y,a,e,i,o,u,a,o,O,A,A,A,A,A,E,E,E,E,I,I,I,I,O,O,O,O,U,U,U,U,Y,C,AE,OE");
		$data		= str_replace($search, $replace, mb_strtolower($data));

		$where[]	=	"(
						(REPLACE(lower(FA.`FaName`),'ã©','e') LIKE '%".$data."%') OR 
						(REPLACE(lower(P.`PlaceName`),'ã©','e') LIKE '%".$data."%') OR
						(REPLACE(lower(D.`DestinationName`),'ã©','e') LIKE '%".$data."%') OR 
						(REPLACE(lower(R.`RegionName`),'ã©','e') LIKE '%".$data."%')
						)";
		$groupby	=	"FA.`FaID`";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);

		$sql	=	"SELECT $select
						FROM $from
						WHERE $where
					";
		
		$this->result = parent::run($sql);

		$data		  = array();
		foreach($this->result as $rvalue){
			$data[$rvalue['FaID']]['FaName']		=	stripslashes($rvalue['FaName']);
			$data[$rvalue['FaID']]['FaFriendlyUrl']	=	$rvalue['FaFriendlyUrl'];
			$data[$rvalue['FaID']]['FaDescription']	=	stripslashes($rvalue['FaDescription']);
			$data[$rvalue['FaID']]['FaLink']		=	$rvalue['FaLink'];
		}	

		return $data;
	}
}