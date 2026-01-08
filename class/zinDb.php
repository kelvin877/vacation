<?php

/** Generates info, itinerary, schedule, and prices of a vacation tour **/
class zinDb extends DB
{
	protected $result;
	protected $result2;
	protected $resultpt;
  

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
    protected $table65  =   "`region_coordinates`";
	protected $table66  =   "`province_coordinates`";
	protected $table67  =   "`places_coordinates`";
	protected $table68  =   "`destination_coordinates`";
	protected $table69  =   "`tour_keywords`";
	
	
	// French Translations
	protected $table6_fr	=	"`fr_tours`";
	protected $table13_fr	=	"`fr_region`";
	protected $table48_fr	=	"`fr_additionalInfo`";


	
	

    public function __construct()
	{
		parent::DB();
		$select	=	$from	=	$where	=	$order	=	$insert	=	$values	=	$limit	=	$groupby	=	array();
	}

	public function testConnection() {
    try {
        // run a simple query to confirm connection
        $this->query('SELECT 1');
        echo "✅ Database connection successful.";
    } catch (Exception $e) {
        echo "❌ Connection failed: " . $e->getMessage();
    }
}


	public function getRegionCoordinates() {
		$query = "
			SELECT 
				r.regionName, 
				rc.coordinates AS regionCoordinates, 
				p.provinceName, 
				pc.coordinates AS provinceCoordinates,
				pl.PlaceName, 
				plc.coordinates AS placeCoordinates,
				d.DestinationName,
				dc.coordinates AS destinationCoordinates
			FROM {$this->table13} AS r
			JOIN {$this->table65} AS rc ON r.RegionID = rc.RegionID
			LEFT JOIN {$this->table46} AS p ON r.RegionID = p.RegionID AND p.Hidden = 'N' AND p.Archive = 'N'
			LEFT JOIN {$this->table66} AS pc ON p.ProvinceID = pc.province_id
			LEFT JOIN {$this->table15} AS pl ON p.ProvinceID = pl.ProvinceID AND pl.Hidden = 'N' AND pl.Archive = 'N'
			LEFT JOIN {$this->table67} AS plc ON pl.PlaceID = plc.place_id
			LEFT JOIN {$this->table14} AS d ON FIND_IN_SET(r.RegionID, d.RegionIDs) > 0 AND d.Hidden = 'N' AND d.Archive = 'N'
			LEFT JOIN {$this->table68} AS dc ON d.DestinationID = dc.destination_id
			WHERE r.Hidden = 'N' 
			AND r.Archive = 'N' 
			AND (pl.Hidden = 'N' OR pl.PlaceID IS NULL)
		";
	
	
		// Execute the query
		$this->result = parent::run($query);
	
		if (count($this->result) > 0) {
			$regions = [];
	
			foreach ($this->result as $row) {
				if (!isset($regions[$row['regionName']])) {
					$regions[$row['regionName']] = [
						'regionCoordinates' => $row['regionCoordinates'],
						'provinces' => []
					];
				}
	
				if (!isset($regions[$row['regionName']]['provinces'][$row['provinceName']])) {
					$regions[$row['regionName']]['provinces'][$row['provinceName']] = [
						'provinceCoordinates' => $row['provinceCoordinates'],
						'cities' => [],
						'places' => [],
					];
				}
	
				if (!empty($row['PlaceName']) && !empty($row['placeCoordinates'])) {
					$regions[$row['regionName']]['provinces'][$row['provinceName']]['cities'][] = [
						'cityName' => $row['PlaceName'],
						'cityCoordinates' => $row['placeCoordinates']
					];
				}
	
				if (!empty($row['DestinationName']) && !empty($row['destinationCoordinates'])) {
					$regions[$row['regionName']]['provinces'][$row['provinceName']]['places'][] = [
						'placeName' => $row['DestinationName'],
						'placeCoordinates' => $row['destinationCoordinates']
					];
				}
			}
	
			// Define the desired order
			$desiredOrder = ["Canada and Alaska", "Australia", "United States", "New Zealand", "South Pacific Islands"];
	
			// Sort the regions based on the desired order
			$sortedRegions = [];
			foreach ($desiredOrder as $regionName) {
				if (isset($regions[$regionName])) {
					$sortedRegions[$regionName] = $regions[$regionName];
					unset($regions[$regionName]);
				}
			}
	
			// Append remaining regions (if any) to the end
			$sortedRegions = array_merge($sortedRegions, $regions);
	
			return $sortedRegions;
	
		} else {
			return false;
		}
	}
	
	
	public function getPopularTripsNew($data = NULL, $departureCountryOrigin, $type = NULL, $language = NULL, $limit = NULL, $tourID = NULL){
		$select[]	=	"PT.`RegionID`, PT.`DestinationID`, PT.`PlaceID`, PT.`TourID`, PT.`TourOrder`, T.`TourName`, T.`TourFriendlyUrl`, T.`TourTypeID`, T.`BestSeller`, T.`Duration`";
		if(((isset($data['tripStyle']) && !empty($data['tripStyle'])))) {
			$select[]	=	"TT.`TourTypeName`";
		} else {
			$select[]	=	"(SELECT `TourTypeName` FROM $this->table7 WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`";
		}
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		$TourTypeInclude	=	((isset($data['tripStyle']) && !empty($data['tripStyle'])))?"INNER JOIN $this->table7 TT USING (TourTypeID)":'';
		$keywordInclude		=	((isset($data['waysToTravel']) && !empty($data['waysToTravel'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table69 TK ON TK.`TourID` = T.`TourID` LEFT JOIN $this->table11 K ON K.`KeywordID` = TK.`KeywordID`":'';
//		$keywordInclude		=	((isset($data['waysToTravel']) && !empty($data['waysToTravel'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)":'';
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
		$where[] = "T.TourID NOT IN (SELECT TourID FROM $this->table69 WHERE KeywordID = '37')";
        // $where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";
		
		// Exception to Kauffman Fellows Summit
		$where[] = "T.TourID NOT IN (SELECT TourID FROM $this->table69 WHERE KeywordID = '39')";		
		// $where[]	=	"NOT FIND_IN_SET('39', T.`KeywordTags`)";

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
					ORDER BY $order";

		if (!empty($limit)) {
			$sql .= " LIMIT $limit";
		}

		if(isset($_GET['searchadmin'])) echo $sql;
		$this->result = parent::run($sql);
		$tourSearch	=	array();
		if(count($this->result)>0) {
			foreach($this->result as $rkey=>$rvalue) {
				
				$priceType		=	($rvalue['TourTypeID']==3)?2:1;
				
				$datePrices	=	$this->getDatePricesNew($rvalue['TourID'], $departureCountryOrigin, $priceType);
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
				$tourSearch[$rvalue['TourID']]['Duration']			=	$rvalue['Duration'];


				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
			}
		}
		return $tourSearch;
	}

	public function getRegionsList(){
		$query	=	"SELECT 'RegionID', 'RegionFriendlyUrl', 'RegionName'
					FROM region
					WHERE Hidden != 'Y'";

		$this->result = parent::run($query);

		return $this->result;
	}
	public function getDatePricesNew($tourID, $departureCountry, $priceType=NULL) {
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

		if (empty($landCosts) || (empty(min($landCosts)) && empty(max($landCosts)))) {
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

	public function getFeaturedToursNew($departureCountryOrigin, $limit = NULL) {
		$select		=	array(
			'FT.TourID',
			'FT.TourOrder',
			'T.TourName',
			'T.TourFriendlyUrl',
			'T.TourTypeID',
			'T.Duration',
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
	

		$where[]= "T.Archive = 'N'";

		$where[]= "(P.Archive = 'N' OR P.Archive IS NULL)";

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

		if (!empty($limit)) {
			$sql .= " LIMIT $limit";
		}
		
		$this->result	=	parent::run($sql);
		$featuredTours	=	array();
		if (is_array($this->result) && count($this->result) > 0) {
    foreach ($this->result as $key => $value) {
        $priceType = ($value['TourTypeID'] == 3) ? 2 : 1;
        $datePrices = $this->getDatePricesNew($value['TourID'], $departureCountryOrigin, $priceType);

        $startingFrom = [];
        $currencyCode = '';
        $currencySymbol = '';

        foreach ($datePrices as $dvalue) {
            $landCosts = array_column($dvalue, 'LandCost');
            if (!empty($landCosts)) {
                $startingFrom[] = min($landCosts);
            }

            $currencySymbols = array_column($dvalue, 'CurrencySymbol');
            if (!empty($currencySymbols)) {
                $currencySymbol = min($currencySymbols);
            }

            $currencyCodes = array_column($dvalue, 'CurrencyCode');
            if (!empty($currencyCodes)) {
                $currencyCode = min($currencyCodes);
            }
        }

        if (!empty($startingFrom)) {
            $startingFromFormatted = number_format(min($startingFrom));
        } else {
            $startingFromFormatted = 0;  // 或你想設定的預設價格
        }

        $featuredTours[$value['TourID']]['TourName']         = $value['TourName'];
        $featuredTours[$value['TourID']]['TourFriendlyUrl']  = $value['TourFriendlyUrl'];
        $featuredTours[$value['TourID']]['Months']           = $value['Months'];
        $featuredTours[$value['TourID']]['Places']           = $value['Places'];
        $featuredTours[$value['TourID']]['TourTypeName']     = $value['TourTypeName'];
        $featuredTours[$value['TourID']]['Duration']         = $value['Duration'];

        $featuredTours[$value['TourID']]['price']            = $startingFromFormatted;
        $featuredTours[$value['TourID']]['currencyCode']     = $currencyCode;
        $featuredTours[$value['TourID']]['currencySymbol']   = $currencySymbol;
    }
}

		return $featuredTours;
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


	public function getTopBlogs($regionid = NULL) {
        $query  =   "SELECT * FROM blog_posts ";

		$query  .= " WHERE PublishStatus = 'Y' AND PostSEOImage IS NOT NULL  AND Archive = 'N'";

		if (!empty($regionid)) {
			$query  .=  " AND LinkRegionID = '" . $regionid . "' ";
		}

        $query  .=  " ORDER BY PublishInitialDate DESC";

        $query  .=  " LIMIT 10";

        return parent::run($query);
    }

	public function getTopBlogsProvisions($postids = NULL) {
    $query  = "SELECT * FROM blog_posts ";
    $query .= "WHERE PublishStatus = 'Y' AND PostSEOImage IS NOT NULL AND Archive = 'N'";

    if (!empty($postids)) {
        if (is_array($postids)) {
            $sanitized_ids = array_map(function($id) {
                return "'" . addslashes($id) . "'";
            }, $postids);
            $query .= " AND PostID  IN (" . implode(",", $sanitized_ids) . ")";
        } else {
            $query .= " AND PostID = '" . addslashes($postids) . "'";
        }
    }
    $query .= " ORDER BY PublishInitialDate DESC";
    $query .= " LIMIT 10";

    return parent::run($query);
}

	public function newsletterSubscribeNew($data) {
		if(!empty($data)) {
			$query			=	"INSERT INTO $this->table59 (`Name`,`Email`,`IsAgent`) VALUES ('".$data['Name']."','".$data['Email']."','".$data['IsAgent']."')";
		  	return parent::run($query);
		}
    }

	public function SearchKeywordExceptionNew($text) {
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
	
	public function searchToursNew($data=NULL, $departureCountryOrigin, $landingPage=NULL, $limit=NULL) {
		if(!$this->SearchKeywordExceptionNew($data['search'])) {
		$select[]	=	"T.`TourID`";
		$select[]	=	"T.`TourName`";
		$select[]	=	"T.`TourFriendlyUrl`";
		$select[]	=	"T.`TourTypeID`";
		$select[]	=	"T.`BestSeller`";
		$select[]	=	" T.`Duration`";
		if(((isset($data['tripStyle']) && !empty($data['tripStyle'])))) {
			$select[]	=	"TT.`TourTypeName`";
		} else {
			$select[]	=	"(SELECT `TourTypeName` FROM $this->table7 WHERE `TourTypeID`=T.`TourTypeID`) as `TourTypeName`";
		}
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		/* LEFT JOIN $this->table8 H USING (TourID) */
		
		$TourTypeInclude	=	((isset($data['tripStyle']) && !empty($data['tripStyle'])) || (isset($data['search']) && !empty($data['search'])))?"INNER JOIN $this->table7 TT USING (TourTypeID)":'';
		$keywordInclude		=	((isset($data['waysToTravel']) && !empty($data['waysToTravel'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table69 TK ON TK.`TourID` = T.`TourID` LEFT JOIN $this->table11 K ON K.`KeywordID` = TK.`KeywordID`":'';
//		$keywordInclude		=	((isset($data['waysToTravel']) && !empty($data['waysToTravel'])) || (isset($data['search']) && !empty($data['search'])))?"LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)":'';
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
		$where[] = "T.TourID NOT IN (SELECT TourID FROM $this->table69 WHERE KeywordID = '37')";
    //    $where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";

		// Exception for Kauffman Fellows Summit
		$where[] = "T.TourID NOT IN (SELECT TourID FROM $this->table69 WHERE KeywordID = '39')";
	//	$where[]	=	"NOT FIND_IN_SET('39', T.`KeywordTags`)";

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
		if (!empty($limit)) {
			$sql .= " LIMIT $limit";
		}
		if(isset($_GET['searchadmin'])) echo $sql;

		if(isset($data['search']) && !empty($data['search'])) {
			parent::run("SET NAMES utf8");
		}
		
		$this->result = parent::run($sql);
		$tourSearch	=	array();
		
		if(isset($_GET['searchadmin'])) print_r($this->result);

		if (!empty($this->result) && is_array($this->result)) {
			if(isset($_GET['sqltest'])) print_r($this->result);
			foreach($this->result as $rkey=>$rvalue) {
				
				$priceType		=	($rvalue['TourTypeID']==3 || $rvalue['TourTypeID']==5 || $rvalue['TourTypeID']==6)?2:1;
				
				$datePrices	=	$this->getDatePricesNew($rvalue['TourID'], $departureCountryOrigin, $priceType);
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
				$tourSearch[$rvalue['TourID']]['Duration']			=	$rvalue['Duration'];

				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
				$tourSearch[$rvalue['TourID']]['discountPrice']		=	$discountedStartingFrom;


			}
		}

		return $tourSearch;
		}
	}

	public function getTourByID($data=NULL, $currency=NULL) {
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
		
		$where[]	=	"T.`TourID`='$id'";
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

		// Show destinations regions that actually has active Tours
		public function getDestinationRegionAvailableNew($showKeyword=NULL,$showMonth=NULL,$language=NULL, $showKeywordLocation=NULL, $showProvince=NULL) {
		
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
	
			
			if($showKeyword) {
				$select[]	=	"K.`KeywordID`";
				$select[]	=	"K.`KeywordOrder`";
				$select[]	=	"K.`KeywordName`";
				$select[]	=	"K.`KeywordFriendlyUrl`";
			}

			
			// $showKeywordJoin	=	($showKeyword)?"LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`,T.`KeywordTags`)":'';

			$showKeywordJoin	= "";
			if($showKeyword){
				$showKeywordJoin	= " LEFT JOIN $this->table69 TK using (TourID) 
										LEFT JOIN $this->table11 K ON TK.KeywordID = K.KeywordID"; 
			}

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
			
			$sql	=	"SELECT DISTINCT $select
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
				// foreach($this->result as $rkey=>$rvalue) {
				// 	if($showKeyword) {
				// 		if(!empty($rvalue['KeywordID'])) {
				// 			$dRSearch['Keywords'][$rvalue['KeywordID']]['KeywordName']						=	$rvalue['KeywordName'];
				// 			$dRSearch['Keywords'][$rvalue['KeywordID']]['KeywordFriendlyUrl']				=	$rvalue['KeywordFriendlyUrl'];
							
				// 			$dRSearch['Search'][$rvalue['DestinationName']][$rvalue['KeywordID']]['KeywordName']				=	$rvalue['KeywordName'];
				// 			$dRSearch['Search'][$rvalue['DestinationName']][$rvalue['KeywordID']]['KeywordFriendlyUrl']			=	$rvalue['KeywordFriendlyUrl'];
							
				// 		}
				// 	}
			
				// }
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

		public function getPopularTripsKeywordLocationsNew($data=NULL, $departureCountryOrigin, $keywordID, $showPopularTripsOnly = false, $tourList = null, $oneDayTours = false){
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
				$select[]	=	"T.`Duration`";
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
									LEFT JOIN $this->table69 TK ON TK.`TourID` = T.`TourID` LEFT JOIN $this->table11 K ON K.`KeywordID` = TK.`KeywordID`
								";				
								
				// $from[]			=	"$this->table6 T
				// 					INNER JOIN $this->table17 IT USING (TourID)
				// 					INNER JOIN $this->table18 DD USING (DayCode)
	
				// 					LEFT JOIN $this->table15 P ON DD.`Overnight` = P.`PlaceID`
				// 					LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
				// 					LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`, D.`RegionIDs`)
				// 					LEFT JOIN $this->table46 PV ON P.`ProvinceID` = PV.`ProvinceID`
				// 					LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`, T.`KeywordTags`)
				// 				";
				
				$where[]	=	"T.`Archive`='N'";
				$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
				$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
				$where[]	=	"(PV.`Archive`='N' OR PV.`Archive` IS NULL)";
				$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
				$where[]	=	"(K.`Archive`='N' OR K.`Archive` IS NULL)";
				$where[]    =   "T.`TourID` IN (" . implode(", ", $tempPTarray) . ")";
				// Exception to Calgary Rotary Convention Tours
				if (empty($tourList)) {
					$where[] = "T.TourID NOT IN (SELECT TourID FROM $this->table69 WHERE KeywordID = '37')";
				//	$where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";
				}
				// Exception to Kauffman Fellows Summit
				if ($keywordID != '92') {
					$where[] = "T.TourID NOT IN (SELECT TourID FROM $this->table69 WHERE KeywordID = '39')";
				//	$where[]	=	"NOT FIND_IN_SET('39', T.`KeywordTags`)";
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

				if (isset($data['Keyword']) && !empty($data['Keyword'])) {
					$keywordData = explode(',', $data['Keyword']);
					foreach ($keywordData as $kvalue) {
						$keywordOption[] = "TK.`KeywordID` = '".$kvalue."'";
					}
			
					$keywordOption = implode(' AND ', $keywordOption);
					$where[] = "( $keywordOption )";
				}

				// if(isset($data['Keyword']) && !empty($data['Keyword'])){
				// 	// 	$option[] = "FIND_IN_SET(K.`KeywordID`, '".$data['Keyword']."')";
				// 	$keywordData	=	$data['Keyword'];
				// 	$keywordData	=	explode(',', $keywordData);
				// 	foreach($keywordData as $kvalue){
				// 		$keywordOption[]	=	"FIND_IN_SET('".$kvalue."', T.`KeywordTags`)";
				// 	}
	
				// 	$keywordOption	=	implode(' AND ', $keywordOption);
				// 	$where[]	=	"( $keywordOption )";
				// }			
				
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
						
					$datePrices	=	$this->getDatePricesNew($rvalue['TourID'], $departureCountryOrigin, $priceType);
					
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
					$tourSearch[$rvalue['TourID']]['Duration']			=	$rvalue['Duration'];
	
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
				$select[]	=	"T.`Duration`";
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
									LEFT JOIN $this->table69 TK ON TK.`TourID` = T.`TourID` LEFT JOIN $this->table11 K ON K.`KeywordID` = TK.`KeywordID`
								";	

				// $from[]			=	"$this->table6 T
				// 					INNER JOIN $this->table17 IT USING (TourID)
				// 					INNER JOIN $this->table18 DD USING (DayCode)
	
				// 					LEFT JOIN $this->table15 P ON DD.`Overnight` = P.`PlaceID`
				// 					LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
				// 					LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`, D.`RegionIDs`)
				// 					LEFT JOIN $this->table46 PV ON P.`ProvinceID` = PV.`ProvinceID`
				// 					LEFT JOIN $this->table11 K ON FIND_IN_SET(K.`KeywordID`, T.`KeywordTags`)
				// 				";
				
				$where[]	=	"T.`Archive`='N'";
				$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
				$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
				$where[]	=	"(PV.`Archive`='N' OR PV.`Archive` IS NULL)";
				$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
				$where[]	=	"(K.`Archive`='N' OR K.`Archive` IS NULL)";
				// Exception to Calgary Rotary Convention Tours
				if (empty($tourList)) {
					$where[] = "T.TourID NOT IN (SELECT TourID FROM $this->table69 WHERE KeywordID = '37')";
				//	$where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";
				}
				// Exception to Kauffman Fellows Summit
				if ($keywordID != '92') {
					$where[] = "T.TourID NOT IN (SELECT TourID FROM $this->table69 WHERE KeywordID = '39')";
				//	$where[]	=	"NOT FIND_IN_SET('39', T.`KeywordTags`)";
				}
				if(isset($data['TourType']) && !empty($data['TourType'])){
					$where[]	=	"FIND_IN_SET(T.`TourTypeID`, '".$data['TourType']."')";
				}
	
				if(isset($data['Region']) && !empty($data['Region'])){
					if ($oneDayTours) {
						$option[] = "R.`RegionID` IS NULL";
					}
					else {
						$option[] = "R.`RegionID` IN (SELECT R.`RegionID` FROM $this->table49 AS KL INNER JOIN $this->table13 AS R ON FIND_IN_SET(R.`RegionID`, KL.`RegionIDs`) WHERE KL.`KeywordsLocationsID` = ".$keywordID." AND KL.`Archive` = 'N')";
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

				if (isset($data['Keyword']) && !empty($data['Keyword'])) {
					$keywordData = explode(',', $data['Keyword']);
					foreach ($keywordData as $kvalue) {
						$keywordOption[] = "TK.`KeywordID` = '".$kvalue."'";
					}
			
					$keywordOption = implode(' AND ', $keywordOption);
					$where[] = "( $keywordOption )";
				}

				// if(isset($data['Keyword']) && !empty($data['Keyword'])){
				// 	// 	$option[] = "FIND_IN_SET(K.`KeywordID`, '".$data['Keyword']."')";
				// 	$keywordData	=	$data['Keyword'];
				// 	$keywordData	=	explode(',', $keywordData);
				// 	foreach($keywordData as $kvalue){
				// 		$keywordOption[]	=	"FIND_IN_SET('".$kvalue."', T.`KeywordTags`)";
				// 	}
	
				// 	$keywordOption	=	implode(' AND ', $keywordOption);
				// 	$where[]	=	"( $keywordOption )";
				// }
				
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
	
				$this->result = parent::run($sql);
	
				if(isset($_GET['sqltestk'])){ echo $sql; }
				
				// select Popular Trip
				$sqlpt		=	"SELECT `TourID` FROM $this->table44 WHERE `KeywordsLocationsID`='$keywordID' ORDER BY `TourOrder` ASC";
				$this->resultpt = parent::run($sqlpt);
				
				$tourSearch =	 $tempPTarray	=	$firstArray	=	$finaloutput	=	array();
				
				foreach($this->resultpt as $ptvalue){
					$tempPTarray[]	=	$ptvalue['TourID'];
				}
				
				
				foreach($this->result as $rkey=>$rvalue){
	
					$priceType		=	($rvalue['TourTypeID']==3 || $rvalue['TourTypeID']==5 || $rvalue['TourTypeID']==6)?2:1;
						
					$datePrices	=	$this->getDatePricesNew($rvalue['TourID'], $departureCountryOrigin, $priceType);
					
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
					$tourSearch[$rvalue['TourID']]['Duration']			=	$rvalue['Duration'];
	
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

		public function zrsearchKeywordPagebyId($KeywordID = NULL){

			$where[] = (isset($KeywordID))? "KL.`KeywordsLocationsID` = '" .$KeywordID. "'" : '';
	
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
		
	public function zrToursbyId($tourList, $departureCountryOrigin, $landingPage=NULL, $limit=NULL) {
		
		$select[]	=	"T.`TourID`";
		$select[]	=	"T.`TourName`";
		$select[]	=	"T.`TourFriendlyUrl`";
		$select[]	=	"T.`TourTypeID`";
		$select[]	=	"T.`BestSeller`";
		$select[]	=	" T.`Duration`";
		$select[]	=	"(SELECT GROUP_CONCAT(MT.`Month` ORDER BY MT.MonthID SEPARATOR ',' ) FROM $this->table22 MT LEFT JOIN $this->table6 TS ON FIND_IN_SET(MT.`MonthID`,TS.`MonthsOfTravel`) WHERE TS.`TourID`=T.`TourID`) as `Months`";
		$select[]	=	"(SELECT GROUP_CONCAT(DISTINCT P.`PlaceName` ORDER BY P.`PlaceName` ASC SEPARATOR ', ' ) FROM $this->table17 INNER JOIN $this->table18 DD USING (DayCode) LEFT JOIN `place` P ON (DD.`Overnight`=P.`PlaceID`) WHERE TourID=T.`TourID`) as `Places`";
		
		/* LEFT JOIN $this->table8 H USING (TourID) */
	
		$from[]		=	"$this->table6 T
							INNER JOIN $this->table17 IT USING (TourID)
							INNER JOIN $this->table18 DD USING (DayCode)

							LEFT JOIN $this->table15 P ON DD.Overnight=P.`PlaceID`
							LEFT JOIN $this->table14 D ON FIND_IN_SET(D.`DestinationID`, P.`DestinationIDs`) 
							LEFT JOIN $this->table13 R ON FIND_IN_SET(R.`RegionID`,D.`RegionIDs`)		

		";

		$where[]	=	"T.`Archive`='N'";
		$where[]	=	"(D.`Archive`='N' OR D.`Archive` IS NULL)";
		$where[]	=	"(P.`Archive`='N' OR P.`Archive` IS NULL)";
		$where[]	=	"(R.`Archive`='N' OR R.`Archive` IS NULL)";
		

        // Exception for Calgary Rotary Convention
	//	$where[] = "T.TourID NOT IN (SELECT TourID FROM $this->table69 WHERE KeywordID = '37')";
        $where[]    =   "NOT FIND_IN_SET('37', T.`KeywordTags`)";

		// Exception for Kauffman Fellows Summit
	//	$where[] = "T.TourID NOT IN (SELECT TourID FROM $this->table69 WHERE KeywordID = '39')";
		$where[]	=	"NOT FIND_IN_SET('39', T.`KeywordTags`)";

		if (!empty($tourList)) {
			$where[]    =   "T.TourID IN (" . implode(',', $tourList) . ")";
		}

		$groupby[]	=	"T.`TourID`, ";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$groupby	=	implode(', ',$groupby);
		$orderby    =   (isset($landingPage) && $landingPage !== NULL)? "T.BestSeller ASC, T.`Duration` DESC" : "T.BestSeller ASC, T.`Duration` ASC";


	
			$sql	=	"SELECT $select
							FROM $from
							WHERE $where
							GROUP BY $groupby
							$orderby
					";
		
		if (!empty($limit)) {
			$sql .= " LIMIT $limit";
		}
		if(isset($_GET['searchadmin1'])) echo $sql."<br><br>testingin";

		
		$this->result = parent::run($sql);
		$tourSearch	=	array();
		
		if(isset($_GET['searchadmin2'])) "<br><br>".print_r($this->result)."<br><br>";

		if(count($this->result)>0) {
			if(isset($_GET['sqltest2'])) "<br><br>".print_r($this->result)."<br><br>";
			foreach($this->result as $rkey=>$rvalue) {
				
				$priceType		=	($rvalue['TourTypeID']==3 || $rvalue['TourTypeID']==5 || $rvalue['TourTypeID']==6)?2:1;
				
				$datePrices	=	$this->getDatePricesNew($rvalue['TourID'], $departureCountryOrigin, $priceType);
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
				$tourSearch[$rvalue['TourID']]['Duration']			=	$rvalue['Duration'];

				$tourSearch[$rvalue['TourID']]['price']				=	$startingFrom;
				$tourSearch[$rvalue['TourID']]['currencyCode']		=	$currencyCode;
				$tourSearch[$rvalue['TourID']]['currencySymbol']	=	$currencySymbol;
				$tourSearch[$rvalue['TourID']]['discountPrice']		=	$discountedStartingFrom;


			}
		}

		return $tourSearch;
		
	}
	
}
?>