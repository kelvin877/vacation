<?php $months	=	array(
						'1'	=>	'Jan',
						'2'	=>	'Feb',
						'3'	=>	'Mar',
						'4'	=>	'Apr',
						'5'	=>	'May',
						'6'	=>	'Jun',
						'7'	=>	'Jul',
						'8'	=>	'Aug',
						'9'	=>	'Sep',
						'10'	=>	'Oct',
						'11'	=>	'Nov',
						'12'	=>	'Dec'
					);?>
<div id="startplanning">
    <div class="mobile">
    <div class="container">
	<!-- multistep form -->
        <form id="msform" action="thank-you" method="post">
        	<div class="startPlanningHeader">
                <!-- progressbar -->
                <ul id="progressbar">
                    <li class="active firstPlan">STEP <span>1</span></li>
                    <li class="secondPlan">STEP <span>2</span></li>
                    <li class="thirdPlan">STEP <span>3</span></li>
                    <li class="fourthPlan">STEP <span>4</span></li>
                    <li class="fifthPlan">STEP <span>5</span></li>
                </ul>
            </div>
            <!-- fieldsets -->
            <fieldset id="firstPlan">
                <h2 class="rcbold mediumlargetext txtNavyBlue">HOW MANY TRAVELLERS ?</h2>
       			<input type="text" class="hidePrice tourTypeIDshow" value="<?=$tourData['TourTypeID']?>" />
                <input type="text" class="howManyTravellers" value="" name="form[howManyTravellers]" placeholder="How Many Travellers?" />
                <br /><br />
                
                <div class="hideCustom">Create a Custom Quote for a large groups:<br /><br /><a href="#customquote-popup" rel="modal:open" class="button backgroundNavyBlue buttonArrow txtWhite standardButton"><span class="sprites customQuoteSmallIcon"></span>CUSTOM QUOTE</a><p>&nbsp;</p></div>
                
                <input type="button" name="next" class="nextPlan action-button submiteHost btnToStep2" value="Next" />
            </fieldset>
            <fieldset>
                <h2 class="rcbold mediumlargetext txtNavyBlue">DO YOU NEED TRAVEL INSURANCE ?</h2>
                <input type="button" name="form[travelInsurance]" class="nextPlan action-button travelInsurance submitTravelInsurance btnToStep3" value="YES, SEND ME A QUOTE" />
                <input type="button" name="form[travelInsurance]" class="nextPlan action-button travelInsurance submitNoTravelInsurance btnToStep3" value="NO THANKS" />
                
                <input type="button" name="previous" class="previousPlan action-button btnBackToStep1" value="Back" />
            </fieldset>
            
            <fieldset>
                <h2 class="rcbold mediumlargetext txtNavyBlue">DO YOU NEED HELP WITH BOOKING FLIGHTS ?</h2>
                <input type="button" name="form[flight]" class="nextPlan action-button bookflight submitYESFLIGHT standardButton btnToStep4" value="YES PLEASE" />
                <input type="button" name="form[flight]" class="nextPlan action-button bookflight submitNoFLIGHT standardButton btnToStep4" value="NO THANKS" />
                <input type="button" name="previous" class="previousPlan action-button btnBackToStep2" value="Back" />
            </fieldset>
            <fieldset>
            	<h2 class="rcbold mediumlargetext txtNavyBlue">WHO'S THE RESERVATION HOLDER ?</h2>
            	<label>First Name: *:</label><input type="text" class="firstName" value="" name="form[firstName]" placeholder="First Name" /><br />
                <label>Last Name *: </label><input type="text" class="lastName" value="" name="form[lastName]" placeholder="Last Name" /><br />
                <label>Email Address *: </label><input type="text" class="email" value="" name="form[email]" placeholder="Email"  pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" /><br />
                <label>Phone Number *: </label><input type="text" class="phone" value="" name="form[phone]" placeholder="Phone" /><br />
                <p>&nbsp;</p>
                <input id="acceptTCBooking" type="checkbox" class="acceptTCBooking" value="1" name="form[TCAccept]" placeholder="Accept our Terms and Conditions" /><label class="labelTC" for="acceptTCBooking">When you book with Anderson Vacations, you accept our <a href="<?=LINK_T_AND_C?>" target="_blank">terms and conditions</a></label><br />
                
                
                <input type="button" name="next" class="action-button submitHolder btnToStep5" value="Next" />
                <input type="button" name="previous" class="previousPlan action-button btnBackToStep3" value="Back" />
            </fieldset>
            <fieldset class="finalBookingPage">
                <h2 class="rcbold mediumlargetext txtNavyBlue">CONFIRM BOOKING REQUEST</h2>
                <span><strong class="txtRed">IMPORTANT NOTE:</strong> The Remaining Balance shown to you now only reflects the balance of the actual tour price payable. Applicable Canadian federal tax ( GST/HST) as determined will be added to your final invoice. This varies from 5% to 14% depending upon the tour destination.</span><br /><br />
                <div class="tourSummary backgroundLightGray">
                	<div class="contain">
                        <div><span>Departure Date :</span><?=$tourData['StartDate']?></div>
                        <div><span>Booking Reference :</span><?=$_SESSION['bref']?></div>
                        <div><span>Number of Travellers :</span><div class="inline numberOfTravellersShow"></div></div>
                        <div><span>Tour Price :</span><?=$tourData['CurrencyCode']?> <?=$tourData['CurrencySymbol']?><?=number_format($tourData['LandCost'])?> / Person</div>
                        <div><span>Total Tour Cost :</span><div class="inline finalPaymentCost"></div></div>
                        
                        <input type="text" class="hidePrice initialCost" name="form[initialCost]" value="<?=$tourData['LandCost']?>" />
                        <input type="text" class="hidePrice initialDeposit" value="<?=$tourData['Deposit']?>" />
                        <input type="text" class="hidePrice currencyCode" name="form[currencyCode]" value="<?=$tourData['CurrencyCode']?>" />
                        <input type="text" class="hidePrice currencySymbol" name="form[currencySymbol]"  value="<?=$tourData['CurrencySymbol']?>" />
                        
                        <input type="text" class="hidePrice" name="form[bookingRef]" value="<?=$_SESSION['bref']?>" />
                        
                        <input type="text" class="hidePrice" name="form[tourID]" value="<?=$tourData['TourID']?>" />
                        <input type="text" class="hidePrice" name="form[tourName]"  value="<?=$tourData['TourName']?>" />
                        <input type="text" class="hidePrice" name="form[schedule]"  value="<?=$tourData['StartDate']?>" />
                        <?php if(isset($tourData['SingleSup']) && !empty($tourData['SingleSup']))  { ?>
                        <input type="text" class="hidePrice" name="form[singlesupplement]"  value="<?=$tourData['SingleSup']?>" />
                       	<?php } ?>
                        
                    </div>
                    
                    <div class="finalPayment" style="position:relative">
                    	<div class="contain">
                    		<!--<div class="txtWhite"><span>Final payment :</span><div class="inline finalPaymentCost"></div></div>-->
                            <div class="txtWhite"><span>Deposit Required :</span><div class="inline tourSummaryDeposit"></div></div>
                            <input type="text" class="hidePrice finalPaymentCostInput" name="form[finalPayment]" />
                            <input type="text" class="hidePrice tourSummaryDepositInput" name="form[deposit]" />
                        </div>
                    </div>
                    <div class="tourSummary backgroundLightGray" style="padding: 2px 0 1px;">
                		<div class="contain">
                        	<div><span>Remaining Balance :</span><div class="inline balanceCost"></div></div>
                        </div>
                    </div>
                </div>
                <br /><br />
                <div class="bold slightlysmallmediumtext">Payment Link will open a new window. Please do not close it until Payment is complete</div>
                <div class="stripePaymentLink"></div>
                
                <span class="smalltext">*Due 60 Days before Departure<br />Total tour cost may change due to single supplement.</span>
                <p>&nbsp;</p>
                <? /* <span class="rbold mediumlargetext txtNavyBlue">BILLING ADDRESS</span>
                <hr />
                <br />
                <label>Street Address: *:</label><input type="text" class="streetaddress" value="" name="form[streetaddress]" placeholder="Street Address" /><br />
                <label>City / Town *: </label><input type="text" class="city" value="" name="form[city]" placeholder="City / Town"  /><br />
                <label>State / Province *: </label><input type="text" class="province" value="" name="form[province]" placeholder="State / Province" /><br />
                <label>Postal / Zip Code *: </label><input type="text" class="postalcode" value="" name="form[postalcode]" placeholder="Postal / Zip Code" /><br />
                <label>Country *: </label><input type="text" class="country" value="" name="form[country]" placeholder="Country" /><br />
                <p>&nbsp;</p>
                <span class="rbold mediumlargetext txtNavyBlue">PAYMENT INFORMATION</span>
                <hr />
                <br />
                <label>Card Holder First Name *: </label><input type="text" class="ccFirstName" value="" name="form[ccFirstName]" required placeholder="Card Holder First Name" /><br />
                <label>Card Holder Last Name *:</label><input type="text" class="ccLastName" value="" name="form[ccLastName]" required placeholder="Card Holder Last Name" /><br />
                <label>Credit Card Number *: </label><input type="text" class="pan" value="" name="form[pan]" placeholder="Credit Card Number"  maxlength="19" required oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"  /><br />
                <label>CVN *: </label><input type="text" class="cvv" value="" name="form[cvv]" placeholder="CVN"  maxlength="5" required oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" /><br />
                <label>Expiry Date *: </label>
                <select class="inline" name="form[CVNmonth]">
                	<?php foreach($months as $mkey=>$mvalue) {?>
                	<option value="<?=sprintf("%02d", $mkey)?>"><?=$mvalue?></option>
                    <?php } ?>
                </select>
                <select class="inline" name="form[CVNyear]">
                	<?php for($icounter=date('Y'); $icounter<=(date('Y')+10); $icounter++) {?>
                	<option value="<?=substr($icounter, -2);?>"><?=$icounter?></option>
                    <?php } ?>
                </select>
                <br />
                
                <label id="empty">&nbsp;</label><input type="checkbox" class="agree" value="1" name="form[agree]" placeholder="Expiry Date" id="agree" /><label class="agreeTANDC" for="agree">I agree to the <a href="<?=LINK_T_AND_C?>" target="_blank">Terms and Conditions</a></label><br />
                
                <input type="button" name="next" class="submitPlan action-button submitccBilling" value="SUBMIT" /> */ ?>
                <input type="button" name="previous" class="previousPlan action-button btnBackToStep4" value="BACK" />
            </fieldset>
            
            <fieldset id="planfinished">
                <h2 class="txtNavyBlue larger">Thank you for your Booking!</h2><br />You will be contacted by an Anderson Vacations representative.
                <iframe src="../submission/thank-you-for-your-booking.php<?php $sid=session_id(); if(!empty($sid)) { echo '?sid='.$sid; } ?>" scrolling="no" frameborder="0" height="70%" width="100%"></iframe>
                <!-- <input type="button" name="previous" class="previousPlan action-button" value="Back" /> -->
            </fieldset>
        </form>
        </div>
        </div>
	
<div id="clear" style="clear:both;"></div>

</div>