<div class="bodyWrapper custom-groups-p">
	<div class="homepageBanner center"  style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">CUSTOM GROUPS</div>
        </div>
    </div>
    <section class="custom-groups-p">
		<div class="contentWrapper">
            <div class="larger rcregular txtNavyBlue center"><span class="rcbold">WHY</span> TAKE A <span class="rcbold">CUSTOM GROUP TOUR?</span></div>
        </div>
        <div class="contentWrapper addPadding">
            <div>
                <div class="tourType row">
                    <?php
                        include(INC_PATH.'customGroupDetails.php');
                        $tourlogo = [
                            ['<span class="sprites logo whatiscustom"></span>', '<p class="title rbold">WHAT IS A CUSTOM GROUP?</p>'],
                            ['<span class="sprites logo wherecanwetravel"></span>', '<p class="title rbold">WHERE CAN WE TRAVEL?</p>'],
                            ['<span class="sprites logo whatisincluded"></span>', '<p class="title rbold">WHAT IS INCLUDED?</p>']
                        ];
                        
                        $counter = 0;

                        foreach($customReasons as $key => $value){
                            ?>
                            <div class="col card center">
                                <!-- image here -->
                                <?php echo $tourlogo[$counter][0]; ?>
                                <?php echo $tourlogo[$counter][1]; ?> 
                                <div class="list left">
                                <?php 
                                    if ($key == "WHAT IS A CUSTOM GROUP?") {
                                        echo "<p class='center contentTxtSize contentTxtInfoColor'>Any group of 8 or more people looking to travel together!<br /><br />These customized tour packages are perfect for:</p><br /><br />";
                                    }
                                    else if ($key == "WHERE CAN WE TRAVEL?") {
                                        echo "<p class='center contentTxtSize contentTxtInfoColor'>We can put together a customized itinerary for nearly anywhere in Canada/Alaska or Down Under/South Pacific<br /><br />Here are some examples:</p><br />";
                                    }
                                    else if ($key == "WHAT IS INCLUDED?") {
                                        echo "<p class='center contentTxtSize contentTxtInfoColor'>You get to pick and choose what is included as we build your custom group tour.<br /><br />Here are some common inclusions:</p><br />";
                                    }
                                ?>
                                
                                <?php
                                for($idx = 0; $idx < count($value); $idx++){
                                    ?>
                                    <div class="contentTxtSize contentTxtInfoColor">
                                        <span class="sprites bullet-checked left"></span>
                                        <?php echo $value[$idx]; ?>
                                    </div>
                                    <?php
                                }
                                ?>
                                </div>
                            </div>
                            <?php
                            $counter++;
                        }
                    ?>
                </div>
                
            </div>
			<br />
            <div class="center">
				<a href="<?=LINK_SEARCH.'?tripStyle=Custom+Groups'?>" class="buttonArrow button standardButton btnBackgroundColor txtWhite">VIEW ALL SAMPLE ITINERARIES</a>
			</div>
			<p>&nbsp;</p>
			<div class="center">
				<a href="#customquote-popup" rel="modal:open" class="buttonArrow button standardButton btnBackgroundColor txtWhite"><span class="sprites customQuoteSmallIcon"></span>REQUEST A CUSTOM GROUP QUOTE</a>
			</div>
			
			
			
        </div>
		<div class="content row">
			<div class="contentWrapper">
				<div class="details-wrapper cDetails">
					<p class="center note txtNavyBlue">Custom groups offer the chance to get creative and build your perfect group vacation!<br />Here are some sample travel themes to help get your creative juices flowing:</p>
				<?php
					$details = array(
						"Food and Wine Tour",
						"Craft Brewery Tour",
						"Wildlife Viewing tour",
						"Flower and Garden Tour",
						"Hiking Tour",
						"Skiing Tour",
					); ?>

						<div class="row fullwidth">	
							<? foreach($details as $dvalue) { ?>
								<div class="floatleft halfwidth">
									<div class="mcolor title"><span class='sprites <?=strtolower(str_replace(' ','',$dvalue))?>'></span><span><?php echo $dvalue; ?></span></div>
							</div>
							<?php } ?>
						</div>
				</div>
			</div>
		</div>
    </section>
</div>
