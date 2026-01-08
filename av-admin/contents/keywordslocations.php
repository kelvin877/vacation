<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
CUSTOM KEYWORD LANDING PAGES</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="keywordslocations" class="button">&larr; &nbsp;BACK</a>
<?php
if ($edit) {
?>
<!-- <div class="floatright">
    <label>Language:</label>
    <select id="language">
        <option value="EN" selected>English</option>
        <option value="FR" <?php if (!empty($_GET['language']) && $_GET['language'] == 'FR') echo "selected"; ?>>French</option>
    </select>
</div> -->
<div class="floatright">
    <a href="../<?=$dataValues['KeywordsLocationsFriendlyUrl']?>" class="button" target="_blank">VIEW PAGE</a>
</div>
<?php
}
?>
<p>&nbsp;</p>
<form method="post" action="keywordslocations" enctype="multipart/form-data">
<?php 
if((isset($_GET['edit']) || isset($_POST['form']['id'])) && $dataValues !== false) { 
?>
<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php 
}
if (!empty($_GET['language']) || !empty($_POST['language'])) {
?>
<input type="hidden" name="language" value="<?=!empty($_GET['language']) ? $_GET['language'] : $_POST['language']?>">
<input type="hidden" name="originalID" value="<?=!empty($_GET['edit']) ? $_GET['edit'] : $_POST['originalID']?>">
<?php
}
?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Custom Keywords Location
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($KeywordsLocationsNameError)) 	            { $errorArray[]	=	"Custom Keywords Location Name cannot be left blank"; }
			if(isset($KeywordsLocationsFriendlyUrlError)) 	    { $errorArray[]	=	"Custom Keywords Location Friendly Url cannot be left blank or be the same name as other pages"; }
			if(isset($KeywordsLocationsShortDescriptionError)) 	{ $errorArray[]	=	"Custom Keywords Location Short Description cannot be left blank"; }
            if(isset($KeywordsLocationsMetaDescriptionError))	{ $errorArray[]	=	"Custom Keywords Location Meta Description cannot be left blank"; }
            if(isset($KeywordsLocationsMetaTitleError))	        { $errorArray[]	=	"Custom Keywords Location Meta Title cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
    <span class="txtRed">* Required</span>
    <?php if (!$editable) echo '<br><span class="txtNavyBlue">** Language Independent (not editable)</span><br>'; ?>
    <div class="ossbold center mediumlargetext">Select the Region(s) <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">* To Add more Regions: on the Top Menu, under Tour Details, click 'View Regions'</span></div>
    <div class="regionsShowcase">
		<?php foreach($regions as $kkey=>$kvalue) { ?>
        <div class="block">
            <input type="checkbox"  name="form[regions][]" value="<?=$kkey?>" <?php if(in_array($kkey,$dataValues['RegionIDs']) || in_array($kkey, $originalData['RegionIDs'])) echo "checked"; ?> id="<?=$kkey?>Region" <?php if (!$editable) echo "disabled"; ?>>
            <label for="<?=$kkey?>Region"><?=$kvalue['RegionName']?></label>
            <?php
            if (!$editable) {
                if (in_array($kkey, $dataValues['RegionIDs']) || in_array($kkey, $originalData['RegionIDs'])) {            ?>
            <input type="hidden" name="form[regions][]" value="<?=$kkey?>">
            <?php
                }
            }
            ?>
        </div>
        <?php } ?>
    </div>
    <br />
    <div class="ossbold center mediumlargetext">Select the Destination(s) <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">* To Add more Destinations: on the Top Menu, under Tour Details, click 'View Destinations'</span></div>
    <div class="regionsShowcase">
		<?php foreach($destinations as $kkey=>$kvalue) { ?>
        <div class="block">
            <input type="checkbox" name="form[destinations][]"  value="<?=$kkey?>" <?php if(in_array($kkey,$dataValues['DestinationIDs']) || in_array($kkey, $originalData['DestinationIDs'])) echo "checked"; ?> id="<?=$kkey?>Destination" <?php if (!$editable) echo "disabled"; ?>>
            <label for="<?=$kkey?>Destination"><?=$kvalue['DestinationName']?></label>
            <?php
            if (!$editable) {
                if (in_array($kkey, $dataValues['DestinationIDs']) || in_array($kkey, $originalData['DestinationIDs'])) {            ?>
            <input type="hidden" name="form[destinations][]" value="<?=$kkey?>">
            <?php
                }
            }
            ?>
        </div>
        <?php } ?>
    </div>
    <br />
    <div class="ossbold center mediumlargetext">Select the Province(s) <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">* To Add more Province: on the Top Menu, under Tour Details, click 'View Provinces'</span></div>
    <div class="regionsShowcase">
		<?php foreach($provinces as $kkey=>$kvalue) { ?>
        <div class="block">
            <input type="checkbox"  name="form[provinces][]"  value="<?=$kkey?>" <?php if(in_array($kkey,$dataValues['ProvinceIDs']) || in_array($kkey, $originalData['ProvinceIDs'])) echo "checked"; ?> id="<?=$kkey?>Place" <?php if (!$editable) echo "disabled"; ?>>
            <label for="<?=$kkey?>Place"><?=$kvalue['ProvinceName']?></label>
            <?php
            if (!$editable) {
                if (in_array($kkey, $dataValues['ProvinceIDs']) || in_array($kkey, $originalData['ProvinceIDs'])) {            ?>
            <input type="hidden" name="form[provinces][]" value="<?=$kkey?>">
            <?php
                }
            }
            ?>
        </div>
        <?php } ?>
    </div>
    <br />
    <div class="ossbold center mediumlargetext">Select the Place(s) <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">* To Add more Places: on the Top Menu, under Tour Details, click 'View Places'</span></div>
    <div class="regionsShowcase">
		<?php foreach($places as $kkey=>$kvalue) { ?>
        <div class="block">
            <input type="checkbox"  name="form[places][]"  value="<?=$kkey?>" <?php if(in_array($kkey,$dataValues['PlaceIDs']) || in_array($kkey, $originalData['PlaceIDs'])) echo "checked"; ?> id="<?=$kkey?>Place" <?php if (!$editable) echo "disabled"; ?>>
            <label for="<?=$kkey?>Place"><?=$kvalue['PlaceName']?></label>
            <?php
            if (!$editable) {
                if (in_array($kkey, $dataValues['PlaceIDs']) || in_array($kkey, $originalData['PlaceIDs'])) {            ?>
            <input type="hidden" name="form[places][]" value="<?=$kkey?>">
            <?php
                }
            }
            ?>
        </div>
        <?php } ?>
    </div>
    <br />
    <div class="ossbold center mediumlargetext">Select the Keyword(s) <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">* To Add more Keywords: on the Top Menu, under Tour Details, click 'View Keywords'</span></div>
    <div class="regionsShowcase">
		<?php foreach($keywords as $kkey=>$kvalue) { ?>
        <div class="block">
            <input type="checkbox"  name="form[keywords][]"  value="<?=$kkey?>" <?php if(in_array($kkey,$dataValues['KeywordIDs']) || in_array($kkey, $originalData['KeywordIDs'])) echo "checked"; ?> id="<?=$kkey?>Keyword" <?php if (!$editable) echo "disabled"; ?>>
            <label for="<?=$kkey?>Keyword"><?=$kvalue['KeywordName']?></label>
            <?php
            if (!$editable) {
                if (in_array($kkey, $dataValues['KeywordIDs']) || in_array($kkey, $originalData['KeywordIDs'])) {            ?>
            <input type="hidden" name="form[keywords][]" value="<?=$kkey?>">
            <?php
                }
            }
            ?>
        </div>
        <?php } ?>
    </div>
	<br />
    <div class="ossbold center mediumlargetext">Select the Tour Type(s) <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">*If you choose none, all tour types will show</span></div>
    <div class="regionsShowcase">
		<?php foreach($tourtypes as $kkey=>$kvalue) { ?>
        <div class="block">
            <input type="checkbox"  name="form[tourtypes][]"  value="<?=$kkey?>" <?php if(in_array($kkey,$dataValues['TourTypeIDs']) || in_array($kkey, $originalData['TourTypeIDs'])) echo "checked"; ?> id="<?=$kkey?>TourType" <?php if (!$editable) echo "disabled"; ?>>
            <label for="<?=$kkey?>TourType"><?=$kvalue['TourTypeName']?></label>
            <?php
            if (!$editable) {
                if (in_array($kkey, $dataValues['TourTypeIDs']) || in_array($kkey, $originalData['TourTypeIDs'])) {            ?>
            <input type="hidden" name="form[tourtypes][]" value="<?=$kkey?>">
            <?php
                }
            }
            ?>
        </div>
        <?php } ?>
    </div>
    <p>&nbsp;</p>
	<div>
    	<label for="form[KeywordsLocationsName]" <?php if(isset($KeywordsLocationsNameError)) echo 'class="txtRed osbold"'; ?>>Keywords Locations Name <span class="txtRed">*</span></label>
        <input id="form[KeywordsLocationsName]" name="form[KeywordsLocationsName]" type="text" placeholder="Keywords Locations Name" <?php if(isset($dataValues['KeywordsLocationsName'])) echo 'value="'.$dataValues['KeywordsLocationsName'].'"';?> />
    </div>
    <!-- URL -->
    <div>
        <label for="form[KeywordsLocationsFriendlyUrl]" <?php if(isset($KeywordsLocationsFriendlyUrlError)) echo 'class="txtRed osbold"'; ?>>Keywords Locations URL  <span class="txtRed">*</span></label>
        <input type="text" id="form[KeywordsLocationsFriendlyUrl]" name="form[KeywordsLocationsFriendlyUrl]" placeholder="Keywords Locations URL" <?php if(isset($dataValues['KeywordsLocationsFriendlyUrl'])) echo 'value="'.$dataValues['KeywordsLocationsFriendlyUrl'].'"'; ?> />
    </div>
    <div>
    	<label for="form[KeywordsLocationsShortDescription]" <?php if(isset($KeywordsLocationsShortDescriptionError)) echo 'class="txtRed osbold"'; ?>>Keywords Locations Short Content <span class="txtRed">*</span></label>
        <textarea id="form[KeywordsLocationsShortDescription]" class="descriptionMCE" name="form[KeywordsLocationsShortDescription]" placeholder="Keywords Locations Description" /><?php if(isset($dataValues['KeywordsLocationsShortDescription'])) echo $dataValues['KeywordsLocationsShortDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[KeywordsLocationsDescription]" <?php if(isset($KeywordsLocationsDescriptionError)) echo 'class="txtRed osbold"'; ?>>Keywords Locations Content(Popup Content - Only shows if additional info section is empty on the page)</label>
        <textarea id="form[KeywordsLocationsDescription]" class="descriptionMCE" name="form[KeywordsLocationsDescription]" placeholder="Keywords Locations Description" /><?php if(isset($dataValues['KeywordsLocationsDescription'])) echo $dataValues['KeywordsLocationsDescription'];?></textarea>
    </div>
    <!-- Meta data -->
    <div>
        <label for="form[KeywordsLocationsMetaTitle]" <?php if(isset($KeywordsLocationsMetaTitleError)) echo 'class="txtRed osbold"'; ?>>Keywords Locations Meta Title</label>
        <input id="form[KeywordsLocationsMetaTitle]" name="form[KeywordsLocationsMetaTitle]" type="text" placeholder="Keywords Locations Meta Title" maxlength="50" value="<?php echo (isset($dataValues['KeywordsLocationsMetaTitle']))? $dataValues['KeywordsLocationsMetaTitle'] : '' ?>" />
    </div>
    <div>
    	<label for="form[KeywordsLocationsMetaDescription]" <?php if(isset($KeywordsLocationsMetaDescriptionError)) echo 'class="txtRed osbold"'; ?>>Keywords Locations Meta Description <br /><span class="smalltext">(SEO - 150 Max Char)</span></label>
        <textarea id="form[KeywordsLocationsMetaDescription]" name="form[KeywordsLocationsMetaDescription]" placeholder="Keywords Locations Meta Description" maxlength="150" /><?php if(isset($dataValues['KeywordsLocationsMetaDescription'])) echo $dataValues['KeywordsLocationsMetaDescription'];?></textarea>
    </div>
    
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="form[Archive]" name="form[Archive]" <?php if (!$editable) echo "disabled"; ?>>
        	<option value="N" <?php if((isset($dataValues['Archive']) && $dataValues['Archive']=="N") || (isset($originalData['Archive']) && $originalData['Archive'] == 'N')) echo 'selected';?>>Yes</option>
            <option value="Y" <?php if((isset($dataValues['Archive']) && $dataValues['Archive']=="Y") || (isset($originalData['Archive']) && $originalData['Archive'] == 'Y')) echo 'selected';?>>No</option>
        </select>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[Archive]" value="<?=!empty($dataValues['Archive']) ? $dataValues['Archive'] : $originalData['Archive']?>">
        <?php
        }
        ?>
    </div>

	<div>
    	<label for="form[KeywordLocationMenuType]">Show on top menu as Interest or Style? <span class="txtRed">*</span> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="form[KeywordLocationMenuType]" name="form[KeywordLocationMenuType]" <?php if (!$editable) echo "disabled"; ?>>
			<option value="0" <?php if((isset($dataValues['KeywordLocationMenuType']) && $dataValues['KeywordLocationMenuType']=="0")) echo 'selected';?>>Hide From Menu</option>
        	<option value="1" <?php if((isset($dataValues['KeywordLocationMenuType']) && $dataValues['KeywordLocationMenuType']=="1")) echo 'selected';?>>Interest</option>
            <option value="2" <?php if((isset($dataValues['KeywordLocationMenuType']) && $dataValues['KeywordLocationMenuType']=="2")) echo 'selected';?>>Style</option>
        </select>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[Archive]" value="<?=!empty($dataValues['Archive']) ? $dataValues['Archive'] : $originalData['Archive']?>">
        <?php
        }
        ?>
    </div>

	<div>
    	<label for="form[HideFromSimilarTours]">Hide From Similar Tours section<br /><span class="smalltext">(Also hides the Similar Tour section on page)?</span><span class="txtRed">*</span> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="form[HideFromSimilarTours]" name="form[HideFromSimilarTours]" <?php if (!$editable) echo "disabled"; ?>>
        	<option value="N" <?php if((isset($dataValues['HideFromSimilarTours']) && $dataValues['HideFromSimilarTours']=="N") || (isset($originalData['HideFromSimilarTours']) && $originalData['HideFromSimilarTours'] == 'N')) echo 'selected';?>>No</option>
            <option value="Y" <?php if((isset($dataValues['HideFromSimilarTours']) && $dataValues['HideFromSimilarTours']=="Y") || (isset($originalData['HideFromSimilarTours']) && $originalData['HideFromSimilarTours'] == 'Y')) echo 'selected';?>>Yes</option>
        </select>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[HideFromSimilarTours]" value="<?=!empty($dataValues['HideFromSimilarTours']) ? $dataValues['HideFromSimilarTours'] : $originalData['HideFromSimilarTours']?>">
        <?php
        }
        ?>
    </div>

	<div>
    	<label for="form[HideFromSearch]">Hide From Internal Search Engine<span class="txtRed">*</span> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="form[HideFromSearch]" name="form[HideFromSearch]" <?php if (!$editable) echo "disabled"; ?>>
        	<option value="N" <?php if((isset($dataValues['HideFromSearch']) && $dataValues['HideFromSearch']=="N") || (isset($originalData['HideFromSearch']) && $originalData['HideFromSearch'] == 'N')) echo 'selected';?>>No</option>
            <option value="Y" <?php if((isset($dataValues['HideFromSearch']) && $dataValues['HideFromSearch']=="Y") || (isset($originalData['HideFromSearch']) && $originalData['HideFromSearch'] == 'Y')) echo 'selected';?>>Yes</option>
        </select>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[HideFromSearch]" value="<?=!empty($dataValues['HideFromSearch']) ? $dataValues['HideFromSearch'] : $originalData['HideFromSearch']?>">
        <?php
        }
        ?>
    </div>

    <div>
        <label for="form[ShowPopularTripsOnly]">Show Popular Trips Only:<span class="txtRed">*</span><?=!$editable ? ' <span class="txtNavyBlue">**</span>' : ''?></label>
        <select id="form[ShowPopularTripsOnly]" name="form[ShowPopularTripsOnly]"<?=!$editable ? ' disabled' : ''?>>
            <option value="N"<?=(isset($dataValues['ShowPopularTripsOnly']) && $dataValues['ShowPopularTripsOnly'] == 'N') || (isset($originalData['ShowPopularTripsOnly']) && $originalData['ShowPopularTripsOnly'] == 'N') ? ' selected' : ''?>>No</option>
            <option value="Y"<?=(isset($dataValues['ShowPopularTripsOnly']) && $dataValues['ShowPopularTripsOnly'] == 'Y') || (isset($originalData['ShowPopularTripsOnly']) && $originalData['ShowPopularTripsOnly'] == 'Y') ? ' selected' : ''?>>Yes</option>
        </select>
        <?php if (!$editable) { ?>
        <input type="hidden" name="form[ShowPopularTripsOnly]" value="<?=!empty($dataValues['ShowPopularTripsOnly']) ? $dataValues['ShowPopularTripsOnly'] : $originalData['ShowPopularTripsOnly']?>">
        <?php } ?>
    </div>
    
    <?php if(is_allowed('UpdateGallery')) {?>
        <div class="ossbold mediumlargetext">Keywords Locations Image <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
        <span class="smalltext">(please upload an image at least 1920px width (ex 1920x600) with a ratio of 16:5).</span><br /><br />
        <input type="file" name="mainImage" accept=".png, .jpg, .jpeg" id="imgInpmain" <?php if (!$editable) echo "disabled"; ?>>
        <?php if(file_exists($scan_dir.$_POST['originalID'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_POST['originalID'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
        <?php } 
        else if(file_exists($scan_dir.$_GET['edit'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
        <?php } ?>
        <div>
            <span class="smalltext">You must re-upload picture for new Image Credit to activate</span><br />
            <input type="text" name="form[ImageCredit]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit'])) echo 'value="'.$dataValues['ImageCredit'].'"'; if (isset($originalData['ImageCredit'])) echo 'value="' . $originalData['ImageCredit'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[ImageCredit]" value="<?=!empty($dataValues['ImageCredit']) ? $dataValues['ImageCredit'] : $originalData['ImageCredit']?>">
            <?php
            }
            ?>
        </div>
        <div>
            <label for="form[KeywordsLocationsBannerImgAlt]">Banner Image Alt <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
            <input type="text" id="form[KeywordsLocationsBannerImgAlt]" name="form[KeywordsLocationsBannerImgAlt]" placeholder="Banner Image Alt" <?php if(isset($dataValues['KeywordsLocationsBannerImgAlt'])) echo 'value="'.$dataValues['KeywordsLocationsBannerImgAlt'].'"'; if (isset($originalData['KeywordsLocationsBannerImgAlt'])) echo 'value="' . $originalData['KeywordsLocationsBannerImgAlt'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[KeywordsLocationsBannerImgAlt]" value="<?=!empty($dataValues['KeywordsLocationsBannerImgAlt']) ? $dataValues['KeywordsLocationsBannerImgAlt'] : $originalData['KeywordsLocationsBannerImgAlt']?>">
            <?php
            }
            ?>
        </div>
    <?php } ?>
    <br />
	<?php if(is_allowed('UpdateGallery')) {?>
    <div class="tourImageUpload">
        <div class="ossbold mediumlargetext">Keywords Locations Thumbnail <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
        <span class="smalltext">(please upload an image at least 300px (270x300) height)</span><br /><br />
        <input type="file" name="Thumbnail" accept=".png, .jpg, .jpeg" id="imgInpThumbnail" <?php if (!$editable) echo "disabled"; ?>>
        <?php if(file_exists($scan_dir_thumb.$_POST['originalID'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir_thumb.$_POST['originalID'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail"  />
        <?php }
        else if(file_exists($scan_dir_thumb.$_GET['edit'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir_thumb.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail"  />
        <?php } ?>
        <div>
            <span class="smalltext">You must re-upload picture for new Image Credit to activate</span><br />
            <input type="text" name="form[ImageCredit2]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit2'])) echo 'value="'.$dataValues['ImageCredit2'].'"'; if (isset($originalData['ImageCredit2'])) echo 'value="' . $originalData['ImageCredit2'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[ImageCredit2]" value="<?=!empty($dataValues['ImageCredit2']) ? $dataValues['ImageCredit2'] : $originalData['ImageCredit2']?>">
            <?php
            }
            ?>
        </div>
    </div>
    <br />
	
    <!-- Google maps -->
    <div class="googleMapUpload">
        <div class="ossbold mediumlargetext">Map Image <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
        <span class="smalltext">(please upload an image of at least 640px width with a ratio of 5:4 [640x512])</span><br /><br />
        <input type="file" name="MapImage"  accept=".png, .jpg, .jpeg" id="imgInpMap" <?php if (!$editable) echo "disabled"; ?>><br /><br />
        <img src="<?php echo (file_exists($scan_dir_map.$_GET['edit'].'.jpg'))? $target_dir_map.$_GET['edit'].".jpg?v=".rand(0, 1000)."" : $target_dir_map . $_POST['originalID'] . ".jpg?v=" . rand(0, 1000); ?>" width="200" id="tourMap" class="<?php echo (file_exists($scan_dir_map.$_GET['edit'].'.jpg'))? "" : "hidden"?>"/>
        <br /><br /><br />
        <div>
            <label>
                <input type="checkbox" name="form[KeywordsLocationsGoogleMapCheck]" value="Y" <?php if((isset($dataValues['KeywordsLocationsGoogleMapCheck']) && $dataValues['KeywordsLocationsGoogleMapCheck']=='Y') || (isset($originalData['KeywordsLocationsGoogleMapCheck']) && $originalData['KeywordsLocationsGoogleMapCheck'] == 'Y')) { echo 'checked'; } ?> <?php if (!$editable) echo "disabled"; ?>>&nbsp; Or a Google Map Url
            </label>
            <br />
            <span class="smalltext">Google map takes over map image - use a keyword like 'Alberta'. Tick the checkbox to enable Google Map</span><br /><br />
            <input type="text" name="form[KeywordsLocationsGoogleMap]" id="form[KeywordsLocationsGoogleMap]" placeholder="Google Map Keyword" <?php echo (isset($dataValues['KeywordsLocationsGoogleMap']))? "value='". $dataValues['KeywordsLocationsGoogleMap'] ."'" : "value='" . $originalData['KeywordsLocationsGoogleMap'] . "'"; ?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[KeywordsLocationsGoogleMapCheck]" value="<?=!empty($dataValues['KeywordsLocationsGoogleMapCheck']) ? $dataValues['KeywordsLocationsGoogleMapCheck'] : $originalData['KeywordsLocationsGoogleMapCheck']?>">
            <input type="hidden" name="form[KeywordsLocationsGoogleMap]" value="<?=!empty($dataValues['KeywordsLocationsGoogleMap']) ? $dataValues['KeywordsLocationsGoogleMap'] : $originalData['KeywordsLocationsGoogleMap']?>">
            <?php
            }
            ?>
        </div>
    </div>
	<br />
    <?php } ?>
</div>

<p>&nbsp;</p><br />
    <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> KEYWORD LOCATION PAGE" />
</form>
<?php } ?>

<?php if($delete) { ?>
    <a href="keywordslocations" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="keywordslocations">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Keyword Locations Landing Page ' <span class="txtRed"><?=$dataValues['KeywordsLocationsName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE KEYWORD LOCATION LANDING PAGE" />
    </form>
<?php } ?>

<?php if($view) { ?>
<?php if(is_allowed('AddCustomKeywordLandingPages')) {?><a href="keywordslocations?add" class="button">Add Custom Keyword Landing Pages</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Custom Keyword Landing Page: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="keywordslocations">
        <select name="searchType">
            <option value="KeywordsLocationsName">Keywords Locations Name</option>
            <option value="KeywordsLocationsDescription">Keywords Locations Description</option>
            <option value="KeywordsLocationsFriendlyUrl">Keywords Locations Friendly Url</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="keywordslocations">
    	Custom Keyword Landing Pages Per Page:
        <select name="perPage" onchange="this.form.submit()">
            <option value="15" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="15") echo 'selected'; ?>>15</option>
            <option value="30" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="30") echo 'selected'; ?>>30</option>
            <option value="50" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="50") echo 'selected'; ?>>50</option>
        </select>
	</form>
</div>
<div class="clearfloat"></div>
<?php if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { ?>
	<br />
	<div class="txtNavyBlue">Showing Search Results for ' <span class="ossbold"><?=$_GET['searchTerm']?></span> '</div>
<?php }?>
<br />
<div class="table tableDetails">
	<div class="row">
    	<?php if(is_allowed('UpdateCustomKeywordLandingPages')) {?><div class="cell small"></div><?php } ?>
        <div class="cell">Keyword Landing Friendly Url</div>
    	<div class="cell">Keyword Landing Name</div>
        <div class="cell">Keyword Landing Description</div>
		<div class="cell">Keyword Header Menu Type</div>
		<div class="cell"></div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteCustomKeywordLandingPages')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateCustomKeywordLandingPages')) {?><div class="cell small"><a href="keywordslocations?edit=<?=$ukey?>" title="Edit <?php echo $uvalue['CurrencyName']; ?>">EDIT</a></div><?php } ?>
        <div class="cell"><a href="/<?=strtolower($uvalue['KeywordsLocationsFriendlyUrl'])?>" target="_blank"><?php echo $uvalue['KeywordsLocationsFriendlyUrl']; ?></a></div>
    	<div class="cell"><?php echo $uvalue['KeywordsLocationsName']; ?></div>
        <div class="cell"><?php echo strip_tags(limit_words($uvalue['KeywordsLocationsDescription'],30)); ?></div>
		<div class="cell"><?php if($uvalue['KeywordLocationMenuType']==0) echo 'Hidden'; else if($uvalue['KeywordLocationMenuType']==1) echo 'Interest'; else echo 'Style'; ?></div>
		<div class="cell small"><a href="popular-trip&keywordlocations=<?=$uvalue['KeywordsLocationsFriendlyUrl']?>">Edit Popular Tour</a></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteCustomKeywordLandingPages')) {?><div class="cell small"><a href="keywordslocations?delete=<?=$ukey?>" title="Delete <?php echo $uvalue['CurrencyName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="keywordslocations<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  