<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
SPECIALS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="specials" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="specials" enctype="multipart/form-data">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Specials
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($SpecialsNameError)) 	{ $errorArray[]	=	"Specials Name cannot be left blank"; }
			if(isset($SpecialsDescriptionError)) 	{ $errorArray[]	=	"Specials Description cannot be left blank"; }
			if(isset($SpecialsMetaDescriptionError))	{ $errorArray[]	=	"Specials Meta Description cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
	<div>
    	<label for="form[SpecialsName]" <?php if(isset($SpecialsNameError)) echo 'class="txtRed osbold"'; ?>>Specials Name <span class="txtRed">*</span></label>
        <input id="form[SpecialsName]" name="form[SpecialsName]" type="text" placeholder="Specials Name" <?php if(isset($dataValues['SpecialsName'])) echo 'value="'.$dataValues['SpecialsName'].'"';?> />
    </div>
    <div>
    	<label for="form[SpecialsSubTitle]" <?php if(isset($SpecialsSubTitleError)) echo 'class="txtRed osbold"'; ?>>Specials SubTitle <span class="txtRed">*</span></label>
        <textarea id="form[SpecialsSubTitle]" name="form[SpecialsSubTitle]" placeholder="Specials SubTitle" /><?php if(isset($dataValues['SpecialsSubTitle'])) echo $dataValues['SpecialsSubTitle'];?></textarea>
    </div>
    <div>
    	<label for="form[SpecialsDescription]" <?php if(isset($SpecialsDescriptionError)) echo 'class="txtRed osbold"'; ?>>Specials Content <span class="txtRed">*</span></label>
        <textarea id="form[SpecialsDescription]" name="form[SpecialsDescription]" placeholder="Specials Description" /><?php if(isset($dataValues['SpecialsDescription'])) echo $dataValues['SpecialsDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[SpecialsTC]" <?php if(isset($SpecialsTCError)) echo 'class="txtRed osbold"'; ?>>Specials Terms and Conditions <span class="txtRed">*</span></label>
        <textarea id="form[SpecialsTC]"  name="form[SpecialsTC]" placeholder="Specials Terms and Conditions" /><?php if(isset($dataValues['SpecialsTC'])) echo $dataValues['SpecialsTC'];?></textarea>
    </div>
    
    <div>
    	<label for="form[StartDate]" <?php if(isset($StartDateError)) echo 'class="txtRed osbold"'; ?>>Start and End Date <span class="txtRed">*</span></label>
        <input id="form[StartDate]" name="form[StartDate]" class="datepicker" type="text" placeholder="Start Date" <?php if(isset($dataValues['StartDate']) && !empty($dataValues['StartDate'])) echo 'value="'.date('j F Y',strtotime($dataValues['StartDate'])).'"';?> />
        <input id="form[EndDate]" name="form[EndDate]" class="datepicker" type="text" placeholder="End Date" <?php if(isset($dataValues['EndDate']) && !empty($dataValues['EndDate'])) echo 'value="'.date('j F Y',strtotime($dataValues['EndDate'])).'"';?> />
    </div>
    
    <div>
    	<label for="form[SpecialsTypeID]">Specials Type <span class="txtRed">*</span></label>
        <select id="form[SpecialsTypeID]" name="form[SpecialsTypeID]" class="special-type-id">
        	<?php foreach($specialsTypes as $skey=>$svalue) { ?>
        	<option value="<?=$skey?>" <?php if(isset($dataValues['SpecialsTypeID']) && $dataValues['SpecialsTypeID']==$skey) echo 'selected';?>><?=$svalue?></option>
            <?php } ?>
            <!-- <option value="others">Add Others</option> -->
        </select>
    </div>
    
    <div>
    	<label for="form[SpecialsOUrl]" <?php if(isset($SpecialsOUrlError)) echo 'class="txtRed osbold"'; ?>>Specials Url / Url Name </label>
        <input id="form[SpecialsOUrl]" name="form[SpecialsOUrl]" type="text" placeholder="Specials Url" <?php if(isset($dataValues['SpecialsOUrl'])) echo 'value="'.$dataValues['SpecialsOUrl'].'"';?> />
        <input id="form[SpecialsOUrlName]" name="form[SpecialsOUrlName]" type="text" placeholder="Specials Url Name" <?php if(isset($dataValues['SpecialsOUrlName'])) echo 'value="'.$dataValues['SpecialsOUrlName'].'"';?> />
    </div>
    
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
    
    <?php if(is_allowed('UpdateGallery')) {?>
        <div class="ossbold mediumlargetext">Specials Image</div>
        <span class="smalltext">(please upload an image at least 500px (500x450) width)</span><br /><br />
        <input type="file" name="mainImage" accept=".png, .jpg, .jpeg" id="imgInpmain" />
        <?php if(file_exists($scan_dir.$_GET['edit'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
        <?php } ?>
        <div><span class="smalltext">You must re-upload picture for new Image Credit to activate</span><br /><input type="text" name="form[ImageCredit]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit'])) echo 'value="'.$dataValues['ImageCredit'].'"';?>></div>
    <?php } ?>

    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> SPECIALS" />
    </div>
</div>
</form>

<script>
		$( function() {
			$( ".datepicker" ).datepicker({
				dateFormat: 'd MM yy',
				changeMonth: true,
      			changeYear: true
			});
        });
        
        $(".special-type-id").on('change', function(e){
            let currentSelection = $(e.target).children(':selected').val();
            if(currentSelection == 'others'){
                $(e.target).after('<input type="text" name="form[SpecialsTypeName]" placeholder="Enter New Special Type Name Here" />');
            }else{
                $('input[name="form[SpecialsTypeName]"]').remove();
            }
            console.log(currentSelection);
        }) 
</script>

<?php } ?>

<?php if($delete) { ?>
    <a href="specials" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="specials">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Specials ' <span class="txtRed"><?=$dataValues['SpecialsName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE SPECIALS" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddSpecials')) {?><a href="specials&add" class="button">Add Specials</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Specials: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="specials">
        <select name="searchType">
            <option value="SpecialsName">Specials Name</option>
            <option value="SpecialsSubTitle">Specials Subtitle</option>
            <option value="SpecialsDescription">Specials Description</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="specials">
    	Specials Per Page:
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
    	<?php if(is_allowed('UpdateSpecials')) {?><div class="cell small"></div><?php } ?>

    	<div class="cell">Specials Name</div>
        <div class="cell">Specials Subtitle</div>
        <div class="cell">Specials Description</div>
        <div class="cell">Specials Type</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteSpecials')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateSpecials')) {?><div class="cell small"><a href="specials&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['SpecialsName']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['SpecialsName']; ?></div>
        <div class="cell"><?php echo $uvalue['SpecialsSubTitle']; ?></div>
        <div class="cell"><?php echo strip_tags(limit_words(nl2br($uvalue['SpecialsDescription']),30)); ?></div>
        <div class="cell"><?php echo ucwords(strtolower($uvalue['SpecialsTypeName'])); ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteSpecials')) {?><div class="cell small"><a href="specials&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['SpecialsName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="specials<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  