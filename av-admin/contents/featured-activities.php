<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
FEATURED ACTIVITIES</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="featured-activities" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="featured-activities" enctype="multipart/form-data">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Featured Activities
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($FaNameError)) 	{ $errorArray[]	=	"Featured Activities Name cannot be left blank"; }
			if(isset($FaDescriptionError)) 	{ $errorArray[]	=	"Featured Activities Description cannot be left blank"; }
			if(isset($FaLinkError))	{ $errorArray[]	=	"Featured Activities Link cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
    
    <div class="ossbold center mediumlargetext">Select which Place the Featured Activities belongs to<br /><span class="smalltext">* To Add more Places: on the Top Menu, under Tour Details, click 'View Place'. All Places must be connected to a Destination first for this to work</span></div>
    <div class="center">
	<select id="regionSelect">
    	<option>SELECT A REGION FIRST</option>
    	<?php foreach($regions as $rkey=>$rvalue){ ?>
    	<option value="<?=$rkey?>"><?=$rvalue['RegionName']?></option>
    	<?php } ?>
    </select>
    <select id="destinationSelect"> 
		<option>&#8592;</option>
    </select>
    <select id="placeSelect" name="form[PlaceID]"> 
    	<?php if(isset($dataValues['PlaceID'])) {?>
        <?php foreach($places as $dkey=>$dvalue){ ?>
    	<option value="<?=$dkey?>" <?php if($dkey==$dataValues['PlaceID']) echo "selected"; ?>><?=$dvalue['PlaceName']?></option>
    	<?php } ?>
        <?php } else { ?>
		<option>&#8592;</option>
        <?php } ?>
    </select>
     <span class="txtRed">*</span>
    </div>
        <br />
	<div>
    	<label for="form[FaName]" <?php if(isset($FaNameError)) echo 'class="txtRed osbold"'; ?>>Featured Activities Name <span class="txtRed">*</span></label>
        <input id="form[FaName]" name="form[FaName]" type="text" placeholder="Featured Activities Name" <?php if(isset($dataValues['FaName'])) echo 'value="'.$dataValues['FaName'].'"';?> />
    </div>
    <div>
    	<label for="form[FaDescription]" <?php if(isset($FaDescriptionError)) echo 'class="txtRed osbold"'; ?>>Featured Activities Content <span class="txtRed">*</span></label>
        <textarea id="form[FaDescription]" class="descriptionMCE" name="form[FaDescription]" placeholder="Featured Activities Description" /><?php if(isset($dataValues['FaDescription'])) echo $dataValues['FaDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[FaMetaDescription]" <?php if(isset($FaMetaDescriptionError)) echo 'class="txtRed osbold"'; ?>>Featured Activities Meta Description <br /><span class="smalltext">(SEO - 150 Max Char)</span></label>
        <textarea id="form[FaMetaDescription]" name="form[FaMetaDescription]" placeholder="Featured Activities Meta Description" maxlength="150" /><?php if(isset($dataValues['FaMetaDescription'])) echo $dataValues['FaMetaDescription'];?></textarea>
    </div>
    <div>
    	<label for="form[FaLink]" <?php if(isset($FaLinkError)) echo 'class="txtRed osbold"'; ?>>Featured Activities Website <span class="txtRed">*</span></label>
       <input id="form[FaLink]" name="form[FaLink]" type="text" placeholder="Featured Activities Website" <?php if(isset($dataValues['FaLink'])) echo 'value="'.$dataValues['FaLink'].'"';?> />
    </div>
    
    <div>
    	<label for="form[FaRating]">Featured Activities Rating <span class="txtRed">*</span></label>
        <select id="form[FaRating]" name="form[FaRating]">
        	<?php for($irating=1; $irating<=5; $irating++) {?>
        	<option value="<?=$irating?>" <?php if(isset($dataValues['FaRating']) && $dataValues['FaRating']==$irating) echo 'selected';?>><?=$irating?></option>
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
    
	<?php if(is_allowed('UpdateGallery')) {?>
		<br /><br />
        <div class="ossbold mediumlargetext">Featured Activities Image</div>
        <span class="smalltext">(please upload an image at least 1920px width (ex 1920x600) with a ratio of 16:5). Recommended for Featured Activities to be center of image.</span><br /><br />
        <input type="file" name="mainImage" accept=".png, .jpg, .jpeg" id="imgInpmain" />
        <?php if(file_exists($scan_dir.$_GET['edit'].".jpg")) {?><br /><br />
            <img src="<?=$target_dir.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
        <?php } ?>
    <?php } ?>
    
    <div>
	<br />
	<br />
	<div class="ossbold mediumlargetext">Tours connected to Featured Activities</div>
    <ul id="tabs-titles">
        <li class="current"> <!-- default (on page load), first one is currently displayed -->
            Tours Inc.
        </li>
    </ul>
    <ul id="tabs-contents" class="tourDets">
        <li>
            <div class="content">
                <div class="table">
                    <div class="row">
                        <div class="cell">
                            <div class="appendtoursbutton inline"><input type="button" value="&#43; Add More Tours" class="increment appendingtours"></div>
                        </div>
                    </div>
                </div>
            </div>
        </li>
    </ul>
     <br />
    </div>
    
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> FEATURED ACTIVITIES" />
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
		 foreach($PD as $dkey=>$dvalue) { ?>"<?=$dkey?>": [<?php $count=count($dvalue['Places']); $counter=1; foreach($dvalue['Places'] as $dekey=>$devalue) { echo "{'id'".":"."'$dekey', 'name'".":"."'".str_replace("'"," ",utf8_decode($devalue))."'}"; if($counter<$count) echo ","; $counter++; }?>]<?php if($fcounter<$fcount) echo ","; $fcounter++; ?><?php } ?>}
		,
		"Tour": {<?php
		$fcount=count($TR); $fcounter=1;
		 foreach($TR as $dkey=>$dvalue) { ?>"<?=$dkey?>": [<?php $count=count($dvalue['Tours']); $counter=1; foreach($dvalue['Tours'] as $dekey=>$devalue) { echo "{'id'".":"."'$dekey', 'name'".":"."'".str_replace("'"," ",utf8_decode($devalue))."'}"; if($counter<$count) echo ","; $counter++; }?>]<?php if($fcounter<$fcount) echo ","; $fcounter++; ?><?php } ?>}
		<? /*"Tour": {<?php
			$fcount=count($allTours); $fcounter=1;
			 ?>"1": [<?php $count=count($allTours); $counter=1; foreach($allTours as $dekey=>$devalue) { echo "{'id'".":"."'$dekey', 'name'".":"."'".str_replace("'"," ",$devalue['TourID'].' - '.html_entity_decode(utf8_decode($devalue['TourName'])))."'}"; if($counter<$count) echo ","; $counter++; }?>]}
		<? */ ?>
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
	function populateTour(s,e) {
		$(e).children().remove();
	  $.each(json.Tour, function (key, value) {
		  if(key == s){
			  $(e+' option:gt(0)').remove();
			  $.each(json.Tour[s], function (key, value) {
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
	$('#placeSelect').change(function () {
		 s = $('#placeSelect').val();
		 populateTour(s,'.tourSelect');
	});
	
	var i=1;
	$(".appendingtours").click(function(){
    	createtours("");
	});
	
	function createtours(text) {
		$(".appendtoursbutton").before('<div class="inclusions block" id="toursappend'+i+'"><select class="tourSelect" name="form[TourID][]"><option></option></select><a class="removebutton" onclick="removeline(\'toursappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a></div>');
		s = $('#placeSelect').val();
		populateTour(s,'#toursappend'+i+' .tourSelect');
		if(text!='') {
			$('#toursappend'+i+' .tourSelect').val(text);
		}
		i++;
	}
	
	<?php foreach($tfa as $data) {?>
		createtours('<?php echo addslashes($data['TourID']); ?>');
	<?php } ?>
	
</script>	



<?php } ?>




<?php if($delete) { ?>
    <a href="featured-activities" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="featured-activities">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Featured Activities ' <span class="txtRed"><?=$dataValues['FaName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE FEATURED ACTIVITIES" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddFeaturedActivities')) {?><a href="featured-activities&add" class="button">Add Featured Activities</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Featured Activities: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="featured-activities">
        <select name="searchType">
            <option value="FaName">Featured Activities Name</option>
            <option value="FaDescription">Featured Activities Description</option>
            <option value="FaRating">Featured Activities Rating</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="featured-activities">
    	Featured Activities Per Page:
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
    	<?php if(is_allowed('UpdateFeaturedActivities')) {?><div class="cell small"></div><?php } ?>
        <div class="cell">Featured Activities Friendly Url</div>
    	<div class="cell">Featured Activities Name</div>
        <div class="cell">Featured Activities Description</div>
        <div class="cell">Featured Activities Rating</div>
        <div class="cell"></div>
        <div class="cell small">Active?</div>
        <?php if(is_allowed('DeleteFeaturedActivities')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateFeaturedActivities')) {?><div class="cell small"><a href="featured-activities&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['CurrencyName']; ?>">EDIT</a></div><?php } ?>
        <div class="cell"><a href="/featured-activities/<?php echo $uvalue['FaFriendlyUrl']; ?>" target="_blank"><?php echo $uvalue['FaFriendlyUrl']; ?></a></div>
    	<div class="cell"><?php echo $uvalue['FaName']; ?></div>
        <div class="cell halfwidth"><?php echo limit_words(strip_tags($uvalue['FaDescription']),30); ?></div>
        <div class="cell"><?php for($rating=1; $rating<=$uvalue['FaRating']; $rating++) { echo '<img src="'.IMAGE_URL.'staraccommodation.png" alt="star" />'; } ?></div>
        <div class="cell small"><a href="gallery&faID=<?=$ukey?>">Edit Gallery</a></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteFeaturedActivities')) {?><div class="cell small href="featured-activities&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['CurrencyName']; ?>">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="featured-activities<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  