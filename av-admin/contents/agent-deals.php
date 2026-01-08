<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
Agent Deals</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="agent-deals" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="agent-deals" enctype="multipart/form-data">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Agent Event
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($AgentEventNameError)) 	{ $errorArray[]	=	"Agent Deal Name cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
	<div>
    	<label for="form[AgentEventName]" <?php if(isset($AgentEventNameError)) echo 'class="txtRed osbold"'; ?>>Agent Deal Name <span class="txtRed">*</span></label>
        <input id="form[AgentEventName]" name="form[AgentEventName]" type="text" placeholder="Agent Deal Name" <?php if(isset($dataValues['AgentEventName'])) echo 'value="'.$dataValues['AgentEventName'].'"';?> />
    </div>
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
     
    <?php if(is_allowed('UpdateGallery')) {?>
        <div class="ossbold mediumlargetext">Agent Deal Image</div>
        <span class="smalltext">(please upload an image at least 1600px width (ex 1600x950) with a ratio of 32:19)</span><br /><br />
        <input type="file" name="mainImage" accept=".png, .jpg, .jpeg" id="imgInpmain" />
        <?php if(file_exists($scan_dir.$_GET['edit'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="450" id="mainImage"  />
        <?php } ?>
        <div><input type="text" name="form[ImageCredit]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit'])) echo 'value="'.$dataValues['ImageCredit'].'"';?>></div>
    <?php } ?>

    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> AGENT DEAL" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="agent-deals" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="agent-deals">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Agent Deal ' <span class="txtRed"><?=$dataValues['AgentEventName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE AGENT DEAL" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddAgent')) {?><a href="agent-deals&add" class="button">Add Agent Deal</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Agent Deal: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="agent-deals">
        <select name="searchType">
            <option value="AgentEventName">Agent Event Name</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="agent-deals">
    	Specialss Per Page:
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
    	<?php if(is_allowed('UpdateAgent')) {?><div class="cell small"></div><?php } ?>

    	<div class="cell">Agent Deal Name</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateAgent')) {?><div class="cell small"><a href="agent-deals&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['AgentEventName']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['AgentEventName']; ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"><a href="agent-deals&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['AgentEventName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="agent-deals<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  