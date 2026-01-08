<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
REGIONS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="regions" class="button">&larr; &nbsp;BACK</a>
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
<form method="post" action="regions" enctype="multipart/form-data">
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
    		Success Saving Region
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($RegionNameError)) 	            { $errorArray[]	=	"Region Name cannot be left blank"; }
			if(isset($RegionShortDescriptionError)) 	{ $errorArray[]	=	"Region Short Description cannot be left blank"; }
            if(isset($RegionMetaDescriptionError))	    { $errorArray[]	=	"Region Meta Description cannot be left blank"; }
            if(isset($RegionMetaTitleError))            { $errorArray[] =   "Region Meta Title cannot be left blank"; }
            if(isset($RegionMetaKeywordsError))         { $errorArray[] =   "Region Meta Keywords cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
    <span class="txtRed">* Required</span>
    <?php if (!$editable) echo '<br><span class="txtNavyBlue">** Language Independent (not editable)</span><br>'; ?>
	<div>
    	<label for="form[RegionName]" <?php if(isset($RegionNameError)) echo 'class="txtRed osbold"'; ?>>Region Name <span class="txtRed">*</span></label>
        <input id="form[RegionName]" name="form[RegionName]" type="text" placeholder="Region Name" <?php if(isset($dataValues['RegionName'])) echo 'value="'.$dataValues['RegionName'].'"';?> />
    </div>
    <div>
    	<label for="form[RegionSecondaryName]" <?php if(isset($RegionSecondaryNameError)) echo 'class="txtRed osbold"'; ?>>Secondary Region Name</label>
        <input id="form[RegionSecondaryName]" name="form[RegionSecondaryName]" type="text" placeholder="Secondary Region Name" <?php if(isset($dataValues['RegionSecondaryName'])) echo 'value="'.$dataValues['RegionSecondaryName'].'"';?> />
    </div>
    <!-- URL -->
    <div>
        <label for="form[RegionFriendlyUrl]" <?php if(isset($RegionFriendlyUrlError))echo 'class="txtRed osbold"'; ?>>Region URL <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">If not set, URL is created based on the region name</span></label>
        <input id="form[RegionFriendlyUrl]" name="form[RegionFriendlyUrl]" type="text" placeholder="Region URL" <?php if(isset($dataValues['RegionFriendlyUrl'])) echo 'value="' . $dataValues['RegionFriendlyUrl'] . '"'; if(isset($originalData['RegionFriendlyUrl'])) echo 'value="' . $originalData['RegionFriendlyUrl'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[RegionFriendlyUrl]" value="<?=!empty($dataValues['RegionFriendlyUrl']) ? $dataValues['RegionFriendlyUrl'] : $originalData['RegionFriendlyUrl']?>">
        <?php
        } 
        ?>
    </div>
    <div>
    	<label for="form[RegionShortDescription]" <?php if(isset($RegionDescriptionError)) echo 'class="txtRed osbold"'; ?>>Region Short Content <span class="txtRed">*</span></label>
        <textarea id="form[RegionShortDescription]" class="descriptionMCE" name="form[RegionShortDescription]" placeholder="Region Short Description" /><?php if(isset($dataValues['RegionShortDescription'])) echo $dataValues['RegionShortDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[RegionDescription]" <?php if(isset($RegionDescriptionError)) echo 'class="txtRed osbold"'; ?>>Region Content (Popup Content - Only shows if additional info section is empty on the page)</label>
        <textarea id="form[RegionDescription]" class="descriptionMCE" name="form[RegionDescription]" placeholder="Region Description" ><?php if(isset($dataValues['RegionDescription'])) echo $dataValues['RegionDescription'];?></textarea>
    </div>
    <!-- Meta data - SEO -->
    <div>
        <label for="form[RegionMetaTitle]" <?php if(isset($RegionMetaTitleError)) echo 'class="txtRed osbold"' ; ?>>Region Meta Title <span class="txtRed">*</span></label>
        <input id="form[RegionMetaTitle]" name="form[RegionMetaTitle]" type="text" placeholder="Region Meta Title" maxlength="250" value="<?php echo (isset($dataValues['RegionMetaTitle']))? $dataValues['RegionMetaTitle'] : '' ?>" />
    </div>
    <div>
        <label for="form[RegionMetaKeywords]" <?php if(isset($RegionMetaTitleError)) echo 'class="txtRed osbold"' ; ?>>Region Meta Keywords <span class="txtRed">*</span></label>
        <input id="form[RegionMetaKeywords]" name="form[RegionMetaKeywords]" type="text" placeholder="Region Meta Keywords" maxlength="250" value="<?php echo (isset($dataValues['RegionMetaKeywords']))? $dataValues['RegionMetaKeywords'] : '' ?>" />
    </div>
    <div>
    	<label for="form[RegionMetaDescription]" <?php if(isset($RegionMetaDescriptionError)) echo 'class="txtRed osbold"'; ?>>Region Meta Description <br /><span class="smalltext">(SEO - 150 Max Char)</span><span class="txtRed">*</span></label>
        <textarea id="form[RegionMetaDescription]" name="form[RegionMetaDescription]" placeholder="Region Meta Description" maxlength="150" /><?php if(isset($dataValues['RegionMetaDescription'])) echo $dataValues['RegionMetaDescription'];?></textarea>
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
    	<label for="form[Hidden]">Landing Page Hidden? <span class="txtRed">*</span> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="form[Hidden]" name="form[Hidden]" <?php if (!$editable) echo "disabled"; ?>>
        	<option value="N" <?php if((isset($dataValues['Hidden']) && $dataValues['Hidden']=="N") || (isset($originalData['Hidden']) && $originalData['Hidden'] == 'N')) echo 'selected';?>>No</option>
            <option value="Y" <?php if((isset($dataValues['Hidden']) && $dataValues['Hidden']=="Y") || (isset($originalData['Hidden']) && $originalData['Hidden'] == 'Y')) echo 'selected';?>>Yes</option>
        </select>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[Hidden]" value="<?=!empty($dataValues['Hidden']) ? $dataValues['Hidden'] : $originalData['Hidden']?>">
        <?php
        } 
        ?>
    </div>
    
    <?php if(is_allowed('UpdateGallery')) {?>
        <div class="ossbold mediumlargetext">Region Banner Image <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
        <span class="smalltext">(please upload an image at least 1920px width (ex 1920x600) with a ratio of 16:5)</span><br /><br />
        <input type="file" name="mainImage" accept=".png, .jpg, .jpeg" id="imgInpmain" <?php if (!$editable) echo "disabled"; ?>>
        <?php if(file_exists($scan_dir.$_POST['originalID'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_POST['originalID'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
        <?php } 
        else if(file_exists($scan_dir.$_GET['edit'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
        <?php } ?>
        <div>
            <span class="smalltext">You must re-upload picture for new Image Credit to activate</span><br />
            <input type="text" name="form[ImageCredit]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit'])) echo 'value="'.$dataValues['ImageCredit'].'"'; if(isset($originalData['ImageCredit'])) echo 'value="' . $originalData['ImageCredit'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[ImageCredit]" value="<?=!empty($dataValues['ImageCredit']) ? $dataValues['ImageCredit'] : $originalData['ImageCredit']?>">
            <?php
            } 
            ?>
        </div>
        <div>
            <label for="form[RegionBannerImgAlt]">Banner Image Alt <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
            <input type="text" id="form[RegionBannerImgAlt]" name="form[RegionBannerImgAlt]" placeholder="Banner Image Alt" <?php if(isset($dataValues['RegionBannerImgAlt'])) echo 'value="'.$dataValues['RegionBannerImgAlt'].'"'; if(isset($originalData['RegionBannerImgAlt'])) echo 'value="' . $originalData['RegionBannerImgAlt'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[RegionBannerImgAlt]" value="<?=!empty($dataValues['RegionBannerImgAlt']) ? $dataValues['RegionBannerImgAlt'] : $originalData['RegionBannerImgAlt']?>">
            <?php
            } 
            ?>
        </div>
    <?php } ?>
    <?php if(is_allowed('UpdateGallery')) {?>
    <div class="tourImageUpload">
        <div class="ossbold mediumlargetext">Place Thumbnail <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
        <span class="smalltext">(please upload an image at least 360px (360x300) width)</span><br /><br />
        <input type="file" name="Thumbnail" accept=".png, .jpg, .jpeg" id="imgInpThumbnail" <?php if (!$editable) echo "disabled"; ?>>
        <?php if(file_exists($scan_dir_thumb.$_POST['originalID'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir_thumb.$_POST['originalID'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail"  />
        <?php }
        else if(file_exists($scan_dir_thumb.$_GET['edit'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir_thumb.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail"  />
        <?php } ?>
        <div>
            <span class="smalltext">You must re-upload picture for new Image Credit to activate</span><br />
            <input type="text" name="form[ImageCredit2]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit2'])) echo 'value="'.$dataValues['ImageCredit2'].'"'; if(isset($originalData['ImageCredit2'])) echo 'value="' . $originalData['ImageCredit2'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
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
    <?php } ?>
</div>
<p>&nbsp;</p><br />
<ul id="tabs-titles">
    <li class="current additional-info">Additional <br />Info</li>
    <li class="video">Video <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></li>
</ul>
<ul id="tabs-contents" class="tourDets">
    <!-- Additional Info -->
    <li>
        <div class="content">
        	<div class="table">
            	<div class="row">
                	<div class="cell">
                        <div class="appendAdditionalInfobutton inline">
                            <input type="button" value="&#43; Add Additional Info" class="increment appendingAdditionalInfo">
                        </div>
                    </div>
                </div>
			</div>
        </div>
    </li>
    <!-- Video -->
    <li>
        <div class="content">
        	<div class="table">
            	<div class="row">
                	<div class="cell"><div class="appendvideobutton inline" <?php if (!$editable) echo 'style="display: none;"'; ?>><input type="button" value="&#43; Add More Videos" class="increment appendingvideo"></div></div>
                </div>
			</div>
        </div>
    </li>
</ul>
<div class="clearfloat"></div><p>&nbsp;</p><br />
<input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> REGION" />
</form>
<?php } ?>
<script>
    var i = 1;
    var x = 1;
    $(".appendingvideo").click(function(){
        createVideos("");    
    });

    $('.appendingAdditionalInfo').click(function(){
        createAdditionalInfo("", "");
    });
    
    function createVideos(text){
        $('.appendvideobutton').before('<div class="video block" id="videoappend'+i+'"><label></label><input type="text" name="form[Videos][]" placeholder="Video Link" value="'+text+'" <?php if (!$editable) echo "disabled"; ?> /><?php if ($editable) { ?><a class="removebutton" onclick="removeline(\'videoappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a><?php } ?><?php if (!$editable) { ?><input type="hidden" name="form[Videos][]" value="' + text + '"><?php } ?></div>')
        i++;
    }
    function createAdditionalInfo(sub, text = ""){
        let subject = '<label>Subject: </label><br /><input type="text" name="form[additionalInfo][subject][]" placeholder="Subject" value="' + sub + '" />';
        let content = '<br /><label>Description: </label><textarea class="descriptionMCE" name="form[additionalInfo][description][]">' + text + '</textarea>';
        $('.appendAdditionalInfobutton').before('<div class="additionalInfo block" id="additionalInfo'+x+'">'+subject+content+'<a class="removebutton" onclick="removeline(\'additionalInfo\','+x+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a></div>');
        x++;

        //Change the textarea form - tinymce
        tinymce.remove('textarea');
        tinymce.init({
                selector:'.descriptionMCE',
                height: 250,
                width: '60%',
                menubar: false,
                plugins: [
                    'advlist autolink lists link image charmap print preview anchor textcolor',
                    'searchreplace visualblocks code fullscreen',
                    'insertdatetime media table paste code help wordcount'
                ],
                toolbar: 'formatselect | bold italic underline strikethrough | bullist numlist | link',
        });
    }

    <?php foreach($videos as $video){?>
        createVideos('<?php echo addslashes($video); ?>');
    <?php }?>

    <?php foreach($additionalInfos as $avalue){
        $contentText = html_entity_decode($avalue['AdditionalInfoContent']);
        ?>
        createAdditionalInfo('<?=$avalue['AdditionInfoTitle']?>','<?=preg_replace("/[\r\n]*/","",addslashes($contentText))?>');
    <?php }?>
    
</script>


<?php if($delete) { ?>
    <a href="regions" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="regions">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete region ' <span class="txtRed"><?=$dataValues['RegionName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE REGION" />
    </form>
<?php } ?>


<?php if($view) { ?>
<?php if(is_allowed('AddRegion')) {?><a href="regions?add" class="button">Add Region</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted region: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="regions">
        <select name="searchType">
            <option value="RegionName">Region Name</option>
            <option value="RegionDescription">Region Description</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="regions">
    	Regions Per Page:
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
    	<?php if(is_allowed('UpdateRegion')) {?><div class="cell small"></div><?php } ?>
        <div class="cell">Region Friendly Url</div>
    	<div class="cell">Region Name</div>
        <div class="cell">Region Description</div>
        <div class="cell"></div>
        <div class="cell small">Active?</div>
        <div class="cell small">Visible on Website?</div>
        <?php if(is_allowed('DeleteRegion')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateRegion')) {?><div class="cell small"><a href="regions?edit=<?=$ukey?>" title="Edit <?php echo $uvalue['CurrencyName']; ?>">EDIT</a></div><?php } ?>
        <div class="cell"><?php echo $uvalue['RegionFriendlyUrl']; ?></div>
    	<div class="cell"><?php echo $uvalue['RegionName']; ?></div>
        <div class="cell"><?php echo strip_tags(limit_words(nl2br($uvalue['RegionDescription']),30)); ?></div>
        <div class="cell small"><a href="popular-trip&region=<?php echo $uvalue['RegionFriendlyUrl'];?>" title="<?php echo $uvalue['RegionName'];?>">Edit Popular Tours</a></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <div class="<?php if($uvalue['Hidden']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteRegion')) {?><div class="cell small"><a href="regions&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['CurrencyName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="regions<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  