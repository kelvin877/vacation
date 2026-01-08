<?php 
//WEB STATUS
$webStatus = $object->getWebsiteDetails($_SESSION['CurrencyCode']);
if(isset($webStatus['Country'])){
    $webStatusArr = array(
        "PhoneDownActive" => "PhoneDown",
        "PowerOutageActive" => "PowerOutage",
        "InternetDownActive" => "InternetDown",
        "CustomMsgActive" => "CustomMsg"
    );
    
    foreach($webStatusArr as $wkey => $wvalue){
        if($webStatus['Country'][$wkey] == 'Y'){
            ?>
            <div class="text-overlay" style="background-color: #<?=$webStatus['Country']['BannerColorHex']?>;">
                    <?php echo nl2br($webStatus['Country'][$wvalue]);?>
            </div>
            <?php
        }
    }
}
?>