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
	protected $table51	=	"`deals`";
	protected $table52  =	"`deals_prices`";
	protected $table53  =	"`defaultDeposit`";
	protected $table54  = 	"`featured_tours`";
    protected $table55  =   "`terms_conditions_category`";
	protected $table56  =   "`search_keyword_exceptions`";
	protected $table57  =   "`form_type`";
	protected $table58  =   "`form_submissions`";
    protected $table59  =   "`newsletter_subscribers`";
	protected $table60	=	"`payment_history`";
    protected $table61  =   "`blog_posts`";
	protected $table62	=	"`webinar_recordings`";
    protected $table63  =   "`training_resources`";
	protected $table64  =   "`bookings`";
	
	// French Translations
	protected $table6_fr	=	"`fr_tours`";
	protected $table13_fr	=	"`fr_region`";
	protected $table48_fr	=	"`fr_additionalInfo`";
	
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
	
	
	
	public function getRegion($id=NULL, $extra=NULL, $language = NULL) {
		$select[]	=	"*";
		$from		=	"$this->table13";
		if (!empty($language)) {
			if ($language == 'FR') {
				$from	=	"$this->table13_fr";
			}
		}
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
		
		$order[]	=	"`RegionID` ASC";
		
		$select		=	implode(', ',$select);
		// $from		=	implode(', ',$from);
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
				$data[$value['RegionID']]['RegionMetaKeywords']		=	$value['RegionMetaKeywords'];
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
		$order[]		=	"D.`DestinationName` ASC";
		
		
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
				$data[$value['DestinationID']]['DestinationMetaKeywords']		=	$value['DestinationMetaKeywords'];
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
				$data['TourMetaKeywords']				=	$value['TourMetaKeywords'];
				if (!empty($value['RemovedPricingText'])) {
					$data['RemovedPricingText']	=	$value['RemovedPricingText'];
				}
				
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
					$data['Highlights'][$value['HighlightsOrder']]					=	stripslashes($value['HighlightsDescription']);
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
		$depart	=	'';
		if (!isset($priceType))	$priceType	=	'1';

		if ($priceType == 1)	$depart	=	'AND M.`Depart`>NOW()';
		
		$datepricesArray	=	array();
		if (isset($limit))	
			$limit	=	"LIMIT $limit";
		else 
			$limit	=	'';

		$sql		=	"SELECT * from $this->table12 M INNER JOIN $this->table19 L USING (DepID) INNER JOIN $this->table2 C USING (DepartureCountry) WHERE M.`TourID`='$tourID' $depart AND L.`DepartureCountry`='$departureCountry' AND M.`PriceType`='".$priceType."' ORDER by M.`DepID` ASC $limit";
		$results	=	parent::run($sql);

		if(empty(min(array_column($results,'LandCost'))) && empty(max(array_column($results,'LandCost')))) {
			if ($departureCountry != DEFAULT_CURRENCY) {
				$sql		=	"SELECT * FROM $this->table2 C WHERE DepartureCountry = '$departureCountry'";
				$result		=	parent::run($sql)[0];
				$exchange	=	array(
					'Country'	=>	$departureCountry,
					'Name'		=>	$result['CurrencyName'],
					'Code'		=>	$result['CurrencyCode'],
					'Symbol'	=>	$result['CurrencySymbol'],
					'Rate'		=>	$result['ExchangeRate']
				);
				// $departureCountry	=	DEFAULT_CURRENCY;
                $sql		=	"SELECT * from $this->table12 M INNER JOIN $this->table19 L USING (DepID) INNER JOIN $this->table2 C USING (DepartureCountry) WHERE M.`TourID`='$tourID' $depart AND L.`DepartureCountry`='" . DEFAULT_CURRENCY . "' AND M.`PriceType`='".$priceType."' ORDER by M.`DepID` ASC $limit";
			}
            else {
                $departureCountry   =   2;
                $sql		        =	"SELECT * from $this->table12 M INNER JOIN $this->table19 L USING (DepID) INNER JOIN $this->table2 C USING (DepartureCountry) WHERE M.`TourID`='$tourID' $depart AND L.`DepartureCountry`='$departureCountry' AND M.`PriceType`='".$priceType."' ORDER by M.`DepID` ASC $limit";
            }
            $results	=	parent::run($sql);
		}

		if ($priceType == '1') {
			if (count($results) > 0) {
				foreach($results as $rvalue) {
					 
					
					$queryq		=	"SELECT `Discount` from $this->table20 WHERE `DepID`='" . $rvalue['DepID'] . "' AND `DepartureCountry`='" . $rvalue['DepartureCountry'] . "'";
					$resultsq	=	parent::run($queryq);

					if (count($resultsq) > 0)	
						$datepricesArray[$rvalue['Depart']][$departureCountry]['Discount']					=	!empty($exchange['Rate']) ? round(($resultsq[0]['Discount'] * $exchange['Rate']) / 10) * 10 : $resultsq[0]['Discount'];

					$datepricesArray[$rvalue['Depart']][$departureCountry]['DepartureCountry']	=	!empty($exchange['Country']) ? $exchange['Country'] : $rvalue['DepartureCountry'];
					$datepricesArray[$rvalue['Depart']][$departureCountry]['CurrencyCode']		=	!empty($exchange['Code']) ? $exchange['Code'] : $rvalue['CurrencyCode'];
					$datepricesArray[$rvalue['Depart']][$departureCountry]['CurrencyName']		=	!empty($exchange['Name']) ? $exchange['Name'] : $rvalue['CurrencyName'];
					$datepricesArray[$rvalue['Depart']][$departureCountry]['CurrencySymbol']		=	!empty($exchange['Symbol']) ? $exchange['Symbol'] : $rvalue['CurrencySymbol'];

					$datepricesArray[$rvalue['Depart']][$departureCountry]['LandCost']			=	!empty($exchange['Rate']) ? round(($rvalue['LandCost'] * $exchange['Rate']) / 10) * 10 : $rvalue['LandCost'];
					$datepricesArray[$rvalue['Depart']][$departureCountry]['SingleSup']			=	!empty($exchange['Rate']) ? round(($rvalue['SingleSup'] * $exchange['Rate']) / 10) * 10 : $rvalue['SingleSup'];
                    $datepricesArray[$rvalue['Depart']][$departureCountry]['Availability']      =   $rvalue['Availability'];
					$datepricesArray[$rvalue['Depart']][$departureCountry]['Guaranteed']		=	$rvalue['Guaranteed'];
				}
			}
		}
		if($priceType=='2') {
			if(count($results)>0) {
				foreach($results as $rvalue) {
					$queryq	=	"SELECT `Discount` from $this->table20 WHERE `DepID`='".$rvalue['DepID']."' AND `DepartureCountry`='".$rvalue['DepartureCountry']."'";
					$resultsq	=	parent::run($queryq);
					
					$querysq	=	"SELECT `PlaceName` from $this->table15 WHERE `PlaceID`='".$rvalue['StartPlaceID']."'";
					$resultssq	=	parent::run($querysq);

					$queryeq	=	"SELECT `PlaceName` from $this->table15 WHERE `PlaceID`='".$rvalue['EndPlaceID']."'";
					$resultseq	=	parent::run($queryeq);
					
					if(count($resultsq)>0) {
						$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['Discount']	=	$resultsq[0]['Discount'];
					}
					if($rvalue['OptionalExt']=='Y') {
						if(!empty($resultssq[0]['PlaceName'])) { //Custom Start Place
							$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['StartPlace']	=	$resultssq[0]['PlaceName'];
						}
						if(!empty($resultseq[0]['PlaceName'])) { //Custom End Place
							$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['EndPlace']	=	$resultseq[0]['PlaceName'];
						}
					}
					
					$datepricesArray[$rvalue['NameOfCustomPrice']][$departureCountry]['DepartureCountry']	=	!empty($exchange['Country']) ? $exchange['Country'] : $rvalue['DepartureCountry'];
					$datepricesArray[$rvalue['NameOfCustomPrice']][$departureCountry]['CurrencyCode']		=	!empty($exchange['Code']) ? $exchange['Code'] : $rvalue['CurrencyCode'];
					$datepricesArray[$rvalue['NameOfCustomPrice']][$departureCountry]['CurrencyName']		=	!empty($exchange['Name']) ? $exchange['Name'] : $rvalue['CurrencyName'];
					$datepricesArray[$rvalue['NameOfCustomPrice']][$departureCountry]['CurrencySymbol']		=	!empty($exchange['Symbol']) ? $exchange['Symbol'] : $rvalue['CurrencySymbol'];
					$datepricesArray[$rvalue['NameOfCustomPrice']][$departureCountry]['LandCost']			=	!empty($exchange['Rate']) ? round(($rvalue['LandCost'] * $exchange['Rate']) / 10) * 10 : $rvalue['LandCost'];
                    $datepricesArray[$rvalue['NameOfCustomPrice']][$departureCountry]['Availability']       =   $rvalue['Availability'];
				}
			}
		}
		
		/* if (!empty($_GET['TestCountry']) && $departureCountry != 1) {
			debug($datepricesArray);
		} */
		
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
					ORDER BY T.BestSeller ASC, T.`Duration` DESC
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
		if(!$this->SearchKeywordException($data['search'])) {
		$select[]	=	"T.`TourID`";
		$select[]	=	"T.`TourName`";
		$select[]	=	"T.`TourFriendlyUrl`";
		$select[]	=	"T.`TourTypeID`";
		$select[]	=	"T.`BestSeller`";
		if(((isset($data['tripStyle']) && !empty($data['tripStyle'])))) {
			$select[]	=	"TT.`TourTypeName`";
		} else {
			$select[]	=	"(SELECT `TourTypeName` FROM $this->table7 WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`";
		}
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		/* LEFT JOIN $this->table8 H USING (TourID) */
		
		$TourTypeInclude	=	((isset($data['tripStyle']) && !empty($data['tripStyle'])) || (isset($data['search']) && !empty($data['search'])))?"INNER JOIN $this->table7 TT USING (TourTypeID)":'';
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

        if (!isset($_GET['allowArchive'])) {
            $where[]	=	"T.`Archive`='N'";
        }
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
			if(is_array($data['tripStyle'])){
				$temp 	= 	array();
				foreach($data['tripStyle'] as $dvalue){
					$temp[]	=	"TT.`TourTypeName`='".$dvalue."'";
				}
				$temp		=	implode(' OR ', $temp);
				$where[]	=	'(' . $temp .  ')';
			}else{
				$where[]	=	"TT.`TourTypeName`='".$data['tripStyle']."'";
			}
		}
		if(isset($data['search']) && !empty($data['search'])) {
			
			$styleTripExplode	=	explode(' ',$data['search']);
			$extraTripWWhere	=	array();
			foreach($styleTripExplode as $keyTripExplode=>$valueTripExplode) {
				$extraTripWWhere[$keyTripExplode]="(lower(TT.`TourTypeName`) LIKE '%".$valueTripExplode."%')";
				/*if($valueTripExplode=='bubble') {  // November 25 2020 Andrew requests Bubble tours to show ALL tours
					$extraTripWWhere=	array();
					$extraTripWWhere[0]	=	"(lower(TT.`TourTypeName`) LIKE '%".'c'."%')";
					$extraTripWWhere[1]	=	"(lower(TT.`TourTypeName`) LIKE '%".'a'."%')";
					break;
				} */
			}
			$styleTripImplode	=	implode(' OR ',$extraTripWWhere);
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
							(lower(T.`TourID`) LIKE '%".$data['search']."%') OR
							$styleTripImplode
							)";
		}
		
		/* (DD.`DayDescription` LIKE '%".$data['search']."%') OR 
							(DD.`DayHeader` LIKE '%".$data['search']."%') OR  */

		if(isset($data['place']) && !empty($data['place'])){
			$whereForPlaceOriginal		=	"P.`PlaceName` = '".$data['place']."'";
			$whereForPlaceChild			=	"P.`ParentPlaceID` IN (SELECT P.`PlaceID` FROM place AS P WHERE P.`PlaceName` = '".$data['place']."')";
		}
        // Exception for Calgary Rotary Convention
        $where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";
		// Exception for Kauffman Fellows Summit
		$where[]	=	"NOT FIND_IN_SET('39', T.`KeywordTags`)";

		$groupby[]	=	"T.`TourID`";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		$orderby    =   (isset($landingPage) && $landingPage !== NULL)? "T.BestSeller ASC, T.`Duration` DESC" : "T.BestSeller ASC, T.`Duration` ASC";


		if(isset($data['place'])){ //Get tour for place & child place
			
			$sql 	=	"SELECT $select FROM $from WHERE $where AND $whereForPlaceOriginal GROUP BY $groupby UNION SELECT $select FROM $from WHERE $where AND $whereForPlaceChild GROUP BY $groupby";

		}else{ // Other than place
			$sql	=	"SELECT $select
							FROM $from
							WHERE $where
							GROUP BY $groupby
							ORDER BY
								CASE
									WHEN T.`TourName` LIKE '%".$data['search']."%' THEN 1
									ELSE 2
								END,
								CASE
									WHEN DD.`DayDescription` LIKE '%".$data['search']."%' THEN 1
									ELSE 2
								END,
								
							$orderby
					";
		}

		if(isset($_GET['searchadmin'])) echo $sql;

		if(isset($data['search']) && !empty($data['search'])) {
			parent::run("SET NAMES utf8");
		}
		
		$this->result = parent::run($sql);
		$tourSearch	=	array();
		
		if(isset($_GET['searchadmin'])) print_r($this->result);

		if(count($this->result)>0) {
			if(isset($_GET['sqltest'])) print_r($this->result);
			foreach($this->result as $rkey=>$rvalue) {
				
				$priceType		=	($rvalue['TourTypeID']==3 || $rvalue['TourTypeID']==5 || $rvalue['TourTypeID']==6)?2:1;
				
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
				$tourSearch[$rvalue['TourID']]['TourName']			=	isset($data['search']) && !empty($data['search'])?mb_convert_encoding(str_replace("â€“", "&mdash;", $rvalue['TourName']),'ISO-8859-1', 'ISO-8859-1'):$rvalue['TourName'];
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	isset($data['search']) && !empty($data['search'])?mb_convert_encoding ($rvalue['Places'],'ISO-8859-1', 'ISO-8859-1'):$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
				$tourSearch[$rvalue['TourID']]['BestSeller']		=	$rvalue['BestSeller'];
				
				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
				$tourSearch[$rvalue['TourID']]['discountPrice']		=	$discountedStartingFrom;

			}
		}

		return $tourSearch;
		}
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
	
	public function getMenuRegions() {
		$select[]	=	"R.`RegionName`";
		$select[]	=	"R.`RegionID`";
		$select[]	=	"R.`RegionFriendlyUrl`";
		$select[]	=	"D.`DestinationName`";
		$select[]	=	"D.`DestinationID`";
		$select[]	=	"D.`DestinationOrder`";
		$select[]	=	"D.`DestinationFriendlyUrl`";
		
		$from[]		=	" $this->table6 T 
							INNER JOIN `itineraries` IT USING (TourID)
							INNER JOIN `day_description` DD USING (DayCode)
							LEFT JOIN `place` P ON DD.Overnight=P.`PlaceID` 
							LEFT JOIN `destination` D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN `region` R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)";
							
		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"D.`Hidden`='N'";
		$where[]	=	"R.`Hidden`='N'";
							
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
				$dRSearch[$rvalue['RegionID']]['RegionData']['RegionName']				=	$rvalue['RegionName'];
				$dRSearch[$rvalue['RegionID']]['RegionData']['RegionFriendlyUrl']		=	$rvalue['RegionFriendlyUrl'];
				
				$dRSearch[$rvalue['RegionID']]['Destination'][$rvalue['DestinationOrder']]['DestinationName']			=	$rvalue['DestinationName'];
				$dRSearch[$rvalue['RegionID']]['Destination'][$rvalue['DestinationOrder']]['DestinationID']				=	$rvalue['DestinationID'];
				$dRSearch[$rvalue['RegionID']]['Destination'][$rvalue['DestinationOrder']]['DestinationFriendlyUrl']	=	$rvalue['DestinationFriendlyUrl'];
			}
		}
		foreach($dRSearch as $dkey=>$dvalue) {
			$select	=	$where	=	$from	=	array();
			$select[]	=	"KL.`KeywordsLocationsID`";
			$select[]	=	"KL.`KeywordsLocationsName`";
			$select[]	=	"KL.`KeywordsLocationsFriendlyUrl`";
			$select[]	=	"KL.`KeywordLocationMenuType`";
			$select[]	=	"PV.`ProvinceID`";
			$select[]	=	"PV.`ProvinceName`";
			$select[]	=	"PV.`ProvinceFriendlyUrl`";
			$from[]		=	"`region` R 
							LEFT JOIN $this->table49 KL ON FIND_IN_SET(R.`RegionID`,KL.`RegionIDs`)
							LEFT JOIN $this->table46 PV ON R.`RegionID`=PV.`RegionID`
			";
			$where[]	=	"R.`RegionID`='".$dkey."'";	
			$where[]	=	"KL.`Archive`='N'";
			$where[]	=	"PV.`Archive`='N'";
			$where[]	=	"PV.`Hidden`='N'";
								
			$select		=	implode(', ',$select);
			$from		=	implode(', ',$from);
			$where		=	implode(' AND ',$where);
			
			$sql	=	"SELECT $select
						FROM $from
						WHERE $where
						ORDER BY PV.`ProvinceID` ASC, KL.`KeywordsLocationsID` ASC
						";
			$this->result = parent::run($sql);
			if(count($this->result)>0) {
				foreach($this->result as $rkey=>$rvalue) {
					$dRSearch[$dkey]['KeywordLocations'][$rvalue['KeywordLocationMenuType']][$rvalue['KeywordsLocationsID']]['KeywordsLocationsName']			=	$rvalue['KeywordsLocationsName'];
					$dRSearch[$dkey]['KeywordLocations'][$rvalue['KeywordLocationMenuType']][$rvalue['KeywordsLocationsID']]['KeywordsLocationsFriendlyUrl']	=	$rvalue['KeywordsLocationsFriendlyUrl'];
					$dRSearch[$dkey]['Province'][$rvalue['ProvinceID']]['ProvinceName']																			=	$rvalue['ProvinceName'];
					$dRSearch[$dkey]['Province'][$rvalue['ProvinceID']]['ProvinceFriendlyUrl']																	=	$rvalue['ProvinceFriendlyUrl'];
				}
			}
		}
		return $dRSearch;
	}
	
	
	// Show destinations regions that actually has active Tours
	public function getDestinationRegionAvailable($showKeyword=NULL,$showMonth=NULL,$language=NULL, $showKeywordLocation=NULL, $showProvince=NULL) {
		
		if($showKeyword==NULL) $showKeyword=false;
		if($showMonth==NULL) $showMonth=false;
		if($showKeywordLocation==NULL) $showKeywordLocation=false; 
		if($showProvince==NULL) $showProvince=false; 
		
		$select[]	=	"R.`RegionName`";
		$select[]	=	"R.`RegionID`";
		$select[]	=	"R.`RegionFriendlyUrl`";
		$select[]	=	"D.`DestinationName`";
		$select[]	=	"D.`DestinationID`";
		$select[]	=	"D.`DestinationOrder`";
		$select[]	=	"D.`DestinationFriendlyUrl`";
		
		if($showKeywordLocation) {
			$select[]	=	"KL.`KeywordsLocationsID`";
			$select[]	=	"KL.`KeywordsLocationsName`";
			$select[]	=	"KL.`KeywordsLocationsFriendlyUrl`";
		}
		
		if($showProvince) {
			$select[]	=	"PV.`ProvinceID`";
			$select[]	=	"PV.`ProvinceName`";
			$select[]	=	"PV.`ProvinceFriendlyUrl`";
		}
		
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
		
		$showKeywordLocationJoin		=	($showKeywordLocation)?"LEFT JOIN $this->table49 KL ON FIND_IN_SET(R.`RegionID`,KL.`RegionIDs`)":'';
		$showProvinceJoin				=	($showProvince)?"LEFT JOIN $this->table46 PV ON R.`RegionID`=PV.`RegionID`":'';
		
		//INNER JOIN (SELECT P.`DestinationID` as `DestinationID`, IT.`TourID` as `TourID` FROM $this->table17 IT INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID` WHERE `TourID`=IT.`TourID` AND (P.`Archive`='N' OR P.`Archive` IS NULL)) as PC ON PC.`TourID`=T.`TourID`
		
		/*
		INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)				 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
		*/
		
		$regionTable	=	!empty($language) && $language == 'FR' ? $this->table13_fr : $this->table13;

		$from[]		=	"$this->table6 T
							
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)				 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $regionTable R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)				
							$showKeywordJoin
							$showMonthJoin
							$showKeywordLocationJoin
							$showProvinceJoin
		 ";

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"D.`Hidden`='N'";
		$where[]	=	"R.`Hidden`='N'";
		$where[]	=	"(D.`Archive`='N')";
		$where[]	=	"(R.`Archive`='N')";
		$where[]	=	"(P.`Archive`='N')";
		
		if($showProvince) {
			$where[]	=	"(PV.`Archive`='N')";
		}
        if($showKeyword) {
            $where[]    =   "K.`Archive`='N'";
        }
		if($showKeywordLocation) {
			$where[]	=	"(KL.`Archive`='N')";
		}
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
	if(isset($_GET['test0'])) {
			print_r($sql);
			exit();
		}
		$this->result = parent::run($sql);
		$dRSearch	=	array();
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$dRSearch['Menu'][$rvalue['RegionID']]['RegionData']['RegionName']				=	$rvalue['RegionName'];
				$dRSearch['Menu'][$rvalue['RegionID']]['RegionData']['Hidden']					=	$rvalue['Hidden'];
				$dRSearch['Menu'][$rvalue['RegionID']]['RegionData']['RegionFriendlyUrl']		=	$rvalue['RegionFriendlyUrl'];
				
				$dRSearch['Menu'][$rvalue['RegionID']]['Destination'][$rvalue['DestinationOrder']]['DestinationName']			=	$rvalue['DestinationName'];
				$dRSearch['Menu'][$rvalue['RegionID']]['Destination'][$rvalue['DestinationOrder']]['DestinationID']				=	$rvalue['DestinationID'];
				$dRSearch['Menu'][$rvalue['RegionID']]['Destination'][$rvalue['DestinationOrder']]['DestinationFriendlyUrl']	=	$rvalue['DestinationFriendlyUrl'];
				
				if($showKeywordLocation) {
					$dRSearch['Menu'][$rvalue['RegionID']]['KeywordLocations'][$rvalue['KeywordLocationsID']]['KeywordsLocationsName']						=	$rvalue['KeywordsLocationsName'];
					$dRSearch['Menu'][$rvalue['RegionID']]['KeywordLocations'][$rvalue['KeywordLocationsID']]['KeywordsLocationsFriendlyUrl']				=	$rvalue['KeywordsLocationsFriendlyUrl'];
				}
				if($showProvince) {
					$dRSearch['Menu'][$rvalue['RegionID']]['Province'][$rvalue['ProvinceOrder']]['ProvinceName']					=	$rvalue['ProvinceName'];
					$dRSearch['Menu'][$rvalue['RegionID']]['Province'][$rvalue['ProvinceOrder']]['ProvinceFriendlyUrl']				=	$rvalue['ProvinceFriendlyUrl'];
				}
				
				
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
						$dRSearch['Keywords'][$rvalue['KeywordID']]['KeywordName']						=	$rvalue['KeywordName'];
						$dRSearch['Keywords'][$rvalue['KeywordID']]['KeywordFriendlyUrl']				=	$rvalue['KeywordFriendlyUrl'];
						
						$dRSearch['Search'][$rvalue['DestinationName']][$rvalue['KeywordID']]['KeywordName']				=	$rvalue['KeywordName'];
						$dRSearch['Search'][$rvalue['DestinationName']][$rvalue['KeywordID']]['KeywordFriendlyUrl']			=	$rvalue['KeywordFriendlyUrl'];
						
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
		
		
		if(isset($_GET['test1'])) {
			print_r($sql);
			print_r($dRSearch);
			exit();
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
		
		$defaultDepositValue	=	500;
		$saleDepositValue		=	50;
		$overrideEscorted		=	'Y';
		
		/* Grab Deposit */
		$selectD	=	"*";
		$fromD	=	$this->table53;
		$whereD	=	"1";
		
		$sqlD	=	"SELECT $selectD
					FROM $fromD
					WHERE $whereD
					";
		$this->resultD = parent::run($sqlD);

		foreach($this->resultD as $valueD) {
			$defaultDepositValue	=	$valueD['DefaultDepositValue'];
			$saleDepositValue		=	$valueD['SaleDepositValue'];
			$overrideEscorted		=	$valueD['OverrideEscorted'];
		}
		/* Grabbed Deposit */
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$output['TourName']				=	$rvalue['TourName'];
				$output['TourID']	=	$tourID	=	$rvalue['TourID'];
				if($overrideEscorted=='Y') {
					$output['Deposit']						=	$saleDepositValue;
					$output['OriginalDeposit']				=	(!empty($rvalue['Deposit']) || $rvalue['Deposit']!=0)?$rvalue['Deposit']:$defaultDepositValue;
				} else {
					$output['Deposit']				=	(!empty($rvalue['Deposit']) || $rvalue['Deposit']!=0)?$rvalue['Deposit']:$defaultDepositValue;
				}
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
	
	
	public function getDandKBasedOnRegion($id=NULL, $language = NULL) {
		$select[]	=	"D.`DestinationName`";
		$select[]	=	"D.`DestinationID`";
		$select[]	=	"D.`DestinationOrder`";
		$select[]	=	"D.`DestinationFriendlyUrl`";
		$select[]	=	"D.`DestinationShortDescription`";
		$select[]	=	"K.`KeywordID`";
		$select[]	=	"K.`KeywordName`";
		$select[]	=	"K.`KeywordFriendlyUrl`";
		$select[]	=	"K.`KeywordOrder`";
		$select[]	=	"K.`Archive`";
		
		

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
		$where[]	=	"(K.`Archive`='N' OR K.`Archive` IS NULL)";
		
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
            WHERE TCCategory = '1'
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

    public function getTermsConditions() {
        $termsConditions    =   array();
        // Get the list of categories first
        $query      =   "SELECT * FROM $this->table55 WHERE TCCategoryID != '3' ORDER BY TCCategoryID ASC";
        $categories =   parent::run($query);
        // For each category, get their terms and conditions information and store into an array
        if (count($categories) > 0) {
            foreach ($categories as $category) {
                $termsConditions[$category['TCCategory']]   =   array(
                    'ID'            =>  $category['TCCategoryID'],
                    'Description'   =>  $category['TCCategoryDescription'],
                );
                $query  =   "SELECT * FROM $this->table24 WHERE TCCategory = '" . $category['TCCategoryID'] . "' ORDER BY TCOrder ASC";
                $termsConditions[$category['TCCategory']]['TC'] =   parent::run($query);
            }
        }
        return $termsConditions;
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
		$email		=	$data['email'];
		$password	=	$data['password'];
		
		$select[]	=	"`AgentID`";
		$select[]	=	"`AgentName`";
		
		$from[]		=	$this->table31;
		
		$where[]	=	"`Email`='$email'";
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
		//unset($data['Newsletter']);
		//commented out Febuary 25 2020
		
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
				$values[]	=	"'N'";
				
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
	
    public function getFlyerRegions() {
        $query          =   "SELECT region.RegionID, RegionName 
                            FROM region JOIN flyers_materials ON region.RegionID = flyers_materials.RegionID 
                            GROUP BY region.RegionID";
        $this->result   =   parent::run($query);
        if (count($this->result) > 0) {
            $resultData =   array();
            foreach ($this->result as $value) {
                $resultData[$value['RegionID']] =   $value['RegionName'];
            }
            return $resultData;
        }
        return false;
    }

	public function getFlyerList($param = NULL){
		$where = " WHERE `Archive`='n'";
		if($param !== NULL){
			$where .= "AND `RegionID` = '" . $param."'";
		}

		$query = "SELECT `MaterialID`, `MaterialTitle`, `ThumbnailUrl`, `PdfUrl`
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

 			$countResults	=	count($this->result);
			$counter		=	1;
			$output			=	'';
			if(count($this->result)>0) {
				foreach($this->result as $rkey=>$rvalue) {
					$output				.=	$rvalue['PlaceID'];
					if($counter<$countResults) { $output.=','; $counter++;}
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
						WHERE ($where) AND `Archive`='N' AND `AgentGalleryOnly` = 'N'
						GROUP BY `ImageID`
						ORDER BY $order
						";
			
			$this->result = parent::run($sql);
			if(isset($_GET['admintest22'])) echo $sql;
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
		if(isset($data['faID'])) {
			$select	=	$from	=	$where	=	$order	=	array();
			
			$select[]	=	"SQL_CALC_FOUND_ROWS *";
			$from[]		=	"$this->table43 G INNER JOIN $this->table28 FA USING (FaID) ";
			
			$where[]	=	"FA.`FaID`='".$data['faID']."'";
			$where[]	=	"FA.`Archive`='N'";
			$where[]	=	"G.`Archive`='N'";
			
			$order[]	=	"G.`ImageOrder` ASC, `ImageID` ASC";
			
			$select		=	implode(', ',$select);
			$from		=	implode(', ',$from);
			$where		=	implode(' AND ',$where);
			$order		=	(isset($order) && count($order)>0)?implode(', ',$order):'';
			
			$sql	=	"SELECT $select
						FROM $from
						WHERE ($where)
						GROUP BY `ImageID`
						ORDER BY $order
						";
			
			$this->result = parent::run($sql);
			$counter=0;
			if(count($this->result)>0) {
				$data	=	array();
				foreach($this->result as $value) {
					if(!empty($value['FaID']))  {
						$data[$counter]['LargeLink']		=	'featured-activities/'.$value['FaID'].'/large/'.stripslashes($value['Link']);
						$data[$counter]['ThumbnailLink']	=	'featured-activities/'.$value['FaID'].'/thumbnail/'.stripslashes($value['Link']);
					}
					$data[$counter]['Caption']		=	stripslashes($value['Caption']);
					$counter++;
				}
				return $data;
			} else {
				return false;
			}
		}
	}
	
	public function getPopularTripsKeywordLocations($data=NULL, $departureCountryOrigin, $keywordID, $showPopularTripsOnly = false, $tourList = null, $oneDayTours = false){
		/*
			Get tours connected to region, destination, province or place
			Tours must include keywords (if more than one keyword, display tours which contains all keywords)
			As per Andrew 2/18/2020
		*/
        if ($showPopularTripsOnly === true) {
            $sqlpt		=	"SELECT `TourID` FROM $this->table44 WHERE `KeywordsLocationsID`='$keywordID' ORDER BY `TourOrder` ASC";
            $this->resultpt = parent::run($sqlpt);
            
            $tempPTarray	=	$firstArray	=   array();
            
            foreach($this->resultpt as $ptvalue){
                $tempPTarray[]	=	"'" . $ptvalue['TourID'] . "'";
            }

            $select[]	=	"T.`TourID`";
            $select[]	=	"T.`TourName`";
            $select[]	=	"T.`TourFriendlyUrl`";
            $select[]	=	"T.`TourTypeID`";
            $select[]	=	"T.`KeywordTags`";
            $select[]	=	"T.`BestSeller`";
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
            $where[]    =   "T.`TourID` IN (" . implode(", ", $tempPTarray) . ")";
            // Exception to Calgary Rotary Convention Tours
            if (empty($tourList)) {
                $where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";
            }
			// Exception to Kauffman Fellows Summit
			if ($keywordID != '92') {
				$where[]	=	"NOT FIND_IN_SET('39', T.`KeywordTags`)";
			}
            
            if(isset($data['TourType']) && !empty($data['TourType'])){
                $where[]	=	"FIND_IN_SET(T.`TourTypeID`, '".$data['TourType']."')";
            }

            if(isset($data['Region']) && !empty($data['Region'])){
                $option[] = "R.`RegionID` IN (SELECT R.`RegionID` FROM $this->table49 AS KL INNER JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`, KL.`RegionIDs`) WHERE KL.`KeywordsLocationsID` = ".$keywordID." AND KL.`Archive` = 'N')";
            } 	
            if(isset($data['Destination']) && !empty($data['Destination'])){
                $option[] = "D.`DestinationID` IN (SELECT D.`DestinationID` FROM $this->table49 AS KL INNER JOIN $this->table14 AS D ON FIND_IN_SET(D.`DestinationID`, KL.`DestinationIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
            } 	
            if(isset($data['Province']) && !empty($data['Province'])){
                $option[] = "PV.`ProvinceID` IN (SELECT PV.`ProvinceID` FROM $this->table49 AS KL INNER JOIN $this->table46 AS PV ON FIND_IN_SET(PV.`ProvinceID`, KL.`ProvinceIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
            }	
            if(isset($data['Place']) && !empty($data['Place'])){
                $option[] = "P.`PlaceID` IN (SELECT P.`PlaceID` FROM $this->table49 AS KL INNER JOIN $this->table15 AS P ON FIND_IN_SET(P.`PlaceID`, KL.`PlaceIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
            }
            if(isset($data['Keyword']) && !empty($data['Keyword'])){
                // 	$option[] = "FIND_IN_SET(K.`KeywordID`, '".$data['Keyword']."')";
                $keywordData	=	$data['Keyword'];
                $keywordData	=	explode(',', $keywordData);
                foreach($keywordData as $kvalue){
                    $keywordOption[]	=	"FIND_IN_SET('".$kvalue."', T.`KeywordTags`)";
                }

                $keywordOption	=	implode(' AND ', $keywordOption);
                $where[]	=	"( $keywordOption )";
            }			
            
            $groupby[]	=	"T.`TourID`";
            

            $select		=	implode(', ',$select);
            $from		=	implode(', ',$from);
            $where		=	implode(' AND ',$where);
            $option		=	implode(' OR ', $option);
            $groupby	=	implode(', ',$groupby);
            $orderby    =   "T.BestSeller ASC, T.`Duration` DESC";

            $sql		=	"SELECT $select FROM $from WHERE $where AND ($option) GROUP BY $groupby ORDER BY $orderby";
            $this->result = parent::run($sql);

            foreach($this->result as $rkey=>$rvalue){

                $priceType		=	($rvalue['TourTypeID']==3 || $rvalue['TourTypeID']==5 || $rvalue['TourTypeID']==6)?2:1;
                    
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

                $tourSearch[$rvalue['TourID']]['TourName']			=	str_replace("â€“", "&mdash;", $rvalue['TourName']);
                $tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
                $tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
                $tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
                $tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
                $tourSearch[$rvalue['TourID']]['BestSeller']		=	$rvalue['BestSeller'];

                $tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
                $tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
                $tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
                $tourSearch[$rvalue['TourID']]['discountPrice']		=	$discountedStartingFrom;
            }

            return $tourSearch;
        }
        else {
            $select[]	=	"T.`TourID`";
            $select[]	=	"T.`TourName`";
            $select[]	=	"T.`TourFriendlyUrl`";
            $select[]	=	"T.`TourTypeID`";
            $select[]	=	"T.`KeywordTags`";
            $select[]	=	"T.`BestSeller`";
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
            // Exception to Calgary Rotary Convention Tours
            if (empty($tourList)) {
                $where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";
            }
            // Exception to Kauffman Fellows Summit
			if ($keywordID != '92') {
				$where[]	=	"NOT FIND_IN_SET('39', T.`KeywordTags`)";
			}
            if(isset($data['TourType']) && !empty($data['TourType'])){
                $where[]	=	"FIND_IN_SET(T.`TourTypeID`, '".$data['TourType']."')";
            }

            if ($keywordID != '89') { //sarab: wrapped this in if condition for keyword 89
				if(isset($data['Region']) && !empty($data['Region'])){
					if ($oneDayTours) {
						$option[] = "R.`RegionID` IS NULL";
					}
					else {
						$option[] = "R.`RegionID` IN (SELECT R.`RegionID` FROM $this->table49 AS KL INNER JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`, KL.`RegionIDs`) WHERE KL.`KeywordsLocationsID` = ".$keywordID." AND KL.`Archive` = 'N')";
					}
				} 	
			}
            
            if(isset($data['Destination']) && !empty($data['Destination'])){
                $option[] = "D.`DestinationID` IN (SELECT D.`DestinationID` FROM $this->table49 AS KL INNER JOIN $this->table14 AS D ON FIND_IN_SET(D.`DestinationID`, KL.`DestinationIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
            } 	
            if(isset($data['Province']) && !empty($data['Province'])){
                $option[] = "PV.`ProvinceID` IN (SELECT PV.`ProvinceID` FROM $this->table49 AS KL INNER JOIN $this->table46 AS PV ON FIND_IN_SET(PV.`ProvinceID`, KL.`ProvinceIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
            }	
            if(isset($data['Place']) && !empty($data['Place'])){
                $option[] = "P.`PlaceID` IN (SELECT P.`PlaceID` FROM $this->table49 AS KL INNER JOIN $this->table15 AS P ON FIND_IN_SET(P.`PlaceID`, KL.`PlaceIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
            }
        
            
            if(isset($data['Keyword']) && !empty($data['Keyword'])){
                // 	$option[] = "FIND_IN_SET(K.`KeywordID`, '".$data['Keyword']."')";
                $keywordData	=	$data['Keyword'];
                $keywordData	=	explode(',', $keywordData);
                foreach($keywordData as $kvalue){
                    $keywordOption[]	=	"FIND_IN_SET('".$kvalue."', T.`KeywordTags`)";
                }

                $keywordOption	=	implode(' AND ', $keywordOption);
                $where[]	=	"( $keywordOption )";
            }
            
            
            if (!empty($tourList)) {
                $where[]    =   "T.TourID IN (" . implode(',', $tourList) . ")";
            }
            
            $groupby[]	=	"T.`TourID`";
            

            $select		=	implode(', ',$select);
            $from		=	implode(', ',$from);
            $where		=	implode(' AND ',$where);
            $option		=	!empty($option) ? implode(' OR ', $option) : '1';
            $groupby	=	implode(', ',$groupby);
            $orderby    =   "T.BestSeller ASC, T.`Duration` DESC";

            $sql		=	"SELECT $select FROM $from WHERE $where AND ($option) GROUP BY $groupby ORDER BY $orderby";
			if (isset($_GET['kieffertest'])) debug($sql);

            $this->result = parent::run($sql);

            if(isset($_GET['sqltestk'])){ echo $sql."<br /><br />"; }
            
            // select Popular Trip
            $sqlpt		=	"SELECT `TourID` FROM $this->table44 WHERE `KeywordsLocationsID`='$keywordID' ORDER BY `TourOrder` ASC";
            $this->resultpt = parent::run($sqlpt);
            
            $tourSearch =	 $tempPTarray	=	$firstArray	=	$finaloutput	=	array();
            
            foreach($this->resultpt as $ptvalue){
                $tempPTarray[]	=	$ptvalue['TourID'];
            }
            
            
            foreach($this->result as $rkey=>$rvalue){

                $priceType		=	($rvalue['TourTypeID']==3 || $rvalue['TourTypeID']==5 || $rvalue['TourTypeID']==6)?2:1;
                    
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

                $tourSearch[$rvalue['TourID']]['TourName']			=	str_replace("â€“", "&mdash;", $rvalue['TourName']);
                $tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
                $tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
                $tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
                $tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
                $tourSearch[$rvalue['TourID']]['BestSeller']		=	$rvalue['BestSeller'];

                $tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
                $tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
                $tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
                $tourSearch[$rvalue['TourID']]['discountPrice']		=	$discountedStartingFrom;
                
            }
            foreach($tempPTarray as $tvalue) {
                if(isset($tourSearch[$tvalue])) {
                    $firstArray[$tvalue]	=	$tourSearch[$tvalue];
                    unset($tourSearch[$tvalue]);
                }
            }
            return array_merge($firstArray, $tourSearch);
        }
	}

	public function getPopularTrips($data = NULL, $departureCountryOrigin, $type = NULL, $language = NULL){
		$select[]	=	"PT.`RegionID`, PT.`DestinationID`, PT.`PlaceID`, PT.`TourID`, PT.`TourOrder`, T.`TourName`, T.`TourFriendlyUrl`, T.`TourTypeID`, T.`BestSeller`";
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
		
		$tours_from			=	$this->table6;
		if (!empty($language)) {
			if ($language == 'FR') {
				$tours_from	=	$this->table6_fr;
			}
		}

		$from[]	=	"$this->table44 AS PT
					$TourTypeInclude
					INNER JOIN $tours_from AS T USING (TourID)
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
			
			// $where[]	=	"R.`RegionName`='".$data['region']."'";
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
				$where[]	=	"PT.`PlaceID` = $type";
			}
		}else if(isset($data['destinations']) && !empty($data['destinations'])){
			if($type !== null){
				$currentType	=	"PT.`destinationID`";
				$currentTypeID	=	implode(",", $type);
				$where[]		=	$currentType . " IN (" . $currentTypeID . ")";
			}
		}
		
		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
        // Exception to Calgary Rotary Convention Tours
        $where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";
		// Exception to Kauffman Fellows Summit
		$where[]	=	"NOT FIND_IN_SET('39', T.`KeywordTags`)";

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
				/* if (!empty($data['place'])) {
					if ($rvalue['PlaceID'] == $type) {
						$tourSearch['Main'][$rvalue['TourOrder']]['TourID']				=	$rvalue['TourID'];
						$tourSearch['Main'][$rvalue['TourOrder']]['TourName']			=	$rvalue['TourName'];
						$tourSearch['Main'][$rvalue['TourOrder']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
						$tourSearch['Main'][$rvalue['TourOrder']]['Months']				=	$rvalue['Months'];
						$tourSearch['Main'][$rvalue['TourOrder']]['Places']				=	$rvalue['Places'];
						$tourSearch['Main'][$rvalue['TourOrder']]['TourTypeName']		=	$rvalue['TourTypeName'];
						$tourSearch['Main'][$rvalue['TourOrder']]['PlaceID']			=	$rvalue['PlaceID'];
	
						$tourSearch['Main'][$rvalue['TourOrder']]['price']				=	$startingFrom;
						$tourSearch['Main'][$rvalue['TourOrder']]['currencyCode']		=	$currencyCode;
						$tourSearch['Main'][$rvalue['TourOrder']]['currencySymbol']		=	$currencySymbol;
					}
					else {
						$tourSearch['Other'][$rvalue['TourID']]['TourName']				=	$rvalue['TourName'];
						$tourSearch['Other'][$rvalue['TourID']]['TourFriendlyUrl']		=	$rvalue['TourFriendlyUrl'];
						$tourSearch['Other'][$rvalue['TourID']]['Months']				=	$rvalue['Months'];
						$tourSearch['Other'][$rvalue['TourID']]['Places']				=	$rvalue['Places'];
						$tourSearch['Other'][$rvalue['TourID']]['TourTypeName']			=	$rvalue['TourTypeName'];
						$tourSearch['Other'][$rvalue['TourID']]['PlaceID']				=	$rvalue['PlaceID'];
	
						$tourSearch['Other'][$rvalue['TourID']]['price']				=	$startingFrom;
						$tourSearch['Other'][$rvalue['TourID']]['currencyCode']			=	$currencyCode;
						$tourSearch['Other'][$rvalue['TourID']]['currencySymbol']		=	$currencySymbol;
					}
				} */
				$tourSearch[$rvalue['TourID']]['TourName']			=	$rvalue['TourName'];
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
				$tourSearch[$rvalue['TourID']]['BestSeller']		=	$rvalue['BestSeller'];
				
				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
			}
		}
		return $tourSearch;
	}

	public function getPopularTripsByProvince($data = NULL, $departureCountryOrigin, $type= NULL){
		$select[]	=	"PT.`RegionID`, PT.`DestinationID`, PT.`TourID`, PT.`TourOrder`, T.`TourName`, T.`TourFriendlyUrl`, T.`TourTypeID`, T.`BestSeller`";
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
        // Exception for Calgary Rotary Convention
        $where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";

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
				$tourSearch[$rvalue['TourID']]['BestSeller']		=	$rvalue['BestSeller'];
				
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
		$select[]	=	"T.`BestSeller`";
		$select[]	=	"T.`Duration`";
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
        // Exception for Calgary Rotary Convention
        $where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";
		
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
		$orderby    =   (isset($landingPage) && $landingPage !== NULL)? "T.BestSeller ASC, T.`Duration` DESC" : "T.BestSeller ASC, T.`Duration` ASC";
		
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
				$tourSearch[$rvalue['TourID']]['TourName']			=	str_replace("â€“", "&mdash;", $rvalue['TourName']);
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
				$tourSearch[$rvalue['TourID']]['BestSeller']		=	$rvalue['BestSeller'];
				$tourSearch[$rvalue['TourID']]['Duration']			=	$rvalue['Duration'];

				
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
		$where[]	=	"K.`Archive`='N'";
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
		$select[]	=	"D.`DestinationName`, R.`RegionName`, AV.`VideoName`, AV.`VideoUrl`, AV.`AgentVideoID`";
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
				$output[$rvalue['RegionName']][$destinationName][$rkey]['AgentVideoID']	=		$rvalue['AgentVideoID'];
			}
		}
		return $output;
	}

	public function getAgentGallery($id = NULL){
		//Get all Images into region - destination level
		$select[]	=	"*, IG.`TourID` AS TID, IG.`PlaceID` AS PID, IG.`DestinationID` AS DID, IG.`RegionID` AS RID";

		$from[]		=	"$this->table43 AS IG
							LEFT JOIN $this->table6 AS T ON IG.`TourID` = T.`TourID`
							LEFT JOIN $this->table15 AS P USING (PlaceID)
							LEFT JOIN $this->table14 AS D ON D.`DestinationID` = IG.`DestinationID`
							LEFT JOIN $this->table13 AS R ON R.`RegionID` = IG.`RegionID`
						";

		$where[]	=	"IG.`Archive` = 'N'";
		$where[]	=	"IG.`AgentGalleryOnly` = 'Y'";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";

		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);

		$sql	=	"SELECT $select
						FROM $from
						WHERE $where
						ORDER BY IG.`ImageOrder`
					";

		if(isset($_GET['sqltest'])) echo $sql;
		$this->result = parent::run($sql);
		$output = array();
		if(count($this->result)>0){
			foreach($this->result as $rkey=>$rvalue){
				if(isset($rvalue['RID']) && !empty($rvalue['RID'])){ //region level content
					$output[$rvalue['RegionName']]['region'][$rkey]['Link']			=	$rvalue['Link'];
					$output[$rvalue['RegionName']]['region'][$rkey]['Caption']		=	$rvalue['Caption'];
					$output[$rvalue['RegionName']]['region'][$rkey]['ImageCredit']	=	$rvalue['ImageCredit'];
					$output[$rvalue['RegionName']]['region'][$rkey]['ImageID']		=	$rvalue['ImageID'];
					$output[$rvalue['RegionName']]['region'][$rkey]['RegionID']		=	$rvalue['RID'];

				}else if(isset($rvalue['DID']) && !empty($rvalue['DID'])){ //destination level content
					$sql2	=	"SELECT R.`RegionID`, R.`RegionName` 
									FROM $this->table14 AS D
									INNER JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`, D.`RegionIDs`)
									WHERE (R.`Archive` = 'N' OR R.`Archive` IS NULL) 
										AND D.`DestinationID` = '".$rvalue['DID']."'";
					
					$result2 = parent::run($sql2);

					if(count($result2) > 0){
						//get the first item of arr
						$result2	=	$result2[0];

						$output[$result2['RegionName']][$rvalue['DestinationName']][$rkey]['Link']			=	$rvalue['Link'];
						$output[$result2['RegionName']][$rvalue['DestinationName']][$rkey]['Caption']		=	$rvalue['Caption'];
						$output[$result2['RegionName']][$rvalue['DestinationName']][$rkey]['ImageCredit']	=	$rvalue['ImageCredit'];
						$output[$result2['RegionName']][$rvalue['DestinationName']][$rkey]['ImageID']		=	$rvalue['ImageID'];
						$output[$result2['RegionName']][$rvalue['DestinationName']][$rkey]['DestinationID']	=	$rvalue['DID'];
					}
				}else if(isset($rvalue['PID']) && !empty($rvalue['PID'])) { //place level content
					$sql2	=	"SELECT R.`RegionID`, R.`RegionName`, D.`DestinationID`, D.`DestinationName`
									FROM $this->table15 AS P
									INNER JOIN $this->table14 AS D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`)
									INNER JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`, D.`RegionIDs`)
									WHERE (D.`Archive` = 'N' OR D.`Archive` IS NULL) 
										AND (R.`Archive` = 'N' OR R.`Archive` IS NULL) 
										AND  P.`PlaceID` = '".$rvalue['PID']."'";
					
					$result2 = parent::run($sql2);

					if(count($result2) > 0){
						//get the first item of arr
						$result2	=	$result2[0];

						$output[$result2['RegionName']][$result2['DestinationName']][$rkey]['Link']		=	$rvalue['Link'];
						$output[$result2['RegionName']][$result2['DestinationName']][$rkey]['Caption']	=	$rvalue['Caption'];
						$output[$result2['RegionName']][$result2['DestinationName']][$rkey]['ImageCredit']	=	$rvalue['ImageCredit'];
						$output[$result2['RegionName']][$result2['DestinationName']][$rkey]['ImageID']		=	$rvalue['ImageID'];
						$output[$result2['RegionName']][$result2['DestinationName']][$rkey]['PlaceID']	=	$rvalue['PID'];
					}
				}else if(isset($rvalue['TID']) && !empty($rvalue['TID'])){ //tour level content
					$sql2	=	"SELECT R.`RegionID`, R.`RegionName`, D.`DestinationID`, D.`DestinationName`
									FROM $this->table6 AS T
										INNER JOIN $this->table17 IT USING (TourID)
										INNER JOIN $this->table18 DD USING (DayCode)
										INNER JOIN $this->table15 P ON DD.`Overnight` = P.`PlaceID`
										INNER JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`)
										INNER JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`, D.`RegionIDs`)
									WHERE (D.`Archive` = 'N' OR D.`Archive` IS NULL) 
										AND (R.`Archive` = 'N' OR R.`Archive` IS NULL) 
										AND (P.`Archive`='N' OR P.`Archive` IS NULL)
										AND T.`Archive` = 'N'
										AND T.`TourID` = '".$rvalue['TID']."'";
					
					$result2 = parent::run($sql2);

					if(count($result2) > 0){
						//get the first item of arr
						$result2	=	$result2[0];
						$output[$result2['RegionName']][$result2['DestinationName']][$rkey]['Link']		=	$rvalue['Link'];
						$output[$result2['RegionName']][$result2['DestinationName']][$rkey]['Caption']	=	$rvalue['Caption'];
						$output[$result2['RegionName']][$result2['DestinationName']][$rkey]['ImageCredit']	=	$rvalue['ImageCredit'];
						$output[$result2['RegionName']][$result2['DestinationName']][$rkey]['ImageID']		=	$rvalue['ImageID'];
						$output[$result2['RegionName']][$result2['DestinationName']][$rkey]['TourID']	=	$rvalue['TID'];
					}
				}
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

	public function getAdditionalInfo($id, $currentPage, $language = NULL){

		if($currentPage == "province")	$attrName 	= 	"`ProvinceID`";
		else if($currentPage == "destination") 	$attrName	= 	"`DestinationID`";
		else if($currentPage == "region")	$attrName 	= 	"`RegionID`";
		else if($currentPage == "place") $attrName	=	"`PlaceID`";

		$from	=	$this->table48;
		if (!empty($language)) {
			if ($language == 'FR') {
				$from	=	$this->table48_fr;
			}
		}

		$sql	=	"SELECT * FROM $from WHERE $attrName = '$id' ORDER BY `AdditionalInfoID` ASC";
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
							LEFT JOIN $this->table14 AS D ON (P.`DestinationID` = D.`DestinationID` OR FIND_IN_SET(D.`DestinationID`,  P.`DestinationIDs`))
							LEFT JOIN $this->table46 AS PV ON P.`ProvinceID` = PV.`ProvinceID`
							LEFT JOIN $this->table13 R ON (FIND_IN_SET(R.`RegionID`,D.`RegionIDs`) OR R.`RegionID` = PV.`RegionID`)";
		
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
						LEFT JOIN $this->table14 D ON (FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) OR D.`DestinationID` = P.`DestinationID`)
						LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)	
						LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)";

		if(isset($id)) $where[]		=	"P.`PlaceID`='$id'";
		else $where[]				=	"1";

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		$where[]	=	"(K.`Archive`='N' OR K.`Archive` IS NULL)";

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

    public function getPlacesAvailable() {
        $select[]   =   "P.`PlaceName`";
        $select[]   =   "P.`PlaceID`";
        $select[]   =   "P.`PlaceFriendlyUrl`";

        $from[]     =   "$this->table6 T 
                        INNER JOIN $this->table17 IT USING (TourID) 
                        INNER JOIN $this->table18 DD USING (DayCode)
                        LEFT JOIN $this->table15 P ON DD.Overnight = P.`PlaceID`";
        
        $where[]    =   "T.`Archive` = 'N'";
        $where[]    =   "P.`Archive` = 'N'";
        $where[]    =   "P.`Hidden` = 'N'";

        $select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);

		$sql	=	"SELECT $select
					FROM $from
					WHERE $where ";

		$this->result = parent::run($sql);

        $data   =   array();
        foreach ($this->result as $value) {
            $data[$value['PlaceID']]['PlaceName']           =   $value['PlaceName'];
            $data[$value['PlaceID']]['PlaceFriendlyUrl']    =   $value['PlaceFriendlyUrl'];
        }

        return $data;
    }
    public function getKeywordsLocationsAvailable() {
        $select[]   =   "KL.`KeywordsLocationsName`";
        $select[]   =   "KL.`KeywordsLocationsID`";
        $select[]   =   "KL.`KeywordsLocationsFriendlyUrl`";

        /* $from[]     =   "$this->table6 T 
                        INNER JOIN $this->table17 IT USING (TourID) 
                        INNER JOIN $this->table18 DD USING (DayCode) 
                        LEFT JOIN $this->table15 P ON DD.Overnight = P.`PlaceID` 
                        LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
                        LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)"; */
        $from[]     =   "$this->table49 KL";

        $where[]    =   "KL.`Archive` = 'N'";

        $select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);

		$sql	=	"SELECT $select
					FROM $from
					WHERE $where ";

		$this->result = parent::run($sql);

        $data   =   array();
        foreach ($this->result as $value) {
            $data[$value['KeywordsLocationsID']]['KeywordsLocationsName']           =   $value['KeywordsLocationsName'];
            $data[$value['KeywordsLocationsID']]['KeywordsLocationsFriendlyUrl']    =   $value['KeywordsLocationsFriendlyUrl'];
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

	public function getStaticPages2(){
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
			$data[$rvalue['KeywordsLocationsID']]['TourTypeIDs']						=	$rvalue['TourTypeIDs'];
			$data[$rvalue['KeywordsLocationsID']]['ProvinceIDs']						=	$rvalue['ProvinceIDs'];
			$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsGoogleMap']			=	$rvalue['KeywordsLocationsGoogleMap'];
			$data[$rvalue['KeywordsLocationsID']]['KeywordsLocationsGoogleMapCheck']	=	$rvalue['KeywordsLocationsGoogleMapCheck'];
			$data[$rvalue['KeywordsLocationsID']]['HideFromSimilarTours']				=	$rvalue['HideFromSimilarTours'];
			$data[$rvalue['KeywordsLocationsID']]['HideFromSearch']						=	$rvalue['HideFromSearch'];
            $data[$rvalue['KeywordsLocationsID']]['ShowPopularTripsOnly']               =   $rvalue['ShowPopularTripsOnly'];
		}

		return $data;
	}

	public function searchToursForKeyword($data=NULL, $departureCountryOrigin, $keywordID){
		/*
			Get tours connected to region, destination, province or place
			Tours must include keywords (if more than one keyword, display tours which contains all keywords)
			As per Andrew 2/18/2020
		*/
		$select[]	=	"T.`TourID`";
		$select[]	=	"T.`TourName`";
		$select[]	=	"T.`TourFriendlyUrl`";
		$select[]	=	"T.`TourTypeID`";
		$select[]	=	"T.`KeywordTags`";
		$select[]	=	"T.`BestSeller`";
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
        // Exception for Calgary Rotary Convention
        $where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";
		
		if(isset($data['TourType']) && !empty($data['TourType'])){
			$where[]	=	"FIND_IN_SET(T.`TourTypeID`, '".$data['TourType']."')";
		}

		if(isset($data['Region']) && !empty($data['Region'])){
			$option[] = "R.`RegionID` IN (SELECT R.`RegionID` FROM $this->table49 AS KL INNER JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`, KL.`RegionIDs`) WHERE KL.`KeywordsLocationsID` = ".$keywordID." AND KL.`Archive` = 'N')";
		} 	
		if(isset($data['Destination']) && !empty($data['Destination'])){
			$option[] = "D.`DestinationID` IN (SELECT D.`DestinationID` FROM $this->table49 AS KL INNER JOIN $this->table14 AS D ON FIND_IN_SET(D.`DestinationID`, KL.`DestinationIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
		} 	
		if(isset($data['Province']) && !empty($data['Province'])){
			$option[] = "PV.`ProvinceID` IN (SELECT PV.`ProvinceID` FROM $this->table49 AS KL INNER JOIN $this->table46 AS PV ON FIND_IN_SET(PV.`ProvinceID`, KL.`ProvinceIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
		}	
		if(isset($data['Place']) && !empty($data['Place'])){
			$option[] = "P.`PlaceID` IN (SELECT P.`PlaceID` FROM $this->table49 AS KL INNER JOIN $this->table15 AS P ON FIND_IN_SET(P.`PlaceID`, KL.`PlaceIDs`) WHERE KL.`KeywordsLocationsID` = " .$keywordID. " AND KL.`Archive` = 'N')";
		}
		if(isset($data['Keyword']) && !empty($data['Keyword'])){
			// 	$option[] = "FIND_IN_SET(K.`KeywordID`, '".$data['Keyword']."')";
			$keywordData	=	$data['Keyword'];
			$keywordData	=	explode(',', $keywordData);
			foreach($keywordData as $kvalue){
				$keywordOption[]	=	"FIND_IN_SET('".$kvalue."', T.`KeywordTags`)";
			}

			$keywordOption	=	implode(' AND ', $keywordOption);
			$where[]	=	"( $keywordOption )";
		}			
		
		$groupby[]	=	"T.`TourID`";
		

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$option		=	implode(' OR ', $option);
		$groupby	=	implode(', ',$groupby);
		$orderby    =   "T.BestSeller ASC, T.`Duration` DESC";

		$sql		=	"SELECT $select FROM $from WHERE $where AND ($option) GROUP BY $groupby ORDER BY $orderby";

		$this->result = parent::run($sql);

		if(isset($_GET['sqltestk'])){ echo $sql; }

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

			$tourSearch[$rvalue['TourID']]['TourName']			=	str_replace("â€“", "&mdash;", $rvalue['TourName']);
			$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
			$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
			$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
			$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
			$tourSearch[$rvalue['TourID']]['BestSeller']		=	$rvalue['BestSeller'];
			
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
		$where[]	=	"KL.`HideFromSimilarTours` = 'N'";
		if(isset($param['CurrentKeywordsLocations'])){
			$where[]	=	" NOT KL.`KeywordsLocationsFriendlyUrl` = '".$param['CurrentKeywordsLocations']."'";
		}

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);

		$sql		=	"SELECT $select FROM $from WHERE $where";
		$this->result = parent::run($sql);

		if(isset($_GET['sqltest'])){
			print_r($this->result);
		}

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

	public function searchFeaturedActivities($data = NULL, $ifplace = NULL){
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


		if(isset($ifplace) && !empty($ifplace)){
			$where[]	=	"(P.`ParentPlaceID`  IN (SELECT P.`PlaceID` FROM place AS P WHERE P.`PlaceName` = '".$data."') OR P.`PlaceName` = '".$data."')";
		}else{
			$where[]	=	"(
				(REPLACE(lower(FA.`FaName`),'ã©','e') LIKE '%".$data."%') OR 
				(REPLACE(lower(P.`PlaceName`),'ã©','e') LIKE '%".$data."%') OR
				(REPLACE(lower(D.`DestinationName`),'ã©','e') LIKE '%".$data."%') OR 
				(REPLACE(lower(R.`RegionName`),'ã©','e') LIKE '%".$data."%')
				)";
		}

		$groupby	=	"FA.`FaID`";
		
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

		$data		  = array();
		foreach($this->result as $rvalue){
			$data[$rvalue['FaID']]['FaName']		=	stripslashes($rvalue['FaName']);
			$data[$rvalue['FaID']]['FaFriendlyUrl']	=	$rvalue['FaFriendlyUrl'];
			$data[$rvalue['FaID']]['FaDescription']	=	stripslashes($rvalue['FaDescription']);
			$data[$rvalue['FaID']]['FaLink']		=	$rvalue['FaLink'];
		}	

		return $data;
	}
	public function getDeals($data) {
		$select[]	=	"D.`DealsID`, D.`DealsName`, D.`ExpiryDate`, DP.`DealPricesID`, DP.`DepartureCountry`, DP.`LandCost`, DE.`DestinationID`";
		$from[]		=	"$this->table51 D 
							LEFT JOIN $this->table52 DP USING (DealsID)
							LEFT JOIN $this->table13 R ON R.`RegionID` = D.`RegionID`
							LEFT JOIN $this->table14 DE ON DE.`DestinationID` = D.`DestinationID`
							LEFT JOIN $this->table46 PV ON PV.`ProvinceID` = D.`ProvinceID`
							LEFT JOIN $this->table15 P ON P.`PlaceID` = D.`PlaceID`
							LEFT JOIN $this->table11 K ON K.`KeywordID` = D.`KeywordID`
							LEFT JOIN $this->table6 T ON T.`TourID` = D.`TourID`
						";
		
		if(isset($data['TourID']) && !empty($data['TourID'])) {
			$where[]	=	"D.`TourID` = '".$data['TourID']."'";

			//Region
			$where[]	=	"R.`RegionID` IN (SELECT R2.`RegionID` 
												FROM $this->table6 T2
												INNER JOIN $this->table17 IT USING (TourID)
												INNER JOIN $this->table18 DD USING (DayCode)
												INNER JOIN $this->table15 P2 ON DD.`Overnight` = P2.`PlaceID`
												INNER JOIN $this->table14 D2 ON FIND_IN_SET(D2.`DestinationID`, P2.`DestinationIDs`)
												INNER JOIN $this->table13 R2 ON FIND_IN_SET(R2.`RegionID`, D2.`RegionIDs`)
												WHERE T2.`TourID` = '" . $data['TourID'] . "')";

			//Destination
			$where[]	=	"DE.`DestinationID` IN (SELECT D2.`DestinationID` 
												FROM $this->table6 T2
												INNER JOIN $this->table17 IT USING (TourID)
												INNER JOIN $this->table18 DD USING (DayCode)
												INNER JOIN $this->table15 P2 ON DD.`Overnight` = P2.`PlaceID`
												INNER JOIN $this->table14 D2 ON FIND_IN_SET(D2.`DestinationID`, P2.`DestinationIDs`)
												WHERE T2.`TourID` = '" . $data['TourID'] . "')";

			//Province
			$where[]	=	"PV.`ProvinceID` IN (SELECT PV2.`ProvinceID` 
												FROM $this->table6 T2
												INNER JOIN $this->table17 IT USING (TourID)
												INNER JOIN $this->table18 DD USING (DayCode)
												INNER JOIN $this->table15 P2 ON DD.`Overnight` = P2.`PlaceID`
												INNER JOIN $this->table46 PV2 ON PV2.`ProvinceID` = P2.`ProvinceID`
												WHERE T2.`TourID` = '" . $data['TourID'] . "')";
			//Place
			$where[]	=	"P.`PlaceID` IN (SELECT P2.`PlaceID` 
												FROM $this->table6 T2
												INNER JOIN $this->table17 IT USING (TourID)
												INNER JOIN $this->table18 DD USING (DayCode)
												INNER JOIN $this->table15 P2 ON DD.`Overnight` = P2.`PlaceID`
												WHERE T2.`TourID` = '" . $data['TourID'] . "')";

			//Keyword
		}

		if(isset($data['CountryID']) && !empty($data['CountryID'])) {
			$where[]	=	"D.`CountryID` = '".$data['CountryID']."'";
		}

		$where2	=	" AND D.`ExpiryDate` > NOW()";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' OR ',$where);

		$sql	=	"SELECT $select
					FROM $from
					WHERE
					D.`Archive` = 'N' AND 
					($where)
					$where2
					ORDER BY `DealsID` ASC";

		$this->result = parent::run($sql);
	
		$data = array();
		foreach($this->result as $rvalue){
			$data[$rvalue['DealsID']]['DealsName']	=	($rvalue['DealsName'])? $rvalue['DealsName'] : null;
			$data[$rvalue['DealsID']]['ExpiryDate']	=	($rvalue['ExpiryDate'])? date('Y-m-d', strtotime($rvalue['ExpiryDate'])) : NULL;
			$data[$rvalue['DealsID']]['Image']		=	$rvalue['DealsID'].".jpg";
			
			if(isset($rvalue['DealPricesID'])){
				$data[$rvalue['DealsID']]['Prices'][$rvalue['DepartureCountry']]	=	$rvalue['LandCost'];
			}
		}

		return $data;
	}

	public function getCountries(){
		$sql	=	"SELECT * FROM $this->table36";
		$this->result = parent::run($sql);
		return $this->result;
	}
	
	public function getDefaultDeposit() {
		
		$outputData	=	array();
		
		$select[]	=	"*";
		$from[]		=	$this->table53;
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
				$outputData['DefaultDepositValue']	=	$value['DefaultDepositValue'];
				$outputData['SaleDepositValue']		=	$value['SaleDepositValue'];
				$outputData['OverrideEscorted']		=	$value['OverrideEscorted'];
				$outputData['CustomAddonPricenote']	=	$value['CustomAddonPricenote'];
				$outputData['OverrideCustom']		=	$value['OverrideCustom'];
			}
		}
		return $outputData;
	}

	public function getKeywords() {
		$outputData		=	array();
		$this->result	=	parent::selectAll($this->table11);
		if (count($this->result) > 0) {
			foreach ($this->result as $value) {
				$outputData[$value['KeywordID']]	=	strtolower($value['KeywordName']);
			}
		}
		return $outputData;
	}

	public function getKeywordsLocations($params = NULL) {
		$outputData	=	$where	=	array();
		$where[]		=	"Archive = 'N'";
		if(isset($params['HideFromSearch'])) {
			$where[]		=	"HideFromSearch = '".$params['HideFromSearch']."'";
		}
		$where		=	implode(' AND ',$where);
		$this->result	=	parent::run("SELECT * from $this->table49 WHERE $where");
		if (count($this->result) > 0) {
			foreach ($this->result as $value) {
				$outputData[$value['KeywordsLocationsFriendlyUrl']]	=	strtolower($value['KeywordsLocationsName']);
			}
		}
		return $outputData;
	}

	public function getFeaturedTours($departureCountryOrigin) {
		$select		=	array(
			'FT.TourID',
			'FT.TourOrder',
			'T.TourName',
			'T.TourFriendlyUrl',
			'T.TourTypeID',
			"(SELECT TourTypeName FROM $this->table7 WHERE TourTypeID = T.TourTypeID) as TourTypeName",
			"(SELECT GROUP_CONCAT(MT.Month ORDER BY MT.MonthID SEPARATOR ',') FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.MonthID, TS.MonthsOfTravel) WHERE TS.TourID = T.TourID) as Months",
			"(SELECT GROUP_CONCAT(DISTINCT P.PlaceName ORDER BY P.PlaceName ASC SEPARATOR ', ') FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN place P on (DD.Overnight = P.PlaceID) WHERE TourID = T.TourID) as Places"
		);
		$from		=	$this->table54 . " FT";
		$innerJoin	=	array(
			$this->table6 . " T"	=>	"USING (TourID)",
			$this->table17 . " IT"	=>	"USING (TourID)",
			$this->table18 . " DD"	=>	"USING (DayCode)"
		);
		$leftJoin	=	array(
			$this->table15 . " P"	=>	"ON DD.Overnight = P.PlaceID"
		);
		$where		=	array(
			"T.Archive = 'N'",
			"(P.Archive = 'N' OR P.Archive IS NULL)"
		);
		$group		=	array(
			"T.TourID"
		);
		$order		=	array(
			"FT.TourOrder ASC"
		);
		$sql	=	"SELECT " . implode(", ", $select) . " FROM $from";
		foreach ($innerJoin as $key => $value) {
			$sql .= " INNER JOIN $key $value";
		}
		foreach ($leftJoin as $key => $value) {
			$sql .= " LEFT JOIN $key $value";
		}
		if (!empty($where)) {
			$sql .= " WHERE " . implode(" AND ", $where);
		}
		if (!empty($group)) {
			$sql .= " GROUP BY " . implode(", ", $group);
		}
		if (!empty($order)) {
			$sql .= " ORDER BY " . implode(", ", $order);
		}
		$this->result	=	parent::run($sql);
		$featuredTours	=	array();
		if (count($this->result) > 0) {
			foreach ($this->result as $key => $value) {
				$priceType		=	($value['TourTypeID'] == 3) ? 2 : 1;
				$datePrices	=	$this->getDatePrices($value['TourID'], $departureCountryOrigin, $priceType);
				$startingFrom	=	array();
				$currencyCode	=	'';
				foreach($datePrices as $dvalue) {
					$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
					$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
					$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
				}
				$startingFrom	=	number_format(min($startingFrom));
				
				$featuredTours[$value['TourID']]['TourName']			=	$value['TourName'];
				$featuredTours[$value['TourID']]['TourFriendlyUrl']		=	$value['TourFriendlyUrl'];
				$featuredTours[$value['TourID']]['Months']				=	$value['Months'];
				$featuredTours[$value['TourID']]['Places']				=	$value['Places'];
				$featuredTours[$value['TourID']]['TourTypeName']		=	$value['TourTypeName'];
				
				$featuredTours[$value['TourID']]['price']				=	$startingFrom;
				$featuredTours[$value['TourID']]['currencyCode']		=	$currencyCode;
				$featuredTours[$value['TourID']]['currencySymbol']		=	$currencySymbol;
			}
		}
		return $featuredTours;
	}
	public function SearchKeywordException($text) {
	  if(!empty($text)) { 
		  $query			=	"SELECT * FROM $this->table56 WHERE LOWER(`SearchKeywordException`)=LOWER('$text') AND `Archive`='N'";
		  $this->result 	=	parent::run($query);
		  if(count($this->result)>0) {
			  return true;
		  } else {
			return false;  
		  }
	  } else {
		return false;  
	  }
    }
	public function insertFormSubmission($data) {
		if(!empty($data)) {
			$query			=	"INSERT INTO $this->table58 (`FormType`,`Name`,`Email`,`Content`,`GCLID`) VALUES ('".$data['FormType']."','".$data['Name']."','".$data['Email']."','".$data['Content']."','".$data['GCLID']."')";
		  	return parent::run($query);
		}
	}

    public function newsletterSubscribe($data) {
        parent::insert('newsletter_subscribers', $data);
    }

	public function addPayment($data) {
		$insert	=	array(
			'PaymentType'		=>	'Booking',
			'StripeCardID'		=>	$data['StripeCardID'],
			'StripeChargeID'	=>	$data['StripeChargeID'],
            'TourCode'          =>  $data['TourCode']
		);
		parent::insert($this->table60, $insert);
	}
    public function getBlogPost($blogSearch) {
        $query	=	"SELECT BP.PostID, BP.PostName, BP.PostContent, BP.PublishInitialDate, BP.PostFriendlyUrl, BP.PostSEOImage, BP.PostSEODescription, BP.PostSEOKeywords, BP.PostSEOTitle, BP.LinkDestinationID, BP.LinkRegionID, BP.LinkKeywordID, BP.PostSecondaryDraft, T.TourID, T.TourName, T.TourFriendlyUrl, D.DestinationName, D.DestinationFriendlyUrl, R.RegionName, R.RegionFriendlyUrl, KT.KeywordName, KT.KeywordFriendlyUrl
					FROM $this->table61 BP
					LEFT JOIN $this->table6 T ON BP.LinkTourID = T.TourID
					LEFT JOIN $this->table14 D ON BP.LinkDestinationID = D.DestinationID
					LEFT JOIN $this->table13 R ON BP.LinkRegionID = R.RegionID
					LEFT JOIN $this->table11 KT ON BP.LinkKeywordID = KT.KeywordID";

        $where  =   array();
        if (!empty($blogSearch['PostFriendlyUrl'])) {
            $where[]    =   "BP.PublishStatus = 'Y'";
            $where[]    =   "BP.Archive = 'N'";
            $where[]    =   "BP.PostFriendlyUrl = '" . $blogSearch['PostFriendlyUrl'] . "'";
        }
        // Preview post
        else if (!empty($blogSearch['PostID'])) {
            $where[]    =   "BP.PostID = '" . $blogSearch['PostID'] . "'";
        }

		$query	.=	" WHERE " . implode(" AND ", $where);
		$result =   parent::run($query)[0];
        
        if (!empty($blogSearch['PostID']) && !empty($result['PostSecondaryDraft'])) {
            parse_str($result['PostSecondaryDraft'], $blogDraft);
            foreach ($blogDraft as $key => $value) {
                $result[$key]   =   $value;
            }
        }

        return $result;
    }
	public function getPreviousBlogPost($publishDate) {
		$query	=	"SELECT PostName, PostFriendlyUrl
					FROM $this->table61
					WHERE PublishInitialDate < '$publishDate' AND PublishStatus = 'Y' AND Archive = 'N'
					ORDER BY PublishInitialDate DESC
					LIMIT 1";
		return parent::run($query)[0];
	}
	public function getNextBlogPost($publishDate) {
		$query	=	"SELECT PostName, PostFriendlyUrl
					FROM $this->table61
					WHERE PublishInitialDate > '$publishDate' AND PublishStatus = 'Y' AND Archive = 'N'
					ORDER BY PublishInitialDate ASC
					LIMIT 1";
		return parent::run($query)[0];
	}
    public function getBlogs($search = NULL, $limit = NULL) {
        $query  =   "SELECT BP.PostName, BP.PostContent, BP.PublishInitialDate, BP.PostFriendlyUrl, BP.PostSEOImage, BP.PostSEODescription, BP.PostSEOTitle, BP.PostSEOKeywords, D.DestinationName, D.DestinationFriendlyUrl, R.RegionName, R.RegionFriendlyUrl, KT.KeywordName, KT.KeywordFriendlyUrl, P.ProvinceName, P.ProvinceFriendlyUrl 
                    FROM $this->table61 BP
                    LEFT JOIN $this->table14 D ON BP.LinkDestinationID = D.DestinationID
                    LEFT JOIN $this->table13 R ON BP.LinkRegionID = R.RegionID
                    LEFT JOIN $this->table11 KT ON BP.LinkKeywordID = KT.KeywordID 
                    LEFT JOIN $this->table46 P ON BP.LinkProvinceID = P.ProvinceID";

        $where  =   array(
            "BP.PublishStatus = 'Y'",
            "BP.Archive = 'N'"
        );
        if (!empty($search['title']))
            $where[]    =   "(BP.PostName LIKE '%" . $search['title'] . "%' OR BP.PostContent LIKE '%" . $search['title'] . "%')";
		if (!empty($search['destination']))
			$where[]	=	"BP.LinkDestinationID = '" . $search['destination'] . "'";
		if (!empty($search['region']))
			$where[]	=	"BP.LinkRegionID = '" . $search['region'] . "'";
		if (!empty($search['keyword']))
			$where[]	=	"BP.LinkKeywordID = '" . $search['keyword'] . "'";
        $query  .=  " WHERE " . implode(" AND ", $where);

        $query  .=  " ORDER BY PublishInitialDate DESC";

        // $query  .=  " LIMIT " . (($search['p'] - 1) * 6) . ", 6";
        if($limit == NULL){
			$query  .=  " LIMIT " . (($search['p'] - 1) * 6) . ", 6";
		}

        return parent::run($query);
    }
    public function getBlogCount($search) {
        $query  =   "SELECT COUNT(*)
                    FROM $this->table61";

        $where  =   array(
            "PublishStatus = 'Y'",
            "Archive = 'N'"
        );
        if (!empty($search['title'])) 
            $where[]    =   "PostName LIKE '%" . $search['title'] . "%'";
		if (!empty($search['destination']))
			$where[]	=	"LinkDestinationID = '" . $search['destination'] . "'";
		if (!empty($search['region']))
			$where[]	=	"LinkRegionID = '" . $search['region'] . "'";
		if (!empty($search['keyword']))
			$where[]	=	"LinkKeywordID = '" . $search['keyword'] . "'";
        $query  .=  " WHERE " . implode(" AND ", $where);

        return intval(parent::run($query)[0]['COUNT(*)']);
    }
	public function getBlogDestinations() {
		$query			=	"SELECT DestinationID, DestinationName
							FROM $this->table14
							WHERE DestinationID IN (SELECT DISTINCT LinkDestinationID FROM $this->table61 WHERE Archive = 'N')";
		$result			=	parent::run($query);
		$destinations	=	array();
		foreach ($result as $value) {
			$destinations[$value['DestinationID']]	=	$value['DestinationName'];
		}
		return $destinations;
	}
	public function getBlogRegions() {
		$query		=	"SELECT RegionID, RegionName
						FROM $this->table13
						WHERE RegionID IN (SELECT DISTINCT LinkRegionID FROM $this->table61 WHERE Archive = 'N')";
		$result		=	parent::run($query);
		$regions	=	array();
		foreach ($result as $value) {
			$regions[$value['RegionID']]	=	$value['RegionName'];
		}
		return $regions;
	}
    public function getBlogProvinces() {
        $query      =   "SELECT ProvinceID, ProvinceName 
                        FROM $this->table46 
                        WHERE ProvinceID IN (SELECT DISTINCT LinkProvinceID FROM $this->table61 WHERE Archive = 'N')";
        $result     =   parent::run($query);
        $provinces  =   array();
        foreach ($result as $value) {
            $provinces[$value['ProvinceID']]    =   $value['ProvinceName'];
        }
        return $provinces;
    }
	public function getBlogKeywords() {
		$query		=	"SELECT KeywordID, KeywordName
						FROM $this->table11
						WHERE KeywordID IN (SELECT DISTINCT LinkKeywordID FROM $this->table61 WHERE Archive = 'N')";
		$result		=	parent::run($query);
		$keywords	=	array();
		foreach ($result as $value) {
			$keywords[$value['KeywordID']]	=	$value['KeywordName'];
		}
		return $keywords;
	}
    public function getLatestBlogs($postID) {
        $query  =   "SELECT PostName, PostFriendlyUrl, PostSEOImage
                    FROM $this->table61
                    WHERE PublishStatus = 'Y' AND Archive = 'N' AND PostID != '$postID'
                    ORDER BY PublishInitialDate DESC
                    LIMIT 6";
        return parent::run($query);
    }
    public function getRelatedArticles($postID, $destinationID, $regionID, $keywordID) {
        $relatedArticles    =   array();
        // Prioritize posts with all three matching keywords
        $query  =   "SELECT PostName, PostFriendlyUrl, PostSEOImage
                    FROM $this->table61
                    WHERE PublishStatus = 'Y' AND Archive = 'N' AND PostID != '$postID' AND
                    ((LinkDestinationID = '$destinationID' AND LinkRegionID = '$regionID' AND LinkKeywordID = '$keywordID') OR
                    ((LinkDestinationID = '$destinationID' AND LinkRegionID = '$regionID') OR (LinkDestinationID = '$destinationID' AND LinkKeywordID = '$keywordID') OR (LinkRegionID = '$regionID' AND LinkKeywordID = '$keywordID')) OR
                    (LinkDestinationID = '$destinationID' OR LinkRegionID = '$regionID' OR LinkKeywordID = '$keywordID'))
                    LIMIT 6";
        $result =   parent::run($query);
        foreach ($result as $value) {
            $relatedArticles[]  =   $value;
        }
        return $relatedArticles;
    }
    public function updateBlogVisits($postID) {
        $result             =   parent::select("UniqueVisitorIP, UniqueVisits, TotalVisits", $this->table61, "PostID = '$postID'")[0];
        $uniqueVisitorIP    =   json_decode($result['UniqueVisitorIP'], true);
        $uniqueVisits       =   !empty($result['UniqueVisits']) ? $result['UniqueVisits'] : 0;
        $totalVisits        =   !empty($result['TotalVisits']) ? $result['TotalVisits'] : 0;

        if (!is_array($uniqueVisitorIP)) {
            $uniqueVisitorIP            =   array();
            $uniqueVisitorIP[CLIENT_IP] =   1;
            $uniqueVisits++;
        }
        else {
            if (array_key_exists(CLIENT_IP, $uniqueVisitorIP)) {
                $uniqueVisitorIP[CLIENT_IP]++;
            }
            else {
                $uniqueVisits++;
                $uniqueVisitorIP[CLIENT_IP] =   1;
            }
        }
        $totalVisits++;
        $uniqueVisitorIP    =   json_encode($uniqueVisitorIP);
        parent::update($this->table61, array('UniqueVisitorIP' => $uniqueVisitorIP, 'UniqueVisits' => $uniqueVisits, 'TotalVisits' => $totalVisits), "PostID = '$postID'");
    }
	public function getRelatedTours($tourID) {
		$query	=	"SELECT DISTINCT D.DestinationID
					FROM $this->table6 AS T
					INNER JOIN $this->table17 AS IT USING (TourID)
					INNER JOIN $this->table18 AS DD USING (DayCode)
					LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
					LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
					LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)
					WHERE T.Archive = 'N'
					AND (D.Archive = 'N' OR D.Archive IS NULL)
					AND (P.Archive = 'N' OR P.Archive IS NULL)
					AND (R.Archive = 'N' OR R.Archive IS NULL)
					AND T.TourID = '$tourID'
					AND D.DestinationID IS NOT NULL";
		$result	=	parent::run($query);

		$destinationIDs	=	array();
		foreach ($result as $value) {
			$destinationIDs[]	=	$value['DestinationID'];
		}

		$query	=	"SELECT T.TourID, R.RegionID, D.DestinationID, T.TourName, T.TourFriendlyUrl, T.TourTypeID, (SELECT `TourTypeName` FROM `tourType` WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`, (SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM `tourMonthsOfTravel` MT LEFT JOIN `tours` TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`, (SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM `itineraries` INNER JOIN `day_description` DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`
					FROM $this->table6 AS T
					INNER JOIN $this->table17 AS IT USING (TourID)
					INNER JOIN $this->table18 AS DD USING (DayCode)
					LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
					LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
					LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)
					WHERE T.Archive = 'N'
					AND (D.Archive = 'N' OR D.Archive IS NULL)
					AND (P.Archive = 'N' OR P.Archive IS NULL)
					AND (R.Archive = 'N' OR R.Archive IS NULL)
					AND D.DestinationID IN (" . implode(",", $destinationIDs) . ")
					GROUP BY T.TourID
					ORDER BY T.TourID";
		$result	=	parent::run($query);

		if (count($result) > 0) {
			$relatedTours	=	array();

			foreach ($result as $value) {
				$priceType		=	$value['TourTypeID'] ==3 ? 2 : 1;
				
				$datePrices	=	$this->getDatePrices($value['TourID'], $_SESSION['DepartureCountry'], $priceType);
				$startingFrom	=	array();
				$currencyCode	=	'';
				foreach($datePrices as $dvalue) {
					$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
					$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
					$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
				}
				$startingFrom	=	number_format(min($startingFrom));
				
				$relatedTours[$value['TourID']]['TourName']			=	$value['TourName'];
				$relatedTours[$value['TourID']]['TourFriendlyUrl']	=	$value['TourFriendlyUrl'];
				$relatedTours[$value['TourID']]['Months']				=	$value['Months'];
				$relatedTours[$value['TourID']]['Places']				=	$value['Places'];
				$relatedTours[$value['TourID']]['TourTypeName']		=	$value['TourTypeName'];
				
				$relatedTours[$value['TourID']]['price']				=	$startingFrom;
				$relatedTours[$value['TourID']]['currencyCode']		=	$currencyCode;
				$relatedTours[$value['TourID']]['currencySymbol']		=	$currencySymbol;
			}
		}		

		return $relatedTours;
	}
	public function getWebinarRecordings() {
		$query	=	"SELECT 
						WebinarID, Title, URL 
					FROM 
						$this->table62 
					WHERE 
						Archive = 'N' 
					ORDER BY 
						DateAdded DESC, 
                        WebinarID ASC";
		$result	=	parent::run($query);

		return $result;
	}
    public function getTrainingResources() {
        $query  =   "SELECT 
                        TrainingID, Title, URL 
                    FROM 
                        $this->table63 
                    WHERE 
                        Archive = 'N' 
                    ORDER BY 
                        DateAdded DESC, 
                        TrainingID ASC";
        $result =   parent::run($query);

        return $result;
    }
    public function getDestinationsByRegion() {
        $query  =   "SELECT 
                        R.RegionName, D.DestinationName 
                    FROM 
                        region R, 
                        destination D 
                    WHERE 
                        R.RegionID = D.RegionIDs 
                        OR FIND_IN_SET(R.RegionID, D.RegionIDs) > 0 
                    ORDER BY 
                        R.RegionID ASC, 
                        D.DestinationName ASC";
        $result =   parent::run($query);
        
        $destinationsByRegion   =   array();
        foreach ($result as $value) {
            $destinationsByRegion[$value['RegionName']][] =   $value['DestinationName'];
        }

        return $destinationsByRegion;
    }
    public function getTourTypes() {
        $query  =   "SELECT 
                        TourTypeID, 
                        TourTypeName 
                    FROM 
                        tourType 
                    WHERE 
                        TourTypeID IN (1, 2, 3, 6) 
                    ORDER BY 
                        TourTypeID ASC";
        $result =   parent::run($query);

        $tourTypes  =   array();
        foreach ($result as $value) {
            $tourTypes[$value['TourTypeID']]    =   $value['TourTypeName'];
        }

        return $tourTypes;
    }
	public function getTravelAgentPromotion() {
		$query	=	"SELECT 
						PromotionTitle, 
						PromotionContent, 
						PromotionImage 
					FROM 
						promotions 
                    WHERE 
                        Archive = 'N' 
					ORDER BY 
                        PromotionID DESC";
		$result	=	parent::run($query);

		return $result;
	}
	public function updateTawkData($tawkData) {
		$existingTawkData	=	parent::selectAll('tawk', "Email = '" . $tawkData['Email'] . "' AND GCLID = '" . $tawkData['GCLID'] . "'")[0];
		if (!empty($existingTawkData)) {
			parent::update('tawk', $tawkData, "Email = '" . $tawkData['Email'] . "' AND GCLID = '" . $tawkData['GCLID'] . "'");
		}
		else {
			parent::insert('tawk', $tawkData);
		}
	}
	
	public function insertBooking($params) {
		$insertColumns	=	$insertValues	=	array();
		
		if(isset($params['bookingRef'])) { 
			$insertColumns[]	=	'`BookingRef`';
			$insertValues[]		=	"'".$params['bookingRef']."'";
		}
		if(isset($params['firstName'])) { 
			$insertColumns[]	=	'`FirstName`'; 
			$insertValues[]		=	"'".addslashes($params['firstName'])."'";
		}
		if(isset($params['lastName'])) {  
			$insertColumns[]	=	'`LastName`'; 
			$insertValues[]		=	"'".addslashes($params['lastName'])."'";
		}
		if(isset($params['tourID'])) { 
			$insertColumns[]	=	'`TourID`';
			$insertValues[]		=	"'".addslashes($params['tourID'])."'";
		}
		if(isset($params['tourName'])) { 
			$insertColumns[]	=	'`TourName`';
			$insertValues[]		=	"'".addslashes($params['tourName'])."'";
		}
		if(isset($params['schedule'])) { 
			$insertColumns[]	=	'`Schedule`';
			$insertValues[]		=	"'".addslashes($params['schedule'])."'";
		}
		if(isset($params['currencyCode'])) { 
			$insertColumns[]	=	'`CurrencyCode`';
			$insertValues[]		=	"'".$params['currencyCode']."'";
		}
		if(isset($params['travelInsurance'])) { 
			$insertColumns[]	=	'`TravelInsurance`';
			$insertValues[]		=	"'".$params['travelInsurance']."'";
		}
		if(isset($params['flight'])) { 
			$insertColumns[]	=	'`Flight`';
			$insertValues[]		=	"'".$params['flight']."'";
		}
		if(isset($params['howManyTravellers'])) { 
			$insertColumns[]	=	'`NumOfTravellers`';
			$insertValues[]		=	"'".$params['howManyTravellers']."'";
		}
		if(isset($params['initialCost'])) { 
			$insertColumns[]	=	'`TourPerPerson`';
			$insertValues[]		=	"'".$params['initialCost']."'";
		}
		if(isset($params['finalPayment'])) { 
			$insertColumns[]	=	'`FinalPrice`';
			$insertValues[]		=	"'".$params['finalPayment']."'";
		}
		if(isset($params['deposit'])) { 
			$insertColumns[]	=	'`Deposit`';
			$insertValues[]		=	"'".$params['deposit']."'";
		}
		if(isset($params['phone'])) { 
			$insertColumns[]	=	'`Phone`';
			$insertValues[]		=	"'".addslashes($params['phone'])."'";
		}
		if(isset($params['email'])) { 
			$insertColumns[]	=	'`Email`';
			$insertValues[]		=	"'".addslashes($params['email'])."'";
		}
		if(isset($params['GCLID'])) { 
			$insertColumns[]	=	'`GCLID`';
			$insertValues[]		=	"'".$params['GCLID']."'";
		}
		if(isset($params['GACID'])) { 
			$insertColumns[]	=	'`GACID`';
			$insertValues[]		=	"'".addslashes($params['GACID'])."'";
		}
		if(isset($params['IPAddress'])) { 
			$insertColumns[]	=	'`IPAddress`';
			$insertValues[]		=	"'".addslashes($params['IPAddress'])."'";
		}
		if(isset($params['Result'])) { 
			$insertColumns[]	=	'`Result`';
			$insertValues[]		=	"'".addslashes($params['Result'])."'";
		}
		if(isset($params['PaymentLinkID'])) { 
			$insertColumns[]	=	'`PaymentLinkID`';
			$insertValues[]		=	"'".addslashes($params['PaymentLinkID'])."'";
		}
		if(isset($params['PaymentIntentID'])) { 
			$insertColumns[]	=	'`PaymentIntentID`';
			$insertValues[]		=	"'".addslashes($params['PaymentIntentID'])."'";
		}
		$subFirst	=	parent::run("SELECT `BookingRef` FROM $this->table64 WHERE `BookingRef`='".$params['bookingRef']."'");
		if(is_array($subFirst) && count($subFirst)>0) {
			$updateValues	=	array();
			foreach($insertColumns as $ikey=>$ivalue) {
				$updateValues[]	=	"".$insertColumns[$ikey]."=".$insertValues[$ikey];
			}
			$query	=	"UPDATE $this->table64 SET ".implode(', ',$updateValues)." WHERE `BookingRef`='".$params['bookingRef']."'";
		} else {
			$query	=	"INSERT INTO $this->table64 (".implode(',',$insertColumns).") VALUES (".implode(',',$insertValues).")";
		}
		parent::run($query);
	}
	public function getProvinceRelatedBlogPosts($provinceID) {
        $query  =   "SELECT 
                        BP.PostName, 
                        BP.PostFriendlyUrl 
                    FROM 
                        $this->table61 BP 
                        LEFT JOIN $this->table46 P 
                            ON BP.LinkProvinceID = P.ProvinceID 
                    WHERE 
                        BP.LinkProvinceID = '$provinceID' 
                    ORDER BY 
                        BP.PublishInitialDate DESC";
        $result =   parent::run($query);
        return $result;
    }
	public function getSpecificTourWidget($departureCountryOrigin, $tourList) {
		$select		=	array(
			'T.TourID',
			'T.TourName',
			'T.TourFriendlyUrl',
			'T.TourTypeID',
			"(SELECT TourTypeName FROM $this->table7 WHERE TourTypeID = T.TourTypeID) as TourTypeName",
			"(SELECT GROUP_CONCAT(MT.Month ORDER BY MT.MonthID SEPARATOR ',') FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.MonthID, TS.MonthsOfTravel) WHERE TS.TourID = T.TourID) as Months",
			"(SELECT GROUP_CONCAT(DISTINCT P.PlaceName ORDER BY P.PlaceName ASC SEPARATOR ', ') FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN place P on (DD.Overnight = P.PlaceID) WHERE TourID = T.TourID) as Places"
		);
		$from		=	$this->table6 . " T";
		$innerJoin	=	array(
			$this->table17 . " IT"	=>	"USING (TourID)",
			$this->table18 . " DD"	=>	"USING (DayCode)"
		);
		$leftJoin	=	array(
			$this->table15 . " P"	=>	"ON DD.Overnight = P.PlaceID"
		);
		$where		=	array(
			"T.Archive = 'N'",
			"(P.Archive = 'N' OR P.Archive IS NULL)",
			"T.TourID IN (" . implode(',', $tourList) . ")"
		);
		$group		=	array(
			"T.TourID"
		);
		$order		=	array(
			"T.TourTypeID ASC"
		);
		$sql	=	"SELECT " . implode(", ", $select) . " FROM $from";
		foreach ($innerJoin as $key => $value) {
			$sql .= " INNER JOIN $key $value";
		}
		foreach ($leftJoin as $key => $value) {
			$sql .= " LEFT JOIN $key $value";
		}
		if (!empty($where)) {
			$sql .= " WHERE " . implode(" AND ", $where);
		}
		if (!empty($group)) {
			$sql .= " GROUP BY " . implode(", ", $group);
		}
		if (!empty($order)) {
			$sql .= " ORDER BY " . implode(", ", $order);
		}
		$this->result	=	parent::run($sql);
		$featuredTours	=	array();
		if (count($this->result) > 0) {
			foreach ($this->result as $key => $value) {
				$priceType		=	($value['TourTypeID'] == 3) ? 2 : 1;
				$datePrices	=	$this->getDatePrices($value['TourID'], $departureCountryOrigin, $priceType);
				$startingFrom	=	array();
				$currencyCode	=	'';
				foreach($datePrices as $dvalue) {
					$startingFrom[]		=	min(array_column($dvalue,'LandCost'));
					$currencySymbol		=	min(array_column($dvalue,'CurrencySymbol'));
					$currencyCode		=	min(array_column($dvalue,'CurrencyCode'));
				}
				$startingFrom	=	number_format(min($startingFrom));
				
				$featuredTours[$value['TourID']]['TourName']			=	$value['TourName'];
				$featuredTours[$value['TourID']]['TourFriendlyUrl']		=	$value['TourFriendlyUrl'];
				$featuredTours[$value['TourID']]['Months']				=	$value['Months'];
				$featuredTours[$value['TourID']]['Places']				=	$value['Places'];
				$featuredTours[$value['TourID']]['TourTypeName']		=	$value['TourTypeName'];
				
				$featuredTours[$value['TourID']]['price']				=	$startingFrom;
				$featuredTours[$value['TourID']]['currencyCode']		=	$currencyCode;
				$featuredTours[$value['TourID']]['currencySymbol']		=	$currencySymbol;
			}
		}
		return $featuredTours;
	}
	//set hot items - search bar (tour)
	public function setHotTour($params = NULL){
		$tourID = (isset($params['TourID']))? strtolower($params['TourID']) : null;

		if($tourID){
			//check if item exists
			$query	=	"
				SELECT *
				FROM hotItems
				WHERE `HotItemTourID` = '".$tourID."'";
		
			$this->result = parent::run($query);
	
			if(is_array($this->result) && count($this->result) > 0){ //item already exists
				foreach($this->result as $rkey => $rvalue){
					$currentID = $rvalue['HotItemID'];
					$count = ($rvalue['HotItemCount'] + 1);

					$query = "UPDATE hotItems
								SET `HotItemCount` = $count,
									`TimeModified` = CURRENT_TIMESTAMP
								WHERE `HotItemID` = $currentID";

					$this->updateResult = parent::run($query);
				}
			}else{
				//new item entered
				$query	=	"INSERT INTO hotItems (`HotItemTourID`, `HotItemCount`)
								VALUES ('".$tourID."', 1)";

				$this->insertResult = parent::run($query);					
			}
		}
	}

	//get hot items - search bar (tour)
	public function getHotTours(){
		$query	=	"SELECT HI.`HotItemTourID`, HI.`HotItemID`, T.`TourID`, T.`TourName`, T.`TourFriendlyUrl`, HI.`HotItemCount`
					FROM hotItems HI
					INNER JOIN $this->table6 T ON HI.`HotItemTourID` = T.`TourID`
					WHERE T.`Archive` = 'N'
					ORDER BY HI.`HotItemCount` DESC
					LIMIT 10";
		$this->result = parent::run($query);

		return $this->result;
	}
	//HOT SEARCH KEYWORDS 
	public function setHotSearchKeyword($params = NULL){
		if(isset($params['sk']) && !empty($params['sk'])){
			//check if the item exists
			$query	=	"
				SELECT *
				FROM hotKeywords
				WHERE `HotKeywordValue`='".strtolower($params['sk'])."'
			";

			$this->result = parent::run($query);

			if(is_array($this->result) && count($this->result) > 0){ //keyword already exists
				foreach($this->result as $rkey => $rvalue){
					$currentID = $rvalue['HotKeywordID'];
					$count = ($rvalue['HotKeywordCount'] + 1);

					$query	=	"UPDATE hotKeywords 
									SET `HotKeywordCount` = $count,
										`DateModified` = CURRENT_TIMESTAMP
									WHERE `HotKeywordID` = $currentID";

					$this->updateResult = parent::run($query);
				}
			}else{ //new keyword entered

				$query	=	"INSERT INTO hotKeywords (`HotKeywordValue`, `HotKeywordCount`) 
								VALUES ('".$params['sk']."', 1)";

				$this->insertResult = parent::run($query);				
			}
		}

		return $query;
	}

	//Get Hot Search Keywords
	public function getHotSearchKeyword($params = NULL){
		$query	=	"SELECT *
					FROM hotKeywords
					ORDER BY `hotKeywordCount` DESC
					LIMIT 10";

		$this->result = parent::run($query);

		return $this->result;
	}
	public function getTourBoxes($tourIDs) {
		foreach ($tourIDs as $index => $tour) {
			$tourIDs[$index]	=	"'$tour'";
		}

		$query	=	"SELECT 
						T.`TourID`, 
						T.`TourName`, 
						T.`TourFriendlyUrl`, 
						T.`TourTypeID`, 
						T.`KeywordTags`, 
						T.`BestSeller`, 
						(SELECT `TourTypeName` FROM `tourType` WHERE `TourTypeID`=T.`TourTypeID`) AS `TourTypeName`, 
						(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM `tourMonthsOfTravel` MT LEFT JOIN `tours` TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) AS `Months`, 
						(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM `itineraries` INNER JOIN `day_description` DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight` = P.`PlaceID`) WHERE TourID = T.`TourID`) AS `Places` 
					FROM 
						`tours` T 
                    WHERE 
						T.`Archive`='N' 
						AND T.`TourID` IN (" . implode(",", $tourIDs) . ") 
					GROUP BY 
						T.`TourID`";
		$result	=	parent::run($query);

		$tours	=	[];
		foreach ($result as $value) {
			$tourID	=	$value['TourID'];
			unset($value['TourID']);
			$tours[$tourID]	=	$value;

			$priceType		=	$value['TourTypeID'] == 3 || $value['TourTypeID'] == 5 || $value['TourTypeID'] == 6 ? 2 : 1; 
			$datePrices		=	$this->getDatePrices($tourID, $_SESSION['DepartureCountry'], $priceType);
                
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
			for ($idx=0; $idx < count($priceDiscount); $idx++){
				$discountedStartingFrom[] =	$startingFrom[$idx] - $priceDiscount[$idx];
			}
            
			$startingFrom	=	number_format(min($startingFrom));
			$discountedStartingFrom  = number_format(min($discountedStartingFrom));

			$tourSearch[$tourID]['price']				=	$startingFrom;
			$tourSearch[$tourID]['currencyCode']		=	$currencyCode;
			$tourSearch[$tourID]['currencySymbol']		=	$currencySymbol;
			$tourSearch[$tourID]['discountPrice']		=	$discountedStartingFrom;
		}

		return $tours;
	}

	public function getSearchPopularTours(){
		$query	=	"SELECT ST.`SearchPopularTourID`, T.`TourID`, T.`TourName`, T.`TourFriendlyUrl`, ST.`TourOrder`
					FROM search_popular_tours ST
					INNER JOIN $this->table6 T ON ST.`TourID` = T.`TourID`
					WHERE T.`Archive` = 'N'
					ORDER BY ST.`TourOrder` ASC
					LIMIT 10";
		$this->result = parent::run($query);

		return $this->result;
	}

	
}
