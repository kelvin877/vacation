<?php 
/*
Functions:
debug
limitText
cleanText
fetchData
fetchPOST
fetchDataDB
formatMoney
formatDate
decodeHtml
getFileName
sanitize
checkClass
checkEmail
toCamelCase
unCamelCase
json_encode
phoneFormat
postCodeFormat
decodeHtmlEntities
FolderPath
RedirectError
SanitizeOutput
StrToUrl
ArrToSeries
CountryLink
RegionLink
JsonRegionList
JsonCountryList
SendDataToURL
GoogleEventTracker
ShareTweeterLink
SilentdPostRequest
CharsetConverter
socialMedia
limit_words
fakeSendEmail
IsSecured
*/

// display tidy debug and by default it won't die after debugging, unless 2nd parameter is true (boolean)
function debug($data, $die = true){
	echo 'BOF DEBUG<br /><pre>';
	var_dump($data);
	echo  '</pre><br />EOF DEBUG';
	if($die === true) die();
}

//limit text function
function limitText($Text, $Min = 0, $Max, $MinAddChar = NULL, $MaxAddChar = NULL) {
   if (strlen($Text) < $Min) {
       $Limit = $Min-strlen($Text);
       $Text .= $MinAddChar;
   }
   elseif (strlen($Text) > $Max) {
       $words	= explode(" ", $Text);
       $check	= 1;
       while (strlen($Text) >= $Max) {
           $c		= count($words)-$check;
           $Text	= substr($Text,0,(strlen($words[$c])+1)*(-1));
           $check ++;
       }
	   $Text .= $MaxAddChar;
   }
   return $Text;
}

//prevent injection
function cleanText($string) {
	$string = htmlspecialchars(trim($string), ENT_QUOTES);
	return $string;
}

//check value passed from form
function fetchData($data, $save = true){
	if (isset($_REQUEST[$data])){
		$string = (is_array($_REQUEST[$data]))? implode(", ", $_REQUEST[$data]) : $_REQUEST[$data];
		if ($save === true){
			$_SESSION[$data] = $string;
		}
		return CleanText($string);
	}
	else if (isset($_SESSION[$data])){
		return $_SESSION[$data];
	}
	return NULL;
}

function FetchPOST($data, $save = true){
	if (isset($_POST[$data])){
		$string = (is_array($_POST[$data]))? implode(", ", $_POST[$data]) : $_POST[$data];
		if ($save === true){
			$_SESSION[$data] = $string;
		}
		return CleanText($string);
	}
	else if (isset($_SESSION[$data])){
		return $_SESSION[$data];
	}
	return NULL;
}

//fetch data from DB
function FetchDataDB($dbUser, $dbPwd, $dbName, $dbQuery, $dbServer = DB_SERVER){
	$dbh = mysql_connect(DB_SERVER, $dbUser, $dbPwd);
	mysql_select_db($dbName) or die('Could not select database');
	mysql_query("SET SQL_BIG_SELECTS=1");
	$dbresult = mysql_query($dbQuery);
	if (!$dbresult) {
   		die('Invalid query: ' . mysql_error());
	}
	mysql_close($dbh);
	return $dbresult;
}

//money format
function formatMoney($string, $sign = true){
	setlocale(LC_MONETARY, 'en_CA');
	if ($sign === true){
		//$result	= '$ ' . number_format($string, 2, '.', ',');
		$result = money_format('%(#2n', $string);
	}else{
		//$result	= number_format($string, 2, '.', ',');
		$result = money_format('%!#2n', $string);
	}	
	return $result;
}

//date format
function formatDate($timestamp, $format = DATE_FORMAT_SHORT){
	if (strtotime($timestamp) !== false) $result = date($format, strtotime($timestamp));
	else $result = 'Timestamp is not good';
	return $result;
}

//decode html entities
function decodeHtml($string){
	return html_entity_decode($string, ENT_QUOTES, "utf-8");
	//return utf8_encode(html_entity_decode($string));
}

//filter directory content by file extention
function getFileName($pathDir, $searchExt = NULL){
	$result 	= array();	
	if(!is_dir($pathDir)) return $result[] = 'No such directory';	// check whether dir exsist
	$files = scandir($pathDir);
	foreach ($files as $file){
		if($file == '.' || $file == '..') continue;
		$fileExtension	= strtolower(pathinfo($file, PATHINFO_EXTENSION));	// PATHINFO_FILENAME was added in php 5.2
		$fileName		= basename($file, '.' . $fileExtension);	// output filename only base on extention
		$fileExtension	= strtolower($fileExtension);		// makes sure comparasion is not case sensitive, in case filename case not same as searcExt
		if (empty($searchExt)){		// display all files in dir
			$result[$fileName] = $file;
		}
		else if (!empty($searchExt)){	// filtering by ext
			if(is_array($searchExt)){	// searched Ext is an array list
				if(in_array($fileExtension, $searchExt)){
					$result[$fileName] = $file;
				}
			}else{		// searched Ext is NOT an array list
				if($searchExt == $fileExtension){
					$result[$fileName] = $file;
				}
			}
		}		
	}
	return $result;
}

// convert string to filename/url save
// $force_lowercase - Force the string to lowercase?
// $anal - If set to *true*, will remove all non-alphanumeric characters.
function sanitize($string, $delimiter = "_", $force_lowercase = true, $anal = false) {
	$clean = trim(strip_tags($string));
	
	//replace common characters
	$search		= array("&amp;", '£', '$');
	$replace	= array('and', 'pounds', 'dollars'); 
	$clean		= str_replace($search, $replace, $clean);

	//replace common ascii		
	$strip = array("&#8216;", "&#8217;", "&#8220;", "&#8221;", "&#8211;", "&#8212;", "&gt;", "&lt;", "&#039;", "&quot;");
	$clean = str_replace($strip, "", $clean);

	//replace common signs, symbols and special chars		
	$strip = array("~", "`", "!", "@", "#", "%", "^", "*", "(", ")", "=", "+", "[", "{", "]",
                   "}", "\\", "|", ":", "\"", "'", 
                   "â€", "â€", ",", "<", ".", ">", "/", "?", ";");
	$clean = str_replace($strip, "", $clean);

	//replace accent characters, foreign languages
	$search = array('À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Æ', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ð', 'Ñ', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'ß', 'à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ', 'Ā', 'ā', 'Ă', 'ă', 'Ą', 'ą', 'Ć', 'ć', 'Ĉ', 'ĉ', 'Ċ', 'ċ', 'Č', 'č', 'Ď', 'ď', 'Đ', 'đ', 'Ē', 'ē', 'Ĕ', 'ĕ', 'Ė', 'ė', 'Ę', 'ę', 'Ě', 'ě', 'Ĝ', 'ĝ', 'Ğ', 'ğ', 'Ġ', 'ġ', 'Ģ', 'ģ', 'Ĥ', 'ĥ', 'Ħ', 'ħ', 'Ĩ', 'ĩ', 'Ī', 'ī', 'Ĭ', 'ĭ', 'Į', 'į', 'İ', 'ı', 'Ĳ', 'ĳ', 'Ĵ', 'ĵ', 'Ķ', 'ķ', 'Ĺ', 'ĺ', 'Ļ', 'ļ', 'Ľ', 'ľ', 'Ŀ', 'ŀ', 'Ł', 'ł', 'Ń', 'ń', 'Ņ', 'ņ', 'Ň', 'ň', 'ŉ', 'Ō', 'ō', 'Ŏ', 'ŏ', 'Ő', 'ő', 'Œ', 'œ', 'Ŕ', 'ŕ', 'Ŗ', 'ŗ', 'Ř', 'ř', 'Ś', 'ś', 'Ŝ', 'ŝ', 'Ş', 'ş', 'Š', 'š', 'Ţ', 'ţ', 'Ť', 'ť', 'Ŧ', 'ŧ', 'Ũ', 'ũ', 'Ū', 'ū', 'Ŭ', 'ŭ', 'Ů', 'ů', 'Ű', 'ű', 'Ų', 'ų', 'Ŵ', 'ŵ', 'Ŷ', 'ŷ', 'Ÿ', 'Ź', 'ź', 'Ż', 'ż', 'Ž', 'ž', 'ſ', 'ƒ', 'Ơ', 'ơ', 'Ư', 'ư', 'Ǎ', 'ǎ', 'Ǐ', 'ǐ', 'Ǒ', 'ǒ', 'Ǔ', 'ǔ', 'Ǖ', 'ǖ', 'Ǘ', 'ǘ', 'Ǚ', 'ǚ', 'Ǜ', 'ǜ', 'Ǻ', 'ǻ', 'Ǽ', 'ǽ', 'Ǿ', 'ǿ'); 
	$replace = array('A', 'A', 'A', 'A', 'A', 'A', 'AE', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'D', 'N', 'O', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 's', 'a', 'a', 'a', 'a', 'a', 'a', 'ae', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y', 'A', 'a', 'A', 'a', 'A', 'a', 'C', 'c', 'C', 'c', 'C', 'c', 'C', 'c', 'D', 'd', 'D', 'd', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'G', 'g', 'G', 'g', 'G', 'g', 'G', 'g', 'H', 'h', 'H', 'h', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'IJ', 'ij', 'J', 'j', 'K', 'k', 'L', 'l', 'L', 'l', 'L', 'l', 'L', 'l', 'l', 'l', 'N', 'n', 'N', 'n', 'N', 'n', 'n', 'O', 'o', 'O', 'o', 'O', 'o', 'OE', 'oe', 'R', 'r', 'R', 'r', 'R', 'r', 'S', 's', 'S', 's', 'S', 's', 'S', 's', 'T', 't', 'T', 't', 'T', 't', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'W', 'w', 'Y', 'y', 'Y', 'Z', 'z', 'Z', 'z', 'Z', 'z', 's', 'f', 'O', 'o', 'U', 'u', 'A', 'a', 'I', 'i', 'O', 'o', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'A', 'a', 'AE', 'ae', 'O', 'o'); 
	$clean = str_replace($search, $replace, $clean);

	$clean = preg_replace('/\s+/', $delimiter, $clean);

	//process parameters
	//$clean = ($force_lowercase)? strtolower($clean) : $clean;
	$clean = ($anal)? preg_replace("/[^a-zA-Z0-9]/", "_", $clean) : $clean ;

	return ($force_lowercase)? (function_exists('mb_strtolower'))? mb_strtolower($clean, 'UTF-8') : strtolower($clean) : $clean;
}

//check if class has been load if not then do loading
function checkClass($className = NULL, $run = true){
	if (!class_exists($className))
	{
		if(is_file(CLASS_PATH . $className . '.php')){
			require_once(CLASS_PATH . $className . '.php');
		}else{
			die(ERROR_CLASS_PATH . $className);
		}//eof IF
	}//eof IF
	if($run === true) //execute the class
	{
		return new $className();
	}else{
		return true;
	}//eof IF
}

//check if email has been proper format and valid
function checkEmail($email) {
    if(preg_match('/(@.*@)|(\.\.)|(@\.)|(\.@)|(^\.)/', $email) || preg_match('/^.+\@(\[?)[a-zA-Z0-9\-\.]+\.([a-zA-Z]{2,6}|[0-9]{1,3})(\]?)$/',$email)) {
        $dom = explode('@', $email);
        if(checkdnsrr($dom[1], 'MX') ) return true;
        if(checkdnsrr($dom[1], 'A') ) return true;
        if(checkdnsrr($dom[1], 'CNAME') ) return true;
    }
    return false;
}

//camel case conversion
function toCamelCase($str, $capitalise_first_char = false) {
	$delimiter = array('_', '-', '.');
	$str = strtolower($str);
	$str = str_replace($delimiter, ' ', $str);
	$str = ucwords($str);
	if(!$capitalise_first_char)	$str = lcfirst($str);
	$str = str_replace(' ', '', $str);

	return $str;
}
if(!function_exists('lcfirst')) {
	function lcfirst($str) {
		return strtolower(substr($str, 0, 1)) . substr($str, 1);
	}
}
function unCamelCase($str, $delimiter = '-') {
	$arr = str_split($str);
	$str = NULL;
	foreach($arr as $char){
		if (ctype_upper($char))	$str .= $delimiter . $char;
		else $str .= $char;
	}
	$str = strtolower($str);
	return $str;
}
// encode to json
if (!function_exists('json_encode')) {
	function json_encode($data) {
		switch ($type = gettype($data)) {
			case 'NULL':
				return 'null';
			case 'boolean':
				return ($data ? 'true' : 'false');
			case 'integer':
			case 'double':
			case 'float':
				return $data;
			case 'string':
				return '"' . addslashes($data) . '"';
			case 'object':
				$data = get_object_vars($data);
			case 'array':
				$output_index_count = 0;
				$output_indexed = array();
				$output_associative = array();
				foreach ($data as $key => $value) {
					$output_indexed[] = json_encode($value);
					$output_associative[] = json_encode($key) . ':' . json_encode($value);
					if ($output_index_count !== NULL && $output_index_count++ !== $key) {
						$output_index_count = NULL;
					}
				}
				if ($output_index_count !== NULL) {
					return '[' . implode(',', $output_indexed) . ']';
				} else {
					return '{' . implode(',', $output_associative) . '}';
				}
			default:
				return ''; // Not supported
        }
    }
}

function phoneFormat($string){
	$punctuation = preg_quote( "().- " );
	$number = preg_replace( "/[$punctuation]/", '', $string );
	$valid = "([2-9][0-9]{2})([2-9][0-9]{2})([0-9]{4})";	
	$standard = preg_replace( "/$valid/", "\\1.\\2.\\3", $number ); 
	if (strcmp ($standard, $number)) {
		return $standard;
	}
	return false;
}

function postCodeFormat($string){
	$original = strtoupper($string);
	$punctuation = preg_quote( "().- " );
	$code = preg_replace( "/[$punctuation]/", '', $original );
	if (preg_match("/[A-Z][0-9][A-Z][0-9][A-Z][0-9]/", $code)){		// canadian 
		$valid = "([A-Z][0-9][A-Z])([0-9][A-Z][0-9])";
		$standard = preg_replace( "/$valid/", "\\1 \\2", $code );
		if (strcmp ($standard, $number)) {
			return $standard;
		}
	}
	return $original;
}

function decodeHtmlEntities($string) {
    $string= html_entity_decode($string,ENT_QUOTES,"ISO-8859-1"); #NOTE: UTF-8 does not work!
    $string= preg_replace('/&#(\d+);/me',"chr(\\1)",$string); #decimal notation
    $string= preg_replace('/&#x([a-f0-9]+);/mei',"chr(0x\\1)",$string);  #hex notation
    return $string;
}

// retrieve folder information base on lvl (lvl 0 = current working folder, lvl 1 = 1st lvl parent folder etc)
// type: real, relative, absolute, none or empty
function FolderPath ($lvl = 0, $type = "none"){
	$root = realpath($_SERVER['DOCUMENT_ROOT']);
	$domain = 'http://' . $_SERVER['SERVER_NAME'];
	$realCWD = str_replace($root, '', getcwd());
	if (substr($realCWD, 0, 1) == DIRECTORY_SEPARATOR) $realCWD = substr($realCWD, 1); 
	$folders = $pieces = explode(DIRECTORY_SEPARATOR, $realCWD);
	$lenght = count($folders);
	$ArrSearched = $lenght - ( $lvl + 1 );
	// filter the $lvl's input 
	if(!is_int($lvl)){
		return "error: 1st parameter must be interger";
		exit;
	}elseif(($lenght - $lvl) < 0){
		return "error: 1st parameter can't go above root";
		exit;
	}elseif($lvl < 0){
		return "error: 1st parameter must not be negative";
		exit;
	}
	if (is_int($lvl) && $lenght >= ($lenght - $lvl)) {		
		$newCWD = DIRECTORY_SEPARATOR;
		foreach($folders as $k => $v){			
			if ($k <= $ArrSearched) $newCWD = $newCWD . $v . DIRECTORY_SEPARATOR;
		}
		switch ($type) {
			case "real":
				return $root . $newCWD;
				break;
			case "relative":
				return '.' . $newCWD;
				break;
			case "absolute":
				return $domain . $newCWD;
				break;
			case "none":
				return $folders[$ArrSearched];
				break;
			default: 
				return "error: 2nd parameter must be either real, relative, absolute, none or leave empty.";
		}
	}
}

function RedirectError($location, $message){
	$_SESSION['security_code_error'] = $message;
	header("Location:" . $location);
	die();
}

function SanitizeOutput($buffer) {
	$search = array(
		'/\>[^\S ]+/s',  // strip whitespaces after tags, except space
		'/[^\S ]+\</s',  // strip whitespaces before tags, except space
		'/(\s)+/s'       // shorten multiple whitespace sequences
	);

	$replace = array( '>', '<', '\\1' );

    $buffer = preg_replace($search, $replace, $buffer);
    return $buffer;
}

function StrToUrl($str) {
	$str = strtolower($str);
	$str = str_replace('-',' ',$str);
	
	$unwanted_array = array(    'Š'=>'S', 'š'=>'s', 'Ž'=>'Z', 'ž'=>'z', 'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A', 'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E',
                            'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O', 'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U',
                            'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 'Þ'=>'B', 'ß'=>'Ss', 'à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a', 'æ'=>'a', 'ç'=>'c',
                            'è'=>'e', 'é'=>'e', 'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 'î'=>'i', 'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o', 'ô'=>'o', 'õ'=>'o',
                            'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ý'=>'y', 'þ'=>'b', 'ÿ'=>'y' );
	$str = strtr( $str, $unwanted_array );
	
	$search = array("/\s\&\s/", "/[\s\+]+/", "/[^a-z0-9\-\&]/");	// \s = space
	$replace = array(" and ", "-", "");
	$str = preg_replace($search, $replace, $str);
	return $str;
}

function ArrToSeries ($input, $lastDelimiter = NULL, $delimiter = ','){
	if (!is_array($input)) return 'ERROR: 1st parameter must be array.';
	else $arr = array_filter($input);
	if (!empty($lastDelimiter)) {		// have word 'and' and the last delimiter
		$lastElement = array_pop($arr);	// pop last element of the array and save it in var
		if(count($arr) > 0) {
			return implode($delimiter, $arr) . $lastDelimiter . $lastElement;
		} else {
			return $lastElement;
		}		 
	} else {
		return implode($delimiter, $arr);
	}
}

function CountryLink ($name, $id){
	return '<a href="' . LINK_COUNTRY_SEARCH . StrToUrl($name) . '/' . $id . '" title="Tours to ' . $name . '" target="_self">' . $name . '</a>' ;
}

function RegionLink ($name, $id){
	return '<a href="' . LINK_REGION_SEARCH . StrToUrl($name) . '/' . $id . '" title="Tours to ' . $name . '" target="_self">' . $name . '</a>' ;
}

function JsonRegionList($cat, $obj){
	$json = array();
	$list = $obj->getTour(array('unique'=>'regionID', 'category'=>$cat));
	foreach($list as $value){
		$json[] = '{"id":"' . $value['RegionID'] . '","name":"' . $value['RegionName'] . '"}'; 
	}
	return implode(',', $json);
}

function JsonCountryList($cat, $obj){
	$json = array();
	$list = $obj->getTour(array('unique'=>'countryID', 'category'=>$cat, 'sort'=>'countryName'));
	foreach($list as $value){
		$json[] = '{"id":"' . $value['CountryID'] . '","name":"' . $value['CountryName'] . '"}'; 
	}
	return implode(',', $json);
}

function SendDataToURL($url, $data, $optional_headers = NULL){
	$params = array('http' => array('method' => 'POST', 'content' => $data ));
	if ($optional_headers !== null) {
		$params['http']['header'] = $optional_headers;
	}
	$ctx = stream_context_create($params);
	$fp = @fopen($url, 'rb', false, $ctx);
	if (!$fp) {
		throw new Exception("Problem with $url, $php_errormsg");
	}
	$response = @stream_get_contents($fp);
	if ($response === false) {
		throw new Exception("Problem reading data from $url, $php_errormsg");
	}
	return $response;
}

function GoogleEventTracker($category, $action, $label = NULL, $value = NULL, $interaction = false){
	$label			=  empty($label)? "''" : "'$label'";
	$value			=  empty($value)? "0" : "'$value'";
	$interaction	=  $interaction !== false? "'true'" : "'false'";
	return "_gaq.push(['_trackEvent', '$category', '$action', $label]);";
}

function ShareTweeterLink($url, $hashtags = NULL, $text = 'Check out this site', $referer = WEBSITE_URL, $via = TWITTER_USERNAME){
	return "https://twitter.com/intent/tweet?hashtags=" . urlencode($hashtags) . "&original_referer=" . urlencode($referer) . "&url=" . $url . "&via=" . urlencode($via) . "&text=" . urlencode($text);
}

function SilentdPostRequest($url, $postdata)
{
	// Add post data to request.
	$content = NULL;
	foreach($postdata as $key => $value) $content .= "{$key}={$value}&";

	$params = array('http' => array(
		'method' => 'POST',
		'header' => 'Content-Type: application/x-www-form-urlencoded',
		'content' => $content
	));

	 $ctx = stream_context_create($params);
	$fp = fopen($url, 'rb', false, $ctx);

	if (!$fp) throw new Exception("Connection problem, {$php_errormsg}");

	$response = @stream_get_contents($fp);
	if ($response === false) throw new Exception("Response error, {$php_errormsg}");

	return $response;
}

function CharsetConverter($str)
{
	return mb_convert_encoding($str, "HTML-ENTITIES", "UTF-8");
}
function priceconvert($price, $margin) {
	return number_format(($price * (1 + ($margin/100))*$_SESSION['rate']), 2, '.', ',');	
}
function dateconvert($datestart, $dateend) {
	$startYearToToday	= date("Y") - date("Y", strtotime($datestart));		// how many years away the date from DB from today's year
	$endYearToToday		= date("Y") - date("Y", strtotime($dateend));		// how many years away the date from DB from today's year
	$date_start			= date("d M Y", strtotime($datestart . " + " . $startYearToToday . " year"));
	$date_end		= date("d M Y", strtotime($dateend  . " + " . $endYearToToday . " year"));
	if (strtotime($date_end) > strtotime(TODAY)){
		$season_start	= $date_start;
		$season_end		= $date_end;
	}else{
		$season_start	= date("d M Y", strtotime($datestart . " + " . ($startYearToToday + 1) . " year"));
		$season_end		= date("d M Y", strtotime($dateend . " + " . ($endYearToToday + 1) . " year"));
	}
	return array($season_start, $season_end);
}
function limit_words($string, $word_limit)
{
	$extra="";
	$words = explode(" ",$string);
	if(count($words)>$word_limit) { $extra="..."; }
	return implode(" ",array_splice($words,0,$word_limit)).$extra;
}

function checkBooking($bookingID) {
	$query = "SELECT bookingID FROM reservations WHERE bookingID = '$bookingID' AND deletedBy IS NULL";
	$result = FetchDataDB(DB_USERNAME_ADMINS, DB_PASSWORD_ADMINS, DB_NAME, $query);
	$numRow = mysql_num_rows($result);
	if($numRow > 0):
		return true;
	endif;
	return false;
}
function Redirect_404() {
	//header('location: ' . LINK_ERROR_404);
	include(PAGE_PATH . 'error-404.php');
	exit();
}

if (!function_exists('array_key_first')) {
    function array_key_first(array $arr) {
        foreach($arr as $key => $unused) {
            return $key;
        }
        return NULL;
    }
}



function getBrowser() { 
  $u_agent = $_SERVER['HTTP_USER_AGENT'];
  $bname = 'Unknown';
  $platform = 'Unknown';
  $version= "";

  //First get the platform?
  if (preg_match('/linux/i', $u_agent)) {
    $platform = 'linux';
  }elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
    $platform = 'mac';
  }elseif (preg_match('/windows|win32/i', $u_agent)) {
    $platform = 'windows';
  }

  // Next get the name of the useragent yes seperately and for good reason
  if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent)){
    $bname = 'Internet Explorer';
    $ub = "MSIE";
  }elseif(preg_match('/Firefox/i',$u_agent)){
    $bname = 'Mozilla Firefox';
    $ub = "Firefox";
  }elseif(preg_match('/OPR/i',$u_agent)){
    $bname = 'Opera';
    $ub = "Opera";
  }elseif(preg_match('/Chrome/i',$u_agent) && !preg_match('/Edge/i',$u_agent)){
    $bname = 'Google Chrome';
    $ub = "Chrome";
  }elseif(preg_match('/Safari/i',$u_agent) && !preg_match('/Edge/i',$u_agent)){
    $bname = 'Apple Safari';
    $ub = "Safari";
  }elseif(preg_match('/Netscape/i',$u_agent)){
    $bname = 'Netscape';
    $ub = "Netscape";
  }elseif(preg_match('/Edge/i',$u_agent)){
    $bname = 'Edge';
    $ub = "Edge";
  }elseif(preg_match('/Trident/i',$u_agent)){
    $bname = 'Internet Explorer';
    $ub = "MSIE";
  }

  // finally get the correct version number
  $known = array('Version', $ub, 'other');
  $pattern = '#(?<browser>' . join('|', $known) .
')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
  if (!preg_match_all($pattern, $u_agent, $matches)) {
    // we have no matching number just continue
  }
  // see how many we have
  $i = count($matches['browser']);
  if ($i != 1) {
    //we will have two since we are not using 'other' argument yet
    //see if version is before or after the name
    if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
        $version= $matches['version'][0];
    }else {
        $version= $matches['version'][1];
    }
  }else {
    $version= $matches['version'][0];
  }

  // check if we have a number
  if ($version==null || $version=="") {$version="?";}

  return array(
    'userAgent' => $u_agent,
    'name'      => $bname,
    'version'   => $version,
    'platform'  => $platform,
    'pattern'    => $pattern
  );
} 


function SendEmail($data)
{
	global $zr_env_config;
	$sendMail	=	true;
	
	$emailRequirements	=	array('fromAddress','fromName','toAddress','subjectLine','message');  // Email Sending Requirements
	
	foreach($emailRequirements as $evalue) {
		if(isset($data[$evalue]) && !empty($data[$evalue])) {
			continue;
		} else {
			$sendMail	=	false;
			break;
		}
	}
	
	if($sendMail) {  // All Send Email Requirements are in.
		extract($data);
		$mail = new PHPMailer();
		// echo 'testc';
		$mail->isSMTP();
		//$mail->SMTPDebug = 4;
// 		$mail->Host = 'smtp.office365.com';
// 		$mail->SMTPAuth = true;
// 		$mail->Username = 'infotech@andersonvacations.ca'; //SMTP Username
// 		$mail->Password = 'HaworthiaDust@2022';  //SMTP Password

        //Zinreet- email creds picked from includes/configExtra.php
        $mail->Host = $zr_env_config['smtp_email']['host'];
		$mail->SMTPAuth = true;
		$mail->Username = $zr_env_config['smtp_email']['username']; //SMTP Username
		$mail->Password = $zr_env_config['smtp_email']['password']; 

		
		$mail->SMTPSecure = 'tls';
		$mail->Port = 587;
		
		if(isset($html) && ($html)) {  // Is Email HTML FORMAT?
			$mail->IsHTML(true);
			$message	=	str_replace('\n','<br />',$message);
		}

		$mail->setFrom($fromAddress, $fromName);
		$mail->addAddress($toAddress);
		$mail->Subject  = $subjectLine;
		$mail->Body     = $message;
		
		if(isset($replyTo) && !empty($replyTo)) {
			$mail->addReplyTo($replyTo);
		}
		if(isset($cc) && count($cc)>0) {
			foreach($cc as $value) {
				$mail->addCC($value);	
			}
		}
		if(isset($bcc) && count($bcc)>0) {
			foreach($bcc as $value) {
				$mail->addBCC($value);	
			}
		}
		
		if(isset($attachment) && count($attachment)>0) {
			foreach($attachment as $value) {
				$mail->addAttachment($value);	
			}
		}
		
		if(!$mail->send()) {
			return false;  // Failure to send Email
		} else {
			return true;  // Email send success
		}
	} else {
		return false; // Doesn't contain all required Data. Doesn't send Email
	}
}

if(isset($_GET['emailer'])) {
	/* EXAMPLE */
	$sendArray	=	array(
		'fromAddress'	=>	'infotech@andersonvacations.ca',
		'fromName'		=>	'test Anderson Vacations',
		'toAddress'		=>	'bookings@andersonvacations.ca',
		'subjectLine'	=>	'Anderson Vacations Test',
		'bcc'			=>	array(
								'glam@adventures-abroad.com',
							),
		'message'		=>	'Please Respond to glam@adventures-abroad.com if you get this email test.',
		'html'			=>	true,
	);
	
	if(SendEmail($sendArray)) {
		echo 'send';	
	} else {
		echo 'did not send';	
	}
}

function sendToTotem($post, $type=NULL) {
	$postData		= json_encode($post);
	if(!isset($type)) {
		$url        = "https://totem.andersonvacation.com/webhook_webform.php";
	} else if($type=='onlineBooking') {
		$url        = "https://totem.azurewebsites.net/webhook_av_onlinebooking.php";
	}
	$ch         = curl_init();
	//$postData   = http_build_query($array);
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
	curl_setopt($ch, CURLOPT_VERBOSE, 0);   
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // ask for results to be returned
	$returnData = curl_exec($ch);
	curl_close($ch);
	return json_decode($returnData, true);
}

function fakeSendEmail($email) {
	$eemail	=	explode('@',$email);
	if(isset($eemail[0]) && $eemail[0]=='test') {
		return true;
	} else {
		return false;
	}
}
function IsSecured() {
    if (isset($_SERVER['HTTPS'])) {
        if (strtolower($_SERVER['HTTPS']) == 'on' || $_SERVER['HTTPS'] == '1') return true;
    } elseif (isset($_SERVER['SERVER_PORT']) && ($_SERVER['SERVER_PORT'] == '443')) {
        return true;
    }
    return false;
}


?>