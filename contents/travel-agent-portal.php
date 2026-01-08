<?php if (isset($_GET['admin'])) $logged_in =   true; ?>
<div class="bodyWrapper">
	<!-- <div class="shortBanner" style="background:<?=$pageBackground?>">
    	<h1 class="rbold txtWhite center">TRAVEL AGENT PORTAL</h1>
    </div> -->
    <div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg?v=1) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">TRAVEL AGENT PORTAL</div>
        </div>
    </div>
    
    <?php if(isset($_GET['admintests'])) print_r($galleryImage); ?>
    
    
    <?php if(!$logged_in) { ?>
    	<?php if((isset($signup) && $signup) || isset($tryAgain) && $tryAgain) { ?>
        	<div class="contentWrapper">
            	<section>
                	<div class="center rbold allcaps larger">Travel Agent Signup</div>
                    <p>&nbsp;</p>
                    <?php if(isset($tryAgain) && $tryAgain) { ?>
                    	<div class="center rmedium smallmediumtext  txtRed ">Unable to Register your account due to username or email already registered, please try again.</div><br />
                    <?php } ?>
                	<form action="<?=LINK_TRAVEL_AGENT_PORTAL?>" method="post" class="ta_signup" id="travelAgentSignup">
                        <?php if (!empty($_GET['gclid'])) { ?> 
                            <input type="hidden" name="gclid" value="<?=$_GET['gclid']?>">
                        <?php } ?>
                    	<div class="row">
                        	<div class="col">
                        		<label>Full Name: *</label>
                             </div>   
                             <div class="col">
                             	<input type="text" placeholder="Full Name" name="signup[AgentName]" <? if(isset($_POST['signup']['AgentName'])) echo 'value="'.$_POST['signup']['AgentName'].'"'; ?> />
                             </div>   
                        </div>
                        <div class="row">
                        	<div class="col">
                        	<label>Agency Name: *</label>
                            </div>  
                            <div class="col">
                            <input type="text" placeholder="Agency Name" name="signup[Agency]" <? if(isset($_POST['signup']['Agency'])) echo 'value="'.$_POST['signup']['Agency'].'"'; ?> />
                            </div>  
                        </div>
                    	<div class="row">
                        	<div class="col">
                        	<label>Username: *</label>
                            </div>  
                            <div class="col">
                            <input type="text" placeholder="Username" name="signup[Username]" <? if(isset($_POST['signup']['Username'])) echo 'value="'.$_POST['signup']['Username'].'"'; ?> />
                            </div>  
                        </div>
                        <div class="row">
                        	<div class="col">
                        	<label>Password: *</label>
                            </div>  
                            <div class="col">
                            <input type="password" placeholder="Password" name="signup[Password]" id="password" />
                            </div>  
                        </div>
                        <div class="row">
                        	<div class="col">
                        	<label>Re-type Password:  *</label>
                            </div>  
                            <div class="col">
                            <input type="password" placeholder="Re-type Password" name="signup[repassword]" />
                            </div>  
                        </div>
                        
                        <div class="row">
                        	<div class="col">
                        	<label>Phone Number: *</label>
                            </div>  
                            <div class="col">
                            <input type="text" placeholder="Phone Number" name="signup[Phone]" <? if(isset($_POST['signup']['Phone'])) echo 'value="'.$_POST['signup']['Phone'].'"'; ?> />
                            </div>  
                        </div>
                        
                        <div class="row">
                        	<div class="col">
                        	<label>Email Address: *</label>
                            </div>  
                            <div class="col">
                            <input type="text" placeholder="Email Address" name="signup[Email]" <? if(isset($_POST['signup']['Email'])) echo 'value="'.$_POST['signup']['Email'].'"'; ?> />
                            </div>  
                        </div>
                        
                        <div class="row">
                        	<div class="col">
                        	<label>Country: *</label>
                            </div>  
                            <div class="col">
                                <div class="selected">
                                    <select name="signup[CountryID]">
                                        <option>Select a Country</option>
                                        <?php foreach($countryList as $cValue) { ?>
                                        <option value="<?=$cValue['CountryID']?>" <? if(isset($_POST['signup']['CountryID']) && $_POST['signup']['CountryID']==$cValue['CountryID']) echo 'selected'; ?>><?php if(!empty($cValue['CountryName2']))  { echo utf8_decode($cValue['CountryName2']); } else { echo utf8_decode($cValue['CountryName1']); } ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>  
                        </div>
                        <div class="row">
                        	<div class="col">
                        	<label>City: *</label>
                            </div>  
                            <div class="col">
                            <input type="text" placeholder="City" name="signup[City]"  <? if(isset($_POST['signup']['City'])) echo 'value="'.$_POST['signup']['City'].'"'; ?>/>
                            </div>  
                        </div>
                        <div class="row">
                        	<div class="col">
                        	<label>Consortia: </label>
                            </div>  
                            <div class="col">
                            <input type="text" placeholder="Consortia" name="signup[Consortia]" <? if(isset($_POST['signup']['Consortia'])) echo 'value="'.$_POST['signup']['Consortia'].'"'; ?> />
                            </div>  
                        </div>
                        <div class="row">
                            <div class="col">
                                <label>Where did you hear about us?</label>
                            </div>
                            <div class="col">
                                <input type="text" placeholder="Where did you hear about us?" name="signup[Reference]" <? if (isset($_POST['signup']['Reference'])) echo 'value="' . $_POST['signup']['Reference'] . '"'; ?>>
                            </div>
                        </div>
                        <div class="row">
                        	<div class="col">
                            &nbsp;
                            </div>
                            <div class="col">
                            	<img  id="captcha-img" src="<?=IMAGE_URL?>CaptchaSecurityImages.php" alt="Captcha" />
                            </div>
                        </div>
                        <div class="row">
                        	<div class="col">
                            Please type Security Code: *
                            </div>
                            <div class="col">
                            	<input type="text" placeholder="Security Code" name="captchacode" />
                            </div>
                        </div>
                        <!-- Checkbox -->
                            <div class="row">
                            <div class="col">
                            </div>
                            <div class="col">
                                <!-- Newsletter -->
                                <input type="checkbox" name="signup[Newsletter]" id="newsletter" value="Yes"/>
                                <label for="newsletter"></label>
                                <span class="newsletter">I agree to sign up to exclusive travel agent offer emails and e-newsletters about Anderson Vacations tours and packages.</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                            </div>
                            <div class="col">
                                <!-- Terms and conditions -->
                                <input type="checkbox" name="signup[AgreeTnC]" id="signup[AgreeTnC]" value="Yes"/>
                                <label for="signup[AgreeTnC]"></label>
                                <span class="tc">I agree to the <a href="<?=LINK_T_AND_C?>" target="_blank">terms &amp; conditions</a></span>
                            </div>
                        </div>
                        <div class="row">
                        	<div class="col">
                            <label>&nbsp;</label>
                            <label>&nbsp;</label>
                            <label>&nbsp;</label>
                            </div> 
                            <div class="col">
                            <input type="submit" value="SIGN UP" />
                            </div> 
                        </div>

                	</form>
                </section>
            </div>
        <?php }  else if (isset($SignupSuccess) && $SignupSuccess) {?>    
        	<!-- <div class="center rbold allcaps larger"> Thank you for signing up!</div>
            <p>&nbsp;</p>
               <div class="center rmedium">Please check your email to confirm your account.</div> -->
            <div class="center rbold allcaps larger activate-acount"> Please activate your account</div>
            <p>&nbsp;</p>
           	<div class="center rmedium">Check your email (including your junk/spam folders) for your activation email to conform your account. </div>
        <?php }  else if (isset($_GET['waitreset'])) {?>   
        	<p>&nbsp;</p> 
        	<h2 class="center rbold allcaps rmedium txtRed"> Please check your email to reset your password. </h2><p><br /></p>
			<div class="rmedium contentWrapper">In order to reset your password, please check your inbox and click on the link provided in the email we have just sent you. 
If the email is not present there, please check your junk mail folder and mark the email as 'not junk'.
<p>&nbsp;</p>
If you are still experiencing problems or the email is nowhere to be found, please <a href="#emailus-popup" rel="modal:open" title="Email Us">Contact Us</a>.

</div>
        <?php }  else if (isset($forgot) && $forgot) {?>   
        	<form method="post" action="<?=LINK_TRAVEL_AGENT_PORTAL?>?forgot"> 
        	<div class="loginBox backgroundLightGray  txtDarkGray caps curvedBox">
                        <span class="rbold allcaps center block">Forgot your password?</span>
                        <?php if(isset($invalidFEmail)) { ?>
                            <div class="backgroundLightRed txtRed curvedBox error center">Email is not registered with us. Please Try Again!</div>
                        <? } else { echo '<p>&nbsp;</p>'; }?>
                        
                        <span class="smallmediumtext center block">Enter an email address associated with your account</span>
                        <br />
                        <input type="hidden" name="forgot[prevPage]" value="<?php if(isset($prevPage) && !empty($prevPage) && $prevPage!='login') echo $prevPage; else echo './'; ?>">
                        <div class="center block">
                            <input type="text" placeholder="Email address" name="forgot[email]" class="center" />
                        </div>
                        <div>
                            <br />
                            <input type="submit" class="brightButton allcaps center block" value="Reset my Password!" />
                        </div>
                    </div>
            </form>
        <?php }  else if (isset($resetPassword)) {?>   
        	<form method="post" action="<?=LINK_TRAVEL_AGENT_PORTAL?>?resetPassword"> 
        	<div class="loginBox backgroundLightGray  txtDarkGray caps curvedBox">
                        <span class="rbold allcaps center block">Reset your password?</span>
                        <?php if(!$resetPassword) { ?>
                            <div class="backgroundLightRed txtRed curvedBox error center">Email is not registered with us / Passwords do not Match. Please Try Again!</div>
                        <? } else { echo '<p>&nbsp;</p>'; }?>
                        <br />
                        <span class="smallmediumtext center block">Please Type A New Password</span>
                        <input type="hidden" name="resetpass[prevPage]" value="<?php if(isset($prevPage) && !empty($prevPage) && $prevPage!='login') echo $prevPage; else echo './'; ?>">
                        <input type="hidden" name="resetpass[hash]" value="<?=$_GET['resetPassword']?>" />
                        <div class="center block">
                            <input type="password" placeholder="Password" name="resetpass[password]" />
                        </div>
                        <div class="center block">
                            <input type="password" placeholder="Type Password Again" name="resetpass[repassword]" />
                        </div>
                        <div>
                            <br />
                            <input type="submit" class="brightButton allcaps center block" value="Reset my Password!" />
                        </div>
                    </div>
            </form>
        <?php }  else {?>
            <div class="contentWrapper center">
                <?php 
					if(isset($_GET['LogoutSuccess'])) { ?><div class="txtRed curvedBox center">Successfully Logged Out!</div><?php }
                ?>
                <?php if(isset($suggessfullySignedup) && $suggessfullySignedup){ ?>
                    <div class="center rbold allcaps rmedium txtRed">your Account has been activated.<br />You may now sign in.</div>
                <?php } ?>
                <?php if (isset($activate) && $activate) {?>    
        			<div class="center rbold allcaps rmedium txtRed"> <strong><?=$agentName?></strong>, your Account has been activated.<br />You may now sign in.</div>
            	<?php } else if(isset($activate) && !$activate) { ?>
                	<div class="center rbold allcaps rmedium txtRed"> The Account does not exist, please register for an account. </div>
                <?php } else if(isset($passwordchanged) && $passwordchanged) { ?>
                	<div class="center rbold allcaps rmedium txtRed"> Your password has been changed. You may now Sign In. </div>
                <?php } ?>
                <!-- <strong>To view the details of the 2022 Sell Alberta Contest, please scroll down or log-in.</strong> -->
                <div class="loginBoxLoc">
                    
                    <form method="post" action="<?=LINK_TRAVEL_AGENT_PORTAL?>">
                    <div class="loginBox backgroundLightGray  txtDarkGray caps curvedBox">
                        <span class="rbold allcaps center">log into anderson vacations travel agent portal</span>
                        <?php if(isset($error)) { ?>
                            <div class="backgroundLightRed txtRed curvedBox error">Wrong Username / Password Combo. Please Try Again!</div>
                        <? } else { echo '<p>&nbsp;</p>'; }?>
                        
                        <input type="hidden" name="login[prevPage]" value="<?php if(isset($prevPage) && !empty($prevPage) && $prevPage!='login') echo $prevPage; else echo './'; ?>">
                        <div>
                            <label>email</label>
                            <input type="text" placeholder="Email Address" name="login[email]" />
                        </div>
                        <div>
                            <label>password</label>
                            <input type="password" placeholder="Password" name="login[password]" />
                        </div>
                        <div>
                            <br />
                            <input type="submit" class="button backgroundNavyBlue txtWhite rbold inline travel-agent-login-button" value="Sign In" />
                            <a href="<?=LINK_TRAVEL_AGENT_PORTAL?>&signup" class="button backgroundNavyBlue txtWhite rbold inline">Register for a Travel Agent Account</a>
                        </div>
                        <div>
                        	<br />
                            <a class="center smallmediumtext block" href="<?=LINK_TRAVEL_AGENT_PORTAL?>?forgot">Forgot your password?</a>
                        </div>
                    </div>
                    </form>
                </div>
                <div class="contentWrapper signup-description">
                    <p>Sign up to our Travel Agent Portal and have access to all our travel agent consumer offers as well as top seller FAM opportunities and agent incentives. You’ll also have access to a full range of flyer collateral (that can be fully customized for you upon request), video inspiration that you can share with your travellers and a selection of FAQ’s.</p>
                    <br />
                    <p><strong>If you are looking for specific rates or a quote please call our reservations team on 1.866.814.7378</strong>, email <a href="#emailus-popup" rel="modal:open" class="rmedium" title="Email Us">bookings@andersonvacations.ca</a> or use our website chat to speak with one of our destination experts.</p>
                </div>
                <!-- <div class="center">
					<p>&nbsp;</p><br />
                    <a href="<?=LINK_TRAVEL_AGENT_PORTAL?>&signup" class="button standardButton buttonArrow backgroundNavyBlue txtWhite rbold">Register for a Travel Agent Account</a>
                </div> -->
                <br /><br />
                <!-- <img src="<?=IMAGE_URL?>2022-Sell-Alberta-Contest.png" alt="2022 Sell Alberta Contest" width="500"> -->
            </div>
		<?php } ?>
        
      
        
    <?php }  else { ?>
    
    
    
    <div class="contentWrapper">
            <div id="TravelAgentTab">
                <ul class="resp-tabs-list hor_1">
                    <li>HOME</li>
                    <li><span class="taSprites sprites taResourcesIcon"></span>RESOURCES</li>
                    <li><span class="taSprites sprites taVideoGalleryIcon"></span>VIDEO INSPIRATION</li>
                    <li><span class="taSprites sprites taImageGalleryIcon"></span>IMAGE GALLERY</li>
                    <li><span class="taSprites sprites taFAQIcon"></span>FAQ</li>
                    <li><span class="taSprites sprites taTSIcon"></span>TRAVEL SURVEY</li>
                    <!-- <li style="padding-left: 20px !important;">WEBINAR RECORDINGS</li> -->
                    <li style="padding-left: 20px !important;">HAPPY HOUR</li>
                    <!-- <li><span class="taSprites sprites taLPIcon"></span>LOYALTY POINTS</li> -->
                </ul>
                <div class="resp-tabs-container hor_1">
                    <div class="taDealTab">
                        <?php
                            include_once(INC_PATH.'events.php');
                        ?>
                    </div>
                    <div class="taResourcesTab">
                        <?php
                            include_once(INC_PATH.'resources.php');
                        ?>
                    </div>
                    <div class="taVideoGalleryTab">
                        <?php
                            include_once(INC_PATH.'videoInspiration.php');
                        ?>
                    </div>
                    <div class="taImageGalleryTab">
                        <?php
                            include_once(INC_PATH.'imageGallery.php');
                        ?>
                    </div>
                    <div class="taFAQTab">
                        <div class="contentWrapper resourceWrapper">
                            <span class="larger txtNavyBlue rcbold">FREQUENTLY ASKED QUESTIONS</span>
                            <br>
                            <br>
                            <div class="faq">
                                <?php foreach($faqData[1] as $fvalue) {?>
                                    <h3 class="txtNavyBlue"><?=$fvalue['FaqQuestion']?></h3>
                                    <div class="contentTxtSize txtNavyBlue">
                                        <p>
                                        <?=nl2br($fvalue['FaqContent']);?>
                                        </p>
                                    </div>
                                <?php } ?>
                                <?php foreach($faqData[2] as $fvalue) {?>
                                    <h3 class="txtNavyBlue"><?=$fvalue['FaqQuestion']?></h3>
                                    <div class="contentTxtSize txtNavyBlue">
                                        <p>
                                        <?=nl2br($fvalue['FaqContent']);?>
                                        </p>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="taTSTab">
                        <div class="contentWrapper resourceWrapper">
                            <span class="larger txtNavyBlue rcbold">TRAVEL SURVEY</span>
                            <br>
                            <br>
                            <p>
                                <iframe class="taSurvey" src="https://andersonvacations.typeform.com/to/NAJ75R">
                                
                                </iframe>
                            </p>
                        </div>
                    </div>
                    <div class="taTSTab">
                        <div class="contentWrapper resourceWrapper">
                            <span class="larger txtNavyBlue rcbold">HAPPY HOUR</span>
                            <!-- <br /><br />
                            <?php 
                            foreach($webinar as $value){ ?>
                            <div class="webinar-item"><?=$value['Title']?>, <a href="<?=$value['URL']?>" target="_blank" rel="nofollow">view the recording here »</a></div>
                            <?php } ?> -->
                            <div class="video-box-wrapper lightgallery-happyhour">
                            <?php foreach ($webinar as $value) { 
                                if (strpos($value['URL'], '?v=') !== false) {
                                    $videoUrl   =   explode('?v=', $value['URL']);
                                    $videoUrl   =   $videoUrl[1];
                                    $videoUrl   =   explode('&', $videoUrl);
                                    $videoUrl   =   $videoUrl[0];
                                }
                                else {
                                    $videoUrl   =   explode('/', $value['URL']);
                                    $videoUrl   =   $videoUrl[3];
                                } ?>
                                <div class="left video-box video happyHourLink" data-src="<?=$value['URL']?>" data-id="<?=$value['WebinarID']?>">
                                    <a href="">
                                        <div class="each-video" style="background-image: url(https://img.youtube.com/vi/<?=$videoUrl?>/0.jpg)"></div>
                                    </a>
                                    <span class="contentTxtInfoColor"><?=$value['Title']?></span>
                                </div>
                            <?php } ?>
                            </div>
                        </div>
                    </div>
                    <script>
                        $('.lightgallery-happyhour').lightGallery();
                    </script>
                    <!-- <div class="taLPTab">
                        <span class="larger txtNavyBlue">ANDERSON LOYALTY POINTS</span>
                        <br />
                        <br />
                        <span class="smallmediumtext">Be rewarded for your loyalty and business. Every booking you make earns you loyalty points which you can exchange for rewards! Anderson Vacations Loyalty Reward Points are earned with every single booking you make. The points are based on the value of the package booked. These points are on top of your commission and can be exchanged for Amazon Gift Cards, personal travel or donated to charity. Watch out for our special incentives that offer bonus Loyalty Reward Points!</span>
                    	<p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <span class="larger verticalMiddle txtNavyBlue"><span class="sprites earnIcon"></span>EARN</span>&nbsp; &nbsp;<span class="slightlysmallmediumtext txtDarkGray verticalMiddle">Anderson Vacations Loyalty Reward Points are earned with every single booking you make.</span>
                        <br />
                        <br />
                        <?php foreach($loyaltyPoints as $lpKey=>$lpValue) { ?>
                        <div class="packageValue">
                            <div class="pointCircles">
                                <div><span><?=$lpKey?></span>Points</div>
                            </div>
                            <div class="pvText"><?=$lpValue?><br />Package Value</div>
                        </div>
                        <?php } ?>
                        <div class="clearfloat"></div>
                        <p>&nbsp;</p>
                        <p>&nbsp;</p>
                        <span class="larger verticalMiddle txtNavyBlue"><span class="sprites redeemIcon"></span>REDEEM</span>&nbsp; &nbsp;<span class="slightlysmallmediumtext txtDarkGray verticalMiddle">The points you get after booking are on top of your commission and can be exchanged for Amazon Gift Cards, personal travel or donated to charity.</span>
                        <br />
                        <br />
                        <div class="redeemSection">
                        	<?php foreach($redeem as $rKey=>$rValue) {?>
                            	<div class="redeemtable">
                                	<div class="table">
                                        <div class="row">
                                            <div class="cell">
											<?php
                                            if($rKey=="Amazon Gift Card") {
												echo '<img src="'.IMAGE_URL.'/travel_agent_portal/amazon.png" class="verticalMiddle" style="margin-right:10px;">';
											} else {
												echo '<span class="sprites redeem'.str_replace(' ','',ucfirst(strtolower($rKey))).'Icon"></span>';	
											}
											?>
											<?=$rKey?></div>
                                        </div>
                                        <?php foreach($rValue as $rVKey=>$rVValue) { ?>
                                        <div class="row">
                                            <div class="cell"><span><?=$rVKey?></span> = <?=$rVValue?> Points</div>
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="clearfloat"></div>
                        </div>
                        
                    </div> -->
                </div>
            </div>
            <br />
            <br />
        <div class="clearfloat"></div> 
    </div>
    
    
    <section class="addPadding backgroundLightGray inquireBookCustomize notmargin">
        <div class="contentWrapper">
        	<div class="mainHeaderTextSize rcbold txtNavyBlue"><span class="sprites localContactsIcon"></span>YOUR LOCAL CONTACTS</div>
            <p>&nbsp;</p>
            <?php foreach($localContacts as $lKey=>$lValue) { ?>
            	<div class="localContactBox">
                	<div class="table">
                    	<?php if(!empty($lValue['ImageUrl']) && file_exists(IMAGE_PATH.$lValue['ImageUrl'])) { ?>
                        <div class="cell thirdwidth">
                        	<span class="staffPhoto" style="background:url(<?=IMAGE_URL.$lValue['ImageUrl']?>) no-repeat center; background-size:cover;"></span>
                        </div>
                        <?php } ?>
                        <div class="cell third2width staffDetails <?php if(empty($lValue['ImageUrl'])) { ?>fullStaff<?php } ?>">
                            <div class="slightlymediumlargetext txtNavyBlue"><?=$lValue['StaffName']?></div>
                            <div class="slightlysmallmediumtext "><?=$lValue['Position']?></div>
                            <div class="staffContact">
                                <?php if(!empty($lValue['Email'])) { ?><div class="email"><span class="spriteContainer"><span class="sprites mailIcon"></span></span><?=$lValue['Email']?></div><?php } ?>
                                <?php if(!empty($lValue['Phone'])) { ?><div class="phone"><span class="spriteContainer"><span class="sprites phoneIcon"></span></span><?=$lValue['Phone']?></div><?php } ?>
                                <?php if(!empty($lValue['Skype'])) { ?><div class="skype"><span class="spriteContainer"><span class="sprites skypeIcon"></span></span><?=$lValue['Skype']?></div><?php } ?>
                            </div>
                        </div>
                	</div>
                </div>
            <?php } ?>
            <div class="clearfloat"></div>
        </div>
        <p>&nbsp;</p>
    </section>
    
    <section class="addPadding backgroundLightGray inquireBookCustomize notmargin">
        <div class="contentWrapper">
        	<?php include(INC_PATH.'inquirebookcustomizeTA.php'); ?>
        </div>
    </section>
    
     <!-- our brochures -->
    <section>
        <div class="contentWrapper brochures">
        	<?php include(INC_PATH.'brochures.php'); ?>
        </div>
    </section>
    
    
    <!-- How we Travel -->
    <section class="howWeTravel-wrapper">
        <div class="contentWrapper">
        	<p class="center rcbold txtNavyBlue mainHeaderTextSize">HOW WE <span class="sprites howWeTravel"></span>?</p>
        </div>
    </section>
    
    <!-- How we Travel #2 -->
    <section class="howWeTravel2">
        <div class="contentWrapper">
        	<?php include(INC_PATH.'howWeTravel.php'); ?>
        </div>
    </section>
    
    <p>&nbsp;</p>
    <?php include(INC_PATH.'securityMembers.php'); ?>
   	<p>&nbsp;</p>
    <?php include(INC_PATH.'galleryIncludes.php');?>
    <p>&nbsp;</p><p>&nbsp;</p>
    <?php } ?>
</div>



<script>
$('#TravelAgentTab').easyResponsiveTabs({
            type: 'default', //Types: default, vertical, accordion
            width: 'auto', //auto or any width like 600px
            fit: true, // 100% fit in a container
            tabidentify: 'hor_1', // The tab groups identifier
            activate: function(event) { // Callback function if tab is switched
                var $tab = $(this);
                var $info = $('#nested-tabInfo');
                var $name = $('span', $info);
                $name.text($tab.text());
                $info.show();
            }
        });
		$( function() {
			$( ".faq" ).accordion({
				heightStyle: "content",
				collapsible: true	
			});
		});
		document.body.scrollTop = document.documentElement.scrollTop = 0;
</script>
