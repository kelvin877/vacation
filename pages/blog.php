<?php
if (!empty($_GET['q'])) {
    $blogSearch =   array();
    $blogSearch['PostFriendlyUrl']  =   $_GET['q'];
    $blog                           =   $object->getBlogPost($blogSearch);
    if (empty($blog)) {
        Redirect_404();
        exit();
    }
    $latestBlogs                    =   $object->getLatestBlogs($blog['PostID']);
    $relatedArticles                =   $object->getRelatedArticles($blog['PostID'], $blog['LinkDestinationID'], $blog['LinkRegionID'], $blog['LinkKeywordID']);
    $previousBlog                   =   $object->getPreviousBlogPost($blog['PublishInitialDate']);
    $nextBlog                       =   $object->getNextBlogPost($blog['PublishInitialDate']);
    // Update no. of blog post visits
    $object->updateBlogVisits($blog['PostID']);

    $extraTitle             =   " | " . $blog['PostName'];

    $ogImage    =   IMAGE_URL . '/blogs/banner/' . $blog['PostSEOImage'];
}
else if (!empty($_GET['preview'])) {
    $blogSearch['PostID']   =   $_GET['preview'];
    $blog                   =   $object->getBlogPost($blogSearch);
    $latestBlogs            =   $object->getLatestBlogs($blog['PostID']);
    $relatedArticles        =   $object->getRelatedArticles($blog['PostID'], $blog['LinkDestinationID'], $blog['LinkRegionID'], $blog['LinkKeywordID']);
    $previousBlog           =   $object->getPreviousBlogPost($blog['PublishInitialDate']);
    $nextBlog               =   $object->getNextBlogPost($blog['PublishInitialDate']);

    $extraTitle             =   " Preview | " . $blog['PostName'];
}
else {
    $blogDestinations   =   $object->getBlogDestinations();
    $blogRegions        =   $object->getBlogRegions();
    $blogKeywords       =   $object->getBlogKeywords();
    $blogProvinces      =   $object->getBlogProvinces();

    $search =   array();
    if (!empty($_GET['p']))
        $p  =   intval($_GET['p']);               
    else
        $p  =   1;

    $search['p']    =   $p;
    $paginationGET  =   "";
    if (!empty($_GET['title'])) {
        $search['title']        =   trim($_GET['title']);
        $paginationGET          .=  "&title=" . $search['title'];
    }
    if (!empty($_GET['destination'])) {
        $search['destination']  =   $_GET['destination'];
        $paginationGET          .=  "&destination=" . $search['destination'];
    }
    if (!empty($_GET['region'])) {
        $search['region']       =   $_GET['region'];
        $paginationGET          .=  "&region=" . $search['region'];
    }
    if (!empty($_GET['waysToTravel'])) {
        $search['keyword']      =   $_GET['waysToTravel'];
        $paginationGET          .=  "&waysToTravel=" . $search['keyword'];
    }

    $blogs          =   $object->getBlogs($search);
    $blogCount      =   $object->getBlogCount($search);
    $pageCount      =   ceil($blogCount / 6);

    $extraTitle     =   "";
}
// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
if(!empty($blog['PostSEOTitle'])){
	$metaTitles[$pageName]			= $blog['PostSEOTitle'];
}

if(!empty($blog['PostSEODescription'])){
    $metaDescriptions[$pageName]	= $blog['PostSEODescription'];
}

$metaKeywords[$pageName]		= NULL;

if(!empty($blog['PostSEOKeywords'])){
	$metaKeywords[$pageName] = $blog['PostSEOKeywords'];
}

require_once(TEMPLATE_PATH . 'home.php');
?>