<?php
	// error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_STRICT & ~E_DEPRECATED);
	// ini_set('display_errors', 1);

//$env can be null, 'test' or 'prod'
if(!function_exists('getConfigItem')) {
    function getConfigItem($key, $env = null) {
        global $zr_config;

        // if $env is set, return the value of the key in the specified environment
        if($env) {
            return $zr_config[$env][$key];
        }

        return $zr_config[$key];
    }
}


if(!function_exists('loadThemePage')) {
    function loadThemePage($pageName, $pageContent = NULL) {
        $activeTheme = getConfigItem('activeTheme');
        $fileToLoad = TEMPLATE_PATH . 'themes/' .$activeTheme . '/pages/' . $pageName . '.php';


        // check if $pageName exists in the theme folder
        // other wise fall back to the default content folder
        if(file_exists($fileToLoad)) {
            require_once($fileToLoad);
        } else {
            require_once(TEMPLATE_PATH . $pageName. '.php');
        }
    }
}

if(!function_exists('loadThemePartial')) {
    function loadThemePartial($partialName, $partialContent = NULL, $sectiondata = NULL) {
        $activeTheme = getConfigItem('activeTheme');
        $fileToLoad = TEMPLATE_PATH . 'themes/' .$activeTheme . '/partials/' . $partialName . '.php';

        // check if $pageName exists in the theme folder
        // other wise throw an error
        if(file_exists($fileToLoad)) {
            require_once($fileToLoad);
        } else {
            die("Partial not found: " . $fileToLoad);
        }
    }
}

if(!function_exists('loadTourBox')) {
    function loadTourBox($fileName, $skey = NULL, $svalue = NULL, $sectiondata = NULL) {
        $activeTheme = getConfigItem('activeTheme');
        $fileToLoad = TEMPLATE_PATH . 'themes/' .$activeTheme . '/partials/' . $fileName . '.php';   
        
        if(file_exists($fileToLoad)) {
            require($fileToLoad);
        } else {
            die("Partial not found: " . $fileToLoad);
        }
    }
}
if(!function_exists('loadPageData')) {
    function loadPageData($dataFileName) {

        $activeTheme = getConfigItem('activeTheme');
        $fileToLoad = TEMPLATE_PATH . 'themes/' .$activeTheme . '/data/' . $dataFileName .  '.json';

        if(file_exists($fileToLoad)) {
            $jsonData = file_get_contents($fileToLoad);
            $fileData = json_decode($jsonData, true);
            return $fileData;
        } else {
            die("Data File not found: " . $fileToLoad);
        }
     
    }
}

if(!function_exists('laodThemeCssFile')) {
    function laodThemeCssFile($cssFileName) {
       
        $activeTheme = getConfigItem('activeTheme');
        $fileToLoad = DOMAIN_NAME.'/templates/' . 'themes/' .$activeTheme . '/css/' . $cssFileName."?v=".microtime();
        return $fileToLoad;
    }
}

if(!function_exists('laodThemeJsFile')) {
    function laodThemeJsFile($jsFileName) {
       
        $activeTheme = getConfigItem('activeTheme');
        $fileToLoad = DOMAIN_NAME.'/templates/' . 'themes/' .$activeTheme . '/js/' . $jsFileName."?v=".microtime();
        return $fileToLoad;
    }
}

if(!function_exists('renderThemeImage')) {
    function renderThemeImage($imgFileName) {
      
        $activeTheme = getConfigItem('activeTheme');
        $fileToLoad = DOMAIN_NAME.'/templates/' . 'themes/' .$activeTheme . '/img/' . $imgFileName;
        return $fileToLoad;
    }
}

if(!function_exists('mailchimpsubscribe')) {
    function mailchimpsubscribe($email_address = NULL, $mcpapiKey = NULL, $mcplistId = NULL, $mcpdataCenter = NULL, $travelagent = NULL) {
                    //Mailchimp API URL
                    $mcpurl = "https://$mcpdataCenter.api.mailchimp.com/3.0/lists/$mcplistId/members/";
                    if($travelagent == NULL){
                        $travelagent = 'CONSUMER';
                    }else if($travelagent == 'YES'){
                        $travelagent = 'AGENT';
                    }else{
                        $travelagent = 'CONSUMER';
                    }
                    $mcpdata = json_encode([
                        "email_address" => $email_address,
                        "status" => "subscribed",
                        "merge_fields" => [
                            "MMERGE12" => $travelagent,
                            "MMERGE19" => "-",
                            "MMERGE20" => $travelagent
                        ]
                    ]);

                  
                    $mcpch = curl_init($mcpurl);
                    curl_setopt($mcpch, CURLOPT_HTTPHEADER, [
                        "Authorization: apikey $mcpapiKey",
                        "Content-Type: application/json"
                    ]);
                    curl_setopt($mcpch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($mcpch, CURLOPT_POST, true);
                    curl_setopt($mcpch, CURLOPT_POSTFIELDS, $mcpdata);

                    curl_setopt($mcpch, CURLOPT_SSL_VERIFYPEER, false);

                    curl_exec($mcpch);

                    curl_close($mcpch);
                    return true;
    }
}


if (!function_exists('openLogFile')) {
    function openLogFile() {
        $log_dir = WEBSITE_PATH . 'logs/';
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }

        $log_file = $log_dir . 'log_' . date('Y-m-d') . '.log';
        return fopen($log_file, 'a');
    }
}

if (!function_exists('writeLogItem')) {
    function writeLogItem($message) {
        global $request_token_id;
        $log_handle = openLogFile();
        if ($log_handle) {
            $timestamp = date('Y-m-d H:i:s');
            if (is_array($message)) {
                $message = print_r($message, true);
            }
            fwrite($log_handle, "[$timestamp][$request_token_id] $message\n");
            fclose($log_handle);
        }
    }
}

//wrtite a function to calculate execution time
if (!function_exists('getExecutionTime')) {
    function getExecutionTime($start_time, $message = '', $record_variables = false) {
       
        $end_time = microtime(true);
        $execution_time = number_format(($end_time - $start_time),3);
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $current_url = "$_SERVER[REQUEST_URI]";
        
        if(!empty($message)){
            writeLogItem('['.$ip_address.']['.$current_url.']'.$message . ' - Execution Time: ' . $execution_time . ' seconds');
        }

        if($record_variables) {
            $variables = $_REQUEST;
            writeLogItem('Variables: ' . print_r($variables, true));
        }

        return $end_time;
    }
}



?>
