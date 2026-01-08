<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
USERS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="users" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="users">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving User Details
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($UsernameError)) 	{ $errorArray[]	=	"Username cannot be left blank"; }
			if(isset($PasswordError)) 	{ $errorArray[]	=	"Password cannot be left blank"; }
			if(isset($EmailError))		{ $errorArray[]	=	"Enter a valid email address"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
	<div>
    	<label for="form[Title]">Title</label>
        <select id="form[Title]" name="form[Title]">
        	<option value="Mr." <?php if(isset($dataValues['Title']) && $dataValues['Title']=="Mr.") echo 'selected';?>>Mr.</option>
            <option value="Mrs." <?php if(isset($dataValues['Title']) && $dataValues['Title']=="Mrs.") echo 'selected';?>>Mrs.</option>
            <option value="Ms." <?php if(isset($dataValues['Title']) && $dataValues['Title']=="Ms.") echo 'selected';?>>Ms.</option>
            <option value="Miss." <?php if(isset($dataValues['Title']) && $dataValues['Title']=="Miss.") echo 'selected';?>>Miss.</option>
        </select>
    </div>
	<div>
    	<label for="form[FirstName]">First Name</label>
        <input id="form[FirstName]" name="form[FirstName]" type="text" placeholder="First Name" <?php if(isset($dataValues['FirstName'])) echo 'value="'.$dataValues['FirstName'].'"';?> />
    </div>
    <div>
    	<label for="form[LastName]">Last Name</label>
        <input id="form[LastName]" name="form[LastName]" type="text" placeholder="Last Name" <?php if(isset($dataValues['LastName'])) echo 'value="'.$dataValues['LastName'].'"';?> />
    </div>
    <div>
    	<label for="form[Username]" <?php if(isset($UsernameError)) echo 'class="txtRed osbold"'; ?>>Username <span class="txtRed">*</span></label>
        <input id="form[Username]" name="form[Username]" type="text" placeholder="Username" <?php if(isset($dataValues['Username'])) echo 'value="'.$dataValues['Username'].'"';?> />
    </div>
    <div>
    	<label for="form[Password]" <?php if(isset($PasswordError)) echo 'class="txtRed osbold"'; ?>>Password <span class="txtRed">*</span> <?php if($edit) { ?><span class="smalltext">(Unchange = Leave Blank)</span><?php } ?></label>
        <input id="form[Password]" name="form[Password]" type="password" placeholder="Password" />
    </div>
    
    <div>
    	<label for="form[Email]" <?php if(isset($EmailError)) echo 'class="txtRed osbold"'; ?>>Email <span class="txtRed">*</span></label>
        <input id="form[Email]" name="form[Email]" type="text" placeholder="Email"  <?php if(isset($dataValues['Email'])) echo 'value="'.$dataValues['Email'].'"';?> />
    </div>
    
    <div>
    	<label for="form[Company]">Company</label>
        <input id="form[Company]" name="form[Company]" type="text" placeholder="Company" <?php if(isset($dataValues['Company'])) echo 'value="'.$dataValues['Company'].'"';?> />
    </div>
    
    <div>
    	<label for="form[Job]">Job Title</label>
        <input id="form[Job]" name="form[Job]" type="text" placeholder="Job Title" <?php if(isset($dataValues['Job'])) echo 'value="'.$dataValues['Job'].'"';?> />
    </div>
    
    <div>
    	<label for="form[PermissionID]">Role <strong><span class="txtRed">*</span></strong></label>
        <select id="form[PermissionID]" name="form[PermissionID]">
        	<?php foreach($UPermissions as $uKey=>$uvalue) { $editGodAccount=true; if($uKey==1) { if(is_allowed('EditUserGod')) { $editGodAccount=true;} else { continue; } } ?>
        		<option value="<?php echo $uKey; ?>" <?php if(isset($dataValues['PermissionID']) && $dataValues['PermissionID']==$uKey) echo 'selected';?>><?php echo $uvalue['UPermissionName']; ?></option>
            <?php } ?>
        </select> &nbsp;<span class="smalltext">&nbsp;* Travel Agent only has access to front-end</span>
    </div>
    
    <div>
    	<label for="form[Archive]">Active? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
    
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> USER" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="users" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="users">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete ' <span class="txtRed"><?=$dataValues['FirstName'].' '.$dataValues['LastName'];?> [<?=$dataValues['Email']?>]</span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE USER" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddUser')) {?><a href="users&add" class="button">Add User</a>
<p>&nbsp;</p><?php } ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted user: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="users">
        <select name="searchType">
            <option value="Name">Name</option>
            <option value="Username">Username</option>
            <option value="Email">Email</option>
            <option value="UPermissionName">Role</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="users">
    	Users Per Page:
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
    	<?php if(is_allowed('UpdateUser')) {?><div class="cell small"></div><?php } ?>
    	<div class="cell">Name</div>
        <div class="cell">Username</div>
        <div class="cell">Email</div>
        <div class="cell">Job Title</div>
        <div class="cell">Role</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteUser')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($allUserData as $ukey=>$uvalue) { $editGodAccount=true; if($uvalue['PermissionID']==1) { if(is_allowed('EditUserGod')) { $editGodAccount=true;} else { $editGodAccount=false; } } ?>
	<div class="row">
    	<?php if(is_allowed('UpdateUser')) {?><div class="cell small"><?php if($editGodAccount) { ?><a href="users&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['FirstName'].' '.$uvalue['LastName']; ?>">EDIT</a><?php } ?></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['FirstName'].' '.$uvalue['LastName']; ?></div>
        <div class="cell"><?php echo $uvalue['Username']; ?></div>
        <div class="cell"><?php echo $uvalue['Email']; ?></div>
        <div class="cell"><?php echo $uvalue['Job']; ?></div>
        <div class="cell"><?php echo $uvalue['UPermissionName']; ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteUser')) {?><div class="cell small"><a href="users&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['FirstName'].' '.$uvalue['LastName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="users<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php } ?>
</div>
<?php } ?>
  