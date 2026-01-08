<?php 
if(!isset($_GET['preview'])){ 
    $countries = $object->getCountries();
?>
<!-- Popup -->
<div id="customquote-popup" class="modal customquote-popup preview">
    <!-- top process -->
    <div class="row process rregular center">
        <div class="col">STEP <b>1</b></div>
        <div class="col">STEP <b>2</b></div>
        <div class="col">STEP <b>3</b></div>
        <!--
        <div class="col">STEP <b>4</b></div>
        <div class="col">STEP <b>5</b></div>
         -->
    </div>
    <!-- Intro page -->
    <div class="intro-page hidden">
        <div class="row rregular">
            <div class="col">
                <?php if($pageName == "tour"){ ?>
                    <img src="<?php echo 'images/tourImage/thumbnail/'.$tourID.'.jpg'; ?>" alt="<?=$tourName?>" />
                    <span class="tour-name"><?=$tourName?></span>
                <?php } ?>
            </div>
            <div class="col <?php echo ($pageName !== "tour")? 'column-center':''; ?>">
                <p class="popup-title">Custom Trip Inquiry</p>
                <p class="popup-sub-title">What you get with a custom trip:</p>
                <div class="row custom-trip">
                    <div class="col"><span class="sprites seasonedGuidesSmallIcon smallerIcon"></span></div>
                    <div class="col">
                        <span class="custom-trip-desc">Private & Customizable</span>
                        <span>You can see what you want. when you want. how you want. All organized for you.</span>
                    </div>
                </div>
                <div class="row custom-trip">
                    <div class="col"><span class="sprites uniqueSmallIcon smallerIcon"></span></div>
                    <div class="col">
                        <span class="custom-trip-desc">Unique Experiences</span>
                        <span>You take in the region in a different way. Combine your trip with our group tours.</span>
                    </div>
                </div>
                <div class="row custom-trip">
                    <div class="col"><span class="sprites moreSpaceSmallIcon smallerIcon"></span></div>
                    <div class="col">
                        <span class="custom-trip-desc">Freedom To Explore</span>
                        <span>Time to enjoy and take in each place and to do only the activities you want to do.</span>
                    </div>
                </div>
                <a class="buttonArrow backgroundNavyBlue txtWhite rmedium rm-intro-btn">
                    <input type="button" value="Start Your Custom Quote" />
                </a>
            </div>
        </div>
    </div>
    <div class="hidden confirmation">
        <h1 class="rbold">CONFIRMATION</h1>
    </div>
    <form id="customquoteform" action="" method="post">
        <div class="content">
            <span class="sprites prev prevPage"></span>
            <fieldset class="step-1">
                <!-- Hidden field for totem - added via Ryan -->
                <input type="hidden" id="customQuoteLeadTag">
                <?php if ($tourTypeID == '1' || $tourTypeID == '2') { ?>
                <input type="hidden" name="startDate">
                <input type="hidden" name="endDate">
                <? /* <br><br><br><br><br> */ ?>
                <?php } else if ($tourTypeID == '3') { ?>
                <input type="hidden" name="accommodation">
                <h1>When would you like to go?</h1>
                <div class="center">
                    <?php foreach ($customQuoteMonths as $month) { ?>
                    <div class="bubbleButton monthSelect"><?=$month?></div>
                    <?php } ?>
                    <input type="hidden" name="month">
                </div>
                <br>
                <h1>What year?</h1>
                <div class="center">
                    <?php for ($i = intval(date('Y')); $i < intval(date('Y')) + 3; $i++) { ?>
                    <div class="bubbleButton yearSelect"><?=$i?></div>
                    <?php } ?>
                    <div class="bubbleButton yearSelect">Not Sure</div>
                    <input type="hidden" name="year">
                </div>
                <?php } else { ?>
                <h1>When are your vacation dates?</h1>
                <div class="vacation-datepicker" id="vacation-date" data-language='en' data-date-format="dd/mm/yyyy"></div>
                <?php } ?>
                <!-- <h1>When are your vacation dates?</h1>
                <div class="vacation-datepicker" id="vacation-date" data-language='en' data-date-format="dd/mm/yyyy"></div> -->
				<? 
					switch ($tourTypeID) {
						case 1:
							$hwtDataToShow  =   $tourtype[array_keys($tourtype)[0]];
							break;
						case 2:
							$hwtDataToShow  =   $tourtype[array_keys($tourtype)[1]];
							break;
						/*case 3:
							$hwtDataToShow  =   $tourtype[array_keys($tourtype)[2]];
							break; */
						default:
							$hwtDataToShow  =   NULL;
							break;
					}
				
				if (isset($hwtDataToShow)) { ?>
				<div class="howWeTravelInfo">
					<ul class="txtBlack mediumtext blackCheck">
						<?php foreach($hwtDataToShow as $tDescription) {?>
							<li><?=$tDescription?></li>
						<?php } ?>
					</ul>
				</div>
				<? } ?>
            </fieldset>
            <fieldset class="hidden step-2">
                <h1>How many are travelling?</h1>
                <div>
                    <div class="row">
                        <div class="col">Number of travellers: </div>
                        <div class="col numadult">
                            <input type="number" name="numadult" />
                            <div class="numadult-nav">
                                <div class="numadult-button up">&#9650</div>
                                <div class="numadult-button down">&#9660</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">Do you have any special requests or comments for your quote? </div>
                        <div class="col"><textarea name="additional"></textarea></div>
                    </div>
                </div>
            </fieldset>
            <fieldset class="hidden step-3">
                <h1>Who's this custom trip for?</h1>
                <div>
                    <input type="hidden" name="hash" value>
                    <?php if (!empty($_GET['gclid'])) { ?> 
                    <input type="hidden" name="gclid" value="<?=$_GET['gclid']?>">
                    <?php } ?>
                    <div class="row">
                        <div class="col">Name:</div>
                        <div class="col"><input type="text" name="name" class="mandatory"/></div>
                    </div>
                    <div class="row">
                        <div class="col">Email:</div>
                        <div class="col"><input type="text" name="email" class="mandatory"/><br /><span class="customQuoteEmailMessage">Only used for communication on this inquiry unless you check to receive the newsletter below.</span></div>
                    </div>
                    <div class="row">
                        <div class="col phoneNumber">Phone Number:</div>
                        <div class="col"><input type="tel" pattern="^[0-9-+\s()]*$"  name="phone" placeholder="000-000-0000"/></div>
                    </div>
                    <? /* <div class="row">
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
                    </div> */ ?>
                    <div class="checkbox-wrapper">
                        <div>
                            <input type="checkbox" name="travelagent" id="areYouTravelagent"  />
                            <label for="areYouTravelagent">I'm a Travel Agent</label>
                        </div><div>
                            <input type="checkbox" name="newsletterSubscribe" id="newsletterSubscribe">
                            <label for="newsletterSubscribe">Sign up for our newsletter?</label>
                        </div>
                    </div>
                    <div style="display: none; text-align: center;" id="customQuoteConsentRow" class="row">
                        <input type="checkbox" name="consent" id="customQuoteConsent">
                        <label for="customQuoteConsent">I consent to receiving e-newsletters from Anderson Vacations</label>
                    </div>
                </div>
            </fieldset>
            <!-- Page after submit -->
            <fieldset class="hidden submitted">
                <div><span class="sprites flights"></span></div>
                <h1 class="av_custom_quote_confirmation">Thank you for your reservation request!</h1>
                <p>We'll connect with you shortly to discuss your custom trip</p>
                <div>
                    <div class="dot"></div>
                    <div class="dot"></div>
                    <div class="dot"></div>
                </div>
            </fieldset>
            <span class="sprites next nextPage btnToStep2"></span>
        </div>
        <div class="customquoteform__btn-wrapper">
        	<input type="hidden" value="<?=(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";?>" name="currentPage" />
            <!-- Submit button -->
            <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium">
                <input type="button" class="nextbtn nextPage btnToStep2" value="NEXT" />
            </a>
        </div>
        <?php if ($pageName == 'keywords') { ?>
        <input type="hidden" name="keyword" value="<?=$keyword['KeywordsLocationsFriendlyUrl']?>">
        <?php } ?>
    </form>
</div>
<?php 
}
else {
?>
<!-- Popup -->
<div id="customquote-popup" class="modal customquote-popup">
    <!-- top process -->
    <div class="row process rregular center">
        <div class="col">STEP <b>1</b></div>
        <div class="col">STEP <b>2</b></div>
        <div class="col">STEP <b>3</b></div>
        <div class="col">STEP <b>4</b></div>
        <div class="col">STEP <b>5</b></div>
    </div>
    <!-- Intro page -->
    <div class="intro-page hidden">
        <div class="row rregular">
            <div class="col">
                <?php if($pageName == "tour"){ ?>
                    <img src="<?php echo 'images/tourImage/thumbnail/'.$tourID.'.jpg'; ?>" alt="<?=$tourName?>" />
                    <span class="tour-name"><?=$tourName?></span>
                <?php } ?>
            </div>
            <div class="col <?php echo ($pageName !== "tour")? 'column-center':''; ?>">
                <p class="popup-title">Custom Trip Inquiry</p>
                <p class="popup-sub-title">What you get with a custom trip:</p>
                <div class="row custom-trip">
                    <div class="col"><span class="sprites seasonedGuidesSmallIcon smallerIcon"></span></div>
                    <div class="col">
                        <span class="custom-trip-desc">Private & Customizable</span>
                        <span>You can see what you want. when you want. how you want. All organized for you.</span>
                    </div>
                </div>
                <div class="row custom-trip">
                    <div class="col"><span class="sprites uniqueSmallIcon smallerIcon"></span></div>
                    <div class="col">
                        <span class="custom-trip-desc">Unique Experiences</span>
                        <span>You take in the region in a different way. Combine your trip with our group tours.</span>
                    </div>
                </div>
                <div class="row custom-trip">
                    <div class="col"><span class="sprites moreSpaceSmallIcon smallerIcon"></span></div>
                    <div class="col">
                        <span class="custom-trip-desc">Freedom To Explore</span>
                        <span>Time to enjoy and take in each place and to do only the activities you want to do.</span>
                    </div>
                </div>
                <a class="buttonArrow backgroundNavyBlue txtWhite rmedium rm-intro-btn">
                    <input type="button" value="Start Your Custom Quote" />
                </a>
            </div>
        </div>
    </div>
    <div class="hidden confirmation">
        <h1 class="rbold">CONFIRMATION</h1>
    </div>
    <form id="customquoteform" action="" method="post">
        <div class="content">
            <span class="sprites prev prevPage"></span>
            <fieldset class="step-1">
                <h1>WHO'S THIS TRIP FOR?</h1>
                <div>
                    <div class="row">
                        <div class="col">First Name:</div>
                        <div class="col"><input type="text" name="fname" class="mandatory"/></div>
                    </div>
                    <div class="row">
                        <div class="col">Last Name:</div>
                        <div class="col"><input type="text" name="lname" class="mandatory"/></div>
                    </div>
                    <div class="travelagent-wrapper">
                        <input type="checkbox" name="travelagent" id="areYouTravelagent" />
                        <label for="areYouTravelagent">I'm a Travel Agent</label>
                    </div>
                </div>
            </fieldset>
            <fieldset class="hidden step-2">
                <h1>YOUR VACATION DATES</h1>
                <div class="row vacation-dates">
                    <div class="col">
                        <label><b>From: </b></label><br />
                        <input type="date" name="from" id="dateFrom" placeholder="dd-mm-yyyy" class="mandatory"/>
                    </div>
                    <div class="col">
                        <label><b>To: </b></label><br />
                        <input type="date" name="to" id="dateTo" placeholder="dd-mm-yyyy" class="mandatory"/>
                    </div>
                </div>
            </fieldset>
            <fieldset class="hidden step-3">
                <h1>ADDITIONAL TRAVELLER INFORMATION</h1>
                <div>
                    <div class="row">
                        <div class="col">Number of traveller: </div>
                        <div class="col numadult">
                            <input type="number" name="numadult" />
                            <div class="numadult-nav">
                                <div class="numadult-button up">&#9650</div>
                                <div class="numadult-button down">&#9660</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">Names of travellers: </div>
                        <div class="col"><textarea name="travelernames"></textarea></div>
                    </div>
                </div>
            </fieldset>
            <fieldset class="hidden step-4">
                <h1>ADDITIONAL INFORMATION</h1>
                <p>*ie. joining travellers you know, extra nights, stopovers etc</p>
                <div>
                    <textarea name="additional"></textarea>
                </div>
            </fieldset>
            <fieldset class="hidden step-5">
                <h1>YOUR CONTACT INFORMATION</h1>
                <div>
                    <div class="row">
                        <div class="col">Email:</div>
                        <div class="col"><input type="text" name="email" class="mandatory"/></div>
                    </div>
                    <div class="row">
                        <div class="col phoneNumber">Phone Number:</div>
                        <div class="col"><input type="tel" pattern="^[0-9-+\s()]*$"  name="phone" class="mandatory" placeholder="000-000-0000"/></div>
                    </div>
                </div>
            </fieldset>

            <!-- Page after submit -->
            <fieldset class="hidden submitted">
                <div><span class="sprites flights"></span></div>
                <h1 class="av_custom_quote_confirmation">Thank you for your reservation request!</h1>
                <p>We'll connect with you shortly to discuss your custom trip</p>
                <div>
                    <div class="dot"></div>
                    <div class="dot"></div>
                    <div class="dot"></div>
                </div>
            </fieldset>
            <span class="sprites next nextPage btnToStep2"></span>
        </div>
        <div>
        	<input type="hidden" value="<?=(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";?>" name="currentPage" />
            <!-- Submit button -->
            <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium">
                <input type="button" class="nextbtn nextPage btnToStep2" value="NEXT" />
            </a>
        </div>
    </form>
</div>
<?php }?>

<script>
    var currentTime     = new Date();
    var startDateFrom   = new Date(currentTime.getFullYear(),currentTime.getMonth() -1,1);
    var startDateTo     = new Date(currentTime.getFullYear() + 4,currentTime.getMonth() +2,0);

    var mindate = new Date();
    mindate.setDate(mindate.getDate());

    var currentRangeBoolean     =   true; 

    $('#vacation-date').datepicker({
        classes: 'vacation-datepicker',
        inline: true,
        range: true,
		minDate : mindate,
		multipleDates: true,
		multipleDatesSeparator: " - ",
        onSelect: function(date) {
            console.log(date);
        }
    });
	
	$('form#customquoteform input[name="travelagent"]').on('click', function(){
		if($(this).is(':checked')) {
			$('h1.av_custom_quote_confirmation').addClass('av_custom_quote_ta_confirmation');
		} else {
			$('h1.av_custom_quote_confirmation').removeClass('av_custom_quote_ta_confirmation');
		}
	});

    $('form#customquoteform input[name="newsletterSubscribe"]').on('click', function(){
        if ($(this).is(':checked')) {
            $('#customQuoteConsentRow').show();
        }
        else {
            $('#customQuoteConsentRow').hide();
            $('input[name="consent"]').prop('checked', false);
        }
    });

    $('#customquoteform .bubbleButton.monthSelect').on('click', function(){
        const month =   $(this).html();
        const input =   $('input[name="month"]');
        if ($(this).hasClass('clicked')) {
            $(this).removeClass('clicked');
            input.val('');
        }
        else {
            $('#customquoteform .bubbleButton.monthSelect').removeClass('clicked');
            $(this).addClass('clicked');
            input.val(month);
        }
    });
    $('#customquoteform .bubbleButton.yearSelect').on('click', function(){
        const year  =   $(this).html();
        const input =   $('input[name="year"]');
        if ($(this).hasClass('clicked')) {
            $(this).removeClass('clicked');
            input.val('');
        }
        else {
            $('#customquoteform .bubbleButton.yearSelect').removeClass('clicked');
            $(this).addClass('clicked');
            input.val(year);
        }
    });
</script>