<div class="floatleft eightywidth">
    <div class="mainHeaderTextSize rcbold txtNavyBlue"><span class="sprites brochureIcon"></span>OUR BROCHURES</div>
    <div class="backgroundLightGray shrink50width brochureContent">
        <div class="floatleft eightywidth txtBlack">
            <div class="mediumlargetext rmedium txtNavyBlue">View Anderson Vacations' trip brochures online!</div>
            <div class="contentTxtSize contentTxtInfoColor">Be inspired by our wide selection of sample trips and travel ideas that cover everything from coach touring and group tours to self-drive and customized vacations.</div>
            <p>&nbsp;</p>
            <? // AS PER AB may 21 2021
			/*<a href="#brochureshardcopy-popup" rel="modal:open" class="button btnBackgroundColor buttonArrow txtWhite" ><span class="sprites hardcopyPressIcon"></span>TRAVEL AGENT BROCHURE REQUEST</a> */ ?>
            <!-- <a href="#brochures-popup" rel="modal:open" class="button btnBackgroundColor buttonArrow txtWhite" ><span class="sprites onlinePressIcon"></span>VIEW ONLINE</a> -->
            <a href="https://issuu.com/andersonvacationscanada/docs/canada-2023" rel="nofollow" target="_blank" class="button btnBackgroundColor buttonArrow txtWhite" ><span class="sprites onlinePressIcon"></span>VIEW ONLINE</a>
        </div>
        <div class="floatleft twentywidth">
            <img src="<?=IMAGE_URL?>website_images/20230123_Brochure_Stack.png">
        </div>
        <div class="clearfloat"></div>
    </div>
</div>
<div class="floatleft twentywidth backgroundNavyBlue inquireYourTrip txtWhite rmedium">
    <div class="floatleft"><span class="sprites qa"></span></div>
    <div class="floatleft">Inquire, Book<br />or Customize your trip</div>
    <div class="clearfloat"></div>
    <div>
        <br /><a href="#customquote-popup" rel="modal:open"  class="button btnBackgroundColor buttonArrow">For Individuals and Couples</a>
        <br /><a href="#customquote-popup" rel="modal:open"  class="button btnBackgroundColor buttonArrow">For Groups Larger than 10</a>
    </div>
</div>
<div class="clearfloat"></div>

<?php
    if(isset($_GET['brochure-request'])){
        ?>
        <div id="display-brochure" class="brochure-content"></div>
        <?php
    }else if(isset($_GET['brochure-hardcopy-request'])){
        ?>
        <div id="display-hardcopy-brochure" class="hardcopy-brochure-content"></div>
        <?php
    }
?>

<?php
include(INC_PATH.'brochureOnlinePopup.php');
include(INC_PATH.'brochureHardcopyPopup.php');
?>
