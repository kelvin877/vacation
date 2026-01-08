<?php
$countries = $object->getCountries();
?>
<div class="footerGetDeals backgroundLightBlue">
    <div class="contentWrapper">
        <div class="larger rcbold txtNavyBlue">
        	<div class="table">
            	<div class="cell">
        			<span class="sprites subscribeIcon"></span>
                </div>
                <div class="cell">
        			<?=$language == 'FR' ? 'INSCRIVEZ-VOUS À NOS ACTUALITÉS' : 'SUBSCRIBE TO OUR NEWS'?><span class="smallmediumtext rregular block"><?=$language == 'FR' ? 'Inscrivez-vous pour obtenir des offres et des informations sur les nouveaux circuits et destinations.' : 'Sign up to get deals and info on new tours and destinations.'?></span>
                </div>
            </div>
        </div>
        <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium mediumtext" href="#newsletter-popup" rel="modal:open"><?=$language == 'FR' ? "S'INSCRIRE" : 'SIGN UP'?></a>
    </div>
</div>

<!-- Popup -->
<div id="newsletter-popup" class="modal">
    <form id="newsletterform" action="" method="post">
        <input type="hidden" name="form[hash]" value>
        <fieldset class="wrapper newsletter">
            <div class="title rbold">Dreaming about or researching your next trip?</div>
                <div class="content">
					<h3>Get inspiration, ideas, and promotions for your next trip in your inbox.</h3>
                    <!-- <div class="row">
                        <div class="col">Are you a travel agent?: </div>
                        <div class="col travel-agent">
                            <div class="row">
                                <div class="col">
                                    <input type="radio" name="travelagent" value="yes" id="travelagent-newsletter"/><label for="travelagent" > Yes</label>
                                </div>
                                <div class="col">
                                    <input type="radio" name="travelagent" value="no" id="travelagent-newsletter" checked/><label for="travelagent"> No</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    -->
                    <?php if (!empty($_GET['gclid'])) { ?> 
                    <input type="hidden" name="gclid" value="<?=$_GET['gclid']?>">
                    <?php } ?>
                    <? /* <div class="row">
                        <div class="col">Title: </div><div class="col">
                            <div class="selected">
                            <select name="form[title]">
                                <option value="mr">MR</option>
                                <option value="dr">DR</option>
                                <option value="miss">MISS</option>
                                <option value="mrs">MRS</option>
                                <option value="ms">MS</option>
                            </select>
                            </div>
                        </div>
                    </div> */ ?>
                    <div class="row">
                        <div class="col">Name: </div><div class="col"><input type="text" name="form[name]" /> </div>
                    </div>
                    <!-- <div class="row">
                        <div class="col">Last Name: </div><div class="col"><input type="text" name="form[lname]" /> </div>
                    </div> -->
                    <div class="row">
                        <div class="col">Email Address: </div><div class="col"><input type="text" name="form[email]" /> </div>
                    </div>
                    <? /* <div class="row">
                        <div class="col">Country:</div>
                        <div class="col">
                            <span class="country-select-wrapper">
                                <select name="form[country]">
                                    <option value>--- Select a country ---</option>
                                    <?php foreach ($countries as $cvalue) { ?>
                                    <option value="<?=$cvalue['CountryName1']?>"><?=$cvalue['CountryName1']?></option>
                                    <?php } ?>
                                </select>
                                <span class="country-pointer"></span>
                            </span>
                        </div>
                    </div> */ ?>
                    <div class="row">
                        <div class="col"><div style="width: 300px; height: 20px;"></div></div>
                        <div class="col txtLeft">
                            <input type="checkbox" name="form[travelagent]" id="areYouTravelagentNewsletter" />
                            <label for="areYouTravelagentNewsletter">I'm a Travel Agent</label>
                        </div>
                    </div>
                    <div class="travelagent hidden">
                        <div class="row">
                            <div class="col"></div>
                            <div class="col">
                                <div class="right">
                                    <input type="checkbox" name="form[noconsortia]" id="noconsortia" />
                                    <label for="noconsortia">No Consortia</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">Consortia: </div><div class="col"><input type="text" name="form[consortia]" /> </div>
                        </div>
                        <div class="row">
                            <div class="col">Company: </div><div class="col"><input type="text" name="form[company]" /> </div>
                        </div>
                        <div class="row">
                            <div class="col">IATA# (agents only): </div><div class="col"><input type="text" name="form[IATA]" /> </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div style="width: 300px; height: 20px;"></div>
                        </div>
                        <div class="col txtLeft">
                            <input type="checkbox" name="form[consent]" id="newsletterSignupConsent" checked>
                            <label for="newsletterSignupConsent">I consent to receiving e-newsletters from Anderson Vacations</label>
                        </div>
                    </div>
                    <!-- Submit -->
                    <div class="row">
                        <div class="col"></div>
                        <div class="col">
                            <!-- Submit button -->
                            <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium">
                                <input type="button" class="submit-button" value="SIGN UP" />
                            </a>
                        </div>
                    </div>
                </div>
        </fieldset>

        <fieldset class="newsletter" id="newslettersent">
            <div class="title rbold">Dreaming about or researching your next trip?</div>
            <div class="content">
                <span class="sprites newslettersubscribe"></span>
                <h1 class="rregular av_newsletter_confirmation">Confirm your subscription</h1>
                <p>You'll be sent the next issue of our newsletter shortly</p>
            </div>
        </fieldset>
    </form>
</div>
<script type="text/javascript">
	
	$('form#newsletterform input[id="areYouTravelagentNewsletter"]').on('click', function(){
		if($(this).is(':checked')) {
			$('h1.av_newsletter_confirmation').addClass('av_newsletter_ta_confirmation');
		} else {
			$('h1.av_newsletter_confirmation').removeClass('av_newsletter_ta_confirmation');
		}
	});
</script>
<?php
if(isset($_GET['newsletter'])){ ?>
    <!-- Direct URL to newsletter popup -->
    <div id="display-newsletter" class="newsletter-content"></div>
<?php } ?>