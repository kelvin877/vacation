<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
KEYWORDS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="keywords" class="button">&larr; &nbsp;BACK</a>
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
<form method="post" action="keywords" enctype="multipart/form-data">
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
    		Success Saving Keyword
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($KeywordNameError)) 	{ $errorArray[]	=	"Keyword Name cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
    <span class="txtRed">* Required</span>
    <?php if (!$editable) echo '<br><span class="txtNavyBlue">** Language Independent (not editable)</span><br>'; ?>
	<div>
    	<label for="form[KeywordName]" <?php if(isset($KeywordNameError)) echo 'class="txtRed osbold"'; ?>>Keyword Name <span class="txtRed">*</span></label>
        <input id="form[KeywordName]" name="form[KeywordName]" type="text" placeholder="Keyword Name" <?php if(isset($dataValues['KeywordName'])) echo 'value="'.$dataValues['KeywordName'].'"';?> />
    </div>
    <div>
    	<label for="form[KeywordDescription]" <?php if(isset($KeywordDescriptionError)) echo 'class="txtRed osbold"'; ?>>Keyword Content <br /><span class="smalltext">(No Content means no Landing Page)</span></label>
        <textarea id="form[KeywordDescription]"  class="descriptionMCE" name="form[KeywordDescription]" placeholder="Keyword Description" /><?php if(isset($dataValues['KeywordDescription'])) echo $dataValues['KeywordDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[KeywordMetaDescription]" <?php if(isset($KeywordMetaDescriptionError)) echo 'class="txtRed osbold"'; ?>>Keyword Meta Description <br /><span class="smalltext">(SEO - 150 Max Char / Not needed of Keyword Content Empty)</span></label>
        <textarea id="form[KeywordMetaDescription]" name="form[KeywordMetaDescription]" placeholder="Keyword Meta Description" maxlength="150" /><?php if(isset($dataValues['KeywordMetaDescription'])) echo $dataValues['KeywordMetaDescription'];?></textarea>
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
    
</div>



<?php if(is_allowed('UpdateGallery')) {
$imageSwitchArray	=	array(
							'1'	=>	'tourImage',
							'2'	=>	'tourMap',
							'3'	=>	'mainImage',
							'4'	=>	'thumbnail',
							'5'	=>	'thumbnailtwo'
						);
$imageChangeArray	=	array(
							'1'	=>	'imgInp',
							'2'	=>	'imgInpMap',
							'3'	=>	'imgInpmain',
							'4'	=>	'imgInpThumbnail',
							'5'	=>	'imgInpThumbnailtwo'
						);
if (!empty($dataValues['ImageCredit']) && !is_array($dataValues['ImageCredit'])) {
    $splitCredit    =   explode(',',$dataValues['ImageCredit']);
}
if (!empty($originalData['ImageCredit']) && !is_array($originalData['ImageCredit'])) {
    $splitCredit    =   explode(',', $originalData['ImageCredit']);
}
if (!empty($dataValues['ImageCredit']) && is_array($dataValues['ImageCredit'])) {
    $splitCredit    =   $dataValues['ImageCredit'];
}
?>
<br />
<br />
<ul id="tabs-titles">
	<?php $curIndex=1; foreach($regions as $dkey=>$dvalue) { ?>
    <li <?php if($curIndex==1) echo 'class="current"'; ?>> <!-- default (on page load), first one is currently displayed -->
        <?=$dvalue['RegionName']?> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?>
    </li>
    <?php $curIndex++; } ?>
</ul>
<ul id="tabs-contents" class="keywordImages">
	<?php $curIndex=1; foreach($regions as $dkey=>$dvalue) { ?>
    <li>
        <div class="content">
        	<div class="table">
            	<div class="row">
                	<div class="cell">
                    	<input type="file" name="<?=$imageSwitchArray[$dkey]?>" accept=".png, .jpg, .jpeg" id="<?=$imageChangeArray[$dkey]?>" <?php if (!$editable) echo "disabled"; ?>>
						<?php if(file_exists($scan_dir.$dkey.'/banner/'.$_GET['edit'].".jpg")) {?><br /><br />
                            <img src="<?=$target_dir.$dkey.'/banner/'.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="250" id="<?=$imageSwitchArray[$dkey]?>"  />
                        <?php }
                        else if (file_exists($scan_dir . $dkey . '/banner/' . $_POST['originalID'] . ".jpg")) { ?><br /><br />
                            <img src="<?=$target_dir . $dkey . '/banner/' . $_POST['originalID'] . '.jpg?v=' . rand(0, 1000)?>" width="250" id="<?=$imageSwitchArray[$dkey]?>">
                        <?php } ?>
                        <div>
                            <br />
                            <input type="text" name="form[ImageCredit][]" maxlength="35" placeholder="Image Credit" <?php if(isset($splitCredit[$dkey-1])) echo 'value="'.$splitCredit[$dkey-1].'"';?> <?php if (!$editable) echo "disabled"; ?>>
                            <?php 
                            if (!$editable) {
                            ?>
                            <input type="hidden" name="form[ImageCredit][]" value="<?=$splitCredit[$dkey-1]?>">
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
			</div>
        </div>
    </li>
   <?php } ?>
</ul>
<div class="clearfloat"></div><p>&nbsp;</p><br />
<?php } ?>


<div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> KEYWORD" />
    </div>


</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="keywords" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="keywords">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Keyword ' <span class="txtRed"><?=$dataValues['KeywordName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE KEYWORD" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddKeyword')) {?><a href="keywords?add" class="button">Add Keyword</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Keyword: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="keywords">
        <select name="searchType">
            <option value="KeywordName">Keyword Name</option>
            <option value="KeywordDescription">Keyword Description</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="keywords">
    	Keywords Per Page:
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
    	<?php if(is_allowed('UpdateKeyword')) {?><div class="cell small"></div><?php } ?>
        <div class="cell">Keyword Friendly Url</div>
    	<div class="cell">Keyword Name</div>
        <div class="cell">Keyword Description</div>
        <div class="cell">Keyword Order</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteKeyword')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateKeyword')) {?><div class="cell small"><a href="keywords?edit=<?=$ukey?>" title="Edit <?php echo $uvalue['CurrencyName']; ?>">EDIT</a></div><?php } ?>
        <div class="cell"><?php echo $uvalue['KeywordFriendlyUrl']; ?></div>
    	<div class="cell"><?php echo $uvalue['KeywordName']; ?></div>
        <div class="cell"><?php echo limit_words(nl2br($uvalue['KeywordDescription']),30); ?></div>
        <div class="cell"><?php echo $uvalue['KeywordOrder']; ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteKeyword')) {?><div class="cell small"><a href="keywords?delete=<?=$ukey?>" title="Delete <?php echo $uvalue['CurrencyName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="keywords<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  