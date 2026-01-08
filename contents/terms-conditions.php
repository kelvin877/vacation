<div class="bodyWrapper">
	<div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">TERMS & CONDITIONS</div>
        </div>
    </div>
    <section>
        <div class="contentWrapper">
            <?php if (!isset($_GET['admin'])) {
                $active =   false; 
                foreach ($termsConditions as $category => $attributes) { ?>
            <button type="button" class="button txtWhite rmedium mediumtext tccategory<?php if (!$active) echo ' active'; ?>" data-id="<?=$attributes['ID']?>"><?=$category?></button>
                <?php 
                $active =   true;
                } 
                $active =   false;
                foreach ($termsConditions as $category => $attributes) { ?> 
            <div class="terms-and-conditions<?php if (!$active) echo ' active'; ?>" id="TC_<?=$attributes['ID']?>">
                <div>
                    <?=$attributes['Description']?>
                </div>
                <?php foreach ($attributes['TC'] as $value) { ?>
                <div>
                    <h3><?=$value['TCQuestion']?></h3>
                    <?=$value['TCContent']?>
                </div>
                <?php } ?>
            </div>
                <?php 
                $active =   true;
                } 
            } else { ?> 
            <div class="txtNavyBlue">
            <?php
            foreach($termsandconditions as $tvalue){
                ?>
                <div>
                    <h3><?php echo $tvalue['TCQuestion']; ?></h3>
                    <p class="contentTxtSize"><?php echo $tvalue['TCContent']; ?></p>
                </div>
                <?php
            }
            ?>
            </div>
            <?php } ?>
        </div>
    </section>
</div>