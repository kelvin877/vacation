<?php 
require_once(INC_PATH . 'meta.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<base href="<?php echo DOMAIN_NAME; ?>" />
<?php 
if(isset($_SERVER['QUERY_STRING']) && !empty($_SERVER['QUERY_STRING'])){
	
	
if($pageName=='tour' && (isset($_GET['q']) && array_key_exists($_GET['q'], $canonicalReplacement))) { ?>
	<link rel="canonical" href="<?php echo 'http://www.andersonvacations.ca/'.$canonicalReplacement[$_GET['q']]; ?>"/>
<?php
	} else {
?>
	<link rel="canonical" href="<?php echo DOMAIN_NAME . '?' . $_SERVER['QUERY_STRING']; ?>"/>
<?php } 
}
?>
	<link rel="shortcut icon" href="<?=IMAGE_URL?>favicon.png" />
	<!--<meta name="viewport" content="width=device-width, initial-scale=1" /> -->
    <meta name="viewport" content="width=655" />
 	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="rating" content="general" />
	<meta name="robots" content="index,follow" />
	<meta name="no-email-collection" content="http://www.unspam.com/noemailcollection" />   
    <meta property="og:site_name" content="<?php echo $metaTitle; ?>"/>
    <meta property="og:title" content="<?php echo $metaTitle; ?>" />
    <meta property="og:type" content="website" />
	<title><?php echo $metaTitle; ?></title>
	<meta name="abstract" content="<?php echo $metaDescription;?>" />
	<meta name="description" content="<?php echo $metaDescription;?>" />
	<meta name="keywords" content="<?php echo $metaKeyword;?>" />
    <link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>jquery-ui.min.css" />
    <link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>layout.css" />
	<?php
	if ($pageName == 'featured-tours') {
	?>
	<link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>selectize.default.css">
	<?php
	}
	?>
<?php 
if(is_file(CSS_PATH . $pageName . '.css')) {
?>
	<link type="text/css" rel="stylesheet"  href="./css/<?php echo $pageName; ?>.css?v=1.0" media="screen" />
<?php 
}//eof IF
?>
	<!--[if lt IE 9]>
		<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
        <style>
        .selectbox { background: url(../images/arrow.png) no-repeat 98% center !important; /* Old browsers */ }
        </style>
	<![endif]-->
<script src="https://cdn.tiny.cloud/1/pvhou93xwqsa6wgqsvfliylle5xryx3l88td9ixl016vzh48/tinymce/6/tinymce.min.js"></script> 
<script src="<?=JS_PATH?>jquery.min.js"></script>
<script src="<?=JS_PATH?>jquery-ui.min.js"></script>
<script src="<?=JS_PATH?>skdslider.min.js"></script>
<script src="<?=JS_PATH?>jfunctions.js" defer></script>
<?php if ($pageName == 'terms-and-conditions') { ?> 
<script src="<?=JS_PATH?>jquery.dim-background.js"></script>
<?php } ?>
<?php 
if ($pageName == 'featured-tours' || $pageName == 'search-popular-tours') {
?>
<script src="<?=JS_PATH?>selectize.min.js"></script>
<?php
}
if(is_file("./js/" . $pageName . '.js')) {
?>
	<script type="text/javascript" src="<?=JS_PATH . $pageName?>.js"></script>
<?php 
}//eof IF
?>