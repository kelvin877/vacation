<div class=" zr-trending-place">
    <div class="zr-place-img">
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
     <img class="backimg lazy" alt="<?php echo $svalue['TourBannerImgAlt']; ?>" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo $imageBackgroundwu; ?>" />

        <div class="zr-place-day-code">
            <p class="zr-place-days"> <?php echo stripslashes($svalue['Duration']); ?> <span>Days</span> </p>
            <p class="zr-place-code"> <?php echo $skey; ?> <span><?php echo $language == 'FR' ? 'Code de visite' : 'Tour Code:'?></span> </p>
        </div>
        <?php if(!empty($svalue['TourTypeName'])) { ?>
        <div class="place-badge">
            <?php if($svalue['TourTypeName'] == "Classic"){ ?>
                <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" alt="Classic badge" data-src="<?php echo renderThemeImage("Badge-Classic.svg"); ?>" data-bs-toggle="modal" data-bs-image-url="<?php echo $imageBackgroundwu; ?>" data-bs-target="#badgemodalClassic">
            <?php } else if($svalue['TourTypeName'] == "Distinction"){  ?>
                <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" alt="Distinction badge" data-src="<?php echo renderThemeImage("Badge-Distinction.svg"); ?>" data-bs-toggle="modal" data-bs-image-url="<?php echo $imageBackgroundwu; ?>" data-bs-toggle="modal" data-bs-target="#badgemodalDistinction">
            <?php } else if($svalue['TourTypeName'] == "Independent"){  ?>
                <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" alt="Independent badge" data-src="<?php echo renderThemeImage("Badge-Independent.svg"); ?>" data-bs-toggle="modal" data-bs-image-url="<?php echo $imageBackgroundwu; ?>" data-bs-toggle="modal" data-bs-target="#badgemodalIndependent">
            <?php } else if($svalue['TourTypeName'] == "Custom Groups"){  ?>
                <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" alt="Custom Groups" data-src="<?php echo renderThemeImage("Badge-Custom.svg"); ?>" data-bs-toggle="modal" data-bs-image-url="<?php echo $imageBackgroundwu; ?>" data-bs-toggle="modal" data-bs-target="#badgemodalCustom">
            <?php } else{} ?>

            <div class="badge-tooltip">
                <span>Click icon to view more..</span>
            </div>
        </div>
        <?php } ?>
        <?php if(!empty($skey)){?>
            <?php if ($svalue['TourTypeName'] == 'Classic' || $svalue['TourTypeName'] == 'Distinction') { ?>
        <div class="tour-tags">
            <span>Escorted Tour</span>
        </div>
        <?php } ?>
        <?php } ?>
    </div>
    <div class="zr-place-detail ">
         <div class="zr-place-detail-content zr-place-detail-height">
            <div class="zr-place-content-col">
        <h3 class="zr-tour-heading"><a href="<?php echo TOUR_URL.$svalue['TourFriendlyUrl']; ?>"> <?php echo stripslashes($svalue['TourName']); ?></a></h3>
        <?php if(!empty($svalue['Months'])) { ?>
        <div class=" zr-place-weather-cols">
            <span class="mb-1">availability</span>
            <div class="zr-place-weather">
        <?php $months	=	explode(',',$svalue['Months']);
			if(count($months)<12) {
                ?>
                <span class="zr-weather-month">
                <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo renderThemeImage("calendar.svg"); ?>">
                <?php
                $lastValue = end($months); // Get the last value of the array
                foreach($months as $mvalue) {  
                    echo $mvalue;
                    if ($mvalue !== $lastValue) {
                        echo ", "; // Add a comma only if it's not the last value
                    }
                }
            ?>
            </span>
        <?php
        }  else { ?>
                <?php echo $language == 'FR' ? "DISPONIBLE TOUTE L'ANNÉE" : ' ALL YEAR'?>
            <?php } ?>
            </div>
        </div>
        <?php }
        
        else{?>
<div class=" zr-place-weather-cols">
            <span class="mb-1">availability</span>
            <div class="zr-place-weather">
            <?php echo $language == 'FR' ? "DISPONIBLE TOUTE L'ANNÉE" : ' ALL YEAR'?>
            </div>
</div>
    <?php } ?>
    <div class="zr-place-visit">
    <?php if(!empty($svalue['Places'])) { ?>

            <span><?php echo $language == 'FR' ? 'Lieux visités' : 'Places Visited'?></span> <p class="zr-place-detail-para"><?php echo htmlspecialchars($svalue["Places"], ENT_QUOTES, "UTF-8"); ?></p>
  
  
    <?php if(isset($svalue['BestSeller']) && $svalue['BestSeller']=='Y') { ?>
    <span class="zr-bestseller bestseller__Tourbox">BestSeller</span>
	<?php } ?>
   
    <?php } ?>
    </div>
    </div>
    <div class="zr-place-content-calls">
    <?php 
        if($svalue['price']==0) {
    ?>
  
    <a href="<?php echo $sectiondata['footer']['foot_box_tollfree_link']; ?>" class="zr-place-call">
                        <span class=" d-flex align-items-center gap-1 justify-content-center">
                            <img class="phone-icon  " src="<?php echo renderThemeImage("phone.svg"); ?>">
                            Call for pricing
                        </span>
    </a>
    <?php  } else { ?>        
    <a href="<?php echo TOUR_URL.$svalue['TourFriendlyUrl']; ?>" class="zr-place-price">
        <span class=" d-flex align-items-center gap-1 justify-content-center">
    <?php if(isset($svalue['discountPrice'])){ ?>
    <?php if($svalue['discountPrice'] !== $svalue['price']){ 
            if ($language == 'FR') {
            ?>
        À partir de <span class="discount-price"><?php echo $svalue['price'] . $svalue['currencySymbol'] . ' ' . $svalue['currencyCode']?></span> <?php echo $svalue['discountPrice'] . $svalue['currencySymbol'] . ' ' . $svalue['currencyCode']?><span>/ Personne</span>
            <?php
            }
            else { ?>
        From <span class="discount-price"> <?php echo $svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['price']?>  </span> <?php echo $svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['discountPrice']?>
        
        <span>/ Person</span>
    <?php } 
        } else {
            if ($language == 'FR') {
            ?>
        À partir de <?php echo $svalue['discountPrice'] . $svalue['currencySymbol'] . ' ' . $svalue['currencyCode']?> <span>/ Personne</span>
            <?php
            }
            else { ?>
        From <?php echo $svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['discountPrice']?> <span>/ Person</span>
    <?php }
    }?>
    <?php
    }else{
    if ($language == 'FR') {
    ?>
    À partir de <?php echo $svalue['price'] . $svalue['currencySymbol'] . ' ' . $svalue['currencyCode']?> <span>/ Personne</span>
    <?php
    }
    else { ?>
    From <?php echo $svalue['currencyCode'].' '.$svalue['currencySymbol'].$svalue['price']?> <span>/ Person</span>
    <?php }
    } ?>

</span>
</a>




    <?php  }  ?>
    <a href="<?php echo TOUR_URL.$svalue['TourFriendlyUrl']; ?>" class="d-flex align-items-center justify-content-center gap-2 zr-more-detail">Itinerary & Details <i
            class="fa-solid fa-arrow-right-long"></i></a>
    </div>

  
</div>
</div>
</div>