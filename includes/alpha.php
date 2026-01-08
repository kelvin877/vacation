<?php 
require_once(INC_PATH . 'meta.php');
?>
<!DOCTYPE html>
<html lang="<?=$language == 'FR' ? 'fr' : 'en'?>">
<head>

	<script src="<?=JS_PATH?>minifiedScripts.js?v=<? echo $scriptRefresh; ?>"></script>
	<!-- New Datepicker -->
	<script src="<?=JS_PATH?>datepicker.min.js?v=<? echo $scriptRefresh; ?>"></script>
	<!-- jqueryUI.js - old date picker -->
    
	<?php /*if ($pageName == 'tour-reservation') { ?>
	<!-- Stripe -->
    <script src="https://js.stripe.com/v3/"></script>
    <script src="<?=JS_PATH?>stripeCheckout.js" defer></script>
    <?php }  */
	
	// Microsoft UET Tag
	require_once(INC_PATH . 'microsoftUET.php');
	
	if ($pageName == 'redirecting-post-payment') { ?>
	<script>setTimeout("window.close()",170) </script>
    <?php }
	if (file_exists(JS_PATH_DETECT . $pageName . '.js')) { ?>
	<script type="text/javascript" src="<?=JS_PATH?><?php echo $pageName; ?>.js?v=<? echo $scriptRefresh; ?>"></script>
	<?php } ?>
	<?php // As per Ryan - Google Tag manager & jquery script right after header  Dec 05 2019 ?>
	<?php if ($pageName == 'blog') { ?>
    <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
    <?php } ?>
	<?php
		// Google tag manager
		include(INC_PATH.'googleTagManager.php');
	?>
    <!-- Pinterest Tag -->
    <script>
        !function(e){if(!window.pintrk){window.pintrk = function () {
            window.pintrk.queue.push(Array.prototype.slice.call(arguments))};var
                n=window.pintrk;n.queue=[],n.version="3.0";var
                t=document.createElement("script");t.async=!0,t.src=e;var
                r=document.getElementsByTagName("script")[0];
                r.parentNode.insertBefore(t,r)}}("https://s.pinimg.com/ct/core.js");
        pintrk('load', '2612752208654', {em: '<user_email_address>'});
        pintrk('page');
    </script>
	<!-- end Pinterest Tag -->
	
	<!-- Mailchimp Tag -->
	<script id="mcjs">!function(c,h,i,m,p){m=c.createElement(h),p=c.getElementsByTagName(h)[0],m.async=1,m.src=i,p.parentNode.insertBefore(m,p)}(document,"script","https://chimpstatic.com/mcjs-connected/js/users/7fa77f3ecb9aff1b7cc47e6be/4237a76d831ffef158b3c74ca.js");</script>
	<!-- End Mailchimp Tag -->

	<!-- Wishpond as per Andres request -->
	 
	<script async="async" src="//cdn.wishpond.net/connect.js?merchantId=1842891&amp;writeKey=c5d2c78d7883" type="text/javascript"></script>
    <noscript>
        <img height="1" width="1" style="display:none;" alt=""
        src="https://ct.pinterest.com/v3/?event=init&tid=2612752208654&pd[em]=<hashed_email_address>&noscript=1" />
    </noscript>
	
	<base href="<?php echo DOMAIN_NAME; ?>" />
	
	<?php
		$canonicalPage = explode('?', $_SERVER['REQUEST_URI']); //canonical - same page shares one url as per Ryan
		$canonicalPage = $canonicalPage[0]; //aboutus & search page

		if($_GET['page'] == 'tour-reservation'){  //tour-reservation page
			$canonicalPage  = '/trip-reservation';
		}
	?>
<!-- updated 2 -->
	<link rel="canonical" href="<?php echo 'https://www.andersonvacation.com'.$canonicalPage; ?>" />
	<link rel="shortcut icon" href="./images/favicon.png" />
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1" /> -->
	<meta name="viewport" content="width=420, initial-scale=0.85, maximum-scale=0.85" /> 
	<!-- <meta name="viewport" content="width=1420" /> -->
	<?php if(isset($_GET['admindb'])){?>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<?php }else{
		?>
		<meta charset="ISO-8859-1">
		<?php 
	} ?>

	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="rating" content="general" />
	<meta name="no-email-collection" content="http://www.unspam.com/noemailcollection" />   
    <meta property="og:site_name" content="<?php echo $metaTitle; ?>"/>
    <meta property="og:title" content="<?php echo $metaTitle; ?>" />
    <meta property="og:type" content="website" />
    <?php if(isset($ogImage)) { ?>
    <meta property="og:image" content="<?php echo $ogImage; ?>" />
    <?php } ?>
    
	<title><?php echo $metaTitle; ?></title>
	<meta name="description" content="<?php echo $metaDescription;?>" />
	<meta name="keywords" content="<?php echo $metaKeyword;?>" />
	<meta name="google-site-verification" content="FihtaLF37CvHRcL-zYjDY_eFjets0yaEoG7AKeGrW7A" />
    <link rel="search" href="./xml/opensearch.xml" type="application/opensearchdescription+xml" title="<?php echo $metaTitle; ?>" />
    
	<?php

		$browser	=	getBrowser();
		$browser	=	$browser['name'];

	if($browser!="Mozilla Firefox" && $browser!="Opera") {
	?>
	<link rel="preload" href="<?=CSS_PATH?>minified.css?v=<? echo $scriptRefresh; ?>" as="style">
	<link rel="preload" href="<?=CSS_PATH?>layout.css?v=<? echo $scriptRefresh; ?>" as="style">
    <link rel="preload" href="<?=JS_PATH?>minifiedScripts.js?v=<? echo $scriptRefresh; ?>" as="script">
	<?php } ?>

	<link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>datepicker.min.css?v=<? echo $scriptRefresh; ?>" />
    <link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>minified.css?v=<? echo $scriptRefresh; ?>" />
	<link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>modal.css" />

    <?php if($pageName=="home") { ?><link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>skdslider.css?v=<? echo $scriptRefresh; ?>" /><?php } ?>
	<?php if($pageName=="region" || $pageName=="destination" || $pageName=="tour" || $pageName=="travel-agent-portal" || $pageName=="hotel" || $pageName == "province" || $pageName == "keywords") { ?>
    <link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>lightgallery.min.css?v=<? echo $scriptRefresh; ?>" />
	<?php } ?>
    
    <link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>layout.css?v=<? echo $scriptRefresh; ?>" />
	<link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>mobile.css?v=<? echo $scriptRefresh; ?>" />
	<link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>vgnav.css?v=<? echo $scriptRefresh; ?>" />

<?php
if(file_exists(CSS_PATH_DETECT . $pageName . '.css')) {
	if(isset($_GET['newPage'])){
		?>
		<link type="text/css" rel="stylesheet"  href="<?=CSS_PATH?><?php echo "new".$pageName; ?>.css?v=<? echo $scriptRefresh; ?>" media="screen" />
		<?php
	}else{
		?><link type="text/css" rel="stylesheet"  href="<?=CSS_PATH?><?php echo $pageName; ?>.css?v=<?php echo rand(0, 10000); ?>" media="screen" /><?php
	}
}//eof IF
?>
	<!--[if lt IE 9]>
		<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
        <style>
        .selectbox { background: url(../images/arrow.png) no-repeat 98% center !important; /* Old browsers */ }
        </style>
	<![endif]-->

<?php if($pageName=="home") { ?><script src="<?=JS_PATH?>skdslider.min.js"></script><?php } ?>
<?php if($pageName=="home" || $pageName=="region" || $pageName=="destination" || $pageName=="tour" || $pageName=="travel-agent-portal" || $pageName=="hotel" || $pageName=="province" || $pageName == "keywords") { ?>
	<script src="<?=JS_PATH?>lightgallery.js"></script>
<?php } ?>
<?php if($pageName=="travel-agent-portal") { ?><script src="<?=JS_PATH?>easyResponsiveTabs.js?v=<? echo $scriptRefresh; ?>"></script><?php } ?>
<script src="<?=JS_PATH?>vgnav.min.js"></script>

<!-- Meta Pixel Code -->
<script>
! function (f, b, e, v, n, t, s) {
if (f.fbq) return;
n = f.fbq = function () {
    n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments)
};
if (!f._fbq) f._fbq = n;
n.push = n;
n.loaded = !0;
n.version = '2.0';
n.queue = [];
t = b.createElement(e);
t.async = !0;
t.src = v;
s = b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t, s)
}(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '500552291518080');
fbq('track', 'PageView');
</script>
<!-- End Meta Pixel Code -->


<script>
var is_testmode = <?php echo getConfigItem('is_testmode');?>;
if(is_testmode == 0) {
   istest = false;
}
else{
   istest = true;
}
</script>


<?php
	$getCurrentTour = NULL;
	
	//Get current tour information
	if($pageName == "tour"){
		$getUrl = explode("/", $_SERVER['REQUEST_URI']);
		$getUrl = explode("&", $getUrl[2]);
		$getCurrentTour = $getUrl[0];
	}
	
	if($getCurrentTour !== "15-day-classic-yukon-and-alaska"){ //if current tour is not 15 day classic yukon and alaska, script hotjar and google
?>
<?php 
	/* Nov 06 2019 removed as per Ryan */
	//include(INC_PATH.'hotjar.php'); 
	//include(INC_PATH.'google.php');
?>

<?php
	}
?>

<?php 
//eof IF
?>
<? include(INC_PATH.'vwo.php') ?>