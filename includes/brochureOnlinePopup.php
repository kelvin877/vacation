<?php
$countries = $object->getCountries();
?>
<!-- Popup -->
<div id="brochures-popup" class="modal">
    <div class="title">
        <h1>VIEW ONLINE BROCHURE</h1>
    </div>
    <div class="content">
        <!-- <span class="sprites prev"></span> -->
        <fieldset class="request-wrapper">
            <div class="input-packages">
                <input type="hidden" name="hash" value>
                <?php if (!empty($_GET['gclid'])) { ?> 
                <input type="hidden" name="gclid" value="<?=$_GET['gclid']?>">
                <?php } ?>
                <div class="row">
                    <div class="col">Name: </div>
                    <div class="col"><input type="text" name="name" /></div>
                </div>
                <div class="row">
                    <div class="col">E-mail Address: </div>
                    <div class="col"><input type="text" name="email" /></div>
                </div>
                <div class="row">
                    <div class="col">Country:</div>
                    <div class="col">
                        <span class="country-select-wrapper">
                            <select name="country">
                                <option value>--- Select a country ---</option>
                                <?php foreach ($countries as $cvalue) { ?>
                                <option value="<?=$cvalue['CountryName1']?>"><?=$cvalue['CountryName1']?></option>
                                <?php } ?>
                            </select>
                            <span class="country-pointer"></span>
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col"><div style="width: 300px; height: 20px;"></div></div>
                    <div class="col txtLeft">
                        <input type="checkbox" name="travelagent" id="areYouTravelagentBrochure" />
                        <label for="areYouTravelagentBrochure">I'm a Travel Agent</label>
                    </div>
                </div>
                <div class="row">
                    <div class="col"><div style="width: 300px; height: 20px;"></div></div>
                    <div class="col txtLeft">
                        <input type="checkbox" name="newsletterSubscribe" id="newsletterSubscribeBrochure">
                        <label for="newsletterSubscribeBrochure">Sign up for our newsletter?</label>
                    </div>
                </div>
                <div style="display: none;" id="onlineBrochureConsentRow" class="row">
                    <div class="col">
                        <div style="width: 300px; height: 20px;"></div>
                    </div>
                    <div class="col txtLeft">
                        <input type="checkbox" name="consent" id="onlineBrochureConsent">
                        <label for="onlineBrochureConsent">I consent to receiving e-newsletters from Anderson Vacations</label>
                    </div>
                </div>
                <div class="row">
                    <div class="col"><div style="width: 300px; height: 20px;"></div></div>
                    <div class="col txtLeft">
                        <input type="checkbox" name="agree" value="agree" id="agreement"/>
                        <label for="agreement">I agree to <a href="<?php echo LINK_DISCLAIMER ?>" target="_blank">the disclaimer</a></label>
                    </div>
                </div>
            </div>
            <div class='submitted'>
                <!-- Submit button -->
                <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium">
                    <input type="button" class="nextbtn" value="SUBMIT" />
                </a>
            </div>
        </fieldset>
        <fieldset class="hidden brochure-wrapper">
            <h1 class="av_brochure_request_confirmation">CHOOSE BROCHURE</h1>
            <!-- Brochure here -->
            <div class="row brochure">
                <?php
                    $brochure = array(
                        array("Canada & Alaska <br />Destination Planner", "2020-2021", "canada.jpg", "https://view.joomag.com/canada-usa-destination-planner-canada-usa-destination-planner-20-21/0226635001571266844"),
                        array("Downunder <br />Destination Planner", "2019-2021", "australia.jpg", "https://view.joomag.com/australia-new-zealand-and-the-south-pacific-islands-2019-2021-destination-planner-2019-2020/0194849001560188074"),
                        array("Grand Pacific Tours", "2020-2021", "newzealandand.jpg", "https://view.joomag.com/grand-pacific-tours-travel-brochure-grand-pacific-tours-2020-2021/0971300001590427821?short"),
                        array("AAT Kings", "2020-2021", "aus_new.jpg", "https://view.joomag.com/aat-kings-escorted-2019-2020/M0599946001541627528")
                    );

                    foreach($brochure as $bvalue){
                        ?>
                        <div class="col">
                            <div class="desc">
                                <p><?php echo $bvalue[0]; ?></p>
                                <p><?php echo $bvalue[1]; ?></p>
                            </div>
                            <div class="brochure-img">
                                <img src="<?php echo "./images/brochure/".$bvalue[2]; ?>?v=1" alt="brochure" />
                                <a href="<? echo $bvalue[3];?>" target="_blank" id="brochures" class="<?php echo $bvalue[0]; ?>"><div><span class="sprites view"></span>VIEW</div></a>
                            </div>
                        </div>
                        <?php
                    }
                ?>
            </div>
        </fieldset>
        <!-- <span class="sprites next"></span> -->
    </div>
</div>
<script>
	
	$('div#brochures-popup input[name="travelagent"]').on('click', function(){
		if($(this).is(':checked')) {
			$('h1.av_brochure_request_confirmation').addClass('av_brochure_request_ta_confirmation');
		} else {
			$('h1.av_brochure_request_confirmation').removeClass('av_brochure_request_ta_confirmation');
		}
	});
	
    $('div#brochures-popup input[name="newsletterSubscribe"]').on('click', function(){
        if ($(this).is(':checked')) {
            $('#onlineBrochureConsentRow').show();
        }
        else {
            $('#onlineBrochureConsentRow').hide();
            $('input[name="consent"]').prop('checked', false);
        }
    });
</script>
