<script>
    $(document).ready(function(){
        let currencies  =   <?=json_encode($currencies)?>;
        
        $('#overwriteCurrency').on('change', function(){
            let departureCountry    =   $(this).val();
            
            $('#overwriteInfo').empty();
            $('#overwriteInfo').html('The current exchange rate from $ CAD to ' + currencies[departureCountry]['CurrencySymbol'] + ' ' + currencies[departureCountry]['CurrencyCode'] + ' is ' + currencies[departureCountry]['ExchangeRate']);

            
            if ($('#overwriteInfo').hasClass('hidden')) {
                $('#overwriteInfo').removeClass('hidden');
            }
            if ($('#overwriteWarning').hasClass('hidden')) {
                $('#overwriteWarning').removeClass('hidden');
            }
            if ($('#overwriteSubmit').hasClass('hidden')) {
                $('#overwriteSubmit').removeClass('hidden');
            }
        });
    });
</script>
<h1>
<?php if ($overwrite) { echo 'OVERWRITE PRICES'; }
else { 
    if($add) echo 'ADD ';
    if($edit) echo 'EDIT ';
    if($delete) echo 'DELETE ';
    ?>
CURRENCY
<?php } ?>
</h1>
<p>&nbsp;</p>

<?php if ($overwrite) { ?>
<a href="currencies" class="button">&larr; &nbsp; BACK</a>
<p>&nbsp;</p>
<form method="post" action="currencies">
    <div class="dataEntry">
        <?php if ($overwriteSuccess) { ?>
        <div class="success" style="text-align: left; border: 1px solid green; padding: 10px;">
            <?=$overwriteCurrency?> prices have been overwritten successfully.
        </div>
        <?php } ?>
        Select a currency whose prices (land costs and single supplements) will be overwritten against the Canadian exchange rate:<br>
        <div>
            <select name="overwrite[DepartureCountry]" id="overwriteCurrency">
                <option value selected disabled>Select a currency</option>
                <?php foreach ($currencies as $departureCountry => $currency) { ?>
                <option value="<?=$departureCountry?>"><?=$currency['CurrencySymbol'] . " " . $currency['CurrencyCode']?></option>
                <?php } ?>
            </select>
        </div>
        <div id="overwriteInfo" class="hidden"></div>
        <div id="overwriteWarning" class="hidden txtRed bold">
            Are you sure you want to overwrite the prices?<br>
            Please note that these changes cannot be reverted!
        </div>
        <div id="overwriteSubmit" class="hidden">
            <input type="submit" value="OVERWRITE PRICES">
        </div>
    </div>
</form>
<?php } ?>

<?php if($add || $edit) { ?>
<a href="currencies" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="currencies">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Currency
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($CurrencyCodeError)) 	{ $errorArray[]	=	"Currency Code cannot be left blank"; }
			if(isset($CurrencyNameError)) 	{ $errorArray[]	=	"Currency Name cannot be left blank"; }
			if(isset($CurrencySymbolError))	{ $errorArray[]	=	"Currency Symbol cannot be left blank"; }
			if(isset($ExchangeRateError))	{ $errorArray[]	=	"Please enter an Exchange Rate"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
	<div>
    	<label for="form[CurrencyCode]" <?php if(isset($CurrencyCodeError)) echo 'class="txtRed osbold"'; ?>>Currency Code <span class="txtRed">*</span></label>
        <input id="form[CurrencyCode]" name="form[CurrencyCode]" type="text" placeholder="Currency Code" <?php if(isset($dataValues['CurrencyCode'])) echo 'value="'.$dataValues['CurrencyCode'].'"';?> />
    </div>
    <div>
    	<label for="form[CurrencyName]" <?php if(isset($CurrencyNameError)) echo 'class="txtRed osbold"'; ?>>Currency Name <span class="txtRed">*</span></label>
        <input id="form[CurrencyName]" name="form[CurrencyName]" type="text" placeholder="Currency Name" <?php if(isset($dataValues['CurrencyName'])) echo 'value="'.$dataValues['CurrencyName'].'"';?> />
    </div>
    <div>
    	<label for="form[CurrencySymbol]" <?php if(isset($CurrencySymbolError)) echo 'class="txtRed osbold"'; ?>>Currency Symbol <span class="txtRed">*</span></label>
        <input id="form[CurrencySymbol]" name="form[CurrencySymbol]" type="text" placeholder="Currency Symbol" <?php if(isset($dataValues['CurrencySymbol'])) echo 'value="'.$dataValues['CurrencySymbol'].'"';?> />
    </div>
    <div>
    	<label for="form[ExchangeRate]" <?php if(isset($ExchangeRateError)) echo 'class="txtRed osbold"'; ?>>Exchange Rate <span class="txtRed">*</span></label>
        <input id="form[ExchangeRate]" class="priceOnly" name="form[ExchangeRate]" type="text" placeholder="Exchange Rate"  <?php if(isset($dataValues['ExchangeRate'])) echo 'value="'.$dataValues['ExchangeRate'].'"';?> />
    </div>
    
    <div>
    	<label for="form[ExchangeRateArchive]">Exchange Rate Disabled? <span class="txtRed">*</span></label>
        <select id="form[ExchangeRateArchive]" name="form[ExchangeRateArchive]">
        	<option value="Y" <?php if(isset($dataValues['ExchangeRateArchive']) && $dataValues['ExchangeRateArchive']=="Y") echo 'selected';?>>Yes</option>
            <option value="N" <?php if(isset($dataValues['ExchangeRateArchive']) && $dataValues['ExchangeRateArchive']=="N") echo 'selected';?>>No</option>
        </select>
    </div>
    
    <div>
    	<label for="form[BookingOnlineAvailable]">Show Online Booking Button? <span class="txtRed">*</span></label>
        <select id="form[BookingOnlineAvailable]" name="form[BookingOnlineAvailable]">
        	<option value="Y" <?php if(isset($dataValues['BookingOnlineAvailable']) && $dataValues['BookingOnlineAvailable']=="Y") echo 'selected';?>>Yes</option>
            <option value="N" <?php if(isset($dataValues['BookingOnlineAvailable']) && $dataValues['BookingOnlineAvailable']=="N") echo 'selected';?>>No</option>
        </select>
    </div>
    
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
    
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> CURRENCY" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="currencies" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="currencies">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete currency ' <span class="txtRed"><?=$dataValues['CurrencyCode'].' '.$dataValues['CurrencyName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE CURRENCY" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddCurrency')) {?><a href="currencies&add" class="button">Add Currency</a>
<?php if (is_allowed('OverwriteLandPrices')) { ?> <a href="currencies&overwrite" class="button">Overwrite Prices</a> <?php } ?>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted currency by: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="currencies">
        <select name="searchType">
            <option value="CurrencyCode">Code</option>
            <option value="CurrencyName">Name</option>
            <option value="CurrencySymbol">Symbol</option>
            <option value="ExchangeRate">Exchange Rate</option>
            <option value="ExchangeRateArchive">Exchange Rate Disabled</option>
            <option value="BookingOnlineAvailable">Booking Online Available</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="currencies">
    	Currencies Per Page:
        <select name="perPage" onchange="this.form.submit()">
            <option value="15" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="15") echo 'selected'; ?>>15</option>
            <option value="30"<?php if(isset($_GET['perPage']) && $_GET['perPage']=="30") echo 'selected'; ?>>30</option>
            <option value="50"<?php if(isset($_GET['perPage']) && $_GET['perPage']=="50") echo 'selected'; ?>>50</option>
        </select>
	</form>
</div>
<div class="clearfloat"></div><br />All Exchange Rate against the CAD (Canadian Dollar)<br />
<?php if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { ?>
	<br />
	<div class="txtNavyBlue">Showing Search Results for ' <span class="ossbold"><?=$_GET['searchTerm']?></span> '</div>
<?php }?>
<br />
<div class="table tableDetails">
	<div class="row">
    	<?php if(is_allowed('UpdateCurrency')) {?><div class="cell small"></div><?php } ?>
    	<div class="cell">Code</div>
        <div class="cell">Name</div>
        <div class="cell">Symbol</div>
        <div class="cell">Exchange Rate</div>
        <div class="cell">Exchange Rate Disabled</div>
        <div class="cell">Booking Online Available</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteCurrency')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateCurrency')) {?><div class="cell small"><a href="currencies&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['CurrencyName']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['CurrencyCode']; ?></div>
        <div class="cell thirdwidth"><?php echo $uvalue['CurrencyName']; ?></div>
        <div class="cell"><?php echo $uvalue['CurrencySymbol']; ?></div>
        <div class="cell"><?php echo $uvalue['ExchangeRate']; ?></div>
        <div class="cell"><?php if($uvalue['ExchangeRateArchive']=='Y') echo 'Yes'; else echo 'No'; ?></div>
        <div class="cell"><?php if($uvalue['BookingOnlineAvailable']=='Y') echo 'Yes'; else echo 'No'; ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteCurrency')) {?><div class="cell small"><a href="currencies&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['CurrencyName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="currencies<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  