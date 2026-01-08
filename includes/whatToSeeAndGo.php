
<?php
if(!isset($_GET['admin'])){ ?>
    <?php if(count($keywordTags)>0) {?>
        <section class="notmargin backgroundBabyBlue addPadding" id="whattosee">
            <a id="TourStyles" class="anchor"></a>
            <div class="contentWrapper tourstyles">
                <p class="txtNavyBlue center mainHeaderTextSize rcregular"><? /* <span class="sprites whatToSeeIcon"></span>*/ ?><span class="rcbold"><?=$language == 'FR' ? 'QUE' : 'WHAT'?></span> <?=$language == 'FR' ? 'VOIR ET FAIRE ?' : 'TO SEE AND DO?'?></p>
                <br />
                <div class="ourDestinations slide-only-mobile">
                    <?php 
                    $counter = 1;
                    foreach($keywordTags as $skey=>$svalue) { ?>
                    <?php if(!empty($svalue['KeywordID']) && $svalue['KeywordID'] != 37){?>
                        <a class="destinationBox" id="<?php echo "box-" . $counter; ?>" href="<?=LINK_SEARCH?>?<?php if($pageName == "destination") echo "destination"; else if($pageName == "region") echo "region"; else if($pageName == "province") echo "province"; else if($pageName == "place") echo "place"; ?>=<?php if($pageName == "destination") echo $destinationName; else if($pageName == "region") echo $regionName; else if($pageName == "province") echo $provinceName; else if($pageName == "place") echo $placeName; ?>&waysToTravel=<?=$svalue['KeywordName']?>" title="<?=$svalue['KeywordName']?>">
                            <?php if(!isset($_GET['testLazy']))  { ?>
                                <img class="lazy" src="<?=IMAGE_URL?>loading1.gif" data-src="<?=KEYWORD_IMAGE_URL.$regionID.'/'.'banner/'.$svalue['KeywordID']?>.jpg?v=1" data-srcset="<?=KEYWORD_IMAGE_URL.$regionID.'/'.'banner/'.$svalue['KeywordID']?>.jpg?v=1" alt="<?=$svalue['KeywordName']?>">
                            <?php } else { ?>
                            <div style="background:url(<?=KEYWORD_IMAGE_URL.$regionID.'/'.'banner/'.$svalue['KeywordID']?>.jpg) no-repeat center bottom; background-size:cover;"></div>
                            <?php } ?>
                            <div class="txtNavyBlue"><?=$svalue['KeywordName']?></div>
                            <? /* <div class="btnBackgroundColor txtWhite rmedium"><?=$language == 'FR' ? 'VOIR TOUS LES VOYAGES' : 'VIEW ALL TRIPS'?> <span class="sprites viewAllDirection"></span></div> */ ?>
                        </a>
                    <?php $counter++; } ?>
                    <?php } ?>
                </div>
                <div class="btn show-all-btn tourstyles hidden">
                    <span class="hide sprites clickable"></span>
                    <br />
                    <span class="content">
                        <?=$language == 'FR' ? 'MONTRER TOUS LES STYLES DE VISITE' : strtoupper("Show all tour styles")?>
                    </span>
                    <br />
                    <span class="show sprites clickable"></span>
                </div>
            </div>
        </section>
<?php } ?>
    <div class="slider-open" id="slider-open"></div>
    <?php
    }else{ 
        // MOBILE VERSION - ALAWAYS SLIDE
        if(count($keywordTags)>0) {?>
        <section class="extraMargin addPadding  ">
            <a id="TourStyles" class="anchor"></a>
            <div class="contentWrapper">
                <p class="txtNavyBlue center mainHeaderTextSize"><span class="sprites whatToSeeIcon"></span><span class="rbold">WHAT</span> TO SEE AND DO?</p>
                <br />
                <div class="ourDestinations">
                    <?php foreach($keywordTags as $skey=>$svalue) { ?>
                    <a class="destinationBox" href="<?=LINK_SEARCH?>?<?php if($pageName == "destination") echo "destination"; else if($pageName == "region") echo "region"; ?>=<?php if($pageName == "destination") echo $destinationName; else if($pageName == "region") echo $regionName; ?>&waysToTravel=<?=$svalue['KeywordName']?>" title="<?=$svalue['KeywordName']?>">
                        <div style="background:url(<?=KEYWORD_IMAGE_URL.$regionID.'/'.'banner/'.$svalue['KeywordID']?>.jpg) no-repeat center bottom; background-size:cover;"></div>
                        <div class="txtNavyBlue"><?=$svalue['KeywordName']?></div>
                        <div class="backgroundNavyBlue txtWhite rmedium"><?=$language == 'FR' ? 'VOIR TOUS LES VOYAGES' : 'VIEW ALL TRIPS'?> <span class="sprites viewAllDirection"></span></div>
                    </a>
                    <?php } ?>
                </div>
            </div>
        </section>
    <?php } ?>
<?php } ?>