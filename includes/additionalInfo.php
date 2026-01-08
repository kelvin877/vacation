<?php if(count($additionalInfo) > 0){ ?>

<section class="notmargin addPadding additionalInfo backgroundBabyBlue">
    <a id="AdditionalInfo" class="anchor"></a>
    <div class="contentWrapper padding20">
        <p class="txtNavyBlue mainHeaderTextSize allcaps rcregular"><span class="sprites additionalInfoIcon"></span><span class="rcbold"><?=$language == 'FR' ? 'INFORMATION ADDITIONNELLE' : 'ADDITIONAL INFO'?> </span></p>
        <!-- Contents -->
        <?php
        $idx = 1;
        foreach($additionalInfo as $akey => $avalue){
            ?>
            <div class="additionalBlockWrapper txtNavyBlue contentTxtSize">
                <div class="subMainHeader"><span class="numIcon"><?=$idx?></span><?=$avalue['title']?></div>
                <br />
                <p><?=$avalue['content']?></p>
            </div>
            <?php
            $idx++;
        }
        ?>
    </div>
</section>

<?php } ?>

