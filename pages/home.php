<?php



    $start_execution_time = getExecutionTime($start_execution_time, ' pages/home.php Start');

    $testimonials = $object->getTestimonials();
    $start_execution_time = getExecutionTime($start_execution_time, ' pages/home.php Checkpoint-1');

    $featuredPartners = $object->getFeaturedPartner();
    $start_execution_time = getExecutionTime($start_execution_time, ' pages/home.php Checkpoint-2');

    //$featuredTours = $object->getFeaturedTours($_SESSION['DepartureCountry']);
    $start_execution_time = getExecutionTime($start_execution_time, ' pages/home.php Checkpoint-3');
    // Get Featured Partner - old (not databased)
// $directory = IMAGE_PATH."website_images/partners/";
// $dh  = opendir($directory);
// while (false !== ($filename = readdir($dh))) {
//     $files[] = $filename;
// }
// $images=preg_grep ('/\.png$/i', $files);

    if (isset($_POST['searchHistory'])) { //update search history
        $searchHistoryCookie = unserialize($_COOKIE['sh']);

        if (($key = array_search($_POST['searchHistory'], $searchHistoryCookie)) !== false) { //remove selected value from history cookie
            unset($searchHistoryCookie[$key]);
        }

        setcookie('sh', serialize($searchHistoryCookie));

        echo json_encode($result);
        exit();
    }

    $start_execution_time = getExecutionTime($start_execution_time, ' pages/home.php Checkpoint-4');

    if (isset($_POST['searchedTour'])) { //update searched tour
        $searchedTourCookie = unserialize($_COOKIE['searchedTour']);

        if (($key = array_search($_POST['searchedTour'], $searchedTourCookie)) !== false) {
            //remove selected value from searched tour cookie
            unset($searchedTourCookie[$key]);
        }

        setcookie('searchedTour', serialize($searchedTourCookie));

        echo json_encode(true);
        exit();
    }
    $start_execution_time = getExecutionTime($start_execution_time, ' pages/home.php Checkpoint-5');

    // defines meta
    $bodyName = toCamelCase($pageName);

    // defines file for contents
    $pageContent[] = NULL;		// add sub-content

    // loads template
    $metaTitles[$pageName] = NULL;
    $metaDescriptions[$pageName] = NULL;
    $metaKeywords[$pageName] = NULL;
    // require_once(TEMPLATE_PATH . 'home.php');

    //Zinreet - Load page from theme folder instead of templates folder
//if file exists in theme folder, load it, otherwise load from templates folder 
// defines file for contents
    $start_execution_time = getExecutionTime($start_execution_time, ' pages/home.php Checkpoint-6');

    //check if Controller file exists with same name in Controllers directory

    $controllerFile = CONTROLLER_PATH . $pageName . '.php';
    if (file_exists($controllerFile)) {
        require_once($controllerFile);
    }
    $start_execution_time = getExecutionTime($start_execution_time, ' pages/home.php Checkpoint-7');

    loadThemePage($pageName, $pageContent);

    $start_execution_time = getExecutionTime($start_execution_time, ' pages/home.php Checkpoint-8');




?>