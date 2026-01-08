<?php
/* $data   =   $object->run('SELECT * FROM keyword_tags WHERE AddedBy = 40 ORDER BY KeywordID');
$slp    =   array();
$x      =   0;
foreach ($data as $value) {
    $x++;
    $slp[]  =   array(
        'StandaloneLandingPageName'             =>  $value['KeywordName'],
        'StandaloneLandingPageFriendlyUrl'      =>  $value['KeywordFriendlyUrl'],
        'StandaloneLandingPageDescription'      =>  $value['KeywordDescription'],
        'StandaloneLandingPageMetaDescription'  =>  $value['KeywordMetaDescription'],
        'ImageCredit'                           =>  $value['ImageCredit'],
        'Archive'                               =>  $value['Archive'],
        'AddedBy'                               =>  $value['Addedby'],
        'ModifiedBy'                            =>  $value['Modifiedby'],
        'DateAdded'                             =>  $value['DateAdded'],
        'DateModified'                          =>  $value['DateModified']
    );
    for ($i = 1; $i <= 5; $i++) {
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/images/keyword/' . $i . '/original/' . $value['KeywordID'] . '.jpg')) {
            rename($_SERVER['DOCUMENT_ROOT'] . '/images/keyword/' . $i . '/original/' . $value['KeywordID'] . '.jpg', $_SERVER['DOCUMENT_ROOT'] . '/images/standalone-landing-pages/' . $i . '/original/' . $x . '.jpg');
        }
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/images/keyword/' . $i . '/banner/' . $value['KeywordID'] . '.jpg')) {
            rename($_SERVER['DOCUMENT_ROOT'] . '/images/keyword/' . $i . '/banner/' . $value['KeywordID'] . '.jpg', $_SERVER['DOCUMENT_ROOT'] . '/images/standalone-landing-pages/' . $i . '/banner/' . $x . '.jpg');
        }
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/images/keyword/' . $i . '/thumbnail/' . $value['KeywordID'] . '.jpg')) {
            rename($_SERVER['DOCUMENT_ROOT'] . '/images/keyword/' . $i . '/thumbnail/' . $value['KeywordID'] . '.jpg', $_SERVER['DOCUMENT_ROOT'] . '/images/standalone-landing-pages/' . $i . '/thumbnail/' . $x . '.jpg');
        }
    }
}
foreach ($slp as $row) {
    $object->insert('standalone_landing_pages', $row);
} */


// defines meta
$bodyName	= toCamelCase($pageName);

// defines file for contents
$pageContent[]	= NULL;		// add sub-content

// loads template
$metaTitles[$pageName]			= "Test";
$metaDescriptions[$pageName]	= NULL;
$metaKeywords[$pageName]		= NULL;
require_once(TEMPLATE_PATH . 'default.php');
?>