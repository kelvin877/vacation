<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
LOCAL CONTACTS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="local-contacts" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="local-contacts" enctype="multipart/form-data">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Local Contact Details
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($NameError)) 	{ $errorArray[]	=	"Name cannot be left blank"; }
			if(isset($EmailError))		{ $errorArray[]	=	"Enter a valid email address"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
	<div>
    	<label for="form[Name]">Local Contact Name</label>
        <input id="form[Name]" name="form[Name]" type="text" placeholder="Local Contact Name" <?php if(isset($dataValues['Name'])) echo 'value="'.$dataValues['Name'].'"';?> />
    </div>
    <div>
    	<label for="form[Position]">Local Contact Job Title</label>
        <input id="form[Position]" name="form[Position]" type="text" placeholder="Local Contact Job Title" <?php if(isset($dataValues['Position'])) echo 'value="'.$dataValues['Position'].'"';?> />
    </div>
    <div>
    	<label for="form[Email]" <?php if(isset($EmailError)) echo 'class="txtRed osbold"'; ?>>Email <span class="txtRed">*</span></label>
        <input id="form[Email]" name="form[Email]" type="text" placeholder="Email"  <?php if(isset($dataValues['Email'])) echo 'value="'.$dataValues['Email'].'"';?> />
    </div>
    
    <div>
    	<label for="form[Phone]">Phone</label>
        <input id="form[Phone]" name="form[Phone]" type="text" placeholder="Phone" <?php if(isset($dataValues['Phone'])) echo 'value="'.$dataValues['Phone'].'"';?> />
    </div>
    
    <div>
    	<label for="form[Content]">Bio</label>
        <textarea id="form[Content]" name="form[Content]"><?php if(isset($dataValues['Content'])) echo $dataValues['Content'];?></textarea>
    </div>
    
    <div>
    	<label for="form[Skype]">Skype</label>
        <input id="form[Skype]" name="form[Skype]" type="text" placeholder="Skype" <?php if(isset($dataValues['Skype'])) echo 'value="'.$dataValues['Skype'].'"';?> />
    </div>
    
    <div>
    	<label for="form[LocationID]">Location</label>
        <select name="form[LocationID]" id="form[LocationID]">
        	<?php foreach($location as $lkey=>$lvalue) { ?>
            <option value="<?=$lvalue['LocationID']?>"  <?php if(isset($dataValues['LocationID']) && $dataValues['LocationID']==$lvalue['LocationID']) echo 'selected';?>><?=$lvalue['LocationName']?></option>
            <?php } ?>
        </select>
    </div>
    
    <div>
    	<label for="form[TeamID]">Team</label>
        <select name="form[TeamID]" id="form[TeamID]">
        	<?php foreach($team as $lkey=>$lvalue) { ?>
            <option value="<?=$lvalue['TeamID']?>"  <?php if(isset($dataValues['TeamID']) && $dataValues['TeamID']==$lvalue['TeamID']) echo 'selected';?>><?=$lvalue['Team']?></option>
            <?php } ?>
        </select>
    </div>
    
    <div>
    	<label for="form[IsLocalContact]">Is Local Contact? <span class="txtRed">*</span></label>
        <select id="form[IsLocalContact]" name="form[IsLocalContact]">
        	<option value="N" <?php if(isset($dataValues['IsLocalContact']) && $dataValues['IsLocalContact']=="N") echo 'selected';?>>No</option>
            <option value="Y" <?php if(isset($dataValues['IsLocalContact']) && $dataValues['IsLocalContact']=="Y") echo 'selected';?>>yes</option>
        </select>
    </div>
    
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
	<br />
    <div class="ossbold mediumlargetext">Photo</div>
        <span class="smalltext">(please upload an image at least 150x150px with a ratio of 1:1)</span><br />
        <span class="smalltext">(do not use blank spaces and/or special characters in your file names)</span><br /><br />
        <input type="file" name="mainImage" accept=".png, .jpg, .jpeg" id="imgInpmain" />
        <?php if(file_exists($scan_dir.$dataValues['ImageUrl']) && !empty($dataValues['ImageUrl'])) {?><br /><br />
            <img src="<?=$target_dir.$dataValues['ImageUrl']."?v=".rand(0,1000).""?>" width="150" id="mainImage"  />
        <?php } ?>
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?>  LOCAL CONTACT" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="local-contacts" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="local-contacts">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete ' <span class="txtRed"><?=$dataValues['Name']?> of [<?=$dataValues['LocationName']?>]</span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE LOCAL CONTACT" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddAgent')) {?><a href="local-contacts&add" class="button">Add Local Contact</a>
<p>&nbsp;</p><?php } ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Local Contact: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="local-contacts">
        <select name="searchType">
            <option value="Name">Name</option>
            <option value="Team">Team</option>
            <option value="Position">Job Title</option>
            <option value="Email">Email</option>
            <option value="LocationName">Location</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="local-contacts">
    	Local Contacts Per Page:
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
<?php } ?>
<br />
<div class="table tableDetails">
	<div class="row">
    	<?php if(is_allowed('UpdateAgent')) {?><div class="cell small"></div><?php } ?>
    	<div class="cell">Name</div>
        <div class="cell">Team</div>
        <div class="cell">Position</div>
        <div class="cell">Location</div>
        <div class="cell small">Is Local Contact?</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($allUserData as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateAgent')) {?><div class="cell small"><a href="local-contacts&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['Name']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['Name']; ?></div>
        <div class="cell"><?php echo $uvalue['Team']; ?></div>
        <div class="cell"><?php echo $uvalue['Position']; ?></div>
        <div class="cell"><?php echo $uvalue['LocationName']; ?></div>
        <div class="<?php if($uvalue['IsLocalContact']=='N') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"><a href="local-contacts&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['Name']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="local-contacts<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php } ?>
</div>
<?php } ?>
  