<!-- 
    Created by Mijeong 21/11/2019 
-->
<div class="contentWrapper resourceWrapper imageGallery">
    <span class="larger txtNavyBlue titlePadding rcbold">IMAGE GALLERY</span>
    <p class="contentTxtSize txtNavyBlue">
        Anderson Vacations Corporate pictures are available for download.
    </p>
    <div class="region-menu">
        <?php
        $idx=0;
        foreach($galleryImage as $gkey=>$gvalue){ ?>
            <?php if($idx !== 0) echo "&nbsp | &nbsp"; ?><span class="menu-item" id=<?=str_replace(' ', '', ucwords(str_replace('-', ' ', $gkey)))?> ><?=strtoupper($gkey)?></span>
        <?php $idx++; }?>
    </div>
</div>
<div class="contentWrapper resourceWrapper imageGallery galleryWrapper">
    <?php
    foreach($galleryImage as $gkey=>$gvalue){ //get region?>
        <div class="image-region-wrapper <?=str_replace(' ', '', ucwords(str_replace('-', ' ', $gkey)))?>" >
            <span class="larger txtNavyBlue titlePadding thicker"><?=strtoupper($gkey)?></span>
            <div class="image-box-wrapper">
                <?php 
                $dest   =   $gvalue;
                foreach($dest as $dkey => $dvalue){ //get destination ?>
                    <!-- Destination Title -->
                    <?php if($dkey !== 'region'){ ?>
                        <div class="txtNavyBlue thicker bigger countryName"><?=$dkey?></div>
                    <?php } ?>
                    <div class="image-box__wrapper lightgallery">
                    <?php 
                    $imageBox = $dvalue;
                    foreach($imageBox as $ikey => $ivalue){ //get each image ?>
                        <?php
                        $original_dir = "";

                        if(isset($ivalue['PlaceID']) && !empty($ivalue['PlaceID']))             $original_dir   =   "images/gallery/places/".$ivalue['PlaceID'];
                        if(isset($ivalue['DestinationID']) && !empty($ivalue['DestinationID'])) $original_dir   =   "images/gallery/destination/".$ivalue['DestinationID'];
                        if(isset($ivalue['RegionID']) && !empty($ivalue['RegionID']))           $original_dir   =   "images/gallery/places/".$ivalue['RegionID'];
                        if(isset($ivalue['TourID']) && !empty($ivalue['TourID']))               $original_dir   =   "images/gallery/tours/".$ivalue['TourID'];

                        ?>
                        <div class="left image-box imageLink" style="background-image: url(<?php echo $original_dir."/thumbnail/".$ivalue['Link']; ?>?v=2);" 
                            data-src="<?php  echo $original_dir."/large/".$ivalue['Link']; ?>?v=2" 
                            data-exthumbimage="<?php  echo $original_dir."/thumbnail/".$ivalue['Link']; ?>?v=2" 
                            data-id="<?=$ivalue['ImageID']?>"> 
                        </div>
                    <?php } ?>
                    </div>
                <?php }?>
            </div>
        </div>
    <?php } ?>
</div>

<script>
    //Light gallery - image
    $('.lightgallery').lightGallery({
		thumbnail: true,
        exThumbImage: 'data-exthumbimage',
		counter: false
    });

    //Gallery region select menu
    $(document).ready(function(){
        $('.imageGallery .region-menu').children().first().css('font-weight', 'bold');
        $('.imageGallery .region-menu').children().first().css('color', 'rgb(107, 133, 194)');
    });

    $('.imageGallery .menu-item').on('click', function(){
        var getId = $(this).attr('id');

        $('.image-region-wrapper').each(function(){ // change gallery images based on region
            if($(this).hasClass(getId)){
                $(this).css('display', 'initial');
            }else{
                $(this).css('display', 'none');
            }
        });

        $('.imageGallery .menu-item').each(function(){ // change menu css
            if($(this).attr('id') == getId){
                $(this).css('font-weight', 'bold');
                $(this).css('color', 'rgb(107, 133, 194)');
            }else{
                $(this).css('font-weight', 'normal');
                $(this).css('color', 'rgba(2,55,95,1);');
            }
        });

    });
</script>