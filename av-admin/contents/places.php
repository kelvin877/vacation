<h1>
<?php
    if($add) echo 'ADD ';
    if($edit) echo 'EDIT ';
    if($delete) echo 'DELETE ';
?>
PLACES</h1>

<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="places" class="button">&larr; &nbsp;BACK</a>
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
<form method="post" action="places" enctype="multipart/form-data" id="form">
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
    		Success Saving Place
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($PlaceNameError)) 				{ $errorArray[]	=	"Place Name cannot be left blank"; }
			if(isset($PlaceDescriptionError)) 		{ $errorArray[]	=	"Place Description cannot be left blank"; }
			if(isset($PlaceMetaDescriptionError))	{ $errorArray[]	=	"Place Meta Description cannot be left blank"; }
			if(isset($DestinationIDError))			{ $errorArray[]	=	"Select a Destination"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
    <span class="txtRed">* Required</span>
    <?php if (!$editable) echo '<br><span class="txtNavyBlue">** Language Independent (not editable)</span><br>'; ?>
    <div class="ossbold center mediumlargetext">Select which Destination and Province the Place belongs to<br /><span class="smalltext">* To Add more Destinations and Province: on the Top Menu, under Tour Details, click 'View Destinations' or 'View Province'</span></div>
    <div class="center">
    <div>
        <label for="regionSelect">Region <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="regionSelect" <?php if (!$editable) echo "disabled"; ?>>
            <option>-</option>
            <?php foreach($regions as $rkey=>$rvalue){ ?>
            <option value="<?=$rkey?>" <?php if($rvalue['RegionName'] == $region) echo "selected"; ?>><?=$rvalue['RegionName']?></option>
            <?php } ?>
        </select>
    </div>
    <!-- Destinations -->
    <br />
    <div class="ossbold center mediumlargetext">Select the Destination(s) <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">To Add more Destinations: on the Top Menu, under Tour Details, click 'View Destinations'</span></div>
    <div class="regionsShowcase">
		<?php foreach($destinations as $kkey=>$kvalue) { ?>
        <div class="block">
            <input type="checkbox"  name="form[destinations][]"  value="<?=$kkey?>" <?php if(in_array($kkey,$dataValues['DestinationIDs']) || in_array($kkey, $originalData['DestinationIDs'])) echo "checked"; ?> id="<?=$kkey?>Destination" <?php if (!$editable) echo "disabled"; ?>>
            <label for="<?=$kkey?>Destination"><?=$kvalue['DestinationName']?></label>
            <?php if (!$editable) {
                if (in_array($kkey, $dataValues['DestinationIDs']) || in_array($kkey, $originalData['DestinationIDs'])) {
                ?>
            <input type="hidden" name="form[destinations][]" value="<?=$kkey?>">
                <?php
                }
            }
            ?>
        </div>
        <?php } ?>
    </div>
    <!-- Province -->
    <div>
        <label for="provinceSelect">Province <span class="txtRed">*</span> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="provinceSelect" name="form[ProvinceID]" <?php if (!$editable) echo "disabled"; ?>>
            <?php if(isset($dataValues['ProvinceID'])){
                foreach($province as $pkey=>$pvalue){
                    ?>
                    <option value="<?=$pkey?>" <?php if($pkey==$dataValues['ProvinceID'] || $pkey == $originalData['ProvinceID']) echo "selected"; ?>><?=$pvalue['ProvinceName']?></option>
                    <?php
                }
            }else{
                ?>
                <option>SELECT A REGION FIRST</option>
                <?php
            }?>
        </select>
        <?php 
        if (!$editable) {
        ?>
        <input type="hidden" name="form[ProvinceID]" value="<?=!empty($dataValues['ProvinceID']) ? $dataValues['ProvinceID'] : $originalData['ProvinceID']?>">
        <?php
        }
        ?>
    </div>
    <div>
        <label for="placeSelect">Parent Place <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="placeSelect" name="form[ParentPlaceID]" <?php if (!$editable) echo "disabled"; ?>>
            <?php if(isset($dataValues['ParentPlaceID'])){
                foreach($place as $pkey=>$pvalue){
                    ?>
                    <option value="<?=$pkey?>" <?php if($pkey==$dataValues['ParentPlaceID'] || $pkey == $originalData['ParentPlaceID']) echo "selected"; ?>><?=$pvalue['PlaceName']?></option>
                    <?php
                }
            }else{
                ?>
                <option>SELECT A DESTINATION FIRST</option>
                <?php
            }?>
        </select>
        <?php 
        if (!$editable) {
        ?>
        <input type="hidden" name="form[ParentPlaceID]" value="<?=!empty($dataValues['ParentPlaceID']) ? $dataValues['ParentPlaceID'] : $originalData['ParentPlaceID']?>">
        <?php
        }
        ?>
    </div>
    
    </div>
    <p>&nbsp;</p>
	<div>
    	<label for="form[PlaceName]" <?php if(isset($PlaceNameError)) echo 'class="txtRed osbold"'; ?>>Place Name <span class="txtRed">*</span></label>
        <input id="form[PlaceName]" name="form[PlaceName]" type="text" placeholder="Place Name" <?php if(isset($dataValues['PlaceName'])) echo 'value="'.$dataValues['PlaceName'].'"';?> />
    </div>
    <div>
    	<label for="form[PlaceDescription]" <?php if(isset($PlaceDescriptionError)) echo 'class="txtRed osbold"'; ?>>Place Short Content <span class="txtRed">*</span></label>
        <textarea id="form[PlaceDescription]" class="descriptionMCE" name="form[PlaceDescription]" placeholder="Place Description" /><?php if(isset($dataValues['PlaceDescription'])) echo $dataValues['PlaceDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[PlaceMetaDescription]" <?php if(isset($PlaceMetaDescriptionError)) echo 'class="txtRed osbold"'; ?>>Place Meta Description <br /><span class="smalltext">(SEO - 150 Max Char)</span></label>
        <textarea id="form[PlaceMetaDescription]" name="form[PlaceMetaDescription]" placeholder="Place Meta Description" maxlength="150" /><?php if(isset($dataValues['PlaceMetaDescription'])) echo $dataValues['PlaceMetaDescription'];?></textarea>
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
    
    <div>
    	<label for="form[Hidden]">Hidden on Website? (Landing Page)<span class="txtRed">*</span> <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
        <select id="form[Hidden]" name="form[Hidden]" <?php if (!$editable) echo "disabled"; ?>>
        	<option value="N" <?php if((isset($dataValues['Hidden']) && $dataValues['Hidden']=="N") || (isset($originalData['Hidden']) && $originalData['Hidden'] == 'N')) echo 'selected';?>>No</option>
            <option value="Y" <?php if((isset($dataValues['Hidden']) && $dataValues['Hidden']=="Y") || (isset($originalData['Hidden']) && $originalData['Hidden'] == 'Y')) echo 'selected';?>>Yes</option>
        </select>
        <?php
        if (!$editable) {
        ?>
        <input type="hidden" name="form[Hidden]" value="<?=!empty($dataValues['Hidden']) ? $dataValues['Hidden'] : $originalData['Hidden']?>">
        <?php
        }
        ?>
    </div>
    
    <?php if(is_allowed('UpdateGallery')) {?>
        <div class="ossbold mediumlargetext">Place Image <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
        <span class="smalltext">(please upload an image at least 1920px width (ex 1920x600) with a ratio of 16:5)</span><br /><br />
        <input type="file" name="mainImage" accept=".png, .jpg, .jpeg" id="imgInpmain" <?php if (!$editable) echo "disabled"; ?>>
        <?php if(file_exists($scan_dir.$_GET['edit'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
        <?php } 
        else if(file_exists($scan_dir.$_POST['originalID'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_POST['originalID'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
        <?php } ?>
        <div>
            <span class="smalltext">You must re-upload picture for new Image Credit to activate</span><br />
            <input type="text" name="form[ImageCredit]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit'])) echo 'value="'.$dataValues['ImageCredit'].'"'; if (isset($originalData['ImageCredit'])) echo 'value="' . $originalData['ImageCredit'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[ImageCredit]" value="<?=!empty($dataValues['ImageCredit']) ? $dataValues['ImageCredit'] : $originalData['ImageCredit']?>">
            <?php
            }   
            ?>
        </div>
    <br />
    <?php } ?>
    <br />
	<?php if(is_allowed('UpdateGallery')) {?>
    <div class="tourImageUpload">
        <div class="ossbold mediumlargetext">Place Thumbnail <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div> 
        <span class="smalltext">(please upload an image at least 360px (360x300) width)</span><br /><br />
        <input type="file" name="Thumbnail" accept=".png, .jpg, .jpeg" id="imgInpThumbnail" <?php if (!$editable) echo "disabled"; ?>>
        <?php if(file_exists($scan_dir_thumb.$_GET['edit'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir_thumb.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail"  />
        <?php }
        else if(file_exists($scan_dir_thumb.$_POST['originalID'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir_thumb.$_POST['originalID'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail"  />
        <?php } ?>
        <div>
            <span class="smalltext">You must re-upload picture for new Image Credit to activate</span><br />
            <input type="text" name="form[ImageCredit2]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit2'])) echo 'value="'.$dataValues['ImageCredit2'].'"'; if(isset($originalData['ImageCredit2'])) echo 'value="' . $originalData['ImageCredit2'] . '"';?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[ImageCredit2]" value="<?=!empty($dataValues['ImageCredit2']) ? $dataValues['ImageCredit2'] : $originalData['ImageCredit2']?>">
            <?php
            } 
            ?>
        </div>
    </div>
    <br />
    <!-- Google maps -->
    <div class="googleMapUpload">
        <div class="ossbold mediumlargetext">Map Image <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
        <span class="smalltext">(please upload an image of at least 640px width with a ratio of 5:4 [640x512])</span><br /><br />
        <input type="file" name="MapImage"  accept=".png, .jpg, .jpeg" id="imgInpMap" <?php if (!$editable) echo "disabled"; ?>><br /><br />
        <img src="<?php echo (file_exists($scan_dir_map.$_GET['edit'].'.jpg'))? $target_dir_map.$_GET['edit'].".jpg?v=".rand(0, 1000)."" : $target_dir_map . $_POST['originalID'] . ".jpg?v=" . rand(0, 1000) . "";?>" width="200" id="tourMap" class="<?php echo (file_exists($scan_dir_map.$_GET['edit'].'.jpg'))? "" : "hidden"?>"/>
        <br /><br /><br />
        <div>
            <label>Or a Google Map Url</label><br />
            <span class="smalltext">Google map takes over map image</span><br /><br />
            <input type="text" name="form[PlaceGoogleMap]" id="form[PlaceGoogleMap]" placeholder="Google Map URL" <?php echo (isset($dataValues['PlaceGoogleMap']))? "value='". $dataValues['PlaceGoogleMap'] ."'" : "value='" . $originalData['PlaceGoogleMap'] . "'"; ?> <?php if (!$editable) echo "disabled"; ?>>
            <?php
            if (!$editable) {
            ?>
            <input type="hidden" name="form[PlaceGoogleMap]" value="<?=!empty($dataValues['PlaceGoogleMap']) ? $dataValues['PlaceGoogleMap'] : $originalData['PlaceGoogleMap']; ?>">
            <?php
            }
            ?>
        </div>
    </div>
    <?php } ?>
    <br />
</div>
<!-- Additional Info -->
<p>&nbsp;</p><br />
<ul id="tabs-titles">
    <li class="current additional-info">Additional <br />Info</li>
    <li class="video">Video <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></li>
</ul>
<ul id="tabs-contents" class="tourDets">
    <!-- Additional Info -->
    <li>
        <div class="content">
        	<div class="table">
            	<div class="row">
                	<div class="cell">
                        <div class="appendAdditionalInfobutton inline">
                            <input type="button" value="&#43; Add Additional Info" class="increment appendingAdditionalInfo">
                        </div>
                    </div>
                </div>
			</div>
        </div>
    </li>
    <!-- Video -->
    <li>
        <div class="content">
        	<div class="table">
            	<div class="row">
                	<div class="cell"><div class="appendvideobutton inline" <?php if (!$editable) echo 'style="display: none;"'; ?>><input type="button" value="&#43; Add More Videos" class="increment appendingvideo"></div></div>
                </div>
			</div>
        </div>
    </li>
</ul>
<div class="clearfloat"></div><p>&nbsp;</p><br />
<input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> PLACE" />
</form>
<script type="text/javascript">
    //Destination
	var json = {
		"Destination": {
		<?php
		$fcount=count($DR); $fcounter=1;
		 foreach($DR as $dkey=>$dvalue) { ?>"<?=$dkey?>": [<?php $count=count($dvalue['Destinations']); $counter=1; foreach($dvalue['Destinations'] as $dekey=>$devalue) { echo "{'id'".":"."'$dekey', 'name'".":"."'$devalue'}"; if($counter<$count) echo ","; $counter++; }?>]<?php if($fcounter<$fcount) echo ","; $fcounter++; ?><?php } ?>
		},
        "Province": {
        <?php
		$fcount=count($PR); $fcounter=1;
		 foreach($PR as $dkey=>$dvalue) { ?>"<?=$dkey?>": [<?php $count=count($dvalue['Province']); $counter=1; foreach($dvalue['Province'] as $dekey=>$devalue) { echo "{'id'".":"."'$dekey', 'name'".":"."'$devalue'}"; if($counter<$count) echo ","; $counter++; }?>]<?php if($fcounter<$fcount) echo ","; $fcounter++; ?><?php } ?>
		},
		"Place": {
        <?php
		$fcount=count($PLR); $fcounter=1;
		 foreach($PLR as $dkey=>$dvalue) { ?>"<?=$dkey?>": [<?php $count=count($dvalue['Places']); $counter=1; foreach($dvalue['Places'] as $dekey=>$devalue) { echo "{'id'".":"."'$dekey', 'name'".":"."'".str_replace("'",'',$devalue)."'}"; if($counter<$count) echo ","; $counter++; }?>]<?php if($fcounter<$fcount) echo ","; $fcounter++; ?><?php } ?>
		},
	}
	
	
	
	
	$('#regionSelect').change(function () {
        s = $('#regionSelect').val();
        populateDestination(s,'#destinationSelect');
        populateProvince(s,'#provinceSelect');
		s = $('#destinationSelect').val();
		populatePlace(s,'#placeSelect');
	});
	
	$('#provinceSelect').change(function () {
        s = $('#provinceSelect').val();
        populatePlace(s,'#placeSelect');
	});
	
	function populateDestination(s,e) {
		$(e).children().remove();
	  $.each(json.Destination, function (key, value) {
		  if(key == s){
			  $(e+' option:gt(0)').remove();
			  $.each(json.Destination[s], function (key, value) {
				  $('<option/>', { value : value.id }).text(value.name).appendTo(e);
			  });
		  }		
	  });
	  return false;
	}
    function populateProvince(s,e) {
		$(e).children().remove();
        $.each(json.Province, function (key, value) {
            if(key == s){
                $(e+' option:gt(0)').remove();
                $('<option/>', { value : '-', selected: 'selected', disabled: 'disabled' }).text('-').appendTo(e);
                $.each(json.Province[s], function (key, value) {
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
                $('<option/>', { value : '-', selected: 'selected'}).text('-').appendTo(e);
                $.each(json.Place[s], function (key, value) {
                    $('<option/>', { value : value.id }).text(value.name).appendTo(e);
                });
            }		
        });
        return false;
	}

    $( window ).load(function(){
        //when select is first loaded
        if($('#regionSelect').val() !== "-"){
            s = $('#regionSelect').val();

            // get destination and province options
            var destination = $('#destinationSelect').children('option:selected').val();
            var province = $('#provinceSelect').children('option:selected').val();
			var place = $('#placeSelect').children('option:selected').val();

            populateDestination(s,'#destinationSelect'); //get list
            populateProvince(s,'#provinceSelect');

            // set selected tour destination & province
            if(destination !== "SELECT A REGION FIRST") $('#destinationSelect').val(destination);
            if(province !== "SELECT A REGION FIRST")  $('#provinceSelect').val(province);
			
			s = $('#provinceSelect').val();
        	populatePlace(s,'#placeSelect');
			
			if(place !== "SELECT A DESTINATION FIRST") $('#placeSelect').val(place);
			
			
			
        }
    });
	
	

    //Additional Info
    $('.appendingAdditionalInfo').click(function(){
        createAdditionalInfo("", "");
    });

    $(".appendingvideo").click(function(){
        createVideos("");    
    });

    var x = 1;
    var i = 1;
    function createAdditionalInfo(sub, text = ""){
        let subject = '<label>Subject: </label><br /><input type="text" name="form[additionalInfo][subject][]" placeholder="Subject" value="' + sub + '" />';
        let content = '<br /><label>Description: </label><textarea class="descriptionMCE" name="form[additionalInfo][description][]">' + text + '</textarea>';
        $('.appendAdditionalInfobutton').before('<div class="additionalInfo block" id="additionalInfo'+x+'">'+subject+content+'<a class="removebutton" onclick="removeline(\'additionalInfo\','+x+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a></div>');
        x++;

        //Change the textarea form - tinymce
        tinymce.remove('textarea');
        tinymce.init({
                selector:'.descriptionMCE',
                height: 250,
                width: '60%',
                menubar: false,
                plugins: [
                    'advlist autolink lists link image charmap print preview anchor textcolor',
                    'searchreplace visualblocks code fullscreen',
                    'insertdatetime media table paste code help wordcount'
                ],
                toolbar: 'formatselect | bold italic underline strikethrough | bullist numlist | link',
        });
    }

    function createVideos(text){
        $('.appendvideobutton').before('<div class="video block" id="videoappend'+i+'"><label></label><input type="text" name="form[Videos][]" placeholder="Video Link" value="'+text+'" <?php if (!$editable) echo "disabled"; ?> /><?php if ($editable) { ?><a class="removebutton" onclick="removeline(\'videoappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a><?php } ?><?php if (!$editable) { ?><input type="hidden" name="form[Videos][]" value="' + text + '"><?php } ?></div>');
        i++;
    }

    <?php foreach($additionalInfos as $avalue){
        $contentText = html_entity_decode($avalue['AdditionalInfoContent']);
        ?>
        createAdditionalInfo('<?=$avalue['AdditionInfoTitle']?>','<?=preg_replace("/[\r\n]*/","",addslashes($contentText))?>');
    <?php }?>

    <?php foreach($videos as $video){?>
        createVideos('<?php echo addslashes($video); ?>');
    <?php }?>

</script>	


<?php } ?>

<?php if($delete) { ?>
    <a href="places" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="places">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Place ' <span class="txtRed"><?=$dataValues['PlaceName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE PLACE" />
    </form>
<?php } ?>


<?php if($view) { ?>
<?php if(is_allowed('AddPlace')) {?><a href="places?add" class="button">Add Place</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Place: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="places">
        <select name="searchType">
            <option value="PlaceName">Place Name</option>
            <option value="PlaceDescription">Place Description</option>
            <option value="DestinationName">Destination</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="places">
    	Places Per Page:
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
    	<?php if(is_allowed('UpdatePlace')) {?><div class="cell small"></div><?php } ?>
        <div class="cell">Place Friendly Url</div>
    	<div class="cell">Place Name</div>
        <div class="cell">Place Description</div>
        <div class="cell">Destination</div>
        <div class="cell">Province</div>
        <div class="cell"></div>
        <div class="cell"></div>
        <div class="cell small">Active?</div>
        <div class="cell small">Landing Page Shown?</div>
        <?php if(is_allowed('DeletePlace')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdatePlace')) {?><div class="cell small"><a href="places?edit=<?=$ukey?>" title="Edit <?php echo $uvalue['PlaceName']; ?>">EDIT</a></div><?php } ?>
        <div class="cell">
            <?php 
            if($uvalue['Archive'] !=='Y'){
                ?>
                <a href="/place/<?=$uvalue['PlaceFriendlyUrl']?>" title="<?=$uvalue['PlaceName']?>" target="_blank">
                <?php
            }
            echo $uvalue['PlaceFriendlyUrl']; 
            if($uvalue['Archive'] !=='Y'){
                ?>
                </a>
                <?php
            }
            ?>
        </div>
    	<div class="cell"><?php echo $uvalue['PlaceName']; ?></div>
        <div class="cell halfwidth"><?php echo limit_words($uvalue['PlaceDescription'],30); ?></div>
        <div class="cell"><?php echo $uvalue['DestinationName']; ?></div>
        <div class="cell"><?php echo $uvalue['ProvinceName']; ?></div>
        <div class="cell small"><a href="popular-trip&place=<?=$uvalue['PlaceFriendlyUrl']?>">Edit Popular Tour</a></div>
        <div class="cell small"><a href="gallery&place=<?=$ukey?>">Edit Gallery</a></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <div class="<?php if($uvalue['Hidden']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeletePlace')) {?><div class="cell small"><a href="places?delete=<?=$ukey?>" title="Delete <?php echo $uvalue['PlaceName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="places<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  