<header class="block header-navbar">
<?php 
// include(INC_PATH.'cross_banner_domains.php');
// $specials = $object->getSpecials();	
?> 

<?php  //include(INC_PATH.'covid_alert.php'); ?>
    <div id="office-hours">
        <a class="floatright" href="tel:<?=str_replace(".", "-", PHONE_NUMBER)?>">Call Us: <span><?=str_replace(".", "-", PHONE_NUMBER)?></span></a>
    </div>
    <div class="block backgroundNavyBlue topBar txtWhite">
        <div class="anderson-logo">
            <a href="/"><img src="../images/anderson_logo.png?v=1" /></a>
        </div>
        <div class="nav-search"><a class="main-phone" href="tel:<?=str_replace(".", "-", PHONE_NUMBER)?>"><?=$language == 'FR' ? 'Des questions?' : 'Call Us'?>: <span><?=str_replace(".", "-", PHONE_NUMBER)?></span></a></div>
    </div>
</header>

