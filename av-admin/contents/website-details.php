<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
WEBSITE DETAILS</h1>
<p>&nbsp;</p>






<?php if($view) { ?>
<form method="post" action="website-details">

<div class="dataEntry">
<?php if(isset($_GET['success'])) {?>
    <div class="error txtRed">
        Success Saving Website Details
    </div>
<?php } ?>
<?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    <div class="error txtRed backgroundLightRed"> 
        <?php
        if(isset($WebsiteNameError)) 		{ $errorArray[]	=	"Website Name cannot be left blank"; }
		if(isset($MetaDescriptionError)) 	{ $errorArray[]	=	"Meta Description cannot be left blank"; }
		if(isset($MetaKeywordsError)) 		{ $errorArray[]	=	"Meta Keywords cannot be left blank"; }
		if(isset($PrimaryEmailContactError)){ $errorArray[]	=	"Primary Email Contact needs to be a valid email address"; }
		if(isset($SalesEmailContactError)) 	{ $errorArray[]	=	"Sales Email Contact needs to be a valid email address"; }
		if(isset($PhoneError)) 				{ $errorArray[]	=	"Phone Number must be entered"; }
        echo implode('<br />',$errorArray);
        ?>
    </div>
<?php } ?>

	<div>
    	<label for="form[WebsiteName]" <?php if(isset($WebsiteNameError)) echo 'class="txtRed osbold"'; ?>>Website Name <span class="smalltext">(Cannot Change)</span></label>
        <input id="form[WebsiteName]" name="form[base][WebsiteName]" type="text" placeholder="WebsiteName" <?php if(isset($dataValues['base']['WebsiteName'])) echo 'value="'.$dataValues['base']['WebsiteName'].'"';?> readonly="readonly" disabled="disabled" />
    </div>
    <div>
    	<label for="form[MetaDescription]" <?php if(isset($MetaDescriptionError)) echo 'class="txtRed osbold"'; ?>>Meta Description <span class="smalltext">(Max. 150 Char)</span> <span class="txtRed">*</span></label>
        <textarea id="form[MetaDescription]" name="form[base][MetaDescription]" placeholder="Meta Description" maxlength="150"><?php if(isset($dataValues['base']['MetaDescription'])) echo $dataValues['base']['MetaDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[PrimaryEmailContact]" <?php if(isset($PrimaryEmailContactError)) echo 'class="txtRed osbold"'; ?>>Primary Email Contact <span class="txtRed">*</span></label>
        <input id="form[PrimaryEmailContact]" name="form[base][PrimaryEmailContact]" type="text" placeholder="Primary Email Contact" <?php if(isset($dataValues['base']['PrimaryEmailContact'])) echo 'value="'.$dataValues['base']['PrimaryEmailContact'].'"';?> />
    </div>
    <div>
    	<label for="form[SalesEmailContact]" <?php if(isset($SalesEmailContactError)) echo 'class="txtRed osbold"'; ?>>Sales Email Contact <span class="txtRed">*</span></label>
        <input id="form[SalesEmailContact]" name="form[base][SalesEmailContact]" type="text" placeholder="Sales Email Contact" <?php if(isset($dataValues['base']['SalesEmailContact'])) echo 'value="'.$dataValues['base']['SalesEmailContact'].'"';?> />
    </div>
    <div>
    	<label for="form[Phone]" <?php if(isset($PhoneError)) echo 'class="txtRed osbold"'; ?>>Phone Number <span class="txtRed">*</span></label>
        <input id="form[Phone]" name="form[base][Phone]" type="text" placeholder="Phone" <?php if(isset($dataValues['base']['Phone'])) echo 'value="'.$dataValues['base']['Phone'].'"';?> />
    </div>
    <? if(is_allowed('EditUserGod')) { ?>
    <div>
    	<label for="form[PaymentActive]">Process Payment Active on backend <br /> of website <span class="txtRed">*</span></label>
        <input id="form[PaymentActive]" name="form[base][PaymentActive]" type="checkbox" <?php if(isset($dataValues['base']['PaymentActive']) && $dataValues['base']['PaymentActive']=='Y') echo 'checked';?> />
    </div>
    <? } ?>
    <? if(is_allowed('DisableOnlineBooking')) { ?>
    <div>
    	<label for="form[DisableOnlineBooking]">Override and disable Online Booking<br /> on all tours? <span class="txtRed">*</span></label>
        <input id="form[DisableOnlineBooking]" name="form[base][DisableOnlineBooking]" type="checkbox" <?php if(isset($dataValues['base']['DisableOnlineBooking']) && $dataValues['base']['DisableOnlineBooking']=='Y') echo 'checked';?> />
    </div>
    <? } ?>
</div>

<p>&nbsp;</p>
<ul id="tabs-titles">
	<?php $curIndex=1; foreach($data as $dkey=>$dvalue) { ?>
    <li <?php if($curIndex==1) echo 'class="current"'; ?>> <!-- default (on page load), first one is currently displayed -->
        <?=$dvalue['CurrencyCode']?>
    </li>
    <?php $curIndex++; } ?>
</ul>
<ul id="tabs-contents" class="tourDets">
	<?php foreach($data as $dkey=>$dvalue) { ?>
    <li>
        <div class="content">
        	<div class="table">
            	<div class="row">
                	<div class="cell">Banner Message Background Color</div>
                    <div class="cell"></div>
                    <div class="cell">
                    	<select name="webDetails[Country][<?=$dkey?>][BannerMsgColor]" class="ColorSelect" <?php if(isset($dataValues['Country'][$dkey]['BannerColorHex'])) echo 'style="background-color:#'.$dataValues['Country'][$dkey]['BannerColorHex'].'; color:#'.$dataValues['Country'][$dkey]['BannerFont'].'"';?>>
                        	<?php foreach($colors as $ckey=>$cvalue) {?>
                        	<option value="<?=$ckey?>" style="background:#<?=$cvalue['ColorHex']?>; color:#<?=$cvalue['FontColor']?>;" <?php if(isset($dataValues['Country'][$dkey]['BannerMsgColor']) && $dataValues['Country'][$dkey]['BannerMsgColor']==$ckey) echo 'selected'; ?>><?=$cvalue['ColorName']?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            	<div class="row">
                	<div class="cell">Banner Message<br />Phone Lines Down</div>
                    <div class="cell"><input name="webDetails[Country][<?=$dkey?>][PhoneDownActive]" value="Y" type="checkbox" <?php if(isset($dataValues['Country'][$dkey]['PhoneDownActive']) && $dataValues['Country'][$dkey]['PhoneDownActive']=="Y") echo 'checked';?> /></div>
                    <div class="cell"><textarea class="message" name="webDetails[Country][<?=$dkey?>][PhoneDown]"><?php if(isset($dataValues['Country'][$dkey]['PhoneDown'])) echo nl2br($dataValues['Country'][$dkey]['PhoneDown']);?></textarea></div>
                </div>
				<div class="row">
                	<div class="cell">Banner Message<br />Power Outage</div>
                    <div class="cell"><input name="webDetails[Country][<?=$dkey?>][PowerOutageActive]" value="Y" type="checkbox" <?php if(isset($dataValues['Country'][$dkey]['PowerOutageActive']) && $dataValues['Country'][$dkey]['PowerOutageActive']=="Y") echo 'checked';?> /></div>
                    <div class="cell"><textarea class="message" name="webDetails[Country][<?=$dkey?>][PowerOutage]"><?php if(isset($dataValues['Country'][$dkey]['PowerOutage'])) echo nl2br($dataValues['Country'][$dkey]['PowerOutage']);?></textarea></textarea></div>
                </div>
                <div class="row">
                	<div class="cell">Banner Message<br />Internet Down</div>
                    <div class="cell"><input name="webDetails[Country][<?=$dkey?>][InternetDownActive]" value="Y" type="checkbox" <?php if(isset($dataValues['Country'][$dkey]['InternetDownActive']) && $dataValues['Country'][$dkey]['InternetDownActive']=="Y") echo 'checked';?> /></div>
                    <div class="cell"><textarea class="message" name="webDetails[Country][<?=$dkey?>][InternetDown]"><?php if(isset($dataValues['Country'][$dkey]['InternetDown'])) echo nl2br($dataValues['Country'][$dkey]['InternetDown']);?></textarea></textarea></div>
                </div>
                <div class="row">
                	<div class="cell">Banner Message<br />Custom Message</div>
                    <div class="cell"><input name="webDetails[Country][<?=$dkey?>][CustomMsgActive]" value="Y" type="checkbox" <?php if(isset($dataValues['Country'][$dkey]['CustomMsgActive']) && $dataValues['Country'][$dkey]['CustomMsgActive']=="Y") echo 'checked';?> /></div>
                    <div class="cell"><textarea class="message" name="webDetails[Country][<?=$dkey?>][CustomMsg]"><?php if(isset($dataValues['Country'][$dkey]['CustomMsg'])) echo nl2br($dataValues['Country'][$dkey]['CustomMsg']);?></textarea></textarea></div>
                </div>
			</div>
            <div class="table">
                <div class="row">
                	<hr />
                </div>
            </div>
            <div class="table">
            	<div class="row">
                	<div class="cell">Pop Up Background Color</div>
                    <div class="cell"></div>
                    <div class="cell">
                    	<select name="webDetails[Country][<?=$dkey?>][PopUpColor]" class="ColorSelect" <?php if(isset($dataValues['Country'][$dkey]['PopupColorHex'])) echo 'style="background-color:#'.$dataValues['Country'][$dkey]['PopupColorHex'].'; color:#'.$dataValues['Country'][$dkey]['PopupFont'].'"';?>>
                        	<?php foreach($colors as $ckey=>$cvalue) {?>
                        	<option value="<?=$ckey?>" style="background:#<?=$cvalue['ColorHex']?>; color:#<?=$cvalue['FontColor']?>;" <?php if(isset($dataValues['Country'][$dkey]['PopupColor']) && $dataValues['Country'][$dkey]['PopupColor']==$ckey) echo 'selected'; ?>><?=$cvalue['ColorName']?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                	<div class="cell">Pop Up Message</div>
                    <div class="cell"><input name="webDetails[Country][<?=$dkey?>][PopupActive]" value="Y"  type="checkbox" <?php if(isset($dataValues['Country'][$dkey]['PopupActive']) && $dataValues['Country'][$dkey]['PopupActive']=="Y") echo 'checked';?> /></div>
                    <div class="cell"><textarea class="message" name="webDetails[Country][<?=$dkey?>][PopupMsg]"><?php if(isset($dataValues['Country'][$dkey]['PopupMsg'])) echo nl2br($dataValues['Country'][$dkey]['PopupMsg']);?></textarea></textarea></div>
                </div>
                
            </div>
        </div>
    </li>
    <?php } ?>
</ul>
<div class="clearfloat"></div>
<p>&nbsp;</p>
<input type="submit" value="SAVE ALL WEBSITE DETAILS">

</form>
<script>
	$(".ColorSelect").change(function() {
		<?php foreach($colors as $ckey=>$cvalue) {?>
			if ($(this).val() == "<?=$ckey?>") {
				$(this).css('background-color', '#<?=$cvalue['ColorHex']?>');
				$(this).css('color', '#<?=$cvalue['FontColor']?>');
			}
		<?php } ?>
	});
</script>
<script>
	tinymce.init({
		selector:'.message',
		height: 200,
		width: '100%',
		menubar: false,
		plugins: [
    'advlist autolink lists link image charmap print preview anchor textcolor',
    'searchreplace visualblocks code fullscreen',
    'insertdatetime media table paste code help wordcount'
  ],
  toolbar: 'formatselect | fontsizeselect | bold italic underline strikethrough | bullist numlist | link | code',
  fontsize_formats: '11px 12px 14px 16px 18px 21px 24px 27px 30px 33px 36px',
   link_assume_external_targets: true
	});
</script>


<?php } ?>
  