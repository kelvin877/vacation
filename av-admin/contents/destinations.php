<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
DESTINATIONS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="destinations" class="button">&larr; &nbsp;BACK</a>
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
<form method="post" action="destinations" enctype="multipart/form-data">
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
    		Success Saving Destination
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($DestinationNameError)) 	            { $errorArray[]	=	"Destination Name cannot be left blank"; }
			if(isset($DestinationShortDescriptionError)) 	{ $errorArray[]	=	"Destination Short Content cannot be left blank"; }
            if(isset($DestinationMetaDescriptionError))	    { $errorArray[]	=	"Destination Meta Description cannot be left blank"; }
            if(isset($DestinationMetaKeywordsError))	    { $errorArray[]	=	"Destination Meta Keywords cannot be left blank"; }
            if(isset($DestinationMetaTitleError))	        { $errorArray[]	=	"Destination Meta Title cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
    <span class="txtRed">* Required</span>
    <?php if (!$editable) echo '<br><span class="txtNavyBlue">** Language Independent (not editable)</span><br>'; ?>
    <div class="ossbold center mediumlargetext">Select which Region the Destination belongs to <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">To Add more Regions: on the Top Menu, under Tour Details, click 'View Regions'</span></div>
    <div class="regionsShowcase">
		<?php foreach($regions as $kkey=>$kvalue) { ?>
        <div class="block">
            <input type="checkbox"  name="form[regions][]"  value="<?=$kkey?>" <?php if(in_array($kkey, $dataValues['RegionIDs'])) echo "checked"; if (in_array($kkey, $originalData['RegionIDs'])) echo "checked"; ?> id="<?=$kkey?>Region" <?php if (!$editable) echo "disabled"; ?>>
            <label for="<?=$kkey?>Region"><?=$kvalue['RegionName']?></label>
            <?php
            if (!$editable) {
                if (in_array($kkey, $dataValues['RegionIDs']) || in_array($kkey, $originalData['RegionIDs'])) {
            ?>
            <input type="hidden" name="form[regions][]" value="<?=$kkey?>">
            <?php
                }
            }
            ?>
        </div>
        <?php } ?>
    </div>
    <p>&nbsp;</p>
	<div>
    	<label for="form[DestinationName]" <?php if(isset($DestinationNameError)) echo 'class="txtRed osbold"'; ?>>Destination Name <span class="txtRed">*</span></label>
        <input id="form[DestinationName]" name="form[DestinationName]" type="text" placeholder="Destination Name" <?php if(isset($dataValues['DestinationName'])) echo 'value="'.$dataValues['DestinationName'].'"';?> />
    </div>
    <div>
    	<label for="form[DestinationSecondaryName]" <?php if(isset($DestinationSecondaryNameError)) echo 'class="txtRed osbold"'; ?>>Secondary Destination Name</label>
        <input id="form[DestinationSecondaryName]" name="form[DestinationSecondaryName]" type="text" placeholder="Secondary Destination Name" <?php if(isset($dataValues['DestinationSecondaryName'])) echo 'value="'.$dataValues['DestinationSecondaryName'].'"';?> />
    </div>
    <!-- URL -->
    <div>
        <label for="form[DestinationFriendlyUrl]" <?php if(isset($DestinationFriendlyUrlError)) echo 'class="txtRed osbold"'; ?>>Destination URL <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">If not set, URL is created based on the destination name</span></label>
        <input type="text" id="form[DestinationFriendlyUrl]" name="form[DestinationFriendlyUrl]" placeholder="Destination URL" <?php if(isset($dataValues['DestinationFriendlyUrl'])) echo 'value="'.$dataValues['DestinationFriendlyUrl'].'"'; if(isset($originalData['DestinationFriendlyUrl'])) echo 'value="' . $originalData['DestinationFriendlyUrl'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[DestinationFriendlyUrl]" value="<?=!empty($dataValues['DestinationFriendlyUrl']) ? $dataValues['DestinationFriendlyUrl'] : $originalData['DestinationFriendlyUrl']; ?>">
        <?php
        }      
        ?>
    </div>
    <div>
    	<label for="form[DestinationShortDescription]" <?php if(isset($DestinationShortDescriptionError)) echo 'class="txtRed osbold"'; ?>>Destination Short Content <span class="txtRed">*</span></label>
        <textarea id="form[DestinationShortDescription]" class="descriptionMCE" name="form[DestinationShortDescription]" placeholder="Destination Short Description" /><?php if(isset($dataValues['DestinationShortDescription'])) echo $dataValues['DestinationShortDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[DestinationDescription]" <?php if(isset($DestinationDescriptionError)) echo 'class="txtRed osbold"'; ?>>Destination Content(Popup Content - Only shows if additional info section is empty on the page)</label>
        <textarea id="form[DestinationDescription]" class="descriptionMCE" name="form[DestinationDescription]" placeholder="Destination Description" /><?php if(isset($dataValues['DestinationDescription'])) echo $dataValues['DestinationDescription'];?></textarea>
    </div>
    <!-- Meta data -->
    <div>
        <label for="form[DestinationMetaTitle]" <?php if(isset($DestinationMetaTitleError)) echo 'class="txtRed osbold"'; ?>>Destination Meta Title <span class="txtRed">*</span></label>
        <input id="form[DestinationMetaTitle]" name="form[DestinationMetaTitle]" type="text" placeholder="Destination Meta Title" maxlength="250" value="<?php echo (isset($dataValues['DestinationMetaTitle']))? $dataValues['DestinationMetaTitle'] : '' ?>" />
    </div>
    <div>
    	<label for="form[DestinationMetaDescription]" <?php if(isset($DestinationMetaDescriptionError)) echo 'class="txtRed osbold"'; ?>>Destination Meta Description <br /><span class="smalltext">(SEO - 150 Max Char)</span><span class="txtRed">*</span></label>
        <textarea id="form[DestinationMetaDescription]" name="form[DestinationMetaDescription]" placeholder="Destination Meta Description" maxlength="150" /><?php if(isset($dataValues['DestinationMetaDescription'])) echo $dataValues['DestinationMetaDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[DestinationMetaKeywords]" <?php if(isset($DestinationMetaKeywordsError)) echo 'class="txtRed osbold"'; ?>>Destination Meta Keywords <br /><span class="smalltext">(SEO - 150 Max Char)</span><span class="txtRed">*</span></label>
        <textarea id="form[DestinationMetaKeywords]" name="form[DestinationMetaKeywords]" placeholder="Destination Meta Keywords" maxlength="150" /><?php if(isset($dataValues['DestinationMetaKeywords'])) echo $dataValues['DestinationMetaKeywords'];?></textarea>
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
        <div class="ossbold mediumlargetext">Destination Image <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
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
            <input type="text" name="form[ImageCredit]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit'])) echo 'value="'.$dataValues['ImageCredit'].'"'; if(isset($originalData['ImageCredit'])) echo 'value="' . $originalData['ImageCredit'] . '"';?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[ImageCredit]" value="<?=!empty($dataValues['ImageCredit']) ? $dataValues['ImageCredit'] : $originalData['ImageCredit']?>">
            <?php
            } 
            ?>
        </div>
        <div>
            <label for="form[DestinationBannerImgAlt]">Banner Image Alt <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
            <input type="text" id="form[DestinationBannerImgAlt]" name="form[DestinationBannerImgAlt]" placeholder="Banner Image Alt" <?php if(isset($dataValues['DestinationBannerImgAlt'])) echo 'value="'.$dataValues['DestinationBannerImgAlt'].'"'; if(isset($originalData['DestinationBannerImgAlt'])) echo 'value="' . $originalData['DestinationBannerImgAlt'] . '"';?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[DestinationBannerImgAlt]" value="<?=!empty($dataValues['DestinationBannerImgAlt']) ? $dataValues['DestinationBannerImgAlt'] : $originalData['DestinationBannerImgAlt']?>">
            <?php
            } 
            ?>
        </div>
    <?php } ?>
    <br />
	<?php if(is_allowed('UpdateGallery')) {?>
    <div class="tourImageUpload">
        <div class="ossbold mediumlargetext">Place Thumbnail <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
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
            <input type="text" name="form[ImageCredit2]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit2'])) echo 'value="'.$dataValues['ImageCredit2'].'"'; if(isset($originalData['ImageCredit2'])) echo 'value="' . $originalData['ImageCredit2'] . '"';?> <?php if (!$editable) echo "disabled"; ?>>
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
                        <div class="cell">
                            <div class="appendvideobutton inline" <?php if (!$editable) echo 'style="display: none;"'; ?>><input type="button" value="&#43; Add More Videos" class="increment appendingvideo"></div>
                        </div>
                    </div>
                </div>
            </div>
        </li>
    </ul>
    <div class="clearfloat"></div><p>&nbsp;</p><br />
    <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> DESTINATION" />
</form>
<?php } ?>


<script>
    var i = 1;
    var x = 1;

    $(".appendingvideo").click(function(){
        createVideos("");    
    });

    $(".appendingAdditionalInfo").click(function(){
        createAdditionalInfo("", "");
    });

    function createVideos(text){
        $('.appendvideobutton').before('<div class="video block" id="videoappend'+i+'"><label></label><input type="text" name="form[Videos][]" placeholder="Video Link" value="'+text+'" <?php if (!$editable) echo "disabled"; ?> /><?php if ($editable) { ?><a class="removebutton" onclick="removeline(\'videoappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a><?php } ?><?php if (!$editable) { ?><input type="hidden" name="form[Videos][]" value="' + text + '"><?php } ?></div>');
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
    <a href="destinations" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="destinations">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Destination ' <span class="txtRed"><?=$dataValues['DestinationName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE DESTINATION" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddDestination')) {?><a href="destinations?add" class="button">Add Destination</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Destination: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="destinations">
        <select name="searchType">
            <option value="DestinationName">Destination Name</option>
            <option value="DestinationDescription">Destination Description</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="destinations">
    	Destinations Per Page:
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
    	<?php if(is_allowed('UpdateDestination')) {?><div class="cell small"></div><?php } ?>
        <div class="cell">Destination Friendly Url</div>
    	<div class="cell">Destination Name</div>
        <div class="cell">Destination Description</div>
        <div class="cell"></div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteDestination')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateDestination')) {?><div class="cell small"><a href="destinations?edit=<?=$ukey?>" title="Edit <?php echo $uvalue['CurrencyName']; ?>">EDIT</a></div><?php } ?>
        <div class="cell"><?php echo $uvalue['DestinationFriendlyUrl']; ?></div>
    	<div class="cell"><?php echo $uvalue['DestinationName']; ?></div>
        <div class="cell"><?php echo strip_tags(limit_words($uvalue['DestinationDescription'],30)); ?></div>
        <div class="cell small"><a href="popular-trip&destination=<?php echo $uvalue['DestinationFriendlyUrl'];?>" title="<?php echo $uvalue['DestinationName'];?>">Edit Popular Tours</a></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteDestination')) {?><div class="cell small"><a href="destinations&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['CurrencyName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="destinations<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  