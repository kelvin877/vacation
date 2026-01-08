<div class="bodyWrapper">
<?php if(!$notFound) { ?>
	<div class="shortBanner" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
    	<h1 class="rbold txtWhite center">TRIP RESERVATIONS</h1>
    </div>
    <?php
    if(isset($_GET['admintest'])){
        ?>
        <span class="test-reservation"></span>
        <?php
    }
    ?>
    <div class="contentWrapper">
    	<h2 class="rcmedium txtNavyBlue larger"><span class="sprites tripReservationIcon"></span>TRIP RESERVATIONS</h2>
        <br />
        <div class="booking">
            <div class="floatleft third2width">
            	<div class="bookingBox">
            		<?php include(INC_PATH.'trip-booking.php'); ?>
            	</div>
            </div>
            <div class="floatleft thirdwidth">
                <div class="tourInformation">
                    <div class="headerTitle txtWhite rbold"><span class="sprites contactUsIcon"></span>TRIP INFORMATION</div>
                  	<div class="mainTripContent">
                   		<div class="tourInfoSection">
                    		<div class="title">TOUR SELECTED</div>
                            <div class="description"><?=$tourData['TourName']?></div>
                        </div>
                        <div class="tourInfoSection">
                    		<div class="title">DATES</div>
                            <div class="description">
                            Start: <?=$tourData['StartDate']?><br />
                            End: <?=$tourData['EndDate']?>
                            </div>
                        </div>
                        <?php if(!empty($tourData['StartLoc'])) { ?>
						<div class="tourInfoSection">
                    		<div class="title">START LOCATION</div>
                            <div class="description"><?=$tourData['StartLoc']?></div>
                        </div>
                        <?php } ?>
                        <?php if(!empty($tourData['EndLoc'])) { ?>
                        <div class="tourInfoSection">
                    		<div class="title">END LOCATION</div>
                            <div class="description"><?=$tourData['EndLoc']?></div>
                        </div>
                        <?php } ?>
                        <div class="tourInfoSection">
                    		<div class="title">TOUR CODE</div>
                            <div class="description tourInfoSection__tourcode"><?=$tourData['TourID']?></div>
                        </div>
                        <div class="tourInfoSection">
                    		<div class="title">PRICE</div>
                            <div class="description"><?=$tourData['CurrencyCode']?> <?=$tourData['CurrencySymbol']?><?=number_format($tourData['LandCost'])?> / Person</div>
                        </div>
                        <div class="tourInfoSection">
                    		<hr class="backgroundDarkGray" />
                        </div>
                        <div class="tourInfoSection">
                    		<div class="largeTitle txtNavyBlue rmedium">WHY ANDERSON ?</div>
                            <div class="subdescription">
								<span class="sprites first"></span>Over <?php echo YEARS; ?> years offering custom trips and small group tours<br />
                                <span class="sprites second"></span>Get the most out of your trip with our seasoned tour guides.<br />
                                <span class="sprites third"></span>Experience exclusive and unique tours no one else offers.<br />
                            </div>
                        </div>
                    </div>
                  	<div class="sprites airplaneIcon"></div>  
                </div>
            </div>
            <div class="clearfloat"></div>
       </div>
	</div>
    
    
    
<?php } else { ?>
    <div class="contentWrapper">
    	nothing found
    </div>
<?php } ?>
</div>