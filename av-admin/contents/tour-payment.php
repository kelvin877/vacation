<h1>Process Payment</h1>
<p>&nbsp;</p>
<?php if ($confirmPayment) { ?>
<!-- <a href="tour-payment" target="_self" class="button">&larr; BACK</a>
<p>&nbsp;</p> -->
<?php if($paymentProcessActive=='N'){ ?>
Processing Payments is currently in maintenance. Please Contact IT for assistance.
<? } else {?>
<form method="post" action="tour-payment" id="paymentForm">
    <div class="dataEntry">
        <?php if ($paymentSuccess) { ?>
        <div class="done">The payment has been processed successfully. The receipt has been sent to your email address.</div>
        <?php } else if ($paymentFailed) { ?>
        <div class="error txtRed"><?=$_GET['message']?></div>
        <?php } ?>
        <span class="txtRed">* Required</span>
        <div>
            <label>Tour Code <span class="txtRed">*</span>:</label>
            <? /* <select name="confirm[TourCode]" required>
                <option default selected value>Select a Tour Code</option>
                <?php foreach ($tourCodes as $tourCode) { ?>
                <option value="<?=$tourCode?>"<?=isset($_SESSION['obpayment']['TourCode']) && $_SESSION['obpayment']['TourCode'] == $tourCode ? ' selected' : ''?>><?=$tourCode?></option>
                <?php } ?>
            </select> */ ?>
            <input type="text" name="confirm[TourCode]" required <? if(isset($_SESSION['obpayment']['TourCode'])) { echo 'value="'.$_SESSION['obpayment']['TourCode'].'"'; } ?> maxlength="6">
        </div>
        <div>
            <label>Amount <span class="txtRed">*</span>:</label>
            <input type="number" name="confirm[Price]" required <? if(isset($_SESSION['obpayment']['Price'])) { echo 'value="'.$_SESSION['obpayment']['Price'].'"'; } ?>>
        </div>
        <div>
            <label>Currency <span class="txtRed">*</span>:</label>
            <select name="confirm[Currency]" required>
            <?php foreach ($currencies as $currency) { ?>
                <option value="<?=strtolower($currency['CurrencyCode'])?>" <? if(isset($_SESSION['obpayment']['Currency']) && $_SESSION['obpayment']['Currency']==strtolower($currency['CurrencyCode'])) { echo 'selected'; } ?>><?=$currency['CurrencyCode']?></option>
            <?php } ?>
            </select>
        </div>
        <div>
            <label class="floatleft" style="margin-right: 4px;">Description:</label>
            <textarea name="confirm[Description]"><? if(isset($_SESSION['obpayment']['Description'])) { echo $_SESSION['obpayment']['Description']; } ?></textarea>
        </div>
        <div class="ossbold mediumlargetext">Billing Information:</div>
        <div>
            <label>Street Address <span class="txtRed">*</span>:</label>
            <input type="text" name="confirm[Address]" required <? if(isset($_SESSION['obpayment']['Address'])) { echo 'value="'.$_SESSION['obpayment']['Address'].'"'; } ?>>
        </div>
        <div>
            <label>City / Town <span class="txtRed">*</span>:</label>
            <input type="text" name="confirm[City]" required <? if(isset($_SESSION['obpayment']['City'])) { echo 'value="'.$_SESSION['obpayment']['City'].'"'; } ?>>
        </div>
        <div>
            <label>State / Province <span class="txtRed">*</span>:</label>
            <input type="text" name="confirm[Province]" required <? if(isset($_SESSION['obpayment']['Province'])) { echo 'value="'.$_SESSION['obpayment']['Province'].'"'; } ?>>
        </div>
        <div>
            <label>Postal / Zip Code <span class="txtRed">*</span>:</label>
            <input type="text" name="confirm[PostalCode]" required <? if(isset($_SESSION['obpayment']['PostalCode'])) { echo 'value="'.$_SESSION['obpayment']['PostalCode'].'"'; } ?>>
        </div>
        <div>
            <label>Country <span class="txtRed">*</span>:</label>
            <select name="confirm[Country]" required>
                <option disabled selected value>Select a country</option>
                <?php foreach ($countries as $country) { ?>
                <option value="<?=!empty($country['CountryName2']) ? $country['CountryName2'] : $country['CountryName1']?>"  <? if(isset($_SESSION['obpayment']['Country']) && $_SESSION['obpayment']['Country']==(!empty($country['CountryName2']) ? $country['CountryName2'] : $country['CountryName1'])) { echo 'selected'; } ?>><?=!empty($country['CountryName2']) ? $country['CountryName2'] : $country['CountryName1']?></option>
                <?php } ?>
            </select>
        </div>
        <div class="ossbold mediumlargetext">Payment Information:</div>
        <div>
            <label>Credit Card First Name <span class="txtRed">*</span>:</label>
            <input type="text" name="confirm[CCFirstName]" required>
        </div>
        <div>
            <label>Credit Card Last Name <span class="txtRed">*</span>:</label>
            <input type="text" name="confirm[CCLastName]" required>
        </div>
        <div>
            <label>Credit Card Number <span class="txtRed">*</span>:</label>
            <input type="number" name="confirm[CCNumber]" maxlength="19" required oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
        </div>
        <div>
            <label>CVN <span class="txtRed">*</span>:</label>
            <input type="number" name="confirm[CVN]" maxlength="5" required oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
        </div>
        <div>
            <label>Expiry Date <span class="txtRed">*</span>:</label>
            <select name="confirm[ExpiryMonth]" required>
                <?php foreach ($months as $key => $value) { ?> 
                <option value="<?=sprintf("%02d", $key)?>"><?=$value?></option>
                <?php } ?>
            </select>
            <select name="confirm[ExpiryYear]">
                <?php for ($i = date('Y'); $i <= (date('Y') + 10); $i++) { ?>
                <option value="<?=substr($i, -2);?>"><?=$i?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    <p>&nbsp;</p>
    <input type="submit" value="PROCESS PAYMENT">
</form>
<?php } }?>