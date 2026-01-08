<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
TESTIMONIALS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="testimonials" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="testimonials">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Testimonial
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($NameError)) 	{ $errorArray[]	=	"Name cannot be left blank"; }
			if(isset($ContentError))	{ $errorArray[]	=	"Testimonial cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
	<div>
    	<label for="form[Name]" <?php if(isset($NameError)) echo 'class="txtRed osbold"'; ?>>Name <span class="txtRed">*</span></label>
        <input id="form[Name]" name="form[Name]" type="text" placeholder="Name" <?php if(isset($dataValues['Name'])) echo 'value="'.$dataValues['Name'].'"';?> />
    </div>
    <div>
    	<label for="form[TourID]">Tour Code <span class="txtRed">*</span></label>
        <select name="form[TourID]">
        	<option value=''>General Testimonial (No Tour Code)</option>
            <?php foreach($tours as $tkey=>$tvalue){ ?>
            <option value="<?=$tkey?>" <?php if(isset($dataValues['TourID']) && $dataValues['TourID']==$tkey) echo 'selected';?>><?=$tkey.' - '.$tvalue['TourName']?></option>
            <?php } ?>
        </select>
    </div>
    <div>
    	<label for="form[Content]" <?php if(isset($ContentError)) echo 'class="txtRed osbold"'; ?>>Testimonial <span class="txtRed">*</span></label>
        <textarea id="form[Content]" name="form[Content]" placeholder="Testimonial" /><?php if(isset($dataValues['Content'])) echo $dataValues['Content'];?></textarea>
    </div>
    
    <div>
    	<label for="form[ClientCity]">Client City</label>
        <input id="form[ClientCity]" name="form[ClientCity]" type="text" placeholder="Client City"  <?php if(isset($dataValues['ClientCity'])) echo 'value="'.$dataValues['ClientCity'].'"';?> />
    </div>
    
    <div>
    	<label for="form[ClientCountry]">Client Country</label>
        <input id="form[ClientCountry]" name="form[ClientCountry]" type="text" placeholder="Client Country" <?php if(isset($dataValues['ClientCountry'])) echo 'value="'.$dataValues['ClientCountry'].'"';?> />
    </div>
    
    <div>
    	<label for="form[TourDate]" <?php if(isset($TourDateError)) echo 'class="txtRed osbold"'; ?>>Tour Date</label>
        <input class="date-pick" readonly="readonly" id="form[TourDate]" name="form[TourDate]" type="text" placeholder="Tour Date" <?php if(isset($dataValues['TourDate'])) echo 'value="'.date('d M Y',strtotime($dataValues['TourDate'])).'"';?> />
    </div>
    
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
    
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> TESTIMONIAL" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="testimonials" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="testimonials">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Testimonial by ' <span class="txtRed"><?=$dataValues['Name']?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE TESTIMONIAL" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddTestimonial')) {?><a href="testimonials&add" class="button">Add Testimonial</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted testimonial by: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="testimonials">
        <select name="searchType">
            <option value="Name">Name</option>
            <option value="TourID">Tour Code</option>
            <option value="Location">Client Location</option>
            <option value="TourDate">Date</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="testimonials">
    	Testimonials Per Page:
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
    	<?php if(is_allowed('UpdateTestimonial')) {?><div class="cell small"></div><?php } ?>
    	<div class="cell">Name</div>
        <div class="cell">Tour Code</div>
        <div class="cell">Content</div>
        <div class="cell">Client Location</div>
        <div class="cell">Date</div>
        <div class="cell small">Published?</div>
        <?php if(is_allowed('DeleteTestimonial')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateTestimonial')) {?><div class="cell small"><a href="testimonials&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['Name']; ?>'s Tesimonial">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['Name'] ?></div>
        <div class="cell"><?php echo $uvalue['TourID']; ?></div>
        <div class="cell halfwidth"><?php echo limit_words(nl2br($uvalue['Content']),30); ?></div>
        <div class="cell"><?php echo $uvalue['ClientCity'].' '.$uvalue['ClientCountry']; ?></div>
        <div class="cell"><?php if(isset($uvalue['TourDate']))echo date('d M Y',strtotime($uvalue['TourDate'])); ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteTestimonial')) {?><div class="cell small"><a href="testimonials&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['Name']; ?>'s Tesimonial">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="testimonials<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  