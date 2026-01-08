<?php
$countries  =   $object->getCountries();
?>
<!-- Popup -->
<div id="gotaquestion-popup" class="modal">
    <form id="gotaquestionform" action="" method="post">
        <fieldset>
            <input type="hidden" name="form[hash]" value>
            <div class="title rbold">
                GOT A QUESTION ?
            </div>
            <div class="content">
                <?php if (!empty($_GET['gclid'])) { ?> 
                <input type="hidden" name="gclid" value="<?=$_GET['gclid']?>">
                <?php } ?>
                <div><span class="sprites phone"></span> You can call us at <strong>1-866-814-7378</strong></div>
                <div>
                    <label>Name: </label><br />
                    <input type="text" placeholder="Your Name" name="form[name]" />
                </div>
                <div>
                    <label>E-mail Address: </label><br />
                    <input type="text" placeholder="Your Email" name="form[email]" />
                </div>
                <div>
                    <label>Country: </label><br>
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
                <div>
                    <input type="checkbox" name="form[travelagent]" id="areYouTravelagentContact1">
                    <label for="areYouTravelagentContact1">I'm a Travel Agent</label>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <input type="checkbox" name="form[newsletterSubscribe]" id="newsletterSubscribeContact1">
                    <label for="newsletterSubscribeContact1">Sign up for our newsletter?</label>
                </div>
                <div style="display: none;" id="gotAQuestionConsentRow">
                    <input type="checkbox" name="form[consent]" id="gotAQuestionConsent">
                    <label for="gotAQuestionConsent">I consent to receiving e-newsletters from Anderson Vacations</label>
                </div>
                <div>
                    <label>Question or Comments: </label><br />
                    <textarea placeholder="Type in your question here..." name="form[message]"></textarea>
                </div>
                <div>
                	<input type="hidden" value="<?=(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";?>" name="form[currentPage]" />
                    <!-- Submit button -->
                    <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium">
                        <input type="button" class="submit-button" value="SEND MESSAGE" />
                    </a>
                </div>
            </div>
        </fieldset>
        <fieldset>
            <div class="title rbold">GOT A QUESTION ?</div>
            <div class="content">
                <span class="sprites newslettersubscribe"></span>
                <h1 class="rregular av_got_a_question_confirmation">Thank you!</h1>
                <p>Your inquiry has been sent to us successfully. Someone will contact you very soon.</p>
            </div>
        </fieldset>
    </form>
</div>
<script type="text/javascript">
	
	$('form#gotaquestionform input[id="areYouTravelagentContact1"]').on('click', function(){
		if($(this).is(':checked')) {
			$('h1.av_got_a_question_confirmation').addClass('av_got_a_question_ta_confirmation');
		} else {
			$('h1.av_got_a_question_confirmation').removeClass('av_got_a_question_ta_confirmation');
		}
	});
	
    $('input[name="form[newsletterSubscribe]"]').on('click', function(){
        if ($(this).is(':checked')) {
            $('#gotAQuestionConsentRow').show();
        }
        else {
            $('#gotAQuestionConsentRow').hide();
            $('input[name="form[consent]"]').prop('checked', false);
        }
    });
</script>
