<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
TOURS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="tours" class="button">&larr; &nbsp;BACK</a>
<?php
if ($edit) {
?>
<div class="floatright">
    <label>Language:</label>
    <select id="language">
        <option value="EN" selected>English</option>
        <option value="FR" <?php if (!empty($_GET['language']) && $_GET['language'] == 'FR') echo "selected"; ?>>French</option>
    </select>
</div>
<?php
}
?>
<p>&nbsp;</p>
<form method="post" action="tours" enctype="multipart/form-data">
<?php if (isset($_GET['admin'])) { ?> 
<input type="hidden" name="admin">
<?php } ?>
<?php 
if ((isset($_GET['edit']) || isset($_POST['form']['id'])) && $dataValues !== false) { 
?>
<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php 
}
if (!empty($_GET['language']) || !empty($_POST['form']['language'])) {
?>
<input type="hidden" name="form[language]" value="<?=!empty($_GET['language']) ? $_GET['language'] : $_POST['form']['language']?>">
<input type="hidden" name="form[originalID]" value="<?=!empty($_GET['edit']) ? $_GET['edit'] : $_POST['form']['originalID']?>">
<?php
}
?>
<?php if (isset($_GET['admin'])) { ?> <input type="hidden" name="admin"> <?php } ?>
<div class="dataEntry">
    <div class="floatleft third2width">
    <span class="txtRed">* Required</span><br>
    <?php if (!$editable) echo '<span class="txtNavyBlue">** Language Independent (not editable)</span><br>'; ?>
    Please Refrain from using Tour Codes starting with the letter 'A'.
    	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Tour
    	</div>
		<?php } ?>
        <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
            <div class="error txtRed backgroundLightRed"> 
                <?php
				if(isset($TourExists[$_POST['form']['base']['TourID']]))	{ $errorArray[]	=	"Tour Code already exists in the Database, try again!"; }
                if(isset($TourIDError)) 	                                { $errorArray[]	=	"Tour Code cannot be left blank"; }
                if(isset($TourNameError)) 	                                { $errorArray[]	=	"Tour Name cannot be left blank"; }
                if(isset($TourDescriptionError))	                        { $errorArray[]	=	"Tour Description cannot be left blank"; }
				if(isset($TourMetaDescriptionError))	                    { $errorArray[]	=	"Tour Meta Description cannot be left blank"; }
                if(isset($DurationError))	                                { $errorArray[]	=	"Please state the Duration of the tour"; }
                echo implode('<br />',$errorArray);
                ?>
            </div>
        <?php } ?>
        <div>
            <label for="form[TourID]" <?php if(isset($TourIDError)) echo 'class="txtRed osbold"'; ?>>Tour Code <span class="txtRed">*</span></label>
            <input id="form[TourID]" name="form[base][TourID]" type="text" placeholder="Tour Code" <?php if(isset($dataValues['TourID'])) echo 'value="'.$dataValues['TourID'].'"'; else if (!empty($_GET['edit'])) echo 'value="' . $_GET['edit'] . '"'; else if (!empty($_POST['form']['originalID'])) echo 'value="' . $_POST['form']['originalID'] . '"'; ?> maxlength="5" <?php if((isset($_GET['edit']) || isset($_POST['form']['id']) || !$editable) && !isset($_GET['admin'])) { echo 'disabled'; } else { echo 'required'; } ?> />
        </div>
        <div>
            <label for="form[TourName]" <?php if(isset($TourNameError)) echo 'class="txtRed osbold"'; ?>>Tour Name <span class="txtRed">*</span></label>
            <input id="form[TourName]" name="form[base][TourName]" type="text" placeholder="Tour Name" <?php if(isset($dataValues['TourName'])) echo 'value="'.$dataValues['TourName'].'"';?> />
        </div>
        <!-- URL -->
        <div>
            <label for="form[TourFriendlyUrl]" <?php if(isset($TourFriendlyUrlError))echo 'class="txtRed osbold"'; ?>>Tour URL <br /><span class="smalltext">If not set, URL is created based on the tour name</span> <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></label>
            <input id="form[TourFriendlyUrl]" name="form[base][TourFriendlyUrl]" type="text" placeholder="Tour URL" <?php if(isset($dataValues['TourFriendlyUrl'])) echo 'value="'.$dataValues['TourFriendlyUrl'].'"'; if (isset($originalData['TourFriendlyUrl'])) echo 'value="' . $originalData['TourFriendlyUrl'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[base][TourFriendlyUrl]" value="<?=!empty($dataValues['TourFriendlyUrl']) ? $dataValues['TourFriendlyUrl'] : $originalData['TourFriendlyUrl']; ?>">
            <?php
            }      
            ?>
        </div>
        <div>
            <label for="form[TourMetaTitle]" <?php if(isset($TourMetaTitleError)) echo 'class="txtRed osbold"' ; ?>>Tour Meta Title </label>
            <input type="text" id="form[TourMetaTitle]" name="form[base][TourMetaTitle]" placeholder="Tour Meta Title" maxlength="250" <?php if(isset($dataValues['TourMetaTitle'])) echo "value='".$dataValues['TourMetaTitle']."'"; ?> />
        </div>
        <div>
            <label for="form[TourMetaKeywords]" <?php if(isset($TourMetaKeywordsError)) echo 'class="txtRed osbold"' ; ?>>Tour Meta Keyword</label>
            <input type="text" id="form[TourMetaKeywords]" name="form[base][TourMetaKeywords]" placeholder="Tour Meta Keyword" maxlength="250" <?php if(isset($dataValues['TourMetaKeywords'])) echo "value='".$dataValues['TourMetaKeywords']."'"; ?> />
        </div>
        <div>
            <label for="form[TourMetaDescription]" <?php if(isset($TourMetaDescriptionError)) echo 'class="txtRed osbold"'; ?>>Tour Meta Description<br /><span class="smalltext">(SEO - 150 Max Char)<br />If Empty, will use the Tour Description</span></label>
            <textarea id="form[TourMetaDescription]" name="form[base][TourMetaDescription]" placeholder="Tour Meta Description" maxlength="150" /><?php if(isset($dataValues['TourMetaDescription'])) echo $dataValues['TourMetaDescription'];?></textarea>
        </div>
        <div>
            <label for="form[TourDescription]" <?php if(isset($TourDescriptionError)) echo 'class="txtRed osbold"'; ?>>Tour Description <span class="txtRed">*</span></label>
            <textarea id="form[TourDescription]" name="form[base][TourDescription]" placeholder="Tour Description" /><?php if(isset($dataValues['TourDescription'])) echo $dataValues['TourDescription'];?></textarea>
        </div>
        
        <div>
            <label for="form[SeoH1Title]" <?php if(isset($SeoH1TitleError)) echo 'class="txtRed osbold"'; ?>>SeoH1Title<br /><span class="smalltext">(Default is 'Trip Description')</span></label>
            <input id="form[SeoH1Title]" name="form[base][SeoH1Title]" type="text" placeholder="Seo H1 Title" <?php if(isset($dataValues['SeoH1Title'])) echo 'value="'.$dataValues['SeoH1Title'].'"';?> />
        </div>
        
        <div class="chooseLoc">
            <label for="form[StartLoc]" <?php if(isset($StartLocError)) echo 'class="txtRed osbold"'; ?>>Starting Location <span class="txtRed">*</span> <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></label>
            <select id="regionSelect" <?php if (!$editable) echo "style='display: none';"; ?>>
                <option>SELECT A REGION FIRST</option>
                <?php foreach($regions as $rkey=>$rvalue){ ?>
                <option value="<?=$rkey?>"><?=$rvalue['RegionName']?></option>
                <?php } ?>
            </select>
            <select id="destinationSelect" <?php if (!$editable) echo "style='display: none';"; ?>> 
                <option>&#8592;</option>
            </select>
            <select id="placeSelect" name="form[base][StartLoc]" <?php if (!$editable) echo "disabled"; ?>> 
                <?php if(isset($dataValues['StartLoc']) || isset($originalData['StartLoc'])) {?>
                <?php foreach($places as $dkey=>$dvalue){ ?>
                <option value="<?=$dkey?>" <?php if($dkey==$dataValues['StartLoc']) echo "selected"; if($dkey == $originalData['StartLoc']) echo "selected"; ?>><?=$dvalue['PlaceName']?></option>
                <?php } ?>
                <?php } else { ?>
                <option>&#8592;</option>
                <?php } ?>
            </select>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[base][StartLoc]" value="<?=!empty($dataValues['StartLoc']) ? $dataValues['StartLoc'] : $originalData['StartLoc']; ?>">
            <?php
            }      
            ?>
        </div>
        
        <div class="chooseLoc">
            <label for="form[EndLoc]" <?php if(isset($StartLocError)) echo 'class="txtRed osbold"'; ?>>Ending Location <span class="txtRed">*</span> <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></label>
            <select id="regionSelect2" <?php if (!$editable) echo "style='display: none;'"; ?>>
                <option>SELECT A REGION FIRST</option>
                <?php foreach($regions as $rkey=>$rvalue){ ?>
                <option value="<?=$rkey?>"><?=$rvalue['RegionName']?></option>
                <?php } ?>
            </select>
            <select id="destinationSelect2" <?php if (!$editable) echo "style='display: none;'"; ?>> 
                <option>&#8592;</option>
            </select>
            <select id="placeSelect2" name="form[base][EndLoc]" <?php if (!$editable) echo "disabled"; ?>> 
                <?php if(isset($dataValues['EndLoc']) || isset($originalData['EndLoc'])) {?>
                <?php foreach($places as $dkey=>$dvalue){ ?>
                <option value="<?=$dkey?>" <?php if($dkey==$dataValues['EndLoc']) echo "selected"; if($dkey == $originalData['EndLoc']) echo "selected"; ?>><?=$dvalue['PlaceName']?></option>
                <?php } ?>
                <?php } else { ?>
                <option>&#8592;</option>
                <?php } ?>
            </select>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[base][EndLoc]" value="<?=!empty($dataValues['EndLoc']) ? $dataValues['EndLoc'] : $originalData['EndLoc'];?>">
            <?php
            }      
            ?>
        </div>
        <div>
            <label for="form[PricingFootnote]">Pricing Footnote</label>
            <textarea id="form[PricingFootnote]" name="form[base][PricingFootnote]" placeholder="Pricing Footnote" /><?php if(isset($dataValues['PricingFootnote'])) echo $dataValues['PricingFootnote'];?></textarea>
        </div>
        <div>
            <label for="form[DepositFootnote]">Deposit Footnote<br /><span class="smalltext">Replaces the <a style="text-decoration:dotted;" title="Reserve your spot today with a $XXX transferable deposit. Some trips will require a larger deposit. Final payment is due XX days prior to departure. A reservation made within XX days of departure requires full payment at time of booking. Prices are in XXX `CURRENCY` (XXX), before any applicable taxes. The pricing reflects twin-sharing, per-person costs without airfare to/from the tour; however, we can book flights from your home airport for an added cost. Contact us for a no obligation quote.">default message</a> for GROUP tours.<br /><br />Hover over link to see default message.</span></label>
            <textarea id="form[DepositFootnote]" name="form[base][DepositFootnote]" placeholder="Deposit Footnote" /><?php if(isset($dataValues['DepositFootnote'])) echo $dataValues['DepositFootnote'];?></textarea>
        </div>
        <div>
            <label for="form[Duration]" <?php if(isset($DurationError)) echo 'class="txtRed osbold"'; ?>>Duration <span class="smalltext">(in days)</span> <span class="txtRed">*</span> <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></label>
            <input id="form[Duration]" class="numbersOnly" name="form[base][Duration]" type="text" placeholder="Duration" pattern="[0-9]+([-\,][0-9]+)?" <?php if(isset($dataValues['Duration'])) echo 'value="'.$dataValues['Duration'].'"'; if(isset($originalData['Duration'])) echo 'value="' . $originalData['Duration'] . '"'; ?>  <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[base][Duration]" value="<?=!empty($dataValues['Duration']) ? $dataValues['Duration'] : $originalData['Duration'];?>">
            <?php
            }      
            ?>
        </div>
        <div>
            <label for="form[TourTypeID]">Tour Type <span class="txtRed">*</span> <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></label>
            <select name="form[base][TourTypeID]" <?php if (!$editable) echo "disabled"; ?>>
                <?php foreach($tourType as $tkey=>$tvalue){ ?>
                <option value="<?=$tkey?>" <?php if(isset($dataValues['TourTypeID']) && $tkey==$dataValues['TourTypeID']) echo "selected"; if(isset($originalData['TourTypeID']) && $tkey == $originalData['TourTypeID']) echo "selected"; ?>><?=$tvalue['TourTypeName']?></option>
                <?php } ?>
            </select>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[base][TourTypeID]" value="<?=!empty($dataValues['TourTypeID']) ? $dataValues['TourTypeID'] : $originalData['TourTypeID'];?>">
            <?php
            }      
            ?>
        </div>
        <div>
            <label for="form[BookingOnlineAvailable]">Online Booking Available? <span class="txtRed">*</span> <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></label>
            <select id="form[BookingOnlineAvailable]" name="form[base][BookingOnlineAvailable]" <?php if (!$editable) echo "disabled"; ?>>
                <option value="Y" <?php if(isset($dataValues['BookingOnlineAvailable']) && $dataValues['BookingOnlineAvailable']=="Y") echo 'selected'; if (isset($originalData['BookingOnlineAvailable']) && $originalData['BookingOnlineAvailable'] == "Y") echo "selected"; ?>>Yes</option>
                <option value="N" <?php if(isset($dataValues['BookingOnlineAvailable']) && $dataValues['BookingOnlineAvailable']=="N") echo 'selected'; if (isset($originalData['BookingOnlineAvailable']) && $originalData['BookingOnlineAvailable'] == "N") echo "selected"; ?>>No</option>
            </select>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[base][BookingOnlineAvailable]" value="<?=!empty($dataValues['BookingOnlineAvailable']) ? $dataValues['BookingOnlineAvailable'] : $originalData['BookingOnlineAvailable'];?>">
            <?php
            }      
            ?>
        </div>
        <div>
            <label for="form[Deposit]" <?php if(isset($DepositError)) echo 'class="txtRed osbold"'; ?>>Deposit Value<br /><span class="smalltext">(Default is curently (<strong><?=$defaultDeposit['DefaultDepositValue']?></strong>) if empty or 0)<br>Use Whole Numbers only.</span> <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></label>
            <input id="form[Deposit]" name="form[base][Deposit]" type="text" placeholder="Deposit" <?php if(isset($dataValues['Deposit'])) $displayDep='value="'.$dataValues['Deposit'].'"'; if (isset($originalData['Deposit']))$displayDep='value="' . $originalData['Deposit'] . '"'; if(empty($displayDep)) echo 'value="500"'; else echo $displayDep; ?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[base][Deposit]" value="<?=!empty($dataValues['Deposit']) ? $dataValues['Deposit'] : $originalData['Deposit'];?>">
            <?php
            }      
            ?>
        </div>
		<div>
            <label for="form[BestSeller]">Best Seller &nbsp;🏆&nbsp;? <span class="txtRed">*</span> <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></label>
            <select id="form[BestSeller]" name="form[base][BestSeller]" <?php if (!$editable) echo "disabled"; ?>>
                <option value="N" <?php if(isset($dataValues['BestSeller']) && $dataValues['BestSeller']=="N") echo 'selected'; if (isset($originalData['BestSeller']) && $originalData['BestSeller'] == "N") echo "selected"; ?>>No</option>
                <option value="Y" <?php if(isset($dataValues['BestSeller']) && $dataValues['BestSeller']=="Y") echo 'selected'; if (isset($originalData['BestSeller']) && $originalData['BestSeller'] == "Y") echo "selected"; ?>>Yes</option>
            </select>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[base][Archive]" value="<?=!empty($dataValues['Archive']) ? $dataValues['Archive'] : $originalData['Archive'];?>">
            <?php
            }      
            ?>
        </div>
        <div>
            <label for="form[Archive]">Published <span class="txtRed">*</span> <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></label>
            <select id="form[Archive]" name="form[base][Archive]" <?php if (!$editable) echo "disabled"; ?>>
                <option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected'; if (isset($originalData['Archive']) && $originalData['Archive'] == "N") echo "selected"; ?>>Yes</option>
                <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected'; if (isset($originalData['Archive']) && $originalData['Archive'] == "Y") echo "selected"; ?>>No</option>
            </select>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[base][Archive]" value="<?=!empty($dataValues['Archive']) ? $dataValues['Archive'] : $originalData['Archive'];?>">
            <?php
            }      
            ?>
        </div>
		<div>
			&nbsp;
		</div>
		<div>
			<?php if($ViewDefaultDeposits) { ?>*<a href="deposits" target="_blank">Change Default &amp; Sales Deposits here</a> (Sales Deposits overrides individual tour deposit values)<?php } ?>
		</div>
    </div>
    <div class="floatleft thirdwidth">
    	<?php if(is_allowed('UpdateGallery')) {?>
        <div class="tourImageUpload">
        	<div class="ossbold center mediumlargetext">Tour Image <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></div>
            <span class="smalltext">(please upload an image at least 1920px (1920x600) width with a ratio of 16:5, please restrict to at most 2MB)</span><br /><br />
            <input type="file" name="TourImage" accept=".png, .jpg, .jpeg" id="imgInp" <?php if (!$editable) echo "disabled"; ?>>
            <?php if(file_exists($scan_dir.$_POST['form']['originalID'].".jpg")) {?><br /><br />
                <img src="<?=$target_dir.$_POST['form']['originalID'].".jpg?v=".rand(0,1000).""?>" width="300" id="tourImage"  />
            <?php }
            else if(file_exists($scan_dir . $_GET['edit'] . ".jpg")) {?><br /><br />
                <img src="<?=$target_dir. $_GET['edit'] .".jpg?v=".rand(0,1000).""?>" width="300" id="tourImage"  />
            <?php } 
            else if(file_exists($scan_dir . $_POST['form']['id'] . ".jpg")) {?><br /><br />
                <img src="<?=$target_dir . $_POST['form']['id'] .".jpg?v=".rand(0,1000).""?>" width="300" id="tourImage" />
            <?php } ?>
            <div>
                <span class="smalltext">You must re-upload picture for new Image Credit to activate</span>
                <input type="text" name="form[base][ImageCredit]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit'])) echo 'value="'.$dataValues['ImageCredit'].'"'; if (isset($originalData['ImageCredit'])) echo 'value="' . $originalData['ImageCredit'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
                <?php
                if (!$editable) {
                ?>
                <input type="hidden" name="form[base][ImageCredit]" value="<?=!empty($dataValues['ImageCredit']) ? $dataValues['ImageCredit'] : $originalData['ImageCredit'];?>">
                <?php
                }      
                ?>
            </div>
            <br />
            <div>
                <label for="form[TourBannerImgAlt]">Tour Banner Image Alt</label>
                <input type="text" placeholder="Tour Banner Image Alt" name="form[base][TourBannerImgAlt]" id="form[TourBannerImgAlt]" <?php if(isset($dataValues['TourBannerImgAlt'])) echo "value='".$dataValues['TourBannerImgAlt']."'"; if (isset($originalData['TourBannerImgAlt'])) echo "value='" . $originalData['TourBannerImgAlt'] . "'"; ?> <?php if (!$editable) echo "disabled"; ?>>
                <?php
                if (!$editable) {
                ?>
                <input type="hidden" name="form[base][TourBannerImgAlt]" value="<?=!empty($dataValues['TourBannerImgAlt']) ? $dataValues['TourBannerImgAlt'] : $originalData['TourBannerImgAlt'];?>">
                <?php
                }      
                ?>
            </div>
        </div>
        <?php } ?>
        <br />
        <?php if(is_allowed('UpdateGallery')) {?>
        <div class="tourImageUpload">
        	<div class="ossbold center mediumlargetext">Tour Thumbnail <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></div>
            <span class="smalltext">(please upload an image at least 360px (360x300) width)</span><br /><br />
            <input type="file" name="Thumbnail" accept=".png, .jpg, .jpeg" id="imgInpThumbnail" <?php if (!$editable) echo "disabled"; ?>>
            <?php if(file_exists($scan_dir_thumb.$_POST['form']['originalID'].".jpg")) {?><br /><br />
                <img src="<?=$target_dir_thumb.$_POST['form']['originalID'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail"  />
            <?php }
            else if(file_exists($scan_dir_thumb . $_GET['edit'] . ".jpg")) {?><br /><br />
                <img src="<?=$target_dir_thumb . $_GET['edit'] . ".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail"  />
            <?php } 
            else if(file_exists($scan_dir_thumb . $_POST['form']['id'] . ".jpg")) {?><br /><br />
                <img src="<?=$target_dir_thumb . $_POST['form']['id'] . ".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail" />
            <?php } ?>
            <div>
                <span class="smalltext">You must re-upload picture for new Image Credit to activate</span>
                <input type="text" name="form[base][ImageCredit2]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit2'])) echo 'value="'.$dataValues['ImageCredit2'].'"'; if (isset($originalData['ImageCredit2'])) echo 'value="' . $originalData['ImageCredit2'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
                <?php
                if (!$editable) {
                ?>
                <input type="hidden" name="form[base][ImageCredit2]" value="<?=!empty($dataValues['ImageCredit2']) ? $dataValues['ImageCredit2'] : $originalData['ImageCredit2'];?>">
                <?php
                }      
                ?>
            </div>
        </div>
        <?php } ?>
        <br />
        <?php if(is_allowed('UpdateGallery')) {?>
        <div class="tourImageUpload">
        	<div class="ossbold center mediumlargetext">Tour Map <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></div>
            <span class="smalltext">(please upload an image of at least 640px width with a ratio of 1:1 [640x640])</span><br /><br />
            <input type="file" name="TourMap" accept=".png, .jpg, .jpeg" id="imgInpMap" <?php if (!$editable) echo "disabled"; ?>>
            <?php if(file_exists($scan_dir_map.$_POST['form']['originalID'].".jpg")) {?><br /><br />
                <img src="<?=$target_dir_map.$_POST['form']['originalID'].".jpg?v=".rand(0,1000).""?>" width="200" id="tourMap"  />
            <?php }
            else if(file_exists($scan_dir_map . $_GET['edit'] . ".jpg")) {?><br /><br />
                <img src="<?=$target_dir_map . $_GET['edit'] . ".jpg?v=".rand(0,1000).""?>" width="200" id="tourMap"  />
            <?php } 
            else if(file_exists($scan_dir_map . $_POST['form']['id'] . ".jpg")) {?><br /><br />
                <img src="<?=$target_dir_map . $_POST['form']['id'] . ".jpg?v=".rand(0,1000).""?>" width="200" id="tourMap" />
            <?php } ?>
        </div>
        <?php } ?>
        <br />
        <div>
            <label for="form[GoogleMap]">Or a Google Map Url<br /><span class="smalltext">Takes over Image Tour Map ^</span></label>
            <input id="form[GoogleMap]" name="form[base][GoogleMap]" type="text" placeholder="Google Map Url" <?php if(isset($dataValues['GoogleMap'])) echo 'value="'.$dataValues['GoogleMap'].'"'; if (isset($originalData['GoogleMap'])) echo 'value="' . $originalData['GoogleMap'] . '"'; ?> 
		<?php if (!$editable) echo "disabled"; ?>>
			<br /><br /><span class="smalltext">It should be in the pattern of <strong>https://www.google.com/maps/d/embed?mid=(<i>Random Characters</i>)&ehbc=<i>Random Characters</i></strong></span>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[base][GoogleMap]" value="<?=!empty($dataValues['GoogleMap']) ? $dataValues['GoogleMap'] : $originalData['GoogleMap'];?>">
            <?php
            }      
            ?>
        </div>
        
    
    	<br />
    	<div class="ossbold center mediumlargetext">Keywords <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?><br /><span class="smalltext">To Add more Keywords: on the Top Menu, under Tour Details, click 'View Keywords'</span></div>
        <div class="keywordsShowcase">
			<?php foreach($keywords as $kkey=>$kvalue) { ?>
            <div class="block">
                <input type="checkbox" name="form[base][KeywordTags][]" value="<?=$kkey?>" <?php if(in_array($kkey,$dataValues['KeywordTags'])) echo "checked"; if (in_array($kkey, $originalData['KeywordTags'])) echo "checked"; ?> id="<?=$kkey?>Keyword" <?php if (!$editable) echo "disabled"; ?>>
                <label for="<?=$kkey?>Keyword"><?=$kvalue['KeywordName']?></label>
                <?php
                if (!$editable) {
                    if (in_array($kkey, $dataValues['KeywordTags']) || in_array($kkey, $originalData['KeywordTags'])) {
                ?>
                <input type="hidden" name="form[base][KeywordTags][]" value="<?=$kkey;?>">
                <?php
                    }
                }      
                ?>
            </div>
            <?php } ?>
        </div>
        <br />
    	<div class="ossbold center mediumlargetext">Travel Months <span class="txtRed">*</span> <?php if (!$editable) echo "<span class='txtNavyBlue'>**</span>"; ?></div>
        <div class="keywordsShowcase">
			<?php foreach($months as $mkey=>$mvalue) { ?>
            <div class="block">
                <input type="checkbox"  name="form[base][MonthsOfTravel][]"  value="<?=$mkey?>" <?php if(in_array($mkey,$dataValues['MonthsOfTravel'])) echo "checked"; if (in_array($mkey, $originalData['MonthsOfTravel'])) echo "checked"; ?> id="<?=$mkey?>Month" <?php if (!$editable) echo "disabled"; ?>>
                <label for="<?=$mkey?>Month"><?=$mvalue?></label>
                <?php
                if (!$editable) {
                    if (in_array($mkey, $dataValues['MonthsOfTravel']) || in_array($mkey, $originalData['MonthsOfTravel'])) {
                ?>
                <input type="hidden" name="form[base][MonthsOfTravel][]" value="<?=$mkey;?>">
                <?php
                    }
                }      
                ?>
            </div>
            <?php } ?>
        </div>
    </div>
    <div class="clearfloat"></div>
</div>

<p>&nbsp;</p><br />

<ul id="tabs-titles">
    <li class="current"> <!-- default (on page load), first one is currently displayed -->
        Highlights
    </li>
    <li>
        Inclusions
    </li>
    <li>
        Exclusions
    </li>
    <li>
        FAQs
    </li>
</ul>
<ul id="tabs-contents" class="tourDets">
    <li>
        <div class="content">
        	<div class="table">
            	<div class="row">
                	<div class="cell">
                    	<div class="appendhighlightsbutton inline"><input type="button" value="&#43; Add More Highlights" class="increment appendinghighlights"></div>
                    </div>
                </div>
			</div>
        </div>
    </li>
    <li>
        <div class="content">
        	<div class="table">
            	<div class="row">
                	<div class="cell">
                    	<div class="appendinclusionsbutton inline"><input type="button" value="&#43; Add More Inclusions" class="increment appendinginclusions"></div>
                    </div>
                </div>
			</div>
        </div>
    </li>
    <li>
        <div class="content">
        	<div class="table">
            	<div class="row">
                	<div class="cell">
                    	<div class="appendexclusionsbutton inline"><input type="button" value="&#43; Add More Exclusions" class="increment appendingexclusions"></div>
                    </div>
                </div>
			</div>
        </div>
    </li>
    <li>
        <div class="content">
        	<div class="table">
            	<div class="row">
                	<div class="cell">
                    	<div class="appendfaqsbutton inline"><input type="button" value="&#43; Add More FAQ" class="increment appendingfaqs"></div>
                    </div>
                </div>
			</div>
        </div>
    </li>
</ul>
<div class="clearfloat"></div><p>&nbsp;</p><br />
<input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> TOUR" <?php if (isset($_GET['admin'])) { ?> onclick="return confirmTourIDChange()" <?php } ?>>

</form>
<script>
var i=1;
        $(".appendinginclusions").click(function(){
              createinclusions("");
            });
        $(".appendingexclusions").click(function(){
              createexclusions("");
            });
		$(".appendinghighlights").click(function(){
              createhighlights("");
            });
		$(".appendingfaqs").click(function(){
              createfaqs("","");
            });
        function createinclusions(text) {
            $(".appendinclusionsbutton").before('<div class="inclusions block" id="inclusionappend'+i+'"><label></label><input type="text" name="form[inclusions][]" placeholder="Inclusion Description" value="'+text+'" ><a class="removebutton" onclick="removeline(\'inclusionappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a></div>');
              i++;
        }
        function createexclusions(text) {
             $(".appendexclusionsbutton").before('<div class="exclusions block" id="exclusionappend'+i+'"><label></label><input type="text" name="form[exclusions][]" placeholder="Exclusion Description" value="'+text+'"><a class="removebutton" onclick="removeline(\'exclusionappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a></div>');
              i++;
        }
		function createhighlights(text, order) {
             $(".appendhighlightsbutton").before('<div class="highlights block" id="highlightappend'+i+'"><input type="number" name="form[highlights]['+i+'][HighlightsOrder]" value="'+order+'">&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="form[highlights]['+i+'][HighlightsDescription]" placeholder="Highlight Description" value="'+text+'"><a class="removebutton" onclick="removeline(\'highlightappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a></div>');
              i++;
        }
		function createfaqs(question, text) {
             $(".appendfaqsbutton").before('<div class="faqs block" id="faqappend'+i+'"><label></label><input type="text" name="form[faqs]['+i+'][FaqsQuestion]" placeholder="FAQ Title" value="'+question+'">&nbsp;<input type="text" name="form[faqs]['+i+'][FaqsContent]" style="min-width: 340px;" placeholder="FAQ Response" value="'+text+'"><a class="removebutton" onclick="removeline(\'faqappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a></div>');
              i++;
        }
<?php foreach($inclusions as $data) {?>
    createinclusions('<?php echo addslashes($data); ?>');
<?php } ?>
<?php foreach($exclusions as $data) {?>
    createexclusions('<?php echo addslashes($data); ?>');
<?php } ?>
<?php foreach($highlights as $data) {?>
    createhighlights('<?php echo addslashes($data['HighlightsDescription']); ?>', <?=$data['HighlightsOrder']?>);
<?php } ?>
<?php foreach($faqs as $data) {?>
    createfaqs('<?php echo addslashes($data['FaqsQuestion']); ?>', '<?php echo addslashes($data['FaqsContent']); ?>');
<?php } ?>
</script>




<script type="text/javascript">
	var json = {
		"Destination": {<?php
		$fcount=count($DR); $fcounter=1;
		 foreach($DR as $dkey=>$dvalue) { ?>"<?=$dkey?>": [<?php $count=count($dvalue['Destinations']); $counter=1; foreach($dvalue['Destinations'] as $dekey=>$devalue) { echo "{'id'".":"."'$dekey', 'name'".":"."'$devalue'}"; if($counter<$count) echo ","; $counter++; }?>]<?php if($fcounter<$fcount) echo ","; $fcounter++; ?><?php } ?>}
		,
		"Place": {<?php
		$fcount=count($PD); $fcounter=1;
		 foreach($PD as $dkey=>$dvalue) { ?>"<?=$dkey?>": [<?php $count=count($dvalue['Places']); $counter=1; foreach($dvalue['Places'] as $dekey=>$devalue) { echo "{'id'".":"."'$dekey', 'name'".":"."'".str_replace("'"," ",$devalue)."'}"; if($counter<$count) echo ","; $counter++; }?>]<?php if($fcounter<$fcount) echo ","; $fcounter++; ?><?php } ?>}
	};
	
	function populateDestination(s,e) {
		$(e).children().remove();
	  $.each(json.Destination, function (key, value) {
		  if(key == s){
			  $(e+' option:gt(0)').remove();
			  $('<option/>', { value : '' }).text("Choose a Destination").appendTo(e);
			  $.each(json.Destination[s], function (key, value) {
				  $('<option/>', { value : value.id }).text(value.name).appendTo(e);
			  });
		  }		
	  });
	  return false;
	}
	function populatePlace(s,e) {
		$(e).children().remove();
	  $.each(json.Place, function (key, value) {
		  if(key == s){
			  $(e+' option:gt(0)').remove();
			  $.each(json.Place[s], function (key, value) {
				  $('<option/>', { value : value.id }).text(value.name).appendTo(e);
			  });
		  }		
	  });
	  return false;
	}
	$('#regionSelect').change(function () {
		 s = $('#regionSelect').val();
		 populateDestination(s,'#destinationSelect');
	});
	$('#destinationSelect').change(function () {
		 s = $('#destinationSelect').val();
		 populatePlace(s,'#placeSelect');
	});
	
	$('#regionSelect2').change(function () {
		 s = $('#regionSelect2').val();
		 populateDestination(s,'#destinationSelect2');
	});
	$('#destinationSelect2').change(function () {
		 s = $('#destinationSelect2').val();
		 populatePlace(s,'#placeSelect2');
	});
	
</script>	





<?php } ?>




<?php if($delete) { ?>
    <a href="tours" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="tours">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete tour ' <span class="txtRed"><?=$dataValues['TourID'].' - '.$dataValues['TourName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE TOUR" />
    </form>
<?php } ?>

<?php if ($clone) { ?>
    <a href="tours" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="tours" id="tourClone">
        <div class="dataEntry">
            <div>
                <label for="clone[oldTourID]">Tour ID to clone:</label>
                <select name="clone[oldTourID]" id="oldTourID" required>
                    <option selected value disabled>--- Select a Tour ID ---</option>
                <?php foreach ($tourIDs as $tourID) { ?> 
                    <option value="<?=$tourID?>"><?=$tourID?></option>
                <?php } ?>
                </select>
            </div>
            <div>
                <label for="clone[newTourID]">New Tour ID:</label>
                <input type="text" name="clone[newTourID]" id="newTourID" maxlength="5" required>
            </div>
            <input type="submit" name="clone[clone]" value="Clone Tour">
            <br />
            <div class="txtRed">
                * Cloned: Basic Tour Information, Keywords, Travel Months, Highlights, Inclusions, Exclusions, FAQs, Itineraries<br />
                Not Cloned: Banner, Thumbnail, Map, Gallery, Dates, Prices
            </div>
        </div>
    </form>
    <script type="text/javascript">
        $(document).ready(function(){
            const tourIDs     =   [];
            $('#oldTourID option').each(function(){
                tourIDs.push($(this).val());
            });
            console.log(tourIDs);
            $(document).on('submit', 'form#tourClone', function(e){
                let newTourID   =   $('#newTourID').val();
                console.log(newTourID);
                if (tourIDs.includes(newTourID)) {
                    alert('The tour ID you entered has already been used!');
                    e.preventDefault();
                }
            });
        })
    </script>
<?php } ?>

<?php if($view) { ?>
<?php if(is_allowed('AddTour')) {?><a href="tours?add" class="button">Add Tour</a><a href="tours?clone" class="button" style="margin-left: 20px;">Clone Tour</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted tour by: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="tours">
        <select name="searchType">
            <option value="TourID">Tour Code</option>
            <option value="TourName">Tour Name</option>
            <option value="Duration">Duration</option>
            <option value="BookingOnlineAvailable">Booking Online Available</option>
            <option value="TourTypeName">Tour Type</option>
			<option value="BestSeller">Best Seller? (Type Y or N)</option>
            <option value="Archive">Tour published? (Type Y or N)</option>
            <option value="KeywordTags">Keyword</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <select name="keywordTags" class="hidden">
            <?php foreach ($keywords as $keywordID => $keyword) { ?>
            <option value="<?=$keywordID?>"><?=$keyword['KeywordName']?></option>
            <?php } ?>
        </select>
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="tours">
    	Tours Per Page:
        <select name="perPage" onchange="this.form.submit()">
            <option value="15" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="15") echo 'selected'; ?>>15</option>
            <option value="30"<?php if(isset($_GET['perPage']) && $_GET['perPage']=="30") echo 'selected'; ?>>30</option>
            <option value="50"<?php if(isset($_GET['perPage']) && $_GET['perPage']=="50") echo 'selected'; ?>>50</option>
        </select>
	</form>
</div>
<div class="clearfloat"></div><br />
<?php if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { ?>
	<br />
	<div class="txtNavyBlue">Showing Search Results for ' <span class="ossbold"><?=$_GET['searchTerm']?></span> '</div>
<?php } else if (!empty($_GET['keywordTags'])) { ?>
    <br />
    <div class="txtNavyBlue">Showing Search results for ' <span class="ossbold"><?=$keywords[$_GET['keywordTags']]['KeywordName']?></span> '</div>
<?php } ?>
Best Sellers = '🏆' beside Tour Code. Best Sellers will show up first in search results<br /><br />

<div class="table tableDetails">
	<div class="row">
    	<?php if(is_allowed('UpdateTour')) {?><div class="cell small"></div><?php } ?>
    	<div class="cell">Tour Code</div>
        <div class="cell">Tour Friendly Url</div>
        <div class="cell">Tour Name</div>
        <div class="cell">Duration</div>
        <div class="cell">Tour Type</div>
        <?php if(is_allowed('UpdateTour')) {?><div class="cell small"></div><?php } ?>
        <?php if(is_allowed('UpdateTour')) {?><div class="cell small"></div><?php } ?>
        <div class="cell"></div>
        <div class="cell">Booking Online Available</div>
        <div class="cell small">Published?</div>
        <?php if(is_allowed('DeleteTour')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateTour')) {?><div class="cell small"><a href="tours?edit=<?=$ukey?>" title="Edit <?php echo $uvalue['TourID']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['TourID']; ?><?=($uvalue['BestSeller']=='Y')?'&nbsp;&nbsp;🏆':''?></div>
        <div class="cell"><?php if($uvalue['Archive']=='N') {?><a href="<?php echo ORIGIN_WEBSITE_URL.'trip/'.$uvalue['TourFriendlyUrl'];?>" target="_blank"><?php } ?><?php echo $uvalue['TourFriendlyUrl']; ?><?php if($uvalue['Archive']=='N') {?></a><?php } ?></div>
        <div class="cell thirdwidth"><?php echo $uvalue['TourName']; ?></div>
        <div class="cell"><?php echo $uvalue['Duration']; ?></div>
        <div class="cell"><?php echo $uvalue['TourTypeName']; ?></div>
        <?php if(is_allowed('UpdateTour')) {?><div class="cell small"><a href="prices?edit=<?=$ukey?>" title="Edit Prices for <?php echo $uvalue['TourID']; ?>">Edit Dates &amp; Prices</a></div><?php } ?>
        <?php if(is_allowed('UpdateTour')) {?><div class="cell small"><a href="itineraries?edit=<?=$ukey?>" title="Edit Itineraries for <?php echo $uvalue['TourID']; ?>">Edit Itinerary</a></div><?php } ?>
        <div class="cell small"><a href="gallery&tour=<?=$ukey?>">Edit Gallery</a></div>
        <div class="<?php if($uvalue['BookingOnlineAvailable']=='N') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteTour')) {?><div class="cell small"><a href="tours?delete=<?=$ukey?>" title="Delete <?php echo $uvalue['TourID']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="tours<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<script>
    $(document).ready(function(){
        $('select[name="searchType"]').on('change', function(){
            if ($(this).val() == 'KeywordTags') {
                $('input[name="searchTerm"]').addClass('hidden');
                $('select[name="keywordTags"]').removeClass('hidden');
            }
            else {
                $('select[name="keywordTags"]').addClass('hidden');
                $('input[name="searchTerm"]').removeClass('hidden');
            }
        });
    });
</script>
<?php } ?>
  