<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
HOTELS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="hotels" class="button">&larr; &nbsp;BACK</a>
<?php
if ($edit) {
?>
<div class="floatright">
    <label>Language:</label>
    <select id="language">
        <option value="EN" selected>English</option>
        <option value="FR" <?php if (!empty($_GET['language']) && $_GET['language'] == 'FR') echo "selected"; ?>>French</option>
    </select>
</div>
<?php
}
?>
<p>&nbsp;</p>
<form method="post" action="hotels" enctype="multipart/form-data">
<?php 
if((isset($_GET['edit']) || isset($_POST['form']['id'])) && $dataValues !== false) { 
?>
<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php 
}
if (!empty($_GET['language']) || !empty($_POST['language'])) {
?>
<input type="hidden" name="language" value="<?=!empty($_GET['language']) ? $_GET['language'] : $_POST['language']?>">
<input type="hidden" name="originalID" value="<?=!empty($_GET['edit']) ? $_GET['edit'] : $_POST['originalID']?>">
<?php
}
?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Hotel
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($HotelNameError)) 	        { $errorArray[]	=	"Hotel Name cannot be left blank"; }
			if(isset($HotelDescriptionError)) 	{ $errorArray[]	=	"Hotel Description cannot be left blank"; }
			if(isset($HotelLinkError))	        { $errorArray[]	=	"Hotel Link cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
    <span class="txtRed">* Required</span>
    <?php if (!$editable) echo '<br><span class="txtNavyBlue">** Language Independent (not editable)</span><br>'; ?>
    <div class="ossbold center mediumlargetext">Select which Place the Hotel belongs to <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">To Add more Places: on the Top Menu, under Tour Details, click 'View Place'. All Places must be connected to a Destination first for this to work</span></div>
    <div class="center">
	<select id="regionSelect" <?php if (!$editable) echo "style='display: none;'"; ?>>
    	<option>SELECT A REGION FIRST</option>
    	<?php foreach($regions as $rkey=>$rvalue){ ?>
    	<option value="<?=$rkey?>"><?=$rvalue['RegionName']?></option>
    	<?php } ?>
    </select>
    <select id="destinationSelect" <?php if (!$editable) echo "style='display: none;'"; ?>> 
		<option>&#8592;</option>
    </select>
    <select id="placeSelect" name="form[PlaceID]" <?php if (!$editable) echo "disabled"; ?>> 
    	<?php if(isset($dataValues['PlaceID']) || isset($originalData['PlaceID'])) {?>
        <?php foreach($places as $dkey=>$dvalue){ ?>
    	<option value="<?=$dkey?>" <?php if($dkey==$dataValues['PlaceID'] || $dkey == $originalData['PlaceID']) echo "selected"; ?>><?=$dvalue['PlaceName']?></option>
    	<?php } ?>
        <?php } else { ?>
		<option>&#8592;</option>
        <?php } ?>
    </select><span class="txtRed">*</span>
    <?php 
    if (!$editable) {
    ?>
    <input type="hidden" name="form[PlaceID]" value="<?=!empty($dataValues['PlaceID']) ? $dataValues['PlaceID'] : $originalData['PlaceID']?>">
    <?php
    }
    ?>
    </div>
        <br />
	<div>
    	<label for="form[HotelName]" <?php if(isset($HotelNameError)) echo 'class="txtRed osbold"'; ?>>Hotel Name <span class="txtRed">*</span></label>
        <input id="form[HotelName]" name="form[HotelName]" type="text" placeholder="Hotel Name" <?php if(isset($dataValues['HotelName'])) echo 'value="'.$dataValues['HotelName'].'"';?> />
    </div>
    <div>
    	<label for="form[HotelDescription]" <?php if(isset($HotelDescriptionError)) echo 'class="txtRed osbold"'; ?>>Hotel Content <span class="txtRed">*</span></label>
        <textarea id="form[HotelDescription]" class="descriptionMCE" name="form[HotelDescription]" placeholder="Hotel Description" /><?php if(isset($dataValues['HotelDescription'])) echo $dataValues['HotelDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[HotelMetaDescription]" <?php if(isset($HotelMetaDescriptionError)) echo 'class="txtRed osbold"'; ?>>Hotel Meta Description <br /><span class="smalltext">(SEO - 150 Max Char)</span></label>
        <textarea id="form[HotelMetaDescription]" name="form[HotelMetaDescription]" placeholder="Hotel Meta Description" maxlength="150" /><?php if(isset($dataValues['HotelMetaDescription'])) echo $dataValues['HotelMetaDescription'];?></textarea>
    </div>
    <div>
        <label for="form[HotelLink]" <?php if(isset($HotelLinkError)) echo 'class="txtRed osbold"'; ?>>Hotel Website <span class="txtRed">*</span> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <input id="form[HotelLink]" name="form[HotelLink]" type="text" placeholder="Hotel Website" <?php if(isset($dataValues['HotelLink'])) echo 'value="'.$dataValues['HotelLink'].'"'; if (isset($originalData['HotelLink'])) echo 'value="' . $originalData['HotelLink'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[HotelLink]" value="<?=!empty($dataValues['HotelLink']) ? $dataValues['HotelLink'] : $originalData['HotelLink']?>">
        <?php
        }
        ?>
    </div>
    
    <div>
    	<label for="form[HotelRating]">Hotel Rating <span class="txtRed">*</span> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="form[HotelRating]" name="form[HotelRating]" <?php if (!$editable) echo "disabled"; ?>>
        	<?php for($irating=1; $irating<=5; $irating++) {?>
        	<option value="<?=$irating?>" <?php if((isset($dataValues['HotelRating']) && $dataValues['HotelRating']==$irating) || (isset($originalData['HotelRating']) && $originalData['HotelRating'] == $irating)) echo 'selected';?>><?=$irating?></option>
           	<?php } ?>
        </select>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[HotelRating]" value="<?=!empty($dataValues['HotelRating']) ? $dataValues['HotelRating'] : $originalData['HotelRating']?>">
        <?php
        }
        ?>
    </div>
    
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="form[Archive]" name="form[Archive]" <?php if (!$editable) echo "disabled"; ?>>
        	<option value="N" <?php if((isset($dataValues['Archive']) && $dataValues['Archive']=="N") || (isset($originalData['Archive']) && $originalData['Archive'] == 'N')) echo 'selected';?>>Yes</option>
            <option value="Y" <?php if((isset($dataValues['Archive']) && $dataValues['Archive']=="Y") || (isset($originalData['Archive']) && $originalData['Archive'] == 'Y')) echo 'selected';?>>No</option>
        </select>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[Archive]" value="<?=!empty($dataValues['Archive']) ? $dataValues['Archive'] : $originalData['Archive']?>">
        <?php
        }
        ?>
    </div>
    
    <?php if(is_allowed('UpdateGallery')) {?>
        <div class="ossbold mediumlargetext">Hotel Image <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
        <span class="smalltext">(please upload an image at least 1920px width (ex 1920x600) with a ratio of 16:5). Recommended for hotel to be center of image.</span><br /><br />
        <input type="file" name="mainImage" accept=".png, .jpg, .jpeg" id="imgInpmain" <?php if (!$editable) echo "disabled"; ?>>
        <?php if(file_exists($scan_dir.$_POST['originalID'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_POST['originalID'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
        <?php } 
        else if(file_exists($scan_dir.$_GET['edit'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
        <?php } ?>
    <?php } ?>
    
    <div>
        <span>In order for this hotel to be active, Please add to your tour itineraries</span><br /><br />
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> HOTEL" />
    </div>
</div>
</form>

<script type="text/javascript">
	var json = {
		"Destination": {<?php
		$fcount=count($DR); $fcounter=1;
		 foreach($DR as $dkey=>$dvalue) { ?>"<?=$dkey?>": [<?php $count=count($dvalue['Destinations']); $counter=1; foreach($dvalue['Destinations'] as $dekey=>$devalue) { echo "{'id'".":"."'$dekey', 'name'".":"."'$devalue'}"; if($counter<$count) echo ","; $counter++; }?>]<?php if($fcounter<$fcount) echo ","; $fcounter++; ?><?php } ?>}
		,
		"Place": {<?php
		$fcount=count($PD); $fcounter=1;
		 foreach($PD as $dkey=>$dvalue) { ?>"<?=$dkey?>": [<?php $count=count($dvalue['Places']); $counter=1; foreach($dvalue['Places'] as $dekey=>$devalue) { echo "{'id'".":"."'$dekey', 'name'".":"."'".str_replace("'"," ",$devalue)."'}"; if($counter<$count) echo ","; $counter++; }?>]<?php if($fcounter<$fcount) echo ","; $fcounter++; ?><?php } ?>}
	};
	
	function populateDestination(s,e) {
		$(e).children().remove();
	  $.each(json.Destination, function (key, value) {
		  if(key == s){
			  $(e+' option:gt(0)').remove();
			  $('<option/>', { value : '' }).text("Choose a Destination").appendTo(e);
			  $.each(json.Destination[s], function (key, value) {
				  $('<option/>', { value : value.id }).text(value.name).appendTo(e);
			  });
		  }		
	  });
	  return false;
	}
	function populatePlace(s,e) {
		$(e).children().remove();
	  $.each(json.Place, function (key, value) {
		  if(key == s){
			  $(e+' option:gt(0)').remove();
			  $.each(json.Place[s], function (key, value) {
				  $('<option/>', { value : value.id }).text(value.name).appendTo(e);
			  });
		  }		
	  });
	  return false;
	}
	$('#regionSelect').change(function () {
		 s = $('#regionSelect').val();
		 populateDestination(s,'#destinationSelect');
	});
	$('#destinationSelect').change(function () {
		 s = $('#destinationSelect').val();
		 populatePlace(s,'#placeSelect');
	});
	
</script>	



<?php } ?>




<?php if($delete) { ?>
    <a href="hotels" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="hotels">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete hotel ' <span class="txtRed"><?=$dataValues['HotelName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE HOTEL" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddHotel')) {?><a href="hotels?add" class="button">Add Hotel</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Hotel: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="hotels">
        <select name="searchType">
            <option value="HotelName">Hotel Name</option>
            <option value="HotelDescription">Hotel Description</option>
            <option value="HotelRating">Hotel Rating</option>
            <option value="Place">Place</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="hotels">
    	Hotels Per Page:
        <select name="perPage" onchange="this.form.submit()">
            <option value="20" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="15") echo 'selected'; ?>>20</option>
            <option value="40" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="30") echo 'selected'; ?>>40</option>
            <option value="60" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="50") echo 'selected'; ?>>60</option>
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
    	<?php if(is_allowed('UpdateHotel')) {?><div class="cell small"></div><?php } ?>
        <div class="cell">Hotel Friendly Url</div>
        <div class="cell">Hotel Image</div>
    	<div class="cell">Hotel Name</div>
        <div class="cell">Hotel Description</div>
        <div class="cell">Hotel Rating</div>
        <div class="cell">Place</div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteHotel')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateHotel')) {?><div class="cell small"><a href="hotels?edit=<?=$ukey?>" title="Edit <?php echo $uvalue['CurrencyName']; ?>">EDIT</a></div><?php } ?>
        <div class="cell"><?php if($uvalue['Archive']=='N') { ?><a href="<?=ORIGIN_WEBSITE_URL.'hotel/'.$uvalue['HotelFriendlyUrl']?>" target="_blank"><?=$uvalue['HotelFriendlyUrl']?></a><? } else { echo $uvalue['HotelFriendlyUrl']; }?></div>
        <div class="cell"><?php if(file_exists($scan_dir.$ukey.".jpg")) { ?> <img src="<?=$target_dir.$ukey.".jpg?v=".rand(0,1000).""?>" width="80"  /><? } ?></div>
    	<div class="cell"><?php echo $uvalue['HotelName']; ?></div>
        <div class="cell halfwidth"><?php echo limit_words(stripslashes($uvalue['HotelDescription']),30); ?></div>
        <div class="cell"><?php for($rating=1; $rating<=$uvalue['HotelRating']; $rating++) { echo '<img src="'.IMAGE_URL.'staraccommodation.png" alt="star" />'; } ?></div>
        <div class="cell"><?php if(isset($uvalue['PlaceName'])) echo stripslashes($uvalue['PlaceName']).', '.stripslashes($uvalue['DestinationName']); ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteHotel')) {?><div class="cell small"><a href="hotels?delete=<?=$ukey?>" title="Delete <?php echo $uvalue['CurrencyName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="hotels<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  