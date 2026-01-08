<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
Agent Flyer Materials</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="agent-flyer-materials" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="agent-flyer-materials" enctype="multipart/form-data">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Agent Flyer
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($MaterialTitleError)) 	{ $errorArray[]	=	"Material Title Name cannot be left blank"; }
            if(isset($mainImageError)) { $errorArray[] = "Please upload the flyer"; }
            if(isset($ThumbnailError)) {$errorArray[] = "Please upload thumbnail of the flyer"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
	<div>
    	<label for="form[MaterialTitle]" <?php if(isset($MaterialTitleError)) echo 'class="txtRed osbold"'; ?>>Material Title <span class="txtRed">*</span></label>
        <input id="form[MaterialTitle]" name="form[MaterialTitle]" type="text" placeholder="Material Title" <?php if(isset($dataValues['MaterialTitle'])) echo 'value="'.$dataValues['MaterialTitle'].'"';?> />
    </div>
    
    <div>
    	<label for="form[RegionID]">Region</label>
        <select name="form[RegionID]" id="form[RegionID]">
        	<?php foreach($regions as $lkey=>$lvalue) { ?>
            <option value="<?=$lkey?>"  <?php if(isset($dataValues['RegionID']) && $dataValues['RegionID']==$lkey) echo 'selected';?>><?=$lvalue['RegionName']?></option>
            <?php } ?>
        </select>
    </div>
    
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="n") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="y") echo 'selected';?>>No</option>
        </select>
    </div>
     
    <?php if(is_allowed('UpdateGallery')) {?>
        <div class="ossbold mediumlargetext">Agent Flyer <span class="txtRed" style="font-size: 15px">*</span></div>
        
        <?php if(isset($mainImageError)){ ?> 
            <div class="txtRed osbold">Please upload a PDF</div><br />
        <?php }else{?>
            <span class="smalltext">(please upload a PDF)</span><br /><br />
        <?php }?>
        <input type="file" name="mainImage" accept=".pdf" id="imgInpmain" />
        <?php if(isset($dataValues['PdfUrl']) && file_exists($scan_dir.$dataValues['PdfUrl']) && !empty($dataValues['PdfUrl'])) {?><br /><br />
            <iframe src="<?=$target_dir.$dataValues['PdfUrl']."?v=".rand(0,1000).""?>" width="320" height="420" id="mainImage"  /></iframe>
        <?php } ?>
    <?php } ?>
    <p>&nbsp;</p>
	<?php if(is_allowed('UpdateGallery')) {?>
    <div class="tourImageUpload">
        <div class="ossbold mediumlargetext">Flyer Thumbnail<span class="txtRed" style="font-size: 15px">*</span></div>
        <?php if(isset($ThumbnailError)){ ?> 
            <div class="txtRed osbold">Please upload an image at least 232x300 (upload JPG). (Remove special characters from file names. ie: !@#$%^&*)</div><br />
        <?php }else{ ?>
            <span class="smalltext">(please upload an image at least 232x300) (upload JPG). (Remove special characters from file names. ie: !@#$%^&*)</span><br /><br />
        <?php }?>
		 
		
        <input type="file" name="Thumbnail" accept=".png, .jpg, .jpeg" id="imgInpThumbnail" />
        <?php if(isset($dataValues['ThumbnailUrl']) && file_exists($scan_dir_thumb.$dataValues['ThumbnailUrl']) && !empty($dataValues['ThumbnailUrl'])) {?><br /><br />
            <img src="<?=$target_dir_thumb.$dataValues['ThumbnailUrl']."?v=".rand(0,1000).""?>" width="232" id="thumbnail"  />
        <?php } ?>
    </div>
    <br />
    <?php } ?>
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> AGENT FLYER" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="agent-flyer-materials" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="agent-flyer-materials">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Agent Flyer ' <span class="txtRed"><?=$dataValues['MaterialTitle'];?></span> ' of <?=$dataValues['RegionName'];?>?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE AGENT FLYER" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddAgent')) {?><a href="agent-flyer-materials&add" class="button">Add Agent Flyer</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Agent Flyer: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="agent-flyer-materials">
        <select name="searchType">
            <option value="MaterialTitle">Flyer Name</option>
            <option value="RegionName">Region</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="agent-flyer-materials">
    	Flyers Per Page:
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

    	<div class="cell">Flyer Name</div>
        <div class="cell">Region</div>
        <div class="cell">Download Count</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateAgent')) {?><div class="cell small"><a href="agent-flyer-materials&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['AgentEventName']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['MaterialTitle']; ?></div>
        <div class="cell"><?php echo $uvalue['RegionName']; ?></div>
        <div class="cell small"><?=$uvalue['DownloadCount']?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"><a href="agent-flyer-materials&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['AgentEventName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="agent-flyer-materials<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  