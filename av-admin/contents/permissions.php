<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
PERMISSIONS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="permissions" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="permissions">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; $assistP	=	$dataValues['Permissions']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Permissions
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($UPermissionNameError)) 	{ $errorArray[]	=	"Role Name cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
	<div>
    	<label for="form[UPermissionName]">Role Name</label>
        <input id="form[UPermissionName]" name="form[UPermissionName]" type="text" placeholder="Role Name" <?php if(isset($dataValues['UPermissionName'])) echo 'value="'.$dataValues['UPermissionName'].'"';?> <?php if(isset($dataValues['UPermissionName']) && $dataValues['UPermissionName']=="God") echo 'disabled';?> />
    </div>
    
    <div>
    	<label class="osbold">Permissions</label><br />
        <div class="columnPermissions">
        <?php foreach($Permissions as $pkey=>$pvalue) { ?>
        	<div><input name="form[Permissions][]" type="checkbox" id="<?='p'.$pkey;?>" value="<?=$pkey;?>" class="verticalMiddle" <?php if(in_array($pvalue,$dataValues['Permissions']) || in_array($pkey,$assistP)) echo 'checked'; ?>> &nbsp;<label class="smalllabel" for="<?='p'.$pkey;?>"><?=implode(' ',preg_split('/(?=[A-Z])/',$pvalue))?></label></div>
        <?php } ?>
        </div>
    </div>
    <br />
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
    
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> ROLE" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="users" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="permissions">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete ' <span class="txtRed"><?=$dataValues['UPermissionName']?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE ROLE" />
    </form>
<?php } ?>







<?php if($view) { ?>

<?php if(is_allowed('AddPermissions')) {?><a href="permissions&add" class="button">Add Role</a>
<p>&nbsp;</p><?php } ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted role: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="table tableDetails">
	<div class="row">
    	<?php if(is_allowed('UpdatePermissions')) {?><div class="cell small"></div><?php } ?>
    	<div class="cell">Role</div>
        <div class="cell">Permissions</div>
        <?php if(is_allowed('DeletePermissions')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($roles as $ukey=>$uvalue) { ksort($uvalue['Permissions']);?>
	<div class="row">
    	<?php if(is_allowed('UpdatePermissions')) {?><div class="cell small"><a href="permissions&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['FirstName'].' '.$uvalue['LastName']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['UPermissionName']; ?></div>
        <div class="cell"><?php echo implode(', ',$uvalue['Permissions']); ?></div>
        <?php if(is_allowed('DeletePermissions')) {?><div class="cell small"><?php if($uvalue['UPermissionName']!='God') { ?><a href="permissions&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['FirstName'].' '.$uvalue['LastName']; ?>">DELETE</a><?php } ?></div><?php } ?>
    </div>
	<?php } ?>
</div>
<?php } ?>
  