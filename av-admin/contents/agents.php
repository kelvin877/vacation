<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
AGENTS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="agents" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="agents">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Agent User Details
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
    	<label for="form[AgentName]">Agent Name</label>
        <input id="form[AgentName]" name="form[AgentName]" type="text" placeholder="Agent Name" <?php if(isset($dataValues['AgentName'])) echo 'value="'.$dataValues['AgentName'].'"';?> />
    </div>
    <div>
    	<label for="form[Agency]">Agency</label>
        <input id="form[Agency]" name="form[Agency]" type="text" placeholder="Agency" <?php if(isset($dataValues['Agency'])) echo 'value="'.$dataValues['Agency'].'"';?> />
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
    	<label for="form[Phone]">Phone</label>
        <input id="form[Phone]" name="form[Phone]" type="text" placeholder="Phone" <?php if(isset($dataValues['Phone'])) echo 'value="'.$dataValues['Phone'].'"';?> />
    </div>
    
    <div>
    	<label for="form[CountryID]">Location</label>
        <select name="form[CountryID]" id="form[CountryID]">
        	<?php foreach($country as $lkey=>$lvalue) { ?>
            <option value="<?=$lvalue['CountryID']?>"  <?php if(isset($dataValues['CountryID']) && $dataValues['CountryID']==$lvalue['CountryID']) echo 'selected';?>><?=$lvalue['CountryName1']?></option>
            <?php } ?>
        </select>
    </div>
    
    <div>
    	<label for="form[City]">City</label>
        <input id="form[City]" name="form[City]" type="text" placeholder="Phone" <?php if(isset($dataValues['City'])) echo 'value="'.$dataValues['City'].'"';?> />
    </div>
    
    <div>
    	<label for="form[Consortia]">Consortia</label>
        <input id="form[Consortia]" name="form[Consortia]" type="text" placeholder="Consortia" <?php if(isset($dataValues['Consortia'])) echo 'value="'.$dataValues['Consortia'].'"';?> />
    </div>
    
    <div>
    	<label for="form[Newsletter]">Newsletter Signup? <span class="txtRed">*</span></label>
        <select id="form[Newsletter]" name="form[Newsletter]">
        	<option value="Y" <?php if(isset($dataValues['Newsletter']) && $dataValues['Newsletter']=="Y") echo 'selected';?>>Yes</option>
            <option value="N" <?php if(isset($dataValues['Newsletter']) && $dataValues['Newsletter']=="N") echo 'selected';?>>No</option>
        </select>
    </div>
    
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
    
    
    
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> AGENT" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="agents" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="agents">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete ' <span class="txtRed"><?=$dataValues['AgentName']?> of [<?=$dataValues['Agency']?>]</span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE AGENT" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddAgent')) {?><a href="agents&add" class="button">Add Agent</a>
<p>&nbsp;</p><?php } ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted agent: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>

<form method="get" action="submission/downloadAgentListCSV.php" class="inline">

<input class="date-pick" readonly="readonly" id="form[TourDate]" name="type" type="text" placeholder="Date" />

<input type="submit" class="button  inline" value="👈 Export agent list"></form>
<br />*: ⬆ Enter a date to export a list of <strong>NEW</strong> agents since that date.<br />If above date is left empty, you will export a full list of agents.
<br /><br />
<div class="floatleft">
	<form method="get" action="agents">
        <select name="searchType">
            <option value="AgentName">Name</option>
            <option value="Username">Username</option>
            <option value="Email">Email</option>
            <option value="Agency">Agency</option>
             <option value="Location">Location</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="agents">
    	Agents Per Page:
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
        <div class="cell">Username</div>
        <div class="cell">Email</div>
        <div class="cell">Agency</div>
        <div class="cell">Location</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($allUserData as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateAgent')) {?><div class="cell small"><a href="agents&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['FirstName'].' '.$uvalue['LastName']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['AgentName']; ?></div>
        <div class="cell"><?php echo $uvalue['Username']; ?></div>
        <div class="cell"><?php echo $uvalue['Email']; ?></div>
        <div class="cell"><?php echo $uvalue['Agency']; ?></div>
        <div class="cell"><?php if(!empty($uvalue['City'])) { echo $uvalue['City'].', '; } ?><?php echo $uvalue['CountryName1']; ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"><a href="agents&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['FirstName'].' '.$uvalue['LastName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="agents<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php } ?>
</div>
<script>
 $( function() {
$( ".datepicker" ).datepicker({
				dateFormat: 'd MM yy',
				changeMonth: true,
      			changeYear: true
			});
});
</script>
<?php } ?>

  