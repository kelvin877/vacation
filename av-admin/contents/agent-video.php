<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
Agent Video Inspiration</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="agent-video" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="agent-video" enctype="multipart/form-data">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Video Url
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
			if(isset($VideoNameError)) 	{ $errorArray[]	=	"Video Reference Name cannot be left blank"; }
            if(isset($VideoUrlError)) 	{ $errorArray[]	=	"Video Url cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
    <div>
    	<label for="form[VideoName]" <?php if(isset($VideoNameError)) echo 'class="txtRed osbold"'; ?>>Video Reference Name <span class="txtRed">*</span></label>
        <input id="form[VideoName]" name="form[VideoName]" type="text" placeholder="Video Url" <?php if(isset($dataValues['VideoName'])) echo 'value="'.($dataValues['VideoName']).'"';?> />
    </div>
	<div>
    	<label for="form[VideoUrl]" <?php if(isset($VideoUrlError)) echo 'class="txtRed osbold"'; ?>>Video Url <span class="txtRed">*</span></label>
        <input id="form[VideoUrl]" name="form[VideoUrl]" type="text" placeholder="Video Url" <?php if(isset($dataValues['VideoUrl'])) echo 'value="'.$dataValues['VideoUrl'].'"';?> />
    </div>
    <div>
    <label for="form[RegionID]" <?php if(isset($RegionIDError)) echo 'class="txtRed osbold"'; ?>>Region</label>
    <select id="regionSelect" name="form[RegionID]">
    	<option>SELECT A REGION</option>
    	<?php foreach($regions as $rkey=>$rvalue){ ?>
    	<option value="<?=$rkey?>" <?php if($rkey==$dataValues['RegionID']) echo "selected"; ?>><?=$rvalue['RegionName']?></option>
    	<?php } ?>
    </select>
    </div>
    <div>
    <label for="form[DestinationID]" <?php if(isset($DestinationIDError)) echo 'class="txtRed osbold"'; ?>>Destination</label>
    <select id="destinationSelect" name="form[DestinationID]"> 
    	<option>OR SELECT A DESTINATION</option>
        <?php foreach($destinations as $dkey=>$dvalue){ ?>
    	<option value="<?=$dkey?>" <?php if($dkey==$dataValues['DestinationID']) echo "selected"; ?>><?=$dvalue['DestinationName']?></option>
    	<?php } ?>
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
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> AGENT VIDEO" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="agent-video" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="agent-video">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Agent Video ' <span class="txtRed"><?=$dataValues['VideoName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE AGENT VIDEO" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddAgent')) {?><a href="agent-video&add" class="button">Add Agent Video</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Agent Video: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="agent-video">
        <select name="searchType">
            <option value="VideoName">Agent Video Reference Name</option>
            <option value="VideoUrl">Agent Video Url</option>
            <option value="DestinationName">Destination Name</option>
            <option value="RegionName">Region name</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="agent-video">
    	Videos Per Page:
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

    	<div class="cell">Agent Video Reference Name</div>
        <div class="cell">Agent Video Url</div>
        <div class="cell">Region</div>
        <div class="cell">Destination</div>
        <div class="cell">Download Count</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateAgent')) {?><div class="cell small"><a href="agent-video&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['VideoName']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['VideoName']; ?></div>
        <div class="cell"><a href="<?php echo $uvalue['VideoUrl']; ?>" rel="nofollow" target="_blank"><?php echo $uvalue['VideoUrl']; ?></a></div>
        <div class="cell"><?php echo $uvalue['RegionName']; ?></div> 
        <div class="cell"><?php echo $uvalue['DestinationName']; ?></div>
        <div class="cell small"><?=$uvalue['DownloadCount']?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"><a href="agent-video&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['VideoName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="agent-video<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  