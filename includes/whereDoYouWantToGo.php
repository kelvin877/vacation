
<?php
if(!isset($_GET['admin'])){ ?>
    <?php if(count($destinations)>0) {?>
        <section class="extraMargin" id="wheretogo">
            <a id="Destinations" class="anchor"></a>
            <div class="contentWrapper destinations">
                <p class="txtNavyBlue center mainHeaderTextSize rcregular"><span class="sprites whereToGoIcon"></span><span class="rcbold"><?=$language == 'FR' ? 'OÙ' : 'WHERE'?></span> <?=$language == 'FR' ? 'VEUX-TU ALLER?' : 'DO YOU WANT TO GO?'?></p>
                <br />
                <div class="ourDestinations slide-only-mobile">
                    <?php 
                        $counter = 1;
                        foreach($destinations as $dkey=>$dvalue) {
                            $dImageLoc	=	(file_exists(IMAGE_PATH.'destination/thumbnail/'.$dvalue['DestinationID'].'.jpg'))?'thumbnail':'banner';	
                        ?>
                            <a class="destinationBox <?=$dvalue['DestinationFriendlyUrl']?>-Tours" id="<?php echo "box-" . $counter; ?>" href="<?=DESTINATION_URL?><?=$dvalue['DestinationFriendlyUrl']?>">
                            <?php if(!isset($_GET['testLazy']))  { ?>
                            	<img class="lazy" src="<?=IMAGE_URL?>loading1.gif" data-src="<?=IMAGE_URL?>destination/<?=$dImageLoc?>/<?=$dvalue['DestinationID']?>.jpg" data-srcset="<?=IMAGE_URL?>destination/<?=$dImageLoc?>/<?=$dvalue['DestinationID']?>.jpg" alt="<?=$dvalue['DestinationName']?>">
                            <?php } else { ?>
                                <div style="background:url(<?=IMAGE_URL?>destination/<?=$dImageLoc?>/<?=$dvalue['DestinationID']?>.jpg) no-repeat left bottom; background-size:cover;"></div>
                            <?php } ?>
                                <div class="txtNavyBlue"><?=limitText($dvalue['DestinationName'],0,24,NULL,'...')?></div>
                                <div class="btnBackgroundColor txtWhite rmedium"><?=$language == 'FR' ? 'VOIR TOUS LES VOYAGES' : 'VIEW ALL TRIPS'?> &nbsp; &gt;</div>
                            </a>
                        <?php 
                            $counter++; 
                        } ?>
                </div>
                <div class="btn show-all-btn destinations hidden">
                    <span class="hide sprites clickable"></span>
                    <br />
                    <span class="content">
                        <?=$language == 'FR' ? 'AFFICHER TOUTES LES DESTINATIONS' : strtoupper("Show all destinations")?>
                    </span>
                    <br />
                    <span class="show sprites clickable"></span>
                </div>
            </div>
        </section>
    <?php }
    ?>
    <div class="slider-open" id="slider-open"></div>
<?php
}else{
    ?>
    <!-- Always slide -->
    <?php if(count($destinations)>0) {?>
        <section class="extraMargin">
            <a id="Destinations" class="anchor"></a>
            <div class="contentWrapper">
                <p class="txtNavyBlue center mainHeaderTextSize"><span class="sprites whereToGoIcon"></span><span class="rcbold">WHERE</span> DO YOU WANT TO GO?</p>
                <br />
                <div class="ourDestinations">
                    <?php foreach($destinations as $dkey=>$dvalue) {
                        $dImageLoc	=	(file_exists(IMAGE_PATH.'destination/thumbnail/'.$dvalue['DestinationID'].'.jpg'))?'thumbnail':'banner';	
                    ?>
                    <a class="destinationBox <?=$dvalue['DestinationFriendlyUrl']?>-Tours" href="<?=DESTINATION_URL?><?=$dvalue['DestinationFriendlyUrl']?>">
                        <div style="background:url(<?=IMAGE_URL?>destination/<?=$dImageLoc?>/<?=$dvalue['DestinationID']?>.jpg) no-repeat left bottom; background-size:cover;"></div>
                        <div class="txtNavyBlue"><?=limitText($dvalue['DestinationName'],0,24,NULL,'...')?></div>
                        <div class="backgroundNavyBlue txtWhite rmedium"><?=$language == 'FR' ? 'VOIR TOUS LES VOYAGES' : 'VIEW ALL TRIPS'?> &nbsp; &gt;</div>
                    </a>
                    <?php } ?>
                </div>
            </div>
        </section>
    <?php }
}
?>