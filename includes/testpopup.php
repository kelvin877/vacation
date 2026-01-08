<div id="testpopup" class="modal customquote-popup">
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
            <h1>When are your vacation dates</h1>
                <input type="hidden" name="from" id="dateFrom" />
                <input type="hidden" name="to" id="dateTo" />
                <div class="datepicker-here" data-range="true" data-language='en' id='dtpAir'></div>
                <script>
                        $('#dtpAir').datepicker({
                        onSelect: function(date) {
                            var FromDay=date.slice(0,2);
                            var FromMonth=date.slice(3,5);
                            var FromYear=date.slice(6,10);
                            var ToDay=date.slice(11,13);
                            var ToMonth=date.slice(14,16);
                            var ToYear=date.slice(17,21);
                            $('#dateFrom').val(FromDay+"-"+FromMonth+"-"+FromYear);
                            if(date.indexOf(',')!=-1){
                                $('#dateTo').val(ToDay+"-"+ToMonth+"-"+ToYear);
                            }
                            console.log('#dateFrom'.val());
                            console.log('#dateTo'.val());
                        }
                    });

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
                        <div class="col">Names of travellers: </div>
                        <div class="col"><textarea name="travelernames"></textarea></div>
                    </div>
                </div>
            </fieldset>
            <fieldset class="hidden step-3">
                <h1>Anything else we should know about your custom trip?</h1>
                <p>*ie. joining travellers you know, extra nights, stopovers etc</p>
                <div>
                    <textarea name="additional"></textarea>
                </div>
            </fieldset>
            <fieldset class="hidden step-4">
                <h1>Who's this custom trip for?</h1>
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

            <fieldset class="hidden step-5">
                <h1>How do we reach you?</h1>
                <h1>To discuss the details of your custom trip</h1>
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
        <div>
        	<input type="hidden" value="<?=(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";?>" name="currentPage" />
            <!-- Submit button -->
            <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium">
                <input type="button" class="nextbtn nextPage btnToStep2" value="NEXT" />
            </a>
        </div>
    </form>
</div>