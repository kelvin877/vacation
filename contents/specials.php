
<div class="bodyWrapper">
	<div class="homepageBanner center"  style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">SPECIALS</div>
        </div>
    </div>
    <section>
        <div class="contentWrapper">
            <?php
            if(isset($specialsList) && count($specialsList) > 0){
                ?>
                <div class="special-wrapper">
                        <span class="title block larger txtNavyBlue rcregular"><strong>SPECIALS</span>
                        <div class="package-wrapper">
                            <?php
                            foreach($specialsList as $svalue){
                                ?>
                                    <div class="each-package">
                                        <span class="img" style="background: <?php echo "url(../images/special/banner/".$svalue['SpecialsID'].'.jpg)'; ?> no-repeat center; background-size: cover;"></span>
                                        <!-- <span class="img" style="background-image: <?php echo 'url(../images/special/banner/4.jpg)'; ?>" ></span> -->
                                        <span class="backgroundNavyBlue blueTop specials__type__desc">
                                            <?php echo $svalue['SpecialsTypeName']; ?>
                                        </span>
                                        <span class="description block txtNavyBlue"><strong><?php echo strtoupper($svalue['SpecialsDescription']); ?></strong></span>
                                        <span class="subtitle contentTxtSize txtNavyBlue">
                                            <!-- <?=strlen($svalue['SpecialsSubTitle']) > 200 ? substr($svalue['SpecialsSubTitle'], 0, 200) . "..." : $svalue['SpecialsSubTitle']?> -->
                                            <?=$svalue['SpecialsSubTitle']?>
                                        </span>
                                        <?php if(!empty($svalue['SpecialsOUrl'])) { ?>
                                        <span class="special-url txtNavyBlue">
                                            <a href="<?=$svalue['SpecialsOUrl']; ?>" class="button btnBackgroundColor buttonArrow txtWhite specials__details__btn"><?=$svalue['SpecialsOUrlName']; ?></a>
                                        </span>
                                        <?php } else { ?>
                                        <span class="special-url txtNavyBlue">
                                            Call to Enquire
                                        </span>
                                        <? }?>
                                        <span class="tc contentTxtSize contentTxtInfoColor">
                                            <a class="bold button btnBackgroundColor buttonArrow txtWhite specials__details__btn" target="_self" title="<?php echo ucwords(strtolower($svalue['SpecialsTypeName'])); ?> Terms and Conditions" href="#<?=StrToUrl($svalue['SpecialsTypeName']).$svalue['SpecialsID']?>-popup" rel="modal:open">Terms and conditions</a>
                                        </span>
                                    </div>
                                <?php
                                }
                            ?>
                        </div>
                </div>
                <?php
            } else { ?>
            There are currently no active specials. However, you can sign up for our newsletter by clicking the button below to be informed of the latest specials and deals as soon as they are available!
            <?php }
            ?>
        </div>
    </section>
</div>



<?php foreach($specialsList as $svalue){ ?>
<!-- Popup -->
<div id="<?=StrToUrl($svalue['SpecialsTypeName']).$svalue['SpecialsID']?>-popup" class="modal <?=StrToUrl($svalue['SpecialsTypeName'])?>-popup">
	<div class="extraPadding">
    	<br />
        <h2><?php echo ucwords(strtolower($svalue['SpecialsTypeName'])); ?> Terms and Conditions</h2>
        <br />
        <div class="tc__content"><?php echo $svalue['SpecialsTC']; ?></div>
    </div>
</div>
<?php } ?>
