<?php 
global $webDetails;
global $zr_env_config;
global $metaTitles;
global $metaDescriptions;
global $metaKeywords;
global $pageName;
require_once(INC_PATH . 'meta.php');
?>
<!doctype html>
<html lang="<?php echo $language == 'FR' ? 'fr' : 'en'?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="<?php echo renderThemeImage("favicon-64x64.png"); ?>">

    <base href="<?php echo DOMAIN_NAME; ?>" />
    
	<?php
    
	if ($pageName == 'redirecting-post-payment') { ?>
        <script>setTimeout("window.close()",170) </script>
        <?php }

		$canonicalPage = explode('?', $_SERVER['REQUEST_URI']); //canonical - same page shares one url as per Ryan
		$canonicalPage = $canonicalPage[0]; //aboutus & search page
		if($_GET['page'] == 'tour-reservation'){  //tour-reservation page
			$canonicalPage  = '/trip-reservation';
		}
	?>
	<link rel="canonical" href="<?php echo DOMAIN_NAME.$canonicalPage; ?>" />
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



    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <?php
    if($partialContent['carousel']==true){
    ?>
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <?php 
    }
    ?>

    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/flick/jquery-ui.css">

    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui-pro@5.6.0/dist/css/coreui.min.css" rel="stylesheet" integrity="sha384-/ElSMRaKgsWY7yc9is+yGoOmLb0lEnL0i8BqJoNBrejJNHx8+6ZSD0u13ea6fUn3" crossorigin="anonymous">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo laodThemeCssFile('custom_stylesheet.css') ?>">
    <link rel="stylesheet" href="<?php echo laodThemeCssFile('responsive.css') ?>">