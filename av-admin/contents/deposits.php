<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
DEPOSIT DETAILS</h1>
<p>&nbsp;</p>






<?php if($view) { ?>
<form method="post" action="deposits">

<div class="dataEntry">
<?php if(isset($_GET['success'])) {?>
    <div class="error txtRed">
        Success Saving Deposit Details
    </div>
<?php } ?>
<?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    <div class="error txtRed backgroundLightRed"> 
        <?php
        if(isset($DefaultDepositValueError)) 		{ $errorArray[]	=	"Default Deposit Value cannot be left blank"; }
        echo implode('<br />',$errorArray);
        ?>
    </div>
<?php } ?>

	<div>
    	<label for="form[DefaultDepositValue]" <?php if(isset($DefaultDepositValueError)) echo 'class="txtRed osbold"'; ?>>Default Deposit Value (for all tours with Individual Tour Deposit value not specified)</label><br />
        <input id="form[DefaultDepositValue]" name="form[DefaultDepositValue]" type="text" placeholder="Default Deposit Value" <?php if(isset($dataValues['DefaultDepositValue'])) echo 'value="'.$dataValues['DefaultDepositValue'].'"';?>/>
    </div>
	<div>
    	<label for="form[SaleDepositValue]">Sale Deposit Value (not activated less bottom checkmark is ticked)</label><br />
        <input id="form[SaleDepositValue]" name="form[SaleDepositValue]" type="text" placeholder="Sale Deposit Value" <?php if(isset($dataValues['SaleDepositValue'])) echo 'value="'.$dataValues['SaleDepositValue'].'"';?>/>
    </div>
	
	<div>
    	<label for="form[OverrideEscorted]">Override All Escorted (Classic and Distinction) Tours with Sale Deposit Value</label>&nbsp;
        <input id="form[OverrideEscorted]" name="form[OverrideEscorted]" value="Y"  type="checkbox" <?php if(isset($dataValues['OverrideEscorted']) && $dataValues['OverrideEscorted']=="Y") echo 'checked';?> />
    </div>
	<br />
	<hr />
	<br />
	<div>
    	<label for="form[CustomAddonPricenote]">Custom Addon Pricing Footnote for Custom Tours (Custom and Partner) (not activated less bottom checkmark is ticked)</label>
        <textarea class="message" name="form[CustomAddonPricenote]"><?php if(isset($dataValues['CustomAddonPricenote'])) echo nl2br($dataValues['CustomAddonPricenote']);?></textarea>
    </div>
	<div>
    	<label for="form[OverrideCustom]">Add on above message to Custom and Partner tours Pricing Footnote</label>&nbsp;
        <input id="form[OverrideCustom]" name="form[OverrideCustom]" value="Y"  type="checkbox" <?php if(isset($dataValues['OverrideCustom']) && $dataValues['OverrideCustom']=="Y") echo 'checked';?> />
    </div>

</div>


	
<div class="clearfloat"></div>
<p>&nbsp;</p>
<input type="submit" value="SAVE ALL DEPOSIT DETAILS">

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
  