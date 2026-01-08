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
        <!-- <div class="col">STEP <b>4</b></div>
        <div class="col">STEP <b>5</b></div> -->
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
                <h1>When are your vacation dates?</h1>
                <div class="vacation-datepicker" id="vacation-date" data-language='en' data-date-format="dd/mm/yyyy"></div>
            </fieldset>
            <fieldset class="hidden step-2">
                <h1>How many are travelling?</h1>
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
                        <div class="col">Do you have any special requests or comments for your quote? </div>
                        <div class="col"><textarea name="additional"></textarea></div>
                    </div>
                </div>
            </fieldset>
            <fieldset class="hidden step-3">
                <h1>Who's this custom trip for?</h1>
                <div>
                    <div class="row">
                        <div class="col">Name:</div>
                        <div class="col"><input type="text" name="name" class="mandatory"/></div>
                    </div>
                    <div class="row">
                        <div class="col">Email:</div>
                        <div class="col"><input type="text" name="email" class="mandatory"/></div>
                    </div>
                    <div class="row">
                        <div class="col phoneNumber">Phone Number:</div>
                        <div class="col"><input type="tel" pattern="^[0-9-+\s()]*$"  name="phone" placeholder="000-000-0000"/></div>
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
                    <div class="checkbox-wrapper">
                        <div>
                            <input type="checkbox" name="travelagent" id="areYouTravelagent" />
                            <label for="areYouTravelagent">I'm a Travel Agent</label>
                        </div><div>
                            <input type="checkbox" name="newsletterSubscribe" id="newsletterSubscribe">
                            <label for="newsletterSubscribe">Sign up for our newsletter?</label>
                        </div>
                    </div>
                    <input type="hidden" name="test" value="YES">
                </div>
            </fieldset>
            <!-- Page after submit -->
            <fieldset class="hidden submitted">
                <div><span class="sprites flights"></span></div>
                <h1>Thank you for your reservation request!</h1>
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
                <input type="button" class="btnTest nextbtn nextPage btnToStep2" value="NEXT" />
            </a>
        </div>
    </form>
</div>
<?php } ?>

<script>
    //Date picker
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
        }
    });
</script>