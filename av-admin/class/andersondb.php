<?php
/** Generates info, itinerary, itinerary, schedule and prices of a vacation tour**/

/** Class that Modifies User and Permission Data **/

/*
	getTestimonials() 					-	Get Testimonials
	updateTestimonials() 				-	Update Testimonials
	deleteTestimonials() 				-	Delete Testimonials
	getCurrency()						-	Get Currencies
	updateCurrency()					-	Update Currencies
	deleteCurrency()					-	Delete Currencies
	getWebsiteDetails()					-	Get Website Details
	updateWebsiteDetails()				-	Update Website Details
	getColors()							-	Get Colors
	getTourType()						-	Get Tour Type
	getTours()							-	Get Tour Data
	updateTours()						-	Update Tours
	getHighlights()						-	Get Highlights
	getInclusions()						-	Get Inclusions
	getExclusions()						-	Get Exclusions
	getKeywords()						-	Get Keyword Tags
	getKeywordDescriptions()			-	Get Keyword Descriptions
    getStandaloneLandingPages()         -   Get Standalone Landing Pages
	
	getRegion()							-	Get Region
	updateRegion()						-	Update Region
	deleteRegion()						-	Delete Region
	
	getFeaturedTours()					-	Get Featured Tours
	updateFeaturedTours()				-	Update Featured Tours
*/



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
	protected $table46	=	"`province`";
	protected $table47	=	"`videos`";
	protected $table48	=	"`additionalInfo`";
	protected $table49	=	"`keywords_locations`";
	protected $table50	=	"`static_pages`";
	protected $table51  =	"`deals`";
	protected $table52  =	"`deals_prices`";
	protected $table53  =	"`defaultDeposit`";
	protected $table54	=	"`featured_tours`";
    protected $table55  =   "`tour_clones`";
	protected $table56  =   "`search_keyword_exceptions`";
	protected $table57  =   "`form_type`";
	protected $table58  =   "`form_submissions`";
	protected $table59	=	"`blog_posts`";
    protected $table60  =   "`newsletter_subscribers`";
	protected $table61	=	"`terms_conditions_category`";
	protected $table62	=	"`payment_history`";
	protected $table63	=	"`webinar_recordings`";
    protected $table64  =   "`training_resources`";
    protected $table65  =   "`promotions`";
    protected $table66  =   "`standalone_landing_pages`";
	protected $table67  =   "`bookings`";
	protected $table68  =   "`tour_keywords`"; //Zinreet Added this table
	protected $table71	=	"`search_popular_tours`";
	// French Translations
	protected $table6_fr	=	"`fr_tours`";
	protected $table8_fr	=	"`fr_highlights`";
	protected $table9_fr	=	"`fr_inclusions`";
	protected $table10_fr	=	"`fr_exclusions`";
	protected $table11_fr	=	"`fr_keyword_tags`";
	protected $table13_fr	=	"`fr_region`";
	protected $table14_fr	=	"`fr_destination`";
	protected $table15_fr	=	"`fr_place`";
	protected $table16_fr	=	"`fr_hotels`";
	protected $table17_fr	=	"`fr_itineraries`";
	protected $table18_fr	=	"`fr_day_description`";
	protected $table27_fr	=	"`fr_faq_Per_Tour`";
	protected $table46_fr	=	"`fr_province`";
	protected $table48_fr	=	"`fr_additionalInfo`";
	protected $table49_fr	=	"`fr_keywords_locations`";

	protected $zinDbObj;

	public function __construct()
	{
		parent::DB();
		$salt		=	"anderson1993";
		$this->zinDbObj	=	new zindb();
		$select	=	$from	=	$where	=	$order	=	$insert	=	$values	=	$limit	=	$groupby	=	array();
	}
	
	public function getBookings($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table67";
		if(isset($id)) {
			$where[]	=	"`BookingID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`BookingID` DESC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `BookingID`":'';
		}
		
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
			foreach($this->result as $value) {
				$data[$value['BookingID']]['BookingID']			=	$value['BookingID'];
				$data[$value['BookingID']]['BookingRef']		=	$value['BookingRef'];
				$data[$value['BookingID']]['FirstName']			=	$value['FirstName'];
				$data[$value['BookingID']]['LastName']			=	$value['LastName'];
				$data[$value['BookingID']]['TourID']			=	$value['TourID'];
				$data[$value['BookingID']]['TourName']			=	$value['TourName'];
				$data[$value['BookingID']]['Schedule']			=	$value['Schedule'];
				$data[$value['BookingID']]['TravelInsurance']	=	$value['TravelInsurance'];
				$data[$value['BookingID']]['Flight']			=	$value['Flight'];
				$data[$value['BookingID']]['NumOfTravellers']	=	$value['NumOfTravellers'];
				$data[$value['BookingID']]['CurrencyCode']		=	$value['CurrencyCode'];
				$data[$value['BookingID']]['FinalPrice']		=	$value['FinalPrice'];
				$data[$value['BookingID']]['Deposit']			=	$value['Deposit'];
				$data[$value['BookingID']]['TourPerPerson']		=	$value['TourPerPerson'];
				$data[$value['BookingID']]['Phone']				=	$value['Phone'];
				$data[$value['BookingID']]['Email']				=	$value['Email'];
				$data[$value['BookingID']]['GACID']				=	$value['GACID'];
				$data[$value['BookingID']]['GCLID']				=	$value['GCLID'];
				$data[$value['BookingID']]['PaymentLinkID']		=	$value['PaymentLinkID'];
				$data[$value['BookingID']]['PaymentIntentID']	=	$value['PaymentIntentID'];
				$data[$value['BookingID']]['Result']			=	$value['Result'];
				$data[$value['BookingID']]['IPAddress']			=	$value['IPAddress'];
				$data[$value['BookingID']]['DateCreated']		=	$value['DateCreated'];
				$data[$value['BookingID']]['DateModified']		=	$value['DateModified'];
			}
			return $data;
		} else {
			return false;
		}
	}
	
	public function getTotalRowCount() {
		$this->result	=	parent::run("SELECT FOUND_ROWS()");	
		return $this->result[0]['FOUND_ROWS()'];	
	}
	
	public function getTestimonials($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table1";
		if(isset($id)) {
			$where[]	=	"`TestimonialID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`TestimonialID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `TestimonialID`":'';
		}
		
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
	public function updateTestimonials($data) {
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);
			$where[]	=	"`TestimonialID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				if($dkey=="TourDate" && !empty($dvalue)) {
					$dvalue	=	date('Y-m-d',strtotime($dvalue));
				}
				if(empty($dvalue)) {
					$values[]	=	"`$dkey`=NULL";
				} else {
					$values[]	=	"`$dkey`='$dvalue'";
				}
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table1 SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				if($dkey=="TourDate" && !empty($dvalue)) {
					$dvalue	=	date('Y-m-d',strtotime($dvalue));
				}
				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".trim(addslashes($dvalue))."'";
				}
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table1 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		return $id;
	}

	public function deleteTestimonials($id) {
		$sql	=	"DELETE from `testimonials` WHERE `TestimonialID`='$id'";
		return parent::run($sql);
	}
	
	
	public function getRedirects($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table25";
		if(isset($id)) {
			$where[]	=	"`RedirectID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`RedirectID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `RedirectID`":'';
		}
		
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
			foreach($this->result as $value) {
				$data[$value['RedirectID']]['OldWebsite']			=	$value['OldWebsite'];
				$data[$value['RedirectID']]['NewWebsite']			=	$value['NewWebsite'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateRedirects($data) {
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);
			$where[]	=	"`RedirectID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				if(empty($dvalue)) {
					$values[]	=	"`$dkey`=NULL";
				} else {
					$values[]	=	"`$dkey`='$dvalue'";
				}
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table25 SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".trim(addslashes($dvalue))."'";
				}
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table25 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		return $id;
	}
	public function deleteRedirects($id) {
		$sql	=	"DELETE from $this->table25 WHERE `RedirectID`='$id'";
		return parent::run($sql);
	}
	
	
	
	public function getCurrency($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table2";
		if(isset($id)) {
			$where[]	=	"`DepartureCountry`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`DepartureCountry` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `DepartureCountry`":'';
		}
		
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
				$data[$value['DepartureCountry']]['CurrencyCode']			=	$value['CurrencyCode'];
				$data[$value['DepartureCountry']]['CurrencyName']			=	$value['CurrencyName'];
				$data[$value['DepartureCountry']]['CurrencySymbol']			=	$value['CurrencySymbol'];
				$data[$value['DepartureCountry']]['ExchangeRate']			=	$value['ExchangeRate'];
				$data[$value['DepartureCountry']]['ExchangeRateArchive']	=	$value['ExchangeRateArchive'];
				$data[$value['DepartureCountry']]['Archive']				=	$value['Archive'];
				$data[$value['DepartureCountry']]['BookingOnlineAvailable']	=	$value['BookingOnlineAvailable'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateCurrency($data) {
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`DepartureCountry`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				if($dkey=="CurrencySymbol" && !empty($dkey)) {
					$dvalue	=	htmlentities($dvalue);
				}
				$values[]	=	"`$dkey`='$dvalue'";
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table2 SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				if($dkey=="CurrencySymbol" && !empty($dkey)) {
					$dvalue	=	htmlentities($dvalue);
				}
				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table2 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		return $id;
	}
	public function deleteCurrency($id) {
		$sql	=	"DELETE from $this->table2 WHERE `DepartureCountry`='$id'";
		return parent::run($sql);
	}
	public function overwritePrices($departureCountry) {
		// Get the exchange rate of the departure country first
		$query		=	"SELECT CurrencyCode, CurrencySymbol, ExchangeRate FROM currencies WHERE DepartureCountry = '$departureCountry'";
		$result		=	parent::run($query)[0];
		$rate		=	$result['ExchangeRate'];
		$currency	=	$result['CurrencySymbol'] . " " . $result['CurrencyCode'];

		$query	=	"UPDATE land_prices t1, land_prices t2 
					SET t2.LandCost = ROUND(t1.LandCost * $rate / 10) * 10, t2.SingleSup = ROUND(t1.SingleSup * $rate / 10) * 10 
					WHERE t1.DepID = t2.DepID AND t1.DepartureCountry = '1' AND t2.DepartureCountry = '$departureCountry'";
		parent::run($query);

		return $currency;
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
	
	public function updateDefaultDeposit($dataForm) {
		$where[]	=	"`DepositID`='1'";
		foreach($dataForm as $dkey=>$dvalue) {
			$dvalue	=	trim(addslashes($dvalue));
			$values[]	=	"`$dkey`='$dvalue'";
		}
		
		$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
		
		$values		=	implode(', ',$values);
		$where		=	implode(' AND ',$where);
		$sql		=	"UPDATE $this->table53 SET $values WHERE $where";
		$this->result = parent::run($sql);
	}
	
	
	public function getWebsiteDetails() {
		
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
				$outputData['base']['PaymentActive']		=	$value['PaymentActive'];
				$outputData['base']['DisableOnlineBooking']	=	$value['DisableOnlineBooking'];
			}
		}
		
		
		
		$from		=	$select	=		array();
		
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

		
		$from[]		=	"$this->table4 T INNER JOIN $this->table2 C USING (DepartureCountry) LEFT JOIN $this->table5 CB ON CB.`ColorID` = T.`BannerMsgColor` LEFT JOIN $this->table5 CP ON CP.`ColorID` = T.`PopUpColor`";
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$outputData['Country'][$value['DepartureCountry']]['CurrencyCode']			=	$value['CurrencyCode'];
				$outputData['Country'][$value['DepartureCountry']]['PhoneDown']				=	$value['PhoneDown'];
				$outputData['Country'][$value['DepartureCountry']]['PowerOutage']			=	$value['PowerOutage'];
				$outputData['Country'][$value['DepartureCountry']]['InternetDown']			=	$value['InternetDown'];
				$outputData['Country'][$value['DepartureCountry']]['CustomMsg']				=	$value['CustomMsg'];
				$outputData['Country'][$value['DepartureCountry']]['PopupMsg']				=	$value['PopupMsg'];
				$outputData['Country'][$value['DepartureCountry']]['BannerColorHex']		=	$value['BannerColorHex'];
				$outputData['Country'][$value['DepartureCountry']]['PopupColorHex']			=	$value['PopupColorHex'];
				$outputData['Country'][$value['DepartureCountry']]['BannerFont']			=	$value['BannerFont'];
				$outputData['Country'][$value['DepartureCountry']]['PopupFont']				=	$value['PopupFont'];
				$outputData['Country'][$value['DepartureCountry']]['BannerMsgColor']		=	$value['BannerMsgColor'];
				$outputData['Country'][$value['DepartureCountry']]['PopupColor']			=	$value['PopupColor'];
				$outputData['Country'][$value['DepartureCountry']]['PhoneDownActive']		=	$value['PhoneDownActive'];
				$outputData['Country'][$value['DepartureCountry']]['PowerOutageActive']		=	$value['PowerOutageActive'];
				$outputData['Country'][$value['DepartureCountry']]['InternetDownActive']	=	$value['InternetDownActive'];
				$outputData['Country'][$value['DepartureCountry']]['CustomMsgActive']		=	$value['CustomMsgActive'];
				$outputData['Country'][$value['DepartureCountry']]['PopupActive']			=	$value['PopupActive'];
			}
		}
		return $outputData;
	}
	public function updateWebsiteDetails($dataForm, $webDetails) {
		$where[]	=	"`WebsiteName`='Anderson Vacations'";
		foreach($dataForm as $dkey=>$dvalue) {
			$dvalue	=	trim(addslashes($dvalue));
			$values[]	=	"`$dkey`='$dvalue'";
		}
		
		$values		=	implode(', ',$values);
		$where		=	implode(' AND ',$where);
		$sql		=	"UPDATE $this->table3 SET $values WHERE $where";
		$this->result = parent::run($sql);
		
		$sql		=	"TRUNCATE $this->table4";
		$this->result = parent::run($sql);
		
		foreach($webDetails as $wdkey=>$wdvalue) {
			$values		= 	$insert	=		array();
			$insert[]	=	"`DepartureCountry`";
			$values[]	=	"'$wdkey'";
			
			$insert[]	=	"`Modifiedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";

			foreach($wdvalue as $dkey=>$dvalue) {
				
				$dvalue	=	trim($dvalue);
				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
			}
		
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table4 ($insert) VALUES ($values)";
			$this->result = parent::run($sql);
		}
		return;
	}
	public function getColors() {
		$data	=	array();
		$sql	=	"SELECT * FROM $this->table5";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$data[$value['ColorID']]['ColorName']			=	$value['ColorName'];
				$data[$value['ColorID']]['ColorHex']			=	$value['ColorHex'];
				$data[$value['ColorID']]['FontColor']			=	$value['FontColor'];
			}
		}
		return $data;
	}
	public function getTourType() {
		$data	=	array();
		$sql	=	"SELECT * FROM $this->table7";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$data[$value['TourTypeID']]['TourTypeName']			=	$value['TourTypeName'];
			}
		}
		return $data;
	}
	public function getTours($data=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		/* 
		$from[]		=	"$this->table6 
						INNER JOIN $this->table7 USING (TourTypeID)";
		*/

		//Zinreet added joing with table68 to get keyword tags
		// $from		=	"$this->table6 
		// 				INNER JOIN $this->table7 USING (TourTypeID)";
		
		$from		=	"$this->table6 
						INNER JOIN $this->table7 USING (TourTypeID)
						LEFT JOIN $this->table68 tk USING (TourID)
						";

		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	"$this->table6_fr
							INNER JOIN $this->table7 USING (TourTypeID)";
			}
		}
		$id	=	$data;
		
		if(isset($id)) {
			$where[]	=	"`TourID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`TourID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			if ($extra['searchType']=='Archive') {
				$extra['searchTerm']	=	(strpos($extra['searchTerm'], 'Y') !== false)?'N':'Y';
			}
			if (!empty($extra['searchTerm'])) {
				$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
			}
		}
		
		//Zinreet: commenting this as we are moving away from find_in_set
		// if ($extra['searchType'] == 'KeywordTags' && !empty($extra['keywordTags'])) {
		// 	$where[]	=	"FIND_IN_SET('" . $extra['keywordTags'] . "', KeywordTags)";
		// }
		if ($extra['searchType'] == 'KeywordTags' && !empty($extra['keywordTags'])) {
			$where[]	=	"tk.KeywordID = ".$extra['keywordTags'];
		}


		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `TourID`":'';
		}
		if (isset($extra['noArchive'])) {
			$where[]	=	"$this->table6.Archive = 'N'";
		}
		
		$select		=	implode(', ',$select);
		// $from		=	implode(', ',$from);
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

		if(isset($_GET['sqltest'])) echo $sql;

		//Zinreet: commented this line so that $this->result doesnt get overwritten
		// $this->result = parent::run($sql);
		$result = parent::run($sql);
		
		//Zinreet: Fetch total rows
		$total_rows_returned = $this->getTotalRowCount(); 

		// if (count($this->result) > 0) { //Zinreet: commented this line so that $this->result doesnt get overwritten
		if (count($result) > 0) {
			$data	=	array();
			foreach($result as $value) {

				//Zinreet
				// load Keywords from tour_keywords table
				$tour_keywords = $this->zinDbObj->getTourKeywords($value['TourID']);

				$data[$value['TourID']]['TourID']						=	$value['TourID'];
				$data[$value['TourID']]['TourFriendlyUrl']				=	$value['TourFriendlyUrl'];
				$data[$value['TourID']]['TourName']						=	$value['TourName'];
				$data[$value['TourID']]['TourDescription']				=	$value['TourDescription'];
				$data[$value['TourID']]['TourMetaDescription']			=	$value['TourMetaDescription'];
				$data[$value['TourID']]['SeoH1Title']					=	$value['SeoH1Title'];
				$data[$value['TourID']]['TourImage']					=	$value['TourImage'];
				$data[$value['TourID']]['TourTypeID']					=	$value['TourTypeID'];
				$data[$value['TourID']]['TourTypeName']					=	$value['TourTypeName'];
				$data[$value['TourID']]['Duration']						=	$value['Duration'];
				$data[$value['TourID']]['PricingFootnote']				=	$value['PricingFootnote'];
				$data[$value['TourID']]['DepositFootnote']				=	$value['DepositFootnote'];
				$data[$value['TourID']]['Deposit']						=	$value['Deposit'];
				$data[$value['TourID']]['BookingOnlineAvailable']		=	$value['BookingOnlineAvailable'];
				$data[$value['TourID']]['ImageCredit']					=	$value['ImageCredit'];
				$data[$value['TourID']]['ImageCredit2']					=	$value['ImageCredit2'];
				$data[$value['TourID']]['GoogleMap']					=	$value['GoogleMap'];
				$data[$value['TourID']]['Archive']						=	$value['Archive'];
				$data[$value['TourID']]['StartLoc']						=	$value['StartLoc'];
				$data[$value['TourID']]['EndLoc']						=	$value['EndLoc'];
				// $data[$value['TourID']]['KeywordTags']					=	explode(',',$value['KeywordTags']); //Original based on find_in_set
				$data[$value['TourID']]['KeywordTags']					=	$tour_keywords;
				$data[$value['TourID']]['MonthsOfTravel']				=	explode(',',$value['MonthsOfTravel']);
				$data[$value['TourID']]['TourMetaTitle']				=	$value['TourMetaTitle'];
				$data[$value['TourID']]['TourMetaKeywords']				=	$value['TourMetaKeywords'];
				$data[$value['TourID']]['TourBannerImgAlt']				=	$value['TourBannerImgAlt'];
				$data[$value['TourID']]['BestSeller']					=	$value['BestSeller'];
				
			}
			//Zinreet: Add total rows to the data array
			// $data['total_rows'] = $total_rows_returned;
			return ['data' => $data, 'total_rows' => $total_rows_returned];
			// return $data;
		} 
		else {
			return false;
		}
		
		
		return;
	}

    public function getTourList() {
        return parent::select("TourID, TourName", $this->table6, NULL, "TourID ASC");
    }

	public function getToursWithPrice($data=NULL, $extra=NULL) {
		
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table6 AS T
							INNER JOIN $this->table7 AS TT USING (TourTypeID)
							LEFT JOIN $this->table12 AS MD ON T.`TourID` = MD.`TourID`
							LEFT JOIN $this->table19 AS LP ON MD.`DepID` = LP.`DepID`
							LEFT JOIN $this->table20 AS DP ON LP.`DepID` = DP.`DepID`
							LEFT JOIN $this->table2 AS C ON LP.`DepartureCountry` = C.`DepartureCountry`
							";
		$id=$data;
		
		if(isset($id)) {
			$where[]	=	"`TourID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"T.`TourID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			if($extra['searchType']=='Archive')
				$extra['searchTerm']	=	(strpos($extra['searchTerm'], 'Y') !== false)?'N':'Y';
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}

		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `TourID`":'';
		}

		if(isset($extra['DepartureCountry'])) {
			$departureCountry	=	$extra['DepartureCountry'];
			$where[]			=	"LP.`DepartureCountry` = " . $departureCountry;
		}

		if (!empty($extra['TourTypeID'])) {
			$tourTypeID	=	$extra['TourTypeID'];
			$where[]	=	"T.TourTypeID = '$tourTypeID'";	
		}
		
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

		if(isset($_GET['sqltest'])) echo $sql;
		$this->result = parent::run($sql);

		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				$data[$value['TourID']]['TourID']						=	$value['TourID'];
				$data[$value['TourID']]['TourFriendlyUrl']				=	$value['TourFriendlyUrl'];
				$data[$value['TourID']]['TourName']						=	$value['TourName'];
				$data[$value['TourID']]['TourDescription']				=	$value['TourDescription'];
				$data[$value['TourID']]['TourMetaDescription']			=	$value['TourMetaDescription'];
				$data[$value['TourID']]['SeoH1Title']			=	$value['SeoH1Title'];
				$data[$value['TourID']]['TourImage']					=	$value['TourImage'];
				$data[$value['TourID']]['TourTypeID']					=	$value['TourTypeID'];
				$data[$value['TourID']]['TourTypeName']					=	$value['TourTypeName'];
				$data[$value['TourID']]['Duration']						=	$value['Duration'];
				$data[$value['TourID']]['PricingFootnote']				=	$value['PricingFootnote'];
				$data[$value['TourID']]['DepositFootnote']				=	$value['DepositFootnote'];
				$data[$value['TourID']]['Deposit']						=	$value['Deposit'];
				$data[$value['TourID']]['BookingOnlineAvailable']		=	$value['BookingOnlineAvailable'];
				$data[$value['TourID']]['ImageCredit']					=	$value['ImageCredit'];
				$data[$value['TourID']]['ImageCredit2']					=	$value['ImageCredit2'];
				$data[$value['TourID']]['GoogleMap']					=	$value['GoogleMap'];
				$data[$value['TourID']]['Archive']						=	$value['Archive'];
				$data[$value['TourID']]['StartLoc']						=	$value['StartLoc'];
				$data[$value['TourID']]['EndLoc']						=	$value['EndLoc'];
				$data[$value['TourID']]['KeywordTags']					=	explode(',',$value['KeywordTags']);
				$data[$value['TourID']]['MonthsOfTravel']				=	explode(',',$value['MonthsOfTravel']);
				$data[$value['TourID']]['TourMetaTitle']				=	$value['TourMetaTitle'];
				$data[$value['TourID']]['TourMetaKeywords']				=	$value['TourMetaKeywords'];
				$data[$value['TourID']]['TourBannerImgAlt']				=	$value['TourBannerImgAlt'];
				$data[$value['TourID']]['LandCost']						=	$value['LandCost'];
				$data[$value['TourID']]['Discount']						=	$value['Discount'];
				$data[$value['TourID']]['CurrencyCode']					=	$value['CurrencyCode'];

			}
			return $data;
		} else {
			return false;
		}
		
		
		return;
	}
	public function updateTours($dataForm) {
		$tourBase	=	$dataForm['base'];
		$highlights	=	$dataForm['highlights'];
		$inclusions	=	$dataForm['inclusions'];
		$exclusions	=	$dataForm['exclusions'];
		$faqs		=	$dataForm['faqs'];
		if(isset($dataForm['id']))	{
			$id			=	$dataForm['id'];	
			$where[]	=	"`TourID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			if(!array_key_exists('KeywordTags',$tourBase)) {
				$values[]	=	"`KeywordTags`=NULL";
			}
			if(!array_key_exists('MonthsOfTravel',$tourBase)) {
				$values[]	=	"`MonthsOfTravel`=NULL";
			}
			
			foreach($tourBase as $dkey=>$dvalue) {
				if($dkey=="TourID") {
					if ($dvalue == $id) {
						continue;
					}
					else {
						$id	=	$dvalue;
					}
				}
				
				if($dkey=="KeywordTags" && count($dvalue)>0) {
					$dvalue	=	implode(',',$dvalue);
				}

				if($dkey=="MonthsOfTravel" && count($dvalue)>0) {
					$dvalue	=	implode(',',$dvalue);
				}
				if($dkey=="Deposit" && empty($dvalue)) {
					$dvalue	=	'0';
				}
				
				$dvalue	=	trim(addslashes($dvalue));
				$values[]	=	"`$dkey`='$dvalue'";

				if($dkey=="TourName" && !empty($dkey)) {
					$dvalue	=	StrToUrl($dvalue);
					$values[]	=	"`TourFriendlyUrl`='$dvalue'";
				}
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$from		=	$this->table6;
			if (!empty($dataForm['language'])) {
				if ($dataForm['language'] == 'FR') {
					$from	=	$this->table6_fr;
				}
			}
			$sql	=	"UPDATE $from SET $values WHERE $where";
		} else { //New Data
			foreach($tourBase as $dkey=>$dvalue) {
				if($dkey=="KeywordTags" && count($dvalue)>0) {
					$dvalue	=	implode(',',$dvalue);
				}
				if($dkey=="MonthsOfTravel" && count($dvalue)>0) {
					$dvalue	=	implode(',',$dvalue);
				}
				if($dkey=="Deposit" && empty($dvalue)) {
					$dvalue	=	'0';
				}
				$dvalue	=	trim(addslashes($dvalue));
				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				if($dkey=="TourName" && !empty($dkey)) {
					$dvalue	=	StrToUrl($dvalue);
					// $insert[]	=	"`TourFriendlyUrl`";
					// $values[]	=	"'".addslashes($dvalue)."'";
				}
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";

			$from	=	$this->table6;
			if (!empty($dataForm['language']) && !empty($dataForm['originalID'])) {
				if ($dataForm['language'] == 'FR') {
					$from	=	$this->table6_fr;
				}
				$insert[]	=	"`TourID`";
				$values[]	=	"'" . $dataForm['originalID'] . "'";
			}

			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			
			$sql		=	"INSERT INTO $from ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);


		if(!isset($id)) $id	=	!empty($tourBase['TourID']) ? $tourBase['TourID'] : $dataForm['originalID'];

		//Zinreet:
		//Save tour keywords
		$this->zinDbObj->saveTourKeywords($id , $tourBase['KeywordTags']);

		
		if (!empty($dataForm['language'])) {
			if ($dataForm['language'] == 'FR') {
				$highlights_from	=	$this->table8_fr;
				$inclusions_from	=	$this->table9_fr;
				$exclusions_from	=	$this->table10_fr;
				$faqs_from			=	$this->table27_fr;
				
			}
			else if ($dataForm['language'] == 'EN') {
				$highlights_from	=	$this->table8;
				$inclusions_from	=	$this->table9;
				$exclusions_from	=	$this->table10;
				$faqs_from			=	$this->table27;
			}
		}
		else {
			$highlights_from	=	$this->table8;
			$inclusions_from	=	$this->table9;
			$exclusions_from	=	$this->table10;
			$faqs_from			=	$this->table27;
		}

		$sql	=	"DELETE FROM $highlights_from WHERE `TourID`='$id' ";
		$this->result = parent::run($sql);
		$sql	=	"DELETE FROM $inclusions_from WHERE `TourID`='$id' ";
		$this->result = parent::run($sql);
		$sql	=	"DELETE FROM $exclusions_from WHERE `TourID`='$id' ";
		$this->result = parent::run($sql);
		$sql	=	"DELETE FROM $faqs_from WHERE `TourID`='$id' ";
		$this->result = parent::run($sql);
		
		if(count($highlights)>0) {
			foreach($highlights as $hvalue) {
				$sql	=	"INSERT INTO $highlights_from (`TourID`,`HighlightsDescription`, `HighlightsOrder`) VALUES ('$id','" . addslashes($hvalue['HighlightsDescription']) . "', '" . $hvalue['HighlightsOrder'] . "') ";
				$this->result = parent::run($sql);
			}
		}
		if(count($inclusions)>0) {
			foreach($inclusions as $hvalue) {
				$sql	=	"INSERT INTO $inclusions_from (`TourID`,`InclusionsDescription`) VALUES ('$id','" . addslashes($hvalue) . "') ";
				$this->result = parent::run($sql);
			}
		}
		if(count($exclusions)>0) {
			foreach($exclusions as $hvalue) {
				$sql	=	"INSERT INTO $exclusions_from (`TourID`,`ExclusionsDescription`) VALUES ('$id','" . addslashes($hvalue) . "') ";
				$this->result = parent::run($sql);
			}
		}
		if(count($faqs)>0) {
			foreach($faqs as $hvalue) {
				$sql	=	"INSERT INTO $faqs_from (`TourID`,`FaqsQuestion`,`FaqsContent`) VALUES ('$id','". addslashes($hvalue['FaqsQuestion']) ."','" . addslashes($hvalue['FaqsContent']) . "') ";
				$this->result = parent::run($sql);
			}
		}
				
		if(isset($dataForm['tourImage']) && !empty($dataForm['tourImage']['name'])) {
			$text = (isset($tourBase['ImageCredit']))?$tourBase['ImageCredit']:'';
			$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/tourImage/banner/'. $id.'.jpg';
			$original_file	=	$dataForm['tourImage']['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 1920;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			if($dataForm['tourImage']['type']=='image/png') {
				$source 			= imagecreatefrompng( $original_file );
			} else {
				$source 			= imagecreatefromjpeg( $original_file );
			}
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($banner, 255, 255, 255);
			
			$bbox = imagettfbbox(10, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 40;
 			$y = imagesy($banner)-50;
			
			imagettftext($banner, 16, 0, $x, $y, $white, $font_path, $text);

			//Upload Image
			imagejpeg( $banner, $banner_dir, 65 );
		}
		
		if(isset($dataForm['thumbnail']) && !empty($dataForm['thumbnail']['name'])) {
			$text = (isset($tourBase['ImageCredit2']))?$tourBase['ImageCredit2']:'';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/tourImage/thumbnail/'. $id.'.jpg';
			$original_file	=	$dataForm['thumbnail']['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$thumbnailHeight 	= 380;
			$thumbnailWidth 	= floor($thumbnailHeight * $originWidth / $originHeight);
			$thumb 				= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			if($dataForm['thumbnail']['type']=='image/png') {
				$source 			= imagecreatefrompng( $original_file );
			} else {
				$source 			= imagecreatefromjpeg( $original_file );
			}
			
			imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($thumb, 255, 255, 255);
			
			$bbox = imagettfbbox(9, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 30;
 			$y = imagesy($thumb)-30;
			
			imagettftext($thumb, 9, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $thumb, $thumnail_dir, 70 );
		}
		
		if(isset($dataForm['tourMap']) && !empty($dataForm['tourMap']['name'])) {
			$map_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/tourMap/'. $id.'.jpg';
			$original_file	=	$dataForm['tourMap']['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$mapWidth 		= 800;
			$mapHeight 		= floor($mapWidth * $originHeight / $originWidth);
			$map 			= imagecreatetruecolor( $mapWidth, $mapHeight );
			$source 		= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($map, $source, 0, 0, 0, 0, $mapWidth, $mapHeight, $originWidth, $originHeight);
			
			//Upload Image
			imagejpeg( $map, $map_dir, 85 );
		}
		
		return $id;
	}
	public function deleteTour($tourID) {
		parent::delete($this->table6, "TourID = '$tourID'"); // Delete tour
		parent::delete($this->table6_fr, "TourID = '$tourID'"); // Delete tour (FR)
		parent::delete($this->table8, "TourID = '$tourID'"); // Delete tour highlights
		parent::delete($this->table8_fr, "TourID = '$tourID'"); // Delete tour highlights (FR)
		parent::delete($this->table9, "TourID = '$tourID'"); // Delete tour inclusions 
		parent::delete($this->table9_fr, "TourID = '$tourID'"); // Delete tour inclusions (FR)
		parent::delete($this->table10, "TourID = '$tourID'"); // Delete tour exclusions
		parent::delete($this->table10_fr, "TourID = '$tourID'"); // Delete tour exclusions (FR)
		parent::delete($this->table27, "TourID = '$tourID'"); // Delete tour FAQs
		parent::delete($this->table27_fr, "TourID = '$tourID'"); // Delete tour FAQs (FR)
		// Delete tour banner image
		$bannerPath		=	ROOT_IMAGE_PATH . 'tourImage/banner/'. $tourID. '.jpg';
		if(file_exists($bannerPath)) 
			unlink($bannerPath);
		// Delete tour thumbnail image
		$thumbnailPath	=	ROOT_IMAGE_PATH . 'tourImage/thumbnail/' . $tourID . '.jpg';
		if (file_exists($thumbnailPath))
			unlink($thumbnailPath);
		// Delete tour map image
		$mapPath		=	ROOT_IMAGE_PATH . 'tourMap/' . $tourID . '.jpg';
		if (file_exists($mapPath))
			unlink($mapPath);
	}
	public function getHighlights($tourID, $extra = NULL) {
		$data	=	array();
		$from	=	$this->table8;
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	$this->table8_fr;
			}
		}
		$sql	=	"SELECT * FROM $from WHERE `TourID`='$tourID' ORDER by `HighlightsOrder` ASC";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$i	=	0;
			foreach($this->result as $value) {
				$data[$i]['HighlightsDescription']	=	$value['HighlightsDescription'];
				$data[$i]['HighlightsOrder']		=	$value['HighlightsOrder'];
				$i++;
			}
		}
		return $data;
	}
	public function getInclusions($tourID, $extra = NULL) {
		$data	=	array();
		$from	=	$this->table9;
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	$this->table9_fr;
			}
		}
		$sql	=	"SELECT * FROM $from WHERE `TourID`='$tourID' ORDER by `InclusionsID` ASC";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$data[]			=	$value['InclusionsDescription'];
			}
		}
		return $data;
	}
	public function getExclusions($tourID, $extra = NULL) {
		$data	=	array();
		$from	=	$this->table10;
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	$this->table10_fr;
			}
		}
		$sql	=	"SELECT * FROM $from WHERE `TourID`='$tourID' ORDER by `ExclusionsID` ASC";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$data[]			=	$value['ExclusionsDescription'];
			}
		}
		return $data;
	}
	public function getFaqs($tourID, $extra = NULL) {
		$data	=	array();
		$from	=	$this->table27;
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	$this->table27_fr;
			}
		}
		$sql	=	"SELECT * FROM $from WHERE `TourID`='$tourID' ORDER by `FaqsID` ASC";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$data[$value['FaqsID']]['FaqsQuestion']		=	$value['FaqsQuestion'];
				$data[$value['FaqsID']]['FaqsContent']		=	$value['FaqsContent'];
			}
		}
		return $data;
	}
	
	public function getTourPerFA($faID) {
		$data	=	array();
		$sql	=	"SELECT * FROM $this->table29 WHERE `FaID`='$faID' ORDER by `TfaID` ASC";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$data[$value['TfaID']]['TourID']		=	$value['TourID'];
			}
		}
		return $data;
	}
	
	public function getItineraries($tourID, $language = NULL) {
		$itineraries_from		=	$this->table17;
		$day_description_from 	=	$this->table18;
		if (!empty($language)) {
			if ($language == 'FR') {
				$itineraries_from		=	$this->table17_fr;
				$day_description_from 	=	$this->table18_fr;
			}
		}

		$sql	=	"SELECT * from $itineraries_from I INNER JOIN $day_description_from D USING (`DayCode`) WHERE I.`TourID`='$tourID' ORDER by `Day` ASC";
		return parent::run($sql);
	}
	
	public function updateItineraries($data = NULL, $extra = NULL) {
		$TourID					=	addslashes($data['id']);
		$itineraries_from 		=	$this->table17;
		$day_description_from	=	$this->table18;
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$itineraries_from		=	$this->table17_fr;
				$day_description_from	=	$this->table18_fr;
			}
		}
		if (!empty($extra['originalID'])) {
			$TourID	=	$extra['originalID'];
		}
		$query					=	"SELECT * from $itineraries_from WHERE `TourID`='$TourID'";
		$itineraries			=	parent::run($query);
		if(count($itineraries)>0) {
			foreach($itineraries as $itvalue) {
				parent::delete($day_description_from, "`Daycode`='".$itvalue['DayCode']."'");
			}
		}
		parent::delete($itineraries_from, "`TourID`='".$TourID."'");
		if(count($data['itinerary'])>0) {
				$x=0;
				foreach($data['itinerary'] as $ikey=>$ivalue) {
					$fields	=	array(
						'DayHeader'		=>!empty($ivalue['DayHeader'])?trim(addslashes($ivalue['DayHeader'])):NULL,
						'DayDescription'=>!empty($ivalue['DayDescription'])?trim(htmlspecialchars(addslashes($ivalue['DayDescription']))):NULL,
						'Overnight'		=>!empty($ivalue['Overnight'])?trim(addslashes($ivalue['Overnight'])):NULL,
						'HotelID'		=>!empty($ivalue['HotelID'])?trim(addslashes($ivalue['HotelID'])):NULL,
					);
					parent::insert($day_description_from, $fields);
					$lastID	=	parent::getLastInsertId();

					$fields2	=	array(
						'TourID'		=>$TourID,
						'Day'			=>$ivalue['Day'],
						'DayCode'		=>$lastID,
						'Breakfast'		=>!empty($ivalue['Breakfast'])?1:0,
						'Lunch'			=>!empty($ivalue['Lunch'])?1:0,
						'Dinner'		=>!empty($ivalue['Dinner'])?1:0,
					);
					parent::insert($itineraries_from, $fields2);
					
					if (isset($ivalue['Image']) && !empty($ivalue['Image']['name'])) {
						$thumbnail_dir	=	$_SERVER['DOCUMENT_ROOT'] . '/images/tourImage/day-to-day/' . $TourID . '/';
						if (!is_dir($thumbnail_dir)) {
							mkdir($thumbnail_dir);
						}
						$original_file						=	$ivalue['Image']['tmp_name'];
						list($originWidth, $originHeight)	=	getimagesize($original_file);
						$thumbnailHeight					=	380;
						$thumbnailWidth						=	floor($thumbnailHeight * $originWidth / $originHeight);
						$thumbnail							=	imagecreatetruecolor($thumbnailWidth, $thumbnailHeight);
						$source								=	imagecreatefromjpeg($original_file);
						imagecopyresampled($thumbnail, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
						$imagePath							=	$thumbnail_dir . $TourID . "Day" . $ivalue['Day'] . ".jpg";
						// Upload Image
						imagejpeg($thumbnail, $imagePath, 70);
					}
			}
		}
		return $TourID;
	}
/* 	if(isset($dataForm['tourMap']) && !empty($dataForm['tourMap']['name'])) {
		$map_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/tourMap/'. $id.'.jpg';
		$original_file	=	$dataForm['tourMap']['tmp_name'];
		
		// Get size for Original and New Image
		list( $originWidth,$originHeight ) = getimagesize($original_file);
		$mapWidth 		= 800;
		$mapHeight 		= floor($mapWidth * $originHeight / $originWidth);
		$map 			= imagecreatetruecolor( $mapWidth, $mapHeight );
		$source 		= imagecreatefromjpeg( $original_file );
		
		imagecopyresampled($map, $source, 0, 0, 0, 0, $mapWidth, $mapHeight, $originWidth, $originHeight);
		
		//Upload Image
		imagejpeg( $map, $map_dir, 85 );
	} */
	public function getMonthsOfTravel() {
		$select[]	=	"*";
		$from[]		=	"$this->table22";
		$order[]	=	"`MonthID` ASC";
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
					$groupby
					ORDER BY $order
					$limit
					";
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				$data[$value['MonthID']]		=	$value['Month'];
			}
			return $data;
		} else {
			return false;
		}
	}
	
	
	
	
	
	
	
	
	public function getKeywords($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from		=	"$this->table11";
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	"$this->table11_fr";
			}
		}

		if(isset($id)) {
			$where[]	=	"`KeywordID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"-`KeywordOrder` DESC";
		$order[]		=	"`KeywordID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `KeywordID`":'';
		}
		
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
				$data[$value['KeywordID']]['KeywordFriendlyUrl']		=	$value['KeywordFriendlyUrl'];
				$data[$value['KeywordID']]['KeywordName']				=	$value['KeywordName'];
				$data[$value['KeywordID']]['KeywordDescription']		=	$value['KeywordDescription'];
				$data[$value['KeywordID']]['ImageCredit']				=	$value['ImageCredit'];
				$data[$value['KeywordID']]['KeywordMetaDescription']	=	$value['KeywordMetaDescription'];
				$data[$value['KeywordID']]['KeywordOrder']				=	$value['KeywordOrder'];
				$data[$value['KeywordID']]['Archive']					=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}


	public function updateKeyword($data, $extra = NULL) {
		$imageArray	=	array();
		if(isset($data['image1'])) {
			$imageArray[1]	=	$data['image1'];
		}
		if(isset($data['image2'])) {
			$imageArray[2]	=	$data['image2'];
		}
		if(isset($data['image3'])) {
			$imageArray[3]	=	$data['image3'];
		}
		if(isset($data['image4'])) {
			$imageArray[4]	=	$data['image4'];
		}
		if(isset($data['image5'])) {
			$imageArray[5]	=	$data['image5'];
		}
		unset($data['image1']);
		unset($data['image2']);
		unset($data['image3']);
		unset($data['image4']);
		unset($data['image5']);
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`KeywordID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				if($dkey=="ImageCredit" && !empty($dvalue)) {
					$dvalue	=	implode(',',$dvalue);
					$values[]	=	"`ImageCredit`='$dvalue'";
					continue;
				}else if($dkey=="KeywordName" && !empty($dkey)) {
					$values[]	=	"`KeywordFriendlyUrl`='".StrToUrl($dvalue)."'";
				}
				$dvalue	=	trim(addslashes($dvalue));
				$values[]	=	"`$dkey`='$dvalue'";
			}

			$from		=	$this->table11;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table11_fr;
				}
			}

			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $from SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				if($dkey=="ImageCredit") {
					$dvalue	=	implode(',',$dvalue);
					$insert[]	=	"`ImageCredit`";
					$values[]	=	"'$dvalue'";
					continue;
				}else if($dkey=="KeywordName" && !empty($dvalue)) {
					$dvalue	=	StrToUrl($dvalue);
					$insert[]	=	"`KeywordFriendlyUrl`";
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				$dvalue	=	trim(addslashes($dvalue));
				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$from		=	$this->table11;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table11_fr;
				}
				$insert[]	=	"`KeywordID`";
				$values[]	=	"'" . $extra['originalID'] . "'";
			}

			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $from ($insert) VALUES ($values)";
		}

		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();

		for($xcount=1; $xcount<=5; $xcount++) {
			if(isset($imageArray[$xcount])) {
				$text = (isset($data['ImageCredit'][$xcount-1]))?$data['ImageCredit'][$xcount-1]:'';
				$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/keyword/'.$xcount.'/banner/'. $id.'.jpg';
				
				if(empty($imageArray[$xcount]['tmp_name'])) {
					if(file_exists($_SERVER['DOCUMENT_ROOT'].'/images/keyword/'.$xcount.'/original/'. $id.'.jpg')) {
						$original_file	=	$_SERVER['DOCUMENT_ROOT'].'/images/keyword/'.$xcount.'/original/'. $id.'.jpg';
					}
				} else {
					$original_file	=	$imageArray[$xcount]['tmp_name'];
				}
				
				
				// Get size for Original and New Image
				list( $originWidth,$originHeight ) = getimagesize($original_file);
				$bannerWidth 		= 340;
				$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
				$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
				$source 			= imagecreatefromjpeg( $original_file );
				
				imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
				
				$font_path = FONT_PATH.'Roboto-Medium.ttf';
				$white = imagecolorallocate($banner, 255, 255, 255);
				
				$bbox = imagettfbbox(8, 45, $font_path, $text);
	
				// Set the cordinates so its next to the first text
				$x = 22;
				$y = imagesy($banner)-22;
				
				imagettftext($banner, 10, 0, $x, $y, $white, $font_path, $text);
				
				//Upload Image
				imagejpeg( $banner, $banner_dir, 100);
				
				//Upload Original
				$file_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/keyword/'.$xcount.'/original/'. $id.'.jpg';
				move_uploaded_file($original_file,$file_dir);
			}
		}

		return $id;
	}

	public function deleteKeyword($id) {
		parent::delete($this->table11, "KeywordID = '$id'"); // Delete keyword
		parent::delete($this->table11_fr, "KeywordID = '$id'"); // Delete keyword (FR)
		// Delete original images and banner images
		for ($i = 1; $i <= 5; $i++) {
			$originalImagePath	=	ROOT_IMAGE_PATH . 'keyword/' . $i . '/original/' . $id . '.jpg';
			$bannerImagePath	=	ROOT_IMAGE_PATH . 'keyword/' . $i . '/banner/' . $id . '.jpg';
			if (file_exists($originalImagePath)) {
				unlink($originalImagePath);
			}
			if (file_exists($bannerImagePath)) {
				unlink($bannerImagePath);
			}
		}
	}

    public function getStandaloneLandingPages($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from		=	"$this->table66";

		if(isset($id)) {
			$where[]	=	"`StandaloneLandingPageID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`StandaloneLandingPageID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `StandaloneLandingPageID`":'';
		}
		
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
				$data[$value['StandaloneLandingPageID']]['StandaloneLandingPageFriendlyUrl']		=	$value['StandaloneLandingPageFriendlyUrl'];
				$data[$value['StandaloneLandingPageID']]['StandaloneLandingPageName']				=	$value['StandaloneLandingPageName'];
				$data[$value['StandaloneLandingPageID']]['StandaloneLandingPageDescription']		=	$value['StandaloneLandingPageDescription'];
				$data[$value['StandaloneLandingPageID']]['ImageCredit']				                =	$value['ImageCredit'];
				$data[$value['StandaloneLandingPageID']]['StandaloneLandingPageMetaDescription']	=	$value['StandaloneLandingPageMetaDescription'];
				$data[$value['StandaloneLandingPageID']]['Archive']					                =	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}

	public function updateStandaloneLandingPage($data) {
		$imageArray	=	array();
		if(isset($data['image1'])) {
			$imageArray[1]	=	$data['image1'];
		}
		if(isset($data['image2'])) {
			$imageArray[2]	=	$data['image2'];
		}
		if(isset($data['image3'])) {
			$imageArray[3]	=	$data['image3'];
		}
		if(isset($data['image4'])) {
			$imageArray[4]	=	$data['image4'];
		}
		if(isset($data['image5'])) {
			$imageArray[5]	=	$data['image5'];
		}
		unset($data['image1']);
		unset($data['image2']);
		unset($data['image3']);
		unset($data['image4']);
		unset($data['image5']);
		
		if(isset($data['id'])) {
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`StandaloneLandingPageID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				if($dkey=="ImageCredit" && !empty($dvalue)) {
					$dvalue	=	implode(',',$dvalue);
					$values[]	=	"`ImageCredit`='$dvalue'";
					continue;
				}else if($dkey=="StandaloneLandingPageName" && !empty($dkey)) {
					$values[]	=	"`StandaloneLandingPageFriendlyUrl`='".StrToUrl($dvalue)."'";
				}
				$dvalue	=	trim(addslashes($dvalue));
				$values[]	=	"`$dkey`='$dvalue'";
			}

			$from		=	$this->table66;
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $from SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				if($dkey=="ImageCredit") {
					$dvalue	=	implode(',',$dvalue);
					$insert[]	=	"`ImageCredit`";
					$values[]	=	"'$dvalue'";
					continue;
				}else if($dkey=="StandaloneLandingPageName" && !empty($dvalue)) {
					$dvalue	=	StrToUrl($dvalue);
					$insert[]	=	"`StandaloneLandingPageFriendlyUrl`";
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				$dvalue	=	trim(addslashes($dvalue));
				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$from		=	$this->table66;
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $from ($insert) VALUES ($values)";
		}

		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();

		for($xcount=1; $xcount<=5; $xcount++) {
			if(isset($imageArray[$xcount])) {
				$text = (isset($data['ImageCredit'][$xcount-1]))?$data['ImageCredit'][$xcount-1]:'';
				$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/standalone-landing-pages/'.$xcount.'/banner/'. $id.'.jpg';
				
				if(empty($imageArray[$xcount]['tmp_name'])) {
					if(file_exists($_SERVER['DOCUMENT_ROOT'].'/images/standalone-landing-pages/'.$xcount.'/original/'. $id.'.jpg')) {
						$original_file	=	$_SERVER['DOCUMENT_ROOT'].'/images/standalone-landing-pages/'.$xcount.'/original/'. $id.'.jpg';
					}
				} else {
					$original_file	=	$imageArray[$xcount]['tmp_name'];
				}
				
				
				// Get size for Original and New Image
				list( $originWidth,$originHeight ) = getimagesize($original_file);
				$bannerWidth 		= 340;
				$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
				$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
				$source 			= imagecreatefromjpeg( $original_file );
				
				imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
				
				$font_path = FONT_PATH.'Roboto-Medium.ttf';
				$white = imagecolorallocate($banner, 255, 255, 255);
				
				$bbox = imagettfbbox(8, 45, $font_path, $text);
	
				// Set the cordinates so its next to the first text
				$x = 22;
				$y = imagesy($banner)-22;
				
				imagettftext($banner, 10, 0, $x, $y, $white, $font_path, $text);
				
				//Upload Image
				imagejpeg( $banner, $banner_dir, 100);
				
				//Upload Original
				$file_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/standalone-landing-pages/'.$xcount.'/original/'. $id.'.jpg';
				move_uploaded_file($original_file,$file_dir);
			}
		}

		return $id;
	}

	public function deleteStandaloneLandingPage($id) {
		parent::delete($this->table66, "StandaloneLandingPageID = '$id'"); // Delete keyword
		// Delete original images and banner images
		for ($i = 1; $i <= 5; $i++) {
			$originalImagePath	=	ROOT_IMAGE_PATH . 'standalone-landing-pages/' . $i . '/original/' . $id . '.jpg';
			$bannerImagePath	=	ROOT_IMAGE_PATH . 'standalone-landing-pages/' . $i . '/banner/' . $id . '.jpg';
			if (file_exists($originalImagePath)) {
				unlink($originalImagePath);
			}
			if (file_exists($bannerImagePath)) {
				unlink($bannerImagePath);
			}
		}
	}
	
	public function getDestinationByRegion() {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table14 D JOIN $this->table13 R";
		$where[]	=	"FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)";
		$order[]	=	"DestinationID ASC";
		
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
				$data[$value['RegionID']]['RegionName']										=	$value['RegionName'];
				$data[$value['RegionID']]['Destinations'][$value['DestinationID']]			=	$value['DestinationName'];
			}
			return $data;
		} else {
			return false;
		}
	}
	
	public function getPlaceByDestination() {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table15 P 
						LEFT JOIN $this->table14 D ON (FIND_IN_SET(P.`DestinationIDs`, D.`DestinationID`) OR P.`DestinationID` = D.`DestinationID`)";
		$where[]	=	"1";
		$order[]	=	"PlaceID ASC";
		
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
				if(isset($value['DestinationIDs']) && !empty(isset($value['DestinationIDs']))) {
					$dsplit	=	explode(',',$value['DestinationIDs']);
					foreach($dsplit as $dsplitvalue) {
						$data[$dsplitvalue]['DestinationName']				=	$value['DestinationName'];
						$data[$dsplitvalue]['Places'][$value['PlaceID']]	=	$value['PlaceName'];
					}
				} else {
					$data[$value['DestinationID']]['DestinationName']				=	$value['DestinationName'];
					$data[$value['DestinationID']]['Places'][$value['PlaceID']]	=	$value['PlaceName'];
				}
			}
			return $data;
		} else {
			return false;
		}
	}
	public function getPlaceByProvince() {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table15 P LEFT JOIN $this->table46 D USING (ProvinceID)";
		$where[]	=	"1";
		$order[]	=	"PlaceID ASC";
		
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
				$data[$value['ProvinceID']]['ProvinceName']				=	$value['ProvinceName'];
				$data[$value['ProvinceID']]['Places'][$value['PlaceID']]	=	$value['PlaceName'];
			}
			return $data;
		} else {
			return false;
		}
	}
	
	public function getDestinationByName($id=NULL, $extra=NULL) {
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
				$data[$value['DestinationID']]['DestinationMetaKeywords']		=	$value['DestinationMetaKeywords'];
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

	
	public function getProvinceByName($id=NULL, $extra=NULL) {
		$select[]	=	"*";
		$from[]		=	"$this->table46 PV LEFT JOIN $this->table13 R ON R.`RegionID` = PV.`RegionID`";
		if(isset($id)) {
			$where[]	=	"PV.`ProvinceFriendlyUrl`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"PV.`ProvinceID` ASC";
		
		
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
				$data[$value['ProvinceID']]['ProvinceFriendlyUrl']		=	$value['ProvinceFriendlyUrl'];
				$data[$value['ProvinceID']]['ProvinceName']				=	$value['ProvinceName'];
				$data[$value['ProvinceID']]['ProvinceSecondaryName']		=	$value['ProvinceSecondaryName'];
				$data[$value['ProvinceID']]['ProvinceDescription']		=	$value['ProvinceDescription'];
				$data[$value['ProvinceID']]['ProvinceShortDescription']	=	$value['ProvinceShortDescription'];
				$data[$value['ProvinceID']]['ProvinceMetaDescription']	=	$value['ProvinceMetaDescription'];
				$data[$value['ProvinceID']]['RegionID']						=	$value['RegionID'];
				
				if(isset($value['RegionID'])) {
					$data[$value['ProvinceID']]['Regions'][$value['RegionID']]['RegionFriendlyUrl']			=	$value['RegionFriendlyUrl'];
					$data[$value['ProvinceID']]['Regions'][$value['RegionID']]['RegionName']				=	$value['RegionName'];
				}

				$data[$value['ProvinceID']]['Archive']						=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	
	
	public function getTourByPlace() {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)
							LEFT JOIN $this->table16 HT USING (HotelID)
							 
							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON (FIND_IN_SET(P.`DestinationIDs`, D.`DestinationID`) OR P.`DestinationID` = D.`DestinationID`)
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)";
		$where[]	=	"1";
		$order[]	=	"T.TourID ASC";
		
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
				$data[$value['PlaceID']]['PlaceName']				=	$value['PlaceName'];
				$data[$value['PlaceID']]['Tours'][$value['TourID']]	=	$value['TourID'].' - '.utf8_decode(html_entity_decode($value['TourName']));
			}
			return $data;
		} else {
			return false;
		}
	}
	
	public function getRegion($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from		=	"$this->table13";
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	"$this->table13_fr";
			}
		}
		if(isset($id)) {
			$where[]	=	"`RegionID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`RegionID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `RegionID`":'';
		}
		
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
				$data[$value['RegionID']]['RegionName']				=	stripslashes($value['RegionName']);
				$data[$value['RegionID']]['RegionSecondaryName']	=	stripslashes($value['RegionSecondaryName']);
				$data[$value['RegionID']]['RegionDescription']		=	stripslashes($value['RegionDescription']);
				$data[$value['RegionID']]['RegionShortDescription']	=	stripslashes($value['RegionShortDescription']);
				$data[$value['RegionID']]['RegionMetaTitle']		=	stripslashes($value['RegionMetaTitle']);
				$data[$value['RegionID']]['RegionMetaDescription']	=	stripslashes($value['RegionMetaDescription']);
				$data[$value['RegionID']]['RegionMetaKeywords']		=	stripslashes($value['RegionMetaKeywords']);
				$data[$value['RegionID']]['ImageCredit']			=	stripslashes($value['ImageCredit']);
				$data[$value['RegionID']]['ImageCredit2']			=	stripslashes($value['ImageCredit2']);
				$data[$value['RegionID']]['RegionBannerImgAlt']		=	stripslashes($value['RegionBannerImgAlt']);

				$data[$value['RegionID']]['Archive']				=	$value['Archive'];
				$data[$value['RegionID']]['Hidden']				=	$value['Hidden'];
			}
			return $data;
		} else {
			return false;
		}
	}

	public function getRegionByName($id=NULL, $extra=NULL){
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
				$data[$value['RegionID']]['RegionMetaKeywords']	=	$value['RegionMetaKeywords'];
				$data[$value['RegionID']]['Archive']				=	$value['Archive'];
				$data[$value['RegionID']]['RegionID']				=	$value['RegionID'];
			}
			return $data;
		} else {
			return false;
		}
	}

	public function updateRegion($data, $extra = NULL) {
		if(isset($data['regionImage'])) {
			$regionImage	=	$data['regionImage'];
		}
		unset($data['regionImage']);
		
		if(isset($data['thumbnail'])) {
			$thumbnailImage	=	$data['thumbnail'];
		}
		unset($data['thumbnail']);
		
		if(isset($data['id']))	{ //UPDATE REGION
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`RegionID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				if($dkey == "RegionFriendlyUrl" && empty($dvalue)) {
					//
				}else{
					$dvalue	=	trim(addslashes($dvalue));
					$values[]	=	"`$dkey`='$dvalue'";
				}
			}

			if(empty($data['RegionFriendlyUrl'])){
				$dvalue	=	StrToUrl($data['RegionName']);
				$insert[]	=	"`RegionFriendlyUrl`";
				$values[]	=	"'".addslashes($dvalue)."'";
			}

			$from	=	$this->table13;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table13_fr;
				}
			}

			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $from SET $values WHERE $where";
		} else { //INSERT REGION
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));

				if($dkey == "RegionFriendlyUrl" && empty($dvalue)){
					//
				}else{
					$insert[]	=	"`$dkey`";
					if(empty(trim($dvalue))) {
						$values[]	=	"NULL";
					} else {
						$values[]	=	"'".addslashes($dvalue)."'";
					}
				}
			}

			if(empty($data['RegionFriendlyUrl'])){
				$dvalue	=	StrToUrl($data['RegionName']);
				$insert[]	=	"`RegionFriendlyUrl`";
				$values[]	=	"'".addslashes($dvalue)."'";
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";

			$from		=	$this->table13;
			if (!empty($extra['language']) && !empty($extra['originalID'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table13_fr;
				}
				$insert[]	=	"`RegionID`";
				$values[]	=	"'" . $extra['originalID'] . "'";
			}

			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $from ($insert) VALUES ($values)";
		}
		
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		
		
		if(isset($regionImage)) {
			$text = (isset($data['ImageCredit']))?$data['ImageCredit']:'';
			$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/region/banner/'. $id.'.jpg';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/region/thumbnail/'. $id.'.jpg';
			$original_file	=	$regionImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 1920;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($banner, 255, 255, 255);
			
			$bbox = imagettfbbox(10, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 40;
 			$y = imagesy($banner)-50;
			
			imagettftext($banner, 16, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $banner, $banner_dir, BANNER_IMAGE_QUALITY );
		}
		if(isset($thumbnailImage)) {
			$text = (isset($data['ImageCredit2']))?$data['ImageCredit2']:'';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/region/thumbnail/'. $id.'.jpg';
			$original_file	=	$thumbnailImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$thumbnailHeight 	= 380;
			$thumbnailWidth 	= floor($thumbnailHeight * $originWidth / $originHeight);
			$thumb 				= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($thumb, 255, 255, 255);
			
			$bbox = imagettfbbox(9, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 30;
 			$y = imagesy($thumb)-30;
			
			imagettftext($thumb, 9, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $thumb, $thumnail_dir, 70 );
		}
		
		
		return $id;
	}
	public function deleteRegion($id) {
		parent::delete($this->table47, "RegionID = '$id'"); // Delete related videos
		parent::delete($this->table48, "RegionID = '$id'"); // Delete related additional info
		parent::delete($this->table48_fr, "RegionID = '$id'"); // Delete related additional info (FR)
		parent::delete($this->table13, "RegionID = '$id'"); // Delete region 
		parent::delete($this->table13_fr, "RegionID = '$id'"); // Delete Region (FR)
		// Delete banner image
		$bannerPath		=	ROOT_IMAGE_PATH . 'region/banner/' . $id . '.jpg';
		if (file_exists($bannerPath)) {
			unlink($bannerPath);
		}
		// Delete thumbnail
		$thumbnailPath	=	ROOT_IMAGE_PATH . 'region/thumbnail/' . $id . '.jpg';
		if (file_exists($thumbnailPath)) {
			unlink($thumbnailPath);
		}
	}
	
	
	public function getDestination($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from		=	"$this->table14";
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	"$this->table14_fr";
			}
		}
		if(isset($id)) {
			$where[]	=	"`DestinationID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`DestinationID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `DestinationID`":'';
		}
		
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
				$data[$value['DestinationID']]['DestinationFriendlyUrl']		=	$value['DestinationFriendlyUrl'];
				$data[$value['DestinationID']]['DestinationName']				=	stripslashes($value['DestinationName']);
				$data[$value['DestinationID']]['DestinationSecondaryName']		=	stripslashes($value['DestinationSecondaryName']);
				$data[$value['DestinationID']]['DestinationShortDescription']	=	stripslashes($value['DestinationShortDescription']);
				$data[$value['DestinationID']]['DestinationDescription']		=	stripslashes($value['DestinationDescription']);
				$data[$value['DestinationID']]['DestinationMetaTitle']			=	stripslashes($value['DestinationMetaTitle']);
				$data[$value['DestinationID']]['DestinationMetaDescription']	=	stripslashes($value['DestinationMetaDescription']);
				$data[$value['DestinationID']]['DestinationMetaKeywords']		=	stripslashes($value['DestinationMetaKeywords']);
				$data[$value['DestinationID']]['ImageCredit']					=	stripslashes($value['ImageCredit']);
				$data[$value['DestinationID']]['ImageCredit2']					=	stripslashes($value['ImageCredit2']);
				$data[$value['DestinationID']]['DestinationBannerImgAlt']		=	stripslashes($value['DestinationBannerImgAlt']);

				$data[$value['DestinationID']]['RegionIDs']						=	explode(',',$value['RegionIDs']);
				$data[$value['DestinationID']]['Archive']						=	$value['Archive'];
				$data[$value['DestinationID']]['Hidden']						=	$value['Hidden'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateDestination($data, $extra = NULL) {
		$regions	=	$data['regions'];
		unset($data['regions']);
		
		if(isset($data['destinationImage'])) {
			$destinationImage	=	$data['destinationImage'];
		}
		unset($data['destinationImage']);
		if(isset($data['thumbnail'])) {
			$thumbnailImage	=	$data['thumbnail'];
		}
		unset($data['thumbnail']);
		
		if(isset($data['id']))	{ //UPDATE
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`DestinationID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {

                if($dkey == "DestinationFriendlyUrl" && empty($dvalue)){

                }else{
                    $dvalue	=	trim(addslashes($dvalue));
                    $values[]	=	"`$dkey`='$dvalue'";
                }
            }

            if(empty($data['DestinationFriendlyUrl'])){
                $dvalue	=	StrToUrl($data['DestinationName']);
                $insert[]	=	"`DestinationFriendlyUrl`";
                $values[]	=	"'".addslashes($dvalue)."'";
            }

			$values[]	=	"`RegionIDs`='".implode(',',$regions)."'";

			$from		=	$this->table14;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table14_fr;
				}
			}
			
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
            $sql		=	"UPDATE $from SET $values WHERE $where";
        } else { //INSERT
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));

                if($dkey == "DestinationFriendlyUrl" && empty($dvalue)){
                   //
                }else{
                    $insert[]	=	"`$dkey`";
                    if(empty(trim($dvalue))) {
                        $values[]	=	"NULL";
                    } else {
                        $values[]	=	"'".addslashes($dvalue)."'";
                    }
                }
            }
            
            if(empty($data['DestinationFriendlyUrl'])){
                $dvalue	=	StrToUrl($data['DestinationName']);
                $insert[]	=	"`DestinationFriendlyUrl`";
                $values[]	=	"'".addslashes($dvalue)."'";
            }
            
			$insert[]	=	"`RegionIDs`";
			$values[]	=	"'".implode(',',$regions)."'";
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$from		=	$this->table14;
			if (!empty($extra['language']) && !empty($extra['originalID'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table14_fr;
				}
				$insert[]	=	"`DestinationID`";
				$values[]	=	"'" . $extra['originalID'] . "'";
			}

			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $from ($insert) VALUES ($values)";
        }

        // echo $sql;
        // exit;
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		
		if(isset($destinationImage)) {
			$text = (isset($data['ImageCredit']))?$data['ImageCredit']:'';
			$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/destination/banner/'. $id.'.jpg';
			$original_file	=	$destinationImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 1920;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($banner, 255, 255, 255);
			
			$bbox = imagettfbbox(10, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 40;
 			$y = imagesy($banner)-50;
			
			imagettftext($banner, 16, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $banner, $banner_dir, BANNER_IMAGE_QUALITY );
		}
		if(isset($thumbnailImage)) {
			$text = (isset($data['ImageCredit2']))?$data['ImageCredit2']:'';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/destination/thumbnail/'. $id.'.jpg';
			$original_file	=	$thumbnailImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$thumbnailHeight 	= 380;
			$thumbnailWidth 	= floor($thumbnailHeight * $originWidth / $originHeight);
			$thumb 				= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($thumb, 255, 255, 255);
			
			$bbox = imagettfbbox(9, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 30;
 			$y = imagesy($thumb)-30;
			
			imagettftext($thumb, 9, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $thumb, $thumnail_dir, 70 );
		}
		
		return $id;
	}
	public function deleteDestination($id) {
		parent::delete($this->table47, "DestinationID = '$id'"); // Delete related videos
		parent::delete($this->table48, "DestinationID = '$id'"); // Delete related additional info
		parent::delete($this->table48_fr, "DestinationID = '$id'"); // Delete related additional info (FR)
		parent::delete($this->table14, "DestinationID = '$id'"); // Delete destination
		parent::delete($this->table14_fr, "DestinationID = '$id'"); // Delete destination (FR)
		// Delete banner image
		$imagePath		=	ROOT_IMAGE_PATH . 'destination/banner/' . $id . '.jpg';
		if (file_exists($imagePath)) {
			unlink($imagePath);
		}
		// Delete thumbnail
		$thumbnailPath	=	ROOT_IMAGE_PATH .  'destination/thumbnail/' . $id . '.jpg';
		if (file_exists($thumbnailPath)) {
			unlink($thumbnailPath);
		}
	}

	public function getPlace($id=NULL, $extra=NULL, $orderByName=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *, P.`Archive` AS PlaceArchive, P.`Hidden` AS PlaceHidden";
		$from		=	"$this->table15 P 
							LEFT JOIN $this->table14 D ON (P.`DestinationID` = D.`DestinationID` OR FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`))
							LEFT JOIN $this->table46 PV ON P.`ProvinceID` = PV.`ProvinceID`
						";
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	"$this->table15_fr P
								LEFT JOIN $this->table14 D ON (P.`DestinationID` = D.`DestinationID` OR FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`))
								LEFT JOIN $this->table46 PV ON P.`ProvinceID` = PV.`ProvinceID`
							";
			}
		}
		if(isset($id)) {
			$where[]	=	"`PlaceID`='$id'";
		} else {
			$where[]	=	"1";
		}

		if(isset($orderByName)) $order[]	=	"P.`PlaceName` ASC";
		else $order[]	=	"`PlaceID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `PlaceID`":'';
		}
		
		$select		=	implode(', ',$select);
		// $from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$order		=	(isset($order) && count($order)>0)? implode(', ',$order):'';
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
				if(isset($extra['orderPlaceName'])) {
					$data[stripslashes($value['PlaceName'])]['PlaceFriendlyUrl']		=	$value['PlaceFriendlyUrl'];
					$data[stripslashes($value['PlaceName'])]['DestinationID']			=	$value['DestinationID'];
					$data[stripslashes($value['PlaceName'])]['ParentPlaceID']			=	$value['ParentPlaceID'];
					$data[stripslashes($value['PlaceName'])]['DestinationName']			=	stripslashes($value['DestinationName']);
					$data[stripslashes($value['PlaceName'])]['PlaceID']					=	$value['PlaceID'];
					$data[stripslashes($value['PlaceName'])]['ImageCredit']				=	stripslashes($value['ImageCredit']);
					$data[stripslashes($value['PlaceName'])]['ImageCredit2']			=	stripslashes($value['ImageCredit2']);
					$data[stripslashes($value['PlaceName'])]['PlaceDescription']		=	stripslashes($value['PlaceDescription']);
					$data[stripslashes($value['PlaceName'])]['PlaceMetaDescription']	=	stripslashes($value['PlaceMetaDescription']);
					$data[stripslashes($value['PlaceName'])]['DestinationIDs']			=	explode(',',$value['DestinationIDs']);
					$data[stripslashes($value['PlaceName'])]['Archive']					=	$value['PlaceArchive'];
					$data[stripslashes($value['PlaceName'])]['Hidden']					=	$value['PlaceHidden'];
					$data[stripslashes($value['PlaceName'])]['ProvinceID']				=	$value['ProvinceID'];
					$data[stripslashes($value['PlaceName'])]['ProvinceName']			=	stripslashes($value['ProvinceName']);
					$data[stripslashes($value['PlaceName'])]['PlaceGoogleMap']			=	stripslashes($value['PlaceGoogleMap']);
				} else {
					$data[$value['PlaceID']]['PlaceFriendlyUrl']		=	$value['PlaceFriendlyUrl'];
					$data[$value['PlaceID']]['DestinationID']			=	$value['DestinationID'];
					$data[$value['PlaceID']]['ParentPlaceID']			=	$value['ParentPlaceID'];
					$data[$value['PlaceID']]['DestinationName']			=	stripslashes($value['DestinationName']);
					$data[$value['PlaceID']]['PlaceName']				=	stripslashes($value['PlaceName']);
					$data[$value['PlaceID']]['ImageCredit']				=	stripslashes($value['ImageCredit']);
					$data[$value['PlaceID']]['ImageCredit2']			=	stripslashes($value['ImageCredit2']);
					$data[$value['PlaceID']]['PlaceDescription']		=	stripslashes($value['PlaceDescription']);
					$data[$value['PlaceID']]['PlaceMetaDescription']	=	stripslashes($value['PlaceMetaDescription']);
					$data[$value['PlaceID']]['DestinationIDs']			=	explode(',',$value['DestinationIDs']);
					$data[$value['PlaceID']]['Archive']					=	$value['PlaceArchive'];
					$data[$value['PlaceID']]['Hidden']					=	$value['PlaceHidden'];
					$data[$value['PlaceID']]['ProvinceID']				=	$value['ProvinceID'];
					$data[$value['PlaceID']]['ProvinceName']			=	stripslashes($value['ProvinceName']);
					$data[$value['PlaceID']]['PlaceGoogleMap']			=	stripslashes($value['PlaceGoogleMap']);
				}
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updatePlace($data, $extra = NULL) {
		if(isset($data['placeImage'])) {
			$placeImage	=	$data['placeImage'];
		}
		if(isset($data['thumbnail'])) {
			$thumbnailImage	=	$data['thumbnail'];
		}
		if(isset($data['mapImage']) && !empty($data['mapImage']['name'])){
			$mapImage		=	$data['mapImage'];
		}
		unset($data['placeImage']);
		unset($data['thumbnail']);
		unset($data['mapImage']);
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`PlaceID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				if($dkey=="ParentPlaceID" && !empty($dkey)) {
					if($dvalue=='-') {
						$values[]	=	"`$dkey`=NULL";
					} else {
						$values[]	=	"`$dkey`='$dvalue'";
					}
				} else {
					$values[]	=	"`$dkey`='$dvalue'";
				}
				
				if($dkey=="PlaceName" && !empty($dkey)) {
					$dvalue	=	StrToUrl($dvalue);
					$values[]	=	"`PlaceFriendlyUrl`='$dvalue'";
				}
			}

			$from		=	$this->table15;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table15_fr;
				}
			}
			
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $from SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));

				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue)) || $dvalue=='-') {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				
				if($dkey=="PlaceName" && !empty($dkey)) {
					$dvalue	=	StrToUrl($dvalue);
					$insert[]	=	"`PlaceFriendlyUrl`";
					$values[]	=	"'".addslashes($dvalue)."'";
				}
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";

			$from		=	$this->table15;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table15_fr;
				}
				$insert[]	=	"`PlaceID`";
				$values[]	=	"'" . $extra['originalID'] . "'";
			}
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $from ($insert) VALUES ($values)";
		}

		if(isset($_GET['sqltest'])) echo $sql;

		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		
		if(isset($placeImage)) {
			$text = (isset($data['ImageCredit']))?$data['ImageCredit']:'';
			$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/place/banner/'. $id.'.jpg';
			$original_file	=	$placeImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 1920;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($banner, 255, 255, 255);
			
			$bbox = imagettfbbox(10, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 40;
 			$y = imagesy($banner)-50;
			
			imagettftext($banner, 16, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $banner, $banner_dir, BANNER_IMAGE_QUALITY );
		}
		if(isset($thumbnailImage)) {
			$text = (isset($data['ImageCredit2']))?$data['ImageCredit2']:'';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/place/thumbnail/'. $id.'.jpg';
			$original_file	=	$thumbnailImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$thumbnailHeight 	= 380;
			$thumbnailWidth 	= floor($thumbnailHeight * $originWidth / $originHeight);
			$thumb 				= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($thumb, 255, 255, 255);
			
			$bbox = imagettfbbox(9, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 30;
 			$y = imagesy($thumb)-30;
			
			imagettftext($thumb, 9, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $thumb, $thumnail_dir, 70 );
		}
		if(isset($mapImage)){
			$map_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/place/map/' . $id . '.jpg';
			$original_file	=	$mapImage['tmp_name'];

			//Get size for original and new image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$mapWidth 		= 800;
			$mapHeight 		= floor($mapWidth * $originHeight / $originWidth);
			$map 			= imagecreatetruecolor( $mapWidth, $mapHeight );
			$source 		= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($map, $source, 0, 0, 0, 0, $mapWidth, $mapHeight, $originWidth, $originHeight);

			//Upload Image
			imagejpeg( $map, $map_dir, 85 );
		}
		
		return $id;
	}
	public function deletePlace($id) {
		parent::delete($this->table47, "PlaceID = '$id'"); // Delete related videos
		parent::delete($this->table48, "PlaceID = '$id'"); // Delete related additional information
		parent::delete($this->table48_fr, "PlaceID = '$id'"); // Delete related additional information (FR)
		parent::delete($this->table15, "PlaceID = '$id'"); // Delete place
		parent::delete($this->table15_fr, "PlaceID = '$id'"); // Delete place (FR)
		// Delete banner image
		$bannerPath		=	ROOT_IMAGE_PATH . 'place/banner/' . $id . '.jpg';
		if (file_exists($bannerPath)) {
			unlink($bannerPath);
		}
		// Delete thumbnail
		$thumbnailPath	=	ROOT_IMAGE_PATH . 'place/thumbnail/' . $id . '.jpg';
		if (file_exists($thumbnailPath)) {
			unlink($thumbnailPath);
		}
		// Delete map
		$mapPath		=	ROOT_IMAGE_PATH . 'place/map/' . $id . '.jpg';
		if (file_exists($mapPath)) {
			unlink($mapPath);
		}
	}
	
	public function getKeywordLocations($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from		=	"$this->table49";
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	"$this->table49_fr";
			}
		}

		if(isset($id)) {
			$where[]	=	"`KeywordsLocationsID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`KeywordsLocationsID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `KeywordsLocationsID`":'';
		}
		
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
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsFriendlyUrl']		=	$value['KeywordsLocationsFriendlyUrl'];
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsName']				=	stripslashes($value['KeywordsLocationsName']);
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsShortDescription']	=	stripslashes($value['KeywordsLocationsShortDescription']);
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsDescription']		=	stripslashes($value['KeywordsLocationsDescription']);
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsMetaTitle']			=	stripslashes($value['KeywordsLocationsMetaTitle']);
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsMetaDescription']	=	stripslashes($value['KeywordsLocationsMetaDescription']);
				$data[$value['KeywordsLocationsID']]['ImageCredit']							=	stripslashes($value['ImageCredit']);
				$data[$value['KeywordsLocationsID']]['ImageCredit2']						=	stripslashes($value['ImageCredit2']);
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsBannerImgAlt']		=	stripslashes($value['KeywordsLocationsBannerImgAlt']);
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsGoogleMap']			=	stripslashes($value['KeywordsLocationsGoogleMap']);
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsGoogleMapCheck']		=	stripslashes($value['KeywordsLocationsGoogleMapCheck']);

				$data[$value['KeywordsLocationsID']]['RegionIDs']							=	explode(',',$value['RegionIDs']);
				$data[$value['KeywordsLocationsID']]['DestinationIDs']						=	explode(',',$value['DestinationIDs']);
				$data[$value['KeywordsLocationsID']]['ProvinceIDs']							=	explode(',',$value['ProvinceIDs']);
				$data[$value['KeywordsLocationsID']]['PlaceIDs']							=	explode(',',$value['PlaceIDs']);
				$data[$value['KeywordsLocationsID']]['KeywordIDs']							=	explode(',',$value['KeywordIDs']);
				$data[$value['KeywordsLocationsID']]['TourTypeIDs']							=	explode(',',$value['TourTypeIDs']);
				$data[$value['KeywordsLocationsID']]['Archive']								=	$value['Archive'];
				$data[$value['KeywordsLocationsID']]['HideFromSimilarTours']				=	$value['HideFromSimilarTours'];
				$data[$value['KeywordsLocationsID']]['HideFromSearch']						=	$value['HideFromSearch'];
				$data[$value['KeywordsLocationsID']]['KeywordLocationMenuType']				=	$value['KeywordLocationMenuType'];
                $data[$value['KeywordsLocationsID']]['ShowPopularTripsOnly']                =   $value['ShowPopularTripsOnly'];
			}
			return $data;
		} else {
			return false;
		}
	}
	
	public function updateKeywordLocations($data, $extra = NULL) {
		if(isset($data['regions'])) {
			$regions	=	$data['regions'];
			unset($data['regions']);
		}
		
		if(isset($data['destinations'])) {
			$destinations	=	$data['destinations'];
			unset($data['destinations']);
		}
		
		if(isset($data['provinces'])) {
			$provinces	=	$data['provinces'];
			unset($data['provinces']);
		}
		
		if(isset($data['places'])) {
			$places	=	$data['places'];
			unset($data['places']);
		}
		
		if(isset($data['keywords'])) {
			$keywords	=	$data['keywords'];
			unset($data['keywords']);
		}
		if(isset($data['tourtypes'])) {
			$tourtypes	=	$data['tourtypes'];
			unset($data['tourtypes']);
		}
		
		if(isset($data['KeywordLocationsImage'])) {
			$destinationImage	=	$data['KeywordLocationsImage'];
		}
		unset($data['KeywordLocationsImage']);
		if(isset($data['thumbnail'])) {
			$thumbnailImage	=	$data['thumbnail'];
		}
		unset($data['thumbnail']);
		
		if(isset($data['mapImage']) && !empty($data['mapImage']['name'])){
			$mapImage		=	$data['mapImage'];
		}
		unset($data['mapImage']);
		
		
		if(isset($data['KeywordsLocationsGoogleMapCheck'])) {
			$data['KeywordsLocationsGoogleMapCheck']	=	$data['KeywordsLocationsGoogleMapCheck'];
		} else {
			$data['KeywordsLocationsGoogleMapCheck']	=	'N';
		}
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`KeywordsLocationsID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				$values[]	=	"`$dkey`='$dvalue'";
				if($dkey=="KeywordsLocationsName" && !empty($dkey)) {
					$dvalue	=	StrToUrl($dvalue);
					$values[]	=	"`KeywordsLocationsFriendlyUrl`='$dvalue'";
				}
			}
			
			$values[]	=	"`RegionIDs`='".implode(',',$regions)."'";
			$values[]	=	"`DestinationIDs`='".implode(',',$destinations)."'";
			$values[]	=	"`ProvinceIDs`='".implode(',',$provinces)."'";
			$values[]	=	"`PlaceIDs`='".implode(',',$places)."'";
			$values[]	=	"`KeywordIDs`='".implode(',',$keywords)."'";
			$values[]	=	"`TourTypeIDs`='".implode(',',$tourtypes)."'";
			
			$from		=	$this->table49;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table49_fr;
				}
			}

			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $from SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));

				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue)) && trim($dvalue) != 0) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
			}
			
			$insert[]	=	"`RegionIDs`";
			$values[]	=	"'".implode(',',$regions)."'";
			
			$insert[]	=	"`DestinationIDs`";
			$values[]	=	"'".implode(',',$destinations)."'";
			
			$insert[]	=	"`ProvinceIDs`";
			$values[]	=	"'".implode(',',$provinces)."'";
			
			$insert[]	=	"`PlaceIDs`";
			$values[]	=	"'".implode(',',$places)."'";
			
			$insert[]	=	"`KeywordIDs`";
			$values[]	=	"'".implode(',',$keywords)."'";
			
			$insert[]	=	"`TourTypeIDs`";
			$values[]	=	"'".implode(',',$tourtypes)."'";
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$from		=	$this->table49;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table49_fr;
				}
				$insert[]	=	"`KeywordsLocationsID`";
				$values[]	=	"'" . $extra['originalID'] . "'";
			}

			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $from ($insert) VALUES ($values)";
		}
		parent::run($sql);
		// $this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		
		if(isset($destinationImage)) {
			$text = (isset($data['ImageCredit']))?$data['ImageCredit']:'';
			$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/keywordslocations/banner/'. $id.'.jpg';
			$original_file	=	$destinationImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 1920;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($banner, 255, 255, 255);
			
			$bbox = imagettfbbox(10, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 40;
 			$y = imagesy($banner)-50;
			
			imagettftext($banner, 16, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $banner, $banner_dir, BANNER_IMAGE_QUALITY );
		}
		if(isset($thumbnailImage)) {
			$text = (isset($data['ImageCredit2']))?$data['ImageCredit2']:'';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/keywordslocations/thumbnail/'. $id.'.jpg';
			$original_file	=	$thumbnailImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$thumbnailHeight 	= 380;
			$thumbnailWidth 	= floor($thumbnailHeight * $originWidth / $originHeight);
			$thumb 				= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($thumb, 255, 255, 255);
			
			$bbox = imagettfbbox(9, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 30;
 			$y = imagesy($thumb)-30;
			
			imagettftext($thumb, 9, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $thumb, $thumnail_dir, 70 );
		}
		if(isset($mapImage)){
			$map_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/keywordslocations/map/' . $id . '.jpg';
			$original_file	=	$mapImage['tmp_name'];

			//Get size for original and new image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$mapWidth 		= 800;
			$mapHeight 		= floor($mapWidth * $originHeight / $originWidth);
			$map 			= imagecreatetruecolor( $mapWidth, $mapHeight );
			$source 		= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($map, $source, 0, 0, 0, 0, $mapWidth, $mapHeight, $originWidth, $originHeight);

			//Upload Image
			imagejpeg( $map, $map_dir, 85 );
		}
		
		return $id;
	}
	public function deleteKeywordLocations($id) {
		parent::delete($this->table49, "KeywordsLocationsID = '$id'"); // Delete keyword location
		parent::delete($this->table49_fr, "KeywordsLocationsID = '$id'"); // Delete keyword location (FR)
		// Delete banner image
		$bannerPath		=	ROOT_IMAGE_PATH . 'keywordslocations/banner/' . $id . '.jpg';
		if (file_exists($bannerPath)) {
			unlink($bannerPath);
		}
		// Delete thumbnail
		$thumbnailPath 	=	ROOT_IMAGE_PATH . 'keywordslocations/thumbnail/' . $id . '.jpg';
		if (file_exists($thumbnailPath)) {
			unlink($thumbnailPath);
		}
		// Delete map
		$mapPath		=	ROOT_IMAGE_PATH . 'keywordslocations/map/' . $id . '.jpg';
		if (file_exists($mapPath)) {
			unlink($mapPath);
		}
	}
	
	public function compareStaticPage($compareStatic=NULL) {
		$sql		=	"SELECT * from $this->table50 WHERE `PageName`='$compareStatic'";
		$compared	=	parent::run($sql);
		if(count($compared)>0) {
			return true;
		} else {
			return false;	
		}
	}
	
	
	public function getHotel($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$select[]	=	"H.`Archive` as `HArchive`";
		$from		=	"$this->table16 H 
						LEFT JOIN $this->table15 P USING (PlaceID) 
						LEFT JOIN $this->table14 D ON (P.`DestinationID` = D.`DestinationID` OR FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`))";
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	"$this->table16_fr H
							LEFT JOIN $this->table15 P USING (PlaceID) 
							LEFT JOIN $this->table14 D ON (P.`DestinationID` = D.`DestinationID` OR FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`))";
			}
		}

		if(isset($id)) {
			$where[]	=	"H.`HotelID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"H.`HotelID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			if($extra['searchType']=='Place')
				$where[]	=	"CONCAT(LOWER(P.`PlaceName`),' ', LOWER(D.`DestinationName`))"." LIKE LOWER('%".$extra['searchTerm']."%')";
			else
				$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by H.`HotelID`":'';
		}
		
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
				$data[$value['HotelID']]['PlaceID']					=	$value['PlaceID'];
				$data[$value['HotelID']]['PlaceName']				=	$value['PlaceName'];
				$data[$value['HotelID']]['DestinationID']			=	$value['DestinationID'];
				$data[$value['HotelID']]['DestinationName']			=	$value['DestinationName'];
				$data[$value['HotelID']]['HotelFriendlyUrl']		=	$value['HotelFriendlyUrl'];
				$data[$value['HotelID']]['HotelName']				=	$value['HotelName'];
				$data[$value['HotelID']]['HotelLink']				=	$value['HotelLink'];
				$data[$value['HotelID']]['HotelDescription']		=	$value['HotelDescription'];
				$data[$value['HotelID']]['HotelMetaDescription']	=	$value['HotelMetaDescription'];
				$data[$value['HotelID']]['HotelRating']				=	$value['HotelRating'];
				$data[$value['HotelID']]['Archive']					=	$value['HArchive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateHotel($data, $extra = NULL) {
		
		if(isset($data['hotelImage'])) {
			$hotelImage	=	$data['hotelImage'];
		}
		unset($data['hotelImage']);
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`HotelID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				$values[]	=	"`$dkey`='$dvalue'";
				if($dkey=="HotelName" && !empty($dkey)) {
					$dvalue	=	StrToUrl($dvalue);
					$values[]	=	"`HotelFriendlyUrl`='$dvalue'";
				}
			}

			$from		=	$this->table16;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table16_fr;
				}
			}

			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $from SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));

				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				
				if($dkey=="HotelName" && !empty($dkey)) {
					$dvalue	=	StrToUrl($dvalue);
					$insert[]	=	"`HotelFriendlyUrl`";
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$from		=	$this->table16;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table16_fr;
				}
				$insert[]	=	"`HotelID`";
				$values[]	=	"'" . $extra['originalID'] . "'";
			}

			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $from ($insert) VALUES ($values)";
		}
		
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		
		if(isset($hotelImage)) {
			$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/hotel/banner/'. $id.'.jpg';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/hotel/thumbnail/'. $id.'.jpg';
			$original_file	=	$hotelImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 1920;
			$thumbnailHeight 	= 380;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$thumbnailWidth 	= floor($thumbnailHeight * $originWidth / $originHeight);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$thumb 				= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
			
			//Upload Image
			imagejpeg( $banner, $banner_dir, BANNER_IMAGE_QUALITY );
			imagejpeg( $thumb, $thumnail_dir, 70 );
		}
		
		
		return $id;
	}
	public function deleteHotel($id) {
		parent::delete($this->table16, "HotelID = '$id'"); // Delete hotel
		parent::delete($this->table16_fr, "HotelID = '$id'"); // Delete hotel (FR)
		// Delete banner image
		$imagePath		=	ROOT_IMAGE_PATH . 'hotel/banner/' . $id . '.jpg';
		if (file_exists($imagePath)) {
			unlink($imagePath);
		}
		// Delete thumbnail
		$thumbnailPath	=	ROOT_IMAGE_PATH . 'hotel/thumbnail/' . $id . '.jpg';
		if (file_exists($thumbnailPath)) {
			unlink($thumbnailPath);
		}
	}
	
	public function getFeaturedActivities($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table28 H 
						LEFT JOIN $this->table15 P USING (PlaceID) 
						LEFT JOIN $this->table14 D ON (P.`DestinationID` = D.`DestinationID` OR FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`))";
		if(isset($id)) {
			$where[]	=	"H.`FaID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"H.`FaID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			if($extra['searchType']=='Place')
				$where[]	=	"CONCAT(LOWER(P.`PlaceName`),' ', LOWER(D.`DestinationName`))"." LIKE LOWER('%".$extra['searchTerm']."%')";
			else
				$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by H.`FaID`":'';
		}
		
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
				$data[$value['FaID']]['PlaceID']			=	$value['PlaceID'];
				$data[$value['FaID']]['PlaceName']			=	$value['PlaceName'];
				$data[$value['FaID']]['DestinationID']		=	$value['DestinationID'];
				$data[$value['FaID']]['DestinationName']	=	$value['DestinationName'];
				$data[$value['FaID']]['FaFriendlyUrl']		=	$value['FaFriendlyUrl'];
				$data[$value['FaID']]['FaName']				=	$value['FaName'];
				$data[$value['FaID']]['FaLink']				=	$value['FaLink'];
				$data[$value['FaID']]['FaDescription']		=	$value['FaDescription'];
				$data[$value['FaID']]['FaMetaDescription']	=	$value['FaMetaDescription'];
				$data[$value['FaID']]['FaRating']			=	$value['FaRating'];
				$data[$value['FaID']]['TourIDs']			=	$value['TourIDs'];
				$data[$value['FaID']]['Archive']			=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateFeaturedActivities($data) {
		
		$TFA	=	$data['TourID'];
		
		if(isset($data['faImage'])) {
			$FaImage	=	$data['faImage'];
		}
		unset($data['faImage']);
		unset($data['TourID']);
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`FaID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				$values[]	=	"`$dkey`='$dvalue'";
				if($dkey=="FaName" && !empty($dkey)) {
					$dvalue	=	StrToUrl($dvalue);
					$values[]	=	"`FaFriendlyUrl`='$dvalue'";
				}
			}
			
			$sql	=	"DELETE FROM $this->table29 WHERE `FaID`='$id' ";
			$this->result = parent::run($sql);
			if(count($TFA)>0) {
				foreach($TFA as $hvalue) {
					$sql	=	"INSERT INTO $this->table29 (`FaID`,`TourID`) VALUES ('$id','$hvalue') ";
					$this->result = parent::run($sql);
				}
			}
			
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table28 SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));

				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				
				if($dkey=="FaName" && !empty($dkey)) {
					$dvalue	=	StrToUrl($dvalue);
					$insert[]	=	"`FaFriendlyUrl`";
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				
				$sql	=	"DELETE FROM $this->table29 WHERE `FaID`='$id' ";
				$this->result = parent::run($sql);
				if(count($TFA)>0) {
					foreach($TFA as $hvalue) {
						$sql	=	"INSERT INTO $this->table29 (`FaID`,`TourID`) VALUES ('$id','$hvalue') ";
						$this->result = parent::run($sql);
					}
				}
				
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table28 ($insert) VALUES ($values)";
		}
		
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		
		if(isset($FaImage)) {
			$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/featuredActivities/banner/'. $id.'.jpg';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/featuredActivities/thumbnail/'. $id.'.jpg';
			$original_file	=	$FaImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 1920;
			$thumbnailHeight 	= 380;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$thumbnailWidth 	= floor($thumbnailHeight * $originWidth / $originHeight);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$thumb 				= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
			
			//Upload Image
			imagejpeg( $banner, $banner_dir, BANNER_IMAGE_QUALITY );
			imagejpeg( $thumb, $thumnail_dir, 70 );
		}
		
		
		return $id;
	}
	public function deleteFeaturedActivities($id) {
		$sql	=	"DELETE from $this->table28 WHERE `FaID`='$id'";
		parent::run($sql);
		
		return;
	}
	
	
	
	public function getDatePrices($tourID, $priceType=NULL) {
		if(!isset($priceType)) {
			$priceType	=	'1';	
		}
		
		$datepricesArray	=	array();

		$sql	=	"SELECT * from $this->table12 M INNER JOIN $this->table19 L USING (DepID) WHERE M.`TourID`='$tourID' AND M.`PriceType`='$priceType' ORDER by M.`DepID` ASC";
		$results	=	parent::run($sql);

		if(count($results)>0) {
			foreach($results as $rvalue) {
				$queryq	=	"SELECT `Discount` from $this->table20 WHERE `DepID`='".$rvalue['DepID']."' AND `DepartureCountry`='".$rvalue['DepartureCountry']."'";
				$resultsq	=	parent::run($queryq);
				
				if($priceType=='1') {
					if(count($resultsq)>0) {
						$datepricesArray[$rvalue['Depart']][$rvalue['DepartureCountry']]['Discount']	=	$resultsq[0]['Discount'];
					}
					$datepricesArray[$rvalue['Depart']][$rvalue['DepartureCountry']]['LandCost']		=	$rvalue['LandCost'];
					$datepricesArray[$rvalue['Depart']][$rvalue['DepartureCountry']]['SingleSup']		=	$rvalue['SingleSup'];
					$datepricesArray[$rvalue['Depart']]['Guaranteed']									=	$rvalue['Guaranteed'];
				}
				if($priceType=='2') {
					//optional extension
					$datepricesArray[$rvalue['NameOfCustomPrice']]['OptionalExt']	=	$rvalue['OptionalExt'];

					if(count($resultsq)>0) {
						$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['Discount']	=	$resultsq[0]['Discount'];
					}

					//start & end place id for optional extention
					if(isset($rvalue['StartPlaceID']) && !empty($rvalue['StartPlaceID'])) {
						// $datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['StartPlaceID']	=	$rvalue['StartPlaceID'];
						$datepricesArray[$rvalue['NameOfCustomPrice']]['StartPlaceID']	=	$rvalue['StartPlaceID'];
					}
					if(isset($rvalue['EndPlaceID']) && !empty($rvalue['EndPlaceID'])) {
						// $datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['EndPlaceID']	=	$rvalue['EndPlaceID'];
						$datepricesArray[$rvalue['NameOfCustomPrice']]['EndPlaceID']	=	$rvalue['EndPlaceID'];
					}

					$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['LandCost']		=	$rvalue['LandCost'];
					$datepricesArray[$rvalue['NameOfCustomPrice']][$rvalue['DepartureCountry']]['SingleSup']		=	$rvalue['SingleSup'];
				}
				
			}
		}
		return $datepricesArray;
	}
    public function getDatesAvailability($tourID) {
        $query  =   "SELECT 
                        DepID, 
                        IF(Depart IS NOT NULL, DATE_FORMAT(Depart, '%e %M %Y'), NameOfCustomPrice) AS Label, 
                        PriceType, 
                        Availability 
                    FROM 
                        master_dates 
                    WHERE 
                        TourID = '$tourID' 
                    ORDER BY 
                        DepID ASC";
        $result =   parent::run($query);

        $availabilities =   array();
        foreach ($result as $value) {
            $availabilities[$value['DepID']]['Label']           =   $value['Label'];
            $availabilities[$value['DepID']]['PriceType']       =   $value['PriceType'];
            $availabilities[$value['DepID']]['Availability']    =   $value['Availability'];
        }

        return $availabilities;
    }
	public function updateDatePrices($data = NULL, $priceType=NULL) {
		
		if(!isset($priceType)) {
			$priceType	=	'1';	
		}
		
		$TourID		=	addslashes($data['id']);
		
		$dateprice	=	isset($data['dateprice'])?$data['dateprice']:$data['custom'];

		$query	=	"SELECT * from $this->table12 WHERE `TourID`='$TourID' AND `PriceType`='".$priceType."'"; 
		
		$discountPrice	=	parent::run($query);
		
		if(count($discountPrice)>0) {
			foreach($discountPrice as $dpvalue) {
				parent::delete("discount_price", "`DepID`='".$dpvalue['DepID']."' AND `PriceType`='".$priceType."'");
			}
		}
		parent::delete("master_dates", "`TourID`='".$TourID."' AND `PriceType`='".$priceType."'");
		parent::delete("land_prices", "`TourID`='".$TourID."' AND `PriceType`='".$priceType."'");
		
		print_r($dateprice);
		foreach($dateprice as $datevalue) {     //foreach departure date
			$fields	=	array(
				'TourID'		=>$TourID,
				'Depart'		=>!empty($datevalue['date'])?trim((addslashes(date('Y-m-d',strtotime($datevalue['date']))))):NULL,
				'Guaranteed'	=>!empty($datevalue['Guaranteed'])?'y':'n',
				'PriceType'		=>$priceType,
			);
			
			if(isset($datevalue['NameOfCustomPrice']) && !empty($datevalue['NameOfCustomPrice'])) {
				$fields['NameOfCustomPrice']		=	$datevalue['NameOfCustomPrice'];
			}
			if(isset($datevalue['StartPlaceID']) && !empty($datevalue['StartPlaceID'])) {
				$fields['StartPlaceID']		=	$datevalue['StartPlaceID'];
			}
			if(isset($datevalue['EndPlaceID']) && !empty($datevalue['EndPlaceID'])) {
				$fields['EndPlaceID']		=	$datevalue['EndPlaceID'];
			}
			if(isset($datevalue['OptionalExtension'])){
				$fields['OptionalExt']		=	'Y';
			}else{
				$fields['OptionalExt']		=	'N';
			}

			parent::insert("master_dates", $fields);
			$DepID	=	parent::getLastInsertId();
			$prices	=	$datevalue['currency'];
			
			
			foreach($prices as $pkey=>$pvalue) {
				$fields2	=	array(
					'TourID'			=>$TourID,
					'DepID'				=>$DepID,
					'DepartureCountry'	=>$pkey,
					'LandCost'			=>!empty($pvalue['LandCost'])?trim((number_format(addslashes(preg_replace('/[^A-Za-z0-9\. -]/', '', $pvalue['LandCost'])), 2, '.', ''))):NULL,
					'SingleSup'			=>!empty($pvalue['SingleSup'])?trim((number_format(addslashes(preg_replace('/[^A-Za-z0-9\. -]/', '', $pvalue['SingleSup'])), 2, '.', ''))):NULL,
				);
							
				$fields3	=	array(
					'DepID'				=>$DepID,
					'DepartureCountry'	=>$pkey,
					'Discount'		=>!empty($pvalue['Discount'])?trim((number_format(addslashes(preg_replace('/[^A-Za-z0-9\. -]/', '', $pvalue['Discount'])), 2, '.', ''))):NULL,
				);
				parent::insert("land_prices", $fields2);
				parent::insert("discount_price", $fields3);
			}
		}
		return $TourID;
	}
    public function updateDatesAvailability($data) {
        $tourID     =   $data['id'];
        $departures =   $data['departures'];
        foreach ($departures as $depID => $availability) {
            parent::update('master_dates', array('Availability' => $availability), "DepID = '$depID' AND TourID = '$tourID'");
        }
        return $tourID;
    }
	public function getSpecialsType() {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table38";
		if(isset($id)) {
			$where[]	=	"`SpecialsTypeID`='$id'";
		} else {
			$where[]	=	"1";
		}
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `SpecialsTypeID`":'';
		}
		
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
				$data[$value['SpecialsTypeID']]				=	stripslashes($value['SpecialsTypeName']);
			}
			return $data;
		} else {
			return false;
		}
	}
	public function getSpecials($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table30 S INNER JOIN $this->table38 ST USING (SpecialsTypeID)";
		if(isset($id)) {
			$where[]	=	"`SpecialsID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`SpecialsID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `SpecialsID`":'';
		}
		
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
				$data[$value['SpecialsID']]['SpecialsName']				=	stripslashes($value['SpecialsName']);
				$data[$value['SpecialsID']]['SpecialsSubTitle']			=	stripslashes($value['SpecialsSubTitle']);
				$data[$value['SpecialsID']]['SpecialsDescription']		=	stripslashes($value['SpecialsDescription']);
				$data[$value['SpecialsID']]['SpecialsOUrl']				=	stripslashes($value['SpecialsOUrl']);
				$data[$value['SpecialsID']]['SpecialsOUrlName']			=	stripslashes($value['SpecialsOUrlName']);
				$data[$value['SpecialsID']]['SpecialsTC']				=	stripslashes($value['SpecialsTC']);
				$data[$value['SpecialsID']]['ImageCredit']				=	stripslashes($value['ImageCredit']);
				$data[$value['SpecialsID']]['SpecialsTypeID']			=	stripslashes($value['SpecialsTypeID']);
				$data[$value['SpecialsID']]['SpecialsTypeName']			=	stripslashes($value['SpecialsTypeName']);
				$data[$value['SpecialsID']]['StartDate']				=	stripslashes($value['StartDate']);
				$data[$value['SpecialsID']]['EndDate']					=	stripslashes($value['EndDate']);
				$data[$value['SpecialsID']]['Archive']					=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateSpecials($data) {
		if(isset($data['specialsImage'])) {
			$specialsImage	=	$data['specialsImage'];
		}
		unset($data['specialsImage']);
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`SpecialsID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				
				if($dkey=="StartDate" || $dkey=="EndDate") {
					$dvalue	=	date('Y-m-d',strtotime($dvalue));
				}
				
				$values[]	=	"`$dkey`='$dvalue'";
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table30 SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));

				$insert[]	=	"`$dkey`";
				
				if($dkey=="StartDate" || $dkey=="EndDate") {
					$dvalue	=	date('Y-m-d',strtotime($dvalue));
				}
				
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table30 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		
		
		if(isset($specialsImage)) {
			$text = (isset($data['ImageCredit']))?$data['ImageCredit']:'';
			$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/special/banner/'. $id.'.jpg';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/special/thumbnail/'. $id.'.jpg';
			$original_file	=	$specialsImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 1920;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($banner, 255, 255, 255);
			
			$bbox = imagettfbbox(10, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 40;
 			$y = imagesy($banner)-50;
			
			imagettftext($banner, 16, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $banner, $banner_dir, BANNER_IMAGE_QUALITY );
		}
		
		
		return $id;
	}
	public function deleteSpecials($id) {
		$sql	=	"DELETE from $this->table30 WHERE `SpecialsID`='$id'";
		return parent::run($sql);
	}
	
	
	
	
	
	
	
	
	public function getAgentDeals($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table39";
		if(isset($id)) {
			$where[]	=	"`AgentEventID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`AgentEventID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `AgentEventID`":'';
		}
		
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
				$data[$value['AgentEventID']]['AgentEventName']				=	stripslashes($value['AgentEventName']);
				$data[$value['AgentEventID']]['ImageCredit']				=	stripslashes($value['ImageCredit']);
				$data[$value['AgentEventID']]['Archive']					=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateAgentDeals($data) {
		if(isset($data['dealsImage'])) {
			$dealsImage	=	$data['dealsImage'];
		}
		unset($data['dealsImage']);
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`AgentEventID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				$values[]	=	"`$dkey`='$dvalue'";
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table39 SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));

				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table39 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();

		if(isset($dealsImage['tmp_name']) && !empty($dealsImage['tmp_name'])) {
			$text = (isset($data['ImageCredit']))?$data['ImageCredit']:'';
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/agent_deals/original/'. $id.'.jpg';
			$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/agent_deals/banner/'. $id.'.jpg';
			$original_file	=	$dealsImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 1600;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($banner, 255, 255, 255);
			
			$bbox = imagettfbbox(10, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 40;
 			$y = imagesy($banner)-50;
			
			imagettftext($banner, 16, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $banner, $banner_dir, AGENT_DEALS_IMAGE_QUALITY );
			imagejpeg( $source, $original_dir, 100 );
		} else {
			if(isset($data['ImageCredit']) && !empty($data['ImageCredit'])) {
				$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/agent_deals/original/'. $id.'.jpg';
				$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/agent_deals/banner/'. $id.'.jpg';
				$text = (isset($data['ImageCredit']))?$data['ImageCredit']:'';
				
				// Get size for Original and New Image
				list( $originWidth,$originHeight ) = getimagesize($original_dir);
				$bannerWidth 		= 1600;
				$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
				$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
				$source 			= imagecreatefromjpeg( $original_dir );
				
				imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
				
				$font_path = FONT_PATH.'Roboto-Medium.ttf';
				$white = imagecolorallocate($banner, 255, 255, 255);
				
				$bbox = imagettfbbox(10, 45, $font_path, $text);
	
				// Set the cordinates so its next to the first text
				$x = 40;
				$y = imagesy($banner)-50;
				
				imagettftext($banner, 16, 0, $x, $y, $white, $font_path, $text);
				//Upload Image
				imagejpeg( $banner, $banner_dir, AGENT_DEALS_IMAGE_QUALITY );	
			} else {
				$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/agent_deals/original/'. $id.'.jpg';
				$banner_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/agent_deals/banner/'. $id.'.jpg';
				$text = (isset($data['ImageCredit']))?$data['ImageCredit']:'';
				
				// Get size for Original and New Image
				list( $originWidth,$originHeight ) = getimagesize($original_dir);
				$bannerWidth 		= 1600;
				$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
				$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
				$source 			= imagecreatefromjpeg( $original_dir );
				
				imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
				//Upload Image
				imagejpeg( $banner, $banner_dir, AGENT_DEALS_IMAGE_QUALITY );	
			}
		}
		return $id;
	}
	public function deleteAgentDeals($id) {
		$sql	=	"DELETE from $this->table39 WHERE `AgentEventID`='$id'";
		return parent::run($sql);
	}
	
	
	
	
	public function getAgentFlyers($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table37 F INNER JOIN $this->table13 R USING (RegionID)";
		if(isset($id)) {
			$where[]	=	"F.`MaterialID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"F.`MaterialID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by F.`MaterialID`":'';
		}
		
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
				$data[$value['MaterialID']]['RegionID']					=	$value['RegionID'];
				$data[$value['MaterialID']]['RegionName']				=	$value['RegionName'];
				$data[$value['MaterialID']]['MaterialTitle']			=	stripslashes($value['MaterialTitle']);
				$data[$value['MaterialID']]['ThumbnailUrl']				=	$value['ThumbnailUrl'];
				$data[$value['MaterialID']]['PdfUrl']					=	$value['PdfUrl'];
				$data[$value['MaterialID']]['DownloadCount']			=	$value['DownloadCount'];
				$data[$value['MaterialID']]['Archive']					=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateAgentFlyers($data) {
		if(isset($data['flyerImage'])) {
			$flyersPDF	=	$data['flyerImage'];
		}
		unset($data['flyerImage']);
		
		
		if(isset($data['thumbsImage'])) {
			$thumbsImage	=	$data['thumbsImage'];
		}
		unset($data['thumbsImage']);
		
		
		if(isset($flyersPDF['tmp_name']) && !empty($flyersPDF['tmp_name'])) {
			$pdf_file_name = $flyersPDF['name'];
			$pdf_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/resource/pdf/'. $pdf_file_name;
			move_uploaded_file($flyersPDF['tmp_name'],$pdf_dir);
		}

		if(isset($thumbsImage['tmp_name']) && !empty($thumbsImage['tmp_name'])) {
			$thumb_file_name = $thumbsImage['name'];
			$thumbnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/resource/thumbnail/'.$thumb_file_name;
			$original_file	=	$thumbsImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 464;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			
			//Upload Image
			imagejpeg( $banner, $thumbnail_dir, AGENT_DEALS_IMAGE_QUALITY );
		}
		
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`MaterialID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				$values[]	=	"`$dkey`='$dvalue'";
			}
			if(isset($pdf_file_name)) {
				$values[]	=	"`PdfUrl`='$pdf_file_name'";
			}
			if(isset($thumb_file_name)) {
				$values[]	=	"`ThumbnailUrl`='$thumb_file_name'";
			}
			
			
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table37 SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));

				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".addslashes($dvalue)."'";
				}
				
			}
			
			if(isset($pdf_file_name)) {
				$insert[]	=	"`PdfUrl`";
				$values[]	=	"'$pdf_file_name'";
			}
			if(isset($thumb_file_name)) {
				$insert[]	=	"`ThumbnailUrl`";
				$values[]	=	"'$thumb_file_name'";
			}
			
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table37 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();

		return $id;
	}
	public function deleteAgentFlyers($id) {
		$sql	=	"SELECT * from $this->table37 WHERE `MaterialID`='$id'";
		$data	=	 parent::run($sql);
		$data	=	$data['0'];
		$pdf_dir		=	$_SERVER['DOCUMENT_ROOT'].'/images/resource/pdf/'. $data['PdfUrl'];
		$thumbnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/resource/thumbnail/'.$data['ThumbnailUrl'];
		unlink($pdf_dir);
		unlink($thumbnail_dir);
		
		$sql	=	"DELETE from $this->table37 WHERE `MaterialID`='$id'";
		return parent::run($sql);
	}
	
	
	public function getAgentVideo($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		/*$from[]		=	"$this->table42 
						LEFT JOIN $this->table13 R USING (RegionID)		
						LEFT JOIN $this->table14 D ON (P.`DestinationID` = D.`DestinationID` OR FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`))"; */
		$from[]		=	"$this->table42 LEFT JOIN $this->table13 R USING (RegionID) LEFT JOIN $this->table14 D USING (DestinationID)";
		if(isset($id)) {
			$where[]	=	"`AgentVideoID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`AgentVideoID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `AgentVideoID`":'';
		}
		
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
		//echo $sql;
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				$data[$value['AgentVideoID']]['DestinationID']		=	stripslashes($value['DestinationID']);
				$data[$value['AgentVideoID']]['DestinationName']	=	stripslashes($value['DestinationName']);
				$data[$value['AgentVideoID']]['RegionID']			=	stripslashes($value['RegionID']);
				$data[$value['AgentVideoID']]['RegionName']			=	stripslashes($value['RegionName']);
				$data[$value['AgentVideoID']]['VideoName']			=	stripslashes($value['VideoName']);
				$data[$value['AgentVideoID']]['VideoUrl']			=	$value['VideoUrl'];
				$data[$value['AgentVideoID']]['DownloadCount']		=	$value['DownloadCount'];
				$data[$value['AgentVideoID']]['Archive']			=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateAgentVideo($data) {;
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`AgentVideoID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";

			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				
				if($dvalue=="OR SELECT A DESTINATION" || $dvalue=="SELECT A REGION" ) {
					continue;
				}
				
				if(empty(trim($dvalue))&& $dkey!="Password") {
					$values[]	=	"`$dkey`=NULL";
				} else {
					$values[]	=	"`$dkey`='".trim(addslashes($dvalue))."'";
				}
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table42 SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				
				$dvalue	=	trim(addslashes($dvalue));
				
				if($dvalue=="OR SELECT A DESTINATION" || $dvalue=="SELECT A REGION" ) {
					continue;
				}

				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))&& $dkey!="Password") {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".trim(addslashes($dvalue))."'";
				}	
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table42 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		
		return $id;
	}
	public function deleteAgentVideo($id) {
		$sql	=	"DELETE from $this->table42 WHERE `AgentVideoID`='$id'";
		return parent::run($sql);
	}
	
	
	public function getGallery($data, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *, IG.`ImageCredit` as `ImageImageCredit`, IG.`Archive` as `ImageArchive`, 
							IG.`PlaceID` AS PID, IG.`DestinationID` AS DID, IG.`RegionID` AS RID, IG.`TourID` AS TID
						";
		$from[]		=	"$this->table43 IG 
							LEFT JOIN $this->table6 R USING (TourID) 
							LEFT JOIN $this->table15 P USING (PlaceID) 
							LEFT JOIN $this->table28 F USING (FaID)
							LEFT JOIN $this->table13 RG USING (RegionID)
							LEFT JOIN $this->table14 D ON D.`DestinationID` = IG.`DestinationID`
						";
		if(isset($data['edit'])) {
			$where[]	=	"`ImageID`='".$data['edit']."'";
		} else if(isset($data['place'])) {
			$where[]	=	"`PlaceID`='".$data['place']."'";
		} else if(isset($data['tour'])) {
			$where[]	=	"`TourID`='".$data['tour']."'";
		} else if(isset($data['faID'])) {
			$where[]	=	"`FaID`='".$data['faID']."'";
		} else if(isset($data['region'])) {
			$where[]	=	"`RegionID` = '".$data['region']."'";
		} else if(isset($data['destination'])) {
			$where[]	=	"`DestinationID` = '".$data['destination']."'";
		} else {
			$where[]	=	"1";
		}

		if(isset($data['agentGallery'])) {
			$where[]	=	"`AgentGalleryOnly`='Y'";
		}

		$order[]		=	"`ImageID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$searchTypeSpecify = "";
			if($extra['searchTerm'] === 'ImageCredit') $searchTypeSpecify = 'IG.';
			if($extra['searchTerm'] === 'TourName') $searchTypeSpecify = 'R.';
			if($extra['searchTerm'] === 'DestinationName') $searchTypeSpecify = 'D.';
			if($extra['searchTerm'] === 'RegionName') $searchTypeSpecify = 'RG.';
			$where[]	=	"LOWER(".$searchTypeSpecify."`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `ImageID`":'';
		}
		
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

					
		if(isset($_GET['sqltest'])) echo $sql;
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				$data[$value['ImageID']]['ImageOrder']		=	stripslashes($value['ImageOrder']);
				$data[$value['ImageID']]['Link']			=	stripslashes($value['Link']);
				$data[$value['ImageID']]['Caption']			=	stripslashes($value['Caption']);
				$data[$value['ImageID']]['ImageCredit']		=	stripslashes($value['ImageImageCredit']);
				$data[$value['ImageID']]['PlaceID']			=	stripslashes($value['PID']);
				$data[$value['ImageID']]['PlaceName']		=	stripslashes($value['PlaceName']);
				$data[$value['ImageID']]['TourID']			=	stripslashes($value['TID']);
				$data[$value['ImageID']]['TourName']		=	stripslashes($value['TourName']);
				$data[$value['ImageID']]['FaID']			=	stripslashes($value['FaID']);
				$data[$value['ImageID']]['RegionName']		=	stripslashes($value['RegionName']);
				$data[$value['ImageID']]['RegionID']		=	stripslashes($value['RID']);
				$data[$value['ImageID']]['DestinationName']	=	stripslashes($value['DestinationName']);
				$data[$value['ImageID']]['DestinationID']	=	stripslashes($value['DID']);
				$data[$value['ImageID']]['Archive']			=	$value['ImageArchive'];
				$data[$value['ImageID']]['DownloadCount']	=	stripslashes($value['DownloadCount']);
			}
			return $data;
		} else {
			return false;
		}
	}
	public function uploadGallery($data, $images) {
		$text = (isset($data['ImageCredit']))?$data['ImageCredit']:'';
		
		if(isset($data['place'])) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/places/'. $data['place'].'/';
		}
		if(isset($data['tour'])) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/tours/'. $data['tour'].'/';
		}
		if(isset($data['faID'])) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/featured-activities/'. $data['faID'].'/';
		}
		if(isset($data['DestinationID'])) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/destination/'. $data['DestinationID'].'/';
		}
		if(isset($data['RegionID'])) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/region/'. $data['RegionID'].'/';
		}
		
		//LOGO IMPRINT
		$stamp = imagecreatefromjpeg('https://www.andersonvacations.ca/av-admin/images/av-logo.jpg');
		$marge_right = 20;
		$marge_bottom = 20;
		$sx = imagesx($stamp);
		$sy = imagesy($stamp);
		
		if (!is_dir($original_dir)) {
        	mkdir($original_dir, 0755, true);
			mkdir($original_dir.'large/', 0755, true);
			mkdir($original_dir.'thumbnail/', 0755, true);
        }
		
		
		
		$large_dir		=	$original_dir.'large/';
		$thumbnail_dir		=	$original_dir.'thumbnail/';

		$imageCounter	=	count($images['name']['image']);

		for($xCount=0; $xCount<($imageCounter); $xCount++) {
			$insert	=	$values	=	array();
			$original_file	=	$images['tmp_name']['image'][$xCount];
			$original_name	=	explode('.',$images['name']['image'][$xCount]);
			
			if (file_exists($original_dir.StrToUrl($original_name[0]).'.jpg')) {
				$sql		=	"SELECT * FROM $this->table43";
				$this->result = parent::run($sql);
				$countFiles	=	count($this->result[0]);
				$original_name	=	StrToUrl($original_name[0])."_".($countFiles+1).'.jpg';
			} else {
				$original_name	=	StrToUrl($original_name[0]).'.jpg';
			}
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$largeWidth 		= 2048;
			$largeHeight 		= floor($largeWidth * $originHeight / $originWidth);
			$large 				= imagecreatetruecolor( $largeWidth, $largeHeight );
			$thumbnailWidth 	= 360;
			$thumbnailHeight 	= floor($thumbnailWidth * $originHeight / $originWidth);
			$thumbnail 			= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
			
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($large, $source, 0, 0, 0, 0, $largeWidth, $largeHeight, $originWidth, $originHeight);
			imagecopyresampled($thumbnail, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
			
			imagecopy($large, $stamp, imagesx($large) - $sx - $marge_right, imagesy($large) - $sy - $marge_bottom, 0, 0, imagesx($stamp), imagesy($stamp)); // Create AA image
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($large, 255, 255, 255);
			
			$bbox = imagettfbbox(10, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 40;
 			$y = imagesy($large)-50;
			
			imagettftext($large, 16, 0, $x, $y, $white, $font_path, $text);
			
			//Upload Image
			imagejpeg( $large, $large_dir.$original_name, AGENT_DEALS_IMAGE_QUALITY );
			imagejpeg( $thumbnail, $thumbnail_dir.$original_name, THUMNBAIL_QUALITY );
			imagejpeg( $source, $original_dir.$original_name, 100 );
			
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert[]	=	"`Archive`";
			$values[]	=	"'".$data['Archive']."'";
			
			$insert[]	=	"`Link`";
			$values[]	=	"'".$original_name."'";
			
			$insert[]	=	"`Caption`";
			$values[]	=	"'".addslashes($data['Caption'])."'";
			
			$insert[]	=	"`ImageCredit`";
			$values[]	=	"'".addslashes($data['ImageCredit'])."'";

			$insert[]	=	"`ImageOrder`";
			$values[]	=	(!empty($data['ImageOrder']))? "'".$data['ImageOrder']."'" : 'NULL';
			
			if(isset($data['place'])) {
				$insert[]	=	"`PlaceID`";
				$values[]	=	"'".$data['place']."'";
			}
			if(isset($data['tour'])) {
				$insert[]	=	"`TourID`";
				$values[]	=	"'".$data['tour']."'";
			}
			if(isset($data['faID'])) {
				$insert[]	=	"`FaID`";
				$values[]	=	"'".$data['faID']."'";
			}
			if(isset($data['RegionID'])){
				$insert[]	=	"`RegionID`";
				$values[]	=	"'".$data['RegionID']."'";
			}
			if(isset($data['DestinationID'])){
				$insert[]	=	"`DestinationID`";
				$values[]	=	"'".$data['DestinationID']."'";
			}
			if(isset($data['AgentGalleryOnly'])){
				$insert[]	=	"`AgentGalleryOnly`";
				$values[]	=	"'Y'";
			}
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table43 ($insert) VALUES ($values)";
			
			$this->result = parent::run($sql);
			
		}
		if(isset($data['place'])) {
			return "&place=".$data['place'];
		}
		if(isset($data['tour'])) {
			return "&tour=".$data['tour'];
		}
		if(isset($data['faID'])) {
			return "&faID=".$data['faID'];
		}
	}
	
	
	public function updateGallery($data) {
		
		
		
		if(isset($data['place'])) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/places/'. $data['place'].'/';
		}
		if(isset($data['tour'])) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/tours/'. $data['tour'].'/';
		}
		if(isset($data['faID'])) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/featured-activities/'. $data['faID'].'/';
		}
		if(isset($data['DestinationID'])) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/destination/'. $data['DestinationID'].'/';
		}
		if(isset($data['RegionID'])) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/region/'. $data['RegionID'].'/';
		}
		
		$large_dir		=	$original_dir.'large/';
		$thumbnail_dir		=	$original_dir.'thumbnail/';
		
		$link	=	(isset($data['Link']))?$data['Link']:'';
		
		//LOGO IMPRINT
		$stamp = imagecreatefromjpeg('https://www.andersonvacations.ca/av-admin/images/av-logo.jpg');
		$marge_right = 20;
		$marge_bottom = 20;
		$sx = imagesx($stamp);
		$sy = imagesy($stamp);
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);	
			unset($data['place']);	
			unset($data['Link']);
			$where[]	=	"`ImageID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	(!empty($dvalue))? "'".trim(addslashes($dvalue))."'" : "NULL";
				
				if(isset($dkey) && $dkey=="tour") {
					$dkey	=	"TourID";
				}
				
				$values[]	=	"`$dkey`=$dvalue";
			}

			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			
			$sql		=	"UPDATE $this->table43 SET $values WHERE $where";
		}

		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();	
		
		$text = (isset($data['ImageCredit']))? $data['ImageCredit']:'';
		$insert	=	$values	=	array();
		$original_file	=	$original_dir.$link;
		$original_name	=	$link;
		
		// Get size for Original and New Image
		list( $originWidth,$originHeight ) = getimagesize($original_file);
		$largeWidth 		= 2048;
		$largeHeight 		= floor($largeWidth * $originHeight / $originWidth);
		$large 				= imagecreatetruecolor( $largeWidth, $largeHeight );
		$thumbnailWidth 	= 360;
		$thumbnailHeight 	= floor($thumbnailWidth * $originHeight / $originWidth);
		$thumbnail 			= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
		
		$source 			= imagecreatefromjpeg( $original_file );
		
		imagecopyresampled($large, $source, 0, 0, 0, 0, $largeWidth, $largeHeight, $originWidth, $originHeight);
		imagecopyresampled($thumbnail, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
		
		imagecopy($large, $stamp, imagesx($large) - $sx - $marge_right, imagesy($large) - $sy - $marge_bottom, 0, 0, imagesx($stamp), imagesy($stamp)); // Create AA image
		
		$font_path = FONT_PATH.'Roboto-Medium.ttf';
		$white = imagecolorallocate($large, 255, 255, 255);
		
		$bbox = imagettfbbox(10, 45, $font_path, $text);

		// Set the cordinates so its next to the first text
		$x = 40;
		$y = imagesy($large)-50;
		
		imagettftext($large, 16, 0, $x, $y, $white, $font_path, $text);

		//Upload Image
		imagejpeg( $large, $large_dir.$original_name, AGENT_DEALS_IMAGE_QUALITY );
		imagejpeg( $thumbnail, $thumbnail_dir.$original_name, THUMNBAIL_QUALITY );
		imagejpeg( $source, $original_dir.$original_name, 100 );

		return $id;
	}
	
	public function deleteGallery($id) {
		$sql	=	"SELECT * from $this->table43 WHERE `ImageID`='$id'";
		$data	=	parent::run($sql);
		$data	=	$data[0];
		$place	=	$data['PlaceID'];
		$tour	=	$data['TourID'];
		$link	=	$data['Link'];
		if(isset($place)) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/places/'. $place.'/';
		}
		if(isset($tour)) {
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/tours/'. $tour.'/';
		}
		if(isset($data['RegionID'])){
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/region/'. $data['RegionID'].'/';
		}
		if(isset($data['DestinationID'])){
			$original_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/gallery/destination/'. $data['DestinationID'].'/';
		}
		
		unlink($original_dir.$link);
		unlink($original_dir.'large/'.$link);
		unlink($original_dir.'thumbnail/'.$link);
		
		$sql	=	"DELETE from $this->table43 WHERE `ImageID`='$id'";
		return parent::run($sql);
	}
	
	
	
	
	public function getAgent($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table31 LEFT JOIN $this->table36 LID USING (CountryID)";
		if(isset($id)) {
			$where[]	=	"`AgentID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`AgentID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `AgentID`":'';
		}
		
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
				$data[$value['AgentID']]['AgentName']		=	stripslashes($value['AgentName']);
				$data[$value['AgentID']]['Username']		=	stripslashes($value['Username']);
				$data[$value['AgentID']]['Password']		=	stripslashes($value['Password']);
				$data[$value['AgentID']]['Hash']			=	stripslashes($value['Hash']);
				$data[$value['AgentID']]['Agency']			=	stripslashes($value['Agency']);
				$data[$value['AgentID']]['Phone']			=	stripslashes($value['Phone']);
				$data[$value['AgentID']]['Email']			=	stripslashes($value['Email']);
				$data[$value['AgentID']]['CountryID']		=	stripslashes($value['CountryID']);
				$data[$value['AgentID']]['CountryName1']	=	stripslashes($value['CountryName1']);
				$data[$value['AgentID']]['City']			=	stripslashes($value['City']);
				$data[$value['AgentID']]['Consortia']		=	stripslashes($value['Consortia']);
				$data[$value['AgentID']]['Newsletter']		=	stripslashes($value['Newsletter']);
				$data[$value['AgentID']]['Archive']			=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateAgent($data) {;
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`AgentID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";

			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				if($dkey=="Password") {
					if(empty(trim($dvalue)))
						continue;
					else
						$dvalue	=	substr(md5($dvalue.$salt),0,30);
				}
				if(empty(trim($dvalue))&& $dkey!="Password") {
					$values[]	=	"`$dkey`=NULL";
				} else {
					$values[]	=	"`$dkey`='".trim(addslashes($dvalue))."'";
				}
				if($dkey=="Username") {
					$values[]	=	"`hash`='".substr(md5($dvalue.$salt),0,30)."'";
				}
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table31 SET $values WHERE $where";
			//echo $sql; die;
		} else {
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
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table31 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		
		return $id;
	}
	public function deleteAgent($id) {
		$sql	=	"DELETE from $this->table31 WHERE `AgentID`='$id'";
		return parent::run($sql);
	}
	
	
	
	public function getLocalContact($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table26 S
							LEFT JOIN $this->table34 LID USING (LocationID)
							LEFT JOIN $this->table35 SID USING (TeamID)
							";
							
		if(isset($id)) {
			$where[]	=	"`StaffID`='$id'";
		} else {
			$where[]	=	"1";
		}
		$order[]		=	"`StaffID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `StaffID`":'';
		}
		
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
				$data[$value['StaffID']]['Name']			=	stripslashes($value['Name']);
				$data[$value['StaffID']]['Position']		=	stripslashes($value['Position']);
				$data[$value['StaffID']]['Phone']			=	stripslashes($value['Phone']);
				$data[$value['StaffID']]['Email']			=	stripslashes($value['Email']);
				$data[$value['StaffID']]['Skype']			=	stripslashes($value['Skype']);
				$data[$value['StaffID']]['Content']			=	stripslashes($value['Content']);
				$data[$value['StaffID']]['LocationID']		=	stripslashes($value['LocationID']);
				$data[$value['StaffID']]['LocationName']	=	stripslashes($value['LocationName']);
				$data[$value['StaffID']]['TeamID']			=	stripslashes($value['TeamID']);
				$data[$value['StaffID']]['Team']			=	stripslashes($value['Team']);
				$data[$value['StaffID']]['IsLocalContact']	=	stripslashes($value['IsLocalContact']);
				$data[$value['StaffID']]['ImageUrl']		=	$value['ImageUrl'];
				$data[$value['StaffID']]['Archive']			=	$value['Archive'];
			}
			return $data;
		} else {
			return false;
		}
	}
	public function updateLocalContact($data) {
		
		if(isset($data['lcImage'])) {
			$lcImage	=	$data['lcImage'];
		}
		unset($data['lcImage']);

		if(isset($lcImage['tmp_name']) && !empty($lcImage['tmp_name'])) {
			
			
			$teamIDArray 	=	array(
									'1'	=>	'Executive_Team',
									'2'	=>	'Sales_and_marketing_team',
									'3'	=>	'Management_team_member',
									'4'	=>	'Operation_and_reservation_staff',
									'5'	=>	'Tour_directors_and_drive_guides',
								);
			
			$thumb_file_name = $lcImage['name'];
			$thumbnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/staff/'.$teamIDArray[$data['TeamID']].'/'.$thumb_file_name;
			$DB_dir	=	'staff/'.$teamIDArray[$data['TeamID']].'/'.$thumb_file_name;
			$original_file	=	$lcImage['tmp_name'];
			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 150;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);
			
			//Upload Image
			imagejpeg( $banner, $thumbnail_dir, AGENT_DEALS_IMAGE_QUALITY );
		}
		
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);		
			$where[]	=	"`StaffID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";

			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
			
				if(empty(trim($dvalue))) {
					$values[]	=	"`$dkey`=NULL";
				} else {
					$values[]	=	"`$dkey`='".trim(addslashes($dvalue))."'";
				}
			}
			if(isset($DB_dir)) {
				$values[]	=	"`ImageUrl`='".$DB_dir."'";
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table26 SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				
				$dvalue	=	trim(addslashes($dvalue));
				
				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))) {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".trim(addslashes($dvalue))."'";
				}	
			}
			if(isset($DB_dir)) {
				$insert[]	=	"`ImageUrl`";
				$values[]	=	"'".$DB_dir."'";
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
			
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table26 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		
		return $id;
	}
	public function deleteLocalContact($id) {
		$sql	=	"SELECT * from $this->table26 WHERE `StaffID`='$id'";
		$data	=	 parent::run($sql);
		$data	=	$data[0];
		unlink($_SERVER['DOCUMENT_ROOT'].'/images/'.$data['ImageUrl']);
		
		$sql	=	"DELETE from $this->table26 WHERE `StaffID`='$id'";
		return parent::run($sql);
	}
	
	
	public function getContactLocation() {
		$sql	=	"SELECT * FROM $this->table34 ORDER BY `LocationID` ASC";
		return parent::run($sql);
	}
	
	public function getTeam() {
		$sql	=	"SELECT * FROM $this->table35 ORDER BY `TeamID` ASC";
		return parent::run($sql);
	}
	
	public function getCountry($order = NULL) {
        if ($order == 'CountryName') {
            $sql    =   "SELECT * FROM $this->table36 ORDER BY CountryName2 ASC, CountryName1 ASC";
        }
        else {
		    $sql	=	"SELECT * FROM $this->table36 ORDER BY `CountryID` ASC";
        }
		return parent::run($sql);
	}

    public function getCountryName($countryID) {
        $sql    =   "SELECT CountryName1, CountryName2 FROM $this->table36 WHERE CountryID = '$countryID'";
        $result =   parent::run($sql)[0];
        return !empty($result['CountryName2']) ? $result['CountryName2'] : $result['CountryName1'];
    }
	
	public function searchTours($data=NULL) {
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
							LEFT JOIN $this->table14 D ON (P.`DestinationID` = D.`DestinationID` OR FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`))
							LEFT JOIN $this->table46 PV ON P.`ProvinceID` = PV.`ProvinceID`
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)		
							$keywordInclude
							$monthInclude
		 ";

		$where[]	=	"T.`Archive`='N'";
		if(!isset($data['province'])) $where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		if(!isset($data['destination'])) $where[]	=	"(PV.`Archive`='N' OR PV.`Archive` IS NULL)";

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
		if(isset($data['province']) && !empty($data['province'])){
			$where[]	=	"PV.`ProvinceName` = '".$data['province']."'";
		}
		if(isset($data['place']) && !empty($data['place'])){
			$where[]	=	"P.`PlaceName` = '".$data['place']."'";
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
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					GROUP BY $groupby
					ORDER BY T.`Duration` ASC
					";
		if(isset($_GET['searchadmin'])) echo $sql;
		$this->result = parent::run($sql);
		$tourSearch	=	array();
		
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				$tourSearch[$rvalue['TourID']]['TourName']			=	$rvalue['TourName'];
				$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
				$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
				$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
				$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
			}
		}
		return $tourSearch;
	}

	public function updatePopularTrips($data, $type = NULL){
		//Get region or destination ID
		if(isset($type['region'])){
			$currentType 	=	"`RegionID`";
			$currentTypeID	=	$type['region'];
		}else if(isset($type['destination'])){
			$currentType	=	"`DestinationID`";
			$currentTypeID	=	$type['destination'];
		}else if(isset($type['province'])){
			$currentType	=	"`ProvinceID`";
			$currentTypeID	=	$type['province'];
		}else if(isset($type['place'])){
			$currentType	=	"`PlaceID`";
			$currentTypeID	=	$type['place'];
		}else if(isset($type['keywordlocations'])){
			$currentType	=	"`KeywordsLocationsID`";
			$currentTypeID	=	$type['keywordlocations'];
		}

		$where	=	$currentType . "=" . $currentTypeID;
		$query 	=	"DELETE FROM $this->table44
						WHERE $where";

		$this->result = parent::run($query); //delete existing popular tour

		$idx = 1;
		$query = [];
		$successfullyInserted;
		foreach($data as $value){
			$insert[]	=	$currentType;
			$insert[] 	=	"`TourID`";
			$insert[]	=	"`TourOrder`";

			$values[]	=	$currentTypeID;
			$values[]	=	"'$value'";
			$values[]	=	$idx;

			$insert		=	implode(', ', $insert);
			$values		=	implode(', ', $values);

			// //Insert new popular trips with order
			$sql 	=	"INSERT INTO  $this->table44($insert) VALUES($values)";
			$this->result = parent::run($sql);
			if(count($this->result) == 0) $successfullyInserted = false;

			$idx++;
			$insert = (array)null;
			$values = (array)null;
		}

		return ($successfullyInserted == false)? false : true;
	}

	public function getPopularTrips($type = NULL){
		if(isset($type['region'])){ //Get region or destination ID
			$currentType 	=	"`RegionID`";
			$currentTypeID	=	$type['region'];
		}else if(isset($type['destination'])){
			$currentType	=	"`DestinationID`";
			$currentTypeID	=	$type['destination'];
		}else if(isset($type['province'])){
			$currentType	=	"`ProvinceID`";
			$currentTypeID	=	$type['province'];
		}else if(isset($type['place'])){
			$currentType	=	"`PlaceID`";
			$currentTypeID	=	$type['place'];
		}else if(isset($type['keywordlocations'])){
			$currentType	=	"`KeywordsLocationsID`";
			$currentTypeID	=	$type['keywordlocations'];
		}
		

		$select = 	"PT.`RegionID`, PT.`DestinationID`, PT.`TourID`, PT.`TourOrder`, T.`TourName`";
		$from	=	"$this->table44 AS PT
					INNER JOIN $this->table6 AS T ON T.`TourID` = PT.`TourID`";

		$where[]	=	$currentType . " = " . $currentTypeID;
		$where[]	=	"T.`Archive` = 'N'";

		$order 	=	"PT.`TourOrder` ASC";
		
		$where		=	implode(' AND ',$where);

		$query = "SELECT $select FROM $from WHERE $where ORDER BY $order";
		$this->result = parent::run($query);

		if(count($this->result) > 0){
			return $this->result;
		}

		return false;
	}
	
	public function searchToursForKeyword($data=NULL, $keywordID){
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
		$orderby    =   "T.`Duration` DESC";

		$sql		=	"SELECT $select FROM $from WHERE $where AND ($option) GROUP BY $groupby ORDER BY $orderby";
		$this->result = parent::run($sql);

		if(isset($_GET['sqltestk'])){ echo $sql; }
        if (isset($_GET['admin'])) debug($this->result);

		$tourSearch = array();
		foreach($this->result as $rkey=>$rvalue){
			$tourSearch[$rvalue['TourID']]['TourName']			=	str_replace("â€“", "&mdash;", $rvalue['TourName']);
			$tourSearch[$rvalue['TourID']]['TourFriendlyUrl']	=	$rvalue['TourFriendlyUrl'];
			$tourSearch[$rvalue['TourID']]['Months']			=	$rvalue['Months'];
			$tourSearch[$rvalue['TourID']]['Places']			=	$rvalue['Places'];
			$tourSearch[$rvalue['TourID']]['TourTypeName']		=	$rvalue['TourTypeName'];
		}

		return $tourSearch;
	}
	
	public function updateFeaturedPartner($data){
		//set image
		if(isset($data['thumbsImage'])){ 
			$thumbsImage	=	$data['thumbsImage'];
		}
		unset($data['thumbsImage']);

		if(isset($thumbsImage['tmp_name']) && !empty($thumbsImage['tmp_name'])){

			$upload_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/featured_partner/thumbnail/';
			$file_name	=	$thumbsImage['name'];
			$file_size	=	$thumbsImage['size'];
			$file_tmp_name	=	$thumbsImage['tmp_name'];
			$file_extension	=	strtolower(end(explode('.', $file_name)));

			$upload_path	=	$upload_dir.basename($file_name);
			if(in_array($file_extension, ['jpeg','jpg','png']) && $file_size < 2000000){
				move_uploaded_file($file_tmp_name, $upload_path);
			}
		}

		// Query
		if(isset($data['id'])){	//update
			$id		=	$data['id'];
			unset($data['id']);
			$where[]	=	"`FeaturedPartnerID` = $id";
			$value[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";

			foreach($data as $dkey=>$dvalue){
				$dvalue	=	trim(addslashes($dvalue));
				$values[]	=	"`$dkey`='$dvalue'";
			}
			if(isset($thumbsImage['name'])) {
				$values[]	=	"`ThumbnailUrl`='".$thumbsImage['name']."'";
			}

			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->table45 SET $values WHERE $where";

		}else{ //insert
			foreach($data as $dkey=>$dvalue){
				$dvalue	=	trim(addslashes($dvalue));
				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))){
					$values[]	=	"NULL";
				}else{
					$values[]	=	"'".addslashes($dvalue)."'";
				}
			}

			if(isset($thumbsImage['name'])){
				$insert[]	=	"`ThumbnailUrl`";
				$values[]	=	"'".$thumbsImage['name']."'";
			}
			
			$insert[]	=	"`Addedby`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";
	
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->table45 ($insert) VALUES ($values)";
		}

		if(isset($_GET['testadmin'])) echo $sql;
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();

		return $id;
	}

	public function getFeaturedPartner($id = NULL){
		$select[]	=	"*";
		$from[]		=	"$this->table45 AS FP";
		
		if(isset($id)){
			$where[]	=	"WHERE FP.`FeaturedPartnerID` = $id";
		}

		$order[]	=	"FP.`FeaturedPartnerOrder` ASC, FP.`FeaturedPartnerID` ASC";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	(isset($where) && count($where)>0)?implode(' AND ',$where):'';
		$order		=	(isset($order) && count($order)>0)?implode(', ',$order):'';

		$sql	=	"SELECT $select
						FROM $from
						$where
						ORDER BY $order
					";

		$this->result = parent::run($sql);
		if(count($this->result) > 0){
			$data	=	array();
			foreach($this->result as $value){
				$data[$value['FeaturedPartnerID']]['FeaturedPartnerTitle']		=		$value['FeaturedPartnerTitle'];
				$data[$value['FeaturedPartnerID']]['ThumbnailUrl']				=		$value['ThumbnailUrl'];
				$data[$value['FeaturedPartnerID']]['FeaturedPartnerLink']		=		$value['FeaturedPartnerLink'];
				$data[$value['FeaturedPartnerID']]['Archive']					=		$value['Archive'];
			}
			return $data;
		}

		return false;
	}

	public function deleteFeaturedPartner($id){
		//Unlink Image
		$sql = "SELECT * FROM $this->table45 WHERE `FeaturedPartnerID`=".$id;
		$data	=	parent::run($sql);
		$data	=	$data['0'];
		$thumbnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/featured_partner/thumbnail/'.$data['ThumbnailUrl'];
		unlink($thumbnail_dir);

		$sql	=	"DELETE FROM $this->table45 WHERE `FeaturedPartnerID`=".$id;
		return parent::run($sql);
	}

	public function changeFeaturedPartnerOrder($data){
		$idx = 1;
		$success = true;
		foreach($data as $dvalue){
			$sql	=	"UPDATE $this->table45 SET `FeaturedPartnerOrder` = $idx WHERE `FeaturedPartnerID` = $dvalue";
			$idx++;
			$this->result = parent::run($sql);
			if(!$this->result) $success = false;
		}

		return $success;
	}

	public function updateProvince($data, $extra = NULL){
		if(isset($data['regions'])){
			$region	=	$data['regions'];
			$region = $region[array_key_first($region)];
		}
		unset($data['regions']);

		//Image
		if(isset($data['ProvinceImage'])){
			$provinceImage	=	$data['ProvinceImage'];
		}
		unset($data['ProvinceImage']);
		if(isset($data['thumbnail'])) {
			$thumbnailImage	=	$data['thumbnail'];
		}
		unset($data['thumbnail']);

		if(isset($data['id'])){ //edit
			$id	=	$data['id'];
			unset($data['id']);

			$where[]	=	"`ProvinceID`='$id'";
			$values[]	=	"`Modifiedby`='".$_SESSION['LoggedStatus']['ID']."'";

			foreach($data as $dkey=>$dvalue){

                if($dkey == "ProvinceFriendlyUrl" && empty($dvalue)){
                    //
                }else{
                    $dvalue	=	trim(addslashes($dvalue));
                    $values[]	=	"`$dkey`='$dvalue'";
                }
            }
            
            if(empty($data['ProvinceFriendlyUrl'])){
                $dvalue 	= 	StrToUrl($data['ProvinceName']);
                $insert[]   =   "`ProvinceFriendlyUrl`";
                $values[]   =   "'".addslashes($dvalue)."'";
            }

			if(isset($region)) {$values[]	=	"`RegionID`='".$region."'";}

			$from		=	$this->table46;
			if (!empty($extra['language'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table46_fr;
				}
			}

			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $from SET $values WHERE $where";
		}else{ //add
			foreach($data as $dkey=>$dvalue){
				$dvalue = trim(addslashes($dvalue));

                if($dkey == "ProvinceFriendlyUrl" && empty($dvalue)){
                    //
                }else{
                    $insert[]	=	"`$dkey`";
                    if(empty(trim($dvalue))){
                        $values[]	=	"NULL";
                    }else{
                        $values[]	=	"'".addslashes($dvalue)."'";
                    }
                }
            }

            if(empty($data['ProvinceFriendlyUrl'])){
                $dvalue = StrToUrl($data['ProvinceName']);
                $insert[]   =   "`ProvinceFriendlyUrl`";
                $values[]   =   "'".addslashes($dvalue)."'";
            }

			$insert[]	=	"`RegionID`";
			$values[]	=	"'".$region."'";

			$insert[]	=	"`AddedBy`";
			$values[]	=	"'".$_SESSION['LoggedStatus']['ID']."'";

			$from		=	$this->table46;
			if (!empty($extra['language']) && !empty($extra['originalID'])) {
				if ($extra['language'] == 'FR') {
					$from	=	$this->table46_fr;
				}
				$insert[]	=	"`ProvinceID`";
				$values[]	=	"'" . $extra['originalID'] . "'";
			}

			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $from ($insert) VALUES ($values)";
		}//end of else
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();

		if(isset($provinceImage)){
			$text = (isset($data['ImageCredit']))? $data['ImageCredit'] : '';
			$banner_dir	= 	$_SERVER['DOCUMENT_ROOT'].'/images/province/banner/'. $id .'.jpg';
			$original_file	=	$provinceImage['tmp_name'];

			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$bannerWidth 		= 1920;
			$bannerHeight 		= floor($bannerWidth * $originHeight / $originWidth);
			$banner 			= imagecreatetruecolor( $bannerWidth, $bannerHeight );
			$source 			= imagecreatefromjpeg( $original_file );

			imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originWidth, $originHeight);

			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($banner, 255, 255, 255);
			$bbox = imagettfbbox(10, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 40;
			$y = imagesy($banner)-50;
			imagettftext($banner, 16, 0, $x, $y, $white, $font_path, $text);

			//Upload Image
			imagejpeg( $banner, $banner_dir, BANNER_IMAGE_QUALITY );
		}

		if(isset($thumbnailImage)){
			$text = (isset($data['ImageCredit2']))?$data['ImageCredit2']:'';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/province/thumbnail/'. $id.'.jpg';
			$original_file	=	$thumbnailImage['tmp_name'];

			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$thumbnailHeight 	= 380;
			$thumbnailWidth 	= floor($thumbnailHeight * $originWidth / $originHeight);
			$thumb 				= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($thumb, 255, 255, 255);
			
			$bbox = imagettfbbox(9, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 30;
 			$y = imagesy($thumb)-30;
			
			imagettftext($thumb, 9, 0, $x, $y, $white, $font_path, $text);

			//Upload Image
			imagejpeg( $thumb, $thumnail_dir, 70 );
		}

		return $id;
	}

	public function getProvince($id=NULL, $extra=NULL){
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from		=	"$this->table46";
		if (!empty($extra['language'])) {
			if ($extra['language'] == 'FR') {
				$from	=	"$this->table46_fr";
			}
		}

		if(isset($id)){ //Get only one row
			$where[]	=	"`ProvinceID`='$id'";
		}else{
			$where[]	=	"1";
		}

		$order[]	=	"`ProvinceID` DESC";

		//Search
		if(isset($extra['searchTerm'])){
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}

		//Pagination
		if(isset($extra['perPage'])){
			$p			=	isset($extra['p'])? $extra['p']: 0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `ProvinceID`":'';
		}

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
		if(count($this->result)>0){
			$data = array();
			foreach($this->result as $value){
				$data[$value['ProvinceID']]['ProvinceFriendlyUrl']		= 	$value['ProvinceFriendlyUrl'];
				$data[$value['ProvinceID']]['ProvinceName']				=	stripslashes($value['ProvinceName']);
				$data[$value['ProvinceID']]['ProvinceSecondaryName']	=	stripslashes($value['ProvinceSecondaryName']);
				$data[$value['ProvinceID']]['ProvinceShortDescription']	=	stripslashes($value['ProvinceShortDescription']);
				$data[$value['ProvinceID']]['ProvinceDescription']		=	stripslashes($value['ProvinceDescription']);
				$data[$value['ProvinceID']]['ProvinceMetaTitle']		=	stripslashes($value['ProvinceMetaTitle']);
				$data[$value['ProvinceID']]['ProvinceMetaDescription']	=	stripslashes($value['ProvinceMetaDescription']);
				$data[$value['ProvinceID']]['ImageCredit']				=	stripslashes($value['ImageCredit']);
				$data[$value['ProvinceID']]['ImageCredit2']				=	stripslashes($value['ImageCredit2']);
				$data[$value['ProvinceID']]['ProvinceBannerImgAlt']		=	stripslashes($value['ProvinceBannerImgAlt']);
				$data[$value['ProvinceID']]['RegionID']					=	$value['RegionID'];
				$data[$value['ProvinceID']]['Archive']					=	$value['Archive'];
				$data[$value['ProvinceID']]['Hidden']					=	$value['Hidden'];
			}

			return $data;
		}
		return false;
	}
	public function deleteProvince($id) {
		parent::delete($this->table47, "ProvinceID = '$id'"); // Delete related videos
		parent::delete($this->table48, "ProvinceID = '$id'"); // Delete related additional info
		parent::delete($this->table48_fr, "ProvinceID = '$id'"); // Delete related additional info (FR)
		parent::delete($this->table46, "ProvinceID = '$id'"); // Delete province
		parent::delete($this->table46_fr, "ProvinceID = '$id'"); // Delete province (FR)
		// Delete banner image
		$bannerPath		=	ROOT_IMAGE_PATH . 'province/banner/' . $id . '.jpg';
		if (file_exists($bannerPath)) {
			unlink($bannerPath);
		}
		// Delete thumbnail
		$thumbnailPath	=	ROOT_IMAGE_PATH . 'province/thumbnail/' . $id . ".jpg";
		if (file_exists($thumbnailPath)) {
			unlink($thumbnailPath);
		}
	}

	public function getProvinceByRegion(){
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table46 P JOIN $this->table13 R";
		$where[]	=	"R.`RegionID` = P.`RegionID`";
		$order[]	=	"ProvinceID ASC";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$order		=	(isset($order) && count($order)>0)?implode(', ',$order):'';

		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					ORDER BY $order
					";

		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$data	=	array();
			foreach($this->result as $value) {
				$data[$value['RegionID']]['RegionName']								=	$value['RegionName'];
				$data[$value['RegionID']]['Province'][$value['ProvinceID']]			=	$value['ProvinceName'];
			}
			return $data;
		} else {
			return false;
		}
	}

	public function updateVideos($id, $videos = NULL){
		if(isset($videos['province'])){
			$attrName 	= 	"`ProvinceID`";
			$dataValue 	= 	$videos['province'];
		}else if(isset($videos['destination'])){
			$attrName	= 	"`DestinationID`";
			$dataValue 	= 	$videos['destination'];
		}else if(isset($videos['region'])){
			$attrName 	= 	"`RegionID`";
			$dataValue 	= 	$videos['region'];
		}else if(isset($videos['place'])){
			$attrName	=	"`PlaceID`";
			$dataValue	=	$videos['place'];
		}

		$sql	=	"DELETE FROM $this->table47 WHERE $attrName='$id'"; // delete video list
		$this->result = parent::run($sql);

		if(count($videos)>0 && count($dataValue) !== 0){
			foreach($dataValue as $video){
				if(!empty($video)){
					$sql	=	"INSERT INTO $this->table47 ($attrName, `VideoUrl`) VALUES ('$id', '$video') ";
					$this->result = parent::run($sql);
					if(!$this->result) $success = false;
				}
			}
			return true;
		}
		return false;
	}

	public function getVideos($id, $currentPage){
		if($currentPage == "province")			$attrName 	= 	"`ProvinceID`";
		else if($currentPage == "destination") 	$attrName	= 	"`DestinationID`";
		else if($currentPage == "region")		$attrName 	= 	"`RegionID`";
		else if($currentPage == "place") 		$attrName	=	"`PlaceID`";

		$data 	= 	array();
		$sql	=	"SELECT * FROM $this->table47 WHERE $attrName = '$id' ORDER BY `VideoID` ASC";
		$this->result = parent::run($sql);

		if(count($this->result) > 0){
			foreach($this->result as $value){
				$data[]		=	$value['VideoUrl'];
			}
		}
		return $data;
	}

	public function updateAdditionalInfo($id = NULL, $data, $language = NULL){
		if(isset($data['province'])){
			$attrName 	= 	"`ProvinceID`";
			$dataValues =	$data['province'];
		}else if(isset($data['destination'])){
			$attrName	= 	"`DestinationID`";
			$dataValues	=	$data['destination'];
		}else if(isset($data['region'])){
			$attrName 	= 	"`RegionID`";
			$dataValues	=	$data['region'];
		}else if(isset($data['place'])){
			$attrName	=	"`PlaceID`";
			$dataValues	=	$data['place'];
		}

		$from	=	$this->table48;
		if (!empty($language)) {
			if ($language == 'FR') {
				$from	=	$this->table48_fr;
			}
		}

		$sql	=	"DELETE FROM $from WHERE $attrName='$id'";
		$this->result = parent::run($sql);

		if(count($data) > 0 && count($dataValues) !== 0){
			foreach($dataValues as $value){
				$subject = addslashes($value['subject']);
				$desc	 = addslashes($value['description']);

				$sql	=	"INSERT INTO $from ($attrName, `AdditionInfoTitle`, `AdditionalInfoContent`) VALUES ('$id', '$subject', '$desc')";
				$this->result = parent::run($sql);
				if(!$this->result) $success = false;
			}
			return true;
		}
		return false;
	}

	public function getAdditionalInfo($id = NULL, $currentPage, $language = NULL){
		if($currentPage == "province")	$attrName 	= 	"`ProvinceID`";
		else if($currentPage == "destination") 	$attrName	= 	"`DestinationID`";
		else if($currentPage == "region")	$attrName 	= 	"`RegionID`";
		else if($currentPage == "place")	$attrName	=	"`PlaceID`"; 

		$from	=	$this->table48;
		if (!empty($language)) {
			if ($language == 'FR') {
				$from	=	$this->table48_fr;
			}
		}

		$data	=	array();
		$sql	=	"SELECT * FROM $from WHERE $attrName = '$id' ORDER BY `AdditionalInfoID` ASC";
		$this->result = parent::run($sql);

		if(count($this->result) > 0){
			foreach($this->result as $value){
				if($value['AdditionInfoTitle'] || $value['AdditionalInfoContent']){
					$data[$value['AdditionalInfoID']]['AdditionInfoTitle']		=	$value['AdditionInfoTitle'];
					$data[$value['AdditionalInfoID']]['AdditionalInfoContent']	=	$value['AdditionalInfoContent'];
				}
			}
		}

		return $data;
	}

	public function getPlaceByName($id=NULL, $extra=NULL){
		$select[]	=	"*";
		$from[]		=	"$this->table15 AS P 
							LEFT JOIN $this->table14 AS D ON D.`DestinationID` = P.`DestinationID` 
							LEFT JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`) 
						";

		if(isset($id)) $where[]		=	"P.`PlaceFriendlyUrl` = '$id'";
		else $where[]				=	"1";

		$order[]		=	"P.`PlaceID` ASC";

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
		if(count($this->result) > 0){
			$data = array();
			foreach($this->result as $value){
				$data[$value['PlaceID']]['PlaceFriendlyUrl']		=	$value['PlaceFriendlyUrl'];
				$data[$value['PlaceID']]['PlaceName']				=	$value['PlaceName'];
				$data[$value['PlaceID']]['PlaceShortDescription']	=	$value['PlaceDescription'];
				$data[$value['PlaceID']]['RegionIDs']				=	explode(',',$value['RegionIDs']);
				if(isset($value['RegionID'])){
					$data[$value['PlaceID']]['Regions'][$value['RegionID']]['RegionFriendlyUrl']	=	$value['RegionFriendlyUrl'];
					$data[$value['PlaceID']]['Regions'][$value['RegionID']]['RegionName']			=	$value['RegionName'];
				}
			}

			return $data;
		}

		return false;
	}
	
	public function getKeywordLocByName($id=NULL, $extra=NULL){
		$select[]	=	"*";
		$from[]		=	"$this->table49 AS K";

		if(isset($id)) $where[]		=	"K.`KeywordsLocationsFriendlyUrl` = '$id'";
		else $where[]				=	"1";

		$order[]		=	"K.`KeywordsLocationsID` ASC";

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
		if(count($this->result) > 0){
			$data = array();
			foreach($this->result as $value){
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsFriendlyUrl']		=	$value['KeywordsLocationsFriendlyUrl'];
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsName']				=	$value['KeywordsLocationsName'];
				$data[$value['KeywordsLocationsID']]['KeywordsLocationsShortDescription']	=	$value['KeywordsLocationsShortDescription'];
				$data[$value['KeywordsLocationsID']]['RegionIDs']			=	$value['RegionIDs'];
				$data[$value['KeywordsLocationsID']]['DestinationIDs']		=	$value['DestinationIDs'];
				$data[$value['KeywordsLocationsID']]['ProvinceIDs']			=	$value['ProvinceIDs'];
				$data[$value['KeywordsLocationsID']]['PlaceIDs']			=	$value['PlaceIDs'];
				$data[$value['KeywordsLocationsID']]['KeywordIDs']			=	$value['KeywordIDs'];
				$data[$value['KeywordsLocationsID']]['TourTypeIDs']			=	$value['TourTypeIDs'];
			}

			return $data;
		}

		return false;
	}

	public function updateDeals($data){
		//print_r($data);
		if(isset($data['thumbnail'])){ //image
			$thumbnailImage 	=	$data['thumbnail'];
		}
		unset($data['thumbnail']);

		if(isset($data['ImageCredit2'])){ //image credit
			$imageCredit	=	$data['ImageCredit2'];
		}else{
			$imageCredit	=	'';
		}
		//unset($data['ImageCredit2']);

		if(isset($data['id'])){ //get id
			$id	=	$data['id'];
			unset($data['id']);
		}

		$values	=	array();
		foreach($data as $dkey=>$dvalue){ //get data
			$dvalue		=	trim(addslashes($dvalue));
			if(!empty($dvalue)) $values[]	=	"`$dkey` = '" . $dvalue . "'";
		}


		if(isset($id)){ //update
			$values		=	implode(', ',$values);
			$sql 		=	"UPDATE $this->table51 SET $values WHERE `DealsID` = " . $id;
		}else{ //insert
			$values[]	=	"`DateAdded` = NOW()"; //add current time
			$values		=	implode(', ',$values);
			$sql	=	"INSERT INTO $this->table51 SET $values";
		}

		$this->result = parent::run($sql);

		if(!isset($id)) $id	=	parent::getLastInsertId(); //get id if not set
		
		if(isset($thumbnailImage)){
			
			$text = (isset($data['ImageCredit2']))?$data['ImageCredit2']:'';
			$thumnail_dir	=	$_SERVER['DOCUMENT_ROOT'].'/images/deals/thumbnail/'. $id.'.jpg';
			$original_file	=	$thumbnailImage['tmp_name'];

			
			// Get size for Original and New Image
			list( $originWidth,$originHeight ) = getimagesize($original_file);
			$thumbnailHeight 	= 380;
			$thumbnailWidth 	= floor($thumbnailHeight * $originWidth / $originHeight);
			$thumb 				= imagecreatetruecolor( $thumbnailWidth, $thumbnailHeight );
			$source 			= imagecreatefromjpeg( $original_file );
			
			imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumbnailWidth, $thumbnailHeight, $originWidth, $originHeight);
			
			$font_path = FONT_PATH.'Roboto-Medium.ttf';
			$white = imagecolorallocate($thumb, 255, 255, 255);
			
			$bbox = imagettfbbox(9, 45, $font_path, $text);

			// Set the cordinates so its next to the first text
			$x = 30;
 			$y = imagesy($thumb)-30;
			
			imagettftext($thumb, 9, 0, $x, $y, $white, $font_path, $text);

			//Upload Image
			imagejpeg( $thumb, $thumnail_dir, 70 );
		}

		return $id;
	}

	public function getDeals($id=NULL, $extra=NULL){
		$select[]		=	"*";
		$from[]		=	"$this->table51";

		if(isset($id)){
			$where[]	=	"`DealsID` = '$id'";
		}

		$order[]		=	"`DealsID` ASC";

		/* Searching */
		if(isset($extra['searchTerm'])){
			$where[]	=	"`".$extra['searchType']."`"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}

		if(isset($extra['perPage'])){
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `DealsID`":'';
		}

		if(count($where) == 0){	
			$where[]	=	'1';
		}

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

		if(isset($_GET['sqltest'])){
			echo $sql;
		}

		$this->result = parent::run($sql);

		$data	=	array();
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$data[$value['DealsID']]['DealsName']		=	$value['DealsName'];
				$data[$value['DealsID']]['ExpiryDate']		=	$value['ExpiryDate'];
				$data[$value['DealsID']]['Archive']			=	$value['Archive'];
				$data[$value['DealsID']]['RegionID']		=	$value['RegionID'];
				$data[$value['DealsID']]['DestinationID']	=	$value['DestinationID'];
				$data[$value['DealsID']]['ProvinceID']		=	$value['ProvinceID'];
				$data[$value['DealsID']]['PlaceID']			=	$value['PlaceID'];
				$data[$value['DealsID']]['CountryID']		=	$value['CountryID'];
				$data[$value['DealsID']]['KeywordID']		=	$value['KeywordID'];
				$data[$value['DealsID']]['TourID']			=	$value['TourID'];
			}
		}
		return $data;
	}
	public function deleteDeals($id){
		//delete image
		$thumbnail_dir	=	$_SERVER['DOCUMENT_ROOT'] . "/images/deals/thumbnail/".$id.".jpg"; //thumbnail
		unlink($thumbnail_dir);

		//delete data
		$sql	=	"DELETE FROM $this->table51 WHERE `DealsID` = '$id'";
		return parent::run($sql);
	}

	public function getDealsPrices($id){
		$where	=	(isset($id) && !empty($id))? "D.`DealsID` = " . $id : NULL;

		//select price info
		$sql	=	"SELECT * 
						FROM $this->table51 AS D
						LEFT JOIN $this->table52 AS DP USING (DealsID)
						WHERE $where";

		$this->result =	parent::run($sql);


		$data	=	array();
		if(count($this->result)>0) {
			foreach($this->result as $value) {
				$data[$value['DealsID']]['DealsName']		=	$value['DealsName'];
				$data[$value['DealsID']]['ExpiryDate']		=	$value['ExpiryDate'];
				
				if(isset($value['DealPricesID']) && !empty($value['DealPricesID'])){
					$data[$value['DealsID']]['DealsPrices'][$value['DepartureCountry']]['DepID']				=	$value['DepID'];
					$data[$value['DealsID']]['DealsPrices'][$value['DepartureCountry']]['LandCost']				=	$value['LandCost'];
				}
			}
		}
		return $data;
	}

	public function updateDealsPrices($data, $id = NULL){

		//Delete existing data
		$deleteDealsPricesQuery	=	"DELETE *
									FROM $this->table52
									WHERE `DealsID` = $id";

		parent::run($deleteDealsPricesQuery);

		//Insert new data
		foreach($data as $dkey => $dvalue){
			if(!empty($dvalue)){
				$insertDealsPricesQuery	=	"INSERT INTO $this->table52 
												SET `DealsID` = $id,
													`DepartureCountry` = $dkey,
													`LandCost` = $dvalue";

				$this->result =	parent::run($insertDealsPricesQuery);
			}
		}
	}

	public function getFeaturedTours() {
		$select	=	array(
			'FT.TourID',
			'FT.TourOrder',
			'T.TourName',
			'T.TourFriendlyUrl'
		);
		$from	=	$this->table54 . " FT";
		$join	=	array(
			$this->table6 . " T"	=>	'FT.TourID = T.TourID'
		);
		$order	=	array(
			"FT.TourOrder"	=>	"ASC"
		);
		$sql	=	"SELECT " . implode(", ", $select) . " FROM $from";
		foreach ($join as $key => $value) {
			$sql	.=	" JOIN $key ON $value";
		}
		if (!empty($order)) {
			$sql	.=	" ORDER BY";
			foreach ($order as $key => $value) {
				$sql	.=	" $key $value";
			}
		}
		$this->result	=	parent::run($sql);

		$featuredTours	=	array();
		if (count($this->result) > 0) {
			foreach ($this->result as $value) {
				$featuredTours[$value['TourID']]['TourOrder']		=	$value['TourOrder'];
				$featuredTours[$value['TourID']]['TourName']		=	$value['TourName'];
				$featuredTours[$value['TourID']]['TourFriendlyUrl']	=	$value['TourFriendlyUrl'];
			}
		}
		return $featuredTours;
	}

	public function updateFeaturedTours($data) {
		// Delete existing Featured Tours
		parent::delete($this->table54, "1");
		// Insert into table
		$orderCount	=	0;
		foreach ($data as $value) {
			$orderCount++;
			$fields	=	array(
				'TourID'	=>	$value,
				'TourOrder'	=>	$orderCount,
				'AddedBy'	=>	$_SESSION['LoggedStatus']['ID']
			);
			parent::insert($this->table54, $fields);
		}
		$featuredTours	=	parent::selectAll($this->table54);
		if (count($featuredTours) == count($data)) {
			return true;
		}
		return false;
	}

    public function getTourCodes() {
        $result     =   parent::select("TourID", $this->table6);
        $tourIDs    =   array();
        foreach ($result as $value) {
            $tourIDs[]    =   $value['TourID'];
        }
        return $tourIDs;
    }

    public function cloneTour($oldTourID, $newTourID) {
        // Get the relevant info to clone 
        $tourSelect     =   array(
            'TourTypeID',
            'TOID',
            'TourFriendlyUrl',
            'TourName',
            'TourDescription',
            'TourMetaDescription',
            'TourMetaTitle',
			'TourMetaKeywords',
            'SEOH1Title',
            'StartLoc',
            'EndLoc',
            'PhysicalRating',
            'Duration',
            'PricingFootnote',
            'Deposit',
            'DepositFootnote',
            'KeywordTags',
            'MonthsOfTravel',
            'BookingOnlineAvailable'
        );
		if(CLONE_GALLERY_MAPS) {
			$tourSelect[]	=	'GoogleMap';
			$tourSelect[]	=	'ImageCredit';
			$tourSelect[]	=	'ImageCredit2';
		}
        $tour               =   parent::select(implode(", ", $tourSelect), $this->table6, "TourID = '$oldTourID'")[0];

        $highlightSelect    =   array(
            'HighlightsDescription',
            'HighlightsOrder'
        );
        $highlights         =   parent::select(implode(", ", $highlightSelect), $this->table8, "TourID = '$oldTourID'");

        $inclusionSelect    =   array(
            'InclusionsDescription',
            'Archive'
        );
        $inclusions         =   parent::select(implode(", ", $inclusionSelect), $this->table9, "TourID = '$oldTourID'");

        $exclusionSelect    =   array(
            'ExclusionsDescription',
            'Archive'
        );
        $exclusions         =   parent::select(implode(", ", $exclusionSelect), $this->table10, "TourID = '$oldTourID'");

        $faqSelect  =   array(
            'FaqsQuestion',
            'FaqsContent'
        );
        $faqs               =   parent::select(implode(", ", $faqSelect), $this->table27, "TourID = '$oldTourID'");

        $itinerarySelect    =   array(
            'Day',
            'DayCode',
            'Breakfast',
            'Lunch',
            'Dinner',
        );
        $itineraries        =   parent::select(implode(", ", $itinerarySelect), $this->table17, "TourID = '$oldTourID'");

        $dayDescriptionSelect   =   array(
            'DayHeader',
            'DayDescription',
            'HotelID',
            'Overnight',
            'ModifiedBy'
        );
        $dayDescriptions    =   array();
        foreach ($itineraries as $itinerary) {
            $dayDescriptions[]   =   parent::select(implode(", ", $dayDescriptionSelect), $this->table18, "DayCode = '" . $itinerary['DayCode'] . "'")[0];
        }
		
		
		if(CLONE_GALLERY_MAPS) {
			// Copy Gallery
			$gallerySelect   =   array(
				'ImageOrder',
				'Link',
				'Caption',
				'ImageCredit',
				'RegionID',
				'DestinationID',
				'PlaceID',
				'FaID',
				'AgentGalleryOnly'
			);
			$galleries               =   parent::select(implode(", ", $gallerySelect), $this->table43, "TourID = '$oldTourID'");
			//clone Uploaded tour Map and thumbnail if possible
			if(file_exists(ROOT_IMAGE_PATH.'/tourMap/'.$oldTourID.'.jpg')) {
				copy(ROOT_IMAGE_PATH.'/tourMap/'.$oldTourID.'.jpg',ROOT_IMAGE_PATH.'/tourMap/'.$newTourID.'.jpg');
			}
			if(file_exists(ROOT_IMAGE_PATH.'/tourImage/banner/'.$oldTourID.'.jpg')) {
				copy(ROOT_IMAGE_PATH.'/tourImage/banner/'.$oldTourID.'.jpg',ROOT_IMAGE_PATH.'/tourImage/banner/'.$newTourID.'.jpg');
			}
			if(file_exists(ROOT_IMAGE_PATH.'/tourImage/thumbnail/'.$oldTourID.'.jpg')) {
				copy(ROOT_IMAGE_PATH.'/tourImage/thumbnail/'.$oldTourID.'.jpg',ROOT_IMAGE_PATH.'/tourImage/thumbnail/'.$newTourID.'.jpg');
			}
		}
		
		
        // Update the tour ID to the new one and modify some of the information
        $tour['TourID']             =   $newTourID;
        $tour['Archive']            =   'Y';
        $tour['Addedby']            =   $_SESSION['LoggedStatus']['ID'];

        for ($i = 0; $i < count($highlights); $i++) {
            $highlights[$i]['TourID']   =   $newTourID;
        }
        for ($i = 0; $i < count($inclusions); $i++) {
            $inclusions[$i]['TourID']   =   $newTourID;
        }
        for ($i = 0; $i < count($exclusions); $i++) {
            $exclusions[$i]['TourID']   =   $newTourID;
        }
        for ($i = 0; $i < count($faqs); $i++) {
            $faqs[$i]['TourID'] =   $newTourID;
        }
        for ($i = 0; $i < count($itineraries); $i++) {
            $itineraries[$i]['TourID']  =   $newTourID;
        }
        for ($i = 0; $i < count($dayDescriptions); $i++) {
            $dayDescriptions[$i]['TourID']  =   $newTourID;
        }
		// Copy Gallery
		if(CLONE_GALLERY_MAPS) {
			for ($i = 0; $i < count($galleries); $i++) {
				$galleries[$i]['TourID'] =   $newTourID;
			}
		}

        // Insert the data
        parent::insert($this->table6, $tour);
        foreach ($highlights as $highlight) {
            parent::insert($this->table8, $highlight);
        }
        foreach ($inclusions as $inclusion) {
            parent::insert($this->table9, $inclusion);
        }
        foreach ($exclusions as $exclusion) {
            parent::insert($this->table10, $exclusion);
        }
        foreach ($faqs as $faq) {
            parent::insert($this->table27, $faq);
        }
		// Copy Gallery
		if(CLONE_GALLERY_MAPS) {
			foreach ($galleries as $gallery) {
				parent::insert($this->table43, $gallery);
			}
		}
        for ($i = 0; $i < count($dayDescriptions); $i++) {
            parent::insert($this->table18, $dayDescriptions[$i]);
            $dayCode    =   parent::getLastInsertId();
            $itineraries[$i]['DayCode'] =   $dayCode;
            parent::insert($this->table17, $itineraries[$i]);
        }
        // Insert log
        $tourClone  =   array(
            'OldTourID' =>  $oldTourID,
            'NewTourID' =>  $newTourID,
            'ClonedBy'  =>  $_SESSION['LoggedStatus']['ID']
        );
        parent::insert($this->table55, $tourClone);
    }
	
	//Get Search Keyword Exception
	public function getSearchKeywordException($id = NULL, $extra = NULL){
		$where	=	array();
		
		$select[]=	"*";
		$from[]	=	"$this->table56";
		$order[]	=	"SearchKeywordExceptionID ASC";
		
		if(isset($id)) {
			$where[]	=	"`SearchKeywordExceptionID`='$id'";
		}
		
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `SearchKeywordExceptionID`":'';
		}

		if(isset($params['SearchKeywordExceptionID'])){ //if Search Keyword Exception ID is set
			$where[]	=	"`SearchKeywordExceptionID` = '".$params['SearchKeywordExceptionID']."'";
		}

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	(count($where) > 0)? implode(' AND ', $where) : "1";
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
		if(isset($_GET['sqltest'])){
			print_r($extra);
			echo $sql;
		}

		$result = parent::run($sql);

		$data = array();
		if(is_array($result)){
			foreach($result as $rkey => $rvalue){
				$data[$rvalue['SearchKeywordExceptionID']]['SearchKeywordException']	=	$rvalue['SearchKeywordException'];
				$data[$rvalue['SearchKeywordExceptionID']]['Archive']					=	$rvalue['Archive'];
			}
		}
		return $data;
	}

	//Update Search Keyword Exception
	public function updateSearchKeywordException($params = NULL){
		$form	=	$params;

		//get SearchKeywordExceptionID
		if(isset($form['SearchKeywordExceptionID']) && !empty($form['SearchKeywordExceptionID'])){
			$SearchKeywordExceptionID	=	$form['SearchKeywordExceptionID'];
		}
		unset($form['SearchKeywordExceptionID']);

		$values	=	array();
		foreach($form as $fkey => $fvalue){
			if($fvalue == '-') $fvalue	=	null;
			$values[]	=	$fkey . " = '" . addslashes($fvalue) . "'";
		}

		$values	=	implode(', ', $values);

		if(isset($SearchKeywordExceptionID)){ // update
			$query	=	"UPDATE $this->table56 SET " . $values . " WHERE `SearchKeywordExceptionID` = '$SearchKeywordExceptionID'";
		}else{ //insert
			$query	=	"INSERT INTO $this->table56 SET " . $values;
		}

		$result = parent::run($query);

		if(!isset($SearchKeywordExceptionID)) $SearchKeywordExceptionID	=	parent::getLastInsertId();
		return $SearchKeywordExceptionID;
	}

	//Delete Search Keyword Exception
	public function deleteSearchKeywordException($id = NULL){
		if($id){
			$query	=	"DELETE FROM $this->table56 WHERE `SearchKeywordExceptionID` = $id";
			$result = parent::run($query);
		}
	}
	
	//Get Form Submissions
	public function getFormSubmission($id = NULL, $extra = NULL){
		$where	=	array();
		
		$select[]=	"SQL_CALC_FOUND_ROWS *";

		$from[]	=	"$this->table58 FS INNER JOIN $this->table57 FT USING (FormType)";
		$order[]	=	"FS.FormSubmissionID DESC";
		
		if(isset($id)) {
			$where[]	=	"FS.`FormSubmissionID`='$id'";
		}
		
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
		}
		if(isset($extra['formType'])) {
			$where[]	=	"`formName`LIKE LOWER('%".$extra['formType']."%')";
		}
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by FS.`FormSubmissionID`":'';
		}

		if(isset($params['FormSubmissionID'])){ //if Search Keyword Exception ID is set
			$where[]	=	"FS.`FormSubmissionID` = '".$params['FormSubmissionID']."'";
		}

		$where[]	=	"FT.`FormType` != '6'";

		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	(count($where) > 0)? implode(' AND ', $where) : "1";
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
		if(isset($_GET['sqltest'])){
			print_r($extra);
			echo $sql;
		}

		$result = parent::run($sql);

		$data = array();
		if(is_array($result)){
			foreach($result as $rkey => $rvalue){
				$data[$rvalue['FormSubmissionID']]['FormName']		=	$rvalue['FormName'];
				$data[$rvalue['FormSubmissionID']]['FormType']		=	$rvalue['FormType'];
				$data[$rvalue['FormSubmissionID']]['Name']			=	$rvalue['Name'];
				$data[$rvalue['FormSubmissionID']]['Email']			=	$rvalue['Email'];
				$data[$rvalue['FormSubmissionID']]['Content']		=	$rvalue['Content'];
				$data[$rvalue['FormSubmissionID']]['DateCreated']	=	$rvalue['DateCreated'];
			}
		}
		return $data;
	}
	
	//Delete Form Submissions
	public function deleteFormSubmission($id = NULL){
		if(!empty($id)){
			if(is_array($id)) {
				foreach($id as $idval) {
					$query	=	"DELETE FROM $this->table58 WHERE `FormSubmissionID` = $idval";
					$result = parent::run($query);
				}
			} else if($id=='all') {
				$query	=	"DELETE FROM $this->table58";
				$result = parent::run($query);
			} else {
				$query	=	"DELETE FROM $this->table58 WHERE `FormSubmissionID` = $id";
				$result = parent::run($query);
			}
		}
	}
    // Get the list of all blogs
    public function getBlogs($search) {
        $query  =   "SELECT *
                    FROM $this->table59";
        if (!empty($search['searchType']) && !empty($search['searchTerm'])) {
			if ($search['searchType'] == 'PostName') {
				$query	.=	" WHERE " . $search['searchType'] . " LIKE '%" . $search['searchTerm'] . "%'";
			}
            else if ($search['searchType'] == 'HasDraft') {
                if ($search['searchTerm'] == 'Y') {
                    $query  .=  " WHERE PostSecondaryDraft IS NOT NULL";
                }
                else {
                    $query  .=  " WHERE PostSecondaryDraft IS NULL";
                }
            }
			else {
				$query  .=  " WHERE " . $search['searchType'] . " = '" . $search['searchTerm'] . "'";
			}
        }
        $query  .=  " ORDER BY PublishInitialDate IS NULL DESC, PublishInitialDate DESC";
        if (!empty($search['perPage']) && !empty($search['p'])) {
            $query  .=  " LIMIT " . $search['perPage'] . " OFFSET " . ($search['p'] - 1) * $search['perPage'];
        }
        return parent::run($query);
    }
    public function getTotalBlogCount() {
        $result =   parent::selectAll($this->table59);
        return count($result);
    }
    // Get blog using PostID
    public function getBlog($postID) {
        return parent::selectAll($this->table59, "PostID = '$postID'")[0];
    }
	// Update Blog Post
	public function updateBlog($data) {
        if (!empty($data['PostID'])) {
            $previousPublishStatus  =   parent::select("PublishStatus", $this->table59, "PostID = '" . $data['PostID'] . "'")[0]['PublishStatus'];
            if ($previousPublishStatus == 'N' && isset($data['Publish'])) {
				$publishInitialDate	=	date('Y-m-d H:i:s');
                $publishStatus  	=   'Y';
            }
			else if ($previousPublishStatus == 'Y')	$publishStatus	=	'Y';
        }
        else {
            if (isset($data['Publish'])) {
				$publishStatus  	=   'Y';
				$publishInitialDate	=	date('Y-m-d H:i:s');	
			}
            else $publishStatus  =   'N';
        }

		$update	=	array(
			'PostName'				=>	trim($data['PostName']),
			'PostAuthor'			=>	$_SESSION['LoggedStatus']['ID'],
			'PostContent'			=>	trim($data['PostContent']),
            'LinkTourID'            =>  !empty($data['LinkTourID']) ? $data['LinkTourID'] : NULL,
            'LinkDestinationID'     =>  !empty($data['LinkDestinationID']) ? $data['LinkDestinationID'] : NULL,
            'LinkRegionID'          =>  !empty($data['LinkRegionID']) ? $data['LinkRegionID'] : NULL,
            'LinkProvinceID'        =>  !empty($data['LinkProvinceID']) ? $data['LinkProvinceID'] : NULL,
            'LinkKeywordID'         =>  !empty($data['LinkKeywordID']) ? $data['LinkKeywordID'] : NULL,
			'Archive'				=>	$data['Archive'],
			'PostFriendlyUrl'		=>	trim($data['PostFriendlyUrl']),
			'PostSEOTitle'			=>	trim($data['PostSEOTitle']),
			'PostSEODescription'	=>	!empty($data['PostSEODescription']) ? $data['PostSEODescription'] : NULL,
			'PostSEOKeywords'		=>	!empty($data['PostSEOKeywords']) ? $data['PostSEOKeywords'] : NULL,
		);

		if (!empty($publishStatus))			$update['PublishStatus']		=	$publishStatus;
		if (!empty($publishInitialDate))	$update['PublishInitialDate']	=	$publishInitialDate;

		if (!empty($data['PostID'])) {
			$where   				=	"PostID = '" . $data['PostID'] . "'";
            if (isset($data['SaveDraft'])) {
                $draft  =   $update;
                $update =   array(
                    'PostSecondaryDraft'    =>  http_build_query($draft)
                );
            }
			else {
				$update['PostSecondaryDraft']	=	NULL;
			}
            $update['ModifiedBy']   =   $_SESSION['LoggedStatus']['ID'];
			parent::update($this->table59, $update, $where);
            $postID                 =   $data['PostID'];
		}
		else {
            $update['CreatedBy']    =   $_SESSION['LoggedStatus']['ID'];
			parent::insert($this->table59, $update);
            $postID                 =   parent::getLastInsertId();
		}

		$bannerDir		=	BLOG_BANNER_IMAGE_PATH . $postID . '.jpg';
		$bannerDraftDir	=	BLOG_BANNER_IMAGE_DRAFT_PATH . $postID . '.jpg';

		if (isset($data['Publish'])) {
			if (!empty($data['PostSEOImage']) && !empty($data['PostSEOImage']['name'])) {
				$originalFile  	=  	$data['PostSEOImage']['tmp_name'];
	
				list($originalWidth, $originalHeight)   =   getimagesize($originalFile);
	
				$bannerWidth    =   1920;
				$bannerHeight   =   floor($bannerWidth * $originalHeight / $originalWidth);
				$banner         =   imagecreatetruecolor($bannerWidth, $bannerHeight);
				$source         =   imagecreatefromjpeg($originalFile);
	
				imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originalWidth, $originalHeight);
	
				imagejpeg($banner, $bannerDir, 100);
	
				if (file_exists($bannerDraftDir)) {
					unlink($bannerDraftDir);
				}
				parent::update($this->table59, array('PostSEOImage' => $postID . '.jpg', 'PostSEOImageDraft' => NULL), "PostID = '$postID'");
			}
			else {
				$existingImageDraft	=	parent::select("PostSEOImageDraft", $this->table59, "PostID = '" . $postID . "'")[0]['PostSEOImageDraft'];
				if (!empty($existingImageDraft)) {
					if (file_exists($bannerDraftDir)) {
						rename($bannerDraftDir, $bannerDir);
					}
					parent::update($this->table59, array('PostSEOImage' => $existingImageDraft, 'PostSEOImageDraft' => NULL), "PostID = '$postID'");
				}
			}
		}
		else {
			if (!empty($data['PostSEOImage']) && !empty($data['PostSEOImage']['name'])) {
				$originalFile  	=  	$data['PostSEOImage']['tmp_name'];
	
				list($originalWidth, $originalHeight)   =   getimagesize($originalFile);
	
				$bannerWidth    =   1920;
				$bannerHeight   =   floor($bannerWidth * $originalHeight / $originalWidth);
				$banner         =   imagecreatetruecolor($bannerWidth, $bannerHeight);
				$source         =   imagecreatefromjpeg($originalFile);
	
				imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originalWidth, $originalHeight);
	
				imagejpeg($banner, $bannerDraftDir, 100);
	
				parent::update($this->table59, array('PostSEOImageDraft' => $postID . '.jpg'), "PostID = '$postID'");
			}
			else {
				$existingImage	=	parent::select("PostSEOImage", $this->table59, "PostID = '" . $postID . "'")[0]['PostSEOImage'];
				if (!empty($existingImage)) {
					if (file_exists($bannerDir)) {
						copy($bannerDir, $bannerDraftDir);
						parent::update($this->table59, array('PostSEOImageDraft' => $postID . '.jpg'), "PostID = '$postID'");
					}
				}
			}
		}

        return $postID;
	}
	// Delete a blog post using postID
	public function deleteBlog($postID) {
		parent::delete($this->table59, "PostID = '$postID'");
	}
    // Get the list of tours for the blog edit page
    public function getBlogTours() {
        $result =   parent::select("TourID", $this->table6, "Archive = 'N'", "TourID ASC");
        $tours  =   array();
        foreach ($result as $value) {
            $tours[]    =   $value['TourID'];
        }
        return $tours;
    }
    // Get the list of destinations for the blog edit page
    public function getBlogDestinations() {
        $result         =   parent::select("DestinationID, DestinationName", $this->table14, "Archive = 'N' AND Hidden = 'N'", "DestinationName ASC");
        $destinations   =   array();
        foreach ($result as $value) {
            $destinations[$value['DestinationID']]  =   $value['DestinationName'];
        }
        return $destinations;
    }
    // Get the list of regions for the blog edit page
    public function getBlogRegions() {
        $result     =   parent::select("RegionID, RegionName", $this->table13, "Archive = 'N' AND Hidden = 'N'", "RegionID ASC");
        $regions    =   array();
        foreach ($result as $value) {
            $regions[$value['RegionID']]    =   $value['RegionName'];
        }
        return $regions;
    }
    // Get the list of provinces for the blog edit page
    public function getBlogProvinces() {
        $result     =   parent::select("ProvinceID, ProvinceName", $this->table46, "Archive = 'N' AND Hidden = 'N'", "ProvinceID ASC");
        $provinces  =   array();
        foreach ($result as $value) {
            $provinces[$value['ProvinceID']]    =   $value['ProvinceName'];
        }
        return $provinces;
    }
    // Get the list of keyword tags for the blog edit page
    public function getBlogKeywordTags() {
        $result     =   parent::select("KeywordID, KeywordName", $this->table11, "Archive = 'N'", "KeywordName ASC");
        $keywords   =   array();
        foreach ($result as $value) {
            $keywords[$value['KeywordID']]  =   $value['KeywordName'];
        } 
        return $keywords;
    }
    // Get all newsletter subscribers
    public function getSubscribers($search = NULL) {
        $query  =   "SELECT * FROM $this->table60";
        if (!empty($search['searchType']) && !empty($search['searchTerm'])) {
            if ($search['searchType'] == 'Name' || $search['searchType'] == 'Email') {
                $query	.=	" WHERE " . $search['searchType'] . " LIKE '%" . $search['searchTerm'] . "%'";
            }
            else if ($search['searchType'] == 'Country' || $search['searchType'] == 'IsAgent') {
                $query  .=  " WHERE " . $search['searchType'] . " = '" . $search['searchTerm'] . "'";
            }
			else {
				$query	.=	" WHERE " . $search['searchType'] . " BETWEEN CAST('" . $search['searchTerm']['Start'] . "' AS DATE) AND CAST('" . $search['searchTerm']['End'] . "' AS DATE) + INTERVAL 1 DAY";
			}
        }
        $query  .=  " ORDER BY Timestamp DESC";
        if (!empty($search['perPage']) && !empty($search['p'])) {
            $query  .=  " LIMIT " . $search['perPage'] . " OFFSET " . ($search['p'] - 1) * $search['perPage'];
        }
    
        return parent::run($query);
    }
    // Get a subsciber's data using the SubscriberID
    public function getSubscriber($subscriberID) {
        return parent::selectAll($this->table60, "SubscriberID = '$subscriberID'")[0];
    }
    // Get the total subscriber count
    public function getTotalSubscriberCount() {
        $result =   parent::selectAll($this->table60);
        return count($result);
    }
    // Get subscriber countries
    public function getSubscriberCountries() {
        $result     =   parent::run("SELECT DISTINCT Country FROM $this->table60 ORDER BY Country ASC");
        $countries  =   array();
        foreach ($result as $value) {
            $countries[]    =   $value['Country'];
        }
        return $countries;
    }
    // Delete subscriber
    public function deleteSubscriber($subscriberID) {
        parent::delete($this->table60, "SubscriberID = '$subscriberID'");
    }
	// Get list of terms and conditions based on the category
	public function getTCs($search = NULL) {
		return parent::selectAll($this->table24, "TCCategory = '" . $search['tcCategory'] . "'", "TCOrder ASC");
	}
    // Get data on a single TC
    public function getTC($tcID) {
        return parent::selectAll($this->table24, "TCID = '$tcID'")[0];
    }
	// Get list of TC categories
	public function getTCCategories() {
		return parent::selectAll($this->table61);
	}
    public function updateTC($data, $tcID = NULL) {
        if (!empty($tcID))  parent::update($this->table24, $data, "TCID = '$tcID'");
        else                parent::insert($this->table24, $data);
    }
    public function deleteTC($tcID) {
        parent::delete($this->table24, "TCID = '$tcID'");
    }
    public function getTCCategory($tcCategoryID) {
        return parent::selectAll($this->table61, "TCCategoryID = '$tcCategoryID'")[0];
    }
    public function updateTCCategory($data) {
        $update =   array(
            'TCCategory'            =>  $data['TCCategory'],
            'TCCategoryDescription' =>  $data['TCCategoryDescription'],
            'ModifiedBy'            =>  $_SESSION['LoggedStatus']['ID']
        );
        $tcCategoryID   =   !empty($data['TCCategoryID']) ? $data['TCCategoryID'] : NULL;
        if (!empty($tcCategoryID)) {
            parent::update($this->table61, $update, "TCCategoryID = '" . $data['TCCategoryID'] . "'");
        }
        else {
            parent::insert($this->table61, $update);
            $tcCategoryID   =   parent::getLastInsertId();
        }
        return $tcCategoryID;
    }
    public function deleteTCCategory($tcCategoryID) {
        parent::delete($this->table61, "TCCategoryID = '$tcCategoryID'");
    }
	public function getPayment($paymentID) {
		return parent::selectAll($this->table62, "PaymentID = '$paymentID'")[0];
	}
	public function addPayment($data) {
		$insert	=	array(
			'PaymentType'		=>	'Staff',
            'Description'       =>  !empty($data['Description']) ? $data['Description'] : NULL,
            'TourCode'          =>  !empty($data['TourCode']) ? $data['TourCode'] : NULL,
			// 'StripeTokenID'		=>	$data['StripeTokenID'],
			'StripeCardID'		=>	$data['StripeCardID'],
			'StripeChargeID'	=>	$data['StripeChargeID'],
			'CreatedBy'			=>	$_SESSION['LoggedStatus']['ID']
		);

		parent::insert($this->table62, $insert);
	}
    public function getRemovedPricingText($tourID) {
        return parent::select("RemovedPricingText", "tours", "TourID = '$tourID'")[0]['RemovedPricingText'];
    }
	public function updateRemovedPricingText($data) {
		$text	=	trim($data['text']);
		$update	=	array(
			'RemovedPricingText'	=>	!empty($text) ? $text : NULL
		);
		parent::update($this->table6, $update, "TourID = '" . $data['id'] . "'");
		return $data['id'];
	}
    // Get agent list
    public function getAgentList($startDate = NULL) {
        $query  =   "SELECT * FROM agents INNER JOIN country USING (CountryID) ";
        if (!empty($startDate)) {
            $query  .=  "WHERE DateAdded >= '" . date('Y-m-d', strtotime($startDate)) . "' ";
        }
        $query  .=  "ORDER BY DateAdded ASC";

        return parent::run($query);
    }
	// Get webinar recordings
	public function getWebinarRecording($webinarID = NULL, $extra = NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table63";
		if (!empty($webinarID)) {
			$where[]	=	"`WebinarID` = '$webinarID'";
		}
		else {
			$where[]	=	"1";
		}
		$order[]	=	"`WebinarID` ASC";
		// Search
		if (!empty($extra['searchTerm']) && !empty($extra['searchType'])) {
			$where[]	=	"`" . $extra['searchType'] . "` LIKE '%" . $extra['searchTerm'] . "%'";
		}
		if (!empty($extra['perPage'])) {
			$p			=	!empty($extra['p']) ? $extra['p'] : 0;
			$perPage 	=	!empty($extra['perPage']) ? $extra['perPage'] : DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	$p > 0 ? $p - 1 : 0;
			$limit[]	=	"LIMIT " . ($pLimiter * $perPage) . ", $perPage";
			$groupby[]	=	!empty($extra['perPage']) ? " GROUP BY `WebinarID`" : "";
		}

		$select		=	implode(', ', $select);
		$from		=	implode(', ', $from);
		$where		=	implode(' AND ', $where);
		$order		=	!empty($order) && count($order) > 0 ? implode(', ', $order) : '';
		$limit		=	!empty($limit) && count($limit) > 0 ? implode(', ', $limit) : '';
		$groupby	=	!empty($groupby) && count($groupby) > 0 ? implode(', ', $groupby) : '';

		$sql			=	"SELECT $select 
							FROM $from 
							WHERE $where 
							$groupby 
							ORDER BY $order 
							$limit";
		// debug($sql);
		$this->result 	=	parent::run($sql);

		if (count($this->result) > 0) {
			$data	=	array();
			foreach ($this->result as $value) {
				$data[$value['WebinarID']]['Title']			=	$value['Title'];
				$data[$value['WebinarID']]['URL']			=	$value['URL'];
				$data[$value['WebinarID']]['DownloadCount']	=	$value['DownloadCount'];
				$data[$value['WebinarID']]['Archive']		=	$value['Archive'];
			}
			return $data;
		}
		else {
			return $false;
		}
	}
	// Update webinar recording
	public function updateWebinarRecording($data) {
		$update	=	array(
			'Title'		=>	$data['Title'],
			'URL'		=>	$data['URL'],
			'Archive'	=>	$data['Archive']
		);
		if (!empty($data['WebinarID'])) {
			$update['ModifiedBy']	=	$_SESSION['LoggedStatus']['ID'];
			parent::update($this->table63, $update, "WebinarID = '" . $data['WebinarID'] . "'");
			$webinarID	=	$data['WebinarID'];
		}
		else {
			$update['AddedBy']		=	$_SESSION['LoggedStatus']['ID'];
			parent::insert($this->table63, $update);
			$webinarID	=	parent::getLastInsertId();
		}
		return $webinarID;
	}
	// Delete webinar recording
	public function deleteWebinarRecording($webinarID) {
		parent::delete($this->table63, "WebinarID = '$webinarID'");
	}
    // Get training resources
	public function getTrainingResources($trainingID = NULL, $extra = NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table64";
		if (!empty($trainingID)) {
			$where[]	=	"`TrainingID` = '$trainingID'";
		}
		else {
			$where[]	=	"1";
		}
		$order[]	=	"`TrainingID` ASC";
		// Search
		if (!empty($extra['searchTerm']) && !empty($extra['searchType'])) {
			$where[]	=	"`" . $extra['searchType'] . "` LIKE '%" . $extra['searchTerm'] . "%'";
		}
		if (!empty($extra['perPage'])) {
			$p			=	!empty($extra['p']) ? $extra['p'] : 0;
			$perPage 	=	!empty($extra['perPage']) ? $extra['perPage'] : DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	$p > 0 ? $p - 1 : 0;
			$limit[]	=	"LIMIT " . ($pLimiter * $perPage) . ", $perPage";
			$groupby[]	=	!empty($extra['perPage']) ? " GROUP BY `TrainingID`" : "";
		}

		$select		=	implode(', ', $select);
		$from		=	implode(', ', $from);
		$where		=	implode(' AND ', $where);
		$order		=	!empty($order) && count($order) > 0 ? implode(', ', $order) : '';
		$limit		=	!empty($limit) && count($limit) > 0 ? implode(', ', $limit) : '';
		$groupby	=	!empty($groupby) && count($groupby) > 0 ? implode(', ', $groupby) : '';

		$sql			=	"SELECT $select 
							FROM $from 
							WHERE $where 
							$groupby 
							ORDER BY $order 
							$limit";
		$this->result 	=	parent::run($sql);

		if (count($this->result) > 0) {
			$data	=	array();
			foreach ($this->result as $value) {
				$data[$value['TrainingID']]['Title']			=	$value['Title'];
				$data[$value['TrainingID']]['URL']				=	$value['URL'];
				$data[$value['TrainingID']]['DownloadCount']	=	$value['DownloadCount'];
				$data[$value['TrainingID']]['Archive']			=	$value['Archive'];
			}
			return $data;
		}
		else {
			return $false;
		}
	}
    // Update webinar recording
	public function updateTrainingResources($data) {
		$update	=	array(
			'Title'		=>	$data['Title'],
			'URL'		=>	$data['URL'],
			'Archive'	=>	$data['Archive']
		);
		if (!empty($data['TrainingID'])) {
			$update['ModifiedBy']	=	$_SESSION['LoggedStatus']['ID'];
			parent::update($this->table64, $update, "TrainingID = '" . $data['TrainingID'] . "'");
			$trainingID	=	$data['TrainingID'];
		}
		else {
			$update['AddedBy']		=	$_SESSION['LoggedStatus']['ID'];
			parent::insert($this->table64, $update);
			$trainingID	=	parent::getLastInsertId();
		}
		return $trainingID;
	}
	// Delete webinar recording
	public function deleteTrainingResources($trainingID) {
		parent::delete($this->table64, "TrainingID = '$trainingID'");
	}
    // Get all promotions
    public function getPromotions($promotionID = NULL, $extra = NULL) {
        $select[]	=	"SQL_CALC_FOUND_ROWS *";
		$from[]		=	"$this->table65";
		if (!empty($promotionID)) {
			$where[]	=	"`PromotionID` = '$promotionID'";
		}
		else {
			$where[]	=	"1";
		}
		$order[]	=	"`PromotionID` ASC";
		// Search
		if (!empty($extra['searchTerm']) && !empty($extra['searchType'])) {
			$where[]	=	"`" . $extra['searchType'] . "` LIKE '%" . $extra['searchTerm'] . "%'";
		}
		if (!empty($extra['perPage'])) {
			$p			=	!empty($extra['p']) ? $extra['p'] : 0;
			$perPage 	=	!empty($extra['perPage']) ? $extra['perPage'] : DEFAULT_TABLE_AMOUNT;
			$pLimiter	=	$p > 0 ? $p - 1 : 0;
			$limit[]	=	"LIMIT " . ($pLimiter * $perPage) . ", $perPage";
			$groupby[]	=	!empty($extra['perPage']) ? " GROUP BY `PromotionID`" : "";
		}

		$select		=	implode(', ', $select);
		$from		=	implode(', ', $from);
		$where		=	implode(' AND ', $where);
		$order		=	!empty($order) && count($order) > 0 ? implode(', ', $order) : '';
		$limit		=	!empty($limit) && count($limit) > 0 ? implode(', ', $limit) : '';
		$groupby	=	!empty($groupby) && count($groupby) > 0 ? implode(', ', $groupby) : '';

		$sql			=	"SELECT $select 
							FROM $from 
							WHERE $where 
							$groupby 
							ORDER BY $order 
							$limit";
		$this->result 	=	parent::run($sql);

		if (count($this->result) > 0) {
			$data	=	array();
			foreach ($this->result as $value) {
				$data[$value['PromotionID']]['PromotionTitle']	        =	$value['PromotionTitle'];
				$data[$value['PromotionID']]['PromotionContent']		=	$value['PromotionContent'];
                $data[$value['PromotionID']]['PromotionImage']          =   $value['PromotionImage'];
				$data[$value['PromotionID']]['Archive']	                =	$value['Archive'];
			}
			return $data;
		}
		else {
			return $false;
		}
    }
    // Update promotion
	public function updatePromotion($data) {
		$update	=	array(
			'PromotionTitle'		=>	$data['PromotionTitle'],
			'PromotionContent'		=>	$data['PromotionContent'],
			'Archive'	            =>	$data['Archive']
		);

        if (!empty($data['PromotionImage']) && !empty($data['PromotionImage']['name'])) {
            $originalFile  	=  	$data['PromotionImage']['tmp_name'];

            list($originalWidth, $originalHeight)   =   getimagesize($originalFile);

            $bannerWidth    =   650;
            $bannerHeight   =   floor($bannerWidth * $originalHeight / $originalWidth);
            $banner         =   imagecreatetruecolor($bannerWidth, $bannerHeight);
            $source         =   imagecreatefromjpeg($originalFile);

            imagecopyresampled($banner, $source, 0, 0, 0, 0, $bannerWidth, $bannerHeight, $originalWidth, $originalHeight);

            imagejpeg($banner, PROMOTION_IMAGE_PATH . $data['PromotionImage']['name'], 100);

            $update['PromotionImage']   =   $data['PromotionImage']['name'];
        }
		if (!empty($data['PromotionID'])) {
			$update['ModifiedBy']	=	$_SESSION['LoggedStatus']['ID'];
			parent::update($this->table65, $update, "PromotionID = '" . $data['PromotionID'] . "'");
			$promotionID	=	$data['PromotionID'];
		}
		else {
			$update['CreatedBy']		=	$_SESSION['LoggedStatus']['ID'];
			parent::insert($this->table65, $update);
			$promotionID	=	parent::getLastInsertId();
		}

		return $promotionID;
	}
    // Delete promotion
    public function deletePromotion($promotionID) {
		parent::delete($this->table65, "PromotionID = '$promotionID'");
	}
	public function getTawk($searchTerm = NULL, $searchType = NULL) {
		$where	=	"";
		if (!empty($searchTerm) && !empty($searchType)) {
			if ($searchType == 'Online') {
				$where	=	"WHERE " . $searchType . " = '" . $searchTerm . "' ";
			}
			else if ($searchType == 'timestamp') {
				$where	=	"WHERE " . $searchType . " BETWEEN '" . $searchTerm['Start'] . "' AND '" . $searchTerm['End'] . "' ";
			}
			else {
				$where	.=	"WHERE " . $searchType . " LIKE '%" . $searchTerm . "%' ";
			}
		}

		$query	=	"SELECT 
						* 
					FROM 
						tawk 
					$where
					ORDER BY 
						timestamp DESC";
		$result	=	parent::run($query);

		return $result;
	}
	public function deleteTawkData($tawkID) {
		parent::delete("tawk", "TawkID = '$tawkID'");
	}
	public function getSearchPopularTours() {
		$select	=	array(
			'FT.TourID',
			'FT.TourOrder',
			'T.TourName',
			'T.TourFriendlyUrl'
		);
		$from	=	$this->table71 . " FT";
		$join	=	array(
			$this->table6 . " T"	=>	'FT.TourID = T.TourID'
		);
		$order	=	array(
			"FT.TourOrder"	=>	"ASC"
		);
		$sql	=	"SELECT " . implode(", ", $select) . " FROM $from";
		foreach ($join as $key => $value) {
			$sql	.=	" JOIN $key ON $value";
		}
		if (!empty($order)) {
			$sql	.=	" ORDER BY";
			foreach ($order as $key => $value) {
				$sql	.=	" $key $value";
			}
		}
		$this->result	=	parent::run($sql);

		$featuredTours	=	array();
		if (count($this->result) > 0) {
			foreach ($this->result as $value) {
				$featuredTours[$value['TourID']]['TourOrder']		=	$value['TourOrder'];
				$featuredTours[$value['TourID']]['TourName']		=	$value['TourName'];
				$featuredTours[$value['TourID']]['TourFriendlyUrl']	=	$value['TourFriendlyUrl'];
			}
		}
		return $featuredTours;
	}

	public function updateSearchPopularTours($data) {
		// Delete existing Featured Tours
		parent::delete($this->table71, "1");
		// Insert into table
		$orderCount	=	0;
		foreach ($data as $value) {
			$orderCount++;
			$fields	=	array(
				'TourID'	=>	$value,
				'TourOrder'	=>	$orderCount,
				'AddedBy'	=>	$_SESSION['LoggedStatus']['ID']
			);
			parent::insert($this->table71, $fields);
		}
		$featuredTours	=	parent::selectAll($this->table71);
		if (count($featuredTours) == count($data)) {
			return true;
		}
		return false;
	}

}