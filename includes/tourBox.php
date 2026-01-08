<?php if(!isset($_GET['oldTourBox'])) {?>
<!-- New Tourbox -->
<div class="tourBox tourBoxNew">
	<?php
		if(file_exists(TOUR_IMAGE_PATH."thumbnail/".$skey.".jpg") || file_exists(TOUR_IMAGE_PATH."banner/".$skey.".jpg")) {
			if(file_exists(TOUR_IMAGE_PATH."thumbnail/".$skey.".jpg")) {
				$imageBackgroundwu	=	TOUR_IMAGE_URL."thumbnail/".$skey.".jpg";
				$imageBackground	=	"url(".$imageBackgroundwu.") no-repeat left bottom; background-size:cover;";

			} else {
				$imageBackgroundwu	=	TOUR_IMAGE_URL."banner/".$skey.".jpg";
				$imageBackground	=	"url(".$imageBackgroundwu.") no-repeat left bottom; background-size:cover;";
			}
		} else { // placecholder image
			$imageBackgroundwu	=	IMAGE_URL."thumbplaceholder.jpg";
			$imageBackground	=	"url(".$imageBackgroundwu.") no-repeat left bottom; background-size:cover;";
		}
	?>
    <?php if(!empty($svalue['TourTypeName'])) { ?>
        <div class="tourTypeLittleIcon">
        	<!-- <a href="#<?=strtolower($svalue['TourTypeName'])?>Details" rel="modal:open" title="Description of <?=$svalue['TourTypeName']?> Trips"><div class="sprites <?=strtolower($svalue['TourTypeName'])?>SmallIcon TourTripType"></div></a> -->
            <a href="#<?=$svalue['TourTypeName'] == 'Custom Groups' ? 'custom' : str_replace(array(' escorted',' independant'),'',strtolower($svalue['TourTypeName']))?>DetailsPopup"  rel="modal:open" title="<?=$svalue['TourTypeName']?> Trips" data-tooltip-content="#<?=$svalue['TourTypeName'] == 'Custom Groups' ? 'custom' : str_replace(array(' escorted',' independant'),'',strtolower($svalue['TourTypeName']))?>Details" class="tooltip"><div class="sprites <?=str_replace(array(' escorted',' custom'),'',strtolower($svalue['TourTypeName']))?>SmallIcon TourTripType"></div></a>
        </div>
    <?php } ?>
    <a href="<?=TOUR_URL.$svalue['TourFriendlyUrl']?>" title="<?=$svalue['TourName']?>" class="<?=$skey?>-TourBox">
    
    
    <?php if($pageName=="search") { ?><div class="tourThumbnail" style="background:<?=$imageBackground?>"></div>
	<?php } else { ?>
    <img data-lazy="<?=$imageBackgroundwu?>" />
    <?php } ?>
	<? if(isset($svalue['BestSeller']) && $svalue['BestSeller']=='Y') { ?>
		<div class="bestseller__Tourbox">BestSeller</div>
	<? } ?>

    <div class="backgroundNavyBlue tourTitle txtWhite rmedium table">
		
        <div class="cell"><span><?=stripslashes($svalue['TourName'])?></span></div> 
        <div class="arrowReverseContainer"><span class="sprites arrowReverseSmallIcon"></span></div></div>
    <div class="tourWrapper">
        <?php if(!empty($skey)){?>
            <div class="txtBlack tourcode">
                <strong><?=$language == 'FR' ? 'Code de visite' : 'Tour Code:'?> </strong><?=$skey?>
                <?php if ($svalue['TourTypeName'] == 'Classic' || $svalue['TourTypeName'] == 'Distinction') { ?>
                <span class="escortedLabel">Escorted Tour</span>
                <?php } ?>
            </div>
        <?php } ?>
       
    	<div class="txtBlack places">
        <?php if(!empty($svalue['Places'])) { ?>
            <strong><?=$language == 'FR' ? 'Lieux visités' : 'Places Visited'?>:</strong> <?=limit_words($svalue['Places'],20)?>
        <?php } ?>
        </div>
    	<?php if(!empty($svalue['Months'])) { ?>
        <div class="monthBubbleSection">
        	<?php $months	=	explode(',',$svalue['Months']);
			if(count($months)<12) {
					foreach($months as $mvalue) { ?>
            <div class="monthBubble">
                <?=$mvalue?>
            </div>
            <?php }  }  else { ?>
            <div class="monthBubble">
                <?=$language == 'FR' ? "DISPONIBLE TOUTE L'ANNÉE" : 'AVAILABLE ALL YEAR'?>
            </div>
            <?php } ?>
            <div class="clearfloat"></div>
        </div>
        <?php } ?>
        
        
        <div class="txtBlack prices">
            <?php 
            if($svalue['price']==0) { 
                echo '<span>Call for pricing</span>'; 
            } else { ?>
                <?php if(isset($svalue['discountPrice'])){ ?>
                    <?php if($svalue['discountPrice'] !== $svalue['price']){ 
                            if ($language == 'FR') {
                            ?>
                        <span class="from-price">À partir de <span class="discount-price"><?=$svalue['discountPrice'] . $svalue['currencySymbol'] . ' ' . $svalue['currencyCode']?><span class="original-price"><?=$svalue['price'] . $svalue['currencySymbol'] . ' ' . $svalue['currencyCode']?></span></span></span> / Personne
                            <?php
                            }
                            else { ?>
                        <span class="from-price">From <span class="discount-price"><?=$svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['discountPrice']?><span class="original-price"><?=$svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['price']?></span></span></span> / Person
                    <?php } 
                        } else {
                            if ($language == 'FR') {
                            ?>
                        <span>À partir de <?=$svalue['discountPrice'] . $svalue['currencySymbol'] . ' ' . $svalue['currencyCode']?></span> / Personne
                            <?php
                            }
                            else { ?>
                        <span>From <?=$svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['discountPrice']?></span> / Person
                    <?php }
                    }?>
                <?php
                }else{
                    if ($language == 'FR') {
                    ?>
                    <span>À partir de <?=$svalue['price'] . $svalue['currencySymbol'] . ' ' . $svalue['currencyCode']?></span> / Personne
                    <?php
                    }
                    else { ?>
                    <span>From <?=$svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['price']?></span> / Person
                <?php }
                } ?>
            <?php } ?>
            <?php if(isset($_GET['admintest'])){ ?>
                <span class="tourcodeBubble tourcode"><?=$skey?></span>
            <?php } ?>
        </div>
    </div>
    <div class="txtNavyBlue rmedium"><?=$language == 'FR' ? "Voir l'itinéraire et les détails" : 'View Itinerary & Details'?></div>
    </a>
</div>


<?php } else { ?>
<!-- Old tourbox -->
<div class="tourBox">
	<?php
		if(file_exists(TOUR_IMAGE_PATH."thumbnail/".$skey.".jpg")) {
			$imageBackgroundwu	=	TOUR_IMAGE_URL."thumbnail/".$skey.".jpg";
			$imageBackground	=	"url(".$imageBackgroundwu.") no-repeat left bottom; background-size:cover;";
			
		} else {
			$imageBackgroundwu	=	TOUR_IMAGE_URL."banner/".$skey.".jpg";
			$imageBackground	=	"url(".$imageBackgroundwu.") no-repeat left bottom; background-size:cover;";
		}
	?>
    <?php if(!empty($svalue['TourTypeName'])) { ?>
        <div class="tourTypeLittleIcon">
        	<!-- <a href="#<?=strtolower($svalue['TourTypeName'])?>Details" rel="modal:open" title="Description of <?=$svalue['TourTypeName']?> Trips"><div class="sprites <?=strtolower($svalue['TourTypeName'])?>SmallIcon TourTripType"></div></a> -->
            <a href="#<?=strtolower($svalue['TourTypeName'])?>DetailsPopup"  rel="modal:open" title="<?=$svalue['TourTypeName']?> Trips" data-tooltip-content="#<?=strtolower($svalue['TourTypeName'])?>Details" class="tooltip"><div class="sprites <?=strtolower($svalue['TourTypeName'])?>SmallIcon TourTripType"></div></a>
        </div>
    <?php } ?>
    <a href="<?=TOUR_URL.$svalue['TourFriendlyUrl']?>" title="<?=$svalue['TourName']?>">
    
    
    <?php if($pageName=="search") { ?><div class="tourThumbnail" style="background:<?=$imageBackground?>"></div>
	<?php } else { ?>
    <img data-lazy="<?=$imageBackgroundwu?>" />
    <?php } ?>
    
    <div class="tourWrapper">
    	<?php if(!empty($svalue['Months'])) { ?>
        <div class="monthBubbleSection">
        	<?php $months	=	explode(',',$svalue['Months']);
			if(count($months)<12) {
					foreach($months as $mvalue) { ?>
            <div class="monthBubble">
                <?=$mvalue?>
            </div>
            <?php }  }  else { ?>
            <div class="monthBubble">
                AVAILABLE ALL YEAR
            </div>
            <?php } ?>
            <div class="clearfloat"></div>
        </div>
        <?php } ?>
        <div class="txtBlack tourTitle">
            <?=$svalue['TourName']?>
        </div>
        <div class="txtBlack places">
            <?=limit_words($svalue['Places'],20)?>
        </div>
        <div class="txtBlack prices">
            <?php 
            if($svalue['price']==0) { 
                echo '<span>Call for pricing</span>'; 
            } else { ?>
                <?php if(isset($svalue['discountPrice'])){ ?>
                    <?php if($svalue['discountPrice'] !== $svalue['price']){ ?>
                        <span class="from-price">From <span class="discount-price"><?=$svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['discountPrice']?><span class="original-price"><?=$svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['price']?></span></span></span> / Person
                    <?php }else { ?>
                        <span>From <?=$svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['discountPrice']?></span> / Person
                    <?php }?>
                <?php
                }else{ ?>
                    <span>From <?=$svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['price']?></span> / Person
                <?php } ?>
            <?php } ?>
        </div>
    </div>
    <div class="backgroundNavyBlue txtWhite rmedium">VIEW ITINERARY & DETAILS <div class="arrowReverseContainer"><span class="sprites arrowReverseSmallIcon"></span></0div></div>
    </a>
</div>
<?php } ?>