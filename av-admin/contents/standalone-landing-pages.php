<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
STANDALONE LANDING PAGES</h1>
<p>&nbsp;</p>
<?php if($add || $edit) { ?>
<a href="standalone-landing-pages" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="standalone-landing-pages" enctype="multipart/form-data">
<?php 
if((isset($_GET['edit']) || isset($_POST['form']['id'])) && $dataValues !== false) { 
?>
    <input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php 
}
?>
    <div class="dataEntry">
        <?php if(isset($_GET['success'])) {?>
        <div class="error txtRed">
            Success Saving Standalone Landing Page
        </div>
        <?php } ?>
        <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
        <div class="error txtRed backgroundLightRed"> 
            <?php
            if(isset($StandaloneLandingPageNameError)) 	{ $errorArray[]	=	"Standalone Landing Page Name cannot be left blank"; }
            echo implode('<br />',$errorArray);
            ?>
        </div>
        <?php } ?>
        <span class="txtRed">* Required</span>
        <div>
            <label for="form[StandaloneLandingPageName]" <?php if(isset($StandaloneLandingPageNameError)) echo 'class="txtRed osbold"'; ?>>Standalone Landing Page Name <span class="txtRed">*</span></label>
            <input id="form[StandaloneLandingPageName]" name="form[StandaloneLandingPageName]" type="text" placeholder="StandaloneLandingPage Name" <?php if(isset($dataValues['StandaloneLandingPageName'])) echo 'value="'.$dataValues['StandaloneLandingPageName'].'"';?> />
        </div>
        <div>
            <label for="form[StandaloneLandingPageDescription]">Standalone Landing Page Content <br /><span class="smalltext">(No Content means no Landing Page)</span></label>
            <textarea id="form[StandaloneLandingPageDescription]"  class="descriptionMCE" name="form[StandaloneLandingPageDescription]" placeholder="Standalone Landing Page Description" /><?php if(isset($dataValues['StandaloneLandingPageDescription'])) echo stripslashes($dataValues['StandaloneLandingPageDescription']);?></textarea>
        </div>
        <div>
            <label for="form[StandaloneLandingPageMetaDescription]">Standalone Landing Page Meta Description <br /><span class="smalltext">(SEO - 150 Max Char / Not needed if Standalone Landing Page Content Empty)</span></label>
            <textarea id="form[StandaloneLandingPageMetaDescription]" name="form[StandaloneLandingPageMetaDescription]" placeholder="Standalone Landing Page Meta Description" maxlength="150" /><?php if(isset($dataValues['StandaloneLandingPageMetaDescription'])) echo stripslashes($dataValues['StandaloneLandingPageMetaDescription']);?></textarea>
        </div>
        
        <div>
            <label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
            <select id="form[Archive]" name="form[Archive]">
                <option value="N" <?php if((isset($dataValues['Archive']) && $dataValues['Archive']=="N")) echo 'selected';?>>Yes</option>
                <option value="Y" <?php if((isset($dataValues['Archive']) && $dataValues['Archive']=="Y")) echo 'selected';?>>No</option>
            </select>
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
            <?=$dvalue['RegionName']?>
        </li>
        <?php $curIndex++; } ?>
    </ul>
    <ul id="tabs-contents" class="standaloneLandingPageImages">
        <?php $curIndex=1; foreach($regions as $dkey=>$dvalue) { ?>
        <li>
            <div class="content">
                <div class="table">
                    <div class="row">
                        <div class="cell">
                            <input type="file" name="<?=$imageSwitchArray[$dkey]?>" accept=".png, .jpg, .jpeg" id="<?=$imageChangeArray[$dkey]?>">
                            <?php if(file_exists($scan_dir.$dkey.'/banner/'.$_GET['edit'].".jpg")) {?><br /><br />
                                <img src="<?=$target_dir.$dkey.'/banner/'.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="250" id="<?=$imageSwitchArray[$dkey]?>"  />
                            <?php } ?>
                            <div>
                                <br />
                                <input type="text" name="form[ImageCredit][]" maxlength="35" placeholder="Image Credit" <?php if(isset($splitCredit[$dkey-1])) echo 'value="'.$splitCredit[$dkey-1].'"';?>>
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
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> STANDALONE LANDING PAGE" />
    </div>
</form>
<?php } ?>
<?php if($delete) { ?>
    <a href="standalone-landing-pages" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="standalone-landing-pages">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete the Standalone Landing Page ' <span class="txtRed"><?=$dataValues['StandaloneLandingPageName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE STANDALONE LANDING PAGE">
    </form>
<?php } ?>
<?php if($view) { ?>
<?php if(is_allowed('AddStandaloneLandingPage')) {?><a href="standalone-landing-pages?add" class="button">Add Standalone Landing Page</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Standalone Landing Page: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="standalone-landing-pages">
        <select name="searchType">
            <option value="StandaloneLandingPageName">Standalone Landing Page Name</option>
            <option value="StandaloneLandingPageDescription">Standalone Landing Page Description</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="standalone-landing-pages">
    	Standalone Landing Pages Per Page:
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
    	<?php if(is_allowed('UpdateStandaloneLandingPage')) {?><div class="cell small"></div><?php } ?>
        <div class="cell">Standalone Landing Pages Friendly Url</div>
    	<div class="cell">Standalone Landing Pages Name</div>
        <div class="cell">Standalone Landing Pages Description</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteStandaloneLandingPage')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateStandaloneLandingPage')) {?><div class="cell small"><a href="standalone-landing-pages?edit=<?=$ukey?>" title="Edit">EDIT</a></div><?php } ?>
        <div class="cell"><?php echo $uvalue['StandaloneLandingPageFriendlyUrl']; ?></div>
    	<div class="cell"><?php echo $uvalue['StandaloneLandingPageName']; ?></div>
        <div class="cell"><?php echo limit_words(nl2br(stripslashes($uvalue['StandaloneLandingPageDescription'])),30); ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteStandaloneLandingPage')) {?><div class="cell small"><a href="standalone-landing-pages?delete=<?=$ukey?>" title="Delete">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="standalone-landing-pages<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  