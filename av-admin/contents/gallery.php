<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
<?php if(isset($_GET['place']) && !isset($_GET['edit'])) { /* $place	=	arrayColumn($data,'PlaceName'); echo 'Gallery for Place '. $place[array_key_first($place)]; */ }?>
<?php if(isset($_GET['tour']) && !isset($_GET['edit'])) { echo 'Gallery for Tour '. $_GET['tour']; }?>
<?php if(isset($_GET['edit'])) { echo 'Image'; }?>

</h1>
<p>&nbsp;</p>

<?php if($add || $edit) { ?>
<a href="gallery<?php echo '&'.$currentLoc.'='.$currentSelection?>" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="gallery<?php echo '&'.$currentLoc.'='.$currentSelection?>" enctype="multipart/form-data">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_GET['tour']) || isset($_POST['form']['tour'])) { ?>
	<input type="hidden" name="form[tour]" value="<?php if(isset($_GET['tour'])) echo $_GET['tour']; else echo $_POST['form']['tour']; ?>" />
<?php }?>
<?php if(isset($_GET['place']) || isset($_POST['form']['place'])) { ?>
	<input type="hidden" name="form[place]" value="<?php if(isset($_GET['place'])) echo $_GET['place']; else echo $_POST['form']['place']; ?>" />
<?php }?>
<?php if(isset($_GET['faID']) || isset($_POST['form']['faID'])) { ?>
	<input type="hidden" name="form[faID]" value="<?php if(isset($_GET['faID'])) echo $_GET['faID']; else echo $_POST['form']['faID']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Gallery
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
			if(isset($GalleryError)) 	{ $errorArray[]	=	"Gallery Name cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
    <?php if(!isset($_GET['edit'])) { ?>
	<div>
        <label for="files">Select Image(.jpg, .jpeg) [You can select multiple files]: </label>
        <input id="gallery-photo-add" type="file" name="form[image][]" accept=".jpg, .jpeg"  multiple/>
        <output id="result" />
    </div>
    <?php } else { 
                if(isset($_GET['place'])) {
                    $original_dir	=	'https://www.andersonvacations.ca/images/gallery/places/'. $_GET['place'].'/';
                }
                if(isset($_GET['tour'])) {
                    $original_dir	=	'https://www.andersonvacations.ca/images/gallery/tours/'. $_GET['tour'].'/';
                }
				if(isset($_GET['faID'])) {
                    $original_dir	=	'https://www.andersonvacations.ca/images/gallery/featured-activities/'. $_GET['faID'].'/';
                }
	?>	
    	<div>
        	<label>Image</label>
            <img src="<?php echo $original_dir."large/".$dataValues['Link']; ?>" width="450" />
            <input type="hidden" name="form[Link]" value="<?php if(isset($dataValues['Link'])) echo $dataValues['Link']; ?>" />
        </div>
    <?php } ?>
    <div>
        <label for="form[ImageOrder]" <?php if(isset($ImageOrderError)) echo 'class="txtRed osbold"'; ?>>Order</label>
        <input id="form[ImageOrder]" name="form[ImageOrder]" type="text" placeholder="Image Order" <?php if(isset($dataValues['ImageOrder'])) echo 'value="'.$dataValues['ImageOrder'].'"';?> />
    </div>
    <div>
        <label for="form[Caption]" <?php if(isset($CaptionError)) echo 'class="txtRed osbold"'; ?>>Caption</label>
        <input id="form[Caption]" name="form[Caption]" type="text" placeholder="Caption" <?php if(isset($dataValues['Caption'])) echo 'value="'.$dataValues['Caption'].'"';?> />
    </div>
    <div>
    	<label for="form[ImageCredit]" <?php if(isset($ImageCreditError)) echo 'class="txtRed osbold"'; ?>>Image Credit</label>
        <input id="form[ImageCredit]" name="form[ImageCredit]" type="text" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit'])) echo 'value="'.$dataValues['ImageCredit'].'"';?> />
    </div>
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
	<div>
    	<div class="galleryPreview"></div>
    </div>
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> GALLERY" />
    </div>
</div>
</form>

<script>
$(function() {
    // Multiple images preview in browser
    var imagesPreview = function(input, placeToInsertImagePreview) {

        if (input.files) {
            var filesAmount = input.files.length;

            for (i = 0; i < filesAmount; i++) {
                var reader = new FileReader();

                reader.onload = function(event) {
                    $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
                }

                reader.readAsDataURL(input.files[i]);
            }
        }

    };

    $('#gallery-photo-add').on('change', function() {
		$('div.galleryPreview').html("");
        imagesPreview(this, 'div.galleryPreview');
    });
});
</script>

<?php } ?>




<?php if($delete) { ?>
    <a href="gallery<?php echo '&'.$currentLoc.'='.$currentSelection?>" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="gallery<?php echo '&'.$currentLoc.'='.$currentSelection?>">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        <input type="hidden" name="tour" value="<?=$_GET['tour']?>">
        <input type="hidden" name="place" value="<?=$_GET['place']?>">
        <input type="hidden" name="faID" value="<?=$_GET['faID']?>">
        Are you sure you want to delete Image ' <span class="txtRed"><?=$dataValues['Link'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE IMAGE" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddAgent')) {?><a href="gallery&add<?php echo '&'.$currentLoc.'='.$currentSelection?>" class="button">Add Gallery Image</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Image: ' <?=$_GET['dconfirm']?>.jpg '
    </div>
    <p>&nbsp;</p>
<?php }

if(isset($_GET['place'])) {
			$original_dir	=	'https://www.andersonvacations.ca/images/gallery/places/'. $_GET['place'].'/';
		}
		if(isset($_GET['tour'])) {
			$original_dir	=	'https://www.andersonvacations.ca/images/gallery/tours/'. $_GET['tour'].'/';
		}
		if(isset($_GET['faID'])) {
			$original_dir	=	'https://www.andersonvacations.ca/images/gallery/featured-activities/'. $_GET['faID'].'/';
		}

 ?>
<div class="floatleft">
	<form method="get" action="gallery<?php echo '&'.$currentLoc.'='.$currentSelection?>">
        <select name="searchType">
            <option value="Caption">Caption</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="gallery<?php echo '&'.$currentLoc.'='.$currentSelection?>">
    	Image Per Page:
        <select name="perPage" onchange="this.form.submit()">
            <option value="15" <?php if((isset($_GET['perPage']) && $_GET['perPage']=="15")) echo 'selected'; ?>>15</option>
            <option value="30" <?php if((isset($_GET['perPage']) && $_GET['perPage']=="30") || !isset($_GET['perPage'])) echo 'selected'; ?>>30</option>
            <option value="50" <?php if((isset($_GET['perPage']) && $_GET['perPage']=="50")) echo 'selected'; ?>>50</option>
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

    	<div class="cell">Image Order</div>
        <div class="cell">Image Url</div>
        <div class="cell">Caption</div>
        <div class="cell">Place</div>
        
        <div class="cell">Tour Code</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateAgent')) {?><div class="cell small"><a href="gallery&edit=<?=$ukey?><?php echo '&'.$currentLoc.'='.$currentSelection?>" title="Edit <?php echo $uvalue['VideoName']; ?>">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['ImageOrder']; ?></div>
        <div class="cell"><a href="<?php echo $original_dir."large/".$uvalue['Link']; ?>" target="_blank"><img src="<?php echo $original_dir."thumbnail/".$uvalue['Link']; ?>" width="120" /></a></div>
        <div class="cell"><?php echo $uvalue['Caption']; ?></div> 
        <div class="cell"><?php echo $uvalue['PlaceName']; ?></div> 
        
        <div class="cell"><?php echo $uvalue['TourID']; ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"><a href="gallery&delete=<?=$ukey?><?php echo '&'.$currentLoc.'='.$currentSelection?>" title="Delete <?php echo $uvalue['VideoName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="gallery<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?><?php echo '&'.$currentLoc.'='.$currentSelection?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  