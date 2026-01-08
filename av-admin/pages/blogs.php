<?php
$view   =   $add    =   $edit   =   $update =   $delete =   $draft  =   false;
$saveDraftSuccess    =  $publishSuccess =   $deleteSuccess  =   false;

if (isset($_GET['add']))            $add    =   true;
else if (!empty($_GET['edit']))     $edit   =   true;
else if (!empty($_GET['delete']))   $delete =   true;
else if (!empty($_POST['form']))    $update =   true;
else                                $view   =   true;

if (isset($_GET['saveDraftSuccess']))   $saveDraftSuccess     =   true;
if (isset($_GET['publishSuccess']))     $publishSuccess    =   true;
if (isset($_GET['deleteSuccess']))      $deleteSuccess  =   true;

if ($add || $edit) {
    $tours          =   $object->getBlogTours();
    $destinations   =   $object->getBlogDestinations();
    $regions        =   $object->getBlogRegions();
    $keywords       =   $object->getBlogKeywordTags();
    $provinces      =   $object->getBlogProvinces();
}

if ($edit) {
    $postID =   !empty($_POST['form']['PostID']) ? $_POST['form']['PostID'] : $_GET['edit'];
    $blog   =   $object->getBlog($postID);
    if (!empty($blog['PostSecondaryDraft'])) {
        if (!empty($blog['PostSEOImageDraft']))
            $postSEOImageDraft  =   $blog['PostSEOImageDraft'];

        parse_str($blog['PostSecondaryDraft'], $blog);
        if (!empty($postSEOImageDraft))         $postSEOImageURL    =   'https://www.andersonvacation.com/images/blogs/bannerDraft/' . $postSEOImageDraft;

        $draft  =   true;
    }
    else {
        if ($blog['PublishStatus'] == 'N') {
            $draft  =   true;
        }
        if (!empty($blog['PostSEOImage']))  $postSEOImageURL        =   'https://www.andersonvacation.com/images/blogs/banner/' . $blog['PostSEOImage'];   
    }
}
else if ($delete) {
    $object->deleteBlog($_GET['delete']);
    header('location: blogs?deleteSuccess');
}
else if ($update) {
    $blog       =   $_POST['form'];
    $required   =   array('PostName', 'PostContent', 'Archive', 'PostSEOTitle', 'PostFriendlyUrl');
    $errors     =   array();
    foreach ($_POST['form'] as $key => $value) {
        if (in_array($key, $required) && empty($value)) {
            if ($key == 'PostName')             $errors[$key]   =   "Post Name is required.";
            else if ($key == 'PostContent')     $errors[$key]   =   "Post Content is required.";
            else if ($key == 'PostSEOTitle')    $errors[$key]   =   "Post SEO Title is required.";
            else if ($key == 'PostFriendlyUrl') $errors[$key]   =   "Post Friendly URL is required.";
        }
    }
    if (!empty($errors))    $valid =   false;
    else                    $valid =   true;

    if (!empty($_FILES['PostSEOImage']))    $blog['PostSEOImage']   =   $_FILES['PostSEOImage'];

    if ($valid) {
        $postID =   $object->updateBlog($blog);
        header('location: blogs?edit=' . $postID . '&' . (isset($blog['Publish']) ? 'publishSuccess' : 'saveDraftSuccess'));
    }
    else {
        if (!empty($blog['PostID'])) {
            $edit   =   true;
            $postID =   $blog['PostID'];
        }
        else    $add    =   true;
    }
}
else if ($view) {
    $searchArray            =   array();
    $searchArray['p']       =   !empty($_GET['p']) ? $_GET['p'] : 1;
    $searchArray['perPage'] =   !empty($_GET['perPage']) ? $_GET['perPage'] : 15;
    if (!empty($_GET['searchType']) && !empty($_GET['searchTerm'])) {
        $searchArray['searchType']  =   $_GET['searchType'];
        $searchArray['searchTerm']  =   $_GET['searchTerm'];  
    }

    $blogs      =   $object->getBlogs($searchArray);
    $blogCount  =   !empty($_GET['searchType']) && !empty($_GET['searchTerm']) ? count($blogs) : $object->getTotalBlogCount();
    $numOfPages	=	ceil($blogCount/$searchArray['perPage']);

    $queriesP   =   array();
    foreach ($searchArray as $key => $value) {
        if ($key == 'searchTerm' || $key == 'searchType' || $key == 'perPage') {
            $queriesP[] =   "$key=$value";
        }
    }
}

// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Blogs";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>