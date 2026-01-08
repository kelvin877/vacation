<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
REDIRECTS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="redirects" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="redirects">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Redirect
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($OldWebsiteError)) 	{ $errorArray[]	=	"Old Webpage cannot be left blank"; }
			if(isset($NewWebsiteError)) 	{ $errorArray[]	=	"New Webpage cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
	<div>
    	<label for="form[OldWebsite]" <?php if(isset($OldWebsiteError)) echo 'class="txtRed osbold"'; ?>>Old Webpage <span class="txtRed">*</span></label>
        <input id="form[OldWebsite]" name="form[OldWebsite]" type="text" placeholder="Old Webpage" <?php if(isset($dataValues['OldWebsite'])) echo 'value="'.$dataValues['OldWebsite'].'"';?> />
    </div>
    <div>
    	<label for="form[NewWebsite]" <?php if(isset($NewWebsiteError)) echo 'class="txtRed osbold"'; ?>>New Webpage <span class="txtRed">*</span></label>
        <input id="form[NewWebsite]" name="form[NewWebsite]" type="text" placeholder="New Webpage" <?php if(isset($dataValues['NewWebsite'])) echo 'value="'.$dataValues['NewWebsite'].'"';?> />
    </div>
    
    <div>
    	<label for="form[Archive]">Active? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
    
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> REDIRECT" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="redirects" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="redirects">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete redirect ' <span class="txtRed"><?=$dataValues['OldWebsite'].' </span> - to - <span class="txtRed">'.$dataValues['NewWebsite'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE REDIRECT" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddRedirect')) {?><a href="redirects&add" class="button">Add Redirect</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted redirect by: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="redirects">
        <select name="searchType">
            <option value="OldWebsite">Old Webpage</option>
            <option value="NewWebsite">New Webpage</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="redirects">
    	Redirects Per Page:
        <select name="perPage" onchange="this.form.submit()">
            <option value="15" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="15") echo 'selected'; ?>>15</option>
            <option value="30"<?php if(isset($_GET['perPage']) && $_GET['perPage']=="30") echo 'selected'; ?>>30</option>
            <option value="50"<?php if(isset($_GET['perPage']) && $_GET['perPage']=="50") echo 'selected'; ?>>50</option>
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
    	<?php if(is_allowed('UpdateRedirect')) {?><div class="cell small"></div><?php } ?>
    	<div class="cell">Old Webpage</div>
        <div class="cell">New Webpage</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteRedirect')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateRedirect')) {?><div class="cell small"><a href="redirects&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['NewWebsite']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell thirdwidth"><?php echo $uvalue['OldWebsite']; ?></div>
        <div class="cell thirdwidth"><?php echo $uvalue['NewWebsite']; ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteRedirect')) {?><div class="cell small"><a href="redirects&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['NewWebsite']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="redirects<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  